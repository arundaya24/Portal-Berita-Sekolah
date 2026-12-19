export function createBm3AiWidget(config = {}) {
    return {
        open: false,
        loading: false,
        elapsedSeconds: 0,
        slowThresholdSeconds: 4,
        requestTimeoutMs: Number(config.requestTimeoutMs) || 32000,
        abortController: null,
        abortReason: null,
        elapsedTimerId: null,
        timeoutTimerId: null,
        input: '',
        messages: Array.isArray(config.initialMessages) ? config.initialMessages : [],
        quickPrompts: [
            'Apa berita terbaru?',
            'Cari berita tentang PKL.',
            'Jelaskan berita pilihan.',
            'Rekomendasikan berita menarik.',
        ],
        chatEndpoint: config.chatEndpoint || '/bm3-ai/chat',
        resetEndpoint: config.resetEndpoint || '/bm3-ai/reset',
        storageKeyOpen: 'bm3_ai_widget_open',

        get isSlowResponse() {
            return this.loading && this.elapsedSeconds >= this.slowThresholdSeconds;
        },

        init() {
            try {
                if (window.sessionStorage.getItem(this.storageKeyOpen) === '1') {
                    this.open = true;
                }
            } catch (e) {}

            this.$watch('open', (value) => {
                try {
                    window.sessionStorage.setItem(this.storageKeyOpen, value ? '1' : '0');
                } catch (e) {}

                if (value) {
                    this.$nextTick(() => {
                        this.scrollToBottom();
                        this.$refs.chatInput?.focus();
                    });
                }
            });

            if (this.open) {
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        toggle() {
            this.open = !this.open;
        },

        close() {
            this.open = false;
        },

        getCurrentArticleSlug() {
            const match = window.location.pathname.match(/^\/berita\/([^/]+)$/);
            return match ? decodeURIComponent(match[1]) : null;
        },

        getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        },

        scrollToBottom() {
            const container = this.$refs.messageList;
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        },

        startLoadingTracking() {
            this.stopLoadingTracking();
            this.elapsedSeconds = 0;
            this.abortReason = null;
            this.abortController = new AbortController();

            this.elapsedTimerId = window.setInterval(() => {
                this.elapsedSeconds += 1;
                if (this.elapsedSeconds === this.slowThresholdSeconds) {
                    this.$nextTick(() => this.scrollToBottom());
                }
            }, 1000);

            this.timeoutTimerId = window.setTimeout(() => {
                if (this.abortController && !this.abortController.signal.aborted) {
                    this.abortReason = 'timeout';
                    this.abortController.abort();
                }
            }, this.requestTimeoutMs);
        },

        stopLoadingTracking() {
            if (this.elapsedTimerId !== null) {
                window.clearInterval(this.elapsedTimerId);
                this.elapsedTimerId = null;
            }
            if (this.timeoutTimerId !== null) {
                window.clearTimeout(this.timeoutTimerId);
                this.timeoutTimerId = null;
            }
            this.abortController = null;
        },

        cancelRequest() {
            if (!this.loading || !this.abortController) return;
            this.abortReason = 'user';
            this.abortController.abort();
        },

        async sendPrompt(promptText) {
            if (this.loading) return;
            this.input = promptText;
            await this.submit();
        },

        async retryMessage(index) {
            if (this.loading) return;
            const target = this.messages[index];
            const retryText = String(target?.retryText || '').trim();
            if (!retryText) return;

            this.messages.splice(index, 1);

            const lastMessage = this.messages[this.messages.length - 1];
            const skipUserPush =
                lastMessage &&
                lastMessage.role === 'user' &&
                String(lastMessage.text || '').trim() === retryText;

            await this.submit(retryText, { skipUserPush });
        },

        editMessage(index) {
            if (this.loading) return;
            const target = this.messages[index];
            const retryText = String(target?.retryText || '').trim();
            if (!retryText) return;

            this.messages.splice(index, 1);

            const lastMessage = this.messages[this.messages.length - 1];
            if (
                lastMessage &&
                lastMessage.role === 'user' &&
                String(lastMessage.text || '').trim() === retryText
            ) {
                this.messages.pop();
            }

            this.input = retryText;
            this.$nextTick(() => this.$refs.chatInput?.focus());
        },

        async submit(overrideText = null, options = {}) {
            const rawText = overrideText !== null ? String(overrideText) : this.input;
            const text = rawText.trim();
            if (!text || this.loading) return;

            if (overrideText === null) {
                this.input = '';
            }

            if (!options.skipUserPush) {
                this.messages.push({
                    role: 'user',
                    text,
                });
            }

            this.loading = true;
            this.startLoadingTracking();

            this.$nextTick(() => this.scrollToBottom());

            try {
                const response = await fetch(this.chatEndpoint, {
                    method: 'POST',
                    signal: this.abortController?.signal,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': this.getCsrfToken(),
                    },
                    body: JSON.stringify({
                        message: text,
                        current_slug: this.getCurrentArticleSlug(),
                    }),
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const errorMessage =
                        response.status === 429
                            ? data?.message || 'Antrean BM3-AI sedang padat. Tunggu beberapa detik lalu kirim ulang ya.'
                            : data?.message ||
                              data?.errors?.message?.[0] ||
                              'Maaf, terjadi kendala saat menghubungi BM3-AI. Silakan coba lagi.';

                    const isRetryable =
                        typeof data?.retryable === 'boolean'
                            ? data.retryable
                            : response.status >= 500 || response.status === 429;

                    this.messages.push({
                        role: 'assistant',
                        text: errorMessage,
                        isError: true,
                        retryable: isRetryable,
                        retryText: text,
                        articles: [],
                    });
                    return;
                }

                this.messages.push({
                    role: 'assistant',
                    text: data.reply || 'Berikut informasi yang ditemukan di BM3 Newsroom.',
                    articles: Array.isArray(data.articles) ? data.articles : [],
                });
            } catch (error) {
                let errorMessage =
                    'Koneksi sedang terganggu atau lambat. Pastikan internetmu aktif lalu kirim ulang ya.';

                if (error?.name === 'AbortError') {
                    errorMessage =
                        this.abortReason === 'user'
                            ? 'Permintaan dibatalkan. Kamu bisa mengirim ulang atau mengubah pertanyaan ini.'
                            : 'Koneksi ke layanan Gemini AI terlalu lama. Silakan kirim ulang pesanmu.';
                }

                this.messages.push({
                    role: 'assistant',
                    text: errorMessage,
                    isError: true,
                    retryable: true,
                    retryText: text,
                    articles: [],
                });
            } finally {
                this.stopLoadingTracking();
                this.loading = false;
                this.elapsedSeconds = 0;
                this.abortReason = null;
                this.$nextTick(() => {
                    this.scrollToBottom();
                    if (this.open) {
                        this.$refs.chatInput?.focus();
                    }
                });
            }
        },

        async resetChat() {
            if (this.loading) {
                this.abortReason = 'user';
                this.abortController?.abort();
                this.stopLoadingTracking();
                this.loading = false;
                this.elapsedSeconds = 0;
            }

            try {
                await fetch(this.resetEndpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': this.getCsrfToken(),
                    },
                });
            } catch (e) {}

            this.messages = [];
            this.input = '';
            this.$nextTick(() => this.$refs.chatInput?.focus());
        },
    };
}

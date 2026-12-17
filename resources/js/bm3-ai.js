export function createBm3AiWidget(config = {}) {
    return {
        open: false,
        loading: false,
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

        async sendPrompt(promptText) {
            if (this.loading) return;
            this.input = promptText;
            await this.submit();
        },

        async submit() {
            const text = this.input.trim();
            if (!text || this.loading) return;

            this.input = '';
            this.messages.push({
                role: 'user',
                text,
            });
            this.loading = true;

            this.$nextTick(() => this.scrollToBottom());

            try {
                const response = await fetch(this.chatEndpoint, {
                    method: 'POST',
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
                        data?.message ||
                        data?.errors?.message?.[0] ||
                        'Maaf, terjadi kendala saat menghubungi BM3-AI. Silakan coba lagi.';

                    this.messages.push({
                        role: 'assistant',
                        text: errorMessage,
                        isError: true,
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
                this.messages.push({
                    role: 'assistant',
                    text: 'Koneksi sedang terganggu. Pastikan internetmu aktif lalu coba lagi ya.',
                    isError: true,
                    articles: [],
                });
            } finally {
                this.loading = false;
                this.$nextTick(() => {
                    this.scrollToBottom();
                    if (this.open) {
                        this.$refs.chatInput?.focus();
                    }
                });
            }
        },

        async resetChat() {
            if (this.loading) return;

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

@if(!request()->is('admin*'))
    @php
        $bm3AiHistory = session('bm3_ai.history', []);
        if (!is_array($bm3AiHistory)) {
            $bm3AiHistory = [];
        }
    @endphp

    <div
        id="bm3-ai-widget"
        x-data="createBm3AiWidget({
            initialMessages: @js($bm3AiHistory),
            chatEndpoint: @js(route('bm3-ai.chat')),
            resetEndpoint: @js(route('bm3-ai.reset')),
        })"
        @keydown.escape.window="if (open) close()"
        class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end font-sans"
    >
        <!-- Jendela Chat BM3-AI (Selaras Tema Editorial Navy + Merriweather BM3 Newsroom) -->
        <section
            id="bm3-ai-dialog"
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-3 scale-95"
            role="dialog"
            aria-label="Asisten Berita BM3-AI"
            aria-modal="false"
            class="mb-3.5 w-[calc(100vw-2rem)] sm:w-[400px] h-[min(560px,calc(100vh-7.5rem))] bg-white rounded-md shadow-2xl border border-rule flex flex-col overflow-hidden origin-bottom-right"
        >
            <!-- Header Editorial Navy -->
            <header class="bg-navy-900 text-white px-4 py-3.5 border-b border-navy-800 flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-white text-navy-900 flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-serif font-extrabold text-[15px] leading-tight tracking-tight text-white truncate">
                            BM3-AI
                        </h2>
                        <p class="text-[11px] text-slate-300 flex items-center gap-1.5 mt-0.5 truncate">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0 ring-2 ring-emerald-400/25" aria-hidden="true"></span>
                            <span>Online – Siap membantu!</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-1 shrink-0">
                    <button
                        type="button"
                        x-show="messages.length > 0"
                        @click="resetChat()"
                        title="Mulai percakapan baru"
                        aria-label="Mulai percakapan baru"
                        class="w-8 h-8 rounded-full text-slate-300 hover:text-white hover:bg-navy-800 flex items-center justify-center transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                    <button
                        type="button"
                        @click="close()"
                        title="Tutup jendela chat"
                        aria-label="Minimize atau tutup jendela chat BM3-AI"
                        class="w-8 h-8 rounded-full text-slate-300 hover:text-white hover:bg-navy-800 flex items-center justify-center transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Area Percakapan & Empty State -->
            <div
                x-ref="messageList"
                aria-live="polite"
                class="flex-1 overflow-y-auto bg-paper-alt px-4 py-4 flex flex-col justify-between gap-4 scroll-smooth"
            >
                <div class="space-y-3.5">
                    <!-- Bubble Sambutan BM3-AI -->
                    <div class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-xs bg-navy-900 text-white font-serif font-extrabold flex items-center justify-center shrink-0 mt-0.5 text-[11px] tracking-tight">
                            B
                        </div>
                        <div class="max-w-[85%] bg-white border border-rule text-slate-700 rounded-md rounded-tl-xs px-3.5 py-2.5 shadow-2xs text-[13px] leading-relaxed">
                            <p>Halo! Saya <strong class="font-semibold text-navy-900">BM3-AI</strong>, asisten berita resmi <span class="font-serif font-bold text-navy-900">BM3 Newsroom</span>. Tanyakan berita terbaru, cari topik tertentu, atau minta saya merangkum isi berita untukmu.</p>
                        </div>
                    </div>

                    <!-- Daftar Pesan Percakapan -->
                    <template x-for="(msg, index) in messages" :key="index">
                        <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex items-start gap-2.5'">
                            <!-- Avatar AI -->
                            <template x-if="msg.role !== 'user'">
                                <div class="w-7 h-7 rounded-xs bg-navy-900 text-white font-serif font-extrabold flex items-center justify-center shrink-0 mt-0.5 text-[11px] tracking-tight">
                                    B
                                </div>
                            </template>

                            <!-- Konten Bubble -->
                            <div
                                :class="msg.role === 'user'
                                    ? 'max-w-[82%] bg-navy-900 text-white rounded-md rounded-tr-xs px-3.5 py-2.5 text-[13px] leading-relaxed shadow-xs'
                                    : (msg.isError
                                        ? 'max-w-[88%] bg-amber-50 border border-amber-300 text-amber-900 rounded-md rounded-tl-xs px-3.5 py-2.5 text-[13px] leading-relaxed shadow-2xs'
                                        : 'max-w-[88%] space-y-2.5')"
                            >
                                <template x-if="msg.role === 'user' || msg.isError">
                                    <div>
                                        <p class="whitespace-pre-line" x-text="msg.text"></p>
                                        <template x-if="msg.isError && msg.retryable && msg.retryText">
                                            <div class="mt-2.5 pt-2 border-t border-amber-200/90 flex flex-wrap items-center gap-2">
                                                <button
                                                    type="button"
                                                    @click="retryMessage(index)"
                                                    :disabled="loading"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold bg-navy-900 hover:bg-navy-800 disabled:bg-slate-300 text-white rounded-xs transition cursor-pointer disabled:cursor-not-allowed"
                                                >
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                    <span>Kirim Ulang</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="editMessage(index)"
                                                    :disabled="loading"
                                                    class="inline-flex items-center px-2.5 py-1 text-[11px] font-semibold border border-amber-400 bg-white hover:bg-amber-100/70 disabled:opacity-50 text-amber-900 rounded-xs transition cursor-pointer disabled:cursor-not-allowed"
                                                >
                                                    Ubah Pertanyaan
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <template x-if="msg.role !== 'user' && !msg.isError">
                                    <div class="space-y-2.5">
                                        <div class="bg-white border border-rule text-slate-700 rounded-md rounded-tl-xs px-3.5 py-2.5 shadow-2xs text-[13px] leading-relaxed">
                                            <p class="whitespace-pre-line" x-text="msg.text"></p>
                                        </div>

                                        <!-- Kartu Berita Interaktif (Selaras dengan x-article-card) -->
                                        <template x-if="Array.isArray(msg.articles) && msg.articles.length > 0">
                                            <div class="space-y-2">
                                                <template x-for="article in msg.articles" :key="article.id">
                                                    <article class="group bg-white border border-rule rounded-xs overflow-hidden hover:border-navy-800/60 transition shadow-2xs">
                                                        <template x-if="article.thumbnail">
                                                            <a :href="article.url" data-spa-link class="block aspect-16/9 bg-paper-alt overflow-hidden border-b border-rule">
                                                                <img
                                                                    :src="article.thumbnail"
                                                                    :alt="article.title"
                                                                    class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300"
                                                                    loading="lazy"
                                                                >
                                                            </a>
                                                        </template>
                                                        <template x-if="!article.thumbnail">
                                                            <a :href="article.url" data-spa-link class="flex items-center justify-between px-3 py-1.5 bg-navy-900 text-white border-b border-navy-800">
                                                                <span class="font-serif text-[10px] font-bold tracking-wide text-white">BM3 Newsroom</span>
                                                                <span class="text-[9px] uppercase tracking-[0.14em] text-slate-300">Arsip Redaksi</span>
                                                            </a>
                                                        </template>

                                                        <div class="p-3 space-y-1.5">
                                                            <div class="flex items-center justify-between gap-2 text-[10px]">
                                                                <span class="font-bold uppercase tracking-[0.12em] text-navy-800" x-text="article.category?.name || 'Berita'"></span>
                                                                <span class="text-slate-500 tabular-nums shrink-0" x-text="article.published_at"></span>
                                                            </div>

                                                            <h3 class="font-serif font-bold text-[13px] text-navy-900 leading-snug line-clamp-2" x-text="article.title"></h3>

                                                            <p class="text-[11px] text-slate-500">
                                                                Oleh <span class="font-medium text-slate-700" x-text="article.author?.name || 'Redaksi BM3'"></span>
                                                            </p>

                                                            <p class="text-[12px] text-slate-600 leading-relaxed line-clamp-2" x-text="article.excerpt"></p>

                                                            <div class="pt-1.5 border-t border-rule flex items-center justify-between">
                                                                <a
                                                                    :href="article.url"
                                                                    data-spa-link
                                                                    class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-navy-900 hover:text-navy-700 hover:underline transition"
                                                                >
                                                                    <span>Baca Selengkapnya</span>
                                                                    <span aria-hidden="true">&rarr;</span>
                                                                </a>
                                                                <span class="text-[10px] text-slate-400 tabular-nums" x-text="(article.reading_time || 1) + ' menit baca'"></span>
                                                            </div>
                                                        </div>
                                                    </article>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Loading Indicator saat AI memproses -->
                    <div x-show="loading" x-cloak class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-xs bg-navy-900 text-white font-serif font-extrabold flex items-center justify-center shrink-0 mt-0.5 text-[11px] tracking-tight">
                            B
                        </div>
                        <div class="max-w-[88%] bg-white border border-rule rounded-md rounded-tl-xs px-3.5 py-2.5 shadow-2xs space-y-2" aria-label="BM3-AI sedang memproses jawaban">
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-navy-800 animate-bounce [animation-delay:-0.3s]"></span>
                                    <span class="w-2 h-2 rounded-full bg-navy-800 animate-bounce [animation-delay:-0.15s]"></span>
                                    <span class="w-2 h-2 rounded-full bg-navy-800 animate-bounce"></span>
                                </div>
                                <span
                                    x-show="elapsedSeconds >= 2"
                                    x-cloak
                                    class="text-[11px] text-slate-500 tabular-nums"
                                    x-text="elapsedSeconds + ' dtk'"
                                ></span>
                            </div>

                            <div x-show="isSlowResponse" x-cloak class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-xs px-2.5 py-1.5 leading-snug">
                                Koneksi ke Gemini AI sedang lambat, masih memproses jawaban...
                            </div>

                            <div class="flex items-center justify-end">
                                <button
                                    type="button"
                                    @click="cancelRequest()"
                                    class="text-[11px] font-semibold text-slate-600 hover:text-red-700 underline underline-offset-2 transition cursor-pointer"
                                >
                                    Batalkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chip Quick Prompts (Empty State sebelum user mengetik) -->
                <div x-show="messages.length === 0 && !loading" class="pt-2">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500 mb-2">Coba Tanyakan</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach([
                            'Apa berita terbaru?',
                            'Cari berita tentang PKL.',
                            'Jelaskan berita pilihan.',
                            'Rekomendasikan berita menarik.',
                        ] as $quickPrompt)
                            <button
                                type="button"
                                @click="sendPrompt(@js($quickPrompt))"
                                class="text-left text-[12px] font-medium text-navy-900 bg-white hover:bg-navy-50 border border-rule hover:border-navy-700 rounded-full px-3 py-1.5 transition shadow-2xs cursor-pointer"
                            >{{ $quickPrompt }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Input Area & Footer -->
            <div class="bg-white border-t border-rule px-3.5 pt-3 pb-2.5 shrink-0">
                <form @submit.prevent="submit()" class="flex items-center gap-2">
                    <label for="bm3-ai-input" class="sr-only">Pertanyaan untuk BM3-AI</label>
                    <input
                        id="bm3-ai-input"
                        x-ref="chatInput"
                        x-model="input"
                        type="text"
                        maxlength="500"
                        :disabled="loading"
                        placeholder="Ketik pertanyaanmu di sini..."
                        class="flex-1 rounded-full border border-rule bg-paper-alt focus:bg-white focus:border-navy-800 px-4 py-2 text-[13px] text-slate-800 placeholder-slate-400 focus:outline-none transition disabled:opacity-60"
                    >
                    <button
                        type="submit"
                        :disabled="loading || !input.trim()"
                        aria-label="Kirim pertanyaan"
                        class="w-9 h-9 rounded-full bg-navy-900 hover:bg-navy-800 disabled:bg-slate-300 text-white flex items-center justify-center shrink-0 transition cursor-pointer disabled:cursor-not-allowed shadow-xs"
                    >
                        <svg x-show="!loading" class="w-4 h-4 translate-x-[0.5px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                        <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                    </button>
                </form>

                <p class="text-[10px] text-slate-500 text-center mt-2 select-none">
                    Powered by <span class="font-semibold text-navy-900">BM3-AI</span> &bull; SMK BM3
                </p>
            </div>
        </section>

        <!-- Floating Launcher Button -->
        <button
            type="button"
            @click="toggle()"
            :aria-expanded="open"
            aria-controls="bm3-ai-dialog"
            aria-label="Buka atau tutup asisten berita BM3-AI"
            class="w-14 h-14 rounded-full bg-navy-900 hover:bg-navy-800 active:scale-95 text-white shadow-lg hover:shadow-xl flex items-center justify-center transition-all duration-200 cursor-pointer ring-4 ring-navy-900/15"
        >
            <!-- Ikon Chat Bubble saat tertutup -->
            <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <!-- Ikon Silang (X) saat terbuka -->
            <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

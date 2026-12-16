@extends('layouts.public')

@section('title', $article->title . ' — BM3 Newsroom')
@section('meta_description', $article->excerpt)
@section('og_type', 'article')

@push('head')
@if($article->thumbnail)
<meta property="og:image" content="{{ asset('storage/' . $article->thumbnail) }}">
<meta name="twitter:card" content="summary_large_image">
@endif
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "NewsArticle",
    "headline": @json($article->title),
    "description": @json($article->excerpt),
    "datePublished": "{{ $article->published_at?->toIso8601String() }}",
    "dateModified": "{{ $article->updated_at?->toIso8601String() }}",
    "author": {
        "@@type": "Person",
        "name": @json($article->author->name)
    },
    "publisher": {
        "@@type": "Organization",
        "name": "BM3 Newsroom — SMK Bina Mandiri Multimedia"
    }
}
</script>
@endpush

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
    @if(!empty($isPreview))
        <div role="status" class="mb-6 border border-amber-300 bg-amber-50 px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs text-amber-900">
            <div>
                <span class="font-bold uppercase tracking-wider">Mode Pratinjau Redaksi</span>
                <span class="mx-1.5">&bull;</span>
                <span>Status artikel saat ini: <strong class="uppercase">{{ $article->status }}</strong> (tampilan ini hanya terlihat oleh tim redaksi).</span>
            </div>
            <a href="{{ route('admin.articles.edit', $article) }}" class="font-semibold underline hover:text-navy-900">
                &larr; Kembali ke Editor
            </a>
        </div>
    @endif

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="text-xs text-slate-500 mb-6 flex flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" data-spa-link class="hover:text-navy-900">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('articles.category', $article->category->slug) }}" data-spa-link class="hover:text-navy-900 font-semibold text-navy-800">
            {{ $article->category->name }}
        </a>
        <span aria-hidden="true">/</span>
        <span class="text-slate-500 truncate max-w-xs">{{ $article->title }}</span>
    </nav>

    <header class="mb-8">
        <span class="inline-block text-[11px] font-bold uppercase tracking-[0.14em] text-navy-800 mb-2.5">
            {{ $article->category->name }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[40px] font-black text-navy-900 leading-[1.18] tracking-tight">
            {{ $article->title }}
        </h1>
        <p class="text-base sm:text-lg text-slate-600 mt-4 leading-relaxed">
            {{ $article->excerpt }}
        </p>

        <div class="mt-6 border-y border-rule py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
            <a href="{{ route('editors.show', $article->author->username) }}" data-spa-link class="flex items-center gap-2.5 group">
                <span class="w-8 h-8 rounded-xs bg-navy-900 text-white font-serif font-bold flex items-center justify-center overflow-hidden shrink-0">
                    @if($article->author->avatar)
                        <img src="{{ asset('storage/' . $article->author->avatar) }}" alt="{{ $article->author->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($article->author->name, 0, 1)) }}
                    @endif
                </span>
                <div>
                    <p class="font-semibold text-navy-900 group-hover:underline">{{ $article->author->name }}</p>
                    <p class="text-slate-500">Redaksi BM3 Newsroom</p>
                </div>
            </a>

            <div class="sm:text-right tabular-nums">
                <time datetime="{{ $article->published_at?->toIso8601String() }}" class="block font-medium text-slate-700">
                    {{ ($article->published_at ?? $article->updated_at)?->translatedFormat('l, d F Y • H:i') }} WIB
                </time>
                <span class="text-[11px] text-slate-500">
                    {{ $article->reading_time }} menit baca &bull; Dibaca {{ number_format($article->views) }} kali
                </span>
            </div>
        </div>

        <!-- Fitur Aksesibilitas: Dengarkan Berita (Web Speech API) -->
        @php
            $speechText = $article->title . '. ' . $article->excerpt . '. ' . trim(preg_replace('/\s+/', ' ', strip_tags((string) $article->content)));
        @endphp
        <div
            x-data="{
                supported: 'speechSynthesis' in window,
                speaking: false,
                text: @js($speechText),
                toggleSpeak() {
                    if (!this.supported) return;
                    if (this.speaking) {
                        window.speechSynthesis.cancel();
                        this.speaking = false;
                        return;
                    }
                    window.speechSynthesis.cancel();
                    const utterance = new SpeechSynthesisUtterance(this.text);
                    utterance.lang = 'id-ID';
                    utterance.rate = 1;
                    utterance.onend = () => { this.speaking = false; };
                    utterance.onerror = () => { this.speaking = false; };
                    this.speaking = true;
                    window.speechSynthesis.speak(utterance);
                }
            }"
            x-show="supported"
            x-cloak
            class="mt-3 flex items-center justify-between gap-3 bg-slate-50 border border-rule px-4 py-2.5"
        >
            <span class="text-xs text-slate-600">
                Butuh bantuan audio? Dengarkan versi suara artikel ini.
            </span>
            <button
                type="button"
                @click="toggleSpeak()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold border border-navy-800 bg-white text-navy-900 hover:bg-navy-900 hover:text-white transition cursor-pointer shrink-0"
            >
                <span x-text="speaking ? 'Hentikan Audio' : 'Bacakan Berita'">Bacakan Berita</span>
            </button>
        </div>
    </header>

    @if($article->thumbnail)
        <figure class="mb-8">
            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full max-h-[480px] object-cover border border-rule">
        </figure>
    @endif

    <div class="bg-white border border-rule p-6 sm:p-8 lg:p-10 editorial-prose">
        {!! nl2br(strip_tags($article->content, '<p><strong><em><ul><ol><li><h3><h4><blockquote><br>')) !!}
    </div>

    <!-- Bar Aksi Bagikan Berita -->
    @php
        $shareUrl = route('articles.show', $article->slug);
        $shareText = $article->title . ' — ' . $shareUrl;
    @endphp
    <section
        aria-label="Bagikan Berita"
        x-data="{
            copied: false,
            shareUrl: @js($shareUrl),
            copyLink() {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(this.shareUrl).then(() => {
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2500);
                    });
                } else {
                    const input = document.createElement('input');
                    input.value = this.shareUrl;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    document.body.removeChild(input);
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2500);
                }
            }
        }"
        class="mt-6 border border-rule bg-slate-50 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
    >
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-navy-900">Bagikan Berita</p>
            <p class="text-xs text-slate-500 mt-0.5">Sebarkan liputan ini kepada warga sekolah dan masyarakat.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                @click="copyLink()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold border border-navy-800 bg-white text-navy-900 hover:bg-navy-900 hover:text-white transition cursor-pointer"
            >
                <span x-text="copied ? 'Tautan disalin!' : 'Salin Tautan'">Salin Tautan</span>
            </button>

            <a
                href="https://wa.me/?text={{ urlencode($shareText) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold bg-navy-800 hover:bg-navy-900 text-white transition"
            >
                WhatsApp
            </a>

            <a
                href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($article->title) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold bg-navy-800 hover:bg-navy-900 text-white transition"
            >
                Twitter/X
            </a>

            <a
                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold bg-navy-800 hover:bg-navy-900 text-white transition"
            >
                Facebook
            </a>
        </div>
    </section>

    <!-- Berita Terkait -->
    @if($relatedArticles->isNotEmpty())
        <section class="mt-12 pt-6 border-t-2 border-navy-900">
            <h2 class="font-serif text-xl font-bold text-navy-900 mb-6">Berita Terkait dalam Rubrik {{ $article->category->name }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($relatedArticles as $related)
                    <x-article-card :article="$related" />
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection

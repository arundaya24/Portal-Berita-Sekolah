@extends('layouts.public')

@section('title', $article->title . ' — BM3 Newsroom')
@section('meta_description', $article->excerpt)
@section('og_type', 'article')

@push('head')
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
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="text-xs text-slate-500 mb-6 flex flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" data-spa-link class="hover:text-navy-900">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('articles.category', $article->category->slug) }}" data-spa-link class="hover:text-navy-900 font-semibold text-ochre">
            {{ $article->category->name }}
        </a>
        <span aria-hidden="true">/</span>
        <span class="text-slate-500 truncate max-w-xs">{{ $article->title }}</span>
    </nav>

    <header class="mb-8">
        <span class="inline-block font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-ochre mb-2.5">
            {{ $article->category->name }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-navy-900 leading-[1.15] tracking-[-0.015em]">
            {{ $article->title }}
        </h1>
        <p class="text-base sm:text-lg text-slate-600 mt-4 leading-relaxed">
            {{ $article->excerpt }}
        </p>

        <div class="mt-6 border-y border-rule py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xs bg-navy-900 text-white font-serif font-bold flex items-center justify-center">
                    {{ strtoupper(substr($article->author->name, 0, 1)) }}
                </span>
                <div>
                    <p class="font-semibold text-navy-900">{{ $article->author->name }}</p>
                    <p class="text-slate-500">Redaksi BM3 Newsroom</p>
                </div>
            </div>

            <div class="sm:text-right">
                <time datetime="{{ $article->published_at?->toIso8601String() }}" class="block font-mono font-medium text-slate-700">
                    {{ $article->published_at?->translatedFormat('l, d F Y • H:i') }} WIB
                </time>
                <span class="font-mono text-[11px] text-slate-500">Dibaca {{ number_format($article->views) }} kali</span>
            </div>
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

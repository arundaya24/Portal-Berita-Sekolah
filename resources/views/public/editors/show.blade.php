@extends('layouts.public')

@section('title', $user->name . ' — Profil Redaksi BM3 Newsroom')
@section('meta_description', $user->bio ?: 'Profil dan kumpulan tulisan oleh ' . $user->name . ' di BM3 Newsroom SMK Bina Mandiri Multimedia.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="text-xs text-slate-500 mb-6 flex flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" data-spa-link class="hover:text-navy-900">Beranda</a>
        <span aria-hidden="true">/</span>
        <span class="text-slate-600 font-medium">Profil Redaksi</span>
        <span aria-hidden="true">/</span>
        <span class="text-slate-500 truncate max-w-xs">{{ $user->name }}</span>
    </nav>

    <!-- Header Profil Editor -->
    <header class="border-t-2 border-navy-900 border-b border-b-rule py-6 mb-8 bg-white">
        <div class="flex flex-col sm:flex-row sm:items-start gap-5">
            <div class="w-16 h-16 rounded-xs bg-navy-900 text-white font-serif font-bold text-2xl flex items-center justify-center overflow-hidden shrink-0">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-navy-800 bg-navy-50 px-2.5 py-0.5 border border-navy-100">
                        {{ $user->isAdmin() ? 'Pemimpin Redaksi / Admin' : 'Editor & Jurnalis' }}
                    </span>
                    <span class="text-xs text-slate-500 tabular-nums">{{ '@' . $user->username }}</span>
                    @if($user->category)
                        <span class="text-slate-300" aria-hidden="true">&bull;</span>
                        <a href="{{ route('news.category', $user->category->slug) }}" data-spa-link class="text-xs font-semibold text-navy-800 hover:underline">
                            Kategori: {{ $user->category->name }}
                        </a>
                    @endif
                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                    <span class="text-xs font-semibold text-navy-900 tabular-nums">{{ number_format($publishedCount) }} artikel terbit</span>
                </div>

                <h1 class="font-serif text-2xl sm:text-3xl font-black text-navy-900 tracking-tight">
                    {{ $user->name }}
                </h1>

                <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-2xl leading-relaxed">
                    {{ $user->bio ?: 'Tim Redaksi dan Kontributor Berita Resmi SMK Bina Mandiri Multimedia.' }}
                </p>
            </div>
        </div>
    </header>

    <!-- Daftar Artikel Editor -->
    <section aria-labelledby="heading-editor-articles">
        <div class="flex items-baseline justify-between border-b border-rule pb-3 mb-6">
            <h2 id="heading-editor-articles" class="font-serif text-xl font-bold text-navy-900">
                {{ $user->category ? 'Kiriman Kategori ' . $user->category->name : 'Publikasi oleh ' . $user->name }}
            </h2>
            <span class="text-xs text-slate-500 tabular-nums">{{ number_format($publishedCount) }} berita</span>
        </div>

        @if($articles->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bg-slate-50 border border-rule p-12 text-center">
                <p class="text-slate-600 text-sm font-medium">Penulis ini belum memiliki berita yang diterbitkan.</p>
                <a href="{{ route('news.index') }}" data-spa-link
                   class="inline-block mt-3 text-sm font-semibold text-navy-900 hover:underline underline-offset-4">
                    Lihat Semua Berita &rarr;
                </a>
            </div>
        @endif
    </section>
</div>
@endsection

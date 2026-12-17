@extends('layouts.public')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6 pb-12 space-y-10 sm:space-y-12">

        <!-- RUBRIK / KATEGORI BERITA -->
        @if($categories->isNotEmpty())
            <nav aria-label="Indeks Rubrik Berita" class="border-y border-rule py-2.5 flex items-center gap-4 overflow-x-auto no-scrollbar text-xs">
                <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-navy-900 shrink-0">
                    Rubrik
                </span>
                <span class="h-3.5 w-px bg-rule shrink-0" aria-hidden="true"></span>
                <a href="{{ route('news.index') }}" data-spa-link
                   class="shrink-0 font-medium text-slate-600 hover:text-navy-900 transition">
                    Semua Berita
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('news.category', $cat->slug) }}" data-spa-link
                       class="shrink-0 font-medium text-slate-700 hover:text-navy-900 transition inline-flex items-baseline gap-1">
                        <span>{{ $cat->name }}</span>
                        <span class="text-[10px] text-slate-400 tabular-nums">({{ $cat->articles_count }})</span>
                    </a>
                @endforeach
            </nav>
        @endif

        <!-- SECTION 1: BERITA PILIHAN REDAKSI (HEADLINE EDITORIAL) -->
        @if($featuredArticles->isNotEmpty())
            @php
                $lead = $featuredArticles->first();
                $subFeatured = $featuredArticles->skip(1);
                $leadBodyPreview = \Illuminate\Support\Str::words(
                    trim(preg_replace('/\s+/', ' ', strip_tags((string) $lead->content))),
                    42
                );
            @endphp
            <section aria-labelledby="heading-pilihan">
                <div class="border-t-2 border-navy-900 pt-3 pb-4 flex items-baseline justify-between gap-4">
                    <h1 id="heading-pilihan" class="font-serif text-lg sm:text-xl font-bold text-navy-900 tracking-tight">
                        Berita Pilihan Redaksi
                    </h1>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                        Sorotan Utama
                    </span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-0">
                    <!-- Headline Utama -->
                    <article class="{{ $subFeatured->isNotEmpty() ? 'lg:col-span-8 lg:pr-8 lg:border-r lg:border-rule' : 'lg:col-span-12' }} group">
                        @if($lead->thumbnail)
                            <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link
                               class="block aspect-16/9 bg-slate-100 border border-rule overflow-hidden mb-5">
                                <img
                                    src="{{ asset('storage/' . $lead->thumbnail) }}"
                                    alt="{{ $lead->title }}"
                                    class="w-full h-full object-cover group-hover:scale-[1.015] transition duration-500"
                                >
                            </a>

                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs mb-2.5">
                                <a href="{{ route('news.category', $lead->category->slug) }}" data-spa-link
                                   class="font-bold uppercase tracking-[0.12em] text-navy-800 hover:underline">
                                    {{ $lead->category->name }}
                                </a>
                                <time datetime="{{ $lead->published_at?->toIso8601String() }}" class="text-[11px] text-slate-500 tabular-nums">
                                    {{ $lead->published_at?->translatedFormat('l, d F Y') }}
                                </time>
                            </div>

                            <h2 class="font-serif text-2xl sm:text-3xl lg:text-[36px] font-black text-navy-900 leading-[1.18] tracking-tight">
                                <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link class="hover:text-navy-700 transition">
                                    {{ $lead->title }}
                                </a>
                            </h2>

                            <p class="text-slate-600 text-base sm:text-[17px] mt-3.5 leading-relaxed max-w-3xl">
                                {{ $lead->excerpt }}
                            </p>

                            <div class="mt-5 pt-4 border-t border-rule flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                                <div class="flex items-center gap-2 tabular-nums">
                                    <span>Oleh <a href="{{ route('editors.show', $lead->author->username) }}" data-spa-link class="font-semibold text-navy-900 hover:underline">{{ $lead->author->name }}</a></span>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <span class="text-slate-500">{{ $lead->reading_time }} menit baca</span>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <span class="text-slate-500">{{ number_format($lead->views) }}x dibaca</span>
                                </div>
                                <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link
                                   class="font-semibold text-navy-900 hover:underline">
                                    Baca liputan selengkapnya &rarr;
                                </a>
                            </div>
                        @else
                            <!-- Fallback Editorial Broadsheet ketika berita utama belum memiliki foto -->
                            <div class="bg-slate-50/70 border border-rule border-t-4 border-t-navy-900 p-6 sm:p-8 lg:p-9">
                                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-rule">
                                    <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em]">
                                        <span class="text-navy-900">Laporan Utama</span>
                                        <span class="text-slate-300" aria-hidden="true">/</span>
                                        <a href="{{ route('news.category', $lead->category->slug) }}" data-spa-link
                                           class="text-navy-700 hover:underline">
                                            {{ $lead->category->name }}
                                        </a>
                                    </div>
                                    <time datetime="{{ $lead->published_at?->toIso8601String() }}" class="text-[11px] text-slate-500 tabular-nums">
                                        {{ $lead->published_at?->translatedFormat('l, d F Y') }}
                                    </time>
                                </div>

                                <h2 class="font-serif text-2xl sm:text-3xl lg:text-[38px] font-black text-navy-900 leading-[1.18] tracking-tight">
                                    <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link class="hover:text-navy-700 transition">
                                        {{ $lead->title }}
                                    </a>
                                </h2>

                                <p class="text-slate-700 text-base sm:text-lg mt-4 leading-relaxed max-w-3xl">
                                    {{ $lead->excerpt }}
                                </p>

                                @if($leadBodyPreview)
                                    <p class="mt-5 pl-4 border-l-2 border-navy-800 text-sm text-slate-600 leading-relaxed max-w-2xl">
                                        {{ $leadBodyPreview }}
                                    </p>
                                @endif

                                <div class="mt-7 pt-4 border-t border-rule flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-2.5 text-xs text-slate-600">
                                        <a href="{{ route('editors.show', $lead->author->username) }}" data-spa-link class="w-7 h-7 rounded-xs bg-navy-900 text-white font-serif font-bold text-xs flex items-center justify-center overflow-hidden shrink-0">
                                            @if($lead->author->avatar)
                                                <img src="{{ asset('storage/' . $lead->author->avatar) }}" alt="{{ $lead->author->name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ strtoupper(substr($lead->author->name, 0, 1)) }}
                                            @endif
                                        </a>
                                        <div class="tabular-nums">
                                            <a href="{{ route('editors.show', $lead->author->username) }}" data-spa-link class="font-semibold text-navy-900 hover:underline">{{ $lead->author->name }}</a>
                                            <span class="text-slate-400 mx-1.5">&bull;</span>
                                            <span class="text-slate-500">{{ $lead->reading_time }} menit baca</span>
                                            <span class="text-slate-400 mx-1.5">&bull;</span>
                                            <span class="text-slate-500">{{ number_format($lead->views) }}x dibaca</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link
                                       class="text-sm font-semibold text-navy-900 hover:underline">
                                        Baca liputan selengkapnya &rarr;
                                    </a>
                                </div>
                            </div>
                        @endif
                    </article>

                    <!-- Berita Pilihan Pendamping -->
                    @if($subFeatured->isNotEmpty())
                        <div class="lg:col-span-4 lg:pl-8 flex flex-col">
                            <div class="pb-2.5 border-b border-rule flex items-center justify-between">
                                <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">
                                    Sorotan Lainnya
                                </span>
                            </div>

                            <div class="divide-y divide-rule flex-1 flex flex-col justify-between">
                                @foreach($subFeatured as $item)
                                    <article class="group py-5 first:pt-4 last:pb-0 flex flex-col justify-between flex-1">
                                        <div>
                                            @if($item->thumbnail)
                                                <a href="{{ route('articles.show', $item->slug) }}" data-spa-link
                                                   class="block aspect-16/9 bg-slate-100 border border-rule overflow-hidden mb-3">
                                                    <img
                                                        src="{{ asset('storage/' . $item->thumbnail) }}"
                                                        alt="{{ $item->title }}"
                                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300"
                                                        loading="lazy"
                                                    >
                                                </a>
                                            @endif

                                            <div class="flex items-center justify-between gap-2 text-[11px] mb-1.5">
                                                <a href="{{ route('news.category', $item->category->slug) }}" data-spa-link
                                                   class="font-bold uppercase tracking-[0.12em] text-navy-800 hover:underline">
                                                    {{ $item->category->name }}
                                                </a>
                                                <time datetime="{{ $item->published_at?->toIso8601String() }}" class="text-slate-500 tabular-nums">
                                                    {{ $item->published_at?->translatedFormat('d M Y') }}
                                                </time>
                                            </div>

                                            <h3 class="font-serif text-lg font-bold text-navy-900 leading-snug">
                                                <a href="{{ route('articles.show', $item->slug) }}" data-spa-link class="hover:text-navy-700 transition">
                                                    {{ $item->title }}
                                                </a>
                                            </h3>

                                            <p class="text-sm text-slate-600 mt-2 leading-relaxed line-clamp-3">
                                                {{ $item->excerpt }}
                                            </p>
                                        </div>

                                        <div class="mt-3 pt-2.5 flex items-center justify-between text-xs text-slate-500 tabular-nums">
                                            <span>Oleh <a href="{{ route('editors.show', $item->author->username) }}" data-spa-link class="font-medium text-slate-800 hover:text-navy-900 hover:underline">{{ $item->author->name }}</a></span>
                                            <span class="text-[11px]">{{ $item->reading_time }} menit &bull; {{ number_format($item->views) }}x</span>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- SECTION 2: BERITA TERBARU & SIDEBAR AGENDA / EDITOR -->
        <div class="border-t-2 border-navy-900 pt-6 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-0 items-start">

            <!-- Kolom Kiri: Daftar Berita Terbaru -->
            <section aria-labelledby="heading-terbaru" class="lg:col-span-8 lg:pr-8 lg:border-r lg:border-rule">
                <div class="flex items-baseline justify-between border-b border-rule pb-3 mb-6">
                    <h2 id="heading-terbaru" class="font-serif text-2xl font-bold text-navy-900 tracking-tight">
                        Berita Terbaru
                    </h2>
                    <a href="{{ route('news.index') }}" data-spa-link
                       class="text-xs font-semibold uppercase tracking-[0.1em] text-navy-800 hover:underline transition">
                        Semua Berita &rarr;
                    </a>
                </div>

                @if($latestArticles->isNotEmpty())
                    @php
                        $leadLatest = $latestArticles->first();
                        $restLatest = $latestArticles->skip(1);
                    @endphp

                    <!-- Berita Terbaru Pertama (Sorotan Arus Berita) -->
                    <article class="group pb-6 {{ $restLatest->isNotEmpty() ? 'mb-6 border-b border-rule' : '' }}">
                        <div class="{{ $leadLatest->thumbnail ? 'grid grid-cols-1 sm:grid-cols-12 gap-5 items-start' : '' }}">
                            @if($leadLatest->thumbnail)
                                <a href="{{ route('articles.show', $leadLatest->slug) }}" data-spa-link
                                   class="sm:col-span-5 block aspect-16/10 bg-slate-100 border border-rule overflow-hidden">
                                    <img
                                        src="{{ asset('storage/' . $leadLatest->thumbnail) }}"
                                        alt="{{ $leadLatest->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300"
                                        loading="lazy"
                                    >
                                </a>
                            @endif

                            <div class="{{ $leadLatest->thumbnail ? 'sm:col-span-7' : 'max-w-3xl' }}">
                                <div class="flex flex-wrap items-center gap-2 text-xs mb-2">
                                    <a href="{{ route('news.category', $leadLatest->category->slug) }}" data-spa-link
                                       class="font-bold uppercase tracking-[0.12em] text-navy-800 hover:underline">
                                        {{ $leadLatest->category->name }}
                                    </a>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <time datetime="{{ $leadLatest->published_at?->toIso8601String() }}" class="text-[11px] text-slate-500 tabular-nums">
                                        {{ $leadLatest->published_at?->translatedFormat('d M Y') }}
                                    </time>
                                </div>

                                <h3 class="font-serif text-xl sm:text-2xl font-bold text-navy-900 leading-snug">
                                    <a href="{{ route('articles.show', $leadLatest->slug) }}" data-spa-link class="hover:text-navy-700 transition">
                                        {{ $leadLatest->title }}
                                    </a>
                                </h3>

                                <p class="text-sm sm:text-[15px] text-slate-600 mt-2.5 leading-relaxed">
                                    {{ $leadLatest->excerpt }}
                                </p>

                                <div class="mt-3.5 flex flex-wrap items-center gap-2.5 text-xs text-slate-500 tabular-nums">
                                    <span>Oleh <a href="{{ route('editors.show', $leadLatest->author->username) }}" data-spa-link class="font-medium text-slate-800 hover:text-navy-900 hover:underline">{{ $leadLatest->author->name }}</a></span>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <span>{{ $leadLatest->reading_time }} menit baca</span>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <span>{{ number_format($leadLatest->views) }}x dibaca</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Daftar Berita Terbaru Lainnya -->
                    @if($restLatest->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                            @foreach($restLatest as $article)
                                <article class="group pb-5 border-b border-rule flex flex-col justify-between">
                                    <div>
                                        @if($article->thumbnail)
                                            <a href="{{ route('articles.show', $article->slug) }}" data-spa-link
                                               class="block aspect-16/10 bg-slate-100 border border-rule overflow-hidden mb-3">
                                                <img
                                                    src="{{ asset('storage/' . $article->thumbnail) }}"
                                                    alt="{{ $article->title }}"
                                                    class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300"
                                                    loading="lazy"
                                                >
                                            </a>
                                        @endif

                                        <div class="flex items-center justify-between gap-2 text-[11px] mb-1.5">
                                            <a href="{{ route('news.category', $article->category->slug) }}" data-spa-link
                                               class="font-bold uppercase tracking-[0.12em] text-navy-800 hover:underline">
                                                {{ $article->category->name }}
                                            </a>
                                            <time datetime="{{ $article->published_at?->toIso8601String() }}" class="text-slate-500 tabular-nums">
                                                {{ $article->published_at?->translatedFormat('d M Y') }}
                                            </time>
                                        </div>

                                        <h3 class="font-serif text-lg font-bold text-navy-900 leading-snug">
                                            <a href="{{ route('articles.show', $article->slug) }}" data-spa-link class="hover:text-navy-700 transition">
                                                {{ $article->title }}
                                            </a>
                                        </h3>

                                        <p class="text-sm text-slate-600 mt-2 line-clamp-2 leading-relaxed">
                                            {{ $article->excerpt }}
                                        </p>
                                    </div>

                                    <div class="mt-3 pt-2 flex items-center justify-between gap-2 text-xs text-slate-500 tabular-nums">
                                        <a href="{{ route('editors.show', $article->author->username) }}" data-spa-link class="truncate font-medium text-slate-700 hover:text-navy-900 hover:underline">
                                            {{ $article->author->name }}
                                        </a>
                                        <span class="text-[11px] shrink-0">{{ $article->reading_time }} menit &bull; {{ number_format($article->views) }}x</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="text-slate-500 text-sm py-10 text-center border border-rule bg-slate-50">
                        Belum ada berita terbaru yang diterbitkan.
                    </p>
                @endif
            </section>

            <!-- Kolom Kanan: Agenda Sekolah & Editor Terpilih -->
            <aside class="lg:col-span-4 lg:pl-8 space-y-10">

                <!-- Agenda Sekolah -->
                <section aria-labelledby="heading-agenda">
                    <div class="flex items-baseline justify-between border-b border-navy-900 pb-2.5 mb-4">
                        <h2 id="heading-agenda" class="font-serif text-lg font-bold text-navy-900">
                            Agenda Sekolah
                        </h2>
                        <a href="{{ route('agendas.index') }}" data-spa-link
                           class="text-xs font-semibold text-navy-800 hover:underline transition">
                            Semua &rarr;
                        </a>
                    </div>

                    <div class="divide-y divide-rule">
                        @forelse($upcomingAgendas as $agenda)
                            <div class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5">
                                <div class="w-12 py-1.5 text-center border border-navy-900 bg-white shrink-0">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-navy-700">
                                        {{ $agenda->event_date->translatedFormat('M') }}
                                    </span>
                                    <span class="block font-serif font-black text-lg leading-tight text-navy-900 tabular-nums">
                                        {{ $agenda->event_date->format('d') }}
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-semibold text-sm text-navy-900 leading-snug">
                                        {{ $agenda->title }}
                                    </h3>
                                    @if($agenda->start_time)
                                        <p class="text-[11px] text-navy-700 font-medium mt-1 tabular-nums">
                                            {{ \Illuminate\Support\Str::substr($agenda->start_time, 0, 5) }} WIB
                                        </p>
                                    @endif
                                    <p class="text-xs text-slate-500 mt-0.5 leading-snug">
                                        {{ $agenda->location }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 py-4">
                                Belum ada jadwal agenda mendatang.
                            </p>
                        @endforelse
                    </div>
                </section>

                <!-- Editor Terpilih -->
                <section aria-labelledby="heading-editor" class="bg-slate-50/70 border border-rule border-t-2 border-t-navy-900 p-5">
                    <div class="border-b border-rule pb-3 mb-3">
                        <h2 id="heading-editor" class="font-serif text-lg font-bold text-navy-900">
                            Editor Terpilih
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Tim redaksi aktif BM3 Newsroom
                        </p>
                    </div>

                    <ul class="grid grid-cols-2 lg:grid-cols-1 gap-3 lg:gap-0 lg:divide-y lg:divide-rule">
                        @foreach($featuredEditors as $editor)
                            <li class="p-3 lg:px-0 lg:py-3.5 lg:first:pt-1 lg:last:pb-0 border border-rule lg:border-0 bg-white lg:bg-transparent flex flex-col sm:flex-row lg:flex-row items-start gap-2.5 sm:gap-3">
                                <a href="{{ route('editors.show', $editor->username) }}" data-spa-link class="w-9 h-9 rounded-xs bg-navy-900 text-white font-serif font-bold text-sm flex items-center justify-center overflow-hidden shrink-0">
                                    @if($editor->avatar)
                                        <img src="{{ asset('storage/' . $editor->avatar) }}" alt="{{ $editor->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($editor->name, 0, 1)) }}
                                    @endif
                                </a>
                                <div class="min-w-0 flex-1 w-full">
                                    <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-0.5 sm:gap-2">
                                        <a href="{{ route('editors.show', $editor->username) }}" data-spa-link class="font-semibold text-xs sm:text-sm text-navy-900 truncate hover:underline">
                                            {{ $editor->name }}
                                        </a>
                                        <span class="text-[11px] text-slate-500 shrink-0 tabular-nums">
                                            {{ $editor->articles_count }} berita
                                        </span>
                                    </div>
                                    <p class="text-[11px] sm:text-xs text-slate-600 mt-1 line-clamp-2 leading-relaxed">
                                        {{ $editor->bio ?: 'Tim Redaksi SMK Bina Mandiri Multimedia' }}
                                    </p>
                                    @if($editor->category)
                                        <span class="inline-block mt-1.5 text-[10px] font-bold uppercase tracking-wider text-navy-800 bg-navy-50 px-1.5 py-0.5 border border-navy-100">
                                            {{ $editor->category->name }}
                                        </span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

            </aside>
        </div>
    </div>
@endsection

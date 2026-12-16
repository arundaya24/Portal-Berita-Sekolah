@extends('layouts.public')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-14">

        <!-- SECTION 1: BERITA PILIHAN (HEADLINE EDITORIAL) -->
        @if($featuredArticles->isNotEmpty())
            @php $lead = $featuredArticles->first();
            $subFeatured = $featuredArticles->skip(1); @endphp
            <section aria-labelledby="heading-pilihan">
                <div class="flex items-center justify-between border-b-2 border-navy-900 pb-2.5 mb-6">
                    <h1 id="heading-pilihan" class="font-serif text-xl sm:text-2xl font-bold text-navy-900 tracking-tight">
                        Berita Pilihan Redaksi
                    </h1>
                    <span class="text-xs font-semibold uppercase tracking-wider text-navy-700">Sorotan Utama</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Berita Utama Besar -->
                    <article
                        class="lg:col-span-7 group border border-slate-200 rounded-xl overflow-hidden bg-white flex flex-col">
                        <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link
                            class="block aspect-16/9 bg-slate-100 overflow-hidden relative">
                            @if($lead->thumbnail)
                                <img src="{{ asset('storage/' . $lead->thumbnail) }}" alt="{{ $lead->title }}"
                                    class="w-full h-full object-cover group-hover:scale-102 transition duration-300">
                            @else
                                <div
                                    class="w-full h-full bg-linear-to-br from-navy-800 via-navy-900 to-slate-900 flex items-center justify-center p-8">
                                    <span class="font-serif font-black text-2xl text-white/90 tracking-wider">BM3 NEWSROOM
                                        HEADLINE</span>
                                </div>
                            @endif
                            <span class="absolute top-4 left-4 bg-navy-900 text-white text-xs font-semibold px-3 py-1 rounded">
                                {{ $lead->category->name }}
                            </span>
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-xs text-slate-500 mb-2">
                                    <span>{{ $lead->published_at?->translatedFormat('l, d F Y') }}</span>
                                    <span class="mx-1.5">&bull;</span>
                                    <span class="font-medium text-slate-700">{{ $lead->author->name }}</span>
                                </div>
                                <h2
                                    class="font-serif text-2xl sm:text-3xl font-bold text-navy-900 leading-tight group-hover:text-navy-700 transition">
                                    <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link>{{ $lead->title }}</a>
                                </h2>
                                <p class="text-slate-600 text-sm sm:text-base mt-3 leading-relaxed">
                                    {{ $lead->excerpt }}
                                </p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-slate-100">
                                <a href="{{ route('articles.show', $lead->slug) }}" data-spa-link
                                    class="text-sm font-semibold text-navy-800 hover:underline">
                                    Baca liputan selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    </article>

                    <!-- Berita Pilihan Pendamping -->
                    <div class="lg:col-span-5 flex flex-col gap-5">
                        @foreach($subFeatured as $item)
                            <article
                                class="group bg-white border border-slate-200 rounded-xl p-5 hover:border-navy-700/40 transition flex flex-col justify-between flex-1">
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-2">
                                        <span
                                            class="font-bold uppercase tracking-wider text-navy-700">{{ $item->category->name }}</span>
                                        <span class="text-slate-400">{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <h3
                                        class="font-serif text-lg font-bold text-navy-900 leading-snug group-hover:text-navy-700 transition">
                                        <a href="{{ route('articles.show', $item->slug) }}" data-spa-link>{{ $item->title }}</a>
                                    </h3>
                                    <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $item->excerpt }}</p>
                                </div>
                                <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                                    Oleh <span class="font-medium text-slate-700">{{ $item->author->name }}</span>
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- SECTION 2: BERITA TERBARU & SIDEBAR AGENDA -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kolom Kiri: Berita Terbaru -->
            <section aria-labelledby="heading-terbaru" class="lg:col-span-8">
                <div class="flex items-center justify-between border-b-2 border-navy-900 pb-2.5 mb-6">
                    <h2 id="heading-terbaru" class="font-serif text-xl sm:text-2xl font-bold text-navy-900">Berita Terbaru
                    </h2>
                    <a href="{{ route('articles.index') }}" data-spa-link
                        class="text-xs font-semibold text-navy-800 hover:underline">
                        Lihat Semua Berita &rarr;
                    </a>
                </div>

                @if($latestArticles->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($latestArticles as $article)
                            <x-article-card :article="$article" />
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500 text-sm py-8 text-center border border-slate-200 rounded-xl">Belum ada berita
                        terbaru yang diterbitkan.</p>
                @endif
            </section>

            <!-- Kolom Kanan: Agenda Sekolah & Editor Terpilih -->
            <aside class="lg:col-span-4 space-y-8">
                <!-- Agenda Sekolah -->
                <section aria-labelledby="heading-agenda" class="bg-slate-50 border border-slate-200 rounded-xl p-6">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                        <h2 id="heading-agenda" class="font-serif text-lg font-bold text-navy-900">Agenda Sekolah</h2>
                        <a href="{{ route('agendas.index') }}" data-spa-link
                            class="text-xs font-semibold text-navy-700 hover:underline">Semua</a>
                    </div>

                    <div class="space-y-4">
                        @forelse($upcomingAgendas as $agenda)
                            <div class="flex items-start gap-3.5 bg-white border border-slate-200/80 rounded-lg p-3.5">
                                <div class="w-12 text-center bg-navy-800 text-white rounded-md py-1.5 shrink-0">
                                    <span
                                        class="block text-[10px] uppercase font-bold tracking-wider">{{ $agenda->event_date->translatedFormat('M') }}</span>
                                    <span
                                        class="block font-serif font-bold text-lg leading-tight">{{ $agenda->event_date->format('d') }}</span>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-sm text-navy-900 leading-snug">{{ $agenda->title }}</h3>
                                    <p class="text-xs text-slate-500 mt-1">{{ $agenda->location }}</p>
                                    @if($agenda->start_time)
                                        <p class="text-[11px] text-navy-700 font-medium mt-0.5">
                                            Pukul {{ \Illuminate\Support\Str::substr($agenda->start_time, 0, 5) }} WIB
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 text-center py-4">Belum ada jadwal agenda mendatang.</p>
                        @endforelse
                    </div>
                </section>

                <!-- Daftar Editor Terpilih -->
                <section aria-labelledby="heading-editor" class="bg-white border border-slate-200 rounded-xl p-6">
                    <div class="border-b border-slate-100 pb-3 mb-4">
                        <h2 id="heading-editor" class="font-serif text-lg font-bold text-navy-900">Editor Terpilih</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Tim redaksi aktif BM3 Newsroom</p>
                    </div>

                    <ul class="divide-y divide-slate-100">
                        @foreach($featuredEditors as $editor)
                            <li class="py-3 first:pt-0 last:pb-0 flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-navy-800 text-white font-serif font-bold text-sm flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($editor->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-navy-900 truncate">{{ $editor->name }}</p>
                                        <span class="text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded shrink-0">
                                            {{ $editor->articles_count }} berita
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">
                                        {{ $editor->bio ?: 'Tim Redaksi SMK Bina Mandiri Multimedia' }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </aside>
        </div>
    </div>
@endsection

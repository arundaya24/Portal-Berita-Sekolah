<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', $siteSettings['site_description'] ?? 'Portal Berita Resmi SMK Bina Mandiri Multimedia')">
    <link rel="canonical" href="{{ url()->current() }}">
    @if(\Illuminate\Support\Facades\Route::has('feed'))
        <link rel="alternate" type="application/rss+xml" title="{{ $siteSettings['site_name'] ?? 'BM3 Newsroom' }} RSS Feed" href="{{ route('feed') }}">
    @endif
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] ?? 'BM3 Newsroom' }}">
    <meta property="og:title" content="@yield('title', ($siteSettings['site_name'] ?? 'BM3 Newsroom'))">
    <meta property="og:description" content="@yield('meta_description', $siteSettings['site_description'] ?? 'Portal Berita Resmi SMK Bina Mandiri Multimedia')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    @stack('head')
    <title>@yield('title', ($siteSettings['site_name'] ?? 'BM3 Newsroom') . ' — ' . ($siteSettings['site_tagline'] ?? 'SMK Bina Mandiri Multimedia'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var size = localStorage.getItem('bm3_a11y_size');
                if (size === 'lg') document.documentElement.classList.add('a11y-text-lg');
                if (size === 'xl') document.documentElement.classList.add('a11y-text-xl');
                if (localStorage.getItem('bm3_a11y_contrast') === '1') {
                    document.documentElement.classList.add('a11y-high-contrast');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800 font-sans antialiased flex flex-col m-0 p-0" x-data="{ mobileMenu: false }">

    <!-- Aksesibilitas: Skip to Main Content (fixed offscreen agar tidak memengaruhi tinggi dokumen) -->
    <a href="#app-main" class="skip-link">
        Langsung ke konten utama
    </a>

    <!-- Top Information Bar -->
    <div class="bg-navy-900 text-slate-200 text-xs border-b border-navy-800 shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5 truncate">
                <time datetime="{{ now()->toDateString() }}" class="font-medium text-white">
                    {{ now()->translatedFormat('l, d F Y') }}
                </time>
                <span class="text-slate-500 hidden sm:inline" aria-hidden="true">|</span>
                <span class="text-slate-300 hidden sm:inline">Edisi Digital &bull; SMK Bina Mandiri Multimedia</span>
            </div>
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <!-- Panel Aksesibilitas Cepat (Ukuran Teks & Kontras Tinggi) -->
                <div
                    class="relative"
                    x-data="{
                        openA11y: false,
                        textSize: localStorage.getItem('bm3_a11y_size') || 'normal',
                        highContrast: localStorage.getItem('bm3_a11y_contrast') === '1',
                        setSize(size) {
                            this.textSize = size;
                            document.documentElement.classList.remove('a11y-text-lg', 'a11y-text-xl');
                            if (size === 'lg') document.documentElement.classList.add('a11y-text-lg');
                            if (size === 'xl') document.documentElement.classList.add('a11y-text-xl');
                            localStorage.setItem('bm3_a11y_size', size);
                        },
                        toggleContrast() {
                            this.highContrast = !this.highContrast;
                            document.documentElement.classList.toggle('a11y-high-contrast', this.highContrast);
                            localStorage.setItem('bm3_a11y_contrast', this.highContrast ? '1' : '0');
                        },
                        resetA11y() {
                            this.setSize('normal');
                            this.highContrast = false;
                            document.documentElement.classList.remove('a11y-high-contrast');
                            localStorage.removeItem('bm3_a11y_size');
                            localStorage.removeItem('bm3_a11y_contrast');
                        }
                    }"
                    @click.outside="openA11y = false"
                    @keydown.escape.window="openA11y = false"
                >
                    <button
                        type="button"
                        @click="openA11y = !openA11y"
                        :aria-expanded="openA11y"
                        aria-label="Pengaturan aksesibilitas teks dan kontras"
                        class="text-slate-200 hover:text-white transition font-medium inline-flex items-center gap-1 cursor-pointer"
                    >
                        <span>Aksesibilitas</span>
                    </button>

                    <div
                        x-show="openA11y"
                        x-cloak
                        role="dialog"
                        aria-label="Pengaturan Aksesibilitas"
                        class="absolute right-0 mt-2 w-64 bg-white text-slate-800 border border-slate-300 shadow-lg p-4 z-50"
                    >
                        <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-200">
                            <span class="text-xs font-bold uppercase tracking-wider text-navy-900">Aksesibilitas</span>
                            <button type="button" @click="resetA11y()" class="text-[11px] font-semibold text-navy-700 hover:underline cursor-pointer">
                                Reset
                            </button>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <p class="text-[11px] font-semibold text-slate-600 mb-1.5">Ukuran Teks</p>
                                <div class="grid grid-cols-3 gap-1.5">
                                    <button type="button" @click="setSize('normal')"
                                        :class="textSize === 'normal' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-300 hover:border-navy-800'"
                                        class="py-1 text-xs font-semibold border cursor-pointer">Normal</button>
                                    <button type="button" @click="setSize('lg')"
                                        :class="textSize === 'lg' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-300 hover:border-navy-800'"
                                        class="py-1 text-xs font-semibold border cursor-pointer">Besar</button>
                                    <button type="button" @click="setSize('xl')"
                                        :class="textSize === 'xl' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-300 hover:border-navy-800'"
                                        class="py-1 text-xs font-semibold border cursor-pointer">Ekstra</button>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-100">
                                <button
                                    type="button"
                                    @click="toggleContrast()"
                                    :aria-pressed="highContrast"
                                    :class="highContrast ? 'bg-navy-900 text-white border-navy-900' : 'bg-slate-50 text-slate-800 border-slate-300 hover:border-navy-800'"
                                    class="w-full py-1.5 px-3 text-xs font-semibold border flex items-center justify-between cursor-pointer"
                                >
                                    <span>Mode Kontras Tinggi</span>
                                    <span x-text="highContrast ? 'AKTIF' : 'OFF'">OFF</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <span class="text-slate-600" aria-hidden="true">|</span>

                <a href="{{ route('admin.login') }}" class="text-slate-200 hover:text-white transition font-medium underline-offset-4 hover:underline">
                    {{ auth()->check() ? 'Dashboard Redaksi' : 'Login Redaksi' }}
                </a>
            </div>
        </div>
    </div>

    <!-- Sticky Editorial Navigation -->
    <header class="sticky top-0 z-40 bg-white border-b border-rule shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-6">
                <a href="{{ route('home') }}" data-spa-link class="flex items-center gap-3 shrink-0 group">
                    <span class="w-9 h-9 rounded-xs bg-navy-900 text-white font-serif font-extrabold text-xl flex items-center justify-center tracking-tight">B</span>
                    <div>
                        <span class="font-serif font-extrabold text-xl sm:text-[22px] text-navy-900 tracking-tight block leading-none group-hover:text-navy-700 transition">
                            {{ $siteSettings['site_name'] ?? 'BM3 Newsroom' }}
                        </span>
                        <span class="text-[10px] uppercase tracking-[0.16em] text-slate-500 font-semibold block mt-1">
                            SMK Bina Mandiri Multimedia
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-stretch h-16 gap-6 text-[13px] font-semibold" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}" data-spa-link
                       class="inline-flex items-center border-b-2 transition {{ request()->routeIs('home') ? 'text-navy-900 border-navy-900' : 'text-slate-600 border-transparent hover:text-navy-900' }}">
                        Beranda
                    </a>
                    @if(\Illuminate\Support\Facades\Route::has('news.index'))
                        <a href="{{ route('news.index') }}" data-spa-link
                           class="inline-flex items-center border-b-2 transition {{ (request()->routeIs('articles.index') || request()->routeIs('news.index')) ? 'text-navy-900 border-navy-900' : 'text-slate-600 border-transparent hover:text-navy-900' }}">
                            Semua Berita
                        </a>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('news.category') && $navCategories->isNotEmpty())
                        <div class="relative flex items-stretch" x-data="{ openCat: false }" @click.outside="openCat = false" @keydown.escape.window="openCat = false">
                            <button
                                type="button"
                                @click="openCat = !openCat"
                                :aria-expanded="openCat"
                                data-nav-category-trigger
                                class="inline-flex items-center gap-1 border-b-2 transition whitespace-nowrap cursor-pointer {{ (request()->is('kategori/*') || request()->is('news/*')) ? 'text-navy-900 border-navy-900' : 'text-slate-600 border-transparent hover:text-navy-900' }}"
                            >
                                <span>Kategori Kami</span>
                                <svg class="w-3.5 h-3.5 transition-transform" :class="openCat ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div
                                x-show="openCat"
                                x-cloak
                                class="absolute left-0 top-full w-56 bg-white border border-slate-200 shadow-md py-1.5 z-50"
                            >
                                @foreach($navCategories as $cat)
                                    <a href="{{ route('news.category', $cat->slug) }}"
                                       data-spa-link
                                       @click="openCat = false"
                                       class="block px-4 py-2 text-xs font-semibold transition {{ (request()->is('kategori/' . $cat->slug) || request()->is('news/' . $cat->slug)) ? 'bg-navy-50 text-navy-900' : 'text-slate-700 hover:bg-slate-50 hover:text-navy-900' }}">
                                        {{ $cat->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('agendas.index'))
                        <a href="{{ route('agendas.index') }}" data-spa-link
                           class="inline-flex items-center border-b-2 transition whitespace-nowrap {{ request()->routeIs('agendas.index') ? 'text-navy-900 border-navy-900' : 'text-slate-600 border-transparent hover:text-navy-900' }}">
                            Agenda Sekolah
                        </a>
                    @endif
                </nav>

                <!-- Search & Mobile Trigger -->
                <div class="flex items-center gap-2">
                    @if(\Illuminate\Support\Facades\Route::has('news.index'))
                    <form action="{{ route('news.index') }}" method="GET" data-spa-search-form class="hidden lg:flex items-center border border-rule bg-paper focus-within:bg-white focus-within:border-navy-800 rounded-xs transition">
                        <label for="nav-search" class="sr-only">Cari berita</label>
                        <input
                            id="nav-search"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari arsip berita..."
                            class="w-44 focus:w-52 transition-all bg-transparent px-3 py-1.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none"
                        >
                        <button type="submit" aria-label="Cari" class="px-2.5 py-1.5 text-slate-500 hover:text-navy-900 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </form>
                    @endif

                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="md:hidden p-2 rounded-xs text-slate-700 hover:bg-paper transition"
                        aria-label="Buka menu navigasi"
                        :aria-expanded="mobileMenu"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-nav-drawer" x-show="mobileMenu" x-cloak class="md:hidden border-t border-rule bg-white px-4 pt-3 pb-5 space-y-1">
            @if(\Illuminate\Support\Facades\Route::has('news.index'))
                <form action="{{ route('news.index') }}" method="GET" data-spa-search-form class="pb-3 flex items-center gap-2">
                    <label for="mobile-nav-search" class="sr-only">Cari berita</label>
                    <input id="mobile-nav-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari arsip berita..." class="flex-1 rounded-xs border border-rule bg-paper px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-navy-800 focus:outline-none">
                    <button type="submit" class="px-3.5 py-2 rounded-xs bg-navy-900 text-white text-xs font-semibold">Cari</button>
                </form>
            @endif
            <a href="{{ route('home') }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm border-b border-slate-100 {{ request()->routeIs('home') ? 'font-semibold text-navy-900' : 'text-slate-700' }}">Beranda</a>
            @if(\Illuminate\Support\Facades\Route::has('news.index'))
                <a href="{{ route('news.index') }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm border-b border-slate-100 {{ (request()->routeIs('articles.index') || request()->routeIs('news.index')) ? 'font-semibold text-navy-900' : 'text-slate-700' }}">Semua Berita</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('news.category'))
                @foreach($navCategories as $cat)
                    <a href="{{ route('news.category', $cat->slug) }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm border-b border-slate-100 {{ (request()->is('kategori/' . $cat->slug) || request()->is('news/' . $cat->slug)) ? 'font-semibold text-navy-900' : 'text-slate-700' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            @endif
            @if(\Illuminate\Support\Facades\Route::has('agendas.index'))
                <a href="{{ route('agendas.index') }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm {{ request()->routeIs('agendas.index') ? 'font-semibold text-navy-900' : 'text-slate-700' }}">Agenda Sekolah</a>
            @endif
        </div>
    </header>

    <!-- Kontainer Utama Halaman Publik (Target Transisi JS SPA) -->
    <main id="app-main" tabindex="-1" class="flex-1 w-full outline-none scroll-mt-20 transition-opacity duration-150">
        @yield('content')
    </main>

    <!-- Footer Editorial -->
    <footer class="bg-navy-900 text-slate-300 border-t-4 border-navy-800 mt-14 shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-navy-800">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-8 h-8 rounded-xs bg-white text-navy-900 font-serif font-extrabold text-base flex items-center justify-center">B</span>
                        <span class="font-serif font-bold text-lg text-white tracking-tight">{{ $siteSettings['site_name'] ?? 'BM3 Newsroom' }}</span>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed max-w-md">
                        {{ $siteSettings['site_description'] ?? 'Portal berita dan agenda resmi SMK Bina Mandiri Multimedia.' }}
                    </p>
                    @if(!empty($siteSettings['school_address']))
                        <p class="text-xs text-slate-400 mt-3">{{ $siteSettings['school_address'] }}</p>
                    @endif
                </div>

                <div class="md:col-span-4">
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-300 mb-3">Rubrik Berita</h2>
                    <ul class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                        @if(\Illuminate\Support\Facades\Route::has('news.index'))
                            <li><a href="{{ route('news.index') }}" data-spa-link class="hover:text-white transition">Semua Berita</a></li>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('news.category'))
                            @foreach($navCategories as $cat)
                                <li>
                                    <a href="{{ route('news.category', $cat->slug) }}" data-spa-link class="hover:text-white transition">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('agendas.index'))
                            <li><a href="{{ route('agendas.index') }}" data-spa-link class="hover:text-white transition">Agenda Sekolah</a></li>
                        @endif
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-300 mb-3">Kanal Resmi</h2>
                    <p class="text-xs text-slate-400 mb-4 leading-relaxed">Ikuti publikasi resmi SMK Bina Mandiri Multimedia di media sosial.</p>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ $siteSettings['twitter_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter Resmi BM3"
                           class="px-3 py-1.5 rounded-xs border border-navy-700 bg-navy-800 hover:bg-navy-700 text-white text-xs font-medium transition">
                            Twitter
                        </a>
                        <a href="{{ $siteSettings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook Resmi BM3"
                           class="px-3 py-1.5 rounded-xs border border-navy-700 bg-navy-800 hover:bg-navy-700 text-white text-xs font-medium transition">
                            Facebook
                        </a>
                        <a href="{{ $siteSettings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram Resmi BM3"
                           class="px-3 py-1.5 rounded-xs border border-navy-700 bg-navy-800 hover:bg-navy-700 text-white text-xs font-medium transition">
                            Instagram
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <span>Hak cipta © 2016 - {{ date('Y') }} Semua hak dilindungi</span>
                <span>SMK Bina Mandiri Multimedia &bull; Redaksi Digital</span>
            </div>
        </div>
    </footer>

    <x-bm3-ai-widget />
</body>
</html>

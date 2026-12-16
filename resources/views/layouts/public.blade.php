<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', $siteSettings['site_description'] ?? 'Portal Berita Resmi SMK Bina Mandiri Multimedia')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] ?? 'BM3 Newsroom' }}">
    <meta property="og:title" content="@yield('title', ($siteSettings['site_name'] ?? 'BM3 Newsroom'))">
    <meta property="og:description" content="@yield('meta_description', $siteSettings['site_description'] ?? 'Portal Berita Resmi SMK Bina Mandiri Multimedia')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    @stack('head')
    <title>@yield('title', ($siteSettings['site_name'] ?? 'BM3 Newsroom') . ' — ' . ($siteSettings['site_tagline'] ?? 'SMK Bina Mandiri Multimedia'))</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800 font-sans antialiased flex flex-col" x-data="{ mobileMenu: false }">

    <!-- Aksesibilitas: Skip to Main Content -->
    <a href="#app-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-navy-900 focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:text-sm focus:font-semibold">
        Langsung ke konten utama
    </a>


    <!-- Top Editorial Bar -->
    <div class="bg-navy-900 text-slate-200 text-xs border-b border-navy-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between">
            <span>{{ now()->translatedFormat('l, d F Y') }} &bull; Edisi Digital</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.login') }}" class="hover:text-white transition font-medium">
                    {{ auth()->check() ? 'Dashboard Redaksi' : 'Login Redaksi' }}
                </a>
            </div>
        </div>
    </div>

    <!-- Sticky Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" data-spa-link class="flex items-center gap-3 shrink-0">
                    <span class="w-10 h-10 rounded-lg bg-navy-800 text-white font-serif font-black text-xl flex items-center justify-center shadow-2xs">B</span>
                    <div>
                        <span class="font-serif font-black text-xl text-navy-900 tracking-tight block leading-none">
                            {{ $siteSettings['site_name'] ?? 'BM3 Newsroom' }}
                        </span>
                        <span class="text-[11px] uppercase tracking-widest text-slate-500 font-semibold block mt-1">
                            SMK Bina Mandiri Multimedia
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-semibold" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}" data-spa-link
                       class="py-1 transition {{ request()->routeIs('home') ? 'text-navy-900 border-b-2 border-navy-800' : 'text-slate-600 hover:text-navy-900' }}">
                        Beranda
                    </a>
                    @if(\Illuminate\Support\Facades\Route::has('articles.index'))
                        <a href="{{ route('articles.index') }}" data-spa-link
                           class="py-1 transition {{ request()->routeIs('articles.index') ? 'text-navy-900 border-b-2 border-navy-800' : 'text-slate-600 hover:text-navy-900' }}">
                            Semua Berita
                        </a>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('articles.category'))
                        @foreach($navCategories->take(4) as $cat)
                            <a href="{{ route('articles.category', $cat->slug) }}" data-spa-link
                               class="py-1 transition {{ request()->is('kategori/' . $cat->slug) ? 'text-navy-900 border-b-2 border-navy-800' : 'text-slate-600 hover:text-navy-900' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('agendas.index'))
                        <a href="{{ route('agendas.index') }}" data-spa-link
                           class="py-1 transition {{ request()->routeIs('agendas.index') ? 'text-navy-900 border-b-2 border-navy-800' : 'text-slate-600 hover:text-navy-900' }}">
                            Agenda Sekolah
                        </a>
                    @endif
                </nav>

                <!-- Search & Mobile Trigger -->
                <div class="flex items-center gap-2">
                    @if(\Illuminate\Support\Facades\Route::has('articles.index'))
                    <form action="{{ route('articles.index') }}" method="GET" class="hidden lg:flex items-center">
                        <label for="nav-search" class="sr-only">Cari berita</label>
                        <input
                            id="nav-search"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari berita..."
                            class="w-44 focus:w-56 transition-all rounded-full border border-slate-300 bg-slate-50 px-3.5 py-1.5 text-xs text-slate-800 focus:bg-white focus:border-navy-700 focus:outline-none"
                        >
                    </form>
                    @endif

                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="md:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100"
                        aria-label="Buka menu navigasi"
                        :aria-expanded="mobileMenu"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div x-show="mobileMenu" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5 space-y-2">
            @if(\Illuminate\Support\Facades\Route::has('articles.index'))
                <form action="{{ route('articles.index') }}" method="GET" class="pb-2">
                    <label for="mobile-nav-search" class="sr-only">Cari berita</label>
                    <input id="mobile-nav-search" type="search" name="q" placeholder="Cari berita..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </form>
            @endif
            <a href="{{ route('home') }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm font-semibold text-navy-900">Beranda</a>
            @if(\Illuminate\Support\Facades\Route::has('articles.index'))
                <a href="{{ route('articles.index') }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm font-medium text-slate-700">Semua Berita</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('articles.category'))
                @foreach($navCategories as $cat)
                    <a href="{{ route('articles.category', $cat->slug) }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm font-medium text-slate-700">
                        {{ $cat->name }}
                    </a>
                @endforeach
            @endif
            @if(\Illuminate\Support\Facades\Route::has('agendas.index'))
                <a href="{{ route('agendas.index') }}" data-spa-link @click="mobileMenu = false" class="block py-2 text-sm font-medium text-slate-700">Agenda Sekolah</a>
            @endif
        </div>
    </header>

    <!-- Kontainer Utama Halaman Publik (Target Transisi JS SPA) -->
    <main id="app-main" class="flex-1 transition-opacity duration-200">
        @yield('content')
    </main>

    <!-- Footer Editorial -->
    <footer class="bg-navy-900 text-slate-300 border-t border-navy-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-navy-800">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-8 h-8 rounded bg-white text-navy-900 font-serif font-black text-base flex items-center justify-center">B</span>
                        <span class="font-serif font-bold text-lg text-white">{{ $siteSettings['site_name'] ?? 'BM3 Newsroom' }}</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        {{ $siteSettings['site_description'] ?? 'Portal berita dan agenda resmi SMK Bina Mandiri Multimedia.' }}
                    </p>
                    <p class="text-xs text-slate-400 mt-3">{{ $siteSettings['school_address'] ?? '' }}</p>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-white mb-3">Rubrik Berita</h2>
                    <ul class="space-y-2 text-sm">
                        @if(\Illuminate\Support\Facades\Route::has('articles.index'))
                            <li><a href="{{ route('articles.index') }}" data-spa-link class="hover:text-white transition">Semua Berita</a></li>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('articles.category'))
                            @foreach($navCategories as $cat)
                                <li>
                                    <a href="{{ route('articles.category', $cat->slug) }}" data-spa-link class="hover:text-white transition">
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

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-white mb-3">Ikuti Kami</h2>
                    <p class="text-sm text-slate-400 mb-4">Terhubung dengan kanal media sosial resmi SMK Bina Mandiri Multimedia.</p>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ $siteSettings['twitter_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter Resmi BM3"
                           class="px-3.5 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-xs font-semibold transition">
                            Twitter
                        </a>
                        <a href="{{ $siteSettings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook Resmi BM3"
                           class="px-3.5 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-xs font-semibold transition">
                            Facebook
                        </a>
                        <a href="{{ $siteSettings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram Resmi BM3"
                           class="px-3.5 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-xs font-semibold transition">
                            Instagram
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <span>&copy; {{ date('Y') }} Semua hak dilindungi.</span>
                <span>SMK Bina Mandiri Multimedia &bull; Redaksi Digital</span>
            </div>
        </div>
    </footer>
</body>
</html>

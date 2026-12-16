<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Ruang Redaksi BM3 Newsroom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 font-sans antialiased" x-data="{ sidebarOpen: false }">

    <!-- Top Header CMS -->
    <header class="sticky top-0 z-30 bg-navy-900 text-white border-b border-navy-800">
        <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-lg text-slate-300 hover:bg-navy-800 hover:text-white"
                    aria-label="Buka menu navigasi"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded bg-white text-navy-900 font-serif font-bold text-base flex items-center justify-center">B</span>
                    <div>
                        <span class="font-serif font-bold text-base tracking-tight block leading-none">BM3 Newsroom</span>
                        <span class="text-[10px] uppercase tracking-widest text-slate-300 block mt-0.5">Ruang Redaksi</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium text-slate-200 hover:text-white bg-navy-800 px-3 py-1.5 rounded-md transition">
                    <span>Lihat Website</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                <div class="flex items-center gap-3 border-l border-navy-700 pl-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-semibold text-white leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] uppercase tracking-wider text-slate-300 mt-1">{{ auth()->user()->role }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold bg-red-600/90 hover:bg-red-600 text-white px-3 py-1.5 rounded-md transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex min-h-[calc(100vh-4rem)]">
        <!-- Sidebar Navigasi -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:static inset-y-0 left-0 z-20 w-64 bg-white border-r border-slate-200 pt-16 lg:pt-0 transition-transform duration-200 flex flex-col justify-between"
        >
            <nav class="p-4 space-y-1" aria-label="Menu Administrasi">
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Redaksi</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900' }}">
                    <span>Dashboard</span>
                </a>

                @if(Route::has('admin.articles.index'))
                <a href="{{ route('admin.articles.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.articles.*') ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900' }}">
                    <span>Kelola Berita</span>
                </a>
                @endif

                @if(Route::has('admin.profile.edit'))
                <a href="{{ route('admin.profile.edit') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.profile.*') ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900' }}">
                    <span>Profil Saya</span>
                </a>
                @endif

                @if(auth()->user()->isAdmin())
                    <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Administrasi</p>

                    @if(Route::has('admin.categories.index'))
                    <a href="{{ route('admin.categories.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900' }}">
                        <span>Kategori Berita</span>
                    </a>
                    @endif

                    @if(Route::has('admin.agendas.index'))
                    <a href="{{ route('admin.agendas.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.agendas.*') ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900' }}">
                        <span>Agenda Sekolah</span>
                    </a>
                    @endif

                    @if(Route::has('admin.users.index'))
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900' }}">
                        <span>Kelola Editor</span>
                    </a>
                    @endif

                    @if(Route::has('admin.settings.edit'))
                    <a href="{{ route('admin.settings.edit') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900' }}">
                        <span>Pengaturan & Sosmed</span>
                    </a>
                    @endif
                @endif
            </nav>

            <div class="p-4 border-t border-slate-100 text-xs text-slate-400">
                Hak cipta &copy; 2016 - {{ date('Y') }}<br>BM3 Newsroom
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div role="status" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

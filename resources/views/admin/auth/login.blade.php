<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Redaksi — BM3 Newsroom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 font-sans antialiased flex flex-col justify-between">
    <header class="border-b border-slate-200 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3 group">
                <span class="w-9 h-9 rounded bg-navy-800 text-white font-serif font-bold text-lg flex items-center justify-center">B</span>
                <div>
                    <span class="font-serif font-bold text-lg text-navy-900 tracking-tight block leading-none">BM3 Newsroom</span>
                    <span class="text-[11px] uppercase tracking-wider text-slate-500 font-medium">SMK Bina Mandiri Multimedia</span>
                </div>
            </a>
            <a href="/" class="text-sm font-medium text-slate-600 hover:text-navy-800 transition">
                &larr; Kembali ke Portal Publik
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md bg-white border border-slate-200 rounded-xl shadow-sm p-8">
            <div class="border-b border-slate-100 pb-5 mb-6">
                <span class="inline-block text-xs font-semibold uppercase tracking-widest text-navy-700 bg-navy-50 px-2.5 py-1 rounded mb-2">
                    Sistem Manajemen Konten
                </span>
                <h1 class="font-serif text-2xl font-bold text-navy-900">Masuk ke Ruang Redaksi</h1>
                <p class="text-sm text-slate-500 mt-1">Gunakan akun Admin atau Editor resmi untuk mengelola publikasi.</p>
            </div>

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Contoh: admin26"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
                    >
                    @error('username')
                        <p class="mt-1.5 text-xs font-medium text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy-800 focus:ring-navy-700">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm py-2.5 px-4 rounded-lg transition cursor-pointer"
                >
                    Masuk ke Dashboard
                </button>
            </form>

            @if(isset($editors) && $editors->isNotEmpty())
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Logo Tim Redaksi &amp; Editor</p>
                    <div class="flex flex-wrap items-center gap-2.5">
                        @foreach($editors as $ed)
                            <div class="inline-flex items-center gap-2 pr-2.5 py-1 pl-1 rounded-lg border border-slate-200 bg-slate-50" title="{{ $ed->name }} ({{ $ed->role }})">
                                <span class="w-7 h-7 rounded bg-navy-900 text-white font-serif font-bold text-xs flex items-center justify-center overflow-hidden shrink-0">
                                    @if($ed->avatar)
                                        <img src="{{ asset('storage/' . $ed->avatar) }}" alt="{{ $ed->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($ed->name, 0, 1)) }}
                                    @endif
                                </span>
                                <span class="text-xs font-medium text-slate-700">{{ $ed->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
        Hak cipta &copy; 2016 - {{ date('Y') }} BM3 Newsroom &mdash; Semua hak dilindungi.
    </footer>
</body>
</html>

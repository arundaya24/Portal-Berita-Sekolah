<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>404 — Halaman Tidak Ditemukan | BM3 Newsroom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-white text-slate-800 font-sans antialiased flex flex-col justify-between m-0 p-0">
    <header class="border-b border-slate-200 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xs bg-navy-900 text-white font-serif font-bold text-lg flex items-center justify-center">B</span>
                <div>
                    <span class="font-serif font-black text-lg text-navy-900 tracking-tight block leading-none">BM3 Newsroom</span>
                    <span class="text-[10px] uppercase tracking-[0.16em] text-slate-500 font-semibold block mt-1">SMK Bina Mandiri Multimedia</span>
                </div>
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-16">
        <div class="max-w-lg w-full border border-slate-200 border-t-4 border-t-navy-900 bg-white p-8 sm:p-10">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-navy-700 mb-2">Kode Status 404</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-black text-navy-900 tracking-tight">
                Halaman Tidak Ditemukan
            </h1>
            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                Tautan berita, rubrik, atau halaman yang Anda tuju tidak tersedia atau telah dipindahkan oleh redaksi BM3 Newsroom.
            </p>

            <div class="mt-7 pt-5 border-t border-slate-200 flex flex-wrap items-center gap-3">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 bg-navy-900 hover:bg-navy-800 text-white text-xs sm:text-sm font-semibold transition">
                    &larr; Kembali ke Beranda Publik
                </a>
                <a href="{{ url('/admin') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 border border-slate-300 bg-white hover:border-navy-800 text-navy-900 text-xs sm:text-sm font-semibold transition">
                    Dashboard Redaksi
                </a>
            </div>
        </div>
    </main>

    <footer class="bg-navy-900 text-slate-400 text-xs py-5 px-4 text-center">
        Hak cipta &copy; 2016 - {{ date('Y') }} Semua hak dilindungi &bull; BM3 Newsroom
    </footer>
</body>
</html>

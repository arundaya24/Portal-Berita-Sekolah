@extends('layouts.admin')

@section('title', 'Dashboard Redaksi')

@section('content')
<div class="mb-6">
    <h1 class="font-serif text-2xl font-bold text-navy-900">Dashboard Redaksi</h1>
    <p class="text-sm text-slate-500 mt-1">
        Selamat datang kembali, <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span>. Berikut ringkasan aktivitas ruang redaksi BM3 Newsroom.
    </p>
</div>

<!-- GRID 3 PANEL WAJIB LOMBA: SEKILAS, AKTIVITAS, DRAF CEPAT -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

    <!-- PANEL 1: SEKILAS -->
    <section aria-labelledby="panel-sekilas" class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="border-b border-slate-100 pb-3.5 mb-4 flex items-center justify-between">
            <h2 id="panel-sekilas" class="font-serif text-lg font-bold text-navy-900">Sekilas</h2>
            <span class="text-[11px] font-semibold uppercase tracking-wider text-navy-700 bg-navy-50 px-2 py-0.5 rounded">
                {{ auth()->user()->isAdmin() ? 'Seluruh Portal' : 'Kontribusi Saya' }}
            </span>
        </div>

        <ul class="divide-y divide-slate-100 text-sm">
            <li class="py-3 flex items-center justify-between">
                <a href="{{ route('admin.articles.index', ['status' => 'published']) }}" class="text-slate-600 hover:text-navy-800 font-medium">
                    Berita Terbit
                </a>
                <span class="font-serif font-bold text-lg text-navy-900">{{ $glance['published_articles'] }}</span>
            </li>
            <li class="py-3 flex items-center justify-between">
                <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="text-slate-600 hover:text-navy-800 font-medium">
                    Draf Tersimpan
                </a>
                <span class="font-serif font-bold text-lg text-amber-700">{{ $glance['draft_articles'] }}</span>
            </li>
            <li class="py-3 flex items-center justify-between">
                <span class="text-slate-600 font-medium">Kategori Rubrik</span>
                <span class="font-serif font-bold text-lg text-navy-900">{{ $glance['categories_count'] }}</span>
            </li>
            <li class="py-3 flex items-center justify-between">
                <span class="text-slate-600 font-medium">Agenda Mendatang</span>
                <span class="font-serif font-bold text-lg text-navy-900">{{ $glance['upcoming_agendas'] }}</span>
            </li>
            @if(auth()->user()->isAdmin())
                <li class="py-3 flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Editor Aktif</span>
                    <span class="font-serif font-bold text-lg text-navy-900">{{ $glance['editors_count'] }}</span>
                </li>
            @endif
        </ul>

        <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Menggunakan <span class="font-semibold text-navy-800">BM3 Newsroom CMS</span> &bull; Role: <span class="uppercase font-semibold">{{ auth()->user()->role }}</span>
        </div>
    </section>

    <!-- PANEL 2: AKTIVITAS -->
    <section aria-labelledby="panel-aktivitas" class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="border-b border-slate-100 pb-3.5 mb-4 flex items-center justify-between">
            <h2 id="panel-aktivitas" class="font-serif text-lg font-bold text-navy-900">Aktivitas</h2>
            <span class="text-xs text-slate-400">Terbaru</span>
        </div>

        <div class="space-y-4">
            @forelse($activities as $log)
                <div class="flex items-start gap-3 text-sm border-b border-slate-100 last:border-0 pb-3 last:pb-0">
                    <span class="w-2 h-2 rounded-full bg-navy-700 mt-2 shrink-0"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-slate-800 leading-snug">{{ $log->description }}</p>
                        <p class="text-xs text-slate-400 mt-1">
                            {{ $log->user->name ?? 'Sistem' }} &bull; {{ $log->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4 text-center">Belum ada riwayat aktivitas tercatat.</p>
            @endforelse
        </div>
    </section>

    <!-- PANEL 3: DRAF CEPAT -->
    <section aria-labelledby="panel-draf-cepat" class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="border-b border-slate-100 pb-3.5 mb-4 flex items-center justify-between">
            <h2 id="panel-draf-cepat" class="font-serif text-lg font-bold text-navy-900">Draf Cepat</h2>
            <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="text-xs font-semibold text-navy-700 hover:underline">
                Semua Draf
            </a>
        </div>

        <form method="POST" action="{{ route('admin.quick-draft') }}" class="space-y-3.5">
            @csrf
            <div>
                <label for="qd-title" class="block text-xs font-semibold text-slate-700 mb-1">Judul Ide Berita</label>
                <input
                    type="text"
                    id="qd-title"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    placeholder="Tulis judul sementara..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
                >
                @error('title')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="qd-category" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                <select
                    id="qd-category"
                    name="category_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-navy-700 focus:outline-none"
                >
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="qd-content" class="block text-xs font-semibold text-slate-700 mb-1">Catatan / Pokok Berita</label>
                <textarea
                    id="qd-content"
                    name="content"
                    rows="4"
                    required
                    placeholder="Apa poin utama liputan yang ingin Anda simpan?"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
                >{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold py-2 px-4 rounded-lg transition cursor-pointer">
                Simpan Draf
            </button>
        </form>

        @if($recentDrafts->isNotEmpty())
            <div class="mt-5 pt-4 border-t border-slate-100">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">Draf Terbaru Anda</p>
                <ul class="space-y-2">
                    @foreach($recentDrafts as $draft)
                        <li class="text-xs flex items-center justify-between gap-2">
                            <a href="{{ route('admin.articles.edit', $draft) }}" class="font-medium text-navy-800 hover:underline truncate">
                                {{ $draft->title }}
                            </a>
                            <span class="text-slate-400 shrink-0">{{ $draft->updated_at->format('d M') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

</div>
@endsection

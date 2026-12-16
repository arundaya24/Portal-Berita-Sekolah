@extends('layouts.admin')

@section('title', 'Kelola Berita')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="font-serif text-2xl font-bold text-navy-900">Kelola Berita & Draf</h1>
        <p class="text-sm text-slate-500 mt-1">
            {{ auth()->user()->isAdmin() ? 'Kelola seluruh publikasi berita tim redaksi BM3 Newsroom.' : 'Tulis, sunting, dan kelola draf tulisan Anda.' }}
        </p>
    </div>

    <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center justify-center gap-2 bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
        <span>+ Tulis Berita Baru</span>
    </a>
</div>

<!-- Filter Tab & Pencarian -->
<div class="bg-white border border-slate-200 rounded-xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.articles.index') }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ !$status ? 'bg-navy-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Semua
        </a>
        <a href="{{ route('admin.articles.index', ['status' => 'published']) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $status === 'published' ? 'bg-navy-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Terbit
        </a>
        <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $status === 'draft' ? 'bg-navy-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Draf
        </a>
    </div>

    <form method="GET" action="{{ route('admin.articles.index') }}" class="flex items-center gap-2">
        @if($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari judul berita..."
            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-navy-700 focus:outline-none"
        >
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg cursor-pointer">
            Cari
        </button>
    </form>
</div>

<!-- Tabel Berita -->
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-5">Judul Berita</th>
                    <th class="py-3.5 px-5">Kategori</th>
                    <th class="py-3.5 px-5">Penulis</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($articles as $article)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-5 max-w-md">
                            <div class="flex items-start gap-3">
                                @if($article->thumbnail)
                                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="" class="w-14 h-10 object-cover rounded border border-slate-200 shrink-0">
                                @else
                                    <div class="w-14 h-10 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">No Img</div>
                                @endif
                                <div>
                                    <p class="font-semibold text-navy-900 line-clamp-1">{{ $article->title }}</p>
                                    <div class="flex items-center gap-2 mt-1 text-xs text-slate-400">
                                        <span>{{ $article->published_at ? $article->published_at->format('d M Y, H:i') : 'Diperbarui ' . $article->updated_at->diffForHumans() }}</span>
                                        @if($article->is_featured)
                                            <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold text-[10px]">Pilihan</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                            {{ $article->category->name }}
                        </td>
                        <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                            {{ $article->author->name }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @if($article->status === 'published')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Terbit
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                    Draf
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.articles.preview', $article) }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:text-navy-900 mr-3">
                                Pratinjau
                            </a>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-semibold text-navy-700 hover:text-navy-900 mr-3">
                                Sunting
                            </a>
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">Belum ada berita yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($articles->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection

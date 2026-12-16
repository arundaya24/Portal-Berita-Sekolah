@extends('layouts.public')

@section('title', 'Daftar Seluruh Berita — BM3 Newsroom')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
        <div class="border-t-2 border-navy-900 border-b border-b-rule py-5 mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-ochre">Arsip Publikasi</span>
                <h1 class="font-serif text-2xl sm:text-3xl font-extrabold text-navy-900 mt-1 tracking-tight">
                    {{ $search ? 'Hasil Pencarian: "' . $search . '"' : 'Seluruh Berita Sekolah' }}
                </h1>
            </div>

            <form method="GET" action="{{ route('articles.index') }}" class="flex items-center gap-2">
                <label for="archive-search" class="sr-only">Kata kunci berita</label>
                <input
                    id="archive-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Kata kunci berita..."
                    class="rounded-xs border border-rule bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-navy-800 focus:outline-none"
                >
                <button type="submit"
                    class="bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold px-4 py-2 rounded-xs cursor-pointer transition">
                    Cari
                </button>
            </form>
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
            <div class="bg-white border border-rule p-12 text-center">
                <p class="text-slate-600 font-medium">Tidak ditemukan berita yang sesuai dengan pencarian Anda.</p>
                <a href="{{ route('articles.index') }}" data-spa-link
                    class="inline-block mt-3 text-sm font-semibold text-navy-900 hover:text-ochre underline underline-offset-4">Reset Pencarian</a>
            </div>
        @endif
    </div>
@endsection

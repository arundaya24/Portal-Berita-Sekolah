@extends('layouts.public')

@section('title', 'Daftar Seluruh Berita — BM3 Newsroom')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="border-b-2 border-navy-900 pb-4 mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-navy-700">Arsip Publikasi</span>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-navy-900 mt-1">
                    {{ $search ? 'Hasil Pencarian: "' . $search . '"' : 'Seluruh Berita Sekolah' }}
                </h1>
            </div>

            <form method="GET" action="{{ route('articles.index') }}" class="flex items-center gap-2">
                <input type="search" name="q" value="{{ $search }}" placeholder="Kata kunci berita..."
                    class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
                <button type="submit"
                    class="bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-4 py-2 rounded-lg cursor-pointer">Cari</button>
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
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-12 text-center">
                <p class="text-slate-600 font-medium">Tidak ditemukan berita yang sesuai dengan pencarian Anda.</p>
                <a href="{{ route('articles.index') }}" data-spa-link
                    class="inline-block mt-3 text-sm font-semibold text-navy-800 hover:underline">Reset Pencarian</a>
            </div>
        @endif
    </div>
@endsection

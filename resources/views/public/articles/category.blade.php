@extends('layouts.public')

@section('title', 'Rubrik ' . $category->name . ' — BM3 Newsroom')
@section('meta_description', $category->description ?? 'Kumpulan berita rubrik ' . $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="border-b-2 border-navy-900 pb-4 mb-8">
        <span class="text-xs font-bold uppercase tracking-widest text-navy-700">Rubrik Berita</span>
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-navy-900 mt-1">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-sm text-slate-600 mt-2 max-w-2xl">{{ $category->description }}</p>
        @endif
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
        <p class="text-center text-slate-500 py-12 bg-slate-50 border border-slate-200 rounded-xl">Belum ada berita pada kategori ini.</p>
    @endif
</div>
@endsection

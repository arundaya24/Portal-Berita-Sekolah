@extends('layouts.public')

@section('title', 'Rubrik ' . $category->name . ' — BM3 Newsroom')
@section('meta_description', $category->description ?? 'Kumpulan berita rubrik ' . $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
    <div class="border-t-2 border-navy-900 border-b border-b-rule py-5 mb-8">
        <span class="font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-ochre">Rubrik Berita</span>
        <h1 class="font-serif text-2xl sm:text-3xl font-extrabold text-navy-900 mt-1 tracking-tight">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-2xl leading-relaxed">{{ $category->description }}</p>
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
        <p class="text-center text-slate-500 py-12 bg-white border border-rule">Belum ada berita pada kategori ini.</p>
    @endif
</div>
@endsection

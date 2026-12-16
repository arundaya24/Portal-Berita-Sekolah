@props(['article'])

<article class="group bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col hover:border-navy-700/40 hover:shadow-md transition">
    <a href="{{ route('articles.show', $article->slug) }}" data-spa-link class="block aspect-16/10 bg-slate-100 overflow-hidden relative">
        @if($article->thumbnail)
            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-103 transition duration-300" loading="lazy">
        @else
            <div class="w-full h-full bg-linear-to-br from-navy-800 to-navy-900 flex items-center justify-center p-6 text-center">
                <span class="font-serif font-bold text-white/90 text-sm tracking-wide">BM3 NEWSROOM</span>
            </div>
        @endif
        <span class="absolute top-3 left-3 bg-navy-900/90 text-white text-[11px] font-semibold px-2.5 py-1 rounded">
            {{ $article->category->name }}
        </span>
    </a>

    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                <time datetime="{{ $article->published_at?->toIso8601String() }}">
                    {{ $article->published_at?->translatedFormat('d M Y') }}
                </time>
                <span>&bull;</span>
                <span>{{ $article->author->name }}</span>
            </div>

            <h3 class="font-serif font-bold text-lg text-navy-900 leading-snug group-hover:text-navy-700 transition line-clamp-2">
                <a href="{{ route('articles.show', $article->slug) }}" data-spa-link>
                    {{ $article->title }}
                </a>
            </h3>

            <p class="text-sm text-slate-600 mt-2.5 line-clamp-3 leading-relaxed">
                {{ $article->excerpt }}
            </p>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <a href="{{ route('articles.show', $article->slug) }}" data-spa-link class="font-semibold text-navy-800 group-hover:translate-x-0.5 transition inline-flex items-center gap-1">
                Baca Selengkapnya &rarr;
            </a>
            <span class="text-slate-400">{{ number_format($article->views) }}x dibaca</span>
        </div>
    </div>
</article>

@props(['article'])

<article class="group bg-white border border-rule flex flex-col justify-between hover:border-navy-800/50 transition">
    <div>
        @if($article->thumbnail)
            <a href="{{ route('articles.show', $article->slug) }}" data-spa-link class="block aspect-16/10 bg-paper-alt border-b border-rule overflow-hidden">
                <img
                    src="{{ asset('storage/' . $article->thumbnail) }}"
                    alt="{{ $article->title }}"
                    class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300"
                    loading="lazy"
                >
            </a>
        @else
            <div class="h-1 bg-navy-900"></div>
        @endif

        <div class="p-5 pb-3">
            <div class="flex items-center justify-between gap-2 text-[11px] mb-2">
                <a href="{{ route('articles.category', $article->category->slug) }}" data-spa-link
                   class="font-bold uppercase tracking-[0.12em] text-ochre hover:underline">
                    {{ $article->category->name }}
                </a>
                <time datetime="{{ $article->published_at?->toIso8601String() }}" class="font-mono text-slate-500">
                    {{ $article->published_at?->translatedFormat('d M Y') }}
                </time>
            </div>

            <h3 class="font-serif font-bold text-lg text-navy-900 leading-snug line-clamp-2">
                <a href="{{ route('articles.show', $article->slug) }}" data-spa-link class="hover:text-navy-700 transition">
                    {{ $article->title }}
                </a>
            </h3>

            <p class="text-sm text-slate-600 mt-2.5 line-clamp-3 leading-relaxed">
                {{ $article->excerpt }}
            </p>
        </div>
    </div>

    <div class="px-5 pb-4 pt-3 mx-5 border-t border-rule flex items-center justify-between text-xs text-slate-500">
        <span class="truncate pr-2">{{ $article->author->name }}</span>
        <span class="font-mono text-[11px] shrink-0">{{ number_format($article->views) }}x dibaca</span>
    </div>
</article>

{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>BM3 Newsroom — SMK Bina Mandiri Multimedia</title>
        <link>{{ url('/') }}</link>
        <description>Portal Berita dan Agenda Resmi SMK Bina Mandiri Multimedia</description>
        <language>id</language>
        <atom:link href="{{ route('feed') }}" rel="self" type="application/rss+xml" />
        @foreach($articles as $article)
            <item>
                <title>{{ $article->title }}</title>
                <link>{{ route('articles.show', $article->slug) }}</link>
                <guid isPermaLink="true">{{ route('articles.show', $article->slug) }}</guid>
                <pubDate>{{ ($article->published_at ?? $article->updated_at)->toRfc2822String() }}</pubDate>
                <category>{{ $article->category->name }}</category>
                <description><![CDATA[{{ $article->excerpt }}]]></description>
            </item>
        @endforeach
    </channel>
</rss>

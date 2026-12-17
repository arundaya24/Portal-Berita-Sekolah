<?php

namespace App\Services\Bm3Ai;

use App\Models\Agenda;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class NewsContextService
{
    /**
     * Kata umum (stopwords) & kata perintah yang diabaikan saat mengekstrak kata kunci pencarian.
     *
     * @var list<string>
     */
    private const STOPWORDS = [
        'apa', 'apakah', 'apaan', 'ada', 'yang', 'di', 'ke', 'dari', 'dan', 'atau', 'untuk', 'dengan', 'buat',
        'tentang', 'tentangnya', 'seputar', 'mengenai', 'mengenainya', 'soal', 'terkait', 'berita', 'artikel', 'kabar',
        'cari', 'carikan', 'cariin', 'temukan', 'lihat', 'tampilkan', 'tunjukkan', 'kasih', 'beri', 'berikan', 'beritahu',
        'sebutkan', 'tulis', 'tuliskan', 'bantu', 'bantuin', 'coba', 'jelaskan', 'ceritakan', 'uraikan',
        'ringkas', 'rangkum', 'ringkasan', 'rangkuman', 'sederhanakan', 'inti', 'poin', 'maksud', 'isi', 'detail', 'lebih', 'lanjut',
        'rekomendasi', 'rekomendasikan', 'rekomendasiin', 'saran', 'sarankan', 'saranin', 'pilihan', 'menarik', 'populer',
        'bagus', 'keren', 'seru', 'terbaik', 'unggulan', 'favorit', 'baca', 'dibaca', 'bacaan', 'menurut', 'menurutmu', 'kira',
        'terbaru', 'terkini', 'teranyar', 'terhangat', 'baru', 'update', 'hari', 'ini', 'kemarin', 'tadi', 'itu', 'berikut', 'tersebut',
        'tolong', 'dong', 'deh', 'yuk', 'ya', 'nih', 'sih', 'kah', 'lah', 'kok', 'kan', 'aja', 'saja', 'lagi', 'juga', 'pun',
        'bisa', 'mau', 'ingin', 'masih', 'sudah', 'udah', 'belum', 'lain', 'lainnya', 'memang', 'emangnya', 'sebenarnya', 'beneran',
        'saya', 'aku', 'kamu', 'kita', 'kami', 'bm3', 'newsroom', 'sekolah', 'smk', 'website', 'portal', 'situs', 'web', 'fitur',
        'siapa', 'kapan', 'dimana', 'mana', 'bagaimana', 'gimana', 'kenapa', 'mengapa', 'berapa',
        'satu', 'dua', 'tiga', 'empat', 'lima', 'beberapa', 'semua', 'seluruh', 'banyak', 'sedikit', 'paling', 'banget', 'sangat', 'sekali',
        'kalau', 'kalo', 'misal', 'halo', 'hai', 'hi', 'hei', 'pagi', 'siang', 'sore', 'malam', 'assalamualaikum',
        'terima', 'kasih', 'makasih', 'oke', 'ok', 'baik', 'sip', 'mantap',
        'pertama', 'kedua', 'ketiga', 'keempat', 'kelima', 'kesatu', 'nomor', 'no',
        'penulis', 'penulisnya', 'kategori', 'kategorinya', 'tanggal', 'terbit', 'terbitnya',
    ];

    /**
     * Ambil konteks berita & agenda terstruktur berdasarkan pesan pengguna dan riwayat artikel sesi.
     *
     * @param  list<int>  $recentArticleIds
     * @return array{
     *     intent: string,
     *     articles: Collection<int, Article>,
     *     agendas: Collection<int, Agenda>,
     *     categories: Collection<int, Category>,
     *     keywords: list<string>,
     *     search_performed: bool,
     *     include_full_content: bool,
     *     focused_index: int|null
     * }
     */
    public function retrieve(string $message, array $recentArticleIds = [], ?string $currentSlug = null): array
    {
        $normalized = Str::lower(trim($message));
        $categories = Category::query()->select(['id', 'name', 'slug'])->orderBy('name')->get();

        // 1. Cek rujukan ke artikel yang sedang dibuka (misal: "ringkas berita ini")
        if ($currentSlug && $this->mentionsCurrentPageArticle($normalized)) {
            $currentArticle = $this->basePublishedQuery()
                ->where('slug', $currentSlug)
                ->first();

            if ($currentArticle) {
                return [
                    'intent' => 'follow_up_current',
                    'articles' => collect([$currentArticle]),
                    'agendas' => collect(),
                    'categories' => $categories,
                    'keywords' => [],
                    'search_performed' => false,
                    'include_full_content' => true,
                    'focused_index' => 0,
                ];
            }
        }

        // 2. Cek rujukan ke artikel pada percakapan sebelumnya (misal: "Jelaskan berita kedua")
        $ordinalIndex = $this->detectOrdinalIndex($normalized);
        if ($ordinalIndex !== null && ! empty($recentArticleIds)) {
            $ordered = $this->fetchPublishedByIds($recentArticleIds);
            if ($ordered->isNotEmpty()) {
                $selected = $ordered->get($ordinalIndex);

                return [
                    'intent' => 'follow_up_ordinal',
                    'articles' => $selected ? collect([$selected]) : $ordered,
                    'agendas' => collect(),
                    'categories' => $categories,
                    'keywords' => [],
                    'search_performed' => false,
                    'include_full_content' => true,
                    'focused_index' => $selected ? $ordinalIndex : null,
                ];
            }
        }

        if ($this->isContextualFollowUp($normalized) && ! empty($recentArticleIds)) {
            $ordered = $this->fetchPublishedByIds($recentArticleIds);
            if ($ordered->isNotEmpty()) {
                return [
                    'intent' => 'follow_up_context',
                    'articles' => $ordered->take(4)->values(),
                    'agendas' => collect(),
                    'categories' => $categories,
                    'keywords' => [],
                    'search_performed' => false,
                    'include_full_content' => true,
                    'focused_index' => null,
                ];
            }
        }

        // 3. Ekstrak kategori & kata kunci terlebih dahulu agar query spesifik (misal: "berita terbaru tentang PKL") tetap terarah
        $matchedCategory = $this->matchCategory($normalized, $categories);
        $keywords = $this->extractKeywords($normalized);
        $nonCategoryKeywords = $matchedCategory
            ? $this->filterOutCategoryKeywords($keywords, $matchedCategory)
            : $keywords;

        // 4. Cek permintaan agenda sekolah
        $agendas = collect();
        if ($this->isAgendaIntent($normalized)) {
            $agendas = Agenda::query()
                ->select(['id', 'title', 'slug', 'description', 'event_date', 'start_time', 'end_time', 'location', 'status'])
                ->orderByRaw("CASE WHEN status = 'upcoming' THEN 0 ELSE 1 END")
                ->orderBy('event_date', 'asc')
                ->take(5)
                ->get();
        }

        // 5. Jika ada kata kunci spesifik, lakukan pencarian terarah (kecuali kata tersebut murni agenda tanpa kata kunci berita)
        if (! empty($nonCategoryKeywords)) {
            $articles = $this->searchPublishedArticles($nonCategoryKeywords, $matchedCategory?->id);

            return [
                'intent' => 'search',
                'articles' => $articles,
                'agendas' => $agendas,
                'categories' => $categories,
                'keywords' => $nonCategoryKeywords,
                'search_performed' => true,
                'include_full_content' => $this->wantsDetailOrSummary($normalized) || $articles->count() <= 2,
                'focused_index' => null,
            ];
        }

        // 6. Jika cocok dengan kategori tanpa kata kunci tambahan
        if ($matchedCategory) {
            $articles = $this->basePublishedQuery()
                ->where('category_id', $matchedCategory->id)
                ->latest('published_at')
                ->take(4)
                ->get();

            return [
                'intent' => 'category',
                'articles' => $articles,
                'agendas' => $agendas,
                'categories' => $categories,
                'keywords' => [$matchedCategory->name],
                'search_performed' => true,
                'include_full_content' => $this->wantsDetailOrSummary($normalized),
                'focused_index' => null,
            ];
        }

        // 7. Cek permintaan berita pilihan / rekomendasi atau berita terbaru
        if ($this->isFeaturedOrRecommendedIntent($normalized)) {
            $articles = $this->basePublishedQuery()
                ->orderByDesc('is_featured')
                ->orderByDesc('views')
                ->latest('published_at')
                ->take(4)
                ->get();

            return [
                'intent' => 'recommended',
                'articles' => $articles,
                'agendas' => $agendas,
                'categories' => $categories,
                'keywords' => [],
                'search_performed' => false,
                'include_full_content' => $this->wantsDetailOrSummary($normalized),
                'focused_index' => null,
            ];
        }

        if ($this->isLatestIntent($normalized)) {
            $articles = $this->basePublishedQuery()
                ->latest('published_at')
                ->take(4)
                ->get();

            return [
                'intent' => 'latest',
                'articles' => $articles,
                'agendas' => $agendas,
                'categories' => $categories,
                'keywords' => [],
                'search_performed' => false,
                'include_full_content' => $this->wantsDetailOrSummary($normalized),
                'focused_index' => null,
            ];
        }

        // 8. Jika pertanyaan murni soal agenda tanpa keyword berita
        if ($agendas->isNotEmpty()) {
            return [
                'intent' => 'agenda',
                'articles' => collect(),
                'agendas' => $agendas,
                'categories' => $categories,
                'keywords' => [],
                'search_performed' => false,
                'include_full_content' => false,
                'focused_index' => null,
            ];
        }

        // 9. Fallback umum: berikan ringkasan berita terbaru + agenda mendatang agar AI tetap faktual
        $articles = $this->basePublishedQuery()
            ->latest('published_at')
            ->take(3)
            ->get();

        $upcomingAgendas = Agenda::query()
            ->select(['id', 'title', 'slug', 'description', 'event_date', 'start_time', 'end_time', 'location', 'status'])
            ->where('status', 'upcoming')
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        return [
            'intent' => 'general',
            'articles' => $articles,
            'agendas' => $upcomingAgendas,
            'categories' => $categories,
            'keywords' => [],
            'search_performed' => false,
            'include_full_content' => false,
            'focused_index' => null,
        ];
    }

    /**
     * Format daftar artikel terbit untuk kartu berita interaktif di frontend.
     *
     * @param  Collection<int, Article>  $articles
     * @return list<array<string, mixed>>
     */
    public function formatArticleCards(Collection $articles): array
    {
        return $articles->map(function (Article $article): array {
            return [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => $article->slug,
                'url' => route('articles.show', $article->slug),
                'thumbnail' => $article->thumbnail ? asset('storage/' . $article->thumbnail) : null,
                'category' => [
                    'name' => $article->category?->name ?? 'Berita',
                    'slug' => $article->category?->slug ?? '',
                    'url' => $article->category?->slug ? route('news.category', $article->category->slug) : route('news.index'),
                ],
                'author' => [
                    'name' => $article->author?->name ?? 'Redaksi BM3',
                    'username' => $article->author?->username ?? '',
                ],
                'published_at' => $article->published_at?->copy()->locale('id')->translatedFormat('d M Y') ?? '-',
                'excerpt' => Str::limit(trim((string) $article->excerpt), 140),
                'reading_time' => $article->reading_time,
            ];
        })->values()->all();
    }

    /**
     * Susun konteks teks yang aman dan ringkas untuk dikirim ke Gemini API.
     *
     * @param  array{
     *     intent: string,
     *     articles: Collection<int, Article>,
     *     agendas: Collection<int, Agenda>,
     *     categories: Collection<int, Category>,
     *     keywords: list<string>,
     *     search_performed: bool,
     *     include_full_content: bool,
     *     focused_index: int|null
     * }  $context
     */
    public function buildPromptContext(array $context): string
    {
        $lines = [];
        $lines[] = 'Tanggal hari ini: ' . now()->locale('id')->translatedFormat('l, d F Y');
        $lines[] = 'Intent terdeteksi: ' . $context['intent'];

        $categoryNames = $context['categories']->pluck('name')->implode(', ');
        if ($categoryNames !== '') {
            $lines[] = 'Daftar kategori resmi di portal: ' . $categoryNames;
        }

        if ($context['search_performed'] && $context['articles']->isEmpty()) {
            $lines[] = 'HASIL PENCARIAN ARTIKEL: 0 artikel terbit ditemukan untuk kata kunci: ' . implode(', ', $context['keywords']) . '.';
            $lines[] = 'INSTRUKSI: Sampaikan secara jujur bahwa berita terkait topik tersebut belum ditemukan di portal BM3 Newsroom, dan jangan mengarang berita.';
        } elseif ($context['articles']->isNotEmpty()) {
            $lines[] = 'DAFTAR ARTIKEL TERBIT (STATUS: published):';
            foreach ($context['articles']->values() as $idx => $article) {
                $num = $idx + 1;
                $publishedDate = $article->published_at?->copy()->locale('id')->translatedFormat('l, d F Y H:i') . ' WIB';
                $plainContent = trim(preg_replace('/\s+/', ' ', strip_tags((string) $article->content)) ?? '');
                $contentLimit = $context['include_full_content'] ? 3000 : 700;
                $contentSnippet = Str::limit($plainContent, $contentLimit);

                $lines[] = sprintf(
                    "[%d] ID=%d | Judul: %s | Kategori: %s | Penulis: %s | Terbit: %s | Views: %d | Featured: %s\nRingkasan: %s\nIsi: %s",
                    $num,
                    $article->id,
                    $article->title,
                    $article->category?->name ?? 'Umum',
                    $article->author?->name ?? 'Redaksi BM3',
                    $publishedDate,
                    (int) $article->views,
                    $article->is_featured ? 'Ya' : 'Tidak',
                    $article->excerpt,
                    $contentSnippet
                );
            }
        }

        if ($context['agendas']->isNotEmpty()) {
            $lines[] = 'DAFTAR AGENDA SEKOLAH:';
            foreach ($context['agendas']->values() as $idx => $agenda) {
                $num = $idx + 1;
                $timeRange = $agenda->start_time
                    ? Str::substr((string) $agenda->start_time, 0, 5) . ($agenda->end_time ? ' - ' . Str::substr((string) $agenda->end_time, 0, 5) : '') . ' WIB'
                    : 'Waktu menyesuaikan';

                $lines[] = sprintf(
                    "[Agenda %d] %s | Status: %s | Tanggal: %s (%s) | Lokasi: %s | Deskripsi: %s",
                    $num,
                    $agenda->title,
                    $agenda->status === 'upcoming' ? 'Mendatang' : 'Terlaksana',
                    $agenda->event_date?->copy()->locale('id')->translatedFormat('l, d F Y') ?? '-',
                    $timeRange,
                    $agenda->location,
                    $agenda->description
                );
            }
        }

        return implode("\n\n", $lines);
    }

    private function basePublishedQuery(): Builder
    {
        return Article::query()
            ->select([
                'id',
                'user_id',
                'category_id',
                'title',
                'slug',
                'excerpt',
                'content',
                'thumbnail',
                'status',
                'is_featured',
                'views',
                'published_at',
            ])
            ->with([
                'category:id,name,slug',
                'author:id,name,username',
            ])
            ->published();
    }

    /**
     * @param  list<int>  $ids
     * @return Collection<int, Article>
     */
    private function fetchPublishedByIds(array $ids): Collection
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids), fn (int $id) => $id > 0)));
        if (empty($cleanIds)) {
            return collect();
        }

        $articles = $this->basePublishedQuery()
            ->whereIn('id', $cleanIds)
            ->get()
            ->keyBy('id');

        return collect($cleanIds)
            ->map(fn (int $id) => $articles->get($id))
            ->filter()
            ->values();
    }

    /**
     * @param  list<string>  $keywords
     * @return Collection<int, Article>
     */
    private function searchPublishedArticles(array $keywords, ?int $categoryId = null): Collection
    {
        $query = $this->basePublishedQuery();

        if ($categoryId !== null) {
            $query->where('category_id', $categoryId);
        }

        $query->where(function (Builder $outer) use ($keywords) {
            foreach ($keywords as $word) {
                $pattern = '%' . $this->escapeLike($word) . '%';
                $outer->orWhere('title', 'like', $pattern)
                    ->orWhere('excerpt', 'like', $pattern)
                    ->orWhere('content', 'like', $pattern)
                    ->orWhereHas('category', fn (Builder $q) => $q->where('name', 'like', $pattern))
                    ->orWhereHas('author', fn (Builder $q) => $q->where('name', 'like', $pattern)->orWhere('username', 'like', $pattern));
            }
        });

        $candidates = $query
            ->latest('published_at')
            ->take(12)
            ->get();

        // Urutkan berdasarkan relevansi jumlah kata kunci yang cocok (judul berbobot lebih tinggi)
        return $candidates
            ->sortByDesc(function (Article $article) use ($keywords): int {
                $title = Str::lower($article->title);
                $haystack = Str::lower($article->title . ' ' . $article->excerpt . ' ' . strip_tags((string) $article->content) . ' ' . ($article->category?->name ?? '') . ' ' . ($article->author?->name ?? ''));
                $score = 0;

                foreach ($keywords as $word) {
                    if (str_contains($title, $word)) {
                        $score += 3;
                    } elseif (str_contains($haystack, $word)) {
                        $score += 1;
                    }
                }

                return $score;
            })
            ->take(4)
            ->values();
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    private function detectOrdinalIndex(string $normalized): ?int
    {
        $map = [
            '/\b(pertama|kesatu|ke-?1|nomor\s*1|no\.?\s*1|#1)\b/u' => 0,
            '/\b(kedua|ke-?2|nomor\s*2|no\.?\s*2|#2)\b/u' => 1,
            '/\b(ketiga|ke-?3|nomor\s*3|no\.?\s*3|#3)\b/u' => 2,
            '/\b(keempat|ke-?4|nomor\s*4|no\.?\s*4|#4)\b/u' => 3,
        ];

        foreach ($map as $pattern => $index) {
            if (preg_match($pattern, $normalized) === 1) {
                return $index;
            }
        }

        return null;
    }

    private function mentionsCurrentPageArticle(string $normalized): bool
    {
        return preg_match('/\b(berita ini|artikel ini|halaman ini|tulisan ini)\b/u', $normalized) === 1;
    }

    private function isContextualFollowUp(string $normalized): bool
    {
        return preg_match('/\b(berita tadi|artikel tadi|berita tersebut|artikel tersebut|yang tadi|penulisnya|kapan terbit|sederhanakan lagi|jelaskan lagi|poin pentingnya)\b/u', $normalized) === 1;
    }

    private function isLatestIntent(string $normalized): bool
    {
        return preg_match('/\b(terbaru|terkini|teranyar|terhangat|paling baru|baru terbit|update berita|kabar terbaru)\b/u', $normalized) === 1;
    }

    private function isFeaturedOrRecommendedIntent(string $normalized): bool
    {
        return preg_match('/\b(pilihan|rekomendasi|rekomendasikan|rekomendasiin|saran|sarankan|saranin|menarik|bagus|keren|seru|terbaik|populer|terpopuler|unggulan|sorotan|favorit|bacaan)\b/u', $normalized) === 1;
    }

    private function isAgendaIntent(string $normalized): bool
    {
        return preg_match('/\b(agenda|jadwal|acara|kalender|kegiatan mendatang|ukk|pameran)\b/u', $normalized) === 1;
    }

    private function wantsDetailOrSummary(string $normalized): bool
    {
        return preg_match('/\b(jelaskan|ringkas|rangkum|sederhanakan|isi|detail|maksud|inti|poin)\b/u', $normalized) === 1;
    }

    /**
     * @param  Collection<int, Category>  $categories
     */
    private function matchCategory(string $normalized, Collection $categories): ?Category
    {
        foreach ($categories as $category) {
            $name = Str::lower($category->name);
            if (str_contains($normalized, $name)) {
                return $category;
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $keywords
     * @return list<string>
     */
    private function filterOutCategoryKeywords(array $keywords, Category $category): array
    {
        $categoryTokens = preg_split('/\s+/', Str::lower($category->name)) ?: [];

        return array_values(array_filter(
            $keywords,
            fn (string $word): bool => ! in_array($word, $categoryTokens, true)
        ));
    }

    /**
     * @return list<string>
     */
    private function extractKeywords(string $normalized): array
    {
        $cleaned = preg_replace('/[^\p{L}\p{N}\s-]/u', ' ', $normalized) ?? '';
        $tokens = preg_split('/\s+/', trim($cleaned)) ?: [];

        $keywords = [];
        foreach ($tokens as $token) {
            $token = trim($token, '-');
            if ($token === '' || mb_strlen($token) < 2) {
                continue;
            }
            if (ctype_digit($token) && strlen($token) <= 2) {
                continue;
            }
            if (in_array($token, self::STOPWORDS, true)) {
                continue;
            }
            $keywords[] = $token;
        }

        return array_values(array_slice(array_unique($keywords), 0, 5));
    }
}

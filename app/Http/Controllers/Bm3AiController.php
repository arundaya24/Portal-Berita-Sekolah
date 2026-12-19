<?php

namespace App\Http\Controllers;

use App\Http\Requests\Bm3AiChatRequest;
use App\Services\Bm3Ai\Bm3AiException;
use App\Services\Bm3Ai\GeminiAssistantService;
use App\Services\Bm3Ai\NewsContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Bm3AiController extends Controller
{
    private const SESSION_HISTORY_KEY = 'bm3_ai.history';

    private const SESSION_ARTICLE_IDS_KEY = 'bm3_ai.recent_article_ids';

    private const MAX_HISTORY_TURNS = 10;

    public function __construct(
        private readonly NewsContextService $newsContext,
        private readonly GeminiAssistantService $gemini,
    ) {
    }

    public function history(Request $request): JsonResponse
    {
        $history = $request->session()->get(self::SESSION_HISTORY_KEY, []);

        return response()->json([
            'messages' => is_array($history) ? $history : [],
        ]);
    }

    public function chat(Bm3AiChatRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $userMessage = $validated['message'];
        $currentSlug = $validated['current_slug'] ?? null;

        /** @var list<array{role: string, text: string, articles?: list<array<string, mixed>>}> $storedHistory */
        $storedHistory = $request->session()->get(self::SESSION_HISTORY_KEY, []);
        if (! is_array($storedHistory)) {
            $storedHistory = [];
        }

        /** @var list<int> $recentArticleIds */
        $recentArticleIds = $request->session()->get(self::SESSION_ARTICLE_IDS_KEY, []);
        if (! is_array($recentArticleIds)) {
            $recentArticleIds = [];
        }

        $context = $this->newsContext->retrieve($userMessage, $recentArticleIds, $currentSlug);
        $portalContextText = $this->newsContext->buildPromptContext($context);
        $allowedArticleIds = $context['articles']->pluck('id')->map(fn ($id) => (int) $id)->values()->all();

        // Kirim hanya teks percakapan terbatas ke Gemini (tanpa data sensitif)
        $aiHistory = array_map(
            fn (array $item): array => [
                'role' => ($item['role'] ?? 'user') === 'assistant' ? 'assistant' : 'user',
                'text' => (string) ($item['text'] ?? ''),
            ],
            array_slice($storedHistory, -8)
        );

        try {
            $aiResult = $this->gemini->ask($userMessage, $portalContextText, $aiHistory, $allowedArticleIds);
        } catch (Bm3AiException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code' => $e->errorCode,
                'retryable' => in_array($e->errorCode, [
                    'upstream_timeout',
                    'upstream_error',
                    'upstream_rate_limit',
                    'empty_response',
                ], true),
            ], $e->statusCode);
        }

        $selectedArticles = $this->resolveArticlesForCards(
            $context,
            $aiResult['recommended_article_ids'],
            $aiResult['has_structured_ids'] ?? false
        );
        $cards = $this->newsContext->formatArticleCards($selectedArticles);

        $updatedHistory = array_merge($storedHistory, [
            [
                'role' => 'user',
                'text' => $userMessage,
            ],
            [
                'role' => 'assistant',
                'text' => $aiResult['reply'],
                'articles' => $cards,
            ],
        ]);

        if (count($updatedHistory) > self::MAX_HISTORY_TURNS) {
            $updatedHistory = array_slice($updatedHistory, -self::MAX_HISTORY_TURNS);
        }

        $request->session()->put(self::SESSION_HISTORY_KEY, $updatedHistory);

        // Simpan daftar ID artikel terbaru agar pertanyaan lanjutan seperti "Jelaskan berita kedua" akurat
        if ($context['intent'] !== 'follow_up_ordinal' && $context['articles']->isNotEmpty()) {
            $newRecentIds = $selectedArticles->isNotEmpty()
                ? $selectedArticles->pluck('id')->map(fn ($id) => (int) $id)->values()->all()
                : $allowedArticleIds;

            $request->session()->put(self::SESSION_ARTICLE_IDS_KEY, array_slice($newRecentIds, 0, 4));
        }

        return response()->json([
            'reply' => $aiResult['reply'],
            'articles' => $cards,
        ]);
    }

    public function reset(Request $request): JsonResponse
    {
        $request->session()->forget([self::SESSION_HISTORY_KEY, self::SESSION_ARTICLE_IDS_KEY]);

        return response()->json([
            'ok' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $context
     * @param  list<int>  $recommendedIds
     */
    private function resolveArticlesForCards(array $context, array $recommendedIds, bool $hasStructuredIds = false)
    {
        $available = $context['articles']->keyBy('id');

        if (! empty($recommendedIds)) {
            $matched = collect($recommendedIds)
                ->map(fn (int $id) => $available->get($id))
                ->filter()
                ->values();

            if ($matched->isNotEmpty()) {
                return $matched;
            }
        }

        // Jika model mengembalikan daftar ID terstruktur kosong/tidak valid, jangan paksakan kartu kecuali untuk intent daftar utama tanpa ID
        if ($hasStructuredIds && ! in_array($context['intent'], ['latest', 'recommended'], true)) {
            return collect();
        }

        if (in_array($context['intent'], ['latest', 'recommended', 'category', 'search', 'follow_up_ordinal'], true)) {
            return $context['articles']->take(3)->values();
        }

        return collect();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Bm3AiAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        Config::set('services.gemini.api_key', 'test-gemini-secret-key');
        Config::set('services.gemini.model', 'gemini-4-hydrogen');
    }

    public function test_widget_renders_on_public_pages_and_not_on_admin_pages(): void
    {
        $article = Article::published()->firstOrFail();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('bm3-ai-widget')
            ->assertSee('BM3-AI')
            ->assertSee('Online – Siap membantu!')
            ->assertSee('Apa berita terbaru?')
            ->assertSee('Cari berita tentang PKL.')
            ->assertSee('Jelaskan berita pilihan.')
            ->assertSee('Rekomendasikan berita menarik.')
            ->assertSee('Ketik pertanyaanmu di sini...')
            ->assertSee('Kirim Ulang')
            ->assertSee('Batalkan')
            ->assertSeeText('Powered by BM3-AI');

        $this->get('/berita/' . $article->slug)
            ->assertStatus(200)
            ->assertSee('bm3-ai-widget');

        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertDontSee('bm3-ai-widget');

        $admin = User::where('username', 'admin26')->firstOrFail();
        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertDontSee('bm3-ai-widget');
    }

    public function test_chat_returns_latest_published_articles_and_cards_without_exposing_api_key(): void
    {
        $publishedIds = Article::published()
            ->latest('published_at')
            ->take(2)
            ->pluck('id')
            ->all();

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => "Berikut berita terbaru di BM3 Newsroom:\n1. Pekan Literasi Digital BM3\n2. Workshop Produksi Konten Digital",
                                'recommended_article_ids' => $publishedIds,
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson('/bm3-ai/chat', [
            'message' => 'Apa berita terbaru?',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'reply',
                'articles' => [
                    '*' => [
                        'id',
                        'title',
                        'slug',
                        'url',
                        'thumbnail',
                        'category' => ['name', 'slug', 'url'],
                        'author' => ['name', 'username'],
                        'published_at',
                        'excerpt',
                        'reading_time',
                    ],
                ],
            ]);

        $cards = $response->json('articles');
        $this->assertCount(2, $cards);
        $this->assertStringContainsString('/berita/', $cards[0]['url']);

        Http::assertSent(function (HttpRequest $request) {
            return str_contains($request->url(), 'models/gemini-4-hydrogen:generateContent')
                && ! str_contains($request->url(), 'test-gemini-secret-key')
                && $request->header('x-goog-api-key') === ['test-gemini-secret-key'];
        });
    }

    public function test_draft_articles_never_leak_into_gemini_context_or_response_cards(): void
    {
        $draft = Article::where('status', 'draft')->firstOrFail();

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => 'Maaf, informasi tersebut belum ditemukan di portal BM3 Newsroom.',
                                // Simulasi model mencoba menyisipkan ID artikel draft
                                'recommended_article_ids' => [$draft->id],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson('/bm3-ai/chat', [
            'message' => 'Cari berita tentang ' . $draft->title,
        ]);

        $response->assertStatus(200);
        $this->assertSame([], $response->json('articles'));

        Http::assertSent(function (HttpRequest $request) use ($draft) {
            $userTurn = (string) data_get($request->data(), 'contents.0.parts.0.text', '');
            $contextSection = strstr($userTurn, '[PERTANYAAN PENGGUNA]', true) ?: $userTurn;

            return ! str_contains($contextSection, $draft->title)
                && ! str_contains($contextSection, $draft->excerpt)
                && ! str_contains($contextSection, 'ID=' . $draft->id);
        });
    }

    public function test_search_with_no_matching_topic_does_not_force_unrelated_cards(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => 'Maaf, belum ada berita tentang PKL yang diterbitkan di BM3 Newsroom.',
                                'recommended_article_ids' => [],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson('/bm3-ai/chat', [
            'message' => 'Cari berita tentang PKL.',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('articles', []);

        Http::assertSent(function (HttpRequest $request) {
            $body = json_encode($request->data());
            return is_string($body) && str_contains($body, '0 artikel terbit ditemukan');
        });
    }

    public function test_follow_up_question_resolves_second_article_from_session_context(): void
    {
        $latestArticles = Article::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $secondArticle = $latestArticles->get(1);
        $this->assertNotNull($secondArticle);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'reply' => 'Ini 3 berita terbaru di portal.',
                                    'recommended_article_ids' => $latestArticles->pluck('id')->all(),
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'reply' => 'Berita kedua membahas tentang ' . $secondArticle->title,
                                    'recommended_article_ids' => [$secondArticle->id],
                                ]),
                            ]],
                        ],
                    ]],
                ], 200),
        ]);

        $this->postJson('/bm3-ai/chat', [
            'message' => 'Apa berita terbaru?',
        ])->assertStatus(200);

        $followUpResponse = $this->postJson('/bm3-ai/chat', [
            'message' => 'Jelaskan berita kedua',
        ]);

        $followUpResponse->assertStatus(200);
        $this->assertSame($secondArticle->id, $followUpResponse->json('articles.0.id'));

        $this->getJson('/bm3-ai/history')
            ->assertStatus(200)
            ->assertJsonCount(4, 'messages');

        // Pastikan tidak ada data sensitif di session history
        $sessionJson = json_encode(session('bm3_ai'));
        $this->assertStringNotContainsString('password', (string) $sessionJson);
        $this->assertStringNotContainsString('@bm3newsroom.sch.id', (string) $sessionJson);

        $this->postJson('/bm3-ai/reset')
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->getJson('/bm3-ai/history')
            ->assertStatus(200)
            ->assertJsonCount(0, 'messages');
    }

    public function test_validation_and_error_scenarios_are_handled_gracefully(): void
    {
        $this->postJson('/bm3-ai/chat', ['message' => '   '])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);

        $this->postJson('/bm3-ai/chat', ['message' => str_repeat('a', 501)])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);

        // Missing API key
        Config::set('services.gemini.api_key', '');
        $this->postJson('/bm3-ai/chat', ['message' => 'Apa berita terbaru?'])
            ->assertStatus(503)
            ->assertJsonPath('code', 'api_key_missing')
            ->assertJsonPath('retryable', false);

        // Invalid API key upstream (401/403)
        Config::set('services.gemini.api_key', 'invalid-key-secret');
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['message' => 'API key not valid. Please pass a valid API key.'],
            ], 400),
        ]);

        $invalidResponse = $this->postJson('/bm3-ai/chat', ['message' => 'Apa berita terbaru?']);
        $invalidResponse->assertStatus(503)
            ->assertJsonPath('code', 'upstream_auth_error')
            ->assertJsonPath('retryable', false);
        $this->assertStringNotContainsString('invalid-key-secret', $invalidResponse->getContent());

        // Timeout / connection error
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => fn () => throw new ConnectionException('cURL error 28: Operation timed out'),
        ]);

        $timeoutResponse = $this->postJson('/bm3-ai/chat', ['message' => 'Apa berita terbaru?']);
        $timeoutResponse->assertStatus(504)
            ->assertJsonPath('code', 'upstream_timeout')
            ->assertJsonPath('retryable', true);
        $this->assertStringNotContainsString('cURL error 28', $timeoutResponse->getContent());
    }

    public function test_rate_limiting_blocks_excessive_requests(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => 'Halo, ada yang bisa dibantu?',
                                'recommended_article_ids' => [],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        for ($i = 0; $i < 15; $i++) {
            $this->postJson('/bm3-ai/chat', ['message' => 'Halo BM3'])
                ->assertStatus(200);
        }

        $this->postJson('/bm3-ai/chat', ['message' => 'Halo lagi'])
            ->assertStatus(429)
            ->assertJsonStructure(['message']);
    }

    public function test_current_page_article_summary_and_thumbnail_card_rendering(): void
    {
        $article = Article::published()->firstOrFail();
        $article->update(['thumbnail' => 'articles/sample-thumb.jpg']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => 'Ringkasan singkat berita ini: tim Web Technologies siap mengikuti LKS.',
                                'recommended_article_ids' => [$article->id],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson('/bm3-ai/chat', [
            'message' => 'Ringkas berita ini secara singkat',
            'current_slug' => $article->slug,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('articles.0.id', $article->id)
            ->assertJsonPath('articles.0.url', route('articles.show', $article->slug));

        $this->assertStringContainsString('storage/articles/sample-thumb.jpg', (string) $response->json('articles.0.thumbnail'));
    }

    public function test_primary_model_503_automatically_falls_back_to_fallback_model(): void
    {
        Config::set('services.gemini.model', 'gemini-4-hydrogen');
        Config::set('services.gemini.fallback_model', 'gemini-3.5-flash-lite');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-4-hydrogen:generateContent' => Http::response([
                'error' => ['code' => 503, 'message' => 'This model is currently experiencing high demand.'],
            ], 503),
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => 'Berikut berita terbaru dari fallback model.',
                                'recommended_article_ids' => [],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $this->postJson('/bm3-ai/chat', ['message' => 'Apa berita terbaru?'])
            ->assertStatus(200)
            ->assertJsonPath('reply', 'Berikut berita terbaru dari fallback model.');
    }

    public function test_conversational_recommendation_and_portal_overview_do_not_misclassify_as_missing_topic(): void
    {
        $published = Article::published()->firstOrFail();

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'reply' => 'Ini adalah BM3 Newsroom, portal berita resmi SMK Bina Mandiri Multimedia.',
                                    'recommended_article_ids' => [],
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'reply' => 'Saya sarankan kamu membaca berita tentang ' . $published->title,
                                    'recommended_article_ids' => [$published->id],
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => '{"reply": "Halo! Ini adalah potongan jawaban terpotong',
                            ]],
                        ],
                    ]],
                ], 200),
        ]);

        $this->postJson('/bm3-ai/chat', ['message' => 'ini website tentang apa'])
            ->assertStatus(200)
            ->assertJsonPath('articles', []);

        $recResponse = $this->postJson('/bm3-ai/chat', ['message' => 'berikan 1 berita yang menurutmu bagus untuk dibaca']);
        $recResponse->assertStatus(200)
            ->assertJsonCount(1, 'articles')
            ->assertJsonPath('articles.0.id', $published->id);

        // Pastikan tidak ada "0 artikel terbit ditemukan" yang terkirim untuk dua pertanyaan di atas
        Http::assertSent(function (HttpRequest $request) {
            $userTurn = (string) data_get($request->data(), 'contents.0.parts.0.text', '');
            return ! str_contains($userTurn, '0 artikel terbit ditemukan');
        });

        // Pastikan JSON terpotong tidak pernah menampilkan kurung kurawal mentah
        $truncatedResp = $this->postJson('/bm3-ai/chat', ['message' => 'Halo']);
        $truncatedResp->assertStatus(200);
        $this->assertStringNotContainsString('"reply":', (string) $truncatedResp->json('reply'));
        $this->assertStringContainsString('Halo! Ini adalah potongan jawaban terpotong', (string) $truncatedResp->json('reply'));
    }
}

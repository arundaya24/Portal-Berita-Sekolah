<?php

namespace App\Services\Bm3Ai;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAssistantService
{
    /**
     * Kirim pertanyaan beserta konteks berita terkurasi dan riwayat percakapan terbatas ke Google Gemini API.
     *
     * @param  list<array{role: string, text: string}>  $history
     * @param  list<int>  $allowedArticleIds
     * @return array{reply: string, recommended_article_ids: list<int>, has_structured_ids: bool}
     */
    public function ask(string $userMessage, string $portalContext, array $history = [], array $allowedArticleIds = []): array
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        $primaryModel = trim((string) config('services.gemini.model', 'gemini-4-hydrogen')) ?: 'gemini-4-hydrogen';
        $fallbackModel = trim((string) config('services.gemini.fallback_model', 'gemini-3.5-flash-lite'));
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $timeout = max(5, (int) config('services.gemini.timeout', 15));
        $connectTimeout = max(2, (int) config('services.gemini.connect_timeout', 5));

        if ($apiKey === '') {
            throw new Bm3AiException(
                'BM3-AI belum aktif karena konfigurasi layanan AI belum tersedia. Silakan hubungi pengelola portal.',
                503,
                'api_key_missing'
            );
        }

        $contents = [];
        foreach ($history as $turn) {
            $role = ($turn['role'] ?? 'user') === 'assistant' ? 'model' : 'user';
            $text = trim((string) ($turn['text'] ?? ''));
            if ($text !== '') {
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => $text]],
                ];
            }
        }

        $currentTurnText = "[KONTEKS DATA PORTAL BM3 NEWSROOM]\n"
            . $portalContext
            . "\n\n[PERTANYAAN PENGGUNA]\n"
            . $userMessage;

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $currentTurnText]],
        ];

        $payload = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $this->systemInstruction()],
                ],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => 4096,
                'responseMimeType' => 'application/json',
                'responseSchema' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'reply' => ['type' => 'STRING'],
                        'recommended_article_ids' => [
                            'type' => 'ARRAY',
                            'items' => ['type' => 'INTEGER'],
                        ],
                    ],
                    'required' => ['reply', 'recommended_article_ids'],
                ],
            ],
        ];

        $modelsToTry = array_values(array_unique(array_filter([
            $primaryModel,
            $fallbackModel,
            'gemini-3.5-flash-lite',
            'gemini-flash-lite-latest',
            'gemini-3.5-flash',
        ], fn (string $m): bool => $m !== '')));

        $lastException = null;
        $startedAt = microtime(true);

        foreach ($modelsToTry as $index => $model) {
            $hasNextModel = $index < (count($modelsToTry) - 1);
            $elapsed = microtime(true) - $startedAt;

            // Jaga batas waktu eksekusi web PHP (~26 detik) dengan memperketat timeout percobaan lanjutan
            $attemptTimeout = $index === 0 ? $timeout : max(5, min($timeout, (int) floor(25 - $elapsed)));
            if ($index > 0 && $elapsed >= 24) {
                break;
            }

            try {
                $rawText = $this->requestModel($baseUrl, $model, $apiKey, $payload, $connectTimeout, $attemptTimeout);

                return $this->parseStructuredResponse($rawText, $allowedArticleIds);
            } catch (Bm3AiException $e) {
                $lastException = $e;

                // Hanya lanjut ke fallback model jika gagal karena gangguan/beban/timeout/rate-limit/model tidak tersedia, bukan karena API key salah
                if ($hasNextModel && in_array($e->errorCode, ['upstream_timeout', 'upstream_error', 'upstream_rate_limit', 'empty_response'], true)) {
                    Log::info('BM3-AI switching to fallback model', [
                        'failed_model' => $model,
                        'fallback_model' => $modelsToTry[$index + 1],
                        'reason' => $e->errorCode,
                    ]);
                    continue;
                }

                throw $e;
            }
        }

        throw $lastException ?? new Bm3AiException(
            'Maaf, layanan BM3-AI sedang mengalami gangguan sementara. Silakan coba lagi nanti.',
            502,
            'upstream_error'
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function requestModel(
        string $baseUrl,
        string $model,
        string $apiKey,
        array $payload,
        int $connectTimeout,
        int $timeout,
    ): string {
        $endpoint = "{$baseUrl}/models/{$model}:generateContent";

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->connectTimeout($connectTimeout)
                ->timeout($timeout)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])
                ->post($endpoint, $payload);
        } catch (ConnectionException $e) {
            Log::warning('BM3-AI Gemini connection timeout/failure', [
                'model' => $model,
                'error' => $e->getMessage(),
            ]);

            throw new Bm3AiException(
                'Koneksi ke layanan BM3-AI sedang lambat atau terputus. Silakan coba beberapa saat lagi.',
                504,
                'upstream_timeout'
            );
        }

        if (! $response->successful()) {
            $status = $response->status();
            Log::warning('BM3-AI Gemini HTTP error', [
                'model' => $model,
                'status' => $status,
            ]);

            if (in_array($status, [400, 401, 403], true)) {
                throw new Bm3AiException(
                    'Layanan BM3-AI belum dapat memproses permintaan karena konfigurasi akses tidak valid.',
                    503,
                    'upstream_auth_error'
                );
            }

            if ($status === 429) {
                throw new Bm3AiException(
                    'Antrean BM3-AI sedang padat. Mohon tunggu sebentar lalu coba lagi ya.',
                    429,
                    'upstream_rate_limit'
                );
            }

            throw new Bm3AiException(
                'Maaf, layanan BM3-AI sedang mengalami gangguan sementara. Silakan coba lagi nanti.',
                502,
                'upstream_error'
            );
        }

        $rawText = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');

        if (trim($rawText) === '') {
            throw new Bm3AiException(
                'BM3-AI belum berhasil menyusun jawaban untuk pertanyaan tersebut. Coba ajukan dengan kalimat lain ya.',
                502,
                'empty_response'
            );
        }

        return $rawText;
    }

    /**
     * @param  list<int>  $allowedArticleIds
     * @return array{reply: string, recommended_article_ids: list<int>, has_structured_ids: bool}
     */
    private function parseStructuredResponse(string $rawText, array $allowedArticleIds): array
    {
        $clean = trim($rawText);
        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/s', $clean, $matches) === 1) {
            $clean = trim($matches[1]);
        }

        $decoded = json_decode($clean, true);

        if (is_array($decoded) && isset($decoded['reply']) && is_string($decoded['reply'])) {
            $reply = trim($decoded['reply']);
            $hasStructuredIds = array_key_exists('recommended_article_ids', $decoded) && is_array($decoded['recommended_article_ids']);
            $rawIds = $hasStructuredIds ? $decoded['recommended_article_ids'] : [];
            $validIds = [];

            foreach ($rawIds as $id) {
                $intId = (int) $id;
                if ($intId > 0 && in_array($intId, $allowedArticleIds, true) && ! in_array($intId, $validIds, true)) {
                    $validIds[] = $intId;
                }
            }

            return [
                'reply' => $reply !== '' ? $reply : 'Maaf, saya belum menemukan informasi yang sesuai di portal.',
                'recommended_article_ids' => array_slice($validIds, 0, 4),
                'has_structured_ids' => $hasStructuredIds,
            ];
        }

        // Fallback aman jika JSON terpotong atau tidak valid: jangan pernah tampilkan sintaks JSON mentah ke pengguna
        if (preg_match('/"reply"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"?/s', $clean, $replyMatch) === 1) {
            $extracted = stripcslashes($replyMatch[1]);
            $extracted = trim($extracted);
            if ($extracted !== '') {
                return [
                    'reply' => $extracted,
                    'recommended_article_ids' => [],
                    'has_structured_ids' => false,
                ];
            }
        }

        if (str_starts_with($clean, '{')) {
            return [
                'reply' => 'Maaf, jawaban sempat terpotong. Coba kirim ulang pertanyaanmu ya.',
                'recommended_article_ids' => [],
                'has_structured_ids' => false,
            ];
        }

        return [
            'reply' => $clean,
            'recommended_article_ids' => [],
            'has_structured_ids' => false,
        ];
    }

    private function systemInstruction(): string
    {
        return <<<'PROMPT'
Kamu adalah BM3-AI, asisten berita resmi portal sekolah BM3 Newsroom (SMK Bina Mandiri Multimedia).
Tentang website ini: BM3 Newsroom adalah portal berita dan informasi resmi SMK Bina Mandiri Multimedia (BM3) yang menyajikan berita sekolah, prestasi siswa, liputan kegiatan, akademik & vokasi, pengumuman, serta agenda sekolah.

ATURAN KETAT:
1. Jawab HANYA berdasarkan profil website di atas serta data artikel terbit (status published) dan agenda sekolah yang diberikan pada blok [KONTEKS DATA PORTAL BM3 NEWSROOM].
2. DILARANG mengarang informasi, berita, nama orang, tanggal, lokasi, angka, atau fakta yang tidak tercantum di konteks.
3. Jika pengguna meminta rekomendasi/saran berita atau berita yang bagus untuk dibaca, pilih berita yang relevan dari DAFTAR ARTIKEL TERBIT di konteks, jelaskan secara ringkas dan menarik alasan mengapa berita tersebut layak dibaca, dan masukkan ID artikelnya ke "recommended_article_ids".
4. Jika pengguna bertanya tentang topik spesifik (misalnya "PKL") dan konteks menyatakan 0 artikel terbit ditemukan, sampaikan dengan jujur dan ramah bahwa berita tentang topik tersebut belum tersedia di BM3 Newsroom.
5. Saat merangkum atau menyederhanakan berita, pertahankan fakta penting secara akurat (nama tokoh/penulis, tanggal terbit, lokasi/tempat, nama kegiatan) tanpa mengubah fakta.
6. Gunakan Bahasa Indonesia yang natural, komunikatif, ramah, ringkas, dan mudah dipahami siswa SMK.
7. Jangan pernah menyebut SQL, query, struktur database, API key, atau error internal sistem.
8. Kembalikan output dalam format JSON valid dengan tepat 2 field:
   - "reply": string jawaban untuk siswa. Jangan menuliskan markdown heading atau link mentah panjang; jika merujuk beberapa berita, beri nomor urut yang jelas (misal 1., 2.) sesuai urutan di konteks.
   - "recommended_article_ids": array integer ID artikel dari konteks yang relevan ditampilkan sebagai kartu berita interaktif di bawah jawaban (kosongkan [] jika pengguna hanya menyapa atau bertanya tentang fungsi website tanpa meminta berita).
PROMPT;
    }
}

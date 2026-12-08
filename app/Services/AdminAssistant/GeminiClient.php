<?php

namespace App\Services\AdminAssistant;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    /**
     * @param  array<int, array<string, mixed>>  $contents
     * @param  array<int, array<string, mixed>>  $functionDeclarations
     * @return array{ok: bool, status: int, data?: array<string, mixed>, error_message?: string}
     */
    public function generateContent(string $systemInstruction, array $contents, array $functionDeclarations): array
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        $model = trim((string) config('services.gemini.model', 'gemini-3.5-flash-lite'));

        if ($apiKey === '') {
            return [
                'ok' => false,
                'status' => 503,
                'error_message' => 'Asisten AI belum aktif. Admin perlu mengatur GEMINI_API_KEY.',
            ];
        }

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            urlencode($model !== '' ? $model : 'gemini-3.5-flash-lite'),
        );

        $payload = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $systemInstruction],
                ],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 1200,
            ],
        ];

        if ($functionDeclarations !== []) {
            $payload['tools'] = [
                ['functionDeclarations' => $functionDeclarations],
            ];
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])
                ->connectTimeout(5)
                ->timeout(30)
                ->post($endpoint, $payload);
        } catch (ConnectionException $exception) {
            Log::warning('Gemini admin assistant connection failed.', [
                'exception' => $exception::class,
            ]);

            return [
                'ok' => false,
                'status' => 503,
                'error_message' => 'Layanan asisten AI tidak dapat dijangkau saat ini. Coba lagi nanti.',
            ];
        }

        if (! $response->successful()) {
            Log::warning('Gemini admin assistant returned an error.', [
                'status' => $response->status(),
                'error_status' => $response->json('error.status'),
            ]);

            if ($response->status() === 429) {
                return [
                    'ok' => false,
                    'status' => 429,
                    'error_message' => 'Batas penggunaan asisten AI tercapai. Coba lagi sebentar lagi.',
                ];
            }

            if ($response->status() === 404) {
                return [
                    'ok' => false,
                    'status' => 502,
                    'error_message' => 'Model Gemini tidak ditemukan atau sudah tidak didukung. Periksa GEMINI_MODEL.',
                ];
            }

            return [
                'ok' => false,
                'status' => 502,
                'error_message' => 'Asisten AI gagal memproses permintaan. Periksa konfigurasi Gemini.',
            ];
        }

        return [
            'ok' => true,
            'status' => 200,
            'data' => $response->json() ?? [],
        ];
    }
}

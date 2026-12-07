<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class TranslationService
{
    public function translate(string $text, string $from = 'en', string $to = 'bn'): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }

        // 1. Primary: Gemini API
        $geminiResult = $this->translateWithGemini($text, $from, $to);
        if ($geminiResult !== null) {
            return $geminiResult;
        }

        // 2. Fallback: MyMemory API
        $myMemoryResult = $this->translateWithMyMemory($text, $from, $to);
        if ($myMemoryResult !== null) {
            return $myMemoryResult;
        }

        throw new RuntimeException('All translation providers failed.');
    }

    protected function translateWithGemini(string $text, string $from, string $to): ?string
    {
        $apiKey = config('services.gemini.key');
        $model  = config('services.gemini.model', 'gemini-2.5-flash');

        if (empty($apiKey)) {
            return null;
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                    'Content-Type'   => 'application/json',
                ])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'systemInstruction' => [
                        'parts' => [[
                            'text' => "You are a translator for HR employee records. Translate the user text from {$from} into natural, formal {$to} (Bangla if bn). Return ONLY the translated text with no quotes, explanations, or extra formatting.",
                        ]],
                    ],
                    'contents' => [[
                        'parts' => [[
                            'text' => $text,
                        ]],
                    ]],
                    'generationConfig' => [
                        'temperature' => 0.1,
                    ],
                ]);

            if ($response->failed()) {
                Log::warning('Gemini translation failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return null;
            }

            $translated = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));

            return $translated !== '' ? $translated : null;
        } catch (Throwable $e) {
            Log::warning('Gemini translation exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    protected function translateWithMyMemory(string $text, string $from, string $to): ?string
    {
        try {
            $query = [
                'q'        => $text,
                'langpair' => "{$from}|{$to}",
            ];

            // Optional: providing an email increases MyMemory's free daily limit
            if ($email = config('services.mymemory.email')) {
                $query['de'] = $email;
            }

            $response = Http::timeout(10)
                ->get('https://api.mymemory.translated.net/get', $query);

            if ($response->failed()) {
                Log::warning('MyMemory translation failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return null;
            }

            if ((int) $response->json('responseStatus') !== 200) {
                Log::warning('MyMemory non-200 responseStatus', ['body' => $response->json()]);
                return null;
            }

            $translated = trim((string) $response->json('responseData.translatedText', ''));

            return $translated !== '' ? $translated : null;
        } catch (Throwable $e) {
            Log::warning('MyMemory translation exception', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
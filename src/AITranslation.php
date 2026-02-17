<?php
/**
 * AI Translation Australia — PHP SDK
 * https://aitranslation.com.au/services/api
 *
 * Translate text, detect languages, look up words, and translate documents
 * with 40+ languages powered by AI.
 */

namespace AITranslation;

class AITranslation
{
    private string $apiKey;
    private string $baseUrl;
    private int $timeout;

    public function __construct(string $apiKey, string $baseUrl = 'https://aitranslation.com.au/api/v1', int $timeout = 30)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;
    }

    private function request(string $endpoint, array $body): array
    {
        $ch = curl_init("{$this->baseUrl}/{$endpoint}");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-API-Key: ' . $this->apiKey,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new AITranslationException("cURL error: {$error}");
        }

        $data = json_decode($response, true);

        if ($httpCode >= 400) {
            throw new AITranslationException($data['error'] ?? 'Request failed', $httpCode);
        }

        return $data;
    }

    /**
     * Translate text to a target language.
     *
     * @param string $text Text to translate (max 50,000 chars)
     * @param string $targetLang Target language code (e.g., "es", "fr", "zh")
     * @param string|null $sourceLang Source language code (auto-detected if null)
     * @return array{translated_text: string, source_lang: string, target_lang: string, chars: int, cached: bool, elapsed_ms: int}
     */
    public function translate(string $text, string $targetLang, ?string $sourceLang = null): array
    {
        $body = ['text' => $text, 'target_lang' => $targetLang];
        if ($sourceLang) $body['source_lang'] = $sourceLang;
        return $this->request('translate.php', $body);
    }

    /**
     * Detect the language of a text string.
     *
     * @param string $text Text to analyse (max 10,000 chars)
     * @return array{language_code: string, language_name: string, confidence: float, elapsed_ms: int}
     */
    public function detect(string $text): array
    {
        return $this->request('detect.php', ['text' => $text]);
    }

    /**
     * Look up a word with translations, definitions, examples, and synonyms.
     *
     * @param string $word Word to look up (max 200 chars)
     * @param string $targetLang Target language code
     * @param string|null $sourceLang Source language code (optional)
     * @return array{word: string, translation: string, definition: string, phonetic: string, examples: array, synonyms: array, elapsed_ms: int}
     */
    public function dictionary(string $word, string $targetLang, ?string $sourceLang = null): array
    {
        $body = ['word' => $word, 'target_lang' => $targetLang];
        if ($sourceLang) $body['source_lang'] = $sourceLang;
        return $this->request('dictionary.php', $body);
    }

    /**
     * Translate a pasted chat conversation while preserving message structure.
     *
     * @param string $text Pasted chat text (max 50,000 chars)
     * @param string $targetLang Target language code
     * @return array{messages: array, source_lang: string, target_lang: string, chars: int, elapsed_ms: int}
     */
    public function chatTranslate(string $text, string $targetLang): array
    {
        return $this->request('chat-translate.php', ['text' => $text, 'target_lang' => $targetLang]);
    }
}

class AITranslationException extends \Exception
{
    private ?int $statusCode;

    public function __construct(string $message, ?int $statusCode = null)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }
}

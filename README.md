# AI Translation Australia — PHP SDK

Official PHP SDK for the [AI Translation Australia](https://aitranslation.com.au) API. Translate text, detect languages, look up dictionary entries, and translate chat conversations with 40+ languages.

- [API Documentation](https://aitranslation.com.au/services/api)
- [Get a Free API Key](https://aitranslation.com.au/account/register)
- [Supported Languages](https://aitranslation.com.au/translate/)

## Installation

```bash
composer require aitranslation/aitranslation-php
```

## Quick Start

```php
use AITranslation\AITranslation;

$client = new AITranslation('YOUR_API_KEY');

// Translate text
$result = $client->translate('Hello, how are you?', 'es');
echo $result['translated_text']; // "Hola, ¿cómo estás?"

// Detect language
$lang = $client->detect('Bonjour le monde');
echo $lang['language_name']; // "French"

// Dictionary lookup
$entry = $client->dictionary('hello', 'ja');
echo $entry['translation']; // "こんにちは"
```

## API Methods

### `translate(string $text, string $targetLang, ?string $sourceLang = null): array`

Translate text to a target language. Source language is auto-detected if not provided.

```php
$result = $client->translate('Good morning', 'fr');
// ["translated_text" => "Bonjour", "source_lang" => "en", "target_lang" => "fr", "chars" => 12, "cached" => false, "elapsed_ms" => 340]
```

### `detect(string $text): array`

Detect the language of a text string.

```php
$result = $client->detect('これは日本語です');
// ["language_code" => "ja", "language_name" => "Japanese", "confidence" => 0.98, "elapsed_ms" => 120]
```

### `dictionary(string $word, string $targetLang, ?string $sourceLang = null): array`

Look up a word with translations, definitions, examples, and synonyms.

```php
$result = $client->dictionary('run', 'es');
// ["word" => "run", "translation" => "correr", "definition" => "...", "examples" => [...], "synonyms" => [...]]
```

### `chatTranslate(string $text, string $targetLang): array`

Translate a pasted chat conversation while preserving message structure.

```php
$result = $client->chatTranslate("John: 你好\nJane: 你好吗？", 'en');
// ["messages" => [["sender" => "John", "original" => "你好", "translation" => "Hello", ...], ...]]
```

## Error Handling

```php
use AITranslation\AITranslation;
use AITranslation\AITranslationException;

try {
    $result = $client->translate('Hello', 'xx');
} catch (AITranslationException $e) {
    echo "API Error ({$e->getStatusCode()}): {$e->getMessage()}";
}
```

## Free Tier

The API includes a free tier with 100,000 characters per month. [Sign up here](https://aitranslation.com.au/account/register).

## Supported Languages

40+ languages including English, Spanish, French, German, Chinese (Simplified & Traditional), Japanese, Korean, Arabic, Hindi, Vietnamese, Thai, Indonesian, and [many more](https://aitranslation.com.au/translate/).

## License

MIT

## Links

- [AI Translation Australia](https://aitranslation.com.au)
- [API Documentation](https://aitranslation.com.au/services/api)
- [Free Text Translator](https://aitranslation.com.au/tools/translator)
- [Document Translation](https://aitranslation.com.au/services/translate)
- [Translation Widget](https://aitranslation.com.au/embed/)

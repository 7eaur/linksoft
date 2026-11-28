<?php

namespace App\Services\Translate;

use App\Services\LocalizationService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class AzureTranslateService
{
    public function __construct(private LocalizationService $catalogs)
    {
    }

    public function isConfigured(): bool
    {
        $endpoint = $this->setting('end_point_url');
        $parts = parse_url($endpoint);
        return ($parts['scheme'] ?? '') === 'https'
            && filled($parts['host'] ?? null)
            && !isset($parts['user']) && !isset($parts['pass'])
            && !isset($parts['query']) && !isset($parts['fragment'])
            && filled($this->setting('subscription_key'));
    }

    public function translate(string $locale, array $source): array
    {
        $work = [];
        foreach ($source as $key => $text) {
            $key = (string) $key;
            if ($this->technical($key)) {
                continue;
            }
            $tokens = [];
            foreach ($this->catalogs->tokens($text) as $token) {
                $marker = 'ZXQ' . bin2hex(random_bytes(6)) . 'QXZ';
                $offset = strpos($text, $token);
                $text = substr_replace($text, $marker, $offset, strlen($token));
                $tokens[$marker] = $token;
            }
            if (mb_strlen($text) > 12000) {
                $this->failed();
            }
            $work[] = ['key' => $key, 'text' => $text, 'tokens' => $tokens];
        }

        $translations = [];
        $batch = [];
        $length = 0;
        foreach ($work as $item) {
            $size = mb_strlen($item['text']);
            if (count($batch) === 50 || $length + $size > 12000) {
                $translations += $this->request($locale, $batch);
                $batch = [];
                $length = 0;
            }
            $batch[] = $item;
            $length += $size;
        }
        if ($batch) {
            $translations += $this->request($locale, $batch);
        }

        return $translations;
    }

    private function request(string $locale, array $batch): array
    {
        $endpoint = rtrim($this->setting('end_point_url'), '/');
        $path = strtolower(parse_url($endpoint, PHP_URL_HOST)) === 'api.cognitive.microsofttranslator.com'
            ? '/translate' : '/translator/text/v3.0/translate';
        $params = http_build_query(['api-version' => '3.0', 'from' => 'en', 'to' => $locale, 'textType' => 'plain']);
        $headers = ['Ocp-Apim-Subscription-Key' => $this->setting('subscription_key')];
        if ($region = $this->setting('subscription_region')) {
            $headers['Ocp-Apim-Subscription-Region'] = $region;
        }

        try {
            $response = Http::asJson()->acceptJson()->withHeaders($headers)->withoutRedirecting()
                ->connectTimeout(5)->timeout(12)->post($endpoint . $path . '?' . $params,
                    array_map(static fn ($item) => ['Text' => $item['text']], $batch));
        } catch (ConnectionException) {
            $this->failed();
        }

        $results = $response->json();
        if (!$response->successful() || !is_array($results) || !array_is_list($results) || count($results) !== count($batch)) {
            $this->failed();
        }

        $translations = [];
        foreach ($batch as $position => $item) {
            $result = $results[$position]['translations'][0] ?? null;
            $text = $result['text'] ?? null;
            if (!is_string($text) || trim($text) === '' || ($result['to'] ?? null) !== $locale || str_contains($text, '<')) {
                $this->failed();
            }
            foreach ($item['tokens'] as $marker => $token) {
                if (substr_count($text, $marker) !== 1) {
                    $this->failed();
                }
            }

            $value = strtr($text, $item['tokens']);
            $this->catalogs->assertCompatible($item['key'], $value);
            $translations[$item['key']] = $value;
        }

        return $translations;
    }

    private function technical(string $key): bool
    {
        return (bool) preg_match('/^(?:[\d\s]+|[a-z][a-z0-9_]*:)$/D', $key)
            || in_array(strtolower($key), [
                'get', 'post', 'patch', 'put', 'delete', 'json', 'html', 'php', 'css', 'api',
                'google', 'github', 'facebook', 'paypal', 'azure', 'tawk', 'google analytics', 'node.js', 'curl', 'python', 'ruby',
            ], true);
    }

    private function setting(string $name): string
    {
        return trim((string) config("translateconfig.translate_method.azure.$name.value"));
    }

    private function failed(): never
    {
        throw ValidationException::withMessages(['translation' => __('Azure returned an incomplete or invalid translation. No changes were saved.')]);
    }
}

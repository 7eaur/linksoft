<?php

namespace App\Services;

use App\Models\Language;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LocalizationService
{
    public const CORE = ['ar', 'en'];

    public function bundled(string $locale): array
    {
        if (!preg_match('/^[a-z]{2,3}$/D', $locale)) {
            return [];
        }

        $path = lang_path("$locale.json");

        $localeLines = is_file($path) ? $this->decode(file_get_contents($path)) : [];

        return in_array($locale, self::CORE, true) ? $localeLines : array_replace($this->bundled('en'), $localeLines);
    }

    public function applyOverrides(string $locale, array $base): array
    {
        if (!in_array($locale, self::CORE, true)) {
            $base = array_replace($this->bundled('en'), $base);
        }

        try {
            $entries = DB::table('language_catalog_overrides as catalog')
                ->join('languages', 'languages.id', '=', 'catalog.language_id')
                ->where('languages.short_name', $locale)->value('catalog.entries');
        } catch (QueryException) {
            // Laravel can still display bundled messages before migration or during a DB outage.
            return $base;
        }

        return $this->merge($base, $this->decode($entries));
    }

    public function catalog(string $locale): array
    {
        return $this->applyOverrides($locale, $this->bundled($locale));
    }

    public function createCatalog(Language $language, string $source): void
    {
        $english = $this->bundled('en');
        $entries = [];
        foreach (array_keys($this->catalog($source)) as $key) {
            if (!array_key_exists($key, $english)) {
                $entries[$key] = (string) $key;
            }
        }

        $this->write($language, $entries);
    }

    public function updateKeyword(string $locale, string $key, string $value, bool $new = false): void
    {
        $this->mutate($locale, function ($entries, $catalog, $base) use ($key, $value, $new) {
            if ($new === array_key_exists($key, $catalog)) {
                $this->invalid('key', $new ? 'This keyword already exists.' : 'Keyword not found.');
            }

            if (!array_key_exists($key, $base) && $new && str_contains($key, '<')) {
                $this->invalid('key', 'New keywords must be plain text.');
            }

            $this->assertCompatible($key, $value);
            $entries[$key] = $value;
            return $entries;
        });
    }

    public function deleteKeyword(string $locale, string $key): void
    {
        $this->mutate($locale, function ($entries, $catalog, $base) use ($locale, $key) {
            if (!array_key_exists($key, $catalog)) {
                $this->invalid('key', 'Keyword not found.');
            }

            if (in_array($locale, self::CORE, true) && array_key_exists($key, $base)) {
                if (!array_key_exists($key, $entries)) {
                    $this->invalid('key', 'Bundled keywords cannot be deleted.');
                }
                unset($entries[$key]);
            } else {
                $entries[$key] = null;
            }

            return $entries;
        });
    }

    public function carryCatalogOnRename(Language $language): void
    {
        $entries = $this->entries($language);
        $legacyLines = array_diff_assoc($this->bundled($language->short_name), $this->bundled('en'));
        $this->write($language, array_replace($legacyLines, $entries));
    }

    public function import(string $locale, array $source, bool $overwrite): void
    {
        $this->mutate($locale, function ($entries, $catalog) use ($source, $overwrite) {
            foreach ($source as $key => $value) {
                if ($overwrite || !array_key_exists($key, $catalog)) {
                    $this->assertCompatible((string) $key, $value);
                    $entries[$key] = $value;
                }
            }
            return $entries;
        });
    }

    public function translationSnapshot(string $locale): array
    {
        $language = Language::where('short_name', $locale)->firstOrFail();
        $entries = $this->entries($language);
        return ['entries' => $entries, 'catalog' => $this->merge($this->bundled($locale), $entries)];
    }

    public function translationCandidates(array $snapshot, bool $overwrite): array
    {
        $catalog = $snapshot['catalog'];
        $english = $this->bundled('en');
        $source = $english + array_combine(array_keys($catalog), array_map('strval', array_keys($catalog)));

        return array_filter($source, function ($text, $key) use ($catalog, $snapshot, $overwrite) {
            return $overwrite || (!array_key_exists($key, $snapshot['entries']) &&
                (!isset($catalog[$key]) || $catalog[$key] === (string) $key || $catalog[$key] === $text));
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function publishTranslations(string $locale, array $translations, array $snapshot): void
    {
        if (!$translations) {
            return;
        }

        $this->mutate($locale, function ($entries, $catalog) use ($translations, $snapshot) {
            if ($entries !== $snapshot['entries'] || $catalog !== $snapshot['catalog']) {
                $this->invalid('translation', 'The catalog changed during translation. Try again.');
            }
            foreach ($translations as $key => $value) {
                $this->assertCompatible((string) $key, $value);
                $entries[$key] = $value;
            }
            return $entries;
        });
    }

    public function tokens(string $value): array
    {
        preg_match_all('/<[^<>]+>|&(?:#\w+|\w+);|\[\[[^\[\]]+\]\]|\{\{[^{}]+\}\}|(?<![\w]):[a-z_]\w*|%(?:\d+\$)?[sdif]/i', $value, $matches);
        return $matches[0];
    }

    public function assertCompatible(string $key, string $value): void
    {
        $required = static fn (array $tokens) => array_values(array_filter($tokens, static fn ($token) => !str_starts_with($token, '&')));
        $expected = $required($this->tokens($key));
        $actual = $required($this->tokens($value));
        $markup = static fn (array $tokens) => array_values(array_filter($tokens, static fn ($token) => str_starts_with($token, '<')));
        if ($markup($expected) !== $markup($actual)) {
            $this->invalid('value', 'Keep the original placeholders and markup.');
        }
        sort($expected);
        sort($actual);

        if ($expected !== $actual || preg_match('/<\s*\/?\s*[a-z!]/i', preg_replace('/<[^<>]+>/', '', $value))) {
            $this->invalid('value', 'Keep the original placeholders and markup.');
        }
    }

    private function mutate(string $locale, callable $change): void
    {
        DB::transaction(function () use ($locale, $change) {
            $language = Language::where('short_name', $locale)->lockForUpdate()->firstOrFail();
            $entries = $this->entries($language);
            $base = $this->bundled($locale);
            $this->write($language, $change($entries, $this->merge($base, $entries), $base));
        });
    }

    private function merge(array $base, array $entries): array
    {
        return array_filter(array_replace($base, $entries), static fn ($value) => is_string($value));
    }

    private function entries(Language $language): array
    {
        return $this->decode(DB::table('language_catalog_overrides')->where('language_id', $language->id)->value('entries'));
    }

    private function write(Language $language, array $entries): void
    {
        DB::table('language_catalog_overrides')->updateOrInsert(
            ['language_id' => $language->id],
            ['entries' => json_encode((object) $entries, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]
        );
    }

    private function decode(?string $json): array
    {
        return $json === null ? [] : json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => __($message)]);
    }
}

<?php

namespace App\Services;

use App\Models\Language;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use JsonException;
use RuntimeException;
use Illuminate\Validation\ValidationException;

class LocalizationService
{
    public const CORE = ['ar', 'en'];

    private const APPLICATION_GROUPS = ['auth', 'pagination', 'passwords', 'validation'];

    private ?array $englishPublication = null;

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
        if ($locale === 'en') {
            $publication = $this->englishPublication();

            return $publication === []
                ? $this->catalog('ar')
                : $this->mergeForLocale('en', $publication['interface'], $this->localeOverrides('en'));
        }

        if (!in_array($locale, self::CORE, true)) {
            $base = array_replace($this->bundled('en'), $base);
        }

        return $this->merge($base, $this->localeOverrides($locale));
    }

    public function catalog(string $locale): array
    {
        return $this->applyOverrides($locale, $locale === 'en' ? [] : $this->bundled($locale));
    }

    public function catalogForEditing(string $locale): array
    {
        return $locale === 'en'
            ? $this->mergeForLocale('en', $this->editingBase('en'), $this->localeOverrides('en'))
            : $this->catalog($locale);
    }

    public function englishIsAvailable(): bool
    {
        return $this->englishPublication() !== [];
    }

    public function interfaceLanguages(Collection $languages): Collection
    {
        $supported = $languages->whereIn('short_name', self::CORE)->sortBy('short_name');

        return ($supported->contains('short_name', 'en') && !$this->englishIsAvailable()
            ? $supported->where('short_name', '!=', 'en')
            : $supported)->values();
    }

    public function englishApplicationGroup(string $group): ?array
    {
        if (!in_array($group, self::APPLICATION_GROUPS, true)) {
            return null;
        }

        return $this->englishPublication()['groups'][$group] ?? $this->applicationGroup('ar', $group);
    }

    public function publishBundledEnglish(): void
    {
        $publication = [
            'interface' => $this->bundled('en'),
            'groups' => [],
        ];

        foreach (self::APPLICATION_GROUPS as $group) {
            $publication['groups'][$group] = $this->applicationGroup('en', $group);
        }

        if (!$this->coversArabicSource($publication)) {
            throw new RuntimeException('The English catalog does not cover the Arabic application keys.');
        }

        DB::transaction(function () use ($publication) {
            $language = Language::where('short_name', 'en')->lockForUpdate()->sole();
            DB::table('language_catalog_publications')->updateOrInsert(
                ['language_id' => $language->id],
                ['catalog' => json_encode($publication, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]
            );
        });

        $this->englishPublication = null;
    }

    public function extendPublishedEnglishInterface(array $keys): void
    {
        $newEntries = Arr::only($this->bundled('en'), $keys);

        DB::transaction(function () use ($newEntries) {
            $language = Language::where('short_name', 'en')->lockForUpdate()->first();
            if (!$language) {
                return;
            }

            $query = DB::table('language_catalog_publications')->where('language_id', $language->id);
            $publication = $this->decode($query->value('catalog'));
            if (!is_array($publication['interface'] ?? null) || $publication['interface'] === []) {
                // An additive upgrade must not publish an absent/unpublished language package.
                return;
            }

            $extended = $publication['interface'] + $newEntries;
            if ($extended !== $publication['interface']) {
                $publication['interface'] = $extended;
                $query->update(['catalog' => json_encode($publication, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
            }
        });

        $this->englishPublication = null;
    }

    private function englishPublication(): array
    {
        if ($this->englishPublication !== null) {
            return $this->englishPublication;
        }

        try {
            $json = DB::table('language_catalog_publications as publication')
                ->join('languages', 'languages.id', '=', 'publication.language_id')
                ->where('languages.short_name', 'en')->where('languages.status', 1)
                ->value('publication.catalog');
            $publication = $this->decode($json);
        } catch (QueryException | JsonException) {
            $publication = [];
        }

        return $this->englishPublication = $this->coversArabicSource($publication) ? $publication : [];
    }

    private function coversArabicSource(array $publication): bool
    {
        if (!$this->covers($this->bundled('ar'), $publication['interface'] ?? null)) {
            return false;
        }

        foreach (self::APPLICATION_GROUPS as $group) {
            $source = $this->applicationGroup('ar', $group);
            if ($group === 'validation') {
                // Display names for custom fields can legitimately differ by language.
                unset($source['attributes']);
            }

            $target = $publication['groups'][$group] ?? null;
            if (!is_array($target) || !$this->covers(Arr::dot($source), Arr::dot($target))) {
                return false;
            }
        }

        return true;
    }

    private function covers(array $source, mixed $target): bool
    {
        if ($source === [] || !is_array($target)) {
            return false;
        }

        foreach ($source as $key => $value) {
            if (!is_string($target[$key] ?? null) || trim($target[$key]) === '') {
                return false;
            }
        }

        return true;
    }

    private function applicationGroup(string $locale, string $group): array
    {
        $path = lang_path("$locale/$group.php");

        return is_file($path) ? require $path : [];
    }

    private function localeOverrides(string $locale): array
    {
        try {
            $entries = DB::table('language_catalog_overrides as catalog')
                ->join('languages', 'languages.id', '=', 'catalog.language_id')
                ->where('languages.short_name', $locale)->value('catalog.entries');

            return $this->decode($entries);
        } catch (QueryException | JsonException) {
            return [];
        }
    }

    private function editingBase(string $locale): array
    {
        return $locale === 'en'
            ? ($this->englishPublication()['interface'] ?? $this->bundled('en'))
            : $this->bundled($locale);
    }

    public function createCatalog(Language $language, string $source): void
    {
        $english = $this->bundled('en');
        $entries = [];
        foreach (array_keys($this->catalogForEditing($source)) as $key) {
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
        return ['entries' => $entries, 'catalog' => $this->mergeForLocale($locale, $this->editingBase($locale), $entries)];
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
            $base = $this->editingBase($locale);
            $this->write($language, $change($entries, $this->mergeForLocale($locale, $base, $entries), $base));
        });
    }

    private function mergeForLocale(string $locale, array $base, array $entries): array
    {
        return $this->merge($base, $locale === 'en' ? array_filter($entries, 'is_string') : $entries);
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
        $decoded = $json === null ? [] : json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        return is_array($decoded) ? $decoded : [];
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => __($message)]);
    }
}

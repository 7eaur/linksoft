<?php

namespace Tests\Unit;

use Illuminate\Support\Arr;
use PHPUnit\Framework\TestCase;

class LocalizationCatalogTest extends TestCase
{
    public function test_interface_catalogs_have_the_same_keys_and_placeholders(): void
    {
        $langPath = dirname(__DIR__, 2) . '/resources/lang/';
        $english = json_decode(file_get_contents($langPath . 'en.json'), true, 512, JSON_THROW_ON_ERROR);
        $arabic = json_decode(file_get_contents($langPath . 'ar.json'), true, 512, JSON_THROW_ON_ERROR);

        $this->assertEqualsCanonicalizing(array_keys($english), array_keys($arabic));

        foreach ($english as $key => $text) {
            $this->assertSame($this->placeholders($text), $this->placeholders($arabic[$key]), $key);
        }
    }

    public function test_validation_catalog_preserves_framework_keys_and_placeholders(): void
    {
        $langPath = dirname(__DIR__, 2) . '/resources/lang/';
        $english = require $langPath . 'en/validation.php';
        $arabic = require $langPath . 'ar/validation.php';

        unset($english['attributes'], $arabic['attributes']);

        $english = Arr::dot($english);
        $arabic = Arr::dot($arabic);
        $this->assertEqualsCanonicalizing(array_keys($english), array_keys($arabic));

        foreach ($english as $key => $text) {
            $this->assertSame($this->placeholders($text), $this->placeholders($arabic[$key]), $key);
        }
    }

    private function placeholders(string $text): array
    {
        preg_match_all('/(?<![\w\/]):[a-z_][a-z0-9_]*|\[\[[a-z0-9_]+\]\]|\{\{[a-z0-9_]+\}\}/i', $text, $matches);
        $placeholders = $matches[0];
        sort($placeholders);

        return $placeholders;
    }
}

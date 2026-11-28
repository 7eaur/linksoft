<?php

namespace App\Services\Translate;

use Illuminate\Validation\ValidationException;

class BaseTranslateService
{
    public function __construct(private AzureTranslateService $azure)
    {
    }

    public function isConfigured(): bool
    {
        return config('translateconfig.default') === 'azure' && $this->azure->isConfigured();
    }

    public function translate(string $locale, array $source): array
    {
        if ($locale === 'en' || !preg_match('/^[a-z]{2,3}$/D', $locale)) {
            throw ValidationException::withMessages(['translation' => __('Choose a supported target language other than English.')]);
        }

        if (!$this->isConfigured()) {
            throw ValidationException::withMessages(['translation' => __('Configure Azure in the hosting environment to translate keywords.')]);
        }

        return $this->azure->translate($locale, $source);
    }
}

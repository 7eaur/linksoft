<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class LocalizedSeo
{
    private const TEXT_FIELDS = [
        'page_title' => 100,
        'meta_title' => 191,
        'meta_description' => 500,
        'og_description' => 500,
        'meta_keywords' => 1000,
    ];

    public static function rules(): array
    {
        $rules = ['localized_seo' => ['sometimes', 'array:ar,en']];
        foreach (LocalizationService::CORE as $locale) {
            $prefix = 'localized_seo.' . $locale;
            $rules[$prefix] = ['sometimes', 'array:' . implode(',', array_keys(self::TEXT_FIELDS))];
            foreach (self::TEXT_FIELDS as $field => $max) {
                $rules[$prefix . '.' . $field] = ['sometimes', 'nullable', 'string', 'max:' . $max];
            }
        }

        return $rules;
    }

    public static function merge(?array $stored, array $incoming): array
    {
        $stored ??= [];
        foreach (LocalizationService::CORE as $locale) {
            foreach (self::TEXT_FIELDS as $field => $max) {
                if (!array_key_exists($field, $incoming[$locale] ?? [])) {
                    continue;
                }

                $value = trim($incoming[$locale][$field] ?? '');
                if ($value === '') {
                    unset($stored[$locale][$field]);
                } else {
                    $stored[$locale][$field] = $value;
                }
            }
        }

        return $stored;
    }

    public static function forView(Model $entity, ?string $translatedTitle, string $locale, array $shared = []): array
    {
        $locale = $locale === 'en' ? 'en' : 'ar';
        $chosen = $entity->localized_seo[$locale] ?? [];
        $title = $chosen['page_title'] ?? ($locale === 'en' ? $entity->page_title : null) ?? $translatedTitle;
        $description = $chosen['meta_description'] ?? ($locale === 'en' ? $entity->meta_description : null);

        return array_merge($shared, [
            'uses_localized_seo' => true,
            'page_title' => $title,
            'meta_title' => $chosen['meta_title'] ?? ($locale === 'en' ? $entity->meta_title : null) ?? $title,
            'meta_keywords' => $chosen['meta_keywords'] ?? ($locale === 'en' ? $entity->meta_keywords : null),
            'meta_description' => $description,
            'og_description' => $chosen['og_description'] ?? ($locale === 'en' ? $entity->og_description : null) ?? $description,
            'meta_robots' => $entity->meta_robots,
        ]);
    }
}

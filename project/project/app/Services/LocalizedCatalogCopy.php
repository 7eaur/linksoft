<?php

namespace App\Services;

class LocalizedCatalogCopy
{
    public const TEXT = ['note' => 500, 'description' => 12000, 'guide' => 12000];

    public static function rules(bool $orderFields): array
    {
        $rules = ['localized_copy' => ['sometimes', 'array:ar,en']];
        foreach (LocalizationService::CORE as $locale) {
            $prefix = "localized_copy.$locale";
            $rules[$prefix] = ['sometimes', 'array:' . implode(',', array_keys(self::TEXT)) . ($orderFields ? ',fields' : '')];
            foreach (self::TEXT as $field => $max) {
                $rules["$prefix.$field"] = ['nullable', 'string', "max:$max"];
            }
            if ($orderFields) {
                $rules["$prefix.fields"] = ['sometimes', 'array', 'max:60'];
                $rules["$prefix.fields.*"] = ['array:label,placeholder,note,options'];
                foreach (['label', 'placeholder', 'note'] as $field) {
                    $rules["$prefix.fields.*.$field"] = ['nullable', 'string', 'max:500'];
                }
                $rules["$prefix.fields.*.options"] = ['sometimes', 'array', 'max:60'];
                $rules["$prefix.fields.*.options.*"] = ['nullable', 'string', 'max:500'];
            }
        }

        return $rules;
    }

    public static function key(string $technicalKey): string
    {
        return hash('sha256', $technicalKey);
    }

    // Derive allowed translation keys from the actual saved checkout fields, not the submitted labels.
    public static function merge(?array $stored, array $incoming, mixed $orderInformation = null): array
    {
        $stored ??= [];
        $allowed = [];
        foreach ((array) $orderInformation as $definition) {
            $entry = (array) $definition;
            if (!is_string($entry['field_name'] ?? null) || $entry['field_name'] === '') {
                continue;
            }
            $allowed[self::key($entry['field_name'])] = array_fill_keys(
                array_map(fn ($key) => self::key((string) $key), array_keys((array) ($entry['option'] ?? []))), true);
        }

        foreach (LocalizationService::CORE as $locale) {
            $new = $incoming[$locale] ?? [];
            $edited = $stored[$locale] ?? [];
            foreach (array_keys(self::TEXT) as $field) {
                self::applyText($edited, $new, $field);
            }
            foreach ($new['fields'] ?? [] as $key => $item) {
                if (!isset($allowed[$key])) {
                    continue;
                }
                $labels = $edited['fields'][$key] ?? [];
                foreach (['label', 'placeholder', 'note'] as $field) {
                    self::applyText($labels, $item, $field);
                }
                foreach ($item['options'] ?? [] as $option => $value) {
                    if (!isset($allowed[$key][$option])) {
                        continue;
                    }
                    $labels['options'] ??= [];
                    self::applyText($labels['options'], [$option => $value], $option);
                }
                $edited['fields'][$key] = $labels;
            }
            $stored[$locale] = $edited;
        }

        return $stored;
    }

    private static function applyText(array &$target, array $source, string $key): void
    {
        if (array_key_exists($key, $source)) {
            $value = trim($source[$key] ?? '');
            if ($value === '') {
                unset($target[$key]);
            } else {
                $target[$key] = $value;
            }
        }
    }
}

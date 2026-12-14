<?php

namespace App\Traits;

use App\Services\LocalizedCatalogCopy;
use Illuminate\Support\HtmlString;

trait HasLocalizedCatalogCopy
{
    public function initializeHasLocalizedCatalogCopy(): void
    {
        $this->mergeCasts(['localized_copy' => 'array', 'localized_seo' => 'array']);
        $this->makeHidden(['localized_copy', 'localized_seo']);
    }

    public function displayCopy(string $field): ?string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';

        return $this->localized_copy[$locale][$field] ?? $this->getAttribute($field);
    }

    public function richDisplayCopy(string $field): HtmlString
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $text = $this->localized_copy[$locale][$field] ?? null;

        // New translations are plain text. Preserve existing rich legacy content exactly as before.
        return new HtmlString($text === null ? (string) $this->getAttribute($field) : nl2br(e($text)));
    }

    public function copyForApi(): array
    {
        $fields = [];
        foreach (['description', 'guide', 'note'] as $key) {
            $value = $this->displayCopy($key);
            $fields[$key] = $value === null || $key === 'note' ? $value : strip_tags($value);
        }

        return $fields;
    }

    public function orderInformationForApi(): array
    {
        $result = [];
        foreach ((array) $this->order_information as $definition) {
            if (!is_object($definition) && !is_array($definition)) {
                $result[] = $definition;
                continue;
            }

            $copy = (object) (array) $definition;
            foreach (['label' => 'field_value', 'placeholder' => 'field_placeholder', 'note' => 'field_note'] as $part => $key) {
                if (property_exists($copy, $key)) {
                    $copy->{$key} = $this->orderFieldCopy((object) $definition, $part);
                }
            }
            if (isset($copy->option)) {
                $options = (array) $copy->option;
                foreach ($options as $key => $label) {
                    $options[$key] = $this->orderFieldCopy((object) $definition, 'option', (string) $key);
                }
                $copy->option = is_array($copy->option) ? $options : (object) $options;
            }
            $result[] = $copy;
        }

        return $result;
    }

    public function orderFieldCopy(object $definition, string $part, ?string $optionKey = null): ?string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $field = LocalizedCatalogCopy::key((string) ($definition->field_name ?? ''));
        $copy = $this->localized_copy[$locale]['fields'][$field] ?? [];

        if ($optionKey !== null) {
            return $copy['options'][LocalizedCatalogCopy::key($optionKey)] ?? ((array) ($definition->option ?? []))[$optionKey] ?? null;
        }

        $original = ['label' => 'field_value', 'placeholder' => 'field_placeholder', 'note' => 'field_note'][$part] ?? null;

        return $copy[$part] ?? ($original === null ? null : ($definition->{$original} ?? null));
    }
}

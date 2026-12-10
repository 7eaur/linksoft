<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasLocalizedCatalogName
{
    public function initializeHasLocalizedCatalogName(): void
    {
        $this->makeHidden(['name_ar', 'name_en']);
    }

    public function localizedName(?string $locale = null): ?string
    {
        $column = $this->catalogNameColumn($locale ?? app()->getLocale());
        $name = $column === null ? null : $this->getAttribute($column);

        return is_string($name) && trim($name) !== '' ? $name : $this->name;
    }

    public function scopeMatchingCatalogName(Builder $query, string $term, ?string $locale = null): Builder
    {
        $column = $this->catalogNameColumn($locale ?? app()->getLocale());

        return $query->where(function (Builder $names) use ($column, $term) {
            $names->where($this->qualifyColumn('name'), 'like', "%$term%");
            if ($column !== null) {
                $names->orWhere($this->qualifyColumn($column), 'like', "%$term%");
            }
        });
    }

    private function catalogNameColumn(string $locale): ?string
    {
        return match ($locale) {
            'ar' => 'name_ar',
            'en' => 'name_en',
            default => null,
        };
    }
}

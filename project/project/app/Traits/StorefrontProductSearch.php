<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

trait StorefrontProductSearch
{
    public function scopeSearchStorefront(Builder $query, string $term): Builder
    {
        $term = trim($term);
        $lower = Str::lower($term);
        $aliases = [];
        foreach (config('storefront.product_aliases', []) as $name => $english) {
            if (Str::contains(Str::lower($english), $lower)) {
                $aliases[] = $name;
            }
        }

        return $query->where(function (Builder $names) use ($term, $aliases) {
            $names->where('name', 'like', "%{$term}%")->orWhereIn('name', $aliases);
        });
    }
}

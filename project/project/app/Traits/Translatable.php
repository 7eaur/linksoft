<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

trait Translatable
{
    public static function bootTranslatable(): void
    {
        static::addGlobalScope('language', function (Builder $builder) {
            if (Auth::getDefaultDriver() === 'admin') {
                return;
            }

            $model = $builder->getModel();
            $locale = app()->getLocale();
            $fallback = config('app.fallback_locale', 'en');

            $translation = DB::table($model->getTable() . ' as translation')
                ->join('languages as translation_language', 'translation_language.id', '=', 'translation.language_id')
                ->whereColumn('translation.' . $model->translationParentKey, $model->qualifyColumn($model->translationParentKey))
                ->where('translation_language.status', 1)
                ->whereIn('translation_language.short_name', array_unique([$locale, $fallback]))
                ->orderByRaw('CASE WHEN translation_language.short_name = ? THEN 0 ELSE 1 END', [$locale])
                ->orderBy('translation.id')
                ->select('translation.id')
                ->limit(1);

            $builder->where($model->getQualifiedKeyName(), '=', $translation);
        });
    }
}

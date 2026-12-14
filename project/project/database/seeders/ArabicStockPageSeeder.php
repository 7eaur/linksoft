<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ArabicStockPageSeeder extends Seeder
{
    public function run(): void
    {
        $changedPages = DB::transaction(function () {
            $arabic = DB::table('languages')->where('short_name', 'ar')->orderBy('id')->lockForUpdate()->get(['id']);
            $english = DB::table('languages')->where('short_name', 'en')->orderBy('id')->get(['id']);
            if ($arabic->count() !== 1 || $english->count() !== 1) {
                return [];
            }

            $map = require resource_path('lang/ar/stock-page-titles.php');
            $changed = [];
            foreach ($map as [$theme, $slug, $titleEn, $titleAr, $bodyFingerprint, $sectionsFingerprint]) {
                $pages = DB::table('pages')->where('slug', $slug)->where('template_name', $theme)
                    ->whereNull('custom_link')->get(['id', 'name']);
                if ($pages->count() !== 1) {
                    continue;
                }

                $page = $pages->first();
                $details = DB::table('page_details')->where('page_id', $page->id);
                if ((clone $details)->where('language_id', $arabic->first()->id)->exists()) {
                    continue;
                }

                $sources = (clone $details)->where('language_id', $english->first()->id)->get();
                if ($sources->count() !== 1) {
                    continue;
                }

                $source = $sources->first();
                if ($source->name !== $titleEn || $this->fingerprint($source->content) !== $bodyFingerprint
                    || $this->fingerprint($source->sections) !== $sectionsFingerprint) {
                    continue;
                }

                DB::table('page_details')->insert([
                    'page_id' => $page->id,
                    'language_id' => $arabic->first()->id,
                    'name' => $titleAr,
                    'content' => $source->content,
                    'sections' => $source->sections,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $changed[] = $page->name;
            }

            return $changed;
        });

        foreach (array_unique($changedPages) as $name) {
            Cache::forget("page_details_ar_{$name}");
        }
    }

    private function fingerprint(?string $value): ?string
    {
        return $value === null ? null : hash('sha256', $value);
    }
}

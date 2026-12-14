<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BilingualContentInventory extends Command
{
    protected $signature = 'localization:bilingual-inventory';

    protected $description = 'Report structural AR/EN content gaps without returning text or changing records';

    public function handle(): int
    {
        if (!app()->environment('testing')) {
            $this->error('Use a dedicated testing installation.');

            return self::FAILURE;
        }

        $languageIds = DB::table('languages')->whereIn('short_name', ['ar', 'en'])->orderBy('id')->get(['short_name', 'id']);
        $localeById = $languageIds->pluck('short_name', 'id')->all();
        $report = [
            'language_rows' => $languageIds->countBy('short_name')->all(),
            'content' => [],
            'catalog_names' => [],
            'known_shared_schema' => [
                'pages' => ['page_title', 'meta_title', 'meta_description', 'meta_keywords', 'og_description'],
                'blogs' => ['page_title', 'meta_title', 'meta_description', 'meta_keywords'],
                'cards' => ['description', 'guide', 'note', 'meta_title', 'meta_description'],
                'top_ups' => ['description', 'guide', 'note', 'order_information', 'meta_title', 'meta_description'],
                'campaigns' => ['name'],
            ],
        ];

        foreach ([
            'pages' => ['page_details', 'page_id', ['name', 'content']],
            'contents' => ['content_details', 'content_id', ['description']],
            'blogs' => ['blog_details', 'blog_id', ['title', 'description']],
        ] as $parent => [$details, $foreignKey, $fields]) {
            $report['content'][$parent] = $this->auditTranslations($parent, $details, $foreignKey, $fields, $localeById);
        }

        foreach (['categories', 'cards', 'card_services', 'top_ups', 'top_up_services'] as $table) {
            if (!Schema::hasColumns($table, ['id', 'name_ar', 'name_en'])) {
                $report['catalog_names'][$table] = ['status' => 'schema_unavailable'];
                continue;
            }

            $summary = ['rows' => 0, 'both_names' => 0, 'missing_ar' => 0, 'missing_en' => 0];
            foreach (DB::table($table)->select('id', 'name_ar', 'name_en')->lazyById() as $row) {
                $ar = $this->filledField($row->name_ar);
                $en = $this->filledField($row->name_en);
                ++$summary['rows'];
                $summary['both_names'] += (int) ($ar && $en);
                $summary['missing_ar'] += (int) !$ar;
                $summary['missing_en'] += (int) !$en;
            }

            $report['catalog_names'][$table] = $summary;
        }

        $this->line(json_encode($report, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

        return self::SUCCESS;
    }

    private function auditTranslations(string $parent, string $details, string $key, array $fields, array $localeById): array
    {
        if (!Schema::hasTable($parent) || !Schema::hasColumns($details, ['id', $key, 'language_id', ...$fields])) {
            return ['status' => 'schema_unavailable'];
        }

        $summary = ['parents' => 0, 'without_either_locale' => 0, 'with_both_locales' => 0,
            'missing_ar' => 0, 'missing_en' => 0, 'duplicates_ar' => 0, 'duplicates_en' => 0,
            'empty_fields' => ['ar' => array_fill_keys($fields, 0), 'en' => array_fill_keys($fields, 0)]];

        DB::table($parent)->select('id')->chunkById(500, function ($parents) use (&$summary, $details, $key, $fields, $localeById) {
            $rows = DB::table($details)->whereIn($key, $parents->pluck('id'))
                ->whereIn('language_id', array_keys($localeById))->select($key, 'language_id', ...$fields)->get()
                ->groupBy($key);

            foreach ($parents as $parent) {
                $variants = $rows->get($parent->id, collect())->groupBy(fn ($row) => $localeById[$row->language_id]);
                $ar = $variants->get('ar', collect());
                $en = $variants->get('en', collect());
                ++$summary['parents'];
                $summary['without_either_locale'] += (int) ($ar->isEmpty() && $en->isEmpty());
                $summary['with_both_locales'] += (int) ($ar->isNotEmpty() && $en->isNotEmpty());
                foreach (['ar' => $ar, 'en' => $en] as $locale => $items) {
                    $summary["missing_$locale"] += (int) $items->isEmpty();
                    $summary["duplicates_$locale"] += max(0, $items->count() - 1);
                    foreach ($items as $row) {
                        foreach ($fields as $field) {
                            $summary['empty_fields'][$locale][$field] += (int) !$this->filledField($row->{$field});
                        }
                    }
                }
            }
        });

        return $summary;
    }

    private function filledField(mixed $value): bool
    {
        return is_string($value) && !in_array(trim($value), ['', 'null', '{}', '[]'], true);
    }
}

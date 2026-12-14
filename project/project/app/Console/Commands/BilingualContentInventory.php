<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BilingualContentInventory extends Command
{
    private const MARKETING_FIELDS = [
        'title', 'sub_title', 'heading', 'sub_heading', 'form_title', 'form_sub_title',
        'contact_heading', 'contact_sub_heading', 'message_heading', 'description', 'trend_title',
        'trend_sub_title', 'button', 'button_name', 'kew-text', 'item', 'newsletter_text',
        'newsletter_button', 'message', 'review', 'copyright_text_two', 'login_page_heading',
        'login_page_sub_heading', 'register_page_heading', 'register_page_sub_heading',
    ];

    protected $signature = 'localization:bilingual-inventory
        {--strict : Fail on missing policy copy or an enabled notification channel lacking copy in either language}';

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
            ],
        ];

        foreach ([
            'pages' => ['page_details', 'page_id', ['name', 'content']],
            'contents' => ['content_details', 'content_id', ['description']],
            'blogs' => ['blog_details', 'blog_id', ['title', 'description']],
        ] as $parent => [$details, $foreignKey, $fields]) {
            $report['content'][$parent] = $this->auditTranslations($parent, $details, $foreignKey, $fields, $localeById);
        }

        $report['content']['policy_pages'] = $this->auditTranslations(
            'pages', 'page_details', 'page_id', ['name', 'content'], $localeById,
            ['privacy-and-policy', 'terms-and-conditions', 'cookie-policy']
        );
        $report['notifications'] = $this->auditNotifications($localeById);

        foreach (['categories', 'cards', 'card_services', 'top_ups', 'top_up_services', 'campaigns'] as $table) {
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

        if (!$this->option('strict')) {
            return self::SUCCESS;
        }

        $policies = $report['content']['policy_pages'];
        $notifications = $report['notifications'];
        $policyGaps = ($policies['parents'] ?? 0) < 6 || ($policies['with_both_locales'] ?? 0) !== ($policies['parents'] ?? 0)
            || ($policies['duplicates_ar'] ?? 0) > 0 || ($policies['duplicates_en'] ?? 0) > 0
            || array_sum($policies['empty_fields']['ar'] ?? []) + array_sum($policies['empty_fields']['en'] ?? []) > 0;
        $notificationGaps = isset($notifications['status'])
            || array_sum($notifications['missing_copy']['ar'] ?? []) + array_sum($notifications['missing_copy']['en'] ?? []) > 0
            || array_sum($notifications['duplicate_rows'] ?? []) > 0;
        $languageGaps = ($report['language_rows']['ar'] ?? 0) !== 1 || ($report['language_rows']['en'] ?? 0) !== 1;

        return $policyGaps || $notificationGaps || $languageGaps ? self::FAILURE : self::SUCCESS;
    }

    private function auditTranslations(string $parent, string $details, string $key, array $fields, array $localeById, array $slugs = []): array
    {
        if (!Schema::hasTable($parent) || !Schema::hasColumns($details, ['id', $key, 'language_id', ...$fields])) {
            return ['status' => 'schema_unavailable'];
        }

        $summary = ['parents' => 0, 'without_either_locale' => 0, 'with_both_locales' => 0,
            'missing_ar' => 0, 'missing_en' => 0, 'duplicates_ar' => 0, 'duplicates_en' => 0,
            'empty_fields' => ['ar' => array_fill_keys($fields, 0), 'en' => array_fill_keys($fields, 0)]];

        if ($parent === 'contents') {
            $summary['nested_field_gaps'] = ['ar' => [], 'en' => []];
        }

        DB::table($parent)->select('id')->when($slugs !== [], fn ($query) => $query->whereIn('slug', $slugs))
            ->chunkById(500, function ($parents) use (&$summary, $details, $key, $fields, $localeById, $parent) {
                $rows = DB::table($details)->whereIn($key, $parents->pluck('id'))
                    ->whereIn('language_id', array_keys($localeById))->select($key, 'language_id', ...$fields)->get()
                    ->groupBy($key);

                foreach ($parents as $parentRow) {
                    $variants = $rows->get($parentRow->id, collect())->groupBy(fn ($row) => $localeById[$row->language_id]);
                    $ar = $variants->get('ar', collect());
                    $en = $variants->get('en', collect());
                    if ($parent === 'contents' && $ar->isNotEmpty() && $en->isNotEmpty()) {
                        $copy = [];
                        foreach (['ar' => $ar, 'en' => $en] as $locale => $items) {
                            $copy[$locale] = json_decode($items->first()->description ?? '', true);
                        }
                        foreach (self::MARKETING_FIELDS as $field) {
                            foreach (['ar' => 'en', 'en' => 'ar'] as $locale => $other) {
                                if ($this->filledField($copy[$other][$field] ?? null) && !$this->filledField($copy[$locale][$field] ?? null)) {
                                    $summary['nested_field_gaps'][$locale][$field] = ($summary['nested_field_gaps'][$locale][$field] ?? 0) + 1;
                                }
                            }
                        }
                    }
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

    private function auditNotifications(array $localeById): array
    {
        $channels = ['mail' => ['subject', 'email'], 'sms' => ['sms'], 'in_app' => ['in_app'], 'push' => ['push']];
        $fields = ['language_id', 'template_key', 'notify_for', 'status', 'subject', 'email', 'sms', 'in_app', 'push'];
        if (!Schema::hasColumns('notification_templates', $fields)) {
            return ['status' => 'schema_unavailable'];
        }

        $counts = array_fill_keys(array_keys($channels), 0);
        $summary = ['template_audience_pairs' => 0, 'duplicate_rows' => ['ar' => 0, 'en' => 0],
            'enabled' => $counts, 'missing_copy' => ['ar' => $counts, 'en' => $counts]];
        $groups = DB::table('notification_templates')->whereIn('language_id', array_keys($localeById))
            ->whereNotNull('template_key')->orderBy('id')->get($fields)
            ->groupBy(fn ($row) => $row->notify_for . ':' . $row->template_key);

        foreach ($groups as $rows) {
            ++$summary['template_audience_pairs'];
            $variants = $rows->groupBy(fn ($row) => $localeById[$row->language_id]);
            foreach (['ar', 'en'] as $locale) {
                $summary['duplicate_rows'][$locale] += max(0, $variants->get($locale, collect())->count() - 1);
            }
            foreach ($channels as $channel => $required) {
                if (!$rows->contains(fn ($row) => !empty(json_decode($row->status ?? '', true)[$channel]))) {
                    continue;
                }
                ++$summary['enabled'][$channel];
                foreach (['ar', 'en'] as $locale) {
                    $row = $variants->get($locale, collect())->first();
                    foreach ($required as $field) {
                        if (!$this->filledField($row?->{$field})) {
                            ++$summary['missing_copy'][$locale][$channel];
                            break;
                        }
                    }
                }
            }
        }

        return $summary;
    }

    private function filledField(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }
        $trimmed = preg_replace('/[\s\x{00a0}\x{200b}\x{feff}]+/u', '', html_entity_decode(strip_tags($value)));

        return $trimmed !== null && !in_array($trimmed, ['', 'null', '{}', '[]'], true);
    }
}

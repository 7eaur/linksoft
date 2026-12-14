<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UpdateCardContentReview extends Command
{
    protected $signature = 'localization:update-card-review {--apply : Write drafts to the disposable bilingual lab}';

    protected $description = 'Prepare the bilingual Update Card copy for review, never for production';

    public function handle(): int
    {
        $copy = json_decode(file_get_contents(resource_path('content/update-card-review.json')), true, flags: JSON_THROW_ON_ERROR);

        if (!$this->option('apply')) {
            $this->info('Draft contains three policy slugs, two review pages and marketing copy in Arabic/English. No writes.');

            return self::SUCCESS;
        }

        $db = DB::connection();
        if (!app()->environment('testing') || $db->getDriverName() !== 'mysql'
            || !in_array($db->getConfig('host'), ['127.0.0.1', 'localhost'], true)
            || $db->getDatabaseName() !== 'linksoft_bilingual_lab') {
            $this->error('The draft can only be applied to the disposable bilingual MariaDB lab.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($copy) {
            $reference = $copy['contactReference'];
            $ids = DB::table('languages')->whereIn('short_name', ['ar', 'en'])->pluck('id', 'short_name');

            foreach (['ar', 'en'] as $locale) {
                if (!$ids->has($locale)) {
                    throw new \RuntimeException('Install both locale migrations first.');
                }

                foreach (['light', 'dark'] as $theme) {
                    foreach ($copy['pages'] as $slug => $variants) {
                        $draft = $variants[$locale];
                        $pageId = DB::table('pages')->where(['slug' => $slug, 'template_name' => $theme])->sole()->id;
                        $this->pageCopy($pageId, $ids[$locale], $draft['title'], $this->document($draft, $locale));
                    }

                    foreach (['faq', 'services'] as $kind) {
                        $title = $copy[$kind . 'Title'][$locale];
                        $pageId = $this->reviewPage($kind, $theme);
                        $this->pageCopy($pageId, $ids[$locale], $title, $this->guide($copy, $kind, $locale, $title));
                    }

                    $marketing = $copy['marketing'];
                    $about = $marketing['about'][$locale];
                    $contact = $marketing['contact'][$locale];
                    $campaign = $marketing['campaign'][$locale];
                    $hero = $marketing['hero'][$locale];

                    $this->section($theme . '_about', 'single', $ids[$locale], fn () => [
                        'title' => $about['title'], 'description' => $about['body'],
                    ]);
                    $this->section($theme . '_contact', 'single', $ids[$locale], fn () => [
                        'title' => $contact['title'], 'sub_title' => $contact['body'], 'form_title' => $contact['form'],
                        'form_sub_title' => $contact['body'], 'button' => $contact['button'],
                        'phone' => $reference['phone'], 'email' => $reference['email'], 'location' => $reference['location'][$locale],
                    ]);
                    $this->section($theme . '_campaign', 'single', $ids[$locale], fn () => [
                        'title' => $campaign['title'], 'sub_title' => $campaign['body'], 'heading' => $campaign['heading'],
                    ]);
                    $this->section($theme . '_hero', 'multiple', $ids[$locale], function (int $index) use ($copy, $locale, $theme, $hero) {
                        $slide = $index === 0 ? $hero : $copy['catalog'][($index - 1) % count($copy['catalog'])][$locale];
                        $fields = $theme === 'light'
                            ? ['title' => $hero['kicker'], 'sub_title' => $slide['title']]
                            : ['title' => $slide['title'], 'sub_title' => $hero['kicker']];
                        return $fields + ['description' => $slide['body'], 'button' => $hero['cta'],
                            'kew-text' => $hero['cta'], 'review_cards_link' => true];
                    });
                }

                $footer = $copy['marketing']['footer'][$locale];
                $this->section('social', 'single', $ids[$locale], fn () => [
                    'footer_phone' => $reference['phone'], 'footer_email' => $reference['email'],
                ]);
                $this->section('footer', 'single', $ids[$locale], fn () => [
                    'newsletter_text' => $footer['news'], 'newsletter_button' => $footer['subscribe'],
                    'copyright_text_two' => $footer['body'], 'message' => $footer['body'],
                    'footer_phone' => $reference['phone'], 'footer_email' => $reference['email'],
                    'footer_location' => $reference['location'][$locale],
                ]);
            }
        });

        foreach (['ar', 'en'] as $locale) {
            Cache::forget('manage_content_' . $locale);
            Cache::forget('footer_content_' . $locale);
        }

        $this->info('Drafts applied to the disposable lab. No products, prices, payment settings, or existing menus were modified.');

        return self::SUCCESS;
    }

    private function pageCopy(int $pageId, int $languageId, string $title, string $html): void
    {
        $key = ['page_id' => $pageId, 'language_id' => $languageId];
        $old = DB::table('page_details')->where($key)->orderBy('id')->first();
        $payload = ['name' => $title, 'content' => $html, 'updated_at' => now()];
        if ($old) {
            DB::table('page_details')->where('id', $old->id)->update($payload);
        } else {
            DB::table('page_details')->insert($key + $payload + ['created_at' => now()]);
        }
    }

    private function reviewPage(string $kind, string $theme): int
    {
        $slug = 'update-card-review-' . $kind;
        $key = ['slug' => $slug, 'template_name' => $theme];
        $id = DB::table('pages')->where($key)->value('id');
        return $id ?? DB::table('pages')->insertGetId($key + [
            'name' => $slug, 'page_title' => 'Update Card', 'meta_robots' => 'noindex,nofollow',
            'status' => 1, 'breadcrumb_status' => 0, 'type' => 0, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function section(string $name, string $type, int $languageId, callable $fields): void
    {
        $ids = DB::table('contents')->where(compact('name', 'type'))->orderBy('id')->pluck('id');
        foreach ($ids as $index => $contentId) {
            $key = ['language_id' => $languageId, 'content_id' => $contentId];
            $old = DB::table('content_details')->where($key)->orderBy('id')->first();
            $base = json_decode($old->description ?? '{}', true, flags: JSON_THROW_ON_ERROR) ?? [];
            $payload = ['description' => json_encode(array_replace($base, $fields($index)), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'updated_at' => now()];
            if ($old) {
                DB::table('content_details')->where('id', $old->id)->update($payload);
            } else {
                DB::table('content_details')->insert($key + $payload + ['created_at' => now()]);
            }
        }
    }

    private function document(array $copy, string $locale): string
    {
        $label = $locale === 'ar' ? 'مسودة للمراجعة • ليست سياسة معتمدة' : 'Review draft • not an approved policy';
        $html = '<p><strong>' . e($label) . '</strong></p><h1>' . e($copy['title']) . '</h1><p>' . e($copy['intro']) . '</p>';
        foreach ($copy['sections'] as [$title, $body]) {
            $html .= $this->block($title, $body);
        }
        return $html;
    }

    private function guide(array $copy, string $kind, string $locale, string $title): string
    {
        $html = '<h1>' . e($title) . '</h1>';
        $list = $kind === 'faq' ? $copy['faq'] : $copy['catalog'];
        foreach ($list as $item) {
            $html .= $this->block($item[$locale]['title'], $item[$locale]['body']);
        }
        if ($kind === 'services') {
            $how = $copy['marketing']['how'][$locale];
            $html .= '<h2>' . e($how['title']) . '</h2><ol>';
            foreach ($how['steps'] as $step) {
                $html .= '<li>' . e($step) . '</li>';
            }
            $html .= '</ol>';
        }
        return $html;
    }

    private function block(string $title, string $body): string
    {
        return '<h2>' . e($title) . '</h2><p>' . e($body) . '</p>';
    }
}

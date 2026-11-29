<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ArabicDemoContentSeeder extends Seeder
{
    private const SECTIONS = [
        'app_page', 'authentication', 'blog', 'card', 'contact', 'footer', 'promotion', 'topup',
        'dark_about', 'dark_blog', 'dark_buy_game_id', 'dark_campaign', 'dark_contact', 'dark_exclusive_card',
        'dark_hero', 'dark_testimonial', 'dark_top_up', 'dark_why_chose_us',
        'light_about', 'light_blog', 'light_brand', 'light_buy_game_id', 'light_campaign', 'light_contact',
        'light_exclusive_card', 'light_hero', 'light_testimonial', 'light_top_up',
        'light_trending_item', 'light_why_chose_us',
    ];

    private const TEXT_FIELDS = [
        'title', 'sub_title', 'heading', 'sub_heading', 'form_title', 'form_sub_title', 'contact_heading',
        'contact_sub_heading', 'message_heading', 'description', 'trend_title', 'trend_sub_title',
        'button', 'button_name', 'kew-text', 'item', 'newsletter_text', 'newsletter_button',
        'message', 'review', 'copyright_text_two', 'login_page_heading', 'login_page_sub_heading',
        'register_page_heading', 'register_page_sub_heading',
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $languages = DB::table('languages');
            $arabic = (clone $languages)->where('short_name', 'ar')->lockForUpdate()->first();
            $english = (clone $languages)->where('short_name', 'en')->first();

            if (!$arabic || !$english) {
                throw new \RuntimeException('Run the Arabic language migration before seeding content.');
            }

            $translations = require resource_path('lang/ar/demo-content.php');
            $richTranslations = require resource_path('lang/ar/store-rich-content.php');
            $sourceRows = DB::table('content_details')
                ->join('contents', 'contents.id', '=', 'content_details.content_id')
                ->where('content_details.language_id', $english->id)
                ->whereIn('contents.name', self::SECTIONS)
                ->orderBy('content_details.id')
                ->get(['content_details.content_id', 'content_details.description']);

            foreach ($sourceRows as $source) {
                $fields = json_decode($source->description ?? '', true);

                if (!is_array($fields) || DB::table('content_details')
                    ->where('language_id', $arabic->id)->where('content_id', $source->content_id)->exists()) {
                    continue;
                }

                $localized = $fields;

                foreach (self::TEXT_FIELDS as $field) {
                    $text = $fields[$field] ?? null;
                    if (is_string($text)) {
                        $localized[$field] = $translations[$text] ?? $richTranslations[hash('sha256', $text)] ?? $text;
                    }
                }

                if ($localized !== $fields) {
                    DB::table('content_details')->insert([
                        'language_id' => $arabic->id,
                        'content_id' => $source->content_id,
                        'description' => json_encode($localized, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        Cache::forget('manage_content_ar');
        Cache::forget('footer_content_ar');
    }
}

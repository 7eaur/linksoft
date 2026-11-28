<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\NotificationTemplate;
use App\Traits\Notify;
use Database\Seeders\ArabicDemoContentSeeder;
use Database\Seeders\ArabicDemoNotificationSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ArabicStoreContentTest extends TestCase
{
    use DatabaseTransactions;

    public function test_rich_about_copy_is_translated_without_overwriting_edited_arabic(): void
    {
        $arabic = Language::where('short_name', 'ar')->value('id');
        $aboutIds = DB::table('contents')->whereIn('name', ['light_about', 'dark_about'])->pluck('id');
        $about = DB::table('content_details')->where('language_id', $arabic)->whereIn('content_id', $aboutIds);

        (clone $about)->delete();
        $this->seed(ArabicDemoContentSeeder::class);
        $this->assertSame(2, (clone $about)->count());
        foreach ((clone $about)->pluck('description') as $row) {
            $fields = json_decode($row, true, 512, JSON_THROW_ON_ERROR);
            $this->assertSame('نبذة عن المتجر', $fields['title']);
            $this->assertStringContainsString('خدمات شحن الألعاب', $fields['description']);
            $this->assertStringNotContainsString('<pre', $fields['description']);
        }

        $custom = json_encode(['title' => 'نبذة عربية مخصصة'], JSON_UNESCAPED_UNICODE);
        (clone $about)->update(['description' => $custom]);
        $this->seed(ArabicDemoContentSeeder::class);
        $this->assertSame([$custom, $custom], (clone $about)->pluck('description')->all());
    }

    public function test_notifications_use_the_recipient_language_and_render_both_placeholder_formats(): void
    {
        $languageIds = Language::whereIn('short_name', ['ar', 'en'])->pluck('id', 'short_name');
        $this->seed(ArabicDemoNotificationSeeder::class);
        $arabic = NotificationTemplate::forRecipient('VERIFICATION_CODE', 0, $languageIds['ar']);
        $english = NotificationTemplate::forRecipient('VERIFICATION_CODE', 0, $languageIds['en']);

        $this->assertSame('ar', $arabic->lang_code);
        $this->assertSame('en', $english->lang_code);
        $this->assertNull(NotificationTemplate::forRecipient('VERIFICATION_CODE', 1, $languageIds['ar']));
        $this->assertStringContainsString('[[code]]', $arabic->email);

        $renderer = new class
        {
            use Notify {
                renderNotificationText as public substitute;
            }
        };
        $this->assertSame('رمزك 123456. مرجع 123456.', $renderer->substitute('رمزك [[code]]. مرجع {{code}}.', ['code' => '123456']));
        $arabic->delete();
        $this->assertSame('en', NotificationTemplate::forRecipient('VERIFICATION_CODE', 0, $languageIds['ar'])->lang_code);
    }
}

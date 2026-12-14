<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\NotificationTemplate;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class StockPasswordResetDuplicateTest extends TestCase
{
    use DatabaseTransactions;

    public function test_stock_duplicate_no_longer_conflicts_with_bilingual_reset_or_payout_templates(): void
    {
        $en = Language::where('short_name', 'en')->sole()->id;
        $ar = Language::where('short_name', 'ar')->sole()->id;

        foreach (['en' => $en, 'ar' => $ar] as $language => $id) {
            $effective = NotificationTemplate::forRecipient('PASSWORD_RESET', 0, $id);
            $this->assertSame($language, $effective->deliveryLocale());
            $this->assertStringContainsString('[[message]]', $effective->email);
            $this->assertSame(['mail' => '1', 'sms' => '0', 'in_app' => '0', 'push' => '0'], $effective->status);
        }

        $this->assertSame(0, Artisan::call('localization:bilingual-inventory'));
        $counts = json_decode(Artisan::output(), true, flags: JSON_THROW_ON_ERROR)['notifications'];
        $this->assertSame(['ar' => 0, 'en' => 0], $counts['duplicate_rows']);
        $this->assertSame(0, array_sum($counts['missing_copy']['ar']) + array_sum($counts['missing_copy']['en']));

        $archive = NotificationTemplate::where('language_id', $en)->where('template_key', 'LEGACY_RESET_PAYOUT_DUPLICATE')->sole();
        $payout = NotificationTemplate::forRecipient('PAYOUT_APPROVED', 0, $en);
        $this->assertSame($payout->email, $archive->email);
        $this->assertSame(['mail' => '0', 'sms' => '0', 'in_app' => '0', 'push' => '0'], $archive->status);
        $this->assertNotSame($payout->id, $archive->id);
    }

    public function test_migration_is_idempotent_and_does_not_touch_an_edited_duplicate(): void
    {
        $archive = NotificationTemplate::where('template_key', 'LEGACY_RESET_PAYOUT_DUPLICATE')->sole();
        $modified = $archive->replicate();
        $modified->template_key = 'PASSWORD_RESET';
        $modified->email = 'Operator edited this template';
        $modified->status = ['mail' => '1', 'sms' => '1', 'in_app' => '1', 'push' => '1'];
        $modified->save();

        $migration = require database_path('migrations/2026_12_14_100000_quarantine_stock_reset_payout_duplicate.php');
        $migration->up();
        $migration->up();
        $this->assertSame('PASSWORD_RESET', $modified->fresh()->template_key);
        $this->assertSame('Operator edited this template', $modified->fresh()->email);
        $this->assertSame(1, NotificationTemplate::where('template_key', 'LEGACY_RESET_PAYOUT_DUPLICATE')->count());
    }
}

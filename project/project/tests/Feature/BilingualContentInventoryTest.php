<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BilingualContentInventoryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_inventory_detects_field_and_channel_gaps_without_exposing_content(): void
    {
        $ids = DB::table('languages')->whereIn('short_name', ['ar', 'en'])->pluck('id', 'short_name');
        $before = $this->inventory();
        $parent = DB::table('contents')->insertGetId(['name' => 'fixture-content-audit', 'type' => 'single']);
        foreach (['ar' => ['heading' => '<p>&nbsp;</p>', 'url' => 'https://private.invalid'], 'en' => ['heading' => 'Sensitive fixture prose']] as $locale => $copy) {
            DB::table('content_details')->insert([
                'content_id' => $parent, 'language_id' => $ids[$locale], 'description' => json_encode($copy),
            ]);
        }
        DB::table('notification_templates')->insert([
            'language_id' => $ids['en'], 'template_key' => 'PRIVATE_FIXTURE_TEMPLATE', 'notify_for' => 0,
            'name' => 'Private fixture', 'sms' => 'Sensitive fixture prose', 'status' => json_encode(['sms' => 1]),
        ]);

        $after = $this->inventory();
        $this->assertSame(($before['content']['contents']['nested_field_gaps']['ar']['heading'] ?? 0) + 1,
            $after['content']['contents']['nested_field_gaps']['ar']['heading']);
        $this->assertSame(($before['content']['contents']['nested_field_gaps']['en']['url'] ?? 0),
            $after['content']['contents']['nested_field_gaps']['en']['url'] ?? 0);
        $this->assertSame($before['notifications']['missing_copy']['ar']['sms'] + 1,
            $after['notifications']['missing_copy']['ar']['sms']);
        $this->assertArrayHasKey('policy_pages', $after['content']);
        $this->assertStringNotContainsString('Sensitive fixture prose', Artisan::output());
        $this->assertStringNotContainsString('PRIVATE_FIXTURE_TEMPLATE', Artisan::output());
        $this->assertStringNotContainsString('private.invalid', Artisan::output());
    }

    private function inventory(): array
    {
        $this->assertSame(0, Artisan::call('localization:bilingual-inventory'));

        return json_decode(Artisan::output(), true, flags: JSON_THROW_ON_ERROR);
    }
}

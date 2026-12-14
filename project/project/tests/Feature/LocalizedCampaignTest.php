<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Campaign;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LocalizedCampaignTest extends TestCase
{
    use DatabaseTransactions;

    public function test_legacy_campaign_name_is_kept_and_bilingual_names_reach_the_store_and_api(): void
    {
        $admin = Admin::query()->firstOrFail();
        $admin->setRelation('role', new Role(['permission' => [title2snake('All Marketing')]]));
        $campaign = Campaign::firstOrNew();
        $campaign->forceFill([
            'name' => 'Legacy flash deal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'status' => 1,
        ])->save();

        $this->getJson('/api/campaign', ['Accept-Language' => 'ar'])->assertOk()
            ->assertJsonPath('message.campaign.name', 'Legacy flash deal');

        $this->actingAs($admin, 'admin')->withSession(['lang' => 'ar'])
            ->post(route('admin.campaign.store'), [
                'name' => 'Legacy flash deal',
                'name_ar' => 'عروض اختبار ديسمبر',
                'name_en' => 'December fixture deals',
                'date' => $campaign->start_date . ' to ' . $campaign->end_date,
                'status' => 1, 'cards' => [], 'topups' => [],
            ])->assertRedirect()->assertSessionHas('success', 'Campaign Updated Successfully');
        $this->assertSame('Legacy flash deal', $campaign->fresh()->name);

        auth()->forgetGuards();
        auth()->shouldUse('web');
        foreach (['ar' => 'عروض اختبار ديسمبر', 'en' => 'December fixture deals'] as $locale => $copy) {
            $this->getJson('/api/campaign', ['Accept-Language' => $locale])->assertOk()
                ->assertJsonPath('message.campaign.id', $campaign->id)
                ->assertJsonPath('message.campaign.name', $copy)
                ->assertJsonMissingPath('message.campaign.name_ar')
                ->assertJsonMissingPath('message.campaign.name_en');
            foreach (['light', 'dark'] as $theme) {
                $this->withSession(['lang' => $locale])->get('/?theme=' . $theme)->assertOk()
                    ->assertSee($copy);
            }
        }
    }
}

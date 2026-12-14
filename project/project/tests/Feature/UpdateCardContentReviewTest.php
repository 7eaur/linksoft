<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UpdateCardContentReviewTest extends TestCase
{
    use DatabaseTransactions;

    public function test_preview_import_is_explicit_and_refuses_other_environments(): void
    {
        $before = DB::table('page_details')->count();
        $this->assertSame(0, Artisan::call('localization:update-card-review'));
        $this->assertSame($before, DB::table('page_details')->count());

        $original = app()->environment();
        try {
            app()->instance('env', 'production');
            $this->assertSame(1, Artisan::call('localization:update-card-review', ['--apply' => true]));
        } finally {
            app()->instance('env', $original);
        }
        $this->assertSame($before, DB::table('page_details')->count());
    }

    public function test_bilingual_drafts_render_in_both_themes_without_creating_sellable_products(): void
    {
        if (DB::connection()->getDatabaseName() !== 'linksoft_bilingual_lab') {
            $this->markTestSkipped('Requires disposable bilingual MariaDB lab.');
        }
        $menuBefore = DB::table('manage_menus')->orderBy('id')->pluck('menu_items')->all();
        $cardsBefore = DB::table('cards')->count();
        $gatewaysBefore = DB::table('gateways')->orderBy('id')->pluck('status')->all();

        $this->assertSame(0, Artisan::call('localization:update-card-review', ['--apply' => true]));
        $rows = DB::table('page_details')->count();
        $this->assertSame(0, Artisan::call('localization:update-card-review', ['--apply' => true]));
        $this->assertSame($rows, DB::table('page_details')->count());
        $this->assertSame($menuBefore, DB::table('manage_menus')->orderBy('id')->pluck('menu_items')->all());
        $this->assertSame($cardsBefore, DB::table('cards')->count());
        $this->assertSame($gatewaysBefore, DB::table('gateways')->orderBy('id')->pluck('status')->all());

        foreach (['ar', 'en'] as $locale) {
            foreach (['light', 'dark'] as $theme) {
                $this->withSession(['lang' => $locale])->get('/?theme=' . $theme)->assertOk()
                    ->assertSee($locale === 'ar' ? 'شحن ألعاب وبطاقات رقمية مع أبديت كارد' : 'Game top-ups and digital cards with Update Card');
                $this->get('/update-card-review-faq')->assertOk()
                    ->assertSee($locale === 'ar' ? 'أين أجد معرّف اللاعب؟' : 'Where can I find my player ID?')
                    ->assertSee('mailto:updatecardye@gmail.com', false)
                    ->assertDontSee('example@gmail.com')
                    ->assertSee('noindex', false);
                $this->get('/update-card-review-services')->assertOk()
                    ->assertSee($locale === 'ar' ? 'الاشتراكات الرقمية' : 'Digital subscriptions')
                    ->assertSee($locale === 'ar' ? 'الدفع والشراء من المواقع العالمية' : 'Payments and purchases on international sites');
                foreach (['privacy-and-policy', 'terms-and-conditions', 'cookie-policy'] as $slug) {
                    $this->get('/' . $slug)->assertOk()
                        ->assertSee($locale === 'ar' ? 'ليست سياسة معتمدة' : 'not an approved policy');
                }
            }
        }
    }
}

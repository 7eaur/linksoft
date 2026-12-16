<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Card;
use App\Models\Category;
use App\Models\TopUp;
use App\Models\User;
use App\Services\LocalizedCatalogCopy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LocalizedCatalogCopyTest extends TestCase
{
    private bool $transactionStarted = false;

    protected function setUp(): void
    {
        parent::setUp();
        if (!app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1'
            || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab' || DB::getDefaultConnection() !== 'mysql') {
            $this->markTestSkipped('Requires the disposable Linksoft MariaDB fixture.');
        }

        DB::beginTransaction();
        $this->transactionStarted = true;
        Queue::fake();
    }

    protected function tearDown(): void
    {
        if ($this->transactionStarted) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    public function test_existing_products_keep_identity_and_checkout_keys_while_showing_two_languages(): void
    {
        $cardCat = Category::create(['name' => 'Fixture cards', 'type' => 'card']);
        $topCat = Category::create(['name' => 'Fixture top ups', 'type' => 'top_up']);
        $card = Card::create(['status' => 1, 'name' => 'Fixture Card', 'category_id' => $cardCat->id, 'region' => 'US', 'description' => '<p>Legacy description</p>']);
        $top = TopUp::create([
            'status' => 1, 'name' => 'Fixture Top-Up', 'category_id' => $topCat->id, 'region' => 'US',
            'order_information' => [
                ['field_name' => 'player_id', 'field_value' => 'Player ID', 'field_type' => 'text', 'field_placeholder' => 'ID'],
                ['field_name' => 'server', 'field_value' => 'Server', 'field_type' => 'select', 'option' => ['na_01' => 'Server 1']],
            ],
        ]);
        $before = $top->getRawOriginal('order_information');
        $top->services()->create(['name' => 'Test-only top-up package', 'status' => 1, 'price' => 12]);
        $field = LocalizedCatalogCopy::key('server');
        $option = LocalizedCatalogCopy::key('na_01');
        $playerField = LocalizedCatalogCopy::key('player_id');
        $fake = LocalizedCatalogCopy::key('not_a_checkout_field');

        $this->actingAs(Admin::orderBy('id')->firstOrFail(), 'admin');
        $cardUrl = route('admin.card.edit', $card->id);
        $topUrl = route('admin.topUpEdit', $top->id);
        $this->get($cardUrl)->assertOk()->assertSee('localized_copy[ar][description]');
        $this->get($topUrl)->assertOk()->assertSee("localized_copy[en][fields][$field][options][$option]");
        $this->post($cardUrl, [
            'save_scope' => 'localized_copy', 'category_id' => $topCat->id, 'name' => 'Do not write shared fields', 'region' => 'ZZ',
            'localized_copy' => [
                'ar' => ['description' => 'وصف بطاقة للاختبار', 'guide' => 'دليل البطاقة'],
                'en' => ['description' => 'Card description fixture <b>literal</b>.'],
            ],
        ])->assertRedirect()->assertSessionHasNoErrors()->assertSessionMissing('error')->assertSessionHas('success');

        $this->post($topUrl, [
            'save_scope' => 'localized_copy', 'category_id' => $cardCat->id, 'name' => 'Do not write shared fields', 'region' => 'ZZ',
            'field_value' => [1 => ['Do not rename technical field']],
            'localized_copy' => [
                'ar' => ['description' => 'وصف شحن للاختبار', 'fields' => [
                    $field => ['label' => 'المخدّم', 'options' => [$option => 'أمريكا الشمالية']],
                    $playerField => ['label' => 'معرّف اللاعب', 'note' => 'المعرّف من الملف التجريبي'],
                    $fake => ['label' => 'must not persist'],
                ]],
                'en' => ['description' => 'Top-up description fixture', 'fields' => [
                    $field => ['label' => 'Game server', 'options' => [$option => 'North America']],
                    $playerField => ['note' => 'See the fixture profile'],
                ]],
            ],
        ])->assertRedirect()->assertSessionHasNoErrors()->assertSessionMissing('error')->assertSessionHas('success');
        $this->assertSame('وصف بطاقة للاختبار', $card->fresh()->localized_copy['ar']['description'] ?? null);
        $this->assertSame($card->slug, $card->fresh()->slug);
        $this->assertSame($card->name, $card->fresh()->name);
        $this->assertSame($top->name, $top->fresh()->name);
        $this->assertSame('US', $top->fresh()->region);
        $this->assertSame($top->slug, $top->fresh()->slug);
        $this->post($topUrl, [
            'save_scope' => 'localized_copy',
            'localized_copy' => ['ar' => ['fields' => [$playerField => ['note' => 'المعرّف من إعدادات الملف التجريبي']]]],
        ])->assertRedirect()->assertSessionHasNoErrors()->assertSessionMissing('error')->assertSessionHas('success');
        $this->assertSame($before, $top->fresh()->getRawOriginal('order_information'));
        $this->assertSame('See the fixture profile', $top->fresh()->localized_copy['en']['fields'][$playerField]['note']);
        $this->assertArrayNotHasKey($fake, $top->fresh()->localized_copy['ar']['fields']);
        $this->assertArrayNotHasKey('localized_copy', $top->fresh()->toArray());

        Auth::guard('admin')->logout();
        Auth::shouldUse('web');
        foreach (['light', 'dark'] as $theme) {
            DB::table('basic_controls')->update(['theme' => $theme]);
            Cache::forget('ConfigureSetting');
            $this->withCookie('site_locale', 'ar')->get(route('card.details', $card->slug))->assertOk()
                ->assertSee('وصف بطاقة للاختبار')->assertSee('دليل البطاقة');
            $this->withCookie('site_locale', 'en')->get(route('card.details', $card->slug))->assertOk()
                ->assertSee('Card description fixture &lt;b&gt;literal&lt;/b&gt;.', false)->assertDontSee('وصف بطاقة للاختبار');
            $this->withCookie('site_locale', 'ar')->get(route('topUp.details', $top->slug))->assertOk()
                ->assertSee('وصف شحن للاختبار')->assertSee('المعرّف من إعدادات الملف التجريبي')->assertSee('المخدّم')->assertSee('أمريكا الشمالية')
                ->assertSee('name="server"', false)->assertSee('value="na_01"', false);
            $this->withCookie('site_locale', 'en')->get(route('topUp.details', $top->slug))->assertOk()
                ->assertSee('Top-up description fixture')->assertSee('See the fixture profile')->assertDontSee('المعرّف من إعدادات الملف التجريبي')->assertSee('Game server')->assertSee('North America')
                ->assertSee('name="server"', false)->assertSee('value="na_01"', false);
        }
        $customer = User::create([
            'firstname' => 'Fixture', 'username' => 'fixture_copy_customer',
            'email' => 'copy-fixture@example.test', 'password' => 'fixture-only-unusable',
            'status' => 1, 'identity_verify' => 2, 'address_verify' => 2,
        ]);
        $token = $customer->createToken('bilingual-fixture')->plainTextToken;
        foreach (['ar' => ['وصف شحن للاختبار', 'أمريكا الشمالية'], 'en' => ['Top-up description fixture', 'North America']] as $locale => [$description, $optionLabel]) {
            $headers = ['Authorization' => "Bearer $token", 'Accept-Language' => $locale];
            $this->getJson('/api/top-up/details?slug=' . $top->slug, $headers)
                ->assertOk()
                ->assertJsonPath('message.topUp.description', $description)
                ->assertJsonPath('message.topUp.order_information.1.field_name', 'server')
                ->assertJsonPath('message.topUp.order_information.1.option.na_01', $optionLabel)
                ->assertJsonMissingPath('message.topUp.localized_copy');
            $this->getJson('/api/top-up/details', $headers)->assertOk()
                ->assertJsonPath('status', 'failed')
                ->assertJsonPath('message', $locale === 'ar' ? 'رابط المنتج مطلوب.' : 'Slug is required.');
            $this->getJson('/api/card/details?card_id=900000', $headers)->assertOk()
                ->assertJsonPath('status', 'failed')
                ->assertJsonPath('message', $locale === 'ar' ? 'لم يُعثر على البطاقة.' : 'Card not found');

        }

    }
    public function test_product_metadata_is_localized_without_changing_its_slug_or_shared_robots(): void
    {
        $cardCat = Category::create(['name' => 'Fixture card metadata', 'type' => 'card']);
        $topCat = Category::create(['name' => 'Fixture topup metadata', 'type' => 'top_up']);
        $card = Card::create(['name' => 'Fixture product SEO card', 'category_id' => $cardCat->id, 'region' => 'US', 'status' => 1]);
        $top = TopUp::create(['name' => 'Fixture product SEO topup', 'category_id' => $topCat->id, 'region' => 'US', 'status' => 1]);
        DB::table('cards')->where('id', $card->id)->update(['meta_robots' => 'noindex,nofollow']);
        DB::table('top_ups')->where('id', $top->id)->update(['meta_robots' => 'noindex,nofollow']);

        $this->actingAs(Admin::orderBy('id')->firstOrFail(), 'admin');
        $rows = [
            [$card, route('admin.card.seo', $card->id), route('card.details', $card->slug)],
            [$top, route('admin.topUpSeo', $top->id), route('topUp.details', $top->slug)],
        ];
        foreach ($rows as [$entity, $edit, $details]) {
            $this->get($edit)->assertOk()->assertSee('localized_seo[ar][page_title]');
            $this->post($edit, ['localized_seo' => [
                'ar' => ['page_title' => 'منتج اختبار في البحث', 'meta_description' => 'وصف المنتج للظهور التجريبي'],
                'en' => ['page_title' => 'Product SEO Test', 'meta_description' => 'Product metadata fixture.'],
            ]])->assertRedirect()->assertSessionHasNoErrors()->assertSessionMissing('error');
            $this->assertSame($entity->slug, $entity->fresh()->slug);
            $this->assertSame('noindex,nofollow', $entity->fresh()->meta_robots);
        }
        Auth::guard('admin')->logout();
        Auth::shouldUse('web');
        foreach ($rows as [$entity, $edit, $details]) {
            $this->withCookie('site_locale', 'ar')->get($details)->assertOk()
                ->assertSee('منتج اختبار في البحث')->assertSee('وصف المنتج للظهور التجريبي')->assertDontSee('Product metadata fixture.');
            $this->withCookie('site_locale', 'en')->get($details)->assertOk()
                ->assertSee('Product SEO Test')->assertSee('Product metadata fixture.')->assertDontSee('وصف المنتج للظهور التجريبي');
        }
    }

}

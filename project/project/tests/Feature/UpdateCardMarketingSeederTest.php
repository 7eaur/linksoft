<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Card;
use App\Models\CardService;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\TopUp;
use App\Models\TopUpService;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\UpdateCardDemoSeeder;
use Database\Seeders\UpdateCardMarketingSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UpdateCardMarketingSeederTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-11-30 12:00:00'));
        $this->seed(UpdateCardDemoSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function order(string $type = 'topup', string $slug = 'ببجي موبايل', float $amount = 10): Order
    {
        $user = User::firstOrCreate(['username' => 'marketing_seed_fixture'], [
            'firstname' => 'Marketing', 'lastname' => 'Fixture', 'email' => 'marketing-seed@example.test',
            'password' => bcrypt('local-only-fixture'), 'status' => 1, 'email_verification' => 1,
            'sms_verification' => 1, 'two_fa_verify' => 1,
        ]);
        $this->actingAs($user, 'web');
        $class = $type === 'card' ? Card::class : TopUp::class;
        $product = $class::where('slug', slug($slug))->firstOrFail();
        $service = $product->activeServices()->firstOrFail();
        $order = Order::create(['user_id' => $user->id, 'order_for' => $type, 'amount' => $amount, 'utr' => 'DEMO-' . bin2hex(random_bytes(6))]);
        OrderDetail::create([
            'user_id' => $user->id, 'order_id' => $order->id, 'parent_id' => $product->id,
            'detailable_id' => $service->id, 'detailable_type' => get_class($service), 'name' => $service->name, 'price' => $amount,
        ]);
        return $order;
    }

    public function test_seed_is_repeatable_and_preserves_dates_usage_and_admin_edits(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $this->assertSame(1, Campaign::count());
        $contentIds = DB::table('contents')->whereIn('name', ['dark_campaign', 'light_campaign'])->pluck('id');
        $this->assertSame(4, DB::table('content_details')->whereIn('content_id', $contentIds)->count());
        $this->assertSame(7, Coupon::whereIn('code', ['DEMO10','GAMES15','CARDS02','NEXT20','PAST10','PAUSED5','LIMIT01'])->count());
        $this->assertSame(8, CardService::where('is_offered', 1)->count() + TopUpService::where('is_offered', 1)->count());
        $coupon = Coupon::where('code', 'DEMO10')->firstOrFail();
        $end = $coupon->end_date;
        $campaign = Campaign::firstOrFail();
        $campaign->name = 'حملة حررها مدير المتجر';
        $campaign->save();
        $coupon->title = 'اسم حرره المدير';
        $coupon->total_use = 8;
        $coupon->save();
        $service = TopUpService::where('is_offered', 1)->firstOrFail();
        $service->discount = 7;
        $service->save();
        Carbon::setTestNow(now()->addDays(3));
        $this->seed(UpdateCardMarketingSeeder::class);
        $this->assertSame($end, $coupon->fresh()->end_date);
        $this->assertSame('اسم حرره المدير', $coupon->fresh()->title);
        $this->assertEquals(8, $coupon->fresh()->total_use);
        $this->assertEquals(7, $service->fresh()->discount);
        $this->assertSame('حملة حررها مدير المتجر', $campaign->fresh()->name);
        $this->assertSame(1, Campaign::count());
    }

    public function test_campaign_scheduler_keeps_original_prices_and_restores_them_at_expiry(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $service = CardService::where('is_offered', 1)->firstOrFail();
        $original = (array) $service->old_data;
        $card = $service->card;
        $card->serviceWithLowestPrice();
        $this->artisan('app:campaign-check')->assertExitCode(0);
        $this->artisan('app:campaign-check')->assertExitCode(0);
        $this->assertEquals($original, (array) $service->fresh()->old_data);
        Carbon::setTestNow(Carbon::parse(Campaign::first()->end_date)->addDay());
        $this->artisan('app:campaign-check')->assertExitCode(0);
        $this->assertEquals($original['discount'], $service->fresh()->discount);
        $this->assertEquals($original['price'], $service->fresh()->price);
        $this->assertNull($service->fresh()->old_data);
        $this->assertEquals(0, $service->fresh()->is_offered);
        $this->assertEquals($original['discount'], $card->fresh()->serviceWithLowestPrice()->discount);
        $this->seed(UpdateCardMarketingSeeder::class);
        $this->assertEquals(0, $service->fresh()->is_offered);
    }

    public function test_campaign_stops_exactly_at_its_quantity_limit(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $service = TopUpService::where('is_offered', 1)->firstOrFail();
        $service->offered_sell = $service->max_sell;
        $service->save();
        $this->artisan('app:campaign-check')->assertExitCode(0);
        $this->assertEquals(0, $service->fresh()->is_offered);
        $this->assertEquals(0, $service->fresh()->discount);
    }

    public function test_coupon_eligibility_and_replacement_are_correct_on_the_web_route(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $order = $this->order('card', 'بطاقات أمازون');
        $url = route('topUp.user.couponApply');
        $this->postJson($url, ['utr' => $order->utr, 'couponCode' => 'CARDS02'])->assertJsonPath('status', 'success');
        $this->assertEquals(8, $order->fresh()->amount);
        $this->postJson($url, ['utr' => $order->utr, 'couponCode' => 'DEMO10'])->assertJsonPath('status', 'success');
        $this->assertEquals(9, $order->fresh()->amount);
        $this->assertEquals(1, $order->fresh()->discount);
        $this->postJson($url, ['utr' => $order->utr, 'couponCode' => 'DEMO10'])->assertJsonPath('status', 'error');
        $this->postJson($url, ['utr' => 'MISSING-ORDER', 'couponCode' => 'DEMO10'])->assertJsonPath('status', 'error');
        $this->postJson($url, ['utr' => $order->utr, 'couponCode' => 'GAMES15'])->assertJsonPath('status', 'error');
    }

    public function test_unavailable_coupons_and_wrong_products_are_rejected(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $order = $this->order('topup', 'تيك توك');
        foreach (['NEXT20', 'PAST10', 'PAUSED5', 'LIMIT01', 'GAMES15', 'CARDS02'] as $code) {
            $this->postJson(route('topUp.user.couponApply'), ['utr' => $order->utr, 'couponCode' => $code])->assertJsonPath('status', 'error');
            $this->assertEquals(10, $order->fresh()->amount);
        }
        $coupon = Coupon::where('code', 'DEMO10')->first();
        $this->assertSame('Running', $coupon->check_status);
        $this->assertSame('Awaiting-Running', Coupon::where('code', 'NEXT20')->first()->check_status);
        $this->assertSame('Expired', Coupon::where('code', 'PAST10')->first()->check_status);
        $this->assertSame('In-Active', Coupon::where('code', 'PAUSED5')->first()->check_status);
    }

    public function test_coupon_cannot_make_a_small_order_negative_or_discount_ineligible_basket_items(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $order = $this->order('card', 'بطاقات أمازون', 1);
        $this->postJson(route('topUp.user.couponApply'), ['utr' => $order->utr, 'couponCode' => 'CARDS02'])->assertJsonPath('status', 'success');
        $this->assertEquals(0, $order->fresh()->amount);
        $this->assertEquals(1, $order->fresh()->discount);
        $gameOrder = $this->order();
        $social = TopUp::where('slug', slug('تيك توك'))->first();
        OrderDetail::create(['user_id' => $gameOrder->user_id, 'order_id' => $gameOrder->id, 'parent_id' => $social->id, 'detailable_type' => TopUpService::class, 'detailable_id' => $social->activeServices()->first()->id]);
        $this->postJson(route('topUp.user.couponApply'), ['utr' => $gameOrder->utr, 'couponCode' => 'GAMES15'])->assertJsonPath('status', 'error');
    }

    public function test_the_same_coupon_rules_work_through_the_authenticated_api(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $order = $this->order();
        Sanctum::actingAs(User::findOrFail($order->user_id));
        $this->postJson('/api/apply-coupon', ['utr' => $order->utr, 'couponCode' => 'GAMES15'])->assertJsonPath('status', 'success');
        $this->assertEquals(8.5, $order->fresh()->amount);
        $this->postJson('/api/apply-coupon', ['utr' => $order->utr, 'couponCode' => 'DEMO10'])->assertJsonPath('status', 'success');
        $this->assertEquals(9, $order->fresh()->amount);
        $this->postJson('/api/apply-coupon', ['utr' => $order->utr, 'couponCode' => 'PAST10'])->assertJsonPath('status', 'failed');
        $this->postJson('/api/apply-coupon', ['utr' => $order->utr, 'couponCode' => 'CARDS02'])->assertJsonPath('status', 'failed');
    }

    public function test_existing_main_campaign_and_its_services_are_preserved(): void
    {
        $campaign = Campaign::create(['name' => 'حملة خاصة', 'status' => 0, 'start_date' => '2026-11-01', 'end_date' => '2026-12-20']);
        $this->seed(UpdateCardMarketingSeeder::class);
        $this->assertSame('حملة خاصة', $campaign->fresh()->name);
        $this->assertEquals(0, $campaign->fresh()->status);
        $this->assertSame(1, Campaign::count());
        $this->assertSame(0, CardService::where('is_offered', 1)->count() + TopUpService::where('is_offered', 1)->count());
        $this->assertTrue(Coupon::where('code', 'DEMO10')->exists());
    }

    public function test_saved_coupon_end_date_is_enforced_after_time_passes(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        $order = $this->order();
        $coupon = Coupon::where('code', 'DEMO10')->firstOrFail();
        $end = $coupon->end_date;
        Carbon::setTestNow(Carbon::parse($end)->addMinute());
        $this->seed(UpdateCardMarketingSeeder::class);
        $this->assertSame($end, $coupon->fresh()->end_date);
        $this->postJson(route('topUp.user.couponApply'), ['utr' => $order->utr, 'couponCode' => 'DEMO10'])->assertJsonPath('status', 'error');
        $this->assertEquals(10, $order->fresh()->amount);
    }

    public function test_promotion_pages_render_in_both_languages_and_themes(): void
    {
        $this->seed(UpdateCardMarketingSeeder::class);
        foreach (['ar', 'en'] as $language) {
            foreach (['light', 'dark'] as $theme) {
                $this->withSession(['lang' => $language])->get('/?theme=' . $theme)->assertOk()
                    ->assertSee($language === 'ar' ? 'عروض الشحن والبطاقات' : 'Top-up and gift card offers');
            }
        }
    }
}

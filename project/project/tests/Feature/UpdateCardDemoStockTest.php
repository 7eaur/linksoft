<?php

namespace Tests\Feature;

use App\Jobs\CodeSendBuyer;
use App\Jobs\UserTrackingJob;
use App\Models\Admin;
use App\Models\Card;
use App\Models\Code;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Database\Seeders\UpdateCardDemoAdminSeeder;
use Database\Seeders\UpdateCardDemoSeeder;
use Database\Seeders\UpdateCardDemoStockSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UpdateCardDemoStockTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Mail::fake();
        Bus::fake([UserTrackingJob::class]);
        $this->seed(UpdateCardDemoSeeder::class);
        $this->seed(UpdateCardDemoStockSeeder::class);
    }

    public function test_stock_is_repeatable_and_is_limited_to_demo_card_variants(): void
    {
        $this->assertSame(95, Code::where('passcode', 'like', 'DEMO-ONLY-%')->count());
        $ids = Code::where('passcode', 'like', 'DEMO-ONLY-%')->pluck('id')->all();
        $this->seed(UpdateCardDemoStockSeeder::class);
        $this->assertSame($ids, Code::where('passcode', 'like', 'DEMO-ONLY-%')->pluck('id')->all());
        $this->assertSame(19, Code::where('passcode', 'like', 'DEMO-ONLY-%')->distinct()->count('codeable_id'));
    }

    public function test_a_local_wallet_purchase_delivers_demo_codes_and_reseeding_does_not_reissue_them(): void
    {
        DB::table('basic_controls')->update(['email_notification' => 0, 'sms_notification' => 0, 'in_app_notification' => 0, 'push_notification' => 0]);
        Cache::forget('ConfigureSetting');
        $user = User::create(['username' => 'demo_stock_buyer', 'firstname' => 'Demo', 'lastname' => 'Buyer', 'email' => 'demo-stock@example.test', 'password' => Hash::make('local-stock-fixture'), 'balance' => 100, 'status' => 1, 'email_verification' => 1, 'sms_verification' => 1, 'two_fa_verify' => 1]);
        $service = Card::where('slug', slug('بطاقات أمازون'))->firstOrFail()->activeServices()->firstOrFail();
        $response = $this->actingAs($user, 'web')->postJson(route('card.user.singleOrder'), ['serviceId' => $service->id, 'quantity' => 2]);
        $response->assertJsonPath('status', true);
        $this->post($response->json('route'), ['gateway_id' => '-1'])->assertSessionHas('success');
        $order = Order::where('user_id', $user->id)->firstOrFail();
        $detail = $order->orderDetails()->firstOrFail();
        $codes = json_decode($detail->card_codes, true, 512, JSON_THROW_ON_ERROR);
        $this->assertEquals(1, $order->payment_status);
        $this->assertEquals(1, $order->status);
        $this->assertCount(2, $codes);
        foreach ($codes as $code) {
            $this->assertStringStartsWith('DEMO-ONLY-', $code);
            $this->assertFalse(Code::where('passcode', $code)->exists());
        }
        $this->assertSame(93, Code::where('passcode', 'like', 'DEMO-ONLY-%')->count());
        $this->seed(UpdateCardDemoStockSeeder::class);
        $this->assertSame(93, Code::where('passcode', 'like', 'DEMO-ONLY-%')->count());
        foreach ($codes as $code) {
            $this->assertFalse(Code::where('passcode', $code)->exists());
        }
    }

    public function test_short_stock_records_delivery_without_regenerating_consumed_codes(): void
    {
        $service = Card::where('slug', slug('بطاقات أمازون'))->firstOrFail()->activeServices()->firstOrFail();
        $order = Order::create(['order_for' => 'card', 'utr' => 'DEMO-STOCK-SHORT']);
        $detail = OrderDetail::create(['order_id' => $order->id, 'parent_id' => $service->card_id, 'detailable_id' => $service->id, 'detailable_type' => get_class($service), 'qty' => 7]);
        (new CodeSendBuyer($order))->handle();
        $this->assertEquals(2, $detail->fresh()->stock_short);
        $this->assertEquals(3, $order->fresh()->status);
        $this->seed(UpdateCardDemoStockSeeder::class);
        $this->assertSame(0, $service->codes()->count());
        $this->assertSame(90, Code::where('passcode', 'like', 'DEMO-ONLY-%')->count());
    }

    public function test_admin_uses_an_environment_hash_and_can_sign_in_through_the_normal_route(): void
    {
        $previous = getenv('DEMO_ADMIN_PASSWORD_HASH');
        putenv('DEMO_ADMIN_PASSWORD_HASH=' . Hash::make('local-admin-fixture'));
        try {
            $this->seed(UpdateCardDemoAdminSeeder::class);
            $this->seed(UpdateCardDemoAdminSeeder::class);
            $this->assertSame(1, Admin::where('username', 'admin')->count());
            $admin = Admin::where('username', 'admin')->firstOrFail();
            $this->assertTrue(Hash::check('local-admin-fixture', $admin->password));
            $this->assertNull($admin->role_id);
            $this->post(route('admin.login.submit'), ['username' => 'admin', 'password' => 'local-admin-fixture'])->assertRedirect('/admin/dashboard');
            $this->assertAuthenticatedAs($admin, 'admin');
        } finally {
            putenv($previous === false ? 'DEMO_ADMIN_PASSWORD_HASH' : 'DEMO_ADMIN_PASSWORD_HASH=' . $previous);
        }
    }
}

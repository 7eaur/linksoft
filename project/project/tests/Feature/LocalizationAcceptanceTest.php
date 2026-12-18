<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\TopUp;
use App\Jobs\UserTrackingJob;
use App\Models\Order;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\ArabicDemoPolicySeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LocalizationAcceptanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_demo_policies_are_idempotent_and_follow_the_content_language(): void
    {
        $localeIds = DB::table('languages')->whereIn('short_name', ['ar', 'en'])->pluck('id', 'short_name');
        $policyIds = DB::table('pages')->whereIn('slug', ['privacy-and-policy', 'terms-and-conditions', 'cookie-policy'])
            ->pluck('id');
        $arabicPolicies = DB::table('page_details')->whereIn('page_id', $policyIds)->where('language_id', $localeIds['ar']);

        // Restore the stock fixture state within the test transaction.
        (clone $arabicPolicies)->delete();
        $this->seed(ArabicDemoPolicySeeder::class);
        $this->assertSame(6, (clone $arabicPolicies)->count());

        $darkPrivacy = DB::table('pages')->where(['slug' => 'privacy-and-policy', 'template_name' => 'dark'])->value('id');
        $this->withSession(['lang' => 'ar'])->get('/privacy-and-policy?theme=dark')
            ->assertOk()->assertSee('class="localized-document" lang="ar"', false)->assertSee('خصوصية الأطفال');

        (clone $arabicPolicies)->where('page_id', $darkPrivacy)->update(['content' => '<h1>سياسة خاصة بالمتجر</h1>']);
        $this->seed(ArabicDemoPolicySeeder::class);
        $this->assertSame(6, (clone $arabicPolicies)->count());
        $this->get('/privacy-and-policy')->assertOk()->assertSee('سياسة خاصة بالمتجر');

        (clone $arabicPolicies)->where('page_id', $darkPrivacy)->delete();
        $this->get('/privacy-and-policy')->assertOk()
            ->assertSee('class="localized-document" lang="en"', false)
            ->assertSee('dir="ltr">', false)
            ->assertSee('Children’s Privacy');
    }

    public function test_registration_respects_the_switch_and_translates_form_validation(): void
    {
        DB::table('basic_controls')->update(['registration' => 0]);
        Cache::forget('ConfigureSetting');
        $this->withSession(['lang' => 'ar'])->get(route('register'))
            ->assertRedirect('/')->assertSessionHas('warning', 'Registration Has Been Disabled.');
        $this->assertSame('التسجيل غير متاح حاليًا.', __((string) session('warning')));

        DB::table('basic_controls')->update(['registration' => 1, 'manual_recaptcha' => 0, 'google_recaptcha' => 0]);
        Cache::forget('ConfigureSetting');
        foreach (['light', 'dark'] as $theme) {
            $this->get(route('register', ['theme' => $theme]))->assertOk()
                ->assertSee('lang="ar" dir="rtl"', false)->assertSee('name="first_name"', false);
        }
        $this->from(route('register'))->post(route('register'), ['phone_code' => '+967'])
            ->assertRedirect(route('register'))->assertSessionHasErrors(['first_name', 'email', 'password']);
        $this->get(route('register'))->assertOk()->assertSee('مطلوب');
    }

    public function test_wallet_purchase_and_refund_messages_with_an_isolated_order(): void
    {
        Bus::fake();
        Mail::fake();
        Http::preventStrayRequests();
        DB::table('basic_controls')->update([
            'email_notification' => 0, 'sms_notification' => 0, 'in_app_notification' => 0, 'push_notification' => 0,
        ]);
        Cache::forget('ConfigureSetting');

        $userId = DB::table('users')->insertGetId([
            'firstname' => 'Locale', 'lastname' => 'Fixture', 'username' => 'locale_order_fixture',
            'email' => 'locale-order@example.test', 'balance' => 0, 'status' => 1,
            'email_verification' => 1, 'sms_verification' => 1, 'two_fa_verify' => 1,
            'active_dashboard' => 'nightfall',
        ]);
        $user = User::findOrFail($userId);
        $order = Order::create(['user_id' => $user->id, 'order_for' => 'card', 'amount' => 5, 'utr' => 'LOCALIZATION-QA']);
        $checkout = route('card.user.order', ['utr' => $order->utr]);

        $this->actingAs($user, 'web')->withSession(['lang' => 'ar'])->get($checkout)->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false);
        $this->from($checkout)->post($checkout, ['gateway_id' => '-1'])->assertRedirect($checkout)
            ->assertSessionHas('error', 'You have sufficient balance to order');
        $this->assertSame('رصيد المحفظة غير كافٍ لإتمام الطلب.', __((string) session('error')));
        $this->assertEquals(0, $order->fresh()->payment_status);

        $user->update(['balance' => 10]);
        $this->from($checkout)->post($checkout, ['gateway_id' => '-1'])->assertRedirect()
            ->assertSessionHas('success', 'Order has been placed successfully');
        $this->assertEquals(5, $user->fresh()->balance);
        $this->assertEquals(1, $order->fresh()->payment_status);

        $payment = Transaction::where(['transactional_id' => $order->id, 'transactional_type' => Order::class])->sole();
        $this->assertSame('Payment For Card Via Wallet', $payment->remarks);
        $this->assertSame('دفع طلب بطاقة رقمية عبر المحفظة', $payment->localizedRemarks());

        // Cancellation is available when the existing fulfillment flow reports a stock shortage.
        $order->update(['status' => 3]);
        $admin = Admin::query()->firstOrFail();
        $admin->setRelation('role', new Role(['permission' => ['dashboard']]));
        $this->actingAs($admin, 'admin')->withSession(['lang' => 'ar'])
            ->post(route('admin.orderCard.cancel'), ['orderId' => $order->utr])
            ->assertRedirect(route('admin.403'));
        $this->assertEquals(5, $user->fresh()->balance);
        $this->assertEquals(3, $order->fresh()->status);

        $admin->role->permission = [title2snake('All Orders')];
        $this->post(route('admin.orderCard.cancel'), ['orderId' => $order->utr])
            ->assertRedirect()->assertSessionHas('success', 'Order has been canceled');
        $this->assertEquals(10, $user->fresh()->balance);
        $this->assertEquals(2, $order->fresh()->status);

        $refund = Transaction::where(['transactional_id' => $order->id, 'transactional_type' => Order::class, 'trx_type' => '+'])->sole();
        $this->assertSame('استرداد مبلغ طلب البطاقة', $refund->localizedRemarks());
        app()->setLocale('en');
        $this->assertSame('Card order refund', $refund->localizedRemarks());
    }
    public function test_topup_checkout_keeps_field_key_from_admin_edit_through_wallet_payment(): void
    {
        Bus::fake();
        Mail::fake();
        Http::preventStrayRequests();
        DB::table('basic_controls')->update([
            'email_notification' => 0, 'sms_notification' => 0, 'in_app_notification' => 0, 'push_notification' => 0,
        ]);
        Cache::forget('ConfigureSetting');

        $category = Category::create(['name' => 'Synthetic wallet checkout', 'type' => 'top_up', 'status' => 1]);
        $topUp = TopUp::create([
            'name' => 'Synthetic topup for wallet checkout', 'category_id' => $category->id, 'status' => 1,
            'region' => 'US', 'order_information' => [4 => [
                'field_name' => 'Region_Code', 'field_value' => 'Original region caption',
                'field_type' => 'select', 'option' => ['fixture_east' => 'East'],
            ]],
        ]);
        $package = $topUp->services()->create(['name' => 'Synthetic package', 'status' => 1, 'price' => 7]);
        $edit = route('admin.topUpEdit', $topUp->id);
        $base = [
            'name' => $topUp->name, 'category_id' => $category->id, 'region' => 'US',
            'field_value' => [4 => ['Updated region caption']],
            'field_type' => [4 => ['select']],
            'field_option_name' => [4 => ['fixture_east']],
            'field_option_value' => [4 => ['East']],
        ];
        $this->actingAs(Admin::query()->firstOrFail(), 'admin')->from($edit)
            ->post($edit, $base)->assertRedirect($edit)->assertSessionMissing('error')->assertSessionHas('success');
        $fields = (array) $topUp->fresh()->order_information;
        $this->assertSame('Updated region caption', $fields[4]->field_value);
        $this->assertSame('Region_Code', $fields[4]->field_name);

        $copy = array_replace($base, [
            'field_value' => $base['field_value'] + [5 => ['Region Code']],
            'field_type' => $base['field_type'] + [5 => ['text']],
        ]);
        $original = $topUp->fresh()->getRawOriginal('order_information');
        $this->post($edit, $copy)->assertRedirect($edit)->assertSessionHas('error');
        $this->assertSame($original, $topUp->fresh()->getRawOriginal('order_information'));

        $customer = User::findOrFail(DB::table('users')->insertGetId([
            'firstname' => 'Wallet', 'lastname' => 'Fixture', 'username' => 'qa_topup_wallet_checkout',
            'email' => 'qa-topup-wallet@example.test', 'balance' => 30, 'status' => 1,
            'email_verification' => 1, 'sms_verification' => 1, 'two_fa_verify' => 1,
            'active_dashboard' => 'nightfall',
        ]));
        $this->actingAs($customer, 'web');
        foreach (['ar' => 'دفع طلب الشحن المباشر عبر المحفظة', 'en' => 'Payment for Direct Top Up via Wallet'] as $locale => $message) {
            $this->withCookie('site_locale', $locale);
            $this->post(route('topUp.user.buy'), [
                'topUpId' => $topUp->id, 'serviceId' => $package->id, 'Region_Code' => 'fixture_east',
            ])->assertRedirect()->assertSessionMissing('error');

            $order = Order::where('user_id', $customer->id)->orderByDesc('id')->firstOrFail();
            $this->assertSame('fixture_east', $order->info->Region_Code->value);
            $this->assertSame('Updated region caption', $order->info->Region_Code->field);
            $this->assertEquals($package->id, $order->orderDetails->sole()->detailable_id);
            $checkout = route('topUp.user.order', ['utr' => $order->utr]);
            $this->get($checkout)->assertOk()->assertSee('lang="'.$locale.'"', false);
            $this->from($checkout)->post($checkout, ['gateway_id' => '-1'])->assertRedirect()
                ->assertSessionHas('success', 'Order has been placed successfully');
            $this->assertEquals(1, $order->fresh()->payment_status);
            $payment = Transaction::where(['transactional_id' => $order->id, 'transactional_type' => Order::class])->sole();
            $this->assertSame($message, $payment->localizedRemarks());
        }
        $this->assertEquals(16, $customer->fresh()->balance);
        Bus::assertDispatchedTimes(UserTrackingJob::class, 2);
        Mail::assertNothingSent();
    }

}

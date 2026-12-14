<?php

namespace Tests\Feature;

use App\Events\UserNotification;
use App\Models\Admin;
use App\Models\Language;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Services\FirebaseNotificationTransport;
use App\Services\SMS\BaseSmsService;
use App\Traits\Notify;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Mockery;
use Tests\TestCase;

class LocalizedNotificationDeliveryTest extends TestCase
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
    }

    protected function tearDown(): void
    {
        if ($this->transactionStarted) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    public function test_non_mail_channels_follow_recipient_language_without_network_or_cross_audience_delivery(): void
    {
        Event::fake([UserNotification::class]);
        DB::table('basic_controls')->update(['sms_notification' => 1, 'push_notification' => 1, 'in_app_notification' => 1]);
        Cache::forget('ConfigureSetting');
        config([
            'SMSConfig.default' => 'fixture_mock',
            'firebase' => ['projectId' => 'fixture-only', 'user_foreground' => 1, 'user_background' => 0],
        ]);

        $ar = Language::where('short_name', 'ar')->sole()->id;
        $en = Language::where('short_name', 'en')->sole()->id;
        $arabic = User::unguarded(fn () => User::create(['email' => 'channel-ar@example.test', 'username' => 'fixture_channel_ar',
            'password' => 'fixture-unusable', 'phone_code' => '967', 'phone' => '700000001', 'language_id' => $ar]));
        $english = User::unguarded(fn () => User::create(['email' => 'channel-en@example.test', 'username' => 'fixture_channel_en',
            'password' => 'fixture-unusable', 'phone_code' => '967', 'phone' => '700000002', 'language_id' => $en]));
        foreach ([[$arabic, 'اختبار [[order]]', 'ar', 'fixture-token-ar'], [$english, 'Fixture [[order]]', 'en', 'fixture-token-en']] as [$user, $text, $locale, $token]) {
            NotificationTemplate::create(['template_key' => 'BIL_NONMAIL_FIXTURE', 'notify_for' => 0, 'name' => 'Fixture',
                'language_id' => $user->language_id, 'lang_code' => $locale, 'status' => ['sms' => 1, 'in_app' => 1, 'push' => 1],
                'sms' => $text, 'push' => $text, 'in_app' => $text, 'short_keys' => ['order' => 'Fixture order']]);
            DB::table('fire_base_tokens')->insert(['tokenable_id' => $user->id, 'tokenable_type' => User::class, 'token' => $token]);
        }
        DB::table('fire_base_tokens')->insert([
            'tokenable_id' => $arabic->id, 'tokenable_type' => Admin::class, 'token' => 'fixture-admin-collision',
        ]);

        $transport = Mockery::mock(FirebaseNotificationTransport::class);
        $tests = [];
        $transport->shouldReceive('send')->twice()->withArgs(function ($project, $payload) use (&$tests) {
            $tests[] = [$project, $payload];
            return true;
        });
        app()->instance(FirebaseNotificationTransport::class, $transport);

        $sms = Mockery::mock(BaseSmsService::class);
        $sms->shouldReceive('sendSMS')->once()->with('967700000001', 'اختبار LAB-A')->andReturn(true);
        $sms->shouldReceive('sendSMS')->once()->with('967700000002', 'Fixture LAB-E')->andReturn(true);
        app()->instance(BaseSmsService::class, $sms);

        $notifier = new class { use Notify; };
        foreach ([[$arabic, 'en', 'LAB-A', 'اختبار LAB-A'], [$english, 'ar', 'LAB-E', 'Fixture LAB-E']] as [$user, $actor, $order, $sentText]) {
            app()->setLocale($actor);
            $this->assertTrue($notifier->sms($user, 'BIL_NONMAIL_FIXTURE', ['order' => $order]));
            $notifier->userPushNotification($user, 'BIL_NONMAIL_FIXTURE', ['order' => $order], ['action' => 'fixture']);
            $notifier->userFirebasePushNotification($user, 'BIL_NONMAIL_FIXTURE', ['order' => $order], 'fixture');
            $this->assertSame($sentText, $user->inAppNotification()->sole()->description->text);
        }

        $this->assertCount(2, $tests);
        foreach ([['fixture-token-ar', 'اختبار LAB-A'], ['fixture-token-en', 'Fixture LAB-E']] as $i => [$token, $body]) {
            [$project, $payloads] = $tests[$i];
            $this->assertSame('fixture-only', $project);
            $this->assertCount(1, $payloads);
            $this->assertSame($token, $payloads[0]['message']['token']);
            $this->assertSame($body, $payloads[0]['message']['notification']['body']);
        }
        Event::assertDispatchedTimes(UserNotification::class, 2);

        $template = NotificationTemplate::where('template_key', 'BIL_NONMAIL_FIXTURE')->where('language_id', $en)->sole();
        $template->status = ['sms' => 0, 'in_app' => 0, 'push' => 0];
        $template->save();
        $this->assertFalse($notifier->sms($english, 'BIL_NONMAIL_FIXTURE', ['order' => 'DISABLED']));
        $this->assertFalse($notifier->userPushNotification($english, 'BIL_NONMAIL_FIXTURE', ['order' => 'DISABLED']));
        $this->assertFalse($notifier->userFirebasePushNotification($english, 'BIL_NONMAIL_FIXTURE', ['order' => 'DISABLED']));
        $this->assertSame(1, $english->inAppNotification()->count());
    }
}

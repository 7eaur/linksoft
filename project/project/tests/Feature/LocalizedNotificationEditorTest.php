<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Language;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocalizedNotificationEditorTest extends TestCase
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

    public function test_each_channel_edits_only_the_target_language_key_and_audience(): void
    {
        $ar = Language::where('short_name', 'ar')->sole()->id;
        $en = Language::where('short_name', 'en')->sole()->id;
        $shared = [
            'template_key' => 'BIL_EDITOR_FIXTURE', 'name' => 'Fixture template', 'subject' => 'Subject [[order]]',
            'email' => 'Mail [[order]]', 'sms' => 'SMS [[order]]', 'in_app' => 'In-app [[order]]', 'push' => 'Push [[order]]',
            'email_from' => 'no-mail@example.test', 'short_keys' => ['order' => 'Order reference'],
            'status' => ['mail' => 1, 'sms' => 1, 'in_app' => 1, 'push' => 1],
        ];
        // Insert the English row before Arabic: editor tabs must not depend on result order.
        $english = NotificationTemplate::create($shared + ['notify_for' => 0, 'language_id' => $en, 'lang_code' => 'en']);
        $admin = NotificationTemplate::create($shared + ['notify_for' => 1, 'language_id' => $ar, 'lang_code' => 'ar']);
        $arabic = NotificationTemplate::create(array_replace($shared, [
            'notify_for' => 0, 'language_id' => $ar, 'lang_code' => 'ar', 'name' => 'قالب العميل العربي',
        ]));
        $this->actingAs(Admin::orderBy('id')->firstOrFail(), 'admin');

        $channels = [
            'email' => ['email.template', 'email_template', 'mail', 'mail_status'],
            'sms' => ['sms.template', 'sms_template', 'sms', 'sms_status'],
            'in_app' => ['in.app.notification.template', 'in_app_notification_template', 'in_app', 'in_app_status'],
            'push' => ['push.notification.template', 'push_notification_template', 'push', 'push_status'],
        ];
        foreach ($channels as $channel => [$route, $input, $flag, $statusInput]) {
            $before = $arabic->fresh();
            $this->get(route("admin.$route.edit", $english->id))->assertOk()->assertSee($before->name);
            $endpoint = route("admin.$route.update", [$english->id, $ar]);
            $payload = [
                'language_id' => $ar, 'name' => [$ar => 'قالب العميل العربي'],
                $input => [$ar => "اختبار $channel [[order]]"], $statusInput => 0,
            ];
            if ($channel === 'email') {
                $payload += ['subject' => [$ar => 'عنوان [[order]]'], 'email_from' => [$ar => 'no-mail@example.test']];
            }
            $this->put($endpoint, array_replace($payload, ['language_id' => $en]))
                ->assertSessionHasErrors('language_id');
            $this->put($endpoint, array_replace($payload, [$input => [$ar => 'نص بلا متغير']]))
                ->assertSessionHasErrors("$input.$ar");
            $this->assertSame($before->{$channel}, $arabic->fresh()->{$channel});
            $this->put($endpoint, $payload)->assertRedirect()->assertSessionHasNoErrors()->assertSessionHas('success');

            $saved = $arabic->fresh();
            $this->assertSame("اختبار $channel [[order]]", $saved->{$channel});
            $this->assertSame(array_replace($before->status, [$flag => 0]), $saved->status);
            foreach (array_diff(array_keys($channels), [$channel]) as $other) {
                $this->assertSame($before->{$other}, $saved->{$other});
            }
            $this->assertSame($english->{$channel}, $english->fresh()->{$channel});
            $this->assertSame($admin->{$channel}, $admin->fresh()->{$channel});
        }

        $this->assertSame(3, NotificationTemplate::where('template_key', 'BIL_EDITOR_FIXTURE')->count());
        $first = NotificationTemplate::create(array_replace($shared, [
            'template_key' => 'BIL_EDITOR_NEW_LOCALE_FIXTURE', 'notify_for' => 1, 'language_id' => $en, 'lang_code' => 'en',
        ]));
        $endpoint = route('admin.sms.template.update', [$first->id, $ar]);
        $payload = ['name' => [$ar => 'قالب جديد'], 'sms_template' => [$ar => 'رسالة [[order]]'], 'sms_status' => 1];
        $this->put($endpoint, $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->put($endpoint, $payload)->assertRedirect()->assertSessionHasNoErrors();
        $created = NotificationTemplate::where('template_key', $first->template_key)->where('language_id', $ar)->sole();
        $this->assertSame(1, (int) $created->notify_for);
        $this->assertSame(['mail' => 0, 'sms' => 1, 'in_app' => 0, 'push' => 0], $created->status);
        $this->assertNull($created->email);
        $this->assertSame('SMS [[order]]', $first->fresh()->sms);

    }
}

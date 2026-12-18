<?php

use App\Models\Language;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Traits\Notify;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (!app()->environment('testing') || DB::getDefaultConnection() !== 'mysql'
    || DB::connection()->getConfig('host') !== '127.0.0.1'
    || DB::getDatabaseName() !== 'linksoft_bilingual_lab'
    || config('queue.default') !== 'database' || config('mail.default') !== 'log'
    || !in_array((int) DB::connection()->getConfig('port'), [33326, 33327], true)) {
    throw new RuntimeException('Isolated MariaDB and log mailer required.');
}

$queue = 'bil27-local-mail';
$pending = fn () => DB::table('jobs')->where('queue', $queue)->count();
if (($argv[1] ?? '') === 'processed') {
    if ($pending() !== 0 || DB::table('failed_jobs')->where('queue', $queue)->exists()) {
        throw new RuntimeException('Expected zero remaining jobs and no failed mail jobs.');
    }
    echo "Restored mail queue completed: zero pending, zero failed.\n";
    exit;
}
if ($pending() !== 0) {
    throw new RuntimeException('Start with an empty lab mail queue.');
}
config(['queue.connections.database.queue' => $queue]);
DB::table('basic_controls')->update([
    'sender_email' => 'notice-bil27@example.test',
    'email_description' => '<p>Hello [[name]],</p>[[message]]',
    'email_notification' => 1,
    'sms_notification' => 0,
    'push_notification' => 0,
    'in_app_notification' => 0,
]);
Cache::forget('ConfigureSetting');

$notifier = new class { use Notify; };
foreach ([
    ['ar', 'en', 'BIL27-AR', 'إشعار اختبار', 'تم تسجيل الطلب التجريبي'],
    ['en', 'ar', 'BIL27-EN', 'Test notification', 'Synthetic order registered'],
] as [$recipientLocale, $actorLocale, $reference, $subject, $body]) {
    $language = Language::where('short_name', $recipientLocale)->sole();
    $user = User::unguarded(fn () => User::create([
        'username' => 'fixture_bil27_'.$recipientLocale,
        'email' => "fixture-bil27-$recipientLocale@example.test",
        'password' => 'fixture-unusable',
        'language_id' => $language->id,
    ]));
    NotificationTemplate::create([
        'template_key' => 'BIL27_RESTORE_FIXTURE', 'notify_for' => 0, 'name' => 'Synthetic recovery notification',
        'language_id' => $language->id, 'lang_code' => $recipientLocale, 'status' => ['mail' => 1],
        'subject' => $subject.' [[order]]', 'email' => '<p>'.$body.' {{order}}</p>',
    ]);
    app()->setLocale($actorLocale);
    $notifier->mail($user, 'BIL27_RESTORE_FIXTURE', ['order' => $reference]);
}
if ($pending() !== 2) {
    throw new RuntimeException('Expected exactly two serialized messages in the lab queue.');
}
echo "Source contains two recipient-localized mail jobs.\n";

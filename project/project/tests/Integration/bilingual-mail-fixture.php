<?php

// Run only against the local bilingual MariaDB fixture. No mail transport or queue worker is used.
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Mail\SendMail;
use App\Models\User;
use App\Traits\Notify;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

if (!app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1'
    || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab'
    || DB::getDefaultConnection() !== 'mysql') {
    throw new RuntimeException('Isolated MariaDB fixture required.');
}

$assert = static function (bool $condition, string $description): void {
    if (!$condition) {
        throw new RuntimeException($description);
    }
};

Mail::fake();
DB::beginTransaction();
try {
    DB::table('basic_controls')->update(['email_notification' => 1]);
    Cache::forget('ConfigureSetting');
    $ar = DB::table('languages')->where('short_name', 'ar')->value('id');
    $en = DB::table('languages')->where('short_name', 'en')->value('id') ?? throw new RuntimeException('EN fixture is missing.');
    foreach ([$ar => 'طلب [[order]]', $en => 'Order [[order]]'] as $id => $body) {
        DB::table('notification_templates')->insert([
            'language_id' => $id, 'template_key' => 'BIL_ORDER_FIXTURE', 'notify_for' => 0,
            'lang_code' => 'en', 'subject' => $body, 'name' => 'Fixture', 'email' => $body, 'short_keys' => '{}',
            'status' => '{"mail":true}',
        ]);
    }

    $notifier = new class {
        use Notify;
    };
    $first = new User(['email' => 'ar-fixture@example.test', 'username' => 'fixture_ar', 'language_id' => $ar]);
    $second = new User(['email' => 'en-fixture@example.test', 'username' => 'fixture_en', 'language_id' => $en]);
    app()->setLocale('en');
    $notifier->mail($first, 'BIL_ORDER_FIXTURE', ['order' => 'LAB-101']);
    app()->setLocale('ar');
    $notifier->mail($second, 'BIL_ORDER_FIXTURE', ['order' => 'LAB-202']);

    $queued = Mail::queued(SendMail::class)->values();
    $assert($queued->count() === 2, 'Expected two fake queued messages.');
    $assert($queued[0]->locale === 'ar', 'Arabic delivery must follow recipient language ID.');
    $assert($queued[1]->locale === 'en', 'English delivery must follow recipient language ID.');
    $assert(str_contains($queued[0]->message, 'طلب LAB-101'), 'Missing Arabic template or placeholder substitution.');
    $assert(str_contains($queued[1]->message, 'Order LAB-202'), 'Missing English template or placeholder substitution.');
    $assert(!str_contains($queued[0]->message, '[[order]]') && !str_contains($queued[1]->message, '[[order]]'), 'Unresolved order placeholder.');
    $assert($queued[0]->subject === 'طلب LAB-101', 'Missing translated Arabic subject variable.');
    $assert($queued[1]->subject === 'Order LAB-202', 'Missing translated English subject variable.');
    echo "8 isolated fake-mail assertions passed. No delivery occurred.\n";
} finally {
    DB::rollBack();
    Cache::forget('ConfigureSetting');
}

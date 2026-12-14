<?php

// Seed only an isolated installation. Never run this file with production data or channels.
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Card;
use App\Models\CardService;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;

if (!app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1'
    || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab' || DB::getDefaultConnection() !== 'mysql') {
    throw new RuntimeException('Isolated MariaDB fixture required.');
}

Queue::fake();
DB::transaction(function () {
    $id = DB::table('languages')->where('short_name', 'ar')->value('id');
    foreach (['daybreak', 'nightfall'] as $dashboard) {
        User::updateOrCreate(['email' => "$dashboard-fixture@example.test"], [
            'firstname' => 'Fixture', 'lastname' => 'Customer', 'username' => "fixture_$dashboard",
            'password' => Hash::make('Linksoft-Bilingual-Lab-2026'), 'active_dashboard' => $dashboard,
            'language_id' => $id, 'status' => 1, 'email_verification' => 1, 'sms_verification' => 1,
            'two_fa_verify' => 1, 'identity_verify' => 2,
        ]);
    }
    $group = Category::updateOrCreate(['name' => 'Bilingual card fixtures', 'type' => 'card'], ['status' => 1]);
    $card = Card::updateOrCreate(['name' => 'Bilingual checkout fixture'], [
        'status' => 1, 'category_id' => $group->id, 'region' => 'US',
        'name_ar' => 'بطاقة اختبار السلة', 'name_en' => 'Cart fixture card',
    ]);
    $service = CardService::updateOrCreate(['card_id' => $card->id, 'name' => 'Bilingual cart denomination fixture'], [
        'name_ar' => 'باقة اختبار السلة', 'name_en' => 'Cart fixture denomination',
        'price' => 10, 'discount' => 2, 'discount_type' => 'flat', 'status' => 1,
    ]);

    Cache::forget('ConfigureSetting');
    echo json_encode(['serviceId' => $service->id], JSON_THROW_ON_ERROR);
});

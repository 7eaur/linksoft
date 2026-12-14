<?php

require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Admin;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

if (!app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1'
    || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab' || DB::getDefaultConnection() !== 'mysql') {
    throw new RuntimeException('Isolated MariaDB fixture required.');
}

$admin = Admin::orderBy('id')->firstOrFail();
$admin->forceFill([
    'name' => 'Fixture admin', 'username' => 'fixture_bilingual_admin',
    'email' => 'admin-fixture@example.test', 'password' => Hash::make('Bilingual-Admin-Lab-2026'),
    'status' => 1, 'remember_token' => null, 'role_id' => null,
])->save();
$values = [];
foreach (['google_recaptcha', 'manual_recaptcha', 'push_notification', 'in_app_notification'] as $field) {
    if (Schema::hasColumn('basic_controls', $field)) {
        $values[$field] = 0;
    }
}
DB::table('basic_controls')->update($values);
Cache::forget('ConfigureSetting');
echo json_encode(['loginUrl' => route('admin.login', [], false),
    'seoUrl' => route('admin.page.seo', Page::where('slug', '/')->where('template_name','light')->sole()->id, false)], JSON_THROW_ON_ERROR);

<?php
// Synthetic CI fixture only; never use an actual store database.
require '/app/vendor/autoload.php';
$app = require '/app/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Admin;
use App\Models\Category;
use App\Models\TopUp;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

if (!app()->environment('testing') || config('database.connections.mysql.host') !== 'bil30-db'
    || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab'
    || config('filesystems.default') !== 'local' || getenv('LINKSOFT_IMAGE_TEST') !== 'synthetic-only') {
    throw new RuntimeException('Synthetic image lab required.');
}
if (($argv[1] ?? '') === 'read') {
    $item = TopUp::where('name', 'BIL30 Synthetic Upload')->sole();
    if (($item->image->image_driver ?? null) !== 'local'
        || !preg_match('~^top-up/[a-zA-Z0-9]+\.webp$~', $item->image->image ?? '')) {
        throw new RuntimeException('Missing persisted local image reference.');
    }
    $relative = $item->image->image;
    $file = '/data/uploads/' . $relative;
    $size = getimagesize($file);
    if (!$size || $size[0] !== 180 || $size[1] !== 200 || $size['mime'] !== 'image/webp') {
        throw new RuntimeException('Missing or invalid encoded image.');
    }
    echo json_encode(['path' => '/assets/upload/' . $relative, 'hash' => hash_file('sha256', $file)], JSON_THROW_ON_ERROR);
    exit;
}
$admin = Admin::orderBy('id')->firstOrFail();
$admin->forceFill(['name'=>'Fixture admin','username'=>'fixture_image_admin',
    'email'=>'fixture@example.test','password'=>Hash::make(getenv('LINKSOFT_IMAGE_TEST_PASSWORD')),
    'status'=>1,'remember_token'=>null,'role_id'=>null])->save();
DB::table('basic_controls')->update(['google_recaptcha'=>0,'manual_recaptcha'=>0,
    'email_notification'=>0,'sms_notification'=>0,'push_notification'=>0,'in_app_notification'=>0]);
Cache::forget('ConfigureSetting');
$category = Category::updateOrCreate(['name'=>'Synthetic upload category','type'=>'top_up'],['status'=>1]);
echo json_encode(['category'=>(string)$category->id,'login'=>route('admin.login',[],false),
    'create'=>route('admin.topUpStore',[],false)], JSON_THROW_ON_ERROR);

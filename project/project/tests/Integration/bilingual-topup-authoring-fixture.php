<?php

use App\Models\Category;
use App\Models\TopUp;
use Illuminate\Support\Facades\Queue;

if (isset($argv[1])) {
    require dirname(__DIR__, 2) . '/vendor/autoload.php';
    $app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

    if (!app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1'
        || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab'
        || config('database.default') !== 'mysql') {
        throw new RuntimeException('Isolated MariaDB fixture required.');
    }

    $topUp = TopUp::where('name', $argv[1])->sole();
    echo json_encode([
        'editUrl' => route('admin.topUpEdit', $topUp->id, false),
        'detailUrl' => route('topUp.details', $topUp->slug, false),
        'serviceStore' => route('admin.topUpService.store', [], false),
        'serviceSort' => route('admin.topUpService.sort', [], false),
        'serviceStatus' => route('admin.topUpService.statusChange', [], false),
        'id' => $topUp->id,
        'fields' => array_values((array) $topUp->order_information),
        'services' => $topUp->services()->orderBy('sort_by')->get(['id', 'name', 'status']),
    ], JSON_THROW_ON_ERROR);
    return;
}

ob_start();
require __DIR__ . '/bilingual-admin-fixture.php';
$base = json_decode(ob_get_clean(), true, 512, JSON_THROW_ON_ERROR);
Queue::fake();
Category::updateOrCreate(['name' => 'Synthetic authoring category', 'type' => 'top_up'], ['status' => 1]);
echo json_encode($base + ['createUrl' => route('admin.topUpStore', [], false)], JSON_THROW_ON_ERROR);

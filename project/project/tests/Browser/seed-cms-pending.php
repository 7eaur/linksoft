<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$db = Illuminate\Support\Facades\DB::connection();
if (!app()->environment('testing') || $db->getDatabaseName() !== 'linksoft_bilingual_lab' || $db->getConfig('host') !== '127.0.0.1') {
    exit(1);
}
$ar = $db->table('languages')->where('short_name','ar')->value('id');
foreach (['light','dark'] as $theme) {
    $page = $db->table('pages')->insertGetId(['name'=>'CMS browser fixture','slug'=>'cms-pending-browser',
        'template_name'=>$theme,'type'=>0,'status'=>1,'breadcrumb_status'=>0]);
    $db->table('page_details')->insert(['page_id'=>$page,'language_id'=>$ar,'name'=>'صفحة تجريبية',
        'content'=>'<p>نص عربي مخصص للاختبار</p>']);
}

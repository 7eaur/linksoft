<?php

require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Card;
use App\Models\Category;
use App\Models\TopUp;
use App\Services\LocalizedCatalogCopy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;

if (!app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1'
    || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab' || DB::getDefaultConnection() !== 'mysql') {
    throw new RuntimeException('Isolated MariaDB fixture required.');
}
Queue::fake();
DB::transaction(function () {
    $field = LocalizedCatalogCopy::key('server');
    $option = LocalizedCatalogCopy::key('qa_region_1');
    $descriptionAr = 'هذه بيانات عرض اصطناعية لاختبار تجانس الوصف باللغة العربية على شاشات الهاتف والكمبيوتر. '
        . 'يظل رمز الخدمة والسعر والقيمة التقنية للخيار ثابتة عند تبديل لغة العرض.';
    $descriptionEn = 'Synthetic content for verifying line wrapping and language switching on mobile and desktop. '
        . 'Service identifiers, prices and the submitted checkout values remain unchanged.';
    $copy = [
        'ar' => ['description' => $descriptionAr, 'guide' => 'اختر الباقة واقرأ بيانات الخدمة قبل المتابعة.', 'note' => 'بيانات اختبار فقط.'],
        'en' => ['description' => $descriptionEn, 'guide' => 'Choose a denomination and review the service details before continuing.', 'note' => 'Test fixture only.'],
    ];
    $cardGroup = Category::updateOrCreate(['name' => 'Fixture catalog cards', 'type' => 'card'], ['status' => 1]);
    $topGroup = Category::updateOrCreate(['name' => 'Fixture catalog top-ups', 'type' => 'top_up'], ['status' => 1]);
    $card = Card::updateOrCreate(['name' => 'Bilingual visual card fixture'], [
        'name_ar' => 'بطاقة رقمية تجريبية لاختبار عرض العناوين الطويلة',
        'name_en' => 'Digital card fixture for long product titles', 'status' => 1,
        'category_id' => $cardGroup->id, 'region' => 'US', 'localized_copy' => $copy,
    ]);
    $copy['ar']['fields'][$field] = ['label' => 'اختر منطقة خادم اللعبة', 'options' => [$option => 'المنطقة التجريبية الأولى']];
    $copy['en']['fields'][$field] = ['label' => 'Select the game server region', 'options' => [$option => 'First fixture region']];
    $top = TopUp::updateOrCreate(['name' => 'Bilingual visual top-up fixture'], [
        'name_ar' => 'شحن تجريبي مباشر لاختبار معلومات المنتج وخياراته',
        'name_en' => 'Direct top-up fixture with translated checkout options', 'status' => 1,
        'category_id' => $topGroup->id, 'region' => 'US', 'localized_copy' => $copy,
        'order_information' => [['field_name' => 'server', 'field_value' => 'Server region', 'field_type' => 'select',
            'option' => ['qa_region_1' => 'Fixture region']]],
    ]);

    echo json_encode(['card' => route('card.details', $card->slug, false),
        'topup' => route('topUp.details', $top->slug, false)], JSON_THROW_ON_ERROR);
});

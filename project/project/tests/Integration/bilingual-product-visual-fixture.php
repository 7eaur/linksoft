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
    $secondOption = LocalizedCatalogCopy::key('qa_region_2');
    $player = LocalizedCatalogCopy::key('player_id');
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
    $soldCard = Card::updateOrCreate(['name' => 'All unavailable visual card fixture'], [
        'name_ar' => 'بطاقة تجريبية غير متوفرة', 'name_en' => 'Unavailable card fixture', 'status' => 1,
        'category_id' => $cardGroup->id, 'region' => 'US', 'localized_copy' => $copy,
    ]);
    $packageIds = [];
    foreach ([
        [$card, 'First fixture package', 'الباقة التجريبية الأولى', 7, 0, 0, 0],
        [$card, 'Second fixture package', 'الباقة التجريبية الثانية', 11, 2, 2, 1],
        [$card, 'Third fixture package', 'الباقة التجريبية الثالثة', 17, 0, 1, 2],
        [$soldCard, 'Unavailable fixture package', 'باقة تجريبية غير متوفرة', 19, 0, 0, 0],
    ] as [$product, $en, $ar, $price, $discount, $stock, $sort]) {
        $service = $product->services()->updateOrCreate(['name' => $en], [
            'name_ar' => $ar, 'name_en' => $en, 'status' => 1, 'price' => $price,
            'discount' => $discount, 'discount_type' => 'flat', 'sort_by' => $sort,
        ]);
        $packageIds[] = $service->id;
        for ($number = 0; $number < $stock; $number++) {
            $service->codes()->updateOrCreate(['passcode' => "BIL23-NONREDEEMABLE-FIXTURE-{$service->id}-{$number}"], ['status' => 1]);
        }
    }

    $copy['ar']['fields'][$field] = ['label' => 'اختر منطقة خادم اللعبة', 'options' => [$option => 'المنطقة التجريبية الأولى', $secondOption => 'المنطقة التجريبية الثانية']];
    $copy['en']['fields'][$field] = ['label' => 'Select the game server region', 'options' => [$option => 'First fixture region', $secondOption => 'Second fixture region']];
    $copy['ar']['fields'][$player] = ['label' => 'معرّف اللاعب', 'note' => 'انسخ المعرّف التجريبي من الملف الشخصي.'];
    $copy['en']['fields'][$player] = ['label' => 'Player ID', 'note' => 'Copy the fixture ID from your profile.'];
    $suffix = LocalizedCatalogCopy::key('account_suffix');
    $copy['ar']['fields'][$suffix] = ['label' => 'لاحقة الحساب'];
    $copy['en']['fields'][$suffix] = ['label' => 'Account suffix'];
    $top = TopUp::updateOrCreate(['name' => 'Bilingual visual top-up fixture'], [
        'name_ar' => 'شحن تجريبي مباشر لاختبار معلومات المنتج وخياراته',
        'name_en' => 'Direct top-up fixture with translated checkout options', 'status' => 1,
        'category_id' => $topGroup->id, 'region' => 'US', 'localized_copy' => $copy,
        'order_information' => [['field_name' => 'server', 'field_value' => 'Server region', 'field_type' => 'select',
            'option' => ['qa_region_1' => 'Fixture region', 'qa_region_2' => 'Another fixture region']],
            ['field_name' => 'player_id', 'field_value' => 'Player ID', 'field_type' => 'text'],
            ['field_name' => 'account_suffix', 'field_value' => 'Account suffix', 'field_type' => 'text']],
    ]);

    $topupPackage = $top->services()->updateOrCreate(['name' => 'Fixture top-up package'], [
        'name_ar' => 'باقة شحن تجريبية', 'name_en' => 'Fixture top-up package',
        'status' => 1, 'sort_by' => 0, 'price' => 12,
    ]);
    $nextPackage = $top->services()->updateOrCreate(['name' => 'Second fixture top-up package'], [
        'name_ar' => 'باقة الشحن التجريبية الثانية', 'name_en' => 'Second fixture top-up package',
        'status' => 1, 'sort_by' => 1, 'price' => 22, 'discount' => 2, 'discount_type' => 'flat',
    ]);
    $emptyTop = TopUp::updateOrCreate(['name' => 'Unavailable top-up fixture'], [
        'name_ar' => 'شحن تجريبي غير متاح', 'name_en' => 'Unavailable top-up fixture', 'status' => 1,
        'category_id' => $topGroup->id,
    ]);
    $emptyTop->services()->updateOrCreate(['name' => 'Inactive fixture package'], [
        'status' => 0, 'sort_by' => 0, 'price' => 15,
    ]);
    echo json_encode(['card' => route('card.details', $card->slug, false),
        'allUnavailable' => route('card.details', $soldCard->slug, false), 'packageIds' => $packageIds,
        'topupPackage' => (string) $topupPackage->id, 'topupNextPackage' => (string) $nextPackage->id,
        'topupUnavailable' => route('topUp.details', $emptyTop->slug, false),
        'topup' => route('topUp.details', $top->slug, false)], JSON_THROW_ON_ERROR);
});

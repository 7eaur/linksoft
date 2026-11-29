<?php

namespace Database\Seeders;

use App\Jobs\UpdateChildCountJob;
use App\Models\BasicControl;
use App\Models\Card;
use App\Models\CardService;
use App\Models\Category;
use App\Models\Content;
use App\Models\Currency;
use App\Models\Language;
use App\Models\Page;
use App\Models\TopUp;
use App\Models\TopUpService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UpdateCardDemoSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = json_decode(file_get_contents(__DIR__ . '/data/update-card-demo.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($catalog['categories'] as $section) {
            foreach ($section['products'] as $product) {
                if (!Storage::disk('local')->exists($product['image']) ||
                    hash_file('sha256', Storage::disk('local')->path($product['image'])) !== $product['sha256']) {
                    throw new \RuntimeException('Missing or changed demo image: ' . $product['image']);
                }
            }
        }

        DB::transaction(function () use ($catalog) {
            // This existing settings row also serializes concurrent runs of this seeder.
            $settings = BasicControl::orderBy('id')->lockForUpdate()->firstOrFail();
            Currency::updateOrCreate(['code' => 'USD'], [
                'name' => 'الدولار الأمريكي', 'symbol' => '$', 'rate' => 1, 'status' => 1,
            ]);
            $settings->fill(['base_currency' => 'USD', 'currency_symbol' => '$'])->save();
            // Existing exchange rates refer to the old base. Keep only USD active for this demo.
            Currency::where('code', '<>', 'USD')->update(['status' => 0]);

            foreach ($catalog['categories'] as $position => $section) {
                $category = Category::withTrashed()->firstOrCreate(
                    ['name' => $section['name'], 'type' => $section['type']],
                    ['status' => 1, 'sort_by' => $position + 1, 'icon' => 'fas fa-gamepad']
                );
                if ($category->trashed()) {
                    continue;
                }
                $this->seedProducts($category, $section);
                // Reuse the application's live-product counting logic without waiting for a worker.
                (new UpdateChildCountJob($category->id, $category->type))->handle();
            }
            $this->repairDemoLinks();
        });

        Cache::forget('ConfigureSetting');
        Cache::forget('currency');
        Cache::forget('cat_data');
        foreach (Language::pluck('short_name') as $language) {
            Cache::forget('manage_content_' . $language);
            Cache::forget('footer_content_' . $language);
        }
    }

    private function seedProducts(Category $category, array $section): void
    {
        $productClass = $category->type === 'card' ? Card::class : TopUp::class;
        $serviceClass = $category->type === 'card' ? CardService::class : TopUpService::class;
        $foreignKey = $category->type === 'card' ? 'card_id' : 'top_up_id';

        foreach ($section['products'] as $position => $item) {
            $query = $productClass::query();
            if ($category->type === 'card') {
                $query->withTrashed();
            }
            $product = $query->firstOrNew(['slug' => slug($item['name'])]);
            if ($product->exists && $category->type === 'card' && $product->trashed()) {
                continue;
            }
            if (!$product->exists) {
                $product->fill([
                    'category_id' => $category->id, 'name' => $item['name'], 'region' => $item['region'],
                    'status' => 1, 'instant_delivery' => 0, 'sort_by' => $position + 1,
                    'description' => '<p>' . e($item['description']) . '</p><p>اختر الفئة المناسبة وتحقق من منطقة حسابك قبل تأكيد الطلب.</p>',
                    'guide' => '<ol><li>اختر الفئة المطلوبة.</li><li>راجع بيانات الحساب والمنطقة.</li><li>راجع ملخص الطلب قبل المتابعة.</li></ol>',
                    'note' => 'بيانات معاينة مؤقتة. الأسعار والفئات تجريبية، ولا تمثل مخزونًا أو شحنًا فعليًا.',
                    'image' => ['image' => $item['image'], 'image_driver' => 'local', 'preview' => $item['image'], 'preview_driver' => 'local'],
                    'meta_title' => $item['name'], 'meta_description' => $item['description'], 'meta_robots' => 'noindex,nofollow',
                ]);
                if ($category->type === 'top_up') {
                    $product->order_information = [
                        ['field_value' => 'معرّف الحساب', 'field_name' => 'account_id', 'field_type' => 'text', 'field_placeholder' => 'أدخل معرّف الحساب', 'field_note' => 'معرّف تجريبي للمعاينة، دون كلمة مرور'],
                    ];
                }
                $product->save();
            }
            foreach ($item['variants'] as $position => $variant) {
                $service = $serviceClass::firstOrNew([$foreignKey => $product->id, 'name' => $variant['name']]);
                if ($service->exists) {
                    continue;
                }
                $service->fill(['price' => $variant['price'], 'status' => 1, 'sort_by' => $position + 1, 'discount' => 0, 'discount_type' => 'flat']);
                // Images have already been copied to the upload disk. Bypass the upload-input mutator.
                $service->setRawAttributes(array_merge($service->getAttributes(), ['image' => $item['image'], 'image_driver' => 'local']));
                $service->save();
            }
            if ($category->type === 'card') {
                Cache::forget('lowPriceData_' . $product->id);
            }
        }
    }

    private function repairDemoLinks(): void
    {
        $destinations = [
            'exclusive_card' => route('cards', [], false), 'top_up' => route('top-up', [], false),
            'blog' => route('blog', [], false), 'buy_game_id' => route('buy', [], false),
            'hero' => route('cards', [], false), 'trending_item' => route('cards', [], false),
                        'about' => route('page', [], false), 'why_chose_us' => route('page', [], false),
        ];
        // The promotions page is configurable in the original CMS.
        $offerPage = Page::where('slug', 'like', '%offer%')->orWhere('slug', 'like', '%promotion%')->value('slug');
        $destinations['campaign'] = $offerPage ? route('page', ['slug' => $offerPage], false) : route('cards', [], false);
        foreach (Content::whereNotNull('media')->get() as $content) {
            $media = (array) $content->media;
            $host = strtolower(parse_url($media['button_link'] ?? '', PHP_URL_HOST) ?? '');
            $section = preg_replace('/^(dark|light)_/', '', $content->name);
            if (in_array($host, ['bugfinder.net', 'www.bugfinder.net'], true) ) {
                $media['button_link'] = $destinations[$section] ?? route('page', [], false);
                $content->media = $media;
                $content->save();
            }
        }
    }
}

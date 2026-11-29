<?php

namespace Database\Seeders;

use App\Jobs\UpdateChildCountJob;
use App\Models\BasicControl;
use App\Models\Campaign;
use App\Models\Card;
use App\Models\Coupon;
use App\Models\Content;
use App\Models\ContentDetails;
use App\Models\Language;
use App\Models\TopUp;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UpdateCardMarketingSeeder extends Seeder
{
    private const CAMPAIGN = 'مهرجان التجربة — عروض أبديت كارد';

    public function run(): void
    {
        $catalog = json_decode(file_get_contents(__DIR__ . '/data/update-card-demo.json'), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($catalog) {
            $settings = BasicControl::orderBy('id')->lockForUpdate()->firstOrFail();
            if ($settings->base_currency !== 'USD') {
                throw new \RuntimeException('Seed the USD demo catalog before its marketing fixtures.');
            }
            $products = ['card' => [], 'top_up' => []];
            foreach ($catalog['categories'] as $section) {
                $class = $section['type'] === 'card' ? Card::class : TopUp::class;
                foreach ($section['products'] as $item) {
                    $product = $class::where('slug', slug($item['name']))->firstOrFail();
                    $products[$section['type']][$item['slug']] = $product;
                }
            }

            $campaign = Campaign::orderBy('id')->first();
            if (!$campaign) {
                $campaign = Campaign::create([
                    'name' => self::CAMPAIGN, 'status' => 1,
                    'start_date' => now()->subDay()->toDateString(),
                    'end_date' => now()->addDays(14)->toDateString(),
                ]);
                $this->seedOffers($products);
                $this->seedCampaignCopy();
            } elseif ($campaign->name !== self::CAMPAIGN && $this->command) {
                $this->command->warn('The existing main campaign was preserved; only demo coupons were added.');
            }

            // Reuse the first saved date. A repeat run never extends coupon dates or resets usage.
            $existing = Coupon::where('code', 'DEMO10')->first();
            $anchor = $existing ? Carbon::parse($existing->start_date)->addDay() : now()->startOfDay();
            $this->seedCoupons($products, $anchor);
        });
        foreach (Language::pluck('short_name') as $locale) {
            Cache::forget('manage_content_' . $locale);
        }
    }

    private function seedCampaignCopy(): void
    {
        $copy = [
            'ar' => ['title' => 'عروض الشحن والبطاقات', 'heading' => 'وفّر حتى 25%', 'sub_title' => 'باقة مختارة من الألعاب والبطاقات والاشتراكات لفترة محدودة.'],
            'en' => ['title' => 'Top-up and gift card offers', 'heading' => 'Save up to 25%', 'sub_title' => 'Selected games, gift cards and subscriptions for a limited time.'],
        ];
        $languages = Language::whereIn('short_name', ['ar', 'en'])->get();
        foreach (Content::whereIn('name', ['light_campaign', 'dark_campaign'])->get() as $content) {
            foreach ($languages as $language) {
                $detail = ContentDetails::withoutGlobalScope('language')->firstOrNew(['content_id' => $content->id, 'language_id' => $language->id]);
                $detail->description = array_merge((array) $detail->description, $copy[$language->short_name]);
                $detail->save();
            }
        }
    }

    private function seedOffers(array $products): void
    {
        $offers = [
            ['top_up', 'pubg-mobile', 'percentage', 15, 50],
            ['top_up', 'free-fire', 'percentage', 20, 40],
            ['top_up', 'tiktok', 'flat', 1, 30],
            ['top_up', 'bigo-live', 'percentage', 10, 30],
            ['top_up', 'netflix', 'flat', 2, 25],
            ['card', 'amazon', 'percentage', 10, 30],
            ['card', 'playstation', 'flat', 2, 20],
            ['card', 'windows-11', 'percentage', 25, 15],
        ];
        foreach ($offers as [$type, $slug, $discountType, $discount, $limit]) {
            $product = $products[$type][$slug];
            $service = $product->activeServices()->orderBy('id')->first();
            if (!$product->status || !$service || $service->is_offered || $service->old_data) {
                continue;
            }
            if ($discountType === 'flat') {
                $discount = min($discount, max(0, $service->price));
            }
            $service->old_data = [
                'price' => $service->price, 'discount' => $service->discount, 'discount_type' => $service->discount_type,
            ];
            $service->campaign_data = [
                'price' => $service->price, 'discount' => $discount, 'discount_type' => $discountType, 'max_sell' => $limit,
            ];
            $service->discount = $discount;
            $service->discount_type = $discountType;
            $service->max_sell = $limit;
            $service->is_offered = 1;
            $service->save();
            if ($type === 'card') {
                Cache::forget('lowPriceData_' . $product->id);
            }
            (new UpdateChildCountJob($product->category_id, $type))->handle();
        }
    }

    private function seedCoupons(array $products, Carbon $anchor): void
    {
        $allCards = collect($products['card'])->pluck('id')->values()->all();
        $allTopUps = collect($products['top_up'])->pluck('id')->values()->all();
        $games = collect($products['top_up'])->only(['pubg-mobile', 'free-fire', 'fc-mobile', 'efootball', 'call-of-duty', 'jawaker'])->pluck('id')->values()->all();
        $coupons = [
            ['DEMO10', 'خصم الترحيب التجريبي 10%', 'percent', 10, $allCards, $allTopUps, -1, 14, 1, 100, 0],
            ['GAMES15', 'خصم ألعاب مختارة 15%', 'percent', 15, [], $games, -1, 7, 1, 50, 0],
            ['CARDS02', 'وفّر دولارين على البطاقات', 'flat', 2, $allCards, [], -1, 10, 1, 30, 0],
            ['NEXT20', 'العرض القادم 20%', 'percent', 20, $allCards, $allTopUps, 7, 21, 1, 40, 0],
            ['PAST10', 'عرض منتهٍ للمعاينة', 'percent', 10, $allCards, $allTopUps, -14, -1, 1, 25, 0],
            ['PAUSED5', 'عرض موقوف للمعاينة', 'flat', 5, $allCards, $allTopUps, -1, 14, 0, 20, 0],
            ['LIMIT01', 'عرض استنفد حد الاستخدام', 'flat', 1, $allCards, $allTopUps, -1, 14, 1, 1, 1],
        ];
        foreach ($coupons as [$code, $title, $type, $discount, $cards, $topUps, $start, $end, $status, $limit, $used]) {
            Coupon::firstOrCreate(['code' => $code], [
                'title' => $title, 'discount_type' => $type, 'discount' => $discount,
                'card_list' => $cards, 'top_up_list' => $topUps,
                'start_date' => $anchor->copy()->addDays($start), 'end_date' => $anchor->copy()->addDays($end),
                'status' => $status, 'is_unlimited' => 0, 'used_limit' => $limit, 'total_use' => $used,
            ]);
        }
    }
}

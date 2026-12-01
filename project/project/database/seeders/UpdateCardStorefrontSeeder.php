<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class UpdateCardStorefrontSeeder extends Seeder
{
    private const PHONE = '+967770498884';
    private const EMAIL = 'updatecardye@gmail.com';
    private const WHATSAPP = 'https://wa.me/967770498884';
    private const FACEBOOK = 'https://www.facebook.com/Update.Cards.770498884/';

    public function run(): void
    {
        $languages = DB::table('languages')->whereIn('short_name', ['ar', 'en'])->pluck('id', 'short_name');
        if ($languages->count() !== 2) {
            throw new RuntimeException('Run the Arabic and English language migrations first.');
        }

        foreach (['logo.webp', 'favicon.png'] as $file) {
            $disk = Storage::disk('local');
            $path = "update-card-brand/$file";
            if (!$disk->exists($path) && !$disk->put($path, file_get_contents(base_path("assets/brand/update-card/$file")))) {
                throw new RuntimeException("Unable to copy the Update Card asset: $file");
            }
        }

        DB::transaction(function () use ($languages) {
            $settings = DB::table('basic_controls')->orderBy('id')->lockForUpdate()->first();
            if (!$settings) {
                throw new RuntimeException('Store settings are required before installing the storefront.');
            }

            DB::table('basic_controls')->where('id', $settings->id)->update([
                'site_title' => 'Update Card',
                'logo' => 'update-card-brand/logo.webp', 'logo_driver' => 'local',
                'favicon' => 'update-card-brand/favicon.png', 'favicon_driver' => 'local',
                'admin_logo' => 'update-card-brand/logo.webp', 'admin_logo_driver' => 'local',
                'admin_dark_mode_logo' => 'update-card-brand/logo.webp', 'admin_dark_mode_logo_driver' => 'local',
                'light_primary_color' => '#2B057D', 'light_secondary_color' => '#950331',
                'dark_primary_color' => '#9C72C9', 'dark_secondary_color' => '#950331',
                'contact_number' => self::PHONE,
            ]);

            foreach (['light', 'dark'] as $theme) {
                $this->configurePages($theme, $languages);
                $this->configureSections($theme, $languages);
                $this->configureMenus($theme);
            }
            $this->configureContact($languages);
        });

        foreach (['ConfigureSetting', 'headerMenu', 'footerMenu', 'footer_content_ar', 'footer_content_en'] as $key) {
            Cache::forget($key);
        }
    }

    private function configurePages(string $theme, $languages): void
    {
        $pages = [
            '/' => ['الرئيسية', 'Home', '', '', ['uc_hero', 'uc_catalog', 'exclusive_card', 'top_up', 'campaign']],
            'services' => [
                'جميع الخدمات', 'All services',
                '<p>اختر قسمًا لتصفح المنتجات والباقات المتاحة.</p>',
                '<p>Choose a category to browse available products and packages.</p>',
                ['uc_catalog'],
            ],
            'offers' => [
                'العروض', 'Offers',
                '<p>تصفح الباقات المشمولة بالخصومات الحالية.</p>',
                '<p>Browse the packages included in the current offers.</p>',
                ['campaign'],
            ],
            'about' => [
                'من نحن', 'About us',
                '<p>أبديت كارد متجر للخدمات الرقمية في اليمن منذ 2018. تجد لدينا شحن الألعاب والبطاقات الرقمية وتطبيقات التواصل والاشتراكات والتراخيص.</p><p><a href="/services">تصفح الخدمات</a> أو <a href="/contact">تواصل معنا</a> للاستفسار عن خدمة.</p>',
                '<p>Update Card has offered digital services in Yemen since 2018. Browse game top-ups, digital cards, social app credits, subscriptions and software licenses.</p><p><a href="/services">Browse services</a> or <a href="/contact">contact us</a> with a question.</p>',
                [],
            ],
            'how-to-order' => [
                'طريقة الطلب', 'How to order',
                '<ol><li>اختر القسم ثم افتح المنتج المطلوب.</li><li>حدّد الباقة وراجع السعر والمنطقة وبيانات الاستلام.</li><li>سجّل الدخول وأكمل الطلب بالطريقة المتاحة في المتجر.</li><li>تابع النتيجة من حسابك، أو أرسل رقم الطلب عند التواصل مع الدعم.</li></ol><p><a href="/services">ابدأ بتصفح الخدمات</a></p>',
                '<ol><li>Choose a category and open the product.</li><li>Select a package and check its price, region and delivery information.</li><li>Sign in and complete your order using a payment option available in the store.</li><li>Track it in your account, or share the order number when contacting support.</li></ol><p><a href="/services">Start browsing services</a></p>',
                [],
            ],
            'faq' => [
                'الأسئلة الشائعة', 'Frequently asked questions',
                '<details><summary>كيف أختار منطقة البطاقة؟</summary><p>راجع المنطقة المذكورة في تفاصيل البطاقة وتأكد من توافقها مع بلد حسابك قبل الطلب.</p></details><details><summary>أين أجد حالة طلبي؟</summary><p>سجّل الدخول وافتح الطلبات من حسابك لمعرفة حالته.</p></details><details><summary>كيف يعمل الخصم؟</summary><p>خصم الحملة يظهر على الباقات المحددة في <a href="/offers">صفحة العروض</a>. عند وجود كوبون، أدخله في الطلب إذا ظهرت خانة الكوبون.</p></details><details><summary>ماذا أفعل إذا لم أجد الخدمة؟</summary><p><a href="/contact">تواصل معنا</a> باسم الخدمة والمنطقة التي تريدها.</p></details>',
                '<details><summary>How do I choose a card region?</summary><p>Check the region on the card details page and make sure it matches your account country before ordering.</p></details><details><summary>Where can I check my order status?</summary><p>Sign in and open your orders to see the current status.</p></details><details><summary>How do discounts work?</summary><p>Campaign discounts apply to packages listed on the <a href="/offers">offers page</a>. Use an eligible coupon when the order displays a coupon field.</p></details><details><summary>What if I cannot find a service?</summary><p><a href="/contact">Contact us</a> with the service name and region.</p></details>',
                [],
            ],
        ];

        foreach ($pages as $slug => [$arabic, $english, $arabicBody, $englishBody, $sections]) {
            $record = DB::table('pages')->where(['slug' => $slug, 'template_name' => $theme])->first();
            if ($slug !== '/' && $record && $record->name !== $slug) {
                throw new RuntimeException("The $theme page slug '$slug' is already used by a different page.");
            }

            $attributes = [
                'page_title' => null,
                'meta_title' => $slug === '/' ? 'Update Card' : $arabic . ' | Update Card',
                'meta_description' => $slug === '/' ? 'أبديت كارد لشحن الألعاب والبطاقات والاشتراكات الرقمية.' : $arabic . ' في متجر أبديت كارد.',
                'og_description' => $slug === '/' ? 'تصفح خدمات الشحن والبطاقات الرقمية من أبديت كارد.' : $arabic . ' في متجر أبديت كارد.',
                'meta_image' => 'update-card-brand/logo.webp',
                'meta_image_driver' => 'local',
                'breadcrumb_status' => 0,
                'status' => 1,
                'updated_at' => now(),
            ];

            if ($record) {
                DB::table('pages')->where('id', $record->id)->update($attributes);
                $pageId = $record->id;
            } else {
                $pageId = DB::table('pages')->insertGetId($attributes + [
                    'slug' => $slug, 'template_name' => $theme,
                    'name' => $slug === '/' ? 'home' : $slug, 'type' => 0, 'created_at' => now(),
                ]);
            }

            $blocks = array_map(fn ($section) => $theme . '_' . $section, $sections);
            foreach (['ar' => [$arabic, $arabicBody], 'en' => [$english, $englishBody]] as $locale => [$title, $body]) {
                $content = $slug === '/' ? '' : '<div class="uc-info uc-library-title"><h1>' . e($title) . '</h1>' . $body . '</div>';
                foreach ($blocks as $block) {
                    $content .= '<div class="custom-block" contenteditable="false"><div class="custom-block-content">[[' . $block . ']]</div>'
                        . '<span class="delete-block">×</span><span class="up-block">↑</span><span class="down-block">↓</span></div>';
                }
                $key = ['page_id' => $pageId, 'language_id' => $languages[$locale]];
                DB::table('page_details')->updateOrInsert($key, [
                    'name' => $title, 'content' => $content, 'sections' => $blocks ? json_encode($blocks) : null,
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function configureSections(string $theme, $languages): void
    {
        $this->setCopy($theme . '_uc_hero', $languages, [
            'title' => 'شحن وبطاقات رقمية من أبديت كارد',
            'description' => 'اختر لعبتك أو بطاقتك أو اشتراكك، وقارن الباقات المتاحة قبل الطلب.',
            'button' => 'تصفح الخدمات',
        ], [
            'title' => 'Digital services from Update Card',
            'description' => 'Browse game top-ups, digital cards and subscriptions.',
            'button' => 'Browse services',
        ], ['button_link' => '/services']);
        $this->setCopy($theme . '_uc_catalog', $languages, [
            'title' => 'تسوّق حسب القسم', 'sub_title' => 'ألعاب وبطاقات واشتراكات وتطبيقات وتراخيص.',
        ], [
            'title' => 'Shop by category', 'sub_title' => 'Games, cards, subscriptions, app credits and licenses.',
        ]);
        $this->setCopy($theme . '_exclusive_card', $languages, [
            'title' => 'بطاقات رقمية مختارة', 'sub_title' => 'تصفح البطاقات وراجع المنطقة قبل الشراء.', 'button' => 'عرض الكل',
        ], [
            'title' => 'Featured digital cards', 'sub_title' => 'Browse cards and check their region before ordering.', 'button' => 'View all',
        ], ['button_link' => '/cards']);
        $gameCategoryId = DB::table('categories')->where('type', 'top_up')
            ->whereIn('name', ['شحن الألعاب', 'Game top-ups', 'Games'])->whereNull('deleted_at')->value('id');
        $this->setCopy($theme . '_top_up', $languages, [
            'title' => 'شحن الألعاب', 'sub_title' => 'اختر لعبتك للاطلاع على الباقات المتاحة.', 'button' => 'عرض الكل',
        ], [
            'title' => 'Game top-ups', 'sub_title' => 'Choose a game to see available packages.', 'button' => 'View all',
        ], $gameCategoryId ? ['category_id' => $gameCategoryId] : []);
        $this->setCopy($theme . '_campaign', $languages, [
            'title' => 'عروض الشحن والبطاقات', 'sub_title' => 'الخصم على الباقات المعروضة خلال مدة الحملة.', 'heading' => 'العروض الحالية',
        ], [
            'title' => 'Top-up and card offers', 'sub_title' => 'Discounts apply to the packages shown during the campaign.', 'heading' => 'Current offers',
        ]);
        $this->setCopy($theme . '_contact', $languages, [
            'title' => 'تواصل مع أبديت كارد', 'sub_title' => 'نساعدك في اختيار الخدمة ومتابعة الطلب.',
            'form_title' => 'أرسل رسالة', 'form_sub_title' => 'اذكر اسم الخدمة أو رقم الطلب، إن وجد.',
            'button' => 'إرسال', 'phone' => self::PHONE, 'email' => self::EMAIL, 'location' => 'صنعاء، اليمن',
        ], [
            'title' => 'Contact Update Card', 'sub_title' => 'Ask about a service or get help with an order.',
            'form_title' => 'Send a message', 'form_sub_title' => 'Include the service name or order number if available.',
            'button' => 'Send', 'phone' => self::PHONE, 'email' => self::EMAIL, 'location' => "Sana'a, Yemen",
        ]);
    }

    private function configureMenus(string $theme): void
    {
        $policy = $theme === 'dark'
            ? ['privacy and policy', 'terms and conditions']
            : ['privacy &amp; policy', 'terms &amp; conditions'];
        $menus = [
            'header' => ['home', 'services', 'Top Up', 'Card', 'offers'],
            'footer' => ['useful_link' => ['about', 'services', 'offers'], 'support_link' => ['how-to-order', 'faq', 'contact', ...$policy]],
        ];
        foreach ($menus as $section => $items) {
            DB::table('manage_menus')->updateOrInsert(
                ['menu_section' => $section, 'theme' => $theme],
                ['menu_items' => json_encode($items), 'updated_at' => now()]
            );
        }
    }

    private function configureContact($languages): void
    {
        $this->setCopy('footer', $languages, [
            'message' => 'أبديت كارد لشحن الألعاب والبطاقات والخدمات الرقمية.',
            'footer_location' => 'صنعاء، اليمن', 'footer_phone' => self::PHONE, 'footer_email' => self::EMAIL,
            'copyright_text_one' => '©', 'copyright_text_two' => 'جميع الحقوق محفوظة.',
        ], [
            'message' => 'Update Card for game top-ups, digital cards and subscriptions.',
            'footer_location' => "Sana'a, Yemen", 'footer_phone' => self::PHONE, 'footer_email' => self::EMAIL,
            'copyright_text_one' => '©', 'copyright_text_two' => 'All rights reserved.',
        ]);
        $this->setCopy('social', $languages, [
            'footer_phone' => self::PHONE, 'footer_email' => self::EMAIL, 'footer_location' => 'صنعاء، اليمن',
        ], [
            'footer_phone' => self::PHONE, 'footer_email' => self::EMAIL, 'footer_location' => "Sana'a, Yemen",
        ]);
        foreach (['social', 'footer'] as $name) {
            $rows = DB::table('contents')->where(['name' => $name, 'type' => 'multiple'])->get();
            foreach ($rows as $row) {
                $media = json_decode($row->media ?? 'null', true) ?? [];
                $url = parse_url($media['my_link'] ?? '');
                if (empty(trim($url['path'] ?? '', '/')) && in_array($url['host'] ?? '', [
                    'facebook.com', 'www.facebook.com', 'x.com', 'www.x.com', 'www.linkedin.com', 'bd.linkedin.com', 'www.instagram.com',
                ], true)) {
                    DB::table('contents')->where('id', $row->id)->update(['media' => json_encode(array_replace($media, ['my_link' => null]))]);
                }
            }
            foreach ([[self::WHATSAPP, 'fab fa-whatsapp', 'واتساب', 'WhatsApp'], [self::FACEBOOK, 'fab fa-facebook-f', 'فيسبوك', 'Facebook']] as [$link, $icon, $arabic, $english]) {
                $this->setCopy($name, $languages, ['name' => $arabic], ['name' => $english], ['my_link' => $link, 'icon' => $icon], 'multiple');
            }
        }
    }

    private function setCopy(string $name, $languages, array $ar, array $en, array $media = [], string $type = 'single'): void
    {
        $query = DB::table('contents')->where(['name' => $name, 'type' => $type]);
        $content = $type === 'multiple'
            ? $query->get()->first(fn ($row) => (json_decode($row->media ?? 'null', true)['my_link'] ?? null) === $media['my_link'])
            : $query->first();
        $updatedMedia = json_encode(array_replace(json_decode($content->media ?? 'null', true) ?? [], $media));
        if ($content) {
            DB::table('contents')->where('id', $content->id)->update(['media' => $updatedMedia, 'updated_at' => now()]);
            $id = $content->id;
        } else {
            $id = DB::table('contents')->insertGetId(['name' => $name, 'type' => $type, 'media' => $updatedMedia, 'created_at' => now(), 'updated_at' => now()]);
        }

        foreach (['ar' => $ar, 'en' => $en] as $locale => $translation) {
            $key = ['content_id' => $id, 'language_id' => $languages[$locale]];
            $previous = DB::table('content_details')->where($key)->value('description');
            DB::table('content_details')->updateOrInsert($key, [
                'description' => json_encode(array_replace(json_decode($previous ?? 'null', true) ?? [], $translation), JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
    }
}

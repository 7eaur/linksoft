# T3 — دفعة 01: القوالب الجذرية والأغلفة
المالك T3 | baseline d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T01:20:17Z | PARTIAL؛ عدد الأسطر split LF دون خانة النهاية الفارغة؛ الحجم من Git tree. لا اختبار تشغيل.

## T3-VIEW:empty.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/empty.blade.php#L1-L22)؛ 590 bytes؛ 22 سطرًا.
حالة جدول فارغ: 1–6 خلية وصورة ونص مترجم؛ 8–22 push style يحدد 200px ومحاذاة flex. لا مدخل صريح؛ يحتاج stack style. المستهلكون معلقون.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:success.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/success.blade.php#L1-L34)؛ 1811 bytes؛ 34 سطرًا.
1–14 locale/session RTL وfavicon وCSS وخط خارجي؛ 16–24 رسالة نجاح ثابتة؛ 26–32 رابط الجذر واسم الموقع والسنة. لا نموذج ولا تحقق دفع؛ route/controller معلق.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:failed.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/failed.blade.php#L1-L31)؛ 1841 bytes؛ 31 سطرًا.
1–14 نفس الاعتماديات؛ 16–25 session(error) أو نص افتراضي escaped؛ 26–29 رابط الجذر. لا إعادة محاولة أو تغيير حالة؛ مصدر session معلق.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:seo.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/seo.blade.php#L1-L21)؛ 1192 bytes؛ 21 سطرًا.
1–7 pageSeo meta_description/meta_keywords (array أو نص)/meta_robots (index,follow افتراضي)، basicControl primary_color/site_title؛ 9–19 OG وTwitter من meta_title/og_description/meta_image. مستهلكان light/app:15 وdark/app:18. twitter:card يأخذ عنوان الصفحة بدل نوع البطاقة.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:plugins.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/plugins.blade.php#L1-L91)؛ 3031 bytes؛ 91 سطرًا.
1–17 analytic_status/measurement_id يشغل gtag؛ 20–34 tawk_status/tawk_id يحقن script؛ 37–63 fb_messenger_status/fb_app_id/fb_page_id يحمّل SDK؛ 65–90 getTheme يختار light_primary_color أو dark_primary_color ويضبط --primary-color عبر hexToRGB (3/6 أرقام؛ طول آخر يعيد 0,0,0). مستهلكون light/app:35 dark/app:61 dark/user:38.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:instruction-page.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/instruction-page.blade.php#L1-L35)؛ 2219 bytes؛ 35 سطرًا.
1–4 layout ديناميكي؛ 8–16 صورة حسب admin guard والثيم؛ 17–23 اسم اللغة من config languages.langCode؛ 25–30 رابط admin.page.index مع theme للإدارة فقط؛ لا نموذج. حارس المسار معلق.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:banned.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/banned.blade.php#L1-L98)؛ 3238 bytes؛ 98 سطرًا.
1–4 layout ديناميكي؛ 5–31 صورة ورسالة الحظر وsender_email/contact_number ورابط route(page,/). 34–97 CSS padding 100px وصورة 200px وعنوان 40px. لا تنفيذ حظر؛ اختبار الهاتف مطلوب.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:layouts/locale-styles.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/layouts/locale-styles.blade.php#L1-L1)؛ 81 bytes؛ 1 سطرًا.
رابط assets/global/css/localization.css؛ مستهلكون admin/app:93، light/app:20، dark/app:41، dark/user:13، success:13، failed:13. باقي المستهلكين وتحليل CSS معلق.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:components/locale-switch.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/components/locale-switch.blade.php#L1-L12)؛ 613 bytes؛ 12 سطرًا.
1–5 locale=en يختار ar وإلا en؛ route(language,target)، class افتراضي text-reset وlang/dir للهدف وaria-label؛ 6–11 compactOnMobile افتراضي false وiconClass افتراضي bi bi-translate. لا JS أو نموذج؛ route والحفظ والمستهلكون معلقون.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:components/page-header.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/components/page-header.blade.php#L1-L83)؛ 3466 bytes؛ 83 سطرًا.
1–20 breadcrumb user.dashboard وmenu/submenu؛ 21–31 pagetitle ثم page_title ثم title؛ 33–44 exportImport يعرض modal IDs exportProductsModal/importProductsModal؛ 49–76 statBtn يضيف toggleStats وDOMContentLoaded ويقرأ/يكتب localStorage statsVisible ويبدل d-none على statsSection. يحتاج Bootstrap وstack script وDOM IDs؛ لا حارس null لـstatsSection.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:admin/layouts/app.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/layouts/app.blade.php#L1-L223)؛ 8907 bytes؛ 223 سطرًا.
فحص أولي: 2 lang/dir/admin-locale؛ 10–29 title/favicon وCSS stacks؛ 93 locale-styles؛ 103–111 announcement_bar/header/sidebar/content؛ 119–137 jQuery/Bootstrap/Vue/Axios/Pusher/Notiflix وmain.js؛ 199–214 script stack ورسائل session. كتل JS 41–92 و140–198 تحتاج تحليل.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:themes/light/layouts/app.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/themes/light/layouts/app.blade.php#L1-L42)؛ 1268 bytes؛ 42 سطرًا.
2 locale/session RTL؛ 8–20 favicon/title/seo/style/locale-styles؛ 25–37 preloader/nav/content/footer/script/extra_scripts/scripts/flash-message/plugins/cookie. المستهلكون الديناميكيون معلقون.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:themes/dark/layouts/app.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/themes/dark/layouts/app.blade.php#L1-L66)؛ 2818 bytes؛ 66 سطرًا.
2 locale/session RTL؛ 11–41 favicon/title/seo وCSS وstack css-lib/style وlocale-styles؛ 46 preloader معلق؛ 47–62 nav/content/footer/jQuery/Axios/Notiflix/script/extra_scripts/scripts/flash-message/plugins/cookie.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## T3-VIEW:themes/dark/layouts/user.blade.php
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/themes/dark/layouts/user.blade.php#L1-L45)؛ 2074 bytes؛ 45 سطرًا.
2 dashboard-locale؛ 10–13 favicon/title/style getDash وlocale-styles؛ 17–33 preloader وnightfall topbar/bottomNav/sidebar مقابل customSidebar وtopbar/content؛ 38–42 plugins/script/flash-message/cookie. فروع getDash ومستهلكوه معلقون.
الحالة PARTIAL؛ حصر المستهلكين والعقود واختبارات ar/en والهاتف والثيمات NOT TESTED.

## A02-N02 — استكمال مستهلكي أغلفة الدفع والحساب
[helpers L23–51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L23-L51) يحدد template: user.* أو param=user → dark؛ غير ذلك getTheme (session ثم basicControl). getDash من active_dashboard أو nightfall. [Dark app](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/app.blade.php#L2-L62) و[Light app](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/layouts/app.blade.php#L2-L37) يستقبلان صفحة الدفع؛ dark يحمّل CSS مباشرة وlight عبر partials.style، وكلاهما يضم locale-styles وextra_scripts. [Dark user](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/user.blade.php#L2-L42) يختار style/script/topbar وغيرها وفق getDash، ويضيف dashboard-locale. style للتخطيطين blob 1e3407f60c7dcbe4ebf298586b509f83922248a7، script مختلفان ويستهلكان stack script/extra_scripts. 
[localization.css](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/assets/global/css/localization.css) L1–32 Noto Sans Arabic واتجاه أنواع حقول محددة، L40–91 محاذاة وهوامش وتنقل/sidebar، L94–135 الإدارة، L163–243 أجزاء dashboard؛ لا اعتماد بصري لكل rule. [pagination](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/pagination.blade.php) يستخدم paginator previous/current/next مع fa-angle-left/right وoverflow-auto؛ localization.css L75 يعكس أيقونات page-link المحددة. مستهلكان إضافيان مثبتان في [طلبات العميل](../../05-pages/customer-card-orders.md)؛ لا حصر جميع المستهلكين. (current) حرفي يحتاج توطين وإتاحة. لا تغيير أي أصل.

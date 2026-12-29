# فرق المصدر — GOV-01
المرجع d166a513988abce8b705de057665f63a3fe04e70؛ الهدف b405dd9107583929ea280e091a945f0ced4ccba8؛ 5 commits و48 ملفًا. [المقارنة](https://github.com/7eaur/linksoft/compare/d166a513988abce8b705de057665f63a3fe04e70...b405dd9107583929ea280e091a945f0ced4ccba8). لا اتصال بالإنتاج. PARTIAL. تصنيف أثر كل ملف متبقٍ.

| Path | Git status |
|---|---|
| `Dockerfile` | modified |
| `docs/localization/database-content.md` | added |
| `docs/localization/demo-catalog.md` | added |
| `docs/localization/demo-marketing.md` | added |
| `docs/localization/demo-stock-release.md` | added |
| `project/project/app/Console/Commands/CampaignCheck.php` | modified |
| `project/project/app/Http/Controllers/Api/CouponController.php` | modified |
| `project/project/app/Http/Controllers/Frontend/TopUpController.php` | modified |
| `project/project/app/Jobs/CodeSendBuyer.php` | modified |
| `project/project/app/Models/Coupon.php` | modified |
| `project/project/app/Models/NotificationTemplate.php` | modified |
| `project/project/app/Traits/Notify.php` | modified |
| `project/project/assets/upload/card/update-card-demo/amazon.avif` | added |
| `project/project/assets/upload/card/update-card-demo/apple-itunes.avif` | added |
| `project/project/assets/upload/card/update-card-demo/google-play.avif` | added |
| `project/project/assets/upload/card/update-card-demo/microsoft-office.avif` | added |
| `project/project/assets/upload/card/update-card-demo/playstation.avif` | added |
| `project/project/assets/upload/card/update-card-demo/windows-11.avif` | added |
| `project/project/assets/upload/card/update-card-demo/xbox.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/bigo-live.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/call-of-duty.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/efootball.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/fc-mobile.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/free-fire.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/jawaker.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/netflix.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/pubg-mobile.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/shahid-vip.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/tiktok.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/toptop.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/weplay.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/youtube-premium.avif` | added |
| `project/project/database/migrations/2026_11_29_010000_add_arabic_store_content.php` | added |
| `project/project/database/seeders/ArabicDemoContentSeeder.php` | modified |
| `project/project/database/seeders/UpdateCardDemoAdminSeeder.php` | added |
| `project/project/database/seeders/UpdateCardDemoSeeder.php` | added |
| `project/project/database/seeders/UpdateCardDemoStockSeeder.php` | added |
| `project/project/database/seeders/UpdateCardMarketingSeeder.php` | added |
| `project/project/database/seeders/data/update-card-demo.json` | added |
| `project/project/resources/lang/ar/demo-content.php` | modified |
| `project/project/resources/lang/ar/store-rich-content.php` | added |
| `project/project/tests/Feature/ArabicStoreContentTest.php` | added |
| `project/project/tests/Feature/UpdateCardDemoSeederTest.php` | added |
| `project/project/tests/Feature/UpdateCardDemoStockTest.php` | added |
| `project/project/tests/Feature/UpdateCardMarketingSeederTest.php` | added |
| `railway/campaign-worker.sh` | added |
| `railway/demo-setup.sh` | added |
| `railway/start.sh` | modified |

مراجعة أولية: تغيير CodeSendBuyer أضاف category_id إلى الأعمدة المقروءة، ولا يثبت إصلاح حراسة التكرار والتزامن والخدمة المفقودة. بذرة demo تفحص الأكواد المسلمة سابقًا ضمن بياناتها التجريبية؛ لا تعميم على CodeImport. اختبارات Feature موجودة للشراء المحلي والنقص وإعادة البذر، ولم تُشغل هنا. [تعديل النشر](https://github.com/7eaur/linksoft/commit/b405dd9107583929ea280e091a945f0ced4ccba8). [التحليل السابق](../07-scenarios/business/card-stock-delivery.md).

## A02-N01 — إغلاق قراءة الفرق المحدد (لا إغلاق A01/A02)
الهدف ما زال b405dd9107583929ea280e091a945f0ced4ccba8. تم توثيق تغير CodeSendBuyer وأثر حفظ Card على job العد؛ قرئت بذرة المخزون واختباراتها الجديدة ومستهلكو الإتمام المحددون، وCodeImport مطابق لخط الأساس. [التفاصيل](../07-scenarios/business/card-stock-delivery.md). لا تعميم على بقية 48 ملفًا ولا تشغيل إنتاج.

## A05-N03 — التحقق من التراجع إلى الشجرة نفسها
2026-12-02 UTC | رأس التوثيق db12d1654e39f3676f6dddc6c3fe75d6fc57e791؛ رأس railway-deployment المرصود c8e78e8736f8b20951e4966ac7f960042971a107. مقارنة [الهدف السابق...الرأس الجديد](https://github.com/7eaur/linksoft/compare/b405dd9107583929ea280e091a945f0ced4ccba8...c8e78e8736f8b20951e4966ac7f960042971a107): ahead 9 / behind 0 / files 0؛ Git tree SHA لكلا commit هو a4b4cdfba32a822aa65ef2023802a67d9bb938c2. تشمل سلسلة commits إعادة تصميم/دمج ثم revert واستعادة الشجرة. التطابق يثبت هوية كل الملفات المتعقبة وموداتها، لا استعادة DB الحية أو حالة deploy. لا ملفات متأثرة في الفرق الصافي، لا سجل STALE بسبب هذا الفرق. قرار توثيقي: إبقاء target_source_sha المثبت b405dd9107583929ea280e091a945f0ced4ccba8 (هوية محتوى مطابقة) لحفظ أدلة CURRENT وعدم إعادة كتابة مئات الصفوف بلا تغير، وتسجيل observed_deployment_sha منفصلًا في STATE. الروابط الجديدة إلى c8e78e8736f8b20951e4966ac7f960042971a107 والقديمة إلى b405dd9107583929ea280e091a945f0ced4ccba8 متكافئة محتوى. لا إعادة تحليل النطاق السابق لمجرد تغير commit.


## A05-N04 — فرق رأس النشر الجديد (غير مطابق للشجرة)
2026-12-01 UTC | [المقارنة](https://github.com/7eaur/linksoft/compare/c8e78e8736f8b20951e4966ac7f960042971a107...44decf75a9e186755a972a682f64c75fbbbd57df) ahead=1, behind=0, 9 files؛ tree الجديد c22cfd5c9425ef1c1b199a0a6a9222eb728a5d24. لا فرق في app/config/routes؛ لا يثبت نشرًا فعليًا أو حالة DB. حصر فرق Git فقط، لا قراءة patch كاملة في هذه الدفعة:

| المسار | الفرق | مجال إعادة المراجعة |
|---|---|---|
| `project/project/assets/global/css/mobile-product-cards.css` | added +44 | A08 mobile cards/RTL |
| `project/project/assets/identity/update-card-logo.webp` | added binary | A09 الهوية/asset |
| `project/project/assets/themes/light/js/main.js` | modified +1/-1 | A08 JS/consumer |
| `project/project/database/migrations/2026_12_02_020000_update_store_name_and_logo.php` | added +37 | A09/A12 بيانات الهوية؛ A13 migration execution |
| `project/project/resources/views/themes/dark/layouts/app.blade.php` | modified +1 | A08 shared layout |
| `project/project/resources/views/themes/light/partials/style.blade.php` | modified +2 | A08 shared style |
| `project/project/resources/views/themes/light/sections/light_exclusive_card.blade.php` | modified +2/-2 | A03/A08 cards |
| `project/project/resources/views/themes/light/sections/light_top_up.blade.php` | modified +1/-1 | A03/A05/A08 topup display |
| `railway/start.sh` | modified +6/-3 | A13 boot/migration |

قرار: إبقاء target_source_sha كمرجع تحليل مجمّد b405dd9107583929ea280e091a945f0ced4ccba8 لتجنب تحويل أدلة CURRENT السليمة إلى SHA آخر بلا تدقيق شامل؛ observed_deployment_sha=44decf75a9e186755a972a682f64c75fbbbd57df منفصل، وليس مساويًا للهدف. وُسمت سجلات المسارات الخمسة المباشرة وINFRA-001 المتأثرة STALE (4 VIEW + 1 FILE + 1 infrastructure) مع حفظ دليل النسخة القديمة، وسُجلت الملفات الثلاثة المضافة PENDING/CHANGED؛ مراجعة المستهلكين والـmigration/runtime والأثر غير المباشر متبقية قبل نقل target، ولا اعتبار CURRENT على المرجع القديم إثباتًا لحداثة الإنتاج. لا تعديل تطبيق أو DB.

## A05-N05 — فرق المستخدمين وmigration الهوية
2026-12-02 UTC | [فرق الرأس السابق...الجديد](https://github.com/7eaur/linksoft/compare/44decf75a9e186755a972a682f64c75fbbbd57df...55e286591ac09b60129153c364212d4d5f1067aa) ahead، 3 ملفات؛ [من الهدف](https://github.com/7eaur/linksoft/compare/b405dd9107583929ea280e091a945f0ced4ccba8...55e286591ac09b60129153c364212d4d5f1067aa) ahead 11 commits / 12 files. الهدف ثابت؛ الرأس ليس إثبات نشر حي.
- [User.php](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Models/User.php#L112-L125): profilePicture استبدلت substr byte واحد باستخراج UTF-8 code point وfallback وescaping. النسخة السابقة قد تولد JSON غير صالح لأسماء متعددة البايت دون صورة؛ دليل سببي ساكن لا قياس زمن التحميل.
- [قائمة المستخدمين](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/admin/user_management/list.blade.php#L220-L340): alert عربي/إنجليزي وerror.dt/xhr.dt وerrMode none بدل throw. أثر global errMode يراجع A08؛ لا اختبار AJAX/browser.
- [UserProfilePictureUtf8Test.php](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/tests/Unit/UserProfilePictureUtf8Test.php): 6 حالات اصطناعية وJSON serialization، لم يشغل. [UsersController](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Http/Controllers/Admin/UsersController.php) L120–130 DataTables/profilePicture؛ L768–778 وL1243–1248 مستهلكان إضافيان؛ حصر الباقي واختبار pagination/filter/error/loading/ar/en والأجهزة A07/A08/A12. لا تأكيد زوال كل أسباب التأخير. VIEW STALE؛ User والاختبار CHANGED/PARTIAL.
- [Migration الهوية](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/database/migrations/2026_12_02_020000_update_store_name_and_logo.php#L10-L37): up يكتب asset على local disk قبل DB transaction، يقفل أول basic_controls ويحدث site_title/logo/admin_logo/admin_dark_mode_logo وdrivers ثم Cache::forget('ConfigureSetting'). throw عند فشل الكتابة أو غياب settings. down L33–36 تعليق فقط؛ rollback لا يعيد القيم أو الملف، وقد يبقى الملف بعد فشل DB. A05-D01؛ A09/A12/A13 backup/restore/disk/cache/startup/consumers. بقية CSS/JS/layout/start.sh والأثر غير المباشر متبقية؛ لا DB أو نشر.

## مرجع الفرع الأمني SEC-AUDIT-B01

ثبتت مراجعة التدقيق `55e286591ac09b60129153c364212d4d5f1067aa` بمطابقة GitHub وآخر نشر ناجح لخدمة التطبيق. المقام الأمني مستقل عن مقام وثائق التطبيق الموروث عند `b405dd9`. في فرق التشغيل المراجع عادت إجراءات بيانات العرض المشروطة إلى مسار الإقلاع وأضيف ترحيل الهوية إلى مجموعة ترحيلات محمية بنسخة محلية. دليل الإقلاع المحدث في [SECURITY-RUNTIME](../12-infrastructure/foundation/SECURITY-RUNTIME.md). لم تُعد مصالحة بقية الوثائق القديمة لهذا الفرع.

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


## A05-N30 — مصالحة فرق الرأس المرصود: overlay موثق، لا نقل للهدف
2026-12-02 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8؛ observed 55e286591ac09b60129153c364212d4d5f1067aa، parent f92d8e38acdc0d2c85bf594f4ad894e400817bd0. [Git compare](https://github.com/7eaur/linksoft/compare/b405dd9107583929ea280e091a945f0ced4ccba8...55e286591ac09b60129153c364212d4d5f1067aa) ahead 11/behind 0، 12 ملفًا صافيًا (8 modified/4 added). تمت قراءة جميع patches النصية (11) ومحتوى المستهلكين المحددين؛ logo binary ثبت بالـblob والمسار لا فحص بصري. N04/N05 أدلة قائمة؛ لا إعادة تحليلها إلا ربط الفجوة. الرأس المرصود Git وليس إثبات deploy حي.

| الملف | الوظيفة/الأثر المثبت | المتبقي |
|---|---|---|
| [User.php](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Models/User.php#L112-L125) | profilePicture يعالج Unicode code point ويهرب النص مع fallback؛ دليل N05، مستهلك DataTables | A07/A08/A12؛ لا قبول زمن الاستجابة |
| [mobile-product-cards.css](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/assets/global/css/mobile-product-cards.css#L1-L44) | @media max-width 767؛ .trending-game-section/.exclusive-offer-section/.flash-deal-section .product-box: theme variables، border/radius، صورة 1:1 cover، عنوان متعدد الأسطر، rail 46% وscroll-snap inline، إلغاء transform/opacity على أبناء rail، لف السعر | A08: cascade وRTL وfocus/overflow؛ لا حصر كل المستهلكين |
| [update-card-logo.webp](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/assets/identity/update-card-logo.webp) | binary blob c75aab2ab5becf349e80f5063ea77f777b4dc63d؛ مصدر ملف migration، لا نسخ البايت/فحص الأبعاد | A09/A13 اختبار الصورة ومسارها |
| [light main.js](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/assets/themes/light/js/main.js#L56-L79) | flash-sale-carousel responsive 0: items=2، dotsEach 3→2؛ 768 items=4، autoplay/rtl unchanged؛ لا تغيير عدد العناصر في diff | A03/A08/A10 اختبار 0/1/2/4/5+ عناصر |
| [identity migration](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/database/migrations/2026_12_02_020000_update_store_name_and_logo.php#L10-L37) | يكتب logo على local قبل transaction، يحدث 7 حقول هوية، يمسح ConfigureSetting؛ down بلا استعادة. D01 | A09/A12/A13 |
| [admin user list](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/admin/user_management/list.blade.php#L220-L340) | alert role=alert مع ar/en، error.dt/xhr.dt، errMode none؛ نطاق global DataTables داخل الصفحة | A07/A08/A12؛ fallback/error/loading، M33 |
| [dark layout](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/dark/layouts/app.blade.php#L37-L42) | CSS الجديد بعد locale-styles | A08: cascade قد يختلف عن light |
| [light style partial](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/partials/style.blade.php#L16-L22) | CSS الجديد بعد style.css؛ [light layout](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/layouts/app.blade.php#L18-L20) يضم partial قبل locale-styles | A08: precedence ومستهلكون |
| [light exclusive](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/sections/light_exclusive_card.blade.php#L12-L14) | row mobile-card-rail وcol-6؛ 46% عرض الطفل تحت 768؛ تمرير أفقي لا grid عادي للهاتف | A08 |
| [light topup](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/sections/light_top_up.blade.php#L13-L15) | col-6؛ صفان عرضيًا بحسب Bootstrap عند ضيق العرض، دون تغيير بيانات trendingItems | A03/A08 |
| [UTF8 unit test](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/tests/Unit/UserProfilePictureUtf8Test.php#L1-L25) | 6 حالات اصطناعية وJSON encoding، يختبر avatar لا endpoint كامل | NOT_TESTED |
| [railway/start.sh](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/railway/start.sh#L41-L75) | عدد migrations المختارة 3→4؛ backup قبل migrate عند نقص العدد؛ chown بعد demo setup؛ لا full migrations | A13 اختبار الإقلاع والفشل والاستعادة |

### الأثر غير المباشر
- [dark exclusive](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/dark/sections/dark_exclusive_card.blade.php#L2-L25) يملك exclusive-offer-section/product-box لكن لا rail المضاف في light؛ [dark topup](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/dark/sections/dark_top_up.blade.php#L2-L26) فيه trending-game-section وcol-6 لكن لا product-box حول الرابط في الموضع المقروء. [light campaign](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/sections/light_campaign.blade.php#L63-L105) و[dark campaign](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/dark/sections/dark_campaign.blade.php#L42-L107) يطابقان flash-deal-section/product-box؛ dark carousel مختلف (A03-W07/W09). CSS مشترك لا يعني تماثل layout أو سلوك carousel. A05-D02.
- [light script](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/partials/script.blade.php#L13-L13) يحمل main.js؛ [light nav](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/partials/nav.blade.php#L66-L68) و[dark nav](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/dark/partials/nav.blade.php#L66-L67) يقرآن logo/driver؛ light alt من site_title. [filesystems](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/config/filesystems.php#L46-L50) local root assets/upload؛ [start.sh](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/railway/start.sh#L20-L39) symlink إلى /data/uploads عند وجود volume؛ backup DB لا يتضمن بالضرورة الملف. ربط D01 وM62؛ لا إثبات حالة volume.
- [start.sh](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/railway/start.sh#L1-L3) set -eu؛ chown على مجلد identity غير مشروط بعد demo setup L74–75؛ إذا لم يوجد المجلد رغم تسجيل migration فقد يفشل الإقلاع، يحتاج اختبارًا محليًا، لا ادعاء فشل حي. A05-D03. 59-table guard ليس تحقق schema؛ لا تغيير DB. migration الهوية بيانات فقط لا DDL.
- errMode none يغير default للـDataTables في سياق الصفحة، لا ضمان scope لكل table؛ alert يعتمد json.data array وعدم json.error. تحقق أحداث HTTP غير الناجحة، permission/filter/pagination وإزالة spinner واللغة، دون تعميم أن كل بطء انتهى. A05-D04 مرتبط M33/N05.

### قرار حداثة الأدلة
تمت مصالحة 12 ملفًا كـobserved overlay، مع أدلة إضافية مثبتة SHA في 12 سجلًا مباشرًا، وربط DB:basic_controls وTEST:catalog-campaign وثلاثة اختبارات مخططة. لا نعيد كتابة source_sha لكل السجل لمجرد Git diff؛ يبقى target b405dd9107583929ea280e091a945f0ced4ccba8 مجمدًا، observed 55e286591ac09b60129153c364212d4d5f1067aa منفصلًا. السجلات القديمة المتغيرة STALE والجديدة CHANGED حتى نقل target بعد مصالحة A01 الكاملة (ومنها 48 ملفًا baseline→target وبعض الاعتماديات غير المباشرة). CURRENT على target ليس شهادة حداثة الإنتاج. 305 app/40 config/60 migrations مقام target؛ observed يحوي 61 migration بسبب إضافة الهوية فقط، لا يعاد تعريف مقام target. A05 PARTIAL؛ ينتقل العمل إلى A06، وفجوات A01/A07/A08/A09/A12/A13/A14 باقية. لا تشغيل validator Python أو اختبارات وظيفية/مرئية ولا تعديل التطبيق أو DB أو Railway.

## A08-N05c2a — تثبيت overlay لقائمة المستخدمين دون تحريك target
2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. أعيدت مطابقة list view: target443 سطرًا/blob354403840b6fc976f702ad1c15ecdc1731a8946e ؛ observed455/blob4a6710721557192b8ce4bb6bc0a6a4cb5bee860f. User.php والقالب لهما 16 إضافة/3 حذففي git diff المجمع؛أصل UTF8/errorUI موثقبأدلةالفرق السابقة. [أثرالمستهلكين](../04-modules/controllers/admin-customer-ledger-contracts.md) يربط DataTables دونإعادةنشر/اختبار أوادعاءصلاحكلالجداول. U19 بقيبمصدر observed ؛لاثنائية source/current تغنيعن runtime.

## A01-R01 — إعادة قياس الفرق من Git محليًا
2026-12-04 UTC: أعيد قياس الشجرات الكاملة: baseline54283/target54320/observed54324. ثبت الفرق48 (37A/11M) والفرق12 (4A/8M)، مطابقان للوثيقة؛ كلا إعادة بناء metadata النهائية PASS. [القياسات](../17-indexes/inventory/A01-measurements.json) و[شرح إعادة البناء](../02-architecture/FILE-CATALOG.md#a01-r01--المقام-الكامل-للملفات-وفروق-المصدر-2026-12-04-utc). لا تغيير target/observed في STATE ولا مراجعة دلالية جديدة لجميع48 patches.

### A10-N02 — التحقق من استمرار الفرق المعروف

2026-12-09 UTC. رأس railway-deployment `55e286591ac09b60129153c364212d4d5f1067aa` مطابق للمرصود في A05-N30. المقارنة مع `b405dd9107583929ea280e091a945f0ced4ccba8` أعادت 11 commit و12 ملفًا نفسها. فارق User في مسار الصورة فقط، وواجهة عروض الهاتف تحت أثر A05-D02 السابق. لا رأس جديد يستدعي إعادة تصنيف سجلات أو نقل الهدف. [تسليم A10](../08-business-rules/A10-HANDOFF.md)

### A14-L10N-02 — مطابقة الأرشيف الأصلي والرئيسي والنشر

[المقارنة الكاملة](ORIGINAL-TO-PUBLICATION.md) و[جرد المسارات](../17-indexes/inventory/A14-original-publication-files.csv) يغطيان الفرق قبل خط الأساس الهندسي وبعده. تطابق 54,227 ملفًا مع الأرشيف الأصلي (95 بعد توحيد CRLF)، و39 التزامًا و439 ملفًا بفرق صافٍ على فرع النشر. لا نقل للهدف أو تغيير في التطبيق.

# مصفوفة مجمعة لأثر تعديل أي مكون على الصفحات والسيناريوهات والعقود

المالك: T5 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PARTIAL — مصفوفة أولية مثبتة ضمن نطاق دورة المخزون.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `component_id,consumer_id,direct_or_transitive,affected_fields,regression`.

## السجلات الموثقة


## T5-2026-11-30T09:47:32.182Z-impact — CARDS-STOCK-02
UTC 2026-11-30T09:48:24.825Z; HEAD evidence 7f08811a77e642bb591bc73c23376703b37e389a; baseline d166a513988abce8b705de057665f63a3fe04e70; PARTIAL. 9 impact records, 8 independently checked at source in six files, one carried from T2 pending independent source check. All regression tests NOT TESTED. No acceptance or change to application.

| ID | component_id | consumer_id | direct_or_transitive | affected_fields | evidence | regression (NOT TESTED) |
|---|---|---|---|---|---|---|
| T5-I001 | CodeImport::collection | CardServiceCodeController::import | direct | CSV positions 0/1; status; duplicate identity | [CodeImport.php:21–42](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Imports/CodeImport.php#L21-L42); [CardServiceCodeController.php:183–201](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L183-L201) | valid/invalid row, duplicate, reported count, isolated rollback |
| T5-I002 | CodeExport::collection | CodeImport::collection | transitive via downloaded file; not call | text status vs numeric sample; third timestamp column | [CodeExport.php:21–44](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Exports/CodeExport.php#L21-L44); [CodeImport.php:21–42](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Imports/CodeImport.php#L21-L42) | round trip, leading zeros, status mapping |
| T5-I003 | Code.status | CardService::activeCodes | direct | status=1 filter; availability | [CardService.php:42–44](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/CardService.php#L42-L44); [CardServiceCodeController.php:141–159](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L141-L159) | toggle and reread active count |
| T5-I004 | Code.status / existence | CardServiceController::serviceSearch | direct query | withCount codes status=1; active_code | [CardServiceController.php:49–51](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L49-L51); [CardServiceController.php:169](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L169) | add/delete/toggle then reread service count |
| T5-I005 | Sample::csvSampleDownload | CardServiceCodeController::sample | direct | filename, MIME, path, return | [Sample.php:10–17](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Traits/Sample.php#L10-L17); [CardServiceCodeController.php:174–181](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L174-L181) | missing file, valid download |
| T5-I006 | Sample::csvSampleDownload | CardServiceController::serviceSample | direct | shared download contract | [CardServiceController.php:279–286](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L279-L286) | service sample download |
| T5-I007 | Sample::csvSampleDownload | TopUpServiceController::serviceSample | direct per T2 evidence; source recheck pending | shared download contract | [T2 CSV dependencies](backend/card-code-csv-dependencies.md) | top-up sample download |
| T5-I008 | Code ID selection | multipleDelete / multipleStatusChange | direct | strIds; no service/type filter in handler; toggle retry | [CardServiceCodeController.php:126–159](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L126-L159) | scope policy, repeated toggle, partial failure |
| T5-I009 | CardService saved hook | UpdateChildCountJob | direct for service save; no direct dispatch established from code mutations | category_id, card | [CardService.php:21–28](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/CardService.php#L21-L28); [CardServiceCodeController.php:107–159](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L107-L159) | compare code mutation vs service save; verify cache/job separately |

حدود الرسم: العلاقة عبر ملف CSV ليست استدعاءً برمجيًا؛ saved hook ليس دليلًا على dispatch من تعديل Code. لم تُحصر مستهلكات الشراء والتسليم. [T3 graph](../17-indexes/machine/T3/view-reference-graph.json) يعلن 311 إحالة محلولة و2 غير محلولة من 433 قالبًا؛ لم نعد مطابقة كل edge بعد. لا تعميم على كامل المشروع.

## M02 — أثر المخزون على التسليم
تعديل codes.passcode/status أو حذف الكود يؤثر في اختيار CodeSendBuyer وactiveCodes وعد الخدمات؛ تعديل card_codes/stock_short يؤثر في API طلباتي. التسليم ينسخ الرمز ثم يحذف المخزون. [الدليل والمخاطر والاختبارات](../07-scenarios/business/card-stock-delivery.md).

## A02-N01 — علاقات إضافية مثبتة في المصدر الحالي
- CardController::order وShopController::cardMakePayment وBasicService::preparePaymentUpgradation تعتمد على MakeOrder ومسار CodeSendBuyer للبطاقات؛ اختلاف حدود المعاملة والنتائج بين القنوات. 
- CodeSendBuyer يعتمد على CardService::codes وCard::saved؛ حفظ Card يتسبب في UpdateChildCountJob ثم تحديث Category.active_children. لا يعني عد المخزون؛ انظر T2-RULE-CARD-COUNT.
- CardOrderController::codeSend وCodeSendBuyer يكتبان card_codes/stock_short/status؛ هذه الحقول يستهلكها عرض الإدارة وطلبات العميل وMyOrderController. seeder demo يقرأ snapshot ولا يمثل جميع آليات الاستيراد. 
- قالب تفاصيل الطلب يرتبط بحقول المودال وإجراءات CardOrderController، مع مشكلة ربط موثقة A02-UI01. [المصدر والأثر](../05-pages/admin-card-order-detail.md).
دليل كل علاقة وأرقام الأسطر في [السيناريو](../07-scenarios/business/card-stock-delivery.md). ليست حصرًا عكسيًا كاملًا، ولا نتيجة اختبار تشغيل.

## A02-N02 — أثر تعديل الواجهات وعقودها
- Card checkout: كلا قالبَي dark/light يستهلكان CardController::order، currencyPosition/userCurrencyPosition/session rate، وعقد supported.currency/deposit.checkAmount والقسيمة المشتركة؛ تعديل العقد يستدعي اختبار الشحن والبطاقات والثيمين. [التفاصيل](../05-pages/card-checkout.md).
- card_codes/qty/stock_short/status: مستهلكان Web Daybreak/Nightfall، ومستهلك الإدارة وAPI (A02-N01). تغيير تنسيق snapshot يحتاج توافق تاريخي واختبار إظهار/نسخ/نقص. [التفاصيل](../05-pages/customer-card-orders.md).
- template/getDash وlocale-styles/localization.css والمكونات المشتركة: أثر واسع على الحساب والمتجر والإدارة؛ راجع [الأغلفة](frontend/root-views-batch-01.md). لا تعديل ولا حصر عكسي كامل.

## A02-N03
- حالة orders.status → عداد الإدارة/تصفية/صف الجدول/تأكيد/تفاصيل العميل/API؛ اختلاف القيم موثق A02-UI07. تغيير القيمة يجب أن يراجع كل المستهلكين، لا فلترًا واحدًا.
- order_details.name/image/price/discount/qty → snapshot المنتجات في القائمة؛ detailable.card يضيف المرجع الحالي؛ حذف المنتج يحتاج توافق تاريخي. [DDL](../03-database/TABLES.md) و[الصفحة](../05-pages/admin-card-orders-list.md).
- listSearch rawColumns/data-detail ↔ DataTables/JS modal؛ تغيير response يتطلب تغيير جميع الأعمدة المستهلكة والاختبار. shared page-header/localStorage/filter/locale CSS له أثر عابر للشاشات، لا حصر كامل.
- Nightfall sidebar يوفر فلاتر حساب العميل؛ سجل الرحلة في [صفحة العميل](../05-pages/customer-card-orders.md).

## A08-N01 — جذور الأصول والأغلفة ومسارات التحميل
2026-12-03 UTC | المالك: محلل التوثيق | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa | parent 26e011083e4dcc06dbe69e7ce539f7ea86b8601f | PARTIAL / STATIC_ONLY.
### الجرد المثبت
شجرة جذر التطبيق `7d084871dacda586effd74090aa851cd009b32bb` تحتوي index.php وassets وfirebase-messaging-sw.js مباشرة، ولا تحتوي public كعنصر متعقب. لا تستنتج document root الفعلي في التشغيل من الشجرة وحدها. [assets](https://github.com/7eaur/linksoft/tree/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/assets) `767d1b443783f9b8239703ce3e779b5f971026ff`؛ جرد recursive لكل فرع أدناه غير مبتور، وعد blobs لا dirs.
| مجموعة | blob | CSS | JS | مرجع tree |
|---|---:|---:|---:|---|
| admin | 469 | 17 | 47 | 6b8a61d73b555214bd294b4c7bc75bd0e9c0f8b1 |
| global | 29 | 8 | 14 | 999cc6cc1e760e9f9e45a986702cfcf1e4178387 |
| themes | 1263 | 36 | 42 | 2d59bd536373820a9d725c4e697cb678bc3df621 |
| preview | 28 | 0 | 0 | c44c817420c0be5ea3b334bfd8238b7acbaa0f55 |
| upload | 105 | 0 | 0 | 6bf0891ba872721059c0626e304492464d01c69a |
| root blobs | 6 | 0 | 0 | assets root أعلاه |
| الإجمالي | 1900 | 61 | 103 | امتداد حرفي case-insensitive |
غير CSS/JS تشمل صورًا وخطوطًا وأرشيفات وJSON/CSV؛ لا حصر محتواها أو استخدامها أو صلاحية نشرها بمجرد وجودها. لم تُفتح ملفات اعتماد أو بيانات upload. assets/theme dark/light وdark/user لهما مجلدات مستقلة. 21 blob آخر تحت resources خارج views: 2 JS و1 CSS فارغ و2 SCSS و16 ملف لغة (JSON/PHP). SW في الجذر خارج المقام. 9 FILE سجلات أصول سابقة (منها 2 observed overlay)، لا اعتبار 1900 سجلاً في registry؛ مطلوب جرد A01/A08 وتصنيف first-party/third-party/generated/risky، لا إنشاء 1900 سجل بلا إثبات استخدام.
### حدود مسار التنفيذ
- [index.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/index.php#L16-L55) entrypoint يحمّل vendor/bootstrap من __DIR__ ثم HTTP Kernel، maintenance check يشير إلى ../storage؛ فعالية document root وmaintenance تحتاج A13. 
- [package.json](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/package.json#L1-L16) Vite dev/build واعتماديات معلنة فقط؛ [vite.config.js](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vite.config.js#L1-L14) يدخل resources/sass/app.scss وresources/js/app.js. [app.js](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/js/app.js#L1) يستورد [bootstrap.js](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/js/bootstrap.js#L1-L33) يهيئ Bootstrap وAxios global وX-Requested-With، Echo/Pusher فيه تعليق لا تشغيل. [app.scss](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/sass/app.scss#L1-L8) يستورد Nunito من مصدر خارجي وvariables وBootstrap. لا @vite في الأغلفة الأربعة المقروءة؛ لا ادعاء أن Vite غير مستخدم في كل التطبيق أو أن الحزم المنشورة من هذا build.
### الأغلفة → المكونات/الأصول (اتجاه consumer → dependency)
| consumer | اعتماد مباشر مثبت | أثر التغيير |
|---|---|---|
| [dark storefront](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/app.blade.php#L18-L62) | seo، template(true) CSS/JS، nav/footer/script/flash-message/cookie/plugins، global axios/notiflix، locale-styles؛ preloader معلق | واجهة المتجر الداكنة وstack css-lib/style/extra_scripts/scripts، مراجعة ترتيب التحميل وحالات التنقل |
| [light storefront](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/layouts/app.blade.php#L15-L37) | seo، template() partials.style/preloader/nav/footer/script/flash-message/cookie/plugins وlocale-styles | الثيم الفاتح، اختلاف توزيع CSS والـpreloader؛ لا تعميم على كل صفحة |
| [customer dashboard](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/user.blade.php#L12-L42) | getDash() يختار style/topbar/sidebar/bottomNav/script/flash-message؛ customSidebar وplugins وlocale-styles؛ preloader/cookie عبر template() | daybreak/nightfall، التنقل والتجاوب واتجاه العناصر؛ اعتمادات ديناميكية تحتاج حل helper |
| [admin](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/app.blade.php#L17-L137) | theme.min/theme-dark.min/custom.css، header/sidebar/announcement، jQuery/Bootstrap/Vue/Axios/Pusher/Notiflix وmain.js، locale-styles | كل الصفحات الموروثة، menu/theme appearance والـstacks؛ لا خلط بين ثيم الإدارة والمتجر |
| [locale-styles](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/layouts/locale-styles.blade.php#L1) | assets/global/css/localization.css | كل الأغلفة الأربعة المثبتة؛ RTL/LTR، لا حصر عكسي شامل |
### Firebase worker — استكمال فجوة A07
[firebase-messaging-sw.js](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/firebase-messaging-sw.js#L2-L45) موجود في جذر التطبيق. L2–16 click handler يقرأ بنية FCM ويوجه النافذة من payload؛ L17–18 SDK خارجي Firebase 8.3.2؛ L20–31 config web ثابت وinitializeApp/messaging؛ L33–45 background flag ثم showNotification(title/body/icon). لم تُنقل قيم. الإعداد الثابت يحتاج مصالحة مع FirebaseConfigController والإعدادات الإدارية A07-S35/S37 وA09/A11/A13؛ التحقق من مصدر التسجيل وscope، معالجة payload الناقص ووجهة موثوقة وإبطال نسخة cache سابقة؛ لا دليل استخدام حي أو اتصال أو تسريب.
### حدود القبول والخطوة التالية
قراءة source موجهة للأغلفة الأربعة وlocale-styles و7 entry/config/source files أعلاه؛ البقية جرد مسارات فقط. حصر reverse consumers وعقود تحميل الأصول والتعارضات والـJS events والحقول والـRTL والثيمات غير مكتمل. التالي A08-N02 helper template/getDash/getTheme وpartials/layout dependencies والـstacks وربط مسارات الأصول الفعلية. لا browser أو Node build أو اتصال خارجي؛ VISUAL_NOT_TESTED.

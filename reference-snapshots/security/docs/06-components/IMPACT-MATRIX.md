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

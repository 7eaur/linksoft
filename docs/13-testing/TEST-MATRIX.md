# مصفوفة حالات الاختبار والأدلة والتغطية

المالك: T5 | baseline: d166a513988abce8b705de057665f63a3fe04e70 | run: T5-20261129T015000Z-manual | لقطة الدليل UTC: 2026-11-29T01:53:05Z | HEAD المراجع: cb0d0f36c1ebfb01d9ba5abeaeeb7906659dbeee
PARTIAL. مصفوفة أولية لا اختبارات حية ولا تشغيل تطبيق. الحالات التالية مخطط اختبار معزول لا نتيجة PASS.

| test_id | target_id | case | expected | actual/evidence | status |
|---|---|---|---|---|---|
| T5-TEST-001 | T3-F001 | metadata للصفحة ببيانات اصطناعية | نوع twitter:card صالح ومعاينة سليمة | مصدر seo.blade.php:15 يضع عنوان الصفحة؛ لم تُفحص المعاينة | NOT TESTED |
| T5-TEST-002 | T3-F002 | مكون header بدون statsSection مع التفاعل | عدم استثناء JS | المصدر L57–66؛ لا تشغيل متصفح | NOT TESTED |
| T5-TEST-003 | T1-F001 | فحص readiness عند تعطل DB معزولة | تمييز صحة العملية عن الاعتماد | Dockerfile:L9 يكتب healthz ثابتًا؛ لا فشل DB محاكى | NOT TESTED |
| T5-TEST-004 | T4-F-001 | تحقق صلاحيات وحالات ناقصة مع fixture وهمية | رفض من الخادم وفق العقد المعتمد | تقرير T4؛ لا اختبار أمني حي | NOT TESTED |
| T5-TEST-005 | T4-F-002 | أخطاء API مع عميل وهمي | schema وstatus متوافقان مع العقد | تقرير T4؛ لا تنفيذ | NOT TESTED |
| T5-TEST-006 | T5-G003 | RTL/responsive على اللغتين وحالات فراغ وفشل | عدم تداخل العناصر وتكافؤ الوظائف | لم يتوفر تشغيل محلي | NOT TESTED |
| T5-TEST-007 | S01/Q03 | دفع ومخزون معزولان وretry/rollback | اتساق الحالة والرصيد والمخزون | سجل KNOWN-ISSUES السابق؛ لا معاملات | NOT TESTED |

التحقق السجلي من CSV وقياس تعريفات API مثبت في [COVERAGE](../14-audit/COVERAGE.md)؛ ليس اختبارًا وظيفيًا. اختبار القارئ الجديد لخمسة تغييرات لم يُنفذ بعد، فلا نتيجة له.

## T5-2026-11-30T09:47:32.182Z-impact — CARDS-STOCK-02
UTC 2026-11-30T09:48:24.825Z; HEAD evidence 7f08811a77e642bb591bc73c23376703b37e389a; baseline d166a513988abce8b705de057665f63a3fe04e70; PARTIAL. 9 impact records, 8 independently checked at source in six files, one carried from T2 pending independent source check. All regression tests NOT TESTED. No acceptance or change to application.

| ID | scenario | expected verification | result |
|---|---|---|---|
| T5-I-T01 | CSV round trip | preserve code and status; report failed rows | NOT TESTED |
| T5-I-T02 | repeated toggle | define intended state and retry policy | NOT TESTED |
| T5-I-T03 | code mutation | reread active count; verify job/cache separately | NOT TESTED |
| T5-I-T04 | shared sample | three downloads and missing file | NOT TESTED |

## M02 — تحقق مباشر 2026-12-01
- PASS: [فاحص المصدر](checks/card_stock_source.py)،305 ملف PHP،16 موضعًا في10 ملفات،7 تحققات اتساق. [الناتج](../17-indexes/machine/manual/card-stock-consumers.json).
- NOT TESTED: PHP/Laravel/DB وCSV الحقيقي وHTTP والمرئي والتزامن. أمر php غير متوفر بهذه البيئة.
- حالات التشغيل التالية: تكرار عامل التسليم، نقص جزئي، خدمة مفقودة، فشل بين حفظ التفاصيل والحذف، إعادة استيراد رمز سبق تسليمه، عاملان متزامنان. [الدليل](../07-scenarios/business/card-stock-delivery.md).

## A02-N01 — مراجعة اختبارات النسخة الحالية
[UpdateCardDemoStockTest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/tests/Feature/UpdateCardDemoStockTest.php) يعرّف 4 اختبارات Feature: ثبات البذر وعدده المتوقع (95 رمزًا تجريبيًا/19 خدمة)، شراء محلي ونقص المخزون، وعدم إعادة إصدار demo المسلّم، ودخول الإدارة ببيانات اختبار. تستخدم DatabaseTransactions وبدائل للإرسال الخارجي في setUp. هذه assertions من المصدر، لم تُشغل في هذه الدفعة. لا إعادة طباعة بيانات الدخول.
| حالة الفحص | مرجع | النتيجة |
|---|---|---|
| مراجعة استمرارية عامل التسليم والبذر مقابل M02 | Q03/M02-I01..04 | SOURCE_ONLY |
| ملكية الطلب وحدود الحراس/تكرار إتمام الدفع | D06/A02-P01 | NOT TESTED |
| تناسق الاسترجاع والإكمال والتسليم اليدوي، الفشل والتزامن | A02-P02 | NOT TESTED |
| تطابق ربط إجراءات الإدارة | A02-UI01 | SOURCE_MISMATCH؛ اختبار UI/HTTP غير منفذ |
| ترجمة مودال التأكيد والنقص والنسخ، العربية والإنجليزية، RTL/LTR | A02-UI02 | SOURCE_MISMATCH؛ VISUAL_NOT_TESTED |
| العرض لدى العميل، حالات عدم وجود أكواد والطلب الناقص والمسترجع | A02-N02 | PENDING |
لا عمليات حية أو بيانات فعلية. اختبار الأداة المحلية للتوثيق منفصل عن اختبار التطبيق.

## A02-N02 — تحقق المصدر والواجهات
- PASS_STATIC: استخراج الاستدعاءات الحرفية @lang/__ /trans في القوالب الأربعة (19/19/14/12 مفتاحًا مميزًا داخل كل قالب، 33 فريدة مجتمعة)، مطابقة 33/33 مع ar.json وen.json. لا فحص overrides/مفاتيح ديناميكية أو جودة كل ترجمة. 
- PASS_STATIC: مطابقة blobs لثلاثة قوالب المخزون السابقة؛ لا إعادة جرد.
- SOURCE_MISMATCH: A02-UI02 وA02-UI03؛ لم يشغّل PHP/JS/Browser.
| حالة | النطاق | النتيجة |
|---|---|---|
| checkout × theme light/dark × ar/en × 360/768/1440 | المحفظة والبوابة والقسيمة والرفض والرسوم وتبديل الحجم | 12 توليفة أساسية، VISUAL_NOT_TESTED لكل منها؛ حالات الوظائف NOT TESTED |
| الطلبات × Daybreak/Nightfall × ar/en × 360/768/1440 | كاملة/ناقصة/مستردة/فارغة/خدمة غائبة، بحث وفلاتر ونسخ/إظهار | 12 توليفة أساسية، VISUAL_NOT_TESTED؛ الوظائف NOT TESTED |
| المخزون الإداري | CSV، إضافة وحذف وحالة، العربية والإنجليزية و3 أحجام، مظهر admin بحسب إعداداته | NOT TESTED |
| حالات خاصة | تحويل العملة، رفض checkAmount، resize أثناء modal، اتجاه الكود بعد إظهاره، إتاحة لوحة المفاتيح | NOT TESTED |
Light user layout غير منطبق على مسارات user.* وفق template؛ لا تدّع نقصًا لعدم وجوده. لا اختبار حي.

## A02-N03 — تحقق مصدر فقط
- 39 مفتاحًا حرفيًا مميزًا استخرجت من admin order index وCardOrderController، 39/39 في ar.json وen.json؛ لا ادعاء ترجمة كل النصوص أو جودة RTL.
- مطابقة DDL CREATE/ALTER لثلاثة جداول، 39 عمودًا، مقابل migrations الإنشاء؛ لا DB فعلية.
| الاختبار | النطاق | الحالة |
|---|---|---|
| A02-UI07 | عدادات وفلتر 0/1/2/3 وكل الطلبات المدفوعة وحالة صفر بيانات | SOURCE_MISMATCH; NOT TESTED runtime |
| A02-UI08 | يوم واحد ومدى ونهاية اليوم وتاريخ خاطئ | NOT TESTED |
| إدارة الطلب | 8 أعمدة، بحث سريع ومتقدم، zeroRecords، loading/error، modal عرض/تأكيد، 10/15/20/30 | NOT TESTED |
| واجهة الإدارة | ar/en × 360/768/1440 × المظهر المتاح، لوحة مفاتيح/RTL/scroll | VISUAL_NOT_TESTED |
| Nightfall/Daybreak | الوصول إلى جميع فلاتر الحالة من التنقل، الهاتف | SOURCE_PRESENT; VISUAL_NOT_TESTED |
| D07/D09 | مطابقة schema فعلي محلي مع dump/migrations؛ signed وconstraints وحقول إضافية | BLOCKED_RUNTIME |
لم تشغل PHP أو DB أو HTTP أو المتصفح أو queue، ولا بيانات إنتاج.

## A03-N07 — مصفوفة قبول الكتالوج (خطة، لا نتائج)
source b405dd9107583929ea280e091a945f0ced4ccba8. السيناريوهات التالية مصدرية، كل توليفة غير منفذة. 4 صفحات storefront (Card list/details وTopUp list/details) × light/dark × ar/en × 360/768/1440 = 48 توليفة أساسية للزائر/عميل التصفح؛ الأدوار وحالات الشراء تضاف ولا تدخل هذا العدد. Home campaign component × نفس الأبعاد =12 توليفة مكون لا صفحة مستقلة. ADMIN: اختبر القوالب الإدارية الفعلية ar/en × ثلاث شاشات، لا تفترض ثيمين عامين. كل خلية VISUAL_NOT_TESTED (لا بيئة PHP/browser موثوقة).
| ID | نطاق | حالات قبول معزولة | الحالة |
|---|---|---|---|
| TEST:catalog-visibility | Web/API/AJAX | فئة/والد/خدمة مفعلة أو معطلة، حذف/فراغ، search/sort/page، عقود route وmodule | NOT_TESTED |
| TEST:catalog-cache | الأسعار والفئات والقائمة | warm cache، تغيير سعر/حالة/استيراد، ترتيب الفئات، تبديل الثيم، تحديث الإعداد، عدة عمليات | NOT_TESTED |
| TEST:catalog-campaign | light/dark + API + admin | 0/1/2/4/5+ خدمات، RTL/LTR، swipe/dots، بداية/انتهاء/تعطيل، limit/qty وتزامن/إعادة الدفع | NOT_TESTED |
| TEST:catalog-ratings | Card/TopUp، Web/API/admin | active/inactive، تعديل قديم، حذف آخر تقييم، متوسط وعد وترتيب، أهلية التقييم | NOT_TESTED |
| TEST:catalog-admin-ui | category/card/topup/services/campaign | CRUD/form validation، modal/keyboard، filter/empty/error/loading، CSV، الصور، حقول ديناميكية وSEO | VISUAL_NOT_TESTED |
| TEST:catalog-ddl | dump/migrations | schema معزول، nullable/FK/unique، الحذف والتاريخ، casts/JSON | BLOCKED_RUNTIME |
المراجع: [الواجهات](../05-pages/storefront-catalog.md)، [إدارة البطاقات](../05-pages/admin-card-catalog.md)، [الخدمات](../05-pages/admin-card-service.md)، [TopUp](../05-pages/admin-topup-catalog.md)، [الحملة](../04-modules/controllers/campaign-lifecycle.md)، [الصلاحيات](../11-security/PERMISSIONS.md). ليست هذه مقامات تغطية كل عناصر UI؛ الحالات التفصيلية في الملفات المذكورة، اكتمال جرد UI/الـbrowser وschema وglobal consumers متبقٍ A08/A12/A13/A14. لا إعلان قبول A03.

## A04-N01 — مقترحات NOT TESTED
| اختبار | مرجع | النتيجة |
|---|---|---|
| كمية غير صالحة/عدم تطابق ID/qty/سلة فارغة/خدمة معطلة | A04-O01 | NOT TESTED |
| سعر/حملة متغيرة وflat/percent | A04-O02 | NOT TESTED |
| قناة WEB/API وتطابق الأب والحقول | A04-O03 | NOT TESTED |
| عقد العملة | A04-O04 | NOT TESTED |
| ملكية/حالة/retry/فشل جزئي/ذرية | D06/A02-P01 | NOT TESTED |
| cart/topup checkout × light/dark × ar/en × 360/768/1440 | 24 توليفة أساسية | VISUAL_NOT_TESTED |
[الدليل](../07-scenarios/business/order-creation-payment.md).

## A04-N02 — اختبارات مقترحة
| الحالة | المعرف | النتيجة |
|---|---|---|
| إثبات الدفع والملكية والحالة والمرجع ومطابقة المبلغ/العملة، callbacks متكررة | D06/A02-P01/A03-CA10 | NOT TESTED |
| currencyInfo ناقص/تحويل غير صالح/حدود المبلغ والرسوم | A04-O05 | NOT TESTED |
| manual upload وحدود الحجم وdriver وفشل الإشعار بعد الحفظ | A04-O06 | NOT TESTED |
| تطابق trxId/charge ومصالحة ledger | A04-O07 | NOT TESTED |
| بحث transaction_id ونتائج فارغة وخدمة غائبة وتغيير السعر | A04-O08/A02-UI05 | NOT TESTED |
| إتمام وإلغاء TopUp متزامنان، فشل جزئي، رد المحفظة | A02-P02 | NOT TESTED |
| payment/manual/mobile وadmin/customer TopUp، theme/locale/viewport | جرد قوالب A04-N03 متبقٍ | VISUAL_NOT_TESTED |
[الدليل](../07-scenarios/business/order-payment-confirmation.md).

## A04-N03 — واجهات الطلبات
| حالة | مرجع | النتيجة |
|---|---|---|
| حذف عند qty1/إدخال يدوي/empty/retry | A04-UI01/A04-O01 | NOT TESTED |
| network/reject/loader | A04-UI02 | NOT TESTED |
| info null/متعدد/modal focus | A04-UI03/D06 | NOT TESTED |
| breadcrumb/Paid/complete/cancel | A04-UI04/D06/A02-P02 | NOT TESTED |
| wallet/currency/coupon/disabled | A02-UI03/04 | NOT TESTED |
| manual file/metadata | A04-O06 | NOT TESTED |
| route walletPayment | A04-O09 | NOT TESTED |
مصفوفة ar/en×360/768/1440: storefront 24 (سابقة)، customer 12، admin 24، manual 24 مشروطة، root results 12؛ VISUAL_NOT_TESTED؛ 22 قالب gateway لم تقرأ. [الدليل](../05-pages/order-topup-cart-payment.md).

## A04-N04 — بوابات الدفع
| حالة | مرجع | النتيجة |
|---|---|---|
| mobile view وجود/redirect/native/disabled | A04-UI05 | NOT TESTED |
| Square مبلغ/handler/reachability | A04-UI06 | NOT TESTED |
| VoguePay mobile one-time/recurring | A04-UI07 | NOT TESTED |
| SDK error/close/pending/retry/load order | A04-UI08 | NOT TESTED |
| walletPayment handler dispatch | A04-O09 | NOT TESTED |
| 15 WEB extends×4 layout candidates×2 locale×3 viewport +2 standalone redirect×2×3 +5 mobile×2×3 | مصفوفة مشروطة | VISUAL_NOT_TESTED |
[الدليل](../05-pages/payment-gateway-views.md).

## A05-N01 — مزود الشحن
| حالة | مرجع | النتيجة |
|---|---|---|
| order paid → fulfillment أو manual وفق mode | A05-P01/P02 | NOT TESTED |
| حفظ external SKU/cost/status والتزامن | A05-P01 | NOT IMPLEMENTED IN REVIEWED FLOW / NOT TESTED |
| timeout مجهول/reconcile قبل retry أو failover | A05-P01/A02-P01/P02 | NOT TESTED |
| API topUpOrder alternative registration / client | A05-P03 | NOT TESTED |
| locale/RTL/instant delivery label/empty/error | A05-P02 | VISUAL_NOT_TESTED؛ مصفوفات A03/A04 لا تكرر |
[الدليل](../10-integrations/topup-provider-readiness.md).

## A05-N02 — قبول مقترح متعدد المزودين (غير منفذ)
[مصفوفة الفشل والقبول](../16-proposals/multi-provider-topup-architecture.md#7-مصفوفة-فشل-وقبول)؛ crash قبل/بعد commit، dedup، worker concurrency، timeout unknown، partial sync، pending/out-of-order events، refund/success race، retry وفصل manual، margin/FX، RTL. A05-P01/P04 وA02-P01/P02. جميعها NOT IMPLEMENTED/NOT TESTED؛ لا اتصال خارجي.

## A05-N03 — أثر المزود على المستهلكين
| حالة مقترحة | مرجع | النتيجة |
|---|---|---|
| module flag مستقل عن execution mode | A05-P01/P02 | NOT TESTED |
| search/campaign يحافظان على retail/local catalog عند sync | P-A05-01 | NOT TESTED |
| paid vs fulfilled metrics/history، legacy status وAPI | P-A05-01/A02-UI05 | NOT TESTED |
| dynamic gateway/payout callback لا يختلط بمسار مزود شحن | A05-P01/D06 | NOT TESTED |
لا تشغيل أو معاينة؛ [N03](../10-integrations/topup-provider-source-scan.md).

## A05-N06 — اختبارات مقترحة فقط
| الحالة | المرجع | النتيجة |
|---|---|---|
| إنشاء وإغلاق تذكرة بمعرف تذكرة مختلف عن معرف المستخدم؛ تحقق نسبة النشاط والـFK ومعالجة فشل job | A05-S01/Q06 | NOT TESTED |
| التسجيل/الدخول/التحقق والإشعارات لا تطلق fulfillment؛ تتبع الأحداث ومستهلكيها | A05-P01/P02 | NOT TESTED |
| تبديل theme صالح/غير صالح، session/cache وar/en، معاينة 360/768/1440 | A09 | VISUAL_NOT_TESTED |
لا تشغيل PHP/DB/queue/browser أو خدمة خارجية. [المصدر](../10-integrations/topup-provider-source-scan.md).

## A05-N07 — قبول مقترح (غير منفذ)
| الحالة | المرجع | النتيجة |
|---|---|---|
| اتساق رفض الحساب والتحقق والأدوار/KYC بين WEB/API، module off، route alias resolution | D06/A05-P01 | NOT TESTED |
| canonical input/signature، callback منع التكرار والتحويل غير المقصود، حماية مستقلة | D06/A05-P04 | NOT IMPLEMENTED/NOT TESTED |
| أسعار صرف ناقصة/غير رقمية/غير موجبة، precision وDB والـcheckout | A05-F01/A04-O05 | NOT TESTED |
| query count وlatency في authenticated AJAX/polling والحضور وlast_seen | A05-R01 | NOT TESTED |
| رسائل المنع واللغة والثيم والـredirect وloading/error في الأجهزة المختلفة | A07/A08/A09 | VISUAL_NOT_TESTED |
[الدليل](../10-integrations/topup-provider-source-scan.md). لا تشغيل تطبيق أو DB أو خدمة حية.

## A05-N08 — اختبارات مقترحة (غير منفذة)
| الحالة | المرجع | النتيجة |
|---|---|---|
| Azure fake: دفعات وحدود/token/لغة خاطئة/timeout ورد ناقص وتعديل catalog متزامن، لا partial publish | A09 | NOT TESTED |
| Google legacy: غياب القاموس والهدف وناتج SDK، تحقق المستهلكين | A05-L01 | NOT TESTED |
| SMS fake: كل adapter، الوجهة/النص، قبول/رفض/timeout/نتيجة مجهولة، منع تكرار الإرسال | A05-SMS01/02 | NOT TESTED |
| FX fake: رد فشل/ناقص/سعر غير صالح/قديم، حفظ آخر قيمة سليمة | S04/S05/A05-F01 | NOT TESTED |
| رفض التحقق الخارجي بطريقة موحدة وحماية الرحلة | D06 | NOT TESTED |
| إعدادات الترجمة والرسائل، ar/en/RTL، الهاتف/اللوحي/سطح المكتب | A09/A11 | VISUAL_NOT_TESTED |
لا اتصال بمزود أو إرسال رسائل أو تشغيل تطبيق. [الدليل](../10-integrations/topup-provider-source-scan.md).

## A05-N09 — قبول مقترح للدفعة الأولى من Gateway
| الحالة | المرجع | النتيجة |
|---|---|---|
| fake SDK initiation / pending / confirmed / rejected / malformed response / timeout | A05-G01/G03/D06 | NOT TESTED |
| تطابق المبلغ والعملة والمرجع والحالة، وعدم تكرار الأثر المالي عند إعادة الإشعار | D06/A02-P01 | NOT TESTED |
| direct/hosted card flow ومرجع المحاولة والخصوصية، دون بيانات حقيقية | A05-G02 | NOT TESTED |
| الفصل بين payment confirmation وsupplier fulfillment، refund مقابل reconcile | A05-P01/P04 | NOT IMPLEMENTED/NOT TESTED |
| واجهة الدفع والredirect ورسائل الفشل ar/en/RTL والأجهزة | A04-UI05/A08 | VISUAL_NOT_TESTED |
لا تشغيل دفع أو سحب أو اتصال بمزود. [الدليل](../10-integrations/topup-provider-source-scan.md).

## A05-N10 — قبول مقترح لدفعة Gateway الثانية
| الحالة | المرجع | النتيجة |
|---|---|---|
| أسعار بكسور وعملات مختلفة وحدود rounding/minor units، تطابق مبلغ البدء والتأكيد | A05-G04 | NOT TESTED |
| fake transport: timeout/slow/unknown/malformed JSON، لا تكرار غير آمن | A05-G05/A02-P01 | NOT TESTED |
| ربط محاولة الدفع بسجل دائم، انتهاء الجلسة/العودة المؤجلة وتعدد الطلبات | A05-G06/D06 | NOT TESTED |
| تحقق مصدر الرد وتطابق الحالة/المبلغ/العملة/المرجع، نتائج موحدة لكل موصل | D06/A05-G03 | NOT TESTED |
| فصل التأكيد المالي عن تنفيذ طلب المورد، حالات pending/unknown | A05-P01/P04 | NOT IMPLEMENTED/NOT TESTED |
| واجهة الدفع ورسائل الانتظار/الفشل والعودة ar/en/RTL والأجهزة | A04/A08/A09 | VISUAL_NOT_TESTED |
[الدليل](../10-integrations/topup-provider-source-scan.md). لا اتصال حي أو تنفيذ معاملات.

## A05-N11 — قبول مقترح لدفعة Gateway الثالثة
| الحالة | المرجع | النتيجة |
|---|---|---|
| مصالحة دفعات كبيرة اصطناعية وحدود الموارد وإعادة المحاولة دون أثر مالي مكرر | A05-G07/A02-P01 | NOT TESTED |
| مطابقة حقل مرجع الدفع مع DDL واستعلام السجلات المؤهلة | A05-G08 | NOT TESTED |
| رفض نقل غير موثوق عبر fake transport/بيئة TLS محلية دون مزود حي | A05-G09 | NOT TESTED |
| minor units/rounding، timeout/unknown، نتيجة موحدة ورفض تأكيد غير مطابق | A05-G04/G05/G03/D06 | NOT TESTED |
| فصل payment reconciliation عن fulfillment reconciliation | A05-P01/P04 | NOT IMPLEMENTED/NOT TESTED |
| عرض حالات الانتظار والعودة والفشل ar/en/RTL ومقاسات الأجهزة | A04/A08/A09 | VISUAL_NOT_TESTED |
[الدليل](../10-integrations/topup-provider-source-scan.md). لا اتصال مالي حي.

## A05-N12 — قبول مقترح لإكمال Gateway (غير منفذ)
| الحالة | المرجع | النتيجة |
|---|---|---|
| mapping عملة الدفع المستقلة عن معرف البوابة ومطابقة DDL/عقد المزود | A05-G10 | NOT TESTED |
| مبلغ كسري وتحويل minor units ودقة عملات مختلفة | A05-G04 | NOT TESTED |
| response fake ناقص/فارغ/غير مطابق ونتائج pending/failed/unknown | A05-G03/D06 | NOT TESTED |
| مراجعة timeout لكل بوابة ومصدر التأكيد والمرجع والحالة وعدم تكرار الأثر | A05-G05/D06/A02-P01 | NOT TESTED |
| فصل تأكيد الدفع عن تنفيذ المورد وreconciliation المستقل | A05-P01/P04 | NOT IMPLEMENTED/NOT TESTED |
| توافق واجهات الدفع والرسائل والعودة ar/en/RTL ومقاسات الأجهزة | A04/A08/A09 | VISUAL_NOT_TESTED |
[الدليل](../10-integrations/topup-provider-source-scan.md). لا اتصال مالي حي ولا قبول A06.

## A05-N13 — قبول مقترح لخدمات السحب
| الحالة | المرجع | النتيجة |
|---|---|---|
| مطابقة Payout DTO/DDL وinformation والعملة/وحدات المبلغ والسجلات القديمة | A05-W01/A05-G04 | NOT TESTED |
| fake Razorpay: contact جديد/قائم/فشل ونتيجة موحدة | A05-W02 | NOT TESTED |
| fake payout: accepted/pending/settled/failed/unknown، تكرار وتأخر الرد ومصالحة الرصيد | A05-W03/D06/A02-P01 | NOT TESTED |
| مطابقة admin/user/API وحفظ المرجع واستعلام الحالة، worker/reconcile | A06/A13 | NOT TESTED |
| عرض حالات السحب والفشل والانتظار في ar/en/RTL والأجهزة | A08/A09 | VISUAL_NOT_TESTED |
[الدليل](../10-integrations/topup-provider-source-scan.md). لا تنفيذ سحب أو اتصال مالي حي.

## A05-N14 — قبول وظيفي للنماذج (غير منفذ)
| الحالة | النطاق | النتيجة |
|---|---|---|
| ActivityLog polymorphic، Admin role/presence/profile/serialization والإشعارات | A07/A11 | NOT TESTED |
| BasicControl cache hit/miss وتعديل الإعداد وmetaKeywords وrestart | A09/A13 | NOT TESTED |
| Blog category/detail eager load، ar/en fallback، إدارة التصنيف وslug/SEO والبحث | A09/A12 | NOT TESTED |
| Content single/multiple/media/locale create/edit/delete والعرض | A08/A09 | NOT TESTED/VISUAL_NOT_TESTED |
| Card/Category/Service/Code scopes/events/soft delete/discount/campaign/stock | A02/A03/A10 | NOT TESTED؛ اختبارات الوحدات السابقة لا تكرر |
[عقود النماذج](../04-modules/models/core-admin-content-catalog.md). لا تشغيل.

## A05-N15 — قبول مقترح لعقود النماذج
| الحالة | النطاق | النتيجة |
|---|---|---|
| ContentDetails locale/fallback وعلاقة الرأس وCRUD single/multiple | A09/A12 | NOT TESTED |
| Coupon أهلية كل parent وخصم ثابت/نسبي/استبدال وحدود الوقت؛ Currency دقة وسعر غير صالح | A06/A10 | NOT TESTED |
| Deposit مرجع متزامن وprune وحالة/علاقة غائبة؛ Gateway shape وتصنيف وحدود مالية | A06/A12/A13 | NOT TESTED |
| FileStorage تبديل وrollback وقراءة قديمة واستمرار config | A09/A13 | NOT TESTED |
| الإشعار/device token وملكية الأدوار وعزلها وJSON والتاريخ | A07/A11/A12 | NOT TESTED |
| Kyc نموذج نشط/معدل وحماية المستندات؛ Language default/status/locale/RTL | A07/A09 | NOT TESTED |
| صيانة سجل غائب وفشل حفظ وتفعيل/تعطيل، menu cache بعد تبديل الثيم | A05-M01/A03-W04/A13 | NOT TESTED |
| العرض ar/en/RTL والثيمان والهاتف/اللوحي/سطح المكتب | A08/A09 | VISUAL_NOT_TESTED |
[العقود](../04-modules/models/content-finance-settings-notifications.md). لا تشغيل.

## A05-N16 — قبول مقترح لعقود النماذج
| الحالة | النطاق | النتيجة |
|---|---|---|
| SMS fake: إعداد غائب/متعدد، شكل الطلب وفشل النقل وحماية الاعتمادات | A09/A11/A13 | NOT TESTED |
| قالب لكل لغة وجمهور ونوع مالك، قناة معطلة، مفاتيح ناقصة | A05-M02/A07/A11 | NOT TESTED |
| مرجع الطلب والتزامن وملكية التفاصيل وserialization | A04/A06/A12 | NOT TESTED |
| Page SEO null/array وaccessor واللغات والأقسام والروابط | A05-M03/A08/A09/A12 | NOT TESTED |
| حالة سحب مجهولة وشعار/علاقة مفقودة، fake contact جديد/قائم وفشل | A05-M04/A05-W02/A06 | NOT TESTED |
| تقييم الأنواع والعدادات، دور مرتبط/مفقود/معطل وتفويض access | A05-M05/A07/A08/A10 | NOT TESTED |
| عرض ar/en/RTL والثيمات والأجهزة للنماذج ذات الواجهة | A08/A09 | VISUAL_NOT_TESTED |
[العقود](../04-modules/models/order-page-notification-payout-role.md). لا تشغيل.

## A05-N17 — قبول مقترح لعقود النماذج
| الحالة | النطاق | النتيجة |
|---|---|---|
| إعلان وحالاته وحقول اعتماد الحساب: serialization وعزل الأدوار | A05-M06/A07/A12 | NOT TESTED |
| تصنيف بلغتين وfallback ونماذج مواصفات وتعداد | A05-M07/A08/A09 | NOT TESTED |
| عرض ومحادثة لطرفين وإدارة وغياب عرض وتاريخ محلي | A07/A11/A12 | NOT TESTED |
| علاقات الدفع وتحرير الرصيد بشكل ذري ومصالحة | A05-M08/S01/A06 | NOT TESTED |
| اشتراك مكرر وSMS fake ومصدر إعداد | A10/A11/A13 | NOT TESTED |
| تذكرة بلا رسالة، مرفقات API متعددة وملكية ورفع فاشل | A05-M09/M10/A07/A11 | NOT TESTED |
| مرجع الحركة والتزامن ووصف المعاملات ar/en | A06/A09/A12 | NOT TESTED |
| عرض الحالات والثيمات واللغات والأجهزة | A08/A09 | VISUAL_NOT_TESTED |
[العقود](../04-modules/models/marketplace-support-transactions.md). لا تشغيل.

## A05-N18 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| User serialization/soft delete/restore/ملكية/رموز وهمية/cache | A05-M11/A07/A12/A13 | NOT TESTED |
| User avatar وpresence وتعدد العلاقات واللغة | A08/A09/A11 | NOT TESTED/VISUAL_NOT_TESTED |
| KYC قالب/مستند وهمي/صلاحيات وحالات وكاش | A07/A09/A12 | NOT TESTED |
| login/tracking موقع غائب وبيانات وهمية وتقليل الاحتفاظ | Q06/A05-S01/A07/A13 | NOT TESTED |
| علاقات Fund/TopUpSell وتحميلها عند الاستعمال | A05-M08/A06/A12 | NOT TESTED |
| fake broadcast: تفويض القناة وpayload وأدوار وإعادة تحميل وفشل النقل | A05-M12/A07/A11/A13 | NOT TESTED |
[العقود](../04-modules/models/user-identity-broadcast.md). لا تشغيل.

## A05-N19 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| CSV خام/رأس خاطئ/صف ناقص/مكرر/فشل جزئي وأكواد وهمية | A03-S04/M02-I04 | NOT TESTED |
| تقرير أسعار وخصم وعملة وحالة وتوافق schema والعينات | A03-S05 | NOT TESTED |
| CSV UTF-8 وأصفار وقيم نصية/تحييد صيغ وملكية التصدير | A05-M13/A07/A12 | NOT TESTED |
| slug حالة الأحرف والاستثناء والتصادم والروابط | A05-M14/A09 | NOT TESTED |
| phone length/code/type/normalization ورسائل ar/en | A05-M15/A07/A09 | NOT TESTED |
| SQL projection/default/eager load/aggregate والحفظ والعداد | A05-M16/A02/A03/A12 | NOT TESTED |
| validation/old input/redaction واستجابات الخطأ HTML/JSON | A07/A12/A13 | NOT TESTED |
| صفحات رفع/تصدير/تحقق ورسائل RTL والثيمات | A08/A09 | VISUAL_NOT_TESTED |
[العقود](../04-modules/controllers/import-export-validation-scopes.md). لا تشغيل.

## A05-N20 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| fake mail/queue: sender/subject/recipient/locale/fallback/failure | A11/A13 | NOT TESTED |
| HTML template/placeholder/UTF-8/lang/dir وأمان البيانات | A05-M17/A07/A09 | NOT TESTED/VISUAL_NOT_TESTED |
| TestMail payload وsendTestMail enabled/disabled وtransport fake | A05-M18/A11 | NOT TESTED |
| JSON override وPHP group وnamespace delegation وDB outage وهمي | A09/A12/A13 | NOT TESTED |
| إدارة اللغة وcache وrestart والـplaceholders والثيمات | A09/A13 | NOT TESTED/VISUAL_NOT_TESTED |
[العقود](../04-modules/controllers/mail-localization-loader.md). لا تشغيل.

## A05-N21 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| عزل guards/brokers واستعادة حسابات وهمية | A05-M19/A07/A12 | NOT TESTED |
| session/cookie/CSRF/restart/replicas/cache locks | A05-M20/A13 | NOT TESTED |
| bearer/SPA/revoke/expiry/abilities/CORS | A05-M21/A07 | NOT TESTED |
| hash verify/rehash/latency | A07/A13 | NOT TESTED |
| DB strict/precision/constraints/UTF8/TLS policy | A05-M22/A12/A13 | NOT TESTED |
| fake storage/public-private/driver change/failure/restart | A05-M23/A11/A13 | NOT TESTED |
| fake log redaction/rotation/failure | A05-M24/A13 | NOT TESTED |
| fake broadcast/ownership/transport failure | A05-M12/A11 | NOT TESTED |
| الواجهات المتأثرة واللغات والثيمات | A08/A09 | VISUAL_NOT_TESTED |
[العقود](../09-settings/infrastructure-config-contracts.md). لا تشغيل.

## A05-N22 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| fake SMS/manual/Infobip config precedence/timeout/rejection | A05-M25/SMS01/02 | NOT TESTED |
| fake mail/transport map/failover/config rollback/restart | A05-M26/M27 | NOT TESTED |
| fake Firebase foreground/background/device ownership/credential failure | A05-M28/M02 | NOT TESTED |
| fake OAuth flags/callback/account state/restart وreCAPTCHA | A05-M29/D06 | NOT TESTED |
| fake Azure availability/placeholder/locale/DB overrides | A09/A05-L01 | NOT TESTED |
| Unicode/langCode/country picker والواجهات RTL/LTR | A05-M30/A08/A09 | VISUAL_NOT_TESTED |
[العقود](../09-settings/notification-localization-config-contracts.md). لا تشغيل.

## A05-N23 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| content single/multiple لكل schema/validation/preview/locale/rollback | A05-M31/M32/A09/A12 | NOT TESTED |
| country/phone prefix/flag/shared dialing code وdate/time/locale | A05-M15/A09 | NOT TESTED |
| fake DataTables query/filters/search/escaping/fields/latency | A05-M33/M11/A13 | NOT TESTED |
| fake storage breadcrumb create/update/GD MIME/encoding/resize | A05-M34/M35/A03-C02 | NOT TESTED |
| Purify rich-text/structured/non-HTML/placeholder وrenderer | A05-M36/M17/A07 | NOT TESTED |
| theme/preview/compiled views وRTL/LTR وأحجام العرض | A08/A09/A13 | VISUAL_NOT_TESTED |
[العقود](../09-settings/content-presentation-config-contracts.md). لا تشغيل.

## A05-N24 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| fake payout: أنواع التحويل وvalidation/meta/رفض | A05-M37/W02/W03 | NOT TESTED |
| withdrawal day/timezone/boundaries/config cache/restart | A05-M38/A06/A13 | NOT TESTED |
| demo middleware/route coverage وPHP version/extensions/permissions | A05-M39/A07/A13 | NOT TESTED |
| test.php config load وheaders/CSRF ومطابقة العبارات | D02/A09/A13 | NOT TESTED |
| واجهات السحب والإدارة ar/en والثيمين | A08/A09 | VISUAL_NOT_TESTED |
[العقود](../09-settings/payout-demo-install-config-contracts.md). لا تشغيل.

## A05-N25 — قبول مقترح
| الحالة | النطاق | النتيجة |
|---|---|---|
| migration vs dump vs isolated schema/constraints/rollback | A12/A13 | NOT TESTED |
| fake account uniqueness/roles/brokers/token lifecycle/balance precision | A05-M40/M19/M21/A06/A07 | NOT TESTED |
| fake storage schema/parameters and config restore | A05-M41/M23 | NOT TESTED |
| language uniqueness/default/transaction/locale | A05-M42/A09 | NOT TESTED |
| ticket/message/attachment FK/index/ownership/deletion | A05-M43/A11/A12 | NOT TESTED |
| queue failed payload/retention/redaction وواجهات الهوية والدعم | A13/A08/A09 | NOT TESTED/VISUAL_NOT_TESTED |

## A05-N30 — حالات قبول الفرق المرصود (غير منفذة)
| ID | الحالة | النتيجة |
|---|---|---|
| TEST:observed-mobile-product-cards | 360/768/1440 × ar/en × light/dark، rail وfocus/overflow/cascade، 0/1/2/4/5+ عناصر وdots/swipe والأسعار | VISUAL_NOT_TESTED |
| TEST:observed-user-table-utf8 | unit test موجود؛ endpoint list ببيانات اصطناعية UTF-8، pagination/filter/permission وJSON error/spinner/alert ar/en | NOT_TESTED |
| TEST:observed-identity-startup | volume وbackup و4 migrations، فقدان مجلد identity بعد تسجيل migration، فشل file/DB، restore DB+asset/cache | NOT_TESTED |

[الدليل](../14-audit/SOURCE-DELTA.md). TEST:catalog-campaign يبقى PENDING ويضاف له دليل carousel؛ لا عد مزدوج أو إثبات نجاح.

## A06-N01 — التمويل والمحفظة (غير منفذة)
| ID | حالة القبول | النتيجة |
|---|---|---|
| TEST:finance-funding-units | fake rate/fees/limits 2/8، quote/submit، مطابقة WEB/API وحقول DDL | NOT_TESTED |
| TEST:finance-wallet-ledger-reconcile | funding/wallet/external purchase، balance/transaction/order reconciliation، rollback/retry | NOT_TESTED |
| TEST:finance-funding-ui-precision | daybreak/nightfall × ar/en × 360/768/1440، decimal/validation/loading/error/modal focus | VISUAL_NOT_TESTED |
[الدليل](../07-scenarios/business/wallet-funding-ledger.md).
## A06-N02a — NOT_RUN (static plan)
- TEST:finance-admin-adjustment-atomicity — إضافة/خصم/عملية غير معروفة/نقص رصيد، انقطاع بين الكتابات وتزامن، مطابقة الرصيد والإيداع والسجل والمرجع/الصلاحية، إعلام واحد.
- TEST:finance-market-release-once — قفل منتهي، حد الوقت، release مرة واحدة، concurrent/retry/failure/علاقة غائبة، مطابقة seller_amount والسجل والإشعار.
- TEST:finance-ledger-reader-consistency — مقارنة Admin global/per-user وWEB وAPI list/search/dashboard بعينات اصطناعية، type/reference/amount/sign/date/locale/pagination/empty/error، عزل التجميع وar/en × daybreak/nightfall × 360/768/1440. لا اختبار مرئي أو وظيفي منفذ.
## A06-N02b — NOT_RUN
- TEST:finance-payout-quote-unit-consistency — fake currencies، 2/8 precision، rate غير صالح ومتغير، fee/limits، مقارنة quote/confirm/ledger/adapter.
- TEST:finance-payout-state-reconciliation — WEB/API generic/Paystack/Flutterwave وadmin approve/reject/fake response pending/success/error/retry، حراس حالة وملكية ونتيجة debit/refund ذرية، عقد الإشعار.
- TEST:finance-payout-privacy-ui — serialization allowlist بدون أسرار، form/validation/upload/empty/error، ar/en × daybreak/nightfall × 360/768/1440، admin filters ومقامات العرض. لا تشغيل.
- TEST:finance-order-refund-consistency — Card/TopUp، original wallet/external، إتمام/إلغاء/فشل وتزامن، إثبات رصيد وledger ومخزون وتسوية رسوم حسب سياسة معتمدة.
## A06-N02c — NOT_RUN
- TEST:finance-market-checkout-contract — WEB/API، offer vs listed price، balance مساوي/أقل/أكبر، fake external completion، انتهاء/إعادة حجز، ledger وseller release، فشل وتزامن وownership، عمولة وDDL.
- TEST:finance-payout-history-contract — list/search API تطابق name/image/amount/status وpagination وempty/error، مرفقات وهمية، index/gateway daybreak/nightfall ar/en × 360/768/1440، accessibility/RTL/validation وAJAX fake. لا تشغيل.
## A06-N02d — NOT_RUN
- TEST:finance-dashboard-metric-contract — معاملات اصطناعية signed/externally paid/wallet/refund، سنة سابقة والشهر الحالي والسابق وحد اليوم/timezone، zero/empty، مطابقة total/daily/count مع تعريف المقاييس.
- TEST:finance-market-hold-transition — pending/held/released، إعادة الطلب وتزامن worker، حراس وصلاحية ومطابقة ledger/رصيد، filterStatus ومقامات التقرير. لا تنفيذ.
## A06-N02e — NOT_RUN
- TEST:finance-ledger-relation-cardinality — synthetic Payout debit/refund وDeposit وUser متعدد الحركات؛ مقارنة morphOne/hasOne/accessor/eager load/relationship pagination/collection، مرجع وsign وamount، توثيق العقد الصحيح للتقارير. لا تشغيل.
## A06-N02f — NOT_RUN
- TEST:finance-base-currency-settings-contract — fake database with existing balance/ledger/quotes/pending payout/market lock؛ تغيير symbol فقط أو base currency وفق policy، رفض precision والمدد غير الصالحة، وحدات minutes/days، اتساق العرض والتاريخ والتدقيق/cache، اختبار معزول لا تشغيل إنتاج.
## A06-N02g — NOT_RUN
- TEST:finance-shared-transport-contract — fake transport only، TLS hostname/trust policy، bounded connection/request، redirects policy، status/malformed response/network failure، تصنيف unknown/reconciliation وعدم تكرار الحركة، دون مفاتيح أو اتصال مزود حقيقي.
## A06-N02h — NOT_RUN / extension to existing cases
- S06/Q04: fixture إيداع status0 قديم وحديث، رد خارجي متأخر/غير معروف، pruning dry-run، اتساق المرجع والسجل، والتحقق من عقد Order؛ لا حذف حي.
- A03-S04/S05: fixture import خام وتقرير export منسق؛ تحقق كل صف والخصم والحالة، ومنع خلط الصيغ. لا تنفيذ.
## A06-N03a — NOT_RUN
- TEST:finance-gateway-dispatch-contract — fake Deposit/Gateway configs، manual/automatic، WEB/API، layout/redirect/error/view/result contract، ownership/guard/state/active mode، currency/fee bounds، no real credentials، route:list/RTL/device acceptance مؤجلة.
- TEST:finance-gateway-first-adapters-contract — 7 adapters مع fake SDK/HTTP، نجاح/رفض/pending/unknown/late/repeated، تطابق المرجع والمبلغ والعملة والبيئة، ledger once، bKash refund منفصل، card scope/privacy/PCI وcrypto precision، لا اتصال أو بطاقات حقيقية.
## A06-N03b — NOT_RUN
- TEST:finance-gateway-second-adapters-contract — synthetic SDK/HTTP responses، CinetPay/Coinbase Commerce/CoinGate/eCitizen/FastPay، رد موحد ومصالحة pending/late/unknown/repeated، بيانات خادمية منفصلة، تطابق مرجع/عملة/مبلغ/بيئة وledger once، لا مزود فعلي.
- TEST:finance-coinpayments-attempt-contract — fake fiat/crypto checkout، إعادة عرض محاولة قائمة، precision/expiry/over-underpayment policy، نقل موثوق وصلاحيات منفصلة، مرجع دائم وإتمام واحد، no actual wallet/transfer.
## A06-N03c — NOT_RUN
- TEST:finance-gateway-third-adapters-contract — mock transport/SDK لسبعة موصلات، test/live configuration، pending/unknown/late/repeated وmalformed response، minor units، مرجع/مبلغ/عملة/حالة نهائية، ledger once، إعدادات مملوكة؛ دون أسرار أو مزود فعلي.
- TEST:finance-gateway-widget-route-contract — isolated route:list ثم WEB/mobile fixtures لـFlutterwave/Khalti/Mercado؛ SDK mocked، route names/response/view data، cancel/retry/RTL/mobile/desktop؛ لا دفع حي.
## A06-N03d — NOT_RUN
- TEST:finance-gateway-fourth-adapters-contract — mock SDK/HTTP، سبعة موصلات، test/live/units/rounding، حقول Deposit، pending/failed/paid/unknown وrefundable state، مرجع دائم وتطابق مالي وledger once، WEB/mobile SDK mocked.
- TEST:finance-gateway-reconciliation-contract — synthetic MyPay/NOWPayments/Mollie attempts، session expiry، حجم دفعات محدود، مرجع دائم وcallback مملوك، retry/late/repeated/timeout ومصالحة آمنة، no live transfers/refunds.
## A06-N03e — NOT_RUN
- TEST:finance-gateway-fifth-adapters-contract — mock SDK/HTTP للبوابات الخمس، تطابق checkout/merchant/local reference/currency/amount/state/environment، رفض رد ناقص/غير مؤكد، late/repeat/unknown وledger once؛ WEB/mobile widgets mocked؛ لا دفع حي.
- TEST:finance-legacy-payment-runtime-contract — isolated php lint/autoload/Composer compatibility وfake transport لـPaystack/PayTM/helper/checksum، نتائج نوعية موحدة وأخطاء آمنة، مراجعة عدم استدعاء refund فعليًا وعدم إرسال بيانات اعتماد.
## A06-N03f — NOT_RUN
- TEST:finance-gateway-sixth-adapters-contract — mocked SDK/HTTP لسبعة موصلات، environment/merchant/attempt/currency/units/amount/state، رد ناقص/unknown/pending/failed/late/repeated، ledger once، WEB/mobile/hosted widgets mocked؛ لا اتصال فعلي.
- TEST:finance-checkout-finality-contract — synthetic Razorpay/Stripe/SHKeeper/ToyyibPay attempts، بدء واعتماد وتحصيل نهائي مستقل، سياسة زيادة/نقص وفشل، مرجع دائم ومصالحة بعد انقطاع الجلسة، حراسة transitions/ledger once؛ لا بيانات اعتماد أو دفع حقيقي.
## A06-N03g — NOT_RUN
- TEST:finance-final-gateway-contract — fake HTTP/SDK، بيئة ومرجع ومبلغ وعملة وتوقيع وحالة نهائية، رفض رد غير موثوق/ناقص، replay/late، hosted/WEB/mobile؛ لا دفع حي.
- TEST:finance-payout-adapter-contract — fake SDK/transport لجميع السبعة، مستلم وهمي، DTO/decimal وبيئة ونتيجة typed، unknown/pending/final ورفض/timeout، مرجع دائم؛ لا تحويل حي.
- TEST:finance-payout-ledger-reconciliation — fixture خصم واحد/ledger، انتقالات معتمدة، callback موثوق، تكرار/تأخير وترتيب متغير وفشل، رد رصيد مرة واحدة ومصالحة؛ لا DB إنتاج.
## A07-N01 — NOT_RUN
- TEST:security-role-policy — fixtures أدوار صريحة/فارغة/معطلة/مفقودة، مجال مسموح وممنوع، تطابق التفويض الخادمي مع الواجهة، فصل web/admin/API، منع توسعة غير مفوضة، لا إنتاج.
- TEST:security-staff-lifecycle — إنشاء/تعديل/تعطيل/حذف الدور، بريد فريد ودور نشط مسموح، كلمة مرور، جلسة قديمة/جديدة وتبديل الهوية بتفويض وتدقيق، أخطاء 422/redirect، ar/en و360/768/1440 للقوالب الأربعة؛ لا حساب حقيقي.
## A07-N02a — NOT_RUN
- TEST:security-web-auth-contract — fixtures guest/active/disabled، registration flag، email/username/phone، captcha mock، lockout/remember/session regeneration، UserLogin وjob/event fake، عدم إعادة عرض أسرار، ar/en و3 viewport للقوالب، لا حساب أو رسالة حقيقية.
- TEST:security-password-recovery-contract — fake mail وisolated DB، broker/user/admin منفصل، رمز صالح/منتهي/مستهلك/غير صحيح، تغيير كلمة المرور وإبطال الجلسة والسياسة، رسائل لا تكشف وجود الحساب، لا رمز أو بيانات حقيقية.
## A07-N02b — NOT_RUN
- TEST:security-api-auth-contract — fixtures registration enabled/disabled، strong password، token issue/expiry/revoke/abilities، recovery scoped/expired/consumed، status/error projection، no live account.
- TEST:security-verification-factor-contract — fake clock وNotify/TOTP، channel isolation/expiry/cooldown، disabled/verified states، secret rotation وQR محلي دون اتصال، عدم تسريب بيانات الإعداد، WEB/API وar/en/viewport.
- TEST:security-social-identity-contract — fake OAuth driver، provider enabled/disabled، account collision/identity uniqueness، status/2FA/registration policy، fake config persistence/rollback، no actual credentials.
## A07-N03a — NOT_RUN
- TEST:security-kyc-state-contract — fixtures أنواع مفعلة/معطلة وmandatory، آخر طلب وحالات pending/approved/rejected وduplicates؛ WEB/API consistency، منع انتقال غير مفوض، fake notifications/cache، atomic save.
- TEST:security-kyc-document-privacy — fake storage بملفات اصطناعية، owner/authorized reviewer/other/guest، رفض وaudit/retention/rotation، فشل الرفع/الحفظ، منع إرسال بيانات خارجية.
- TEST:security-kyc-ui-contract — dynamic schema/types، empty/search/date/status، add/edit/decision/filter، route:list، ar/en و360/768/1440 لكل قالب مثبت؛ لا بيانات شخصية أو اختبار حي.
## A07-N03b — NOT_RUN
- TEST:security-middleware-contract — isolated routes وfake edge/clock/cache؛ auth/guest/demo/maintenance/module/CSRF/signed/cookie/locale/preview، رفض آمن عند فشل الحارس، تحقق عدم تحويل payload قبل signature، no live calls.
- TEST:security-account-management-contract — owner/other/admin role fixtures، profile/contact/image/password/status/verification/impersonation؛ validation/reauth/audit/session revocation وar/en/viewport.
- TEST:security-account-deletion-contract — fake queue/storage/DB، ID serialization، rollback/failure/retention financial records، duplicate jobs/FCM؛ لا بيانات حقيقية.
- TEST:security-api-credential-contract — fake keys، first view/rotate/revoke/derived tokens، projection وعدم تسجيل أو عرض خارج المالك؛ لا مفاتيح حية.
## A07-N03c1 — NOT_RUN
- TEST:security-checkout-ownership — fixtures guest/owner/other/disabled/unverified، WEB/API، cart/session switch، module flags، نوع الطلب/حالة الدفع، fake wallet/gateway، لا دفع فعلي.
- TEST:security-financial-attempt-ownership — isolated DB وfake gateway/clock، principal/attempt binding، signed scoped link إن اعتمد، callbacks verified/rejected/repeated، حالة الإيداع والسحب ومطابقة الأثر المالي، عدم عرض بيانات شخصية.
- TEST:security-financial-history-isolation — fixtures متعددة المالكين والأدوار، كافة search/filter/status/pagination والعلاقات، projection للأكواد/المرفقات/المؤشرات؛ لا بيانات حقيقية، لا اختبار حي.
## A07-N03c2 — NOT_RUN
- TEST:security-marketplace-ownership — synthetic seller/buyer/other/guest/reviewer، listing/edit/delete/media/SEO، offer transitions/chat/payment lock، fake settlement، منع تغير المالك وتكرار الأثر.
- TEST:security-card-stock-custody — synthetic vouchers فقط، service scope، import/export authorization، atomic allocation and retries، shortage/duplicate/reconciliation، no real codes.
- TEST:security-order-admin-authorization — isolated roles وorder types/states/paid flag، complete/cancel/codeSend/hold، audit and fake ledger/notify؛ no real orders.
- TEST:security-provider-principal-boundary — fake client tokens and provider identities، scope/status/revocation، signed fake responses/amount/reference/idempotency، no external requests.
## A07-N04a — NOT_RUN
- TEST:security-support-ticket-ownership — synthetic owner/other/guest/support/admin، list/view/reply/close/download وfile fixtures، state/atomicity/rollback؛ no real files.
- TEST:security-notification-isolation — overlapping user/admin IDs وfake device tokens/templates، read/readAll/settings/opt-out/recipient، no real pushes.
- TEST:security-broadcast-privacy — fake Pusher/FCM broadcaster، authorized member/other/admin، minimal payload/subscribe/auth/revoke، no external calls.
- TEST:security-tracking-minimization — fake location null/error وsynthetic IP، association/retention/authorization/redaction، no external request.
## A07-N04b — NOT_RUN
- TEST:security-notification-ui-contract — ar/en، daybreak/nightfall/admin/partial light عند ثبوت المستهلك، 360/768/1440، mock axios/events، owner/other ورفض الخادم، loading/empty/error/read/clear/chat/download/opt-out، لا اتصال حي.
- TEST:security-connection-config-custody — fake env/config/cache/files، roles/rotation/rollback/public projection، no real secrets or provider calls.
- TEST:security-activity-log-privacy — synthetic location/IP/device/remarks، roles/filter/search/escaped output/redaction/retention، no real logs.

## A07-N05 — قرار قبول الاختبارات
تظل اختبارات security-* الثمانية والعشرون في test-plan-01 بحالة PENDING، وجميع حالات الدفعات N01..N04b NOT_RUN. ترتيب القبول المقترح: أولًا سياسة الدور والجلسة والملكية وإبطال الاعتماد وحماية مستندات الهوية؛ ثم التسويات والمخزون والدعم والبث والاحتفاظ؛ ثم المصفوفة البصرية واللغة والأجهزة. لا تغيير لحالات الاختبار؛ الربط التفصيلي في [مراجعة القبول](../11-security/PERMISSIONS.md).

## A08-N02 — NOT_RUN
- TEST:ui-theme-navigation-contract — fixtures dark/light، preview/normal، daybreak/nightfall وقيمة قديمة/فارغة، admin auto/appearance، role/module flags، ar/en × 360/768/1440؛ verify logo/menu/footer/routes/active state/locale/currency/sidebar/dropdown/keyboard focus, fake cache and two sessions.
- TEST:ui-dashboard-appearance-contract — fake authenticated users، enum validation/JSON/error/reload، mobile/desktop triggers وEscape/outside click/focus/aria، pending/failed request؛ no live account.
- TEST:ui-shared-asset-order — fake network/local browser، jQuery double loading وplugin init/stack order، missing CSS/JS/RTL cascade، no external calls.

## A08-N03 — NOT_RUN
- TEST:ui-dashboard-local-interactions — synthetic DOM فيه/بلا toggle-btn/moon/sun/preloader، storage denied/empty/0/1، click/keyboard/focus/aria، sidebar 1199/1200، RTL/LTR، لا حساب حي.
- TEST:ui-dashboard-chart-single-instance — mock ApexCharts/HTTP وfixture order counts، assert instance واحد وTopUp/Card actual mock data ووحدات order count، loading/empty/failure/locale، no production.
- TEST:ui-dashboard-plugin-locale-cascade — local mock libraries وoptions/flags آمنة، select2/modal/datepicker/Owl/Swiper، 0/1/many، ar/en و360/375/576/768/992/1199/1200/1440، font offline/fallback وmixed text/overflow، no CDN.

## A08-N05a — اختبارات الإدارة المخططة
- TEST:ui-admin-route-response-contract — PENDING/NOT_RUN: تحقق route/prefix/guard وHTML/JSON/204/redirect/403/404/422، وفشل DB والجدول والأدوار. [العقود](../05-pages/admin-route-view-map.md).
- TEST:ui-admin-staff-utf8-json — PENDING/NOT_RUN: أسماء مصطنعة عربية ولاتينية متعددة البايت وفارغة ومع صورة/بدونها، escaping وJSON وDataTables failure/retry؛ لا حسابات حقيقية.
- TEST:ui-admin-profile-notification-scope — PENDING/NOT_RUN: حفظ profile/password والقنوات0/1 وempty/invalid id، عزل صلاحية القوالب العامة وآثار الحفظ الجزئي والتحقق الخادمي.
مصفوفة108 تركيبات عرض في مرجع الدفعة، VISUAL_NOT_TESTED. تجربة Python معزولة على أول بايت من «إلياس/محمد/Émile» أعطت UnicodeDecodeError في UTF-8 strict، وAlice صالح؛ هذا إثبات خاصية بايتات فقط، ليس اختبار PHP أو Laravel أو endpoint. PHP غير متاح. بوابة validate_docs.py تخص سلامة التوثيق فقط.

## A08-N05b1 — إعدادات لوحة التحكم (NOT_RUN)
- TEST:ui-admin-control-panel-save-consistency — PENDING: validation/empty/id/method/guard وCSRF، حفظ ثم إعادة قراءة DB/config، فشل file/DB والـcache/restart بعينات مصطنعة؛ لا إنتاج.
- TEST:ui-admin-control-panel-preview-locale — PENDING: 12 VIEW رئيسية ×default/dark ×ar/en ×360/768/1440 =144 تركيبة عرض مخططة، والـsidebar داخل الصفحات؛ صورة/امتداد/حجم/preview، focus/ID/label/overflow، empty/error/success والرسائل.
- TEST:ui-admin-control-panel-transport-isolation — PENDING: مطابقة SES fields→env وS3 defaults وcase Pusher وmissing env key، حفظ مزود غير نشط وتدوير cache بعقود fake؛ لا SMTP أو تخزين/بث خارجي.
[العقود](../05-pages/admin-control-panel-map.md) و[الحقول والأثر](../09-settings/control-panel-writers.md). validator Python فحص توثيق فقط؛ لا تحويل هذه الخطط إلى VERIFIED_TEST.

## A08-N05b2 — إعدادات القوالب والإضافات واللغة (NOT_RUN)
- TEST:ui-admin-template-identity-language — PENDING: قوالب متعددة فيلغة واحدة وجمهورين، ترتيب/نقص اللغات، target ID وtemplate_key/notify_for، حفظ قناة مع بقاء الأخرى، rich/plain/short_keys، validation والفشل والعودة.
- TEST:ui-admin-sms-manual-pair-validation — PENDING: غياب/null/empty/اختلاف أطوال كلزوج، مفاتيح مكررة، تحويلJSON، provider allowlist/failure وconfig restart؛ transport fake فقط.
- TEST:ui-admin-captcha-setting-roundtrip — PENDING: read→UI→checked/unchecked→writer→server لكلadmin/customer login/register، validation وcache، JSON success:false وnetwork failure؛ لا CAPTCHA حقيقي.
- TEST:ui-admin-language-catalog-workflow — PENDING: core/default/link constraints، duplicate/rename/flag failure، keyword base64UTF8/placeholder/markup، import/overwrite/delete fallback، sessions/cache/DB rollback بعينات مصطنعة.
- TEST:ui-admin-translation-preview-publish — PENDING: configured/missing/unsupported/en، single preview بلاحفظ ثمsave، bulk snapshot conflict وعدم نشرpartial، Azure fake بلا تكلفة.
[العقود](../05-pages/admin-notification-language-map.md) و[الرحلات](../07-scenarios/admin-notification-language-settings.md). 288 تركيبة عرض مخططة لا تختزل حالاتالمزودينواللغاتوالأدوار؛ VISUAL_NOT_TESTED. validator الوثائق فقط منفذ، لاPHP/DB/browser/HTTP أو رسالة/ترجمة خارجية.

## A08-N05c1 — الدعم وطرق الدفع و CMS (NOT_RUN)
- TEST:admin-route-registration-precedence — PENDING: overlap تسجيل GET/MATCH و name/guard مع route cache ،وحل handlers غيرالمحسومة؛لااستدعاءإنتاج.
- TEST:admin-ticket-reply-failure-consistency — PENDING: role/status/owner و message/attachments ،فشل DB/file/notifications قبلوبعد commit ،وعدمإرسالردمكرر؛قنوات fake.
- TEST:admin-gateway-schema-roundtrip — PENDING: automatic/manual scopes ،تغيير test/live/active ، rate/limits/fees والعملاتوأطوال fields ، validation-before-upload/failure ،حمايةاعتماداتبقيموهمية؛لادفع.
- TEST:admin-page-static-render-save — PENDING: missingtheme/lang/page ،عرض static وحفظه، slug/sections/SEO/breadcrumb ،فشلالرفع/DB وحفظ details ،رفضغيرمخول.
- TEST:admin-menu-isolation-validation — PENDING: header/footer وثيمان،تعطيلصفحةمع invalidinput ، nestedmenu/customlink وتغييرلغة/URL/حذف،تناسق cache و rollback.
- TEST:admin-content-schema-localization — PENDING: single/multiple/schema-name/id/type/language ،قيمةغائبةوصورةمشتركة،فشلالوسائط/details والحذف و publicconsumer.
[الواجهات](../05-pages/admin-support-website-map.md) و[الرحلات](../07-scenarios/admin-support-website-management.md). 192 تركيبةعرضجديدةمخططة،لا كلالحالات؛ VISUAL_NOT_TESTED. Python validator فحصتوثيق فقط،لا PHP/DB/HTTP/browser/payment/SMTP.

## A08-N05c2a — المستخدمون والسجلات والمشتركون (NOT_RUN)
- TEST:admin-customer-lifecycle-contract — PENDING: add/edit/contact/preferences/password/2FA/status ، validation وفشل upload/DB/job ،نجاح/رجوع/حذف/جلسات ببياناتوهمية وصلاحياتمختلفة.
- TEST:admin-customer-mail-target-scope — PENDING: جمهورصريحوفردصالح/مفقود/invalidid ، Mailfake وعددالمستلمينالمتوقع،منعالتوسعوالتكرار؛لاإرسال.
- TEST:admin-customer-datatable-query-utf8 — PENDING: target/observed وأسماء UTF8 و reqVal فارغ/موجود، filters0/1 و encoding ، error/retry ؛تجربة Python parsing الضيقةموثقةولا تحتسب PHP/UI PASS.
- TEST:admin-financial-review-transition — PENDING: حالة pending والهدفوالصلاحيةومنعالتكرار،فشل ledger أو notification قبل/بعدالحفظ و projection/filters/precision ، A06 ؛لابوابة/مال.
- TEST:admin-subscriber-filter-empty-boundaries — PENDING: empty/zero totals ،تواريخحديةومعطوبة، email/search/pagination/locale/role و JSONfailure.
- TEST:admin-customer-missing-payout-render — PENDING: حل handlers الثلاثة وقالب payout/أيبديلمثبت،ثم render ورجوعآمنلمعرفغيرموجود،لااستدعاءإنتاج.
[الواجهات](../05-pages/admin-customer-ledger-map.md) و[الرحلات](../07-scenarios/admin-customer-ledger-review.md). 204 تركيباتعرضمخططة؛ VISUAL_NOT_TESTED. كل PHP/DB/HTTP/browser/queue/mail والمال NOT_RUN ؛ Python validator توثيقفقط.

## A08-N05c2b1 — قبول المدونة (NOT_RUN)
- TEST:admin-blog-resource-resolution — PENDING: حل 14 إجراء resource و7 explicit؛ الأربع methods غير المحلية؛ رفض غير المخول ووسائل GET/PUT/PATCH/DELETE/ANY في fixtures معزولة.
- TEST:admin-blog-publish-localization — PENDING: Roundtrip status/breadcrumb واللغة الافتراضية/المجهولة/المعطلة وغياب التصنيف؛ فشل Blog/details والرفع، دون إنتاج.
- TEST:admin-blog-slug-roundtrip — PENDING: تطابق سياسة create/AJAX/save والـunique/الأحرف؛ رفض/Cancel/فشل شبكة وبقاء النص متسقًا، ببيانات وهمية.
- TEST:admin-blog-media-seo — PENDING: حقلا SEO المختلفان وbanner في create؛ MIME/حجم/عدم ملف/driver وpreview المظهرين وفشل رفع، دون تخزين حي.
- TEST:admin-blog-public-visibility — PENDING: status0/1 للمقال والتصنيف، ترجمة locale/fallback، direct slug/popular/sidebar وSEO drivers في light/dark؛ منع ظهور غير منشور وفق سياسة معتمدة.

[المصفوفة](../05-pages/admin-blog-map.md): 84 تركيبة مخططة VISUAL_NOT_TESTED؛ لا PHP/DB/HTTP/browser أو خدمة/إنتاج.

## A08-N05c2b2a
- TEST:admin-theme-selection-roundtrip — PENDING / NOT_RUN: اختيار الثيم ورفض القيمة غير المعتمدة، فشل الشبكة واستعادة radio، cache/session في جلستين، وسيلة HTTP والتفويض.
- TEST:admin-oauth-settings-persistence — PENDING / NOT_RUN: اعتمادات وهمية فقط، عدم إعادة كشف السر، فشل الكتابة أو مفتاح غائب، restart/cache، رفض غير المخول.
- TEST:admin-cookie-settings-roundtrip — PENDING / NOT_RUN: النص والرابط والصورة والflag، نوع/حجم الملف، فشل التخزين، consent في الثيمين واللغتين.
72 تركيبة عرض VISUAL_NOT_TESTED.

## A08-N05c2b2b
- TEST:admin-payout-method-config-roundtrip — PENDING / NOT_RUN: حفظ يدوي/آلي ببيانات وهمية، status/validation، اتساق الرسوم بعد validation error، حدود رقمية وعلاقة min/max، credentials redaction، ترتيب الطرق وعقد auto update مع fake service فقط.
- TEST:admin-payout-log-ui-contract — PENDING / NOT_RUN: فلترة الحالة والوسيلة والمرجع والتاريخ، السجل الفارغ، HTML/JSON projection، modal والقرار والتزامن وفشل الاتصال، no real payout.
- TEST:admin-tail-route-resolution — PENDING / NOT_RUN: تحقق route:list للمعالجات searchKyc/manualEdit/pending، وأسماء البحث وإعادة التحميل، منع غير المخول؛ إعادة استعمال اختبارات KYC وapp-control السابقة.
120 تركيبة عرض مخططة VISUAL_NOT_TESTED (10 صفحات؛ تشمل بعض قوالب A07/A06 السابقة، لا تضاف كنطاق فريد).

## A08-N06a
- TEST:admin-currency-crud-ui — PENDING / NOT_RUN: currency list/filter/modal/old values/sort/status/bulk/delete؛ سعر موجب ودقة/رمز/كود وتفرد وعلاقات، رفض غير المخول؛ fake DB فقط.
- TEST:admin-currency-rate-refresh-failure — PENDING / NOT_RUN: fake rate provider success/partial/error/timeout؛ لا success عند failure، حفظ آخر قيمة سليمة، unblock UI عند خطأ الشبكة، لا اتصالات أو أسعار حية.
12 تركيبة عرض لصفحة العملات VISUAL_NOT_TESTED؛ قوالب A03 السابقة ليست مقامًا جديدًا.

## A08-N06b
- TEST:admin-card-stock-selection-contract — PENDING / NOT_RUN: في fixtures محلية لأكواد غير قابلة للصرف: تحديد صف/إلغاء/تحديد الكل وتغيير صفحة/فلتر؛ تحديث حالة الرأس وعدد العناصر المحددة، لا تغيير خارج نطاق الخدمة أو الصفحة المقصودة، منع الإجراء الجماعي غير المقصود، اختبار النسخ دون عرض قيمة الكود في الإشعار. no real codes.
إعادة استعمال اختبارات catalog-admin-ui وsecurity-card-stock-custody؛ 72 تركيبة مرجعية للصفحات السابقة VISUAL_NOT_TESTED، لا مقام جديد.

## A08-N06c
- TEST:admin-order-list-detail-parity — PENDING / NOT_RUN: fixtures طلبات card/topup المدفوعة وغير المدفوعة وحالات 0/1/2/3؛ تطابق نطاق list/search/view وعدادات status، breadcrumb إلى قائمة النوع، route الإجراء حسب النوع، filter/date ونتيجة فارغة، snapshot بعد حذف الخدمة، ar/en وثيمات الإدارة؛ fake ledger/notify فقط، لا طلبات حية.
48 تركيبة عرض مرجعية سابقة، لا مقام جديد؛ إعادة استعمال اختبارات التفويض والمخزون، لا تشغيل.

## A08-N06d
- TEST:admin-coupon-validation-and-scope — PENDING / NOT_RUN: fixtures اصطناعية: create/edit title/code/discount/type/limit/start/end/unlimited/no expiry، تاريخ غير صالح أو نهاية قبل البداية، حدود الخصم، allowlist parent IDs لكل نوع، رد صريح عند غياب coupon أو type غير معروف، تطابق أهلية الطلب وواجهة الإدارة؛ لا خصم حي.
- TEST:admin-marketing-bulk-selection — PENDING / NOT_RUN: تحديد صفوف review/coupon/list وcoupon/edit للجدولين، استقلال التحديد والعد والفلترة، فشل شبكة/رد JSON، تحقق إعادة التجميع بعد تعديل مراجعات؛ لا بيانات عملاء حقيقية.
60 تركيبة عرض مخططة؛ 12 للحملة مرجعية سابقة و48 للصفحات الأربع الجديدة؛ VISUAL_NOT_TESTED. إعادة استعمال catalog-campaign وcatalog-ratings.

## A08-N06e1
- TEST:admin-market-category-language-fields — PENDING / NOT_RUN: fixtures لغات متعددة، language missing/invalid، اسم وترتيب قواعد الحقول، إزالة آخر حقل، تصادم الأسماء، حفظ صورة/فشل وrollback؛ اختبار حقول credential/specification دون بيانات حساسة.
- TEST:admin-market-post-moderation-contract — PENDING / NOT_RUN: fixtures إعلان/صورة اصطناعية، price/date/category/required dynamic fields، تحقق من ملف وإبقاء الصور السابقة عند الخطأ، انتقالات حالة/تفويض ورفض غير المخول، عرض العرض دون أثر كتابة غير متوقع؛ لا طلبات أو رسائل حية.
72 تركيبة عرض مخططة لست صفحات، VISUAL_NOT_TESTED؛ reuse security-marketplace-ownership وsecurity-broadcast-privacy؛ لا تشغيل.

## A08-N06e2
- TEST:admin-market-settlement-report-parity — PENDING / NOT_RUN: تطابق هوية seller/buyer والروابط والصورة مع طرفين وهميين، aggregate فارغ وحالات release 0/1/2 وdate range، غياب العلاقة، حل handlerين، رفض انتقال hold/unhold غير صالح وتزامن worker وهمي، صلاحية/إخفاء credential وإخراج نص آمن؛ لا مال حي.
- TEST:admin-user-activity-filter-privacy — PENDING / NOT_RUN: fixtures نشاط وهمي: search وfilterName/IP/Other منفردة ومركبة، scope and grouping، pagination/empty/error، حماية البيانات وraw HTML، تحقق عدم تفعيل listeners غير ذات الصلة؛ لا IP أو بيانات فعلية.
إعادة استعمال security-marketplace-ownership وsecurity-broadcast-privacy واختبارات التسوية القائمة للمحادثة والحارس المالي؛ 24 تركيبة عرض جديدة و12 مرجعية، VISUAL_NOT_TESTED. لا PHP/DB/HTTP/browser أو خدمات حية.

## A08-N07a
- TEST:api-registration-handler-scope-parity — PENDING / NOT_RUN: route:list محلي ومصالحة 95 تعريفًا، prefix/verbs/handler resolution والـtraits، رفض آمن للعقود غير المحلولة، مصفوفة guest/token/account verification/KYC/module والـfallback/JSON status؛ fixtures محلية فقط، لا أموال أو رسائل أو طلبات حية.
إعادة استخدام اختبارات A07/A04/A06/A03 للملكية والحماية والتسوية والخصومات؛ لا مقام عرض جديد ولا عميل مثبت.

## A08-N07b
- TEST:web-auth-generated-route-parity — PENDING / NOT_RUN: route:list مع وبدون cache في بيئة معزولة، GET/POST login وأسماء route('login')/login.submit وregister/logout، reset المخصص والمولّد والـconfirm view resolution، maintenance/guest/auth، CSRF واللغة والثيم؛ لا بريد أو حساب حي.
- TEST:web-cms-fallback-route-precedence — PENDING / NOT_RUN: fixtures slugs محجوزة وغير موجودة ومعروفة وتغييرات admin_prefix وهمية؛ تحقق ترتيب route/cache والـ404 للـCMS وfallback وAPI status/content-type، حماية module مع الحالات off، لا DB حي.
إعادة استعمال security-auth وpassword recovery/module gates القائمة بحسب النطاق؛ لا claim render أو route cache أو أموال أو خدمات حية.

## A08-N08a
- TEST:storefront-auth-ui-field-parity — PENDING / NOT_RUN: fixtures ar/en وdark/light، 360/768/1440، تطابق fields/labels/unique IDs/keyboard/RTL، phone initial/countrychange/JS failure وcaptcha fake، منع إعادة تعبئة secret وform errors، asset duplicate/absence؛ لا حساب أو اتصال حي.
- TEST:storefront-password-form-action-parity — PENDING / NOT_RUN: recovery/reset/confirm action وmethod/CSRF، confirm view resolver وحارس auth، خطأ validation وbroker fake وold secret redaction؛ لا بريد أو token حي.
48 تركيبة VISUAL_NOT_TESTED و12 confirm BLOCKED_RENDER؛ reuse security-web-auth-contract/security-password-recovery-contract/web-auth-generated-route-parity. [الواجهة](../05-pages/storefront-auth-ui-map.md).

## A08-N08b
- TEST:storefront-cms-render-section-contract — PENDING / NOT_RUN: fixtures local: theme/locale fallback، slug/status/custom_link، marker known/unknown/repeated/empty/order، media null/HTML policy، section data/provider، preview وroute cache؛ لا DB حي.
- TEST:storefront-cms-contact-cta-parity — PENDING / NOT_RUN: dark/light contact validation/old/error مع mock mail، hero CTA وblog category، missing content/link، keyboard/RTL/viewport؛ لا إرسال أو نقر حي.
12 تركيبة CMS renderer VISUAL_NOT_TESTED؛ reuse admin-page-static-render-save/web-cms-fallback-route-precedence/catalog-campaign. [الدليل](../05-pages/storefront-cms-ui-map.md).

## A08-N08c
- TEST:storefront-catalog-list-detail-ui-parity — PENDING / NOT_RUN: fixtures list search/category/sort/page/empty، total/page count، detail empty/stock/selection/quantity/currency/dynamic field، theme/RTL/viewport؛ mock فقط.
- TEST:storefront-review-ui-contract — PENDING / NOT_RUN: topup/card form field parity، eligibility للمنتج الصحيح، approved/zero/stale counts، منع عرض بيانات شخصية غير لازمة، no pagination/large set، fake notify/job؛ لا تقييم حي.
60 تركيبة VISUAL_NOT_TESTED؛ reuse catalog-visibility/catalog-cache/catalog-ratings وA02/A07. [الواجهة](../05-pages/storefront-catalog-ui-map.md).

## A08-N08d
- TEST:storefront-cart-state-parity — PENDING / NOT_RUN: fake cart fetch/update/remove، quantity/stock/empty، last remove mini-cart light/dark، loader/failure/feedback، session count وprice snapshot.
- TEST:storefront-checkout-ui-async-parity — PENDING / NOT_RUN: mock supported currencies/fee/coupon delayed/reject/stale، wallet conversion، validation submit/note، resize 991px، CSRF/guest، no payment.
36 تركيبة VISUAL_NOT_TESTED؛ reuse A04/A02؛ [الواجهة](../05-pages/storefront-cart-checkout-ui-map.md).

## A08-N08d2
- TEST:wallet-funding-payment-logs-ui-parity — PENDING / NOT_RUN: fake funding quote valid/invalid/stale، anchor submit state، precision/fees، history filters/empty/info/feedback/privacy، dashboard parity.
- TEST:payment-confirmation-gateway-ui-contract — PENDING / NOT_RUN: manual upload mock / pending2، gateway SDK stubs/redirect without external calls، Square label/ENV، result pages not settlement، locale/viewport/script order.
36 base visual combinations + conditional provider/layout variants؛ VISUAL_NOT_TESTED. [الواجهة](../05-pages/wallet-deposit-payment-ui-map.md).

## A08-N08e
- TEST:marketplace-public-list-filter-parity — PENDING / NOT_RUN: search/category locale/range/currency/sort/page/empty/own offer parity
- TEST:marketplace-public-detail-action-parity — PENDING / NOT_RUN: missing/disabled/guest/owner/buyer/offer states/lock/price/modal/RTL; mock only
24 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/storefront-marketplace-ui-map.md).

## A08-N08e2
- TEST:marketplace-seller-listing-form-parity — PENDING / NOT_RUN: mock create/edit schema, text/textarea/file persistence, old/new/changed image, validation/fee/ownership
- TEST:marketplace-seller-list-seo-parity — PENDING / NOT_RUN: mock list/status/filters/pagination/SEO restore fields and robots/locale/RTL
48 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-marketplace-listings-ui-map.md).

## A08-N08e3a
- TEST:marketplace-purchase-history-delivery-parity — PENDING / NOT_RUN: mock paid/ownership, missing relation, null/structured credential, safe text, filter route/date/page parity, repeated copy, keyboard/RTL/viewport. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-marketplace-purchases-ui-map.md).

## A08-N08e3b
- TEST:marketplace-offer-list-filter-action-parity — PENDING / NOT_RUN: fake seller/buyer/other user, state 0–3, lock expiry, combined query, missing data, modals, notification failure, RTL/keyboard/viewport. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-marketplace-offers-ui-map.md).

## A08-N08e3c
- TEST:marketplace-chat-lock-ui-parity — PENDING / NOT_RUN: mocked history/send/realtime/reconnect/dedup, participant/lock/expiry/amount, nested form, resolver, keyboard/RTL/viewport. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-marketplace-chat-ui-map.md).

## A08-N08e3d
- TEST:marketplace-payment-quote-ui-parity — PENDING / NOT_RUN: mock wallet/external quote/precision/currency, allowlist, eligibility, stale responses/resize/modal/error, repeat submit/server revalidation, callback stub/delivery/settlement. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-marketplace-payment-ui-map.md).

## A08-N08f1
- TEST:customer-account-profile-password-parity — PENDING / NOT_RUN: fake contact/phone/locale/timezone/upload failure/password validation/no secret flash/session policy/keyboard/RTL. 24 VISUAL_NOT_TESTED؛ [الواجهات](../05-pages/customer-account-profile-password-ui-map.md).

## A08-N08f2
- TEST:customer-notification-preferences-channel-parity — PENDING / NOT_RUN: mock channel roundtrip/none/all/subset/null/missing/invalid shape/locale/status/owner/verification policy/browser permission/RTL/keyboard. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-notification-preferences-ui-map.md).

## A08-N08f3
- TEST:customer-kyc-submission-history-parity — PENDING / NOT_RUN: mock dynamic schema/validation/file storage/status/latest/multi-type guard/history/error/RTL/keyboard. 24 VISUAL_NOT_TESTED؛ [الواجهات](../05-pages/customer-kyc-ui-map.md).

## A08-N08f4
- TEST:customer-two-factor-settings-parity — PENDING / NOT_RUN: mock setup/rotation/reauth/recovery/secret minimization/session/clipboard/error/keyboard/RTL. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-two-factor-ui-map.md).

## A08-N08g1
- TEST:customer-support-ticket-list-create-parity — PENDING / NOT_RUN: mock list/status/ownership, create validation/restore/file size/type/count/atomic failure/retry, notifications/RTL/keyboard. 24 VISUAL_NOT_TESTED؛ [الواجهات](../05-pages/customer-support-ticket-list-create-ui-map.md).

## A08-N08g2
- TEST:customer-support-ticket-conversation-parity — PENDING / NOT_RUN: mock conversation ownership/state/reply/close/storage/file authorization/author attribution/empty/long thread/RTL/keyboard. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-support-ticket-conversation-ui-map.md).

## A08-N08h1
- TEST:customer-transaction-ledger-parity — PENDING / NOT_RUN: fake ledger owner/sign/type, decimal/zero/amount/date/locale filters, query restore/pagination, historical base currency, empty/RTL/offcanvas keyboard. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-transaction-ledger-ui-map.md).

## A08-N08h2
- TEST:customer-api-key-lifecycle-parity — PENDING / NOT_RUN: mock first setup/rotation/revocation/derived-token policy/reauth, safe feedback/clipboard/keyboard/RTL. 12 VISUAL_NOT_TESTED؛ [الواجهة](../05-pages/customer-api-key-ui-map.md).

## A08-N08h3
- TEST:customer-product-collection-reachability-parity — PENDING / NOT_RUN: resolve route/model/producer/feature decision first, mock ownership/product slug/type/removal/empty/RTL/keyboard. 12 VISUAL_NOT_TESTED مشروطة بالإتاحة؛ [الواجهة](../05-pages/customer-product-collection-ui-map.md).

## A08-N09a
- TEST:storefront-verification-ui-channel-parity — PENDING / NOT_RUN: Mock auth flags, code required/wrong/expired, fake Notify, resend/cooldown and general error presentation; no real codes or messages; both themes/locale/viewport
- TEST:storefront-legacy-auth-render-reachability — PENDING / NOT_RUN: Resolve route:list and view lookup in isolated checkout before rendering; inspect safe secret handling and locale; no live account
36 VISUAL_NOT_TESTED / 24 BLOCKED_RENDER؛ [الدليل](../05-pages/storefront-verification-ui-map.md).

## A08-N09b
- TEST:storefront-blog-catalog-locale-filter — PENDING / NOT_RUN: Mock Page missing/theme, slug path/query, search, empty and pagination, missing relations/translations, disabled/draft article and category; both themes/locale/viewport
- TEST:storefront-blog-details-seo-sharing — PENDING / NOT_RUN: Mock missing slug/404, category relation, rich HTML allowlist, recent/count/status/locale, SEO driver and safe share URLs; no external clicks
24 VISUAL_NOT_TESTED؛ [الدليل](../05-pages/storefront-blog-ui-map.md).

## A08-N09c
- TEST:storefront-error-render-fallback — PENDING / NOT_RUN: Mock HTML/JSON status and headers, 403/404/405/419/500; no DB/settings/cache/session and missing assets, debug off, no real failure; ar/en/theme/viewport/keyboard
- TEST:storefront-maintenance-policy-render — PENDING / NOT_RUN: Mock flag off/on, direct route, missing content/image/driver, SEO status and Retry-After, safe callback policy via fake gateway; no live payment or setting change; ar/en/theme/viewport
72 VISUAL_NOT_TESTED؛ [الدليل](../05-pages/storefront-error-maintenance-ui-map.md).

## A08-N09d
- TEST:admin-blog-pagination-translation-query — PENDING / NOT_RUN: Fixtures >10 records for both lists, pagination/navigation and number continuity; instrument per-row translation query count, active/unknown/empty, default language and type state, no live DB.
- TEST:admin-blog-form-recovery-accessibility — PENDING / NOT_RUN: Mock invalid category/image, preserve old inputs and keyword values by locale; label/unique DOM IDs, theme file preview, keyboard, modal and GET-state-change policy; no upload/live request.
ربط اختبارات المدونة الخمسة السابقة بسبع PAGE دون تكرار matrix العرض 84 VISUAL_NOT_TESTED. [الدليل](../05-pages/admin-blog-map.md).

## A08-N09e1
- TEST:admin-legacy-layout-render-contract — PENDING / NOT_RUN: resolve standalone producers/routes and role gates, multilingual payload/old/error, unique DOM IDs, modal PUT and accessible name, shared demo config/close/locale with mock. 2 VIEW BLOCKED_RENDER و1 VIEW VISUAL_NOT_TESTED؛ لا live setting/HTTP/DB/browser. [الدليل](../05-pages/admin-legacy-layout-map.md).

## A08-N09e2
- TEST:admin-dashboard-chart-failure-units — PENDING / NOT_RUN: mock slow/rejected/malformed/empty, block cleanup, chart range 0/>40, count vs amount, month/year and repeated IDs, RTL/viewport.
- TEST:admin-header-notification-render-contract — PENDING / NOT_RUN: mock admin/staff/disabled, notification row/read lifecycle and errors, account/logo/locale/search/keyboard; no Pusher/live account.
72 تركيبة مكونات VISUAL_NOT_TESTED؛ لا مقام PAGE جديد. [الدليل](../05-pages/admin-header-dashboard-partials-map.md).

## A08-N09f1
- TEST:shared-cookie-render-storage — PENDING / NOT_RUN: mock enabled/disabled/denied storage/accept/close/reload/config URL/image/ar/en/keyboard؛ no live tracking.
- TEST:shared-mail-auth-render — PENDING / NOT_RUN: fake mail escaped/raw/missing msg/locale، auth image empty/desktop/consumer؛ no live SMTP.
[الدليل](../05-pages/shared-mail-cookie-auth-background-map.md).

## A08-N09f2
- TEST:shared-feedback-preloader — PENDING / NOT_RUN: session flash, escaping/locale/library/load/DOM/asset and accessibility.
- TEST:shared-alternative-topbar-pagination — PENDING / NOT_RUN: resolve consumer, cart placeholder/zero/error, first/current/last, keyboard/RTL.
- TEST:shared-customer-notification-ui — PENDING / NOT_RUN: mock read/delete status and errors, auth/ownership/events/narrow viewport/locale; no live Pusher.
[الدليل](../05-pages/shared-feedback-navigation-notification-map.md).

## A00-R01 — تحقق محلي فعلي للتوثيق
- TEST:governance-registry-integrity: PASS؛ python3 docs/13-testing/checks/validate_docs.py، كل3973 سجلًا، صفر errors،59 warnings. لقطة قبل إضافة سجل هذه المراجعة؛ إعادة الفحص النهائي موثقة في CHANGELOG. لا اختبار تطبيق.
- TEST:governance-local-link-targets: FAIL ثم PASS؛ 1182 رابط inline محلي خارج code fences؛ رابط واحد في RUNTIME صُحح ثم صفر أهداف مفقودة. لا anchors أو روابط خارجية أو reference-style.
- نقطة A08 الحالية لا تتغير؛ المقارنة الدقيقة لحقول last_batch/current_unit/next_action مع الأب إلزامية قبل الحفظ. اختبار قارئ جديد شامل PENDING؛ لا بيئة PHP/DB/Composer، ولا تنفيذ إنتاج.

## A08-N09g1
- TEST:api-docs-auth-category-campaign-contract — PENDING / NOT_RUN: offline mock auth/status/schema/examples.
- TEST:api-docs-sidebar-copy-accessibility — PENDING / NOT_RUN: offline tabs/anchors/copy/RTL/viewport.
[الدليل](../05-pages/storefront-api-docs-auth-catalog-map.md).

## A08-N09g2
- TEST:api-docs-order-create-payment-contract — PENDING / NOT_RUN: offline create vs payment, dynamic fields, validation/status fixtures; no live order/payment.
- TEST:api-docs-order-history-review-contract — PENDING / NOT_RUN: offline route/auth/schema/ownership/pagination/review eligibility.
[الدليل](../05-pages/storefront-api-docs-orders-map.md).

## A01-R01 — فحوص Git فعلية (لا تشغيل التطبيق)
- PASS: parsing كامل لشجرات baseline54283/target54320/observed54324، دون truncation.
- PASS: إعادة بناء metadata target من baseline+48delta، ثم observed من target+12delta، تطابق كل path/mode/type/size/blob.
- PASS: round-trip gzip/CSV baseline54283 صفًا؛ كل مسار مرة واحدة (قواميس Git بلا تكرار).
- SOURCE_ONLY: مرشحو الرموز1668/1674/1674 عبر305 app PHP؛ لا AST، لا نتيجة completeness.
- SOURCE_ONLY:236 حزمة lock و236 صف inventory، جميع metadata الرخص موجودة؛ لا قبول تراخيص أو تطابق حزمة بحزمة.
- BLOCKED: PHP/Composer/MySQL غير متاحة؛ لا app/DB/HTTP/browser/queues/cron/migrations/seeders. A01 PARTIAL.

A01-R01 بعد المصالحة: TEST:governance-registry-integrity **FAIL** علىparent2e4363b4: empty next action (source_paths=[]).5509records/1error/89warnings. الاختبار PASS في A00-R01 السابق يبقى دليلًا تاريخيًا، لا نتيجة HEAD الجديد. TEST:governance-local-link-targets PASS:1218 روابط ملفات inline/0missing. إصلاح نقطة الاستئناف مؤجل للمحرر المتتابع، A00-D02.

## A02-R01 — إعادة تنفيذ اتساق المصدر
7/7 assertions علىكل منbaseline d166a513 وtarget b405dd91 وobserved55e28659:21/21 تنفيذPASS_STATIC، مع305 app PHP/16matches/10files لكلنسخة. مخرجاتA02-review-* فيmachine/manual؛ لا تحديث ملفbaseline التاريخي. فحص الموديلSOURCE_ONLY صححA02-D01؛ فحصExcel يثبت transaction افتراضية منالمكتبة لا فعلية فيruntime. كل اختباراتCSV/التزامن/retry/الملكية/المخزون/الاسترجاع/browser **NOT_RUN/BLOCKED**؛ لاPHP/MySQL/Composer. validate_docs يظلFAIL/empty next action (A00-D02 الموروثة)؛ لا تعديلSTATE.

## A03-R01 — إعادة تحقق محددة: التسعير والتحقق من خدمات البطاقة والشحن
4 PASS_STATIC/0FAIL_STATIC في4ملفات،تطابقblobs معobserved 4/4. [الدليل](../04-modules/controllers/admin-card-service.md). لا اختباروظائف. معلّق: catalog-visibility/catalog-cache/catalog-campaign/catalog-ratings/catalog-admin-ui/catalog-ddl؛ الستة PENDING/NOT_TESTED في السجل، دون تشغيل.
validate_docs exit=1: ERROR: empty next action؛ STATE دون تغيير.

A03-R01 reconciliation after upstreamd6de8642: validate_docs **PASS**,5509records/0errors/89warnings. A00-D02 resolved upstream; previous FAIL snapshots retained. No application test or phase closure.

## A04-R01 — إعادة تحقق محددة: عقود API المحلية للطلب والدفع
2 PASS_STATIC/0FAIL_STATIC في2ملفات،تطابقblobs معobserved 2/2. [الدليل](../07-scenarios/business/order-creation-payment.md). لا اختباروظائف. معلّق: route:list/inheritance/HTTP/ملكية الطلب/حالات الفشل والإلغاء والاسترداد/التزامن/واجهة الدفع؛ كلها NOT_RUN هنا.
validate_docs exit=0: 0errors؛ STATE دون تغيير.

## A05-R01 — إعادة تحقق محددة: فصل الدفع وتفعيل الوحدة عن تنفيذ المزود
3 PASS_STATIC/0FAIL_STATIC في3ملفات،تطابقblobs معobserved 3/3. [الدليل](../10-integrations/topup-provider-readiness.md). لا اختباروظائف. معلّق: fake-provider success/failure/timeout-unknown/reconcile/dedup/كلadapter وصلاحياته وDDL والمستهلكون؛ NOT_RUN/غير محسوم المقام النهائي.
validate_docs exit=0: 0errors؛ STATE دون تغيير.

## A06-R01 — إعادة تحقق محددة: ترتيب آثار الرصيد والإيداع ودفتر الحركات
3 PASS_STATIC/0FAIL_STATIC في2ملفات،تطابقblobs معobserved 2/2. [الدليل](../07-scenarios/business/wallet-funding-ledger.md). لا اختباروظائف. معلّق: DB transaction/locking/retry/ledger reconciliation/دقة العملات/45Gateway و7Payout بعقودfake/تسوية وفشل؛ NOT_RUN.
validate_docs exit=0: 0errors؛ STATE دون تغيير.

## A07-R01 — إعادة تحقق محددة: سياسة الصلاحيات وحدود CSRF من المصدر
2 PASS_STATIC/0FAIL_STATIC في2ملفات،تطابقblobs معobserved 2/2. [الدليل](../11-security/PERMISSIONS.md). لا اختباروظائف. معلّق: 28 security TEST PENDING ضمن نطاقA07 السابق، role/ownership/session/OTP/KYC/privacy ورفضالمدخلات؛ NOT_RUN؛ لاPHP/DB/HTTP/browser.
validate_docs exit=0: 0errors؛ STATE دون تغيير.

## تجميعنتائج A00–A07 R01
أضيف26سجلtest-plan إلىالجزءtest-plan-02 فيالسجلالموحد:21قاعدةمصدرية و5فحوصتوثيق/جرد. التنفيذالمصدري35PASS_STATIC/0FAIL_STATIC،لااختبارتطبيقوظيفي. انظر [الجدولوالحدود](../14-audit/COVERAGE.md) و[القياسات](../17-indexes/machine/manual/A00-A07-review-measurements.json). حالاتالاختبارالسابقة170محفوظةدونتغيير:168PENDING/1BLOCKED/1PARTIAL. لا تحولالفحوصالمصدريةإلىقبولأمنيأومالي.

### A08-N10d — توسعة اختبارات قائمة (NOT_RUN)
- TEST:catalog-admin-ui / TEST:admin-customer-datatable-query-utf8 / TEST:finance-ledger-reader-consistency: multiple dropdowns، absent form، clear/flatpickr/reset/query، ar/en/default/dark/360/768/1440. U125.
- TEST:admin-ticket-reply-failure-consistency / TEST:security-support-ticket-ownership: FilePond instance واحدة واثنتان، 0/1/2/3 ملفات وهمية، size/type/remove/reorder/oldFiles/DataTransfer isolation، locale وserver validation مستقل، no upload حي. U126.

## A02-R02 — TEST:admin-card-stock-selection-contract (قبول جزئي فاشل)
نُفذت11حالة وحدة JavaScript على كل منtarget b405dd91 وobserved55e28659:7PASS_UNIT_JS/4FAIL_UNIT_JS لكل نسخة، exit1؛ الإجمالي14نجاحًا/8إخفاقات من22تنفيذًا. شغّلت المعالجات المحلية الأصلية وwrapper HSCore الأصلي؛ jQuery/DOM/DataTable وAJAX بدائل محدودة لا مكتبات أو خادم حقيقيين. أثبت نموذج HSCore مسارًا يعوّض mismatch المحلي، فلا تعميم على الصفحة المتكاملة. [التقرير](../05-pages/admin-card-code-list.md#a02-r02--تنفيذ-معالجات-التحديد-بوحدة-javascript-معزولة) و[الفاحص](checks/card_stock_selection_unit.cjs) ونتيجتا machine/manual/A02-selection-unit-target.json وA02-selection-unit-observed.json. حالة السجل PARTIAL، test_result=FAIL_UNIT_JS؛ بقية عناصر اختبار القبول لم تنفذ.

محاولتا browser الافتراضي و/usr/bin/chromium: BLOCKED_ENVIRONMENT بسبب غياب executable الفعلي. لا نتائج بصرية. لا PHP/DB/HTTP/queue/cron/migration/seeder أو اتصالات إنتاج. لا تضاف14نجاحًا إلى35PASS_STATIC كأن النوعين متماثلان.

## A02-R03 — هوية النطاق واعتمادات المخزون
`python3 docs/13-testing/checks/stock_dependency_source.py`:17توقعًا؛قبلتعديلmetadata4PASS/13FAIL،بعده17PASS_SOURCE_GRAPH/0FAIL. يختبرهويتين تاريخيتين و14علاقةمصدرية وغيابالاسمينالقديمينمنunresolved؛لايختبرالتطبيق. [تفاصيل التغييرات والحدود](../06-components/backend/card-code-csv-dependencies.md#a02-r03--مصالحة-هويات-النطاق-واعتمادات-المصدر).21إحالةفي20سجلًا حُلت معحفظالتاريخ؛10edgesجديدةمنالكود لا منأسماءالنطاقات. إخفاقاتA02-R02 واختباراتPHP/DB/CSV/browser والملكيةوالتزامن لمتُغلق.

### A08-N10e — حالات قبول إضافية للواجهات (NOT_RUN)
- TEST:ui-theme-navigation-contract / TEST:ui-admin-control-panel-preview-locale: mock CSS load/error/timeout، invalid/null/blocked localStorage، auto OS change وrapid switches، body visibility، sidebar mini string false/null، search clear/menu/keyboard/error وCSP، ar/en/default/dark/360/768/1440. U127.
- TEST:catalog-admin-ui: تحقق من consumer upload-csv أولًا؛ CSV اصطناعي فارغ/صف فارغ/quoted comma/newline/BOM/multiple rows/invalid extension، FileReader failure، safe text rendering، no import حي. U128.
- توسعة TEST:admin-ticket-reply-failure-consistency: FilePond unsupported stub/missing plugin fallback، no live upload. U126.

### A08-N10f — توسعة اختبارات قائمة (NOT_RUN)
- TEST:ui-admin-control-panel-preview-locale / TEST:admin-customer-lifecycle-contract / TEST:admin-gateway-schema-roundtrip: mock FileAttach empty/cancel/clear/reselect/invalid size/type/target، keyboard/RTL وserver validation؛ password toggle state/auto appearance/CSP. U129.
- TEST:finance-final-gateway-contract: mock payment/card DOM فقط، Card.js icon sprite origin/failure/referrer/CSP وkeyboard/RTL؛ لا PAN/CVC حقيقي أو اتصال دفع. U130.

### A08-N10g — حالات إضافية (NOT_RUN)
- TEST:ui-theme-navigation-contract: local menu search ar/en/digits/no results/zero/one/two search inputs وrole-filtered sidebar، keyboard/clear/CSP، safe HTML، بدون طلب حي. U131.
- CMS acceptance U37/U97/U132: create/edit custom block markers، up/down وparagraph/order roundtrip، codeview/locale/empty/legacy font paths، sanitized fixture HTML فقط؛ لا نشر.
- dashboard/date acceptance: Chart.js 3.8.2 vs 2.8.0 وMoment 2.24.0 vs 2.18.1، scopes/load order، date/RTL وplugin mock؛ no real data.

### A08-N10h — توسعة الاختبارات (NOT_RUN)
- Theme asset acceptance: mock load order/version (Isotope 3 then 2, repeated jQuery, Select2/Owl/Swiper/AOS/intlTelInput)، RTL/keyboard/carousel/filter/responsive/failure؛ U133/U36.
- RTE gate: identify consumer then mock remote-denied script/CSP/iframe/permissions; no real network/export. U134. License evidence separate.
- Blog U99: synthetic URL/query/canonical/encoded title/rel/accessibility and no request before user action.


### A08-N10j — حالات إضافية (NOT_RUN)
- CMS U132/U135: mock Summernote init/absence/duplicate، create/edit page vs content، codeview blur/no blur، roundtrip sanitized fixture، ar/en/theme/keyboard؛ تحقق common hs-file قبل أي حكم.
- Mobile payment U136/A04-UI05: local asset resolution for both template branches، check jQuery UI load order/stack with synthetic fixtures، missing/failed resource fallback، ar/en/360/768/1440؛ no gateway/payment/live requests.


### A08-N10k — CMS/Settings PAGE source contracts (NOT_RUN)
- 13 PAGE × admin default/dark × ar/en × 360/768/1440 = 156 planned combinations, not actual tests. Verify relevant permission/denied role per page, config keys/unknown 404, GET vs POST for app-control, duplicate exchange route resolution, table-view action permission, CMS menu JSON vs modal, legacy missing handler, content roundtrip. Synthetic fixtures only; no saving production data/API secrets/external network.

## A01-R02 — جرد DDL واختبارات الفاحص المعزولة
`python3 docs/13-testing/checks/test_ddl_source_census.py`:10حالاتاصطناعية ناجحة لاختبارالفصلوالاقتباساتوALTERوالقيود ومنعتصديرالقيمغيرالمطلوبة. `ddl_source_census.py`:59CREATE/117ALTER/764عمودًا،58PRIMARY/7UNIQUE/33INDEX/1FOREIGN،57عمودAUTO_INCREMENT،صفرDDLغيرمدعومفيالمصدر. SQLblob واحد متطابق في3SHAs،لااختبارDB. [الدليل والحدود](../03-database/TABLES.md#a01-r02--المقام-الكامل-لتعريفات-installsql-ومصالحة-السجل). أضيف11DBو125COLUMN (الأعمدةPENDING) دون تغيير حالةcatalog-ddl أوادعاءتشغيلمهاجرات. التحققمنالمخططالحي والمعاملاتومساراتالترقيةمحجوب.

## A07-R02 — ملكية الدور: عقد المصدر غير متسق
`python3 docs/13-testing/checks/role_owner_source_contract.py` يعيدexit1:11PASS_SOURCE_EVIDENCE للمساراتوالحارسوالنموذجوالكاتبوcleanup،لكننتيجةعقدالمجال **FAIL_SOURCE_CONTRACT** (admins مقابلusersFK). [الناتج](../17-indexes/machine/manual/A07-role-owner-source-contract.json) و[الشروطوالحالات](../11-security/PERMISSIONS.md#a07-r02--مجال-هوية-مالك-الدور-وقيد-قاعدة-البيانات). لاDB/HTTP/queueأوحذفحسابأوتجربةتجاوز. TEST:security-role-owner-fk-contract جزئي:فشل مصدر،والقبولالتشغيليPENDING. حالاتهويةومرجعوFKوترقية/استعادةوcleanupموضحة،لاادعاءتشغيلها.

## A01-R03 — اختبار استخراج تاريخ الترحيلات وحدودboot
`python3 docs/13-testing/checks/test_migration_boot_source.py`:10حالات اصطناعية PASS_EXTRACTOR. `python3 docs/13-testing/checks/migration_boot_source.py`:exit0؛ جرد59/60/61ملفًا،65اسمًا في سجل المصدر،8أسماء بلا ملف و57مشتركة؛ صفر عناصر لغوية غير مدعومة. [الأثر المصنف وحدود القراءة](../03-database/TABLES.md#a01-r03--مصالحة-سجل-الترحيلات-ومسارات-الإقلاع) و[الناتج](../17-indexes/machine/manual/A01-migration-boot-source.json). النجاح خاص بالأداة والمصالحة، لا Laravel أوDB أوboot.

TEST:migration-boot-source-reconciliation جزئي؛10PASS/0FAIL لاختبارات الأداة، والقبول الوظيفيNOT_RUN. اختبارcatalog-ddl المحجوب لم يغير. يلزم لاحقًا محركمعزول وبياناتوهمية وموافقة متوافقة مع منع تشغيل migrations/seeders: حالات journal/schema المتعارضة للـcollections،name filtering/path selection،FK/cascade للكتالوج،فشلbackupوإعادةالمحاولةوالترقيةوالتراجع. لا بياناتSQLمرفقة أوخدمةخارجية أوطلباتإنتاج؛غيابPHP/MySQL يمنع التحقق هنا،ولا حاجة لاختباربصري لعملالفاحصنفسه.

### A08-N10l2 — CMS Page UI expansion (NOT_RUN)
نفس اختبارات N05c1/N10k، 5 PAGE/60 تركيبة سابقة: fixtures index empty/status/type/default language/missing detail؛ create reserved slug/hidden breadcrumb وfake upload؛ edit AJAX success/errors/network fail U139 وحفظ مرفوض واستعادة old U140، تبديل لغة ومسودة غير محفوظة، تعطيل دون تغيير قائمة عند رفض الطلب U14؛ static theme U15؛ SEO robot contradictions U141 وarrays/keywords AR/EN وfake image. admin/staff مع Website Management ورفض غير مخول؛ default/dark × ar/en × 360/768/1440؛ keyboard. لا PHP/DB/HTTP/browser/storage أو نشر.

### A08-N10l3 — Content and menu UI expansion (NOT_RUN)
إعادة استخدام 48 تركيبة سابقة؛ fixture single/multiple/locale/default-only media وغياب details/حالة فارغة، DataTables 0/5/10/11 rows، validation ملف وقيم URL، حفظ/تعديل/حذف fake storage، header nested 0/1/3/4+ descendants وreorder/remove/roundtrip U144، footer useful/support، إضافة رابط قبل السحب، modal validation retry U142، تبديل tab أثناء AJAX وmissing detail U143، رفض staff بلا Website Management. ar/en/default/dark/360–768–1440 وkeyboard. لا PHP/DB/HTTP/browser أو تخزين حي.

### A08-N10l4 — Exchange/app/directory UI expansion (NOT_RUN)
36 تركيبة سابقة: default/dark × ar/en × 360/768/1440؛ fixture schedule Fiat/Crypto مختلفان U145، قيم غير مدعومة وmissing/default flags U146، schedule build فقط دون run، app color/version/build/isMajor وقيم ناقصة U147 وAPI shape، directory 30 config entries وunknown key/empty/route permission، sidebar keyboard/collapse؛ mock storage/DB/HTTP فقط في بيئة منفصلة. لا مزود حي أو حسابات أو scheduler أو browser.

### A08-N10m1 — Admin auth inventory (NOT_RUN)
36 تركيبة من 108 القائمة: login/recovery/reset × admin default/dark × ar/en × 360/768/1440. fixtures username/email/validation/captcha flags/remember/guest/admin denied route/session regenerate، mail fake recovery outcome U148، reset confirmation/locale/keyboard/IDs U149؛ token lifecycle معزول دفاعيًا وفق S06 دون بيانات حقيقية؛ slow CSS/JS وHSTogglePassword وlocale switch. لا تنفيذ PHP/HTTP/DB/browser/mail أو session حية.

### A08-N10m2 — Profile/Dashboard inventory (NOT_RUN)
24 تركيبة من 108 السابقة؛ ar/en/default/dark/360–768–1440. fixtures profile identity/photo fake/validation/password policy/notification status and scope S34، browser permission profile U70، Dashboard denied role/empty/recent users with synthetic data/visibility vs route gates، chart data year/month boundaries F15، mocked Firebase permission vs POST failed U151 وsessionStorage skip/reload U150، cron modal no execution. لا PHP/DB/HTTP/browser/firebase/queue/scheduler أو بيانات حية.

### A08-N10m3 — Dashboard chart data contracts (NOT_RUN)
إعادة استخدام TEST:admin-dashboard-chart-failure-units و60 من 72 تركيبة component سابقة؛ synthetic records same month in different years، Jan/Dec crossing، Feb leap 28/29/30/31 days، invalid dataset، zero baseline→positive، all/pending tickets، paid orders across months، transaction first day， updated_at vs created_at/12 rolling buckets, future bucket, sum vs count, 0/5/40/41 axes, malformed/timeout/empty/slow HTTP mock، منع غير المخول وواجهة retry/locale/keyboard. لا تنفيذ PHP/DB/HTTP/browser أو بيانات حية.

### A08-N10m4 — Staff/role inventory (NOT_RUN)
48 تركيبة من 108 السابقة؛ staff/role CRUD synthetic fixtures، Manage Staff allow/deny/action scope، active/inactive role and current admin exclusions/search grouping، email namespace/password rules، permission list invalid/empty/duplicate، role deletion linked/unlinked، UTF8 fallback U07، DataTables error/empty/slow، HTML validation retry U152، modal scope/select-all U153، unchecked status U154، ar/en/default/dark/360–768–1440/keyboard. لا PHP/DB/HTTP/browser أو حساب حي.

### A08-N10n1 — special asset and consumer checks (NOT_RUN)
Mock render known Summernote/FilePond consumers, stack/order/init, ar/en/RTL/dark/default and file validation with synthetic input, CSP/allowlist and dependency reachability review if special RTE consumers established; no external calls, no browser/PHP/DB. 19 source scans do not create new page denominator or prove asset unused.


## A00-R02 — تحذيرات الرأس الحديث
- TEST:review-governance-registry-integrity: PASS_OFFLINE؛6437صفًا،0errors،82warnings،exit0؛ كل تحذير معروض ومصنف في A00-R02-warning-review.json، بلا حذف موانع.
- TEST:review-governance-local-links: PASS_OFFLINE؛1459روابط ملفات inline،0missing. anchors/external/reference links NOT_RUN.
- independent reader NOT_RUN؛ Chromium wrapper FAIL_ENVIRONMENT/exit127 (executable الداخلي مفقود). لا اختبار تطبيق أو إخفاق UI مستنتج.
- last_batch/current_unit/next_action ستقارن حرفيًا بالأب قبل الحفظ؛ لا تبديل مؤشر A08.


## A01-R04 — قياسات جديدة دون bootstrap
- TEST:php-named-declaration-census:305PASS_PHP_SYNTAX/0FAIL،1660تصريحًا مسمى(288class/16trait/1356function-method)،PHP8.2.32/tokenizer/TOKEN_PARSE. جردأسماءومواضعلاشرحASTأوتغطيةوظيفية.
- TEST:composer-package-identity-reconciliation:236/236lock↔inventory↔installed metadata،0mismatch،exit0. لاvulnerability/network/license-compliance test.
- test_ddl_source_census.py:10PASS؛test_migration_boot_source.py:10PASS(اصطناعيةللأداةفقط).
- mobile client search:0first-party filename candidatesضمنtarget،client الخارجيUNKNOWN. DDLحي/قيودومستهلكونPENDING؛migrations/seeders NOT_RUNوفقحدودالتفويض.


## A02-R04 — وحدات PHP حقيقية ببدائل ذاكرة
TEST:card-stock-isolated-job-import-export:10حالات،4PASS_UNIT_PHP/6FAIL_UNIT_PHP،exit1. CodeSendBuyer/CodeImport/CodeExport الأصليةعلىtarget؛مصدرودخلومخرجوhashفيA02-R04-isolated-php.json. الحالاتالسعيدةوالنقصوالعناوينوkeyالاستيرادPASS؛retry/missing-service/unpaid-guard/simulated-interleave/import-exception/roundtripstatusFAIL. مفصلتانفيcard-stock-delivery؛لاDBأوExcelأوHTTPأوتزامنفعلي.
مراجعةFAIL_JSالسابقةلايتبعهاrerunبلامصدرتغير؛تبقى14PASS/8FAILعبرنسختينتاريخيًا،ولايجمععددهاكنتيجةجديدة. testsCSV/حجز/قفل/استرجاع/ownership/browser BLOCKED_INTEGRATION،وليستنجاحًا.


## A03-R02 — TEST:catalog-isolated-discount-contract
19حالةعلى4classesأصلية:12PASS_UNIT_PHP/7FAIL_UNIT_PHP/exit1.10PASSللحسابالطبيعي،2PASSلقواعدprice؛4FAILnetnonnegative،2FAILdiscountupperbound،1FAILمقارنةالتقريب(السياسةغيرمحسومة). A03-S02/T03موسعتان،لاشراءفعليأوLaravelvalidation.نتائجA03-R02-isolated-php.json.
TEST:catalog-visibility/cache/campaign/ratings/admin-ui/ddlلهاقبولمستقلمفتوح؛الوحداتلاترقّيها. لاDB/cache/event/browser/cron tests.


## A04-R02 — TEST:order-isolated-create-payment-completion
11حالةPHPببدائلذاكرة:7PASS/4FAIL/exit1.نجاحالإنشاءWEB/APIوsnapshotالتفاصيلورفضالنقصوحالةالفشل؛إخفاقlocalretry/idempotency/localatomicity. notify/ledger/campaignحدودبديلةوليساختبارخدماتهاأوDB. النتائجA04-R02-isolated-php.json؛فشلوحداتلايثبتفشلtransactionخارجية. route:list/HTTP/ownership/fullcard-topup-marketplace/refund/cancel/browser NOT_RUN؛لاترقيةللقبول.


## A05-R02 — TEST:topup-local-dispatch-and-provider-readiness
6حالاتPHP=5PASS/1FAILلعقدمزامنةمقترح؛6NOT_RUN_MISSING_ADAPTERمنفصلة(success/failure/timeout/unknown/retry-reconcile/multiproviderfallback). مدخلالوحداتاصطناعيومصدر6classes/traits،لاHTTPأومزودحي. السلوكالمحليmanualpendingمثبتفيالوحدة؛فشلsyncلايعنيلزومupsertلعقدimportالحالي. الدليلA05-R02-isolated-php.json. لااجتيازمتخيللعقدمزودغيرموجود.


## A06-R02 — TEST:finance-isolated-fund-refund-quote-paypal
23حالة/15PASS_UNIT_PHP/8FAIL_UNIT_PHP/exit1. funding5PASS/3FAIL،ledger0/1،refund1/1،PayPal5/1،quote4/2. جميعهااصطناعيةوالتبعياتذاكرة؛حالتاsnapshotوالفشلالمحقونلاتثبتانraceأوrollbackDB. Transactionhookغيرمنفذ؛اختبارالمرجعيراقبالحقولالمُمررةفقط. fullmatrix44Gatewayو7PayoutNOT_RUN،لامساواةPayPalواحدبقبول45بوابة.
TEST:finance-funding-units وTEST:finance-payout-state-reconciliationأصبحتاPARTIALللجزءالمختبر؛التكاملوHTTPوالتزامنوالتسويةوالتوقيعاتوالدفترالحقيقيباقية. JSONA06-R02-isolated-phpيوثقالexpected/actual/hashوالحدود.


## A07-R03 — TEST:security-isolated-role-status-totp
19حالة PHP أصلية:13PASS/6FAIL/exit1. 3FAIL لسياسة الموظف المقيد،2FAIL لقرار التحقق أثناء cooldown،1FAIL لخصوصية رابط QR؛ لا استغلال أو جلسات حقيقية. TOTP local positive/invalid/expired ناجحة في fixture فقط. 8مجموعات تكامل NOT_RUN منفصلة؛مصادقة Sanctum وCSRF/OTP reset/الجلسات/المستندات/تبديل الهوية/الملكية لا تُستنتج منها.
TEST:security-role-policy وTEST:security-verification-factor-contract وTEST:security-middleware-contract:PARTIAL للجزء المنفذ؛بقية خطة التكامل مفتوحة. TEST:security-role-owner-fk-contract:إعادة المصدر FAIL_SOURCE_CONTRACT/exit1،لاDB. مخرجاتA07-R03-* توثق الأدلة.
إعادة فحص الأداة المشتركة بعد تعديلها:88نتيجة مطابقة للمحفوظ،56PASS_UNIT_PHP/32FAIL_UNIT_PHP عبرA02–A07؛الفشل لم يتحول إلى نجاح. لا تجمع مع20اختبار parser أو305syntax أو236metadata أو22JSتاريخية كنسبة نجاح تطبيق.
اختبارات الاستقلال الديناميكية لم تُنفذ؛قراءة51هوية package والمصدر المحدد تربط تقريرSEC السابق دون تشغيل المثبت/الحذف/التقرير/الترخيص.

## A00-R03 — TEST:governance-markdown-fragment-reference-contract

فحص جديد للروابط والأقسام بالـMarkdown AST وslugger مثبت؛لا اختبار تطبيق. لقطة البداية:1fragment غير مطابق و5روابط ناقصة الإغلاق و1مرشح reference اتضح أنه اسم حقل حرفي. صححت6روابط ونسقت الحقل دون تغيير النتائج السابقة. اختبارات الأداة:23PASS/0FAIL؛المسح النهائي يجب أن يعطي exit0 وصفر مرشحات مفقودة/ناقصة/غير محلولة. الأدلة قبل/بعد في machine/manual/A00-R03-markdown-*.json وسجل link-corrections؛لا إعادة تسمية المشكلة A00-D01.

النتيجة `PASS_OFFLINE_MARKDOWN_MODEL` لا تعني GitHub render أو صلاحية URLs الخارجية. TEST:review-governance-local-links تستبقي حدود R01/R02،وتضاف لها أدلة R03 دون استبدال التاريخ. اختبار قارئ مستقل ومعنى الـgraph وHTML/الواجهات والتكامل تبقى NOT_RUN/PARTIAL.

## A01-R05 — TEST:coupon-model-isolated-column-semantics

23حالةلوظائفCouponالأصلية:8أهليةقائمةالأب/السلةالفارغة/المختلطة،8خصمواستبدالوتقييدوتقريب،7labelsللحالةوالوقت.23PASS_UNIT_PHP/0FAIL/exit0. التعريفاتإلىPHPمنSHAالمثبتفقط؛لاautoloadأوDBأوseed. حالاتمساواةالوقتتصفالسلوكالموجودولاتقرسياسةقبول؛اختلافWEB/APIموثقفيTABLES. الحراسوالصرفوالقفل/uniqueوالـORM/Carbonالحقيقيغيرمنفذة.

TEST:admin-coupon-validation-and-scopeيبقىقبولهالتكامليمفتوحًا؛هذهوحدةنموذججزئيةوليستتشغيلًاvalidationالإدارةأوHTTP. 15عمودًاPENDING→PARTIALبأدلةمصدر/معنى،لا15اختبارDBناجحًا. النتائجA01-R05-coupon-model-unit.jsonوcoupon-column-source.json؛لمتُعداختباراتالوحداتالـ88لأنأداتهاومصدرهالمتتغيرفيهذهالدفعة.

## A01-R06 — TEST:kyc-isolated-gates-submission-review

37وحدةعلىمصدرمثبت:27PASS_UNIT_PHP/10FAIL_UNIT_PHP/exit1.24حالةحراسWEB/API(18PASS/6FAIL)،6حالاتتقديم(5/1)،3metadata(1/2)،4قراراتإدارة(3/1).6إخفاقاتالحارستفترضقبولكلنوعنشطوآخرطلب؛توقعاتدفاعيةمشروطةبسياسةS14،لاحادثتجاوز. fileUploadيرفضالنداءولميُستدعَ؛كلالحقولنصيةاصطناعية. Model/query/Validator/clock/notifyبدائل،ولااختبارvalidationحقيقيأوDBأوHTTPأوORMcachehooks.

TEST:security-kyc-state-contractيحصلعلىدليلجزئيمنفذمعإخفاقاتمحفوظة،ولايُغلق. TEST:security-kyc-document-privacyوTEST:security-kyc-ui-contractومتطلباتخصوصيةالمستندلايترقيانبهذهالوحدة. السجلالجديديرتبطبـDB:kycs/DB:user_kycsوالملفاتالسابقة؛17عمودًاأصبحPARTIALلا17اختبارقاعدةبياناتناجحًا. الأدلةA01-R06-kyc-unit.jsonوkyc-column-source.json.

### A08-N10n10 — payout/marketplace assets and dependency contract (NOT_RUN)
Reuse existing payout/marketplace visual matrices; mock currency/quote/bank forms and error state, fixture file preview and missing script A08-U155, wallet/loader path resolution, nightfall order filter U55 and date persistence, chat history/send/broadcast failure, payment lock/quote lifecycle; ar/en/RTL/360–768–1440 and both dashboards. No live gateway, provider, payment, chat or browser execution. No test status promoted.

### A08-N10n11 — residual component contract (NOT_RUN)
Reuse existing password/empty/error/payout/payment matrices. Isolated fixture: verify named route/layout reachability, ensure password fields never repopulate on validation failure, escaped errors, empty-state image/style stack in RTL/LTR and both dashboard image/loader states. No test status promoted.

## A01-R07 — أعمدة سجل الترحيلات والأدوار والمشتركين

2026-12-05 UTC؛ source `b405dd9107583929ea280e091a945f0ced4ccba8`. [دليل المصدر](../17-indexes/machine/manual/A01-R07-admin-column-source.json): 11 PASS_SOURCE_EVIDENCE، وليست اختبارات تشغيل. 20 نطاق ملف/14 حقلًا، ومقارنة target/observed؛ start.sh وحده متغير في هذا النطاق. لا إعادة لنتائج PHP السابقة أو جمعها مع هذه المطابقات.

| الخطة القائمة | التوسعة والنتيجة الحالية | شرط القبول المتبقي |
|---|---|---|
| TEST:migration-boot-source-reconciliation | ربط الحقول الثلاثة بقراء/كتاب المستودع وpending/rollback؛ SOURCE_ONLY | سجل وهمي ومخطط مصرح، اختلاف الاسم/batch/ملف مفقود ونجاح/فشل التنفيذ؛ migrate وrollback لم ينفذا |
| TEST:security-role-owner-fk-contract | حقول الدور السبعة؛ S39 وS01/S02/S04 وQ04 محفوظة؛ لا حل لـFAIL_SOURCE_CONTRACT السابق | هويتا Admin/User مختلفتان وFK، حالة الدور/فراغ الصلاحيات/الحذف والإسناد والتدقيق؛ PHP/DB/HTTP NOT_RUN |
| TEST:admin-subscriber-filter-empty-boundaries | حقول المشترك الأربعة، validation والكاتب والإحصاءات والمرشحات؛ تبقى PENDING | uniqueness متزامن، صفر إجمالي، حدود اليوم/الأسبوع، تاريخ غير صالح، auth/locale/UI وبيانات اتصال اصطناعية |

البيئة الحالية: Python متاح، `php` غير موجود في PATH؛ لا bootstrap أو DB/HTTP/browser/إرسال بريد/queue/cron/seeder. جميع الفحوص المرئية VISUAL_NOT_TESTED. لا ترقية TEST إلى VERIFIED_TEST ولا إغلاق مرحلة.

### A08-N10n12 — collection/legacy and active password contract (NOT_RUN)
Reuse TEST:customer-product-collection-reachability-parity and existing password/admin website matrix. Verify route:list/producer/model and ownership before enabling collection; fixture empty-state style stack and removal modal, named slug, locale. Compare standalone custom link with modal/AJAX producer and validation; verify legacy vs current password route and no repopulation with synthetic values; no test status promoted.

### A08-N10n14 — special asset and notification producer/event contract (NOT_RUN)
Reuse existing customer support/payout and shared notification UI matrices. Isolated test: assert correct stack and asset resolution, native preview independent from missing plugin, file validation and attachment ownership; use mocked broadcast and DB fixtures for per-recipient authorization, disabled flag, localized template missing/disabled, save-before-event failure, admin fan-out partial failure, refresh and scoped deletion. Verify ar/en and both dashboards, keyboard/mobile/empty/error. No live provider or account; no test status promoted.

### A08-N10n15 — chat transport/reconciliation (NOT_RUN)
Reuse existing marketplace chat/security tests: isolated synthetic participant/non-participant history/send, distinct read vs delete, consistent offer identifier refresh, history/event overlap and duplicate/reconnect, mock push failure and recipient scope, both dashboards/admin RTL; no real messages, tokens, provider requests or test status promotion.

### A08-N10n16 — API docs contract and navigation (NOT_RUN)
Reuse API documentation auth/catalog/order tests: synthetic token generation, error envelope/guard differences, list/filter/detail/review contracts, separate order/payment, header/prefix and order-history URI parity, fragment navigation/clipboard/keyboard/RTL both themes. No real API/credential/CDN/payment calls; no test status promoted.

### A08-N10n17 — A08 acceptance gap census (NOT_RUN)
No new test IDs or promotions. Existing test matrix must be reconciled with proven PAGE/role/theme/locale/device/state identities; prioritize dashboard/payout and admin customer pages, then fixture-based source/visual/functional and graph verification. No production.

### A08-N10n18 — customer dashboard/payout UI (NOT_RUN)
[PAGE/UI map](../05-pages/customer-dashboard-payout-ui-map.md). Reuse existing A06/A07 fixtures; role/owner, empty/error/filter, closed-day/quote/conditional gateway form, chart errors, privacy, locale/RTL/keyboard/mobile; no actual financial or provider operation. No test status promoted.


### A08-N10n19a — customer account PAGE/UI (NOT_RUN)
Reuse existing admin-customer-list/creation/permissions tests; synthetic active/deleted/empty users, count/cache parity, combined filters and DataTables JSON/error, create→edit optional state/zip and language preservation, password masked review, success links, 2FA/ownership and latest-five profile; ar/en/RTL/theme/keyboard/mobile; no test promotion. [الدليل](../05-pages/admin-customer-ledger-map.md).


### A08-N10n19b1 — admin customer ledger UI (NOT_RUN)
Reuse existing admin ledger/A06/A07 plans: synthetic scoped users, empty/large result, combined filters, malformed/date boundaries and Arabic/encoded query, status 4 renderer, base and gateway currency, manual modal read-only/decision guards, reset and AJAX failure; payout view resolution and permissions; ar/en/default/dark/360–768–1440/keyboard. No test status promoted. [الدليل](../05-pages/admin-customer-ledger-map.md).


### A08-N10n19b2 — admin customer order/KYC/activity/mail (NOT_RUN)
Reuse A04/A07 and admin customer tests: synthetic paid/unpaid/card/topup/status 0/1/2/3/unknown; filter+pagination, null relation, safe DOM and modal state/locale; User Management vs All Orders and KYC details denial; multi-user activity scope/retention/redaction, empty and large fixtures; Mail::fake/Queue::fake explicit recipient/group and invalid target, no actual messages; ar/en/default/dark/360–768–1440/keyboard. No test status promoted. [الدليل](../05-pages/admin-customer-ledger-map.md).


### A08-N10n20a — admin marketplace UI (NOT_RUN)
Reuse N06e1/e2 plans: category translation/field schema/image/linked deletion; status filter/global metrics/zero totals and selection reachability; listing price/dynamic validation and image replacement; offer no UUID/empty participants, mocked transport/error/reconnect and permission; synthetic seller vs buyer, release codes and transition under worker mock, credential minimization, ar/en/default/dark/360–768–1440/keyboard. No test status promoted. [الدليل](../05-pages/admin-module-marketplace-map.md).


### A08-N10n20b — admin orders PAGE/UI (NOT_RUN)
Reuse A02/A04/A06/A07 and TEST:admin-order-list-detail-parity: synthetic paid/unpaid/card/topup/status 0/1/2/3, list vs details guard, filter intersections/metrics/empty, breadcrumb and exact type action, authorization, null relations and locale, codeSend/stock shortage/duplicate refund/concurrent retry with isolated doubles, ledger and notification fake; no real code or customer info. AR/EN/default/dark/360–768–1440 keyboard/overflow. No test status promoted. [الدليل](../05-pages/admin-module-orders-map.md).

### A08-N10n21a — NOT_RUN
Reuse TEST:finance-ledger-reader-consistency and TEST:admin-financial-review-transition: synthetic empty/status 0–4/unknown/missing relation/inactive method, metric vs list/cache, count vs percentage/cancel denominator, grouped search+filters/UTF8/date, payment pending/manual only, payout scope/permission/pending handler, repeated modal events/feedback/reset/JSON failures, fake ledger/notify/adapter. 48 planned combinations default/dark × AR/EN × 360/768/1440 × 4 pages; keyboard/overflow. No test status promoted. [الدليل](../05-pages/admin-customer-ledger-map.md).

### A08-N10n21b — NOT_RUN
Reuse TEST:admin-gateway-schema-roundtrip and existing payout settings tests. Synthetic automatic/manual currencies add/remove/reindex/restore, empty and multiple rows, currency vs currency_symbol, type/required mismatch and duplicate labels, status roundtrip/create/update, invalid limit/rate/fee relations, image fake and failed validation, masked provider parameters, no real credentials. Sort payout vs payment independent fixtures/permission/CSRF; auto rate mock empty/invalid quotes/base and rounding; weekday 0/1, timezone/cache/restart in sandbox. 108 reference combinations AR/EN × default/dark × 360/768/1440 ×9 pages; no test promotion. [الدفع](../05-pages/admin-support-website-map.md) و[السحب](../05-pages/admin-kyc-payout-map.md).

### A08-N10n22a — NOT_RUN
Reuse TEST:security-kyc-state-contract / security-kyc-document-privacy / security-kyc-ui-contract. Synthetic empty/duplicate/mismatched arrays and old/status restore, mandatory handler availability/cache/WEB/API, global vs user scoped route name/permission and route cache, filter 0/1/2/all/unknown, date/UTF8/metric zero and stale cache, missing relation, fake private file only, reject validation reopen then approve/reject and duplicate/concurrent decisions, fake notification before/after failed save. 60 reference combinations AR/EN × default/dark × 360/768/1440 ×5; keyboard/overflow/aria. No test promotion. [الدليل](../05-pages/admin-kyc-payout-map.md).

### A08-N10n22b — NOT_RUN
Reuse TEST:admin-ticket-reply-failure-consistency and existing S30/S31/S33/S35 tests. Fixtures for tab route status vs filter, search/date/UTF8/zero aggregate/cache, raw columns escaping, closed/reopened state and multi-staff attribution, FilePond max files/type/size plus server validation, rollback/orphan cleanup/notification fake fail post-commit and retry, authorized synthetic downloads with missing file and header assertions. Header disabled setting, repeated checkbox ids/keyboard, direct link vs readAt, body status vs HTTP, recipient type/id and channel authorization via mocks, GET mutation/CSRF policy. 24 reference visual combinations AR/EN × default/dark × 360/768/1440 ×2; header contextual, no new denominator. [الدليل](../05-pages/admin-support-website-map.md).

### A08-N10n23a — NOT_RUN
Reuse TEST:admin-page-static-render-save and CMS publication/slug/locale tests. Synthetic page type/theme mismatch, invalid language/default/fallback/duplicate translation and guard-specific Translatable scope, draft vs public render, reserved slug and cross-theme uniqueness, invalid draft update with unchanged header/footer, deletion scope and image compensation, marker wrapper/plain/unknown/case/duplicate and sanitized inert rich content, up/down controls, SEO locale value/robots contradictions/null/meta-image type and two theme previews. 60 reference visual combinations not repeated; no test promotion. [الدليل](../05-pages/admin-support-website-map.md).

### A08-N10n23b — NOT_RUN
Reuse TEST:admin-menu-isolation-validation and TEST:admin-content-schema-localization. Fixtures: same Page.name in two themes, locale missing/disabled/default, parent deletion vs leaf and empty/null menu, footer shape, URL create/update parity/type/locale validation; same section multiple rows then single save/read, wrong schema type/id, helper keys without branch, media-only and missing language, rollback/cleanup, cache TTL/save-refresh two sessions. 48 prior visual combinations reused VISUAL_NOT_TESTED. No live operations or test promotion. [الدليل](../05-pages/admin-support-website-map.md).

## A10-N01 — توسيع قبول السعر والحملة والقسيمة
[العقد](../08-business-rules/marketing-price-lifecycle.md). لا إعادة تنفيذ 23 وحدة Coupon من A01-R05 أو A03. حالات جديدة داخل TEST IDs القائمة (PENDING/NOT_RUN):
- TEST:storefront-cart-state-parity: flat per-unit qty1/3، percent/rounding، سعر يتغير بين add/refresh/checkout، إفراغ آخر بند؛ fixture توضيحي 10/2/3 يبيّن فرق 28/24 لا اختبار التطبيق.
- TEST:admin-coupon-validation-and-scope: حدود المساواة time label/WEB/API، exact all parents، net zero، تبديل/حذف/disable/expiry بعد apply أو quote، آخر استعمال متزامن، retry/rollback وsnapshot/settlement.
- TEST:catalog-campaign: قبل البدء/حد مستنفد/disabled/end، تغيّر السعر بعد add/order، qty/lines، حملة جديدة بعد إنهاء، seed vs writer، worker absent/overlap، atomic counter.
- TEST:api-docs-auth-category-campaign-contract: public topup مقابل getCampaign النوعين، flag/window/parent eligibility ومقارنة light/dark وأمثلة response، fake فقط.
لا PHP/DB/HTTP/browser/queue/مال أو اختبار validator الكامل. لا ترقية PENDING أو إعادة عد التركيبات السابقة.

### A10-N02 — الاشتراك البريدي وتسليم التسويق

- `TEST:newsletter-subscribe-contract` PENDING / NOT_RUN. بيانات اصطناعية لبريد صالح/مكرر/مفقود/غير صالح وحدود الطول، طلبان متزامنان لنفس القيمة، CSRF وسلوك الرجوع ورسائل النجاح والخطأ، ومقارنة المخطط المعزول مع dump. تحقّق من Light/Dark × العربية RTL والإنجليزية LTR × 360/768/1440 وفوكس زر الأيقونة ورسالة الحقل. لا إرسال.
- أعد استخدام `TEST:admin-subscriber-filter-empty-boundaries` لحصر عرض البريد في `All Marketing` وحالات رفض الوصول، و`TEST:catalog-ratings` و`TEST:admin-marketing-bulk-selection` لتعطيل/حذف آخر تقييم قديم، اختلاف عداد Web/API ونتيجة الـjob والأمر، وتقاطع ID بين Card/TopUp. [تسليم A10](../08-business-rules/A10-HANDOFF.md)

### A11-N01 — مصالحة دعم Web/API والإدارة

- `TEST:security-support-ticket-ownership` و`TEST:customer-support-ticket-conversation-parity`: أدوار اصطناعية وعزل منظور الكائن، رقم تذكرة مكرر في مخطط معزول، رسالة فارغة مع أو دون ملف، JSON لمرفق واحد وعدة مرفقات، تدقيق الفاعل عند الإغلاق.
- `TEST:customer-support-ticket-list-create-parity` و`TEST:admin-ticket-reply-failure-consistency`: فشل ملف بعد كتابة ملف سابق، فشل metadata وrollback وتنظيف، فشل قناة بعد commit، وإعادة المحاولة دون تكرار الرد. PENDING / NOT_RUN. [الأدلة](../07-scenarios/support-ticket-lifecycle.md)

### A11-N02 — قوالب الإشعار وعقد التسليم

- توسعة `TEST:security-notification-isolation` و`TEST:customer-notification-preferences-channel-parity`: مالكان اصطناعيان بمعرف رقمي متساوٍ ونوع مختلف، جمهور موظف الدعم مقابل أدوار أخرى، سجل تفضيل مفقود/فارغ، قالب لغة معطل أو مفقود، وإبطال الجهاز. Fake broadcast وFirebase فقط.
- توسعة `TEST:shared-mail-auth-render` و`TEST:admin-ticket-reply-failure-consistency`: تطابق أسماء المواضع وترجمة fallback ونص اصطناعي يحوي رموز HTML، بريد موقوف، فشل إدراج الطابور، فشل قناة بعد حفظ الرد، والتحقق من نتيجة كل قناة ومنع تكرار الرد. PENDING / NOT_RUN. [تسليم A11](../07-scenarios/A11-HANDOFF.md)

### A12-N01 — مقامات البيانات وعقود الدعم

- أعد استعمال `TEST:security-support-ticket-ownership` و`TEST:customer-support-ticket-conversation-parity` لإثبات envelope/status لكل حارس، تسلسل paginator/رسائل/مرفقات، ونطاق الحقول المرسلة. أضف لمسار `TEST:security-notification-isolation` تسجيلًا وهميًا مكررًا عبر نوعي المالك وتبديل الحساب ورفض طلب غير مصادق. لا إرسال.
- في بيئة DB معزولة قارن DDL بعد التثبيت من dump وبعد تسلسل الترحيلات، مع ترك A05-M53 ومراجع العلاقات غير المتكافئة مفتوحة. اختبر مرجعًا مفقودًا وتفرّد رقم التذكرة وهوية القالب ودورة ترقية/استعادة آمنة. NOT_RUN. [مطابقة المخطط](../03-database/TABLES.md)

### A12-N02 — عقود السوق

- توسعة `TEST:security-marketplace-ownership` و`TEST:marketplace-chat-lock-ui-parity`: اعزل الأدوار الاصطناعية والحالة ومطابقة الإعلان والعرض، تحقق من الإسقاط الأدنى للرسالة، واستخدم بثًا وطابورًا وهميين. توسعة `TEST:marketplace-offer-list-filter-action-parity` بمقارنة وسم processing مع الفلاتر حول حد الدقيقة واليوم.
- توسعة `TEST:finance-market-checkout-contract`: قارن تثبيت dump وترحيلات نظيفة في DB معزولة، وافحص وجود جدول التسوية وعلاقات المرجع وأنواع المفاتيح، وفشل حفظ القفل بين الخطوتين واستعادة الحالة. NOT_RUN. [عقود السوق](../10-integrations/API-CONTRACTS.md#a12-n02)

### A12-N03 — سجلات المال والطلبات

- أضف إلى اختبارات A04/A06 عينات معزولة لإنشاء Card/TopUp عبر WEB/API والتحقق من order_interface وحقول المالك والعنصر، والبحث في الطلب بالمرجع، وعكس gateway/gatewayImage بين بحث السحب وقائمته، وغياب علاقة البوابة، وإسقاط معلومات الدفع ضمن حساب المالك.
- صالح شراء محفظة ودفع خارجي وتمويل وسحب في DB معزولة مع قيد ومرجع اصطناعيين، وافحص تثبيت dump مقابل الترحيلات، وتكرار الحدث والدقة والاتجاه بعد تغيير عملة العرض. NOT_RUN. [عقود API](../10-integrations/API-CONTRACTS.md#a12-n03)

### A12-N04 — تنفيذ الدفع والسحب وسجل السوق

- توسعة اختبارات A04/A06/S23: تحقق رفض محاولة دفع غير مفوضة أو إثبات دفع غير صالح، وعزل الحقول الحساسة، ومنع التكرار، واختبار فشل حفظ السجل والرصيد بعد كل أثر، وفرق نجاح HTTP عن اكتمال الأثر. Fake adapters وStorage/queue؛ لا اتصال حي.
- تحقق مع عينات اصطناعية من اتجاه ومعرف القيد وعلاقته وحساب الرسوم في طرق السحب الثلاث، ومن توافق السعر والحالة في قائمتي السوق ومراجع التسليم عند تحديث الإعلان. NOT_RUN. [عقود التنفيذ](../10-integrations/API-CONTRACTS.md#a12-n04)

### A12-N05 — الكتالوج والمخزون عبر API

- وسّع اختبارات A02/A03/A10 بمقارنة خدمة نشطة/موقوفة تحت منتج نشط أو موقوف في القائمة والتفاصيل والشراء، ومقاس صفحة ومرشح واحد أو مرشحات مجتمعة، وحملة منتهية مع عداد قديم. استعمل مخزونًا وهميًا وتحقق من إسقاط الحقول العامة.
- تحقق من القسيمة قبل/عند/بعد الحد الزمني وبين القائمة والتطبيق، ومن عقد تقييم منتج محدد ونتيجة تجميعه مقابل Web. لا DB/HTTP/queue/providers في هذه الدفعة. [أدلة العقد](../10-integrations/API-CONTRACTS.md#a12-n05)

### A12-N06–N08 — بوابات الهوية والسوق والمخطط

- أعد استعمال اختبارات A07 للهوية والاستعادة والرموز والعامل الثاني وحذف الحساب، مع fake mail/storage/queue وضبط الساعة. تحقق من مخرجات الملف والقاموس والرموز ضمن allowlist لكل دور.
- في اختبار السوق الاصطناعي قارن تفاصيل الإعلان قبل الدفع وبعده بقارئ المشتريات، ووازن نتيجة المحفظة عند حد الرصيد واتجاه القيد وعلاقته مع فشل الحفظ. A12-M07.
- قارن مخطط dump وتثبيت migrations وترقية نسخة قديمة في بيئة معزولة، وأثبت سياسة meta_field في مسارات السحب، وافحص حدود الإشعار والتكامل بمعالجات وهمية. A12-M08. NOT_RUN.

### A13-N01 — التثبيت والإقلاع

- PASS_SYNTAX فقط لـ`sh -n` على start.sh وdemo-setup.sh وcampaign-worker.sh في target وobserved، دون تنفيذ الأوامر.
- أعد استخدام `TEST:observed-identity-startup` وT5-TEST-003 لحالات DB فارغة/جزئية، نسختين تبدأان معًا، volume غائب، فشل backup، استعادة DB+assets، وحالة health بعد فقد اعتماد. افحص سياق البناء والطبقات بملفات اصطناعية وأسماء مسارات. NOT_RUN. [عقد الإقلاع](../12-infrastructure/foundation/RUNTIME.md#a13-n01--بناء-الصورة-والإقلاع-والاستعادة)

### A13-N02 — الجدولة وموصلات التشغيل

- SOURCE_CHECK: مطابقة signatures الخمسة مع Kernel ومقام ستة jobs، ومقارنة مخطط جداول البرامج الاختيارية. لا يكافئ ذلك schedule:list أو تشغيل Laravel.
- NOT_RUN: عامل صفري/واحد/عاملان وتهيئة sync/database، فشل بعد حفظ أثر وقبل تأكيد المهمة، منع ازدواج فحص الحملة، تعطيل تحديث العملة، وفقد الاتصال؛ استخدم fake jobs/DB وشبكة محجوبة. تحقق من احتفاظ Deposit المتأخر عند حدود الزمن، وTTL وعزل cache/session والتخزين بين نسختين. [عقد التشغيل](../12-infrastructure/jobs/JOBS-SCHEDULER.md)

### A13-N03 — التحقق من قابلية نقل أدلة الاستقلال

- PASS_SOURCE_CHECK: 51 blob للحزمتين عبر المرجعين و9 ملفات بناء/تحميل محددة، ومطابقة 236 صف بيانات Composer بين lock وinstalled.json.
- NOT_RUN: اختبار تشغيل معزول وفق تصريح المالك، وحدود كتابة الملفات وملكية الخدمات وفشل الموصلات وأثرها، وفحص الشبكة بنقل وهمي فقط. لا أثر على الترخيص أو التشغيل من نتائج المطابقة وحدها. [التسليم](../12-infrastructure/foundation/A13-HANDOFF.md)

### A14-N02 — إعادة الإنتاج في PHP وNode

أعيد تشغيل الوحدات القائمة على PHP CLI 8.2.32 ببدائل محلية: A02–A07 والقسائم وKYC. المجموع 148 حالة، 106 PASS و42 FAIL، و15 حالة مشروطة بقيت خارج التنفيذ. لكل من target/observed أعادت وحدات تحديد المخزون 7 PASS و4 FAIL. تطابقت المقارنات حالةً بحالة مع الأدلة السابقة. لا Laravel أو DB أو HTTP أو عرض متصفح أو تشغيل دفعات أو اتصالات حية. [الدليل](../17-indexes/machine/manual/A14-N02-isolated-verification.json)

### A14-L10N-06 — لغة رسائل الشراء والإيداع وتسليم الأكواد

`TEST:checkout-locale-messages` شغّل 16 حالة JavaScript معزولة عبر ثمانية قوالب من `55e2865`. أعاد ظهور بادئة الدفع الإنجليزية في ست واجهات ورسالة انتظار الأكواد في لوحتي العميل، وتحقق من مسح النص في الحالات المقابلة. مصفوفة القالبين ولوحتي العميل واللغتين والمقاسات واختبار المبلغ والقسيمة والإشعار في Laravel معزول تبقى معلقة. [العقود والأدلة](../05-pages/storefront-cart-checkout-ui-map.md#a14-l10n-06--لغة-السلة-والشراء-والمحفظة).

### A14-L10N-07 — بوابة اعتماد الترجمة في الإدارة

`TEST:admin-localization-approval-gate` أثبت 12 مطابقة مصدرية على `55e2865`. حالات Laravel المعزولة معلقة. تشمل محررًا مخوّلًا وغير مخوّل، حفظ ترجمة صفحة ورابط ببيانات مشتركة ثابتة، اختلاف المفتاح والجمهور في لغة واحدة، حزمة ناقصة تكملها ملفات Git، تفضيل إنجليزي محفوظ قبل اعتماد الحزمة، ورجوع الإصدار مع إعادة قراءة القالبين وكاش القوائم. [الأدلة والقبول](../09-settings/content-presentation-config-contracts.md#a14-l10n-07--إدارة-الترجمة-وقرار-إتاحة-الإنجليزية).

### A14-L10N-08 — انتقال المحتوى القديم والتراجع

`TEST:arabic-first-data-transition` طابق dump الأصل مع فرع التطبيق بايتًا، وحلّل 59 جدولًا و764 عمودًا وأربع هويات تحرير. اختبار المختبر المعلق يقارن الهويات والروابط والقيم المالية قبل وبعد، ويراجع صفًا عربيًا مخصصًا وصفًا مكررًا أو ناقصًا وطلبًا قائمًا. يشمل تعديلًا متزامنًا بعد التشغيل الجاف، انقطاعًا وإعادة تشغيل، والحفاظ على تعديل مسؤول ومعاملة أحدث بعد التراجع. فحص المصدر لا يثبت نتائج الاختبار التشغيلي. [المصفوفة وخطوات التراجع](../09-settings/ARABIC-FIRST-LOCALIZATION-PLAN.md#a14-l10n-08--انتقال-المحتوى-القديم-والتراجع).

### A14-L10N-09 — قبول إصدار التعريب

`TEST:localization-end-to-end-release-acceptance` يحيل إلى [مصفوفة التسليم](../16-proposals/arabic-first-localization-handoff.md). أعيدت أدوات Node للبحث (3 مستهلكين) ورسائل الدفع وتسليم الكود (8 قوالب) على `55e2865` وتطابقت النتائج السابقة. لا قبول بعد الإصلاح ضمن هذه الجولة، وتبقى مصفوفة Laravel/DB/HTTP والمتصفح والعميل والإشعارات والاستعادة معلقة.

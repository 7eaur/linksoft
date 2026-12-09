# A08-N10 — مصالحة مقام الواجهات وقرار القبول
2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | لقطة القياس `cb6d485ec6632f953433b362c74d5047cd77f3ee` | parent الحفظ `897ad8ec165aa829a810d68fc0220a780ac9cb93`. PARTIAL / NOT_ACCEPTED. فرع التطبيق مطابق للـobserved أثناء الفحص، لا إثبات حالة الإنتاج. لا تغيير تطبيق.
## منهج القياس
قرأ السجل النشط: VIEW 5 shards، PAGE 1، UI-ELEMENT 27، TEST 1، FILE 2، SCOPE 1، TREE 1، ENDPOINT 11. تحقق من JSONL وعدد صفوف UI وتفرد IDs داخل كل shard؛ لا ادعاء تدقيق دلالي أو تحقق عالمي للمعرفات في هذه الدفعة. جرد Git recursive غير مبتور لشجرتي resources وassets في target. مقارنة VIEW بالمسارات واحدًا بواحد. لم يُعد إحصاء routes النصية كاملة؛ العدد أدناه من سجل تعريفات المسارات، لا route:list. نتائج A02-R01 الموازية في parent أحدث، لم تُبدّل أي VIEW/PAGE/UI/ENDPOINT/TEST shard في الفرق المقروء، وحُفظت نتائجها.
| النطاق | المقام المثبت / عدد السجل | الحكم |
|---|---:|---|
| VIEW target | 433/433، صفر مفقود/زائد/مكرر مسار | جميعها PARTIAL |
| PAGE | 62 مسجلة، 62 CURRENT/PARTIAL | المقام الفعلي للصفحات القابلة للوصول غير محسوم |
| UI-ELEMENT | 2991 في 27 shard | كلها CURRENT/PARTIAL؛ لا مقام كامل لكل عناصر DOM |
| CSS assets | 61 blob؛ 6 لها FILE مطابق | 55 بلا FILE مطابق، قد تشمل مكتبات/حزم؛ ليست كلها كودنا |
| JS assets | 103 blob؛ 5 لها FILE مطابق | 98 بلا FILE مطابق؛ لا يعني عدم ذكرها في الوثائق |
| assets | 1900 blob؛ 13 FILE مطابق | 1887 بلا FILE مطابق؛ جرد metadata لا اكتمال دلالي |
| ENDPOINT | 624 مسجلة CURRENT/PARTIAL | ليس مقام HTTP runtime |
| TEST (كل المشروع) | 170: 168 PENDING/1 PARTIAL/1 BLOCKED | لا VERIFIED_TEST |
| SCOPE/TREE | 4/4 سجلات لكل نوع، PARTIAL | ليست مقامًا للواجهات |
 
## VIEW: مطابقة الهوية وحداثة الدليل
[resources tree](https://github.com/7eaur/linksoft/tree/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources) SHA a870617b1b627222021cf63b85d27f5399c79186؛ 433 Blade paths؛ السجل 433 فريدًا؛ diff فارغ. Admin 181، dark 144، light 66، أخرى 42 (payment17/mobile-payment7/errors6/components2/layouts2 والبقية). ليس عدد صفحات مستقلة.
- freshness: 394 CURRENT، 37 UNRECONCILED، 2 STALE. 38 من غير CURRENT على baseline SHA، وواحد على target لكنه STALE بسبب observed. لا ترقية جماعية دون قراءة الأدلة والمصدر؛ لا تغيير target.
- dependency_state: 406 PARTIAL، 27 UNKNOWN؛ 83 بلا dependencies، 56 لديها unresolved_dependencies. لا يعني بلا dependencies أنها لا تعتمد على شيء.
- visual_result: 111 VISUAL_NOT_TESTED، 6 BLOCKED_RENDER، 316 غير مصرح بها في حقل السجل؛ لا تحويل المفقود إلى PASS. runtime_result: 39 NOT_RUN، 394 لا حقل. جميع VIEW لها doc_path.
- قائمة غير CURRENT التالية قائمة فجوات مشتقة من السجل نفسه، لا سجل تقدم منفصل. ابدأ بإعادة قراءة المصدر/الدليل ثم حفظ تحديث كل VIEW مع تاريخ الأدلة؛ STALE للـobserved يحتاج فصل المقارنة بين target وobserved.
| المسار (نسبي لـproject/project/resources/views) | freshness | المرجع |
|---|---|---|
| admin/auth/passwords/change.blade.php | UNRECONCILED | [الدليل](../05-pages/admin-auth-batch-02.md) |
| admin/auth/passwords/confirm.blade.php | UNRECONCILED | [الدليل](../05-pages/admin-auth-batch-02.md) |
| admin/delete-modal.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/card-code-dependencies.md) |
| admin/layouts/app.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| admin/layouts/login.blade.php | UNRECONCILED | [الدليل](../05-pages/admin-auth-batch-02.md) |
| banned.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| components/locale-switch.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| components/page-header.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| empty.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| instruction-page.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| layouts/locale-styles.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| plugins.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| seo.blade.php | UNRECONCILED | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| themes/dark/layouts/app.blade.php | STALE | [الدليل](../06-components/frontend/root-views-batch-01.md) |
| themes/dark/partials/script.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/customSidebar.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/daybreak/nav.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/daybreak/script.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/daybreak/style.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/daybreak/topbar.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/mobile-theme-toggle.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/nightfall/bottomNav.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/nightfall/script.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/nightfall/style.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/partials/user/nightfall/topbar.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/user/daybreak/dashboard.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/user/daybreak/payout/confirm.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/daybreak/payout/gateway/flutterwave.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/daybreak/payout/gateway/paystack.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/daybreak/payout/index.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/daybreak/payout/request.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/nightfall/dashboard.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/dark/user/nightfall/payout/confirm.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/nightfall/payout/gateway/flutterwave.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/nightfall/payout/gateway/paystack.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/nightfall/payout/index.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/dark/user/nightfall/payout/request.blade.php | UNRECONCILED | [الدليل](../07-scenarios/business/wallet-funding-ledger.md) |
| themes/light/partials/script.blade.php | UNRECONCILED | [الدليل](../06-components/IMPACT-MATRIX.md) |
| themes/light/partials/style.blade.php | STALE | [الدليل](../14-audit/SOURCE-DELTA.md) |
## PAGE/UI/TEST
PAGE: 60 VISUAL_NOT_TESTED و2 BLOCKED_RENDER؛ 62 NOT_RUN؛ 3 unresolved؛ لكل PAGE اعتماد مسجل. UI-ELEMENT: 2931 VISUAL_NOT_TESTED و60 BLOCKED_RENDER؛ جميعها dependency_state PARTIAL، لا unresolved أو empty dependencies في السجلات المقروءة؛ هذا لا يثبت graph كامل. عدد كل shard (01→27): 131, 55, 59, 48, 64, 520, 141, 100, 100, 17, 41, 148, 39, 104, 234, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 90. لا تضرب عدد الصفحات آليًا في كل الثيمات/الأدوار دون إثبات انطباق. مصفوفة أدوار/لغة/ثيم/360–768–1440 والحالات الحقيقية تحتاج استكمال واختبارات. TEST: 166 CURRENT/3 CHANGED/1 UNRECONCILED؛ 71 NOT_RUN و99 بلا runtime_result؛ 163 PARTIAL/7 UNKNOWN dependency_state؛ لا نتائج نجاح تشغيلية مستنتجة من عدد السجلات. [TEST-MATRIX](../13-testing/TEST-MATRIX.md).
## المسارات والأصول
ENDPOINT حسب ملف المصدر: api.php95، admin.php269، web.php88، admin-module123، frontend-module19، user-module29، RouteServiceProvider1؛ 624 IDs فريدة في shards المقروءة، 8 unresolved. ليست 624 صفحة ولا routes فعالة دون route:list.
[assets tree](https://github.com/7eaur/linksoft/tree/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/assets) SHA 767d1b443783f9b8239703ce3e779b5f971026ff؛ 1900 blobs/61 CSS/103 JS، 1736 أخرى. 15 FILE assets في السجل، منها 13 path مطابق target واثنان observed-only (mobile-product-cards.css وupdate-card-logo.webp). من 13، 12 CURRENT و1 STALE light/js/main.js. 6 CSS و5 JS و2 CSV. لا نسبة تحليل الكود من النسبة الخام للملفات: vendor/minified/صور وأصل التأليف يحتاج تصنيف.
[admin main.js](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/assets/admin/js/main.js#L2-L34) المسار الحقيقي عوض lookup السابق تحت public. ثلاث DOMContentLoaded handlers: filter_close_btn يغلق dropdown-menu.show، clear_filter يستدعي reset على filter_form دون حارس null ثانٍ، flatpickr_filter_date_range يفرغ filter_date_range إن وجد. [admin app L119–137](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/app.blade.php#L119-L137) يحمل main.js وhs-form-search.min.js؛ [header L43–85](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L43-L85) global-search/search-result. main.js لا يحوي منتج نتائج البحث في كامل الملف المقروء؛ لا حكم أنه غير موجود في theme/bundle/inline أو مسار آخر. الفحص الموجه التالي يحصر consumers لـfilter IDs وsearch؛ لا ادعاء عطل حي. [IMPACT-MATRIX](../06-components/IMPACT-MATRIX.md).
## قرار القبول وخطة العودة
| معيار | الحالة / الفجوة |
|---|---|
| مسارات VIEW | تطابق metadata مثبت، لا PAGE/DOM denominator كامل |
| حداثة المصدر | 39 VIEW تحتاج مصالحة، وlight main.js يحتاج فصل target/observed |
| المكونات/المستهلكون | graph PARTIAL، 83 VIEW بلا edges و56 unresolved؛ تحقق من dynamic include/route/assets |
| CSS/JS والأصول | حصر 164 CSS/JS، 11 FILE مطابق، تصنيف source/vendor/compiled ومستهلكين قبل قبول |
| اللغات والثيمات/الوصولية | لا browser visual، A09 للغة والمحتوى، A08 يعود للفجوات المانعة |
| الاختبارات الوظيفية والبصرية | NOT_RUN/BLOCKED؛ mock/local فقط إذا توفر التفويض والبيئة، لا إنتاج |
| المدقق | A00-D02: next_action السابق بلا source_paths؛ الحفظ الحالي يضع مسارات مصدر حقيقية غير فارغة. لا Python كامل في هذه البيئة؛ إعادة validator مطلوبة قبل إعلان PASS |
 
لا إغلاق A08. التالي A08-N10b: 39 VIEW غير CURRENT، بدءًا من أغلفة وpartials الإدارة والمتجر والأدلة، ثم مراجعة أصول JS/CSS الموجهة. لا إعادة قراءة النطاق المكتمل دون فجوة. A09 بعد معالجة الفجوات المصدرية المانعة أو تحديد إحالتها بعقد واضح مع إبقاء A08 PARTIAL، وA14 للاختبارات والقبول الشامل. لا سجل مستقل.

## A08-N10c — تصحيح freshness للقوالب ذات observed delta
2026-12-04 UTC | parent `1d43689000c3a6bab1c33761d89fbe3a3a94ba85` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. مقارنة جميع 433 مسار VIEW مع شجرتي views recursive غير المبتورتين المذكورتين في N10b1 (baseline/target tree واحد). النتيجة 428 blob متطابقة و5 مختلفة. ثلاثة سجلت CURRENT بعد قراءة target في دفعات سابقة رغم حفظ دليل observed؛ تصحيح إلى STALE وفق سياسة عدم نقل target، لا حذف أدلة ولا تغيير status. القالبان Dark app وLight style كانا STALE بالفعل.

| القالب | blob target | blob observed | فرق مثبت |
|---|---|---|---|
| [admin/user_management/list.blade.php](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/admin/user_management/list.blade.php#L220-L342) | `354403840b6fc976f702ad1c15ecdc1731a8946e` | `4a6710721557192b8ce4bb6bc0a6a4cb5bee860f` | alert ar/en، error.dt/xhr.dt، errMode none؛ لا إثبات معالجة سبب تحميل المستخدمين |
| [themes/light/sections/light_exclusive_card.blade.php](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/sections/light_exclusive_card.blade.php#L12-L14) | `cf4064bcf4443dfea0cca6184fab19da9152eed2` | `5baca529646a05fdabde9b8bef416e6dfc19f950` | row rail + col-6 |
| [themes/light/sections/light_top_up.blade.php](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/views/themes/light/sections/light_top_up.blade.php#L13-L15) | `51ffac3a3f56210668129b2dd8c08aa954dfc554` | `443d8f21357d22d2ed4c94b460708359e96c5af3` | col-6 |

النتيجة 428 CURRENT /5 STALE /0 UNRECONCILED، جميع 433 PARTIAL. لا تعتبر أرقام N10b3 خطأ في حصر سجلاتها وقت القياس؛ كانت snapshot قبل فحص اختلاف جميع blobs. [تحليل الأصول والمستهلكين](../06-components/IMPACT-MATRIX.md)، [SOURCE-DELTA](SOURCE-DELTA.md). اختبار DataTables/RTL/mobile لم ينفذ. لا إغلاق.

## A08-N10d — بوابة جرد الأصول وموانع إغلاق A08
2026-12-04 UTC | 164/164 CSS/JS FILE IDs على target؛ 48 PARTIAL/116 PENDING؛ 433 VIEW PARTIAL (428 CURRENT/5 STALE). [الأصول](../06-components/IMPACT-MATRIX.md). مسارات مثبتة وليست قراءة كاملة. معيار الشمول يبقى مفتوحًا: source/header/license والـdynamic graph، PAGE/DOM denominator (62 PAGE و2991 UI تاريخيًا دون إثبات اكتمال)، RTL/LTR والثيمات والأجهزة والوصولية، browser/PHP/DB/HTTP/queue NOT_RUN. لا إسقاط A08 من remaining_units ولا نقل target تلقائيًا. تحقق JS جزئي؛ full Python validator NOT_RUN بسبب DNS/حد الاستدعاءات؛ لا ادعاء PASS كامل. التالي N10e.

## A08-N10e — تقدم أصول الإدارة وshared
2026-12-04 UTC | 23 FILE updated evidence (10 source/targeted scans +13 headers), 59 PARTIAL/105 PENDING من 164؛ 24 CURRENT/139 UNRECONCILED/1 STALE. U127/U128 مشروطان؛ 433 VIEW remains PARTIAL. [الدليل](../06-components/IMPACT-MATRIX.md). لا إغلاق: source/vendor/license وdynamic consumer graph وPAGE/DOM/RTL/accessibility/runtime غير مكتملة، Python validator غير منفذ؛ JS scoped 1029 FILE/VIEW. التالي N10f بقية admin CSS/JS source headers، ثم theme assets.

## A08-N10f — تقدم الأصول الإدارية والدفع
2026-12-04 UTC | 14 FILE updates؛ 67 PARTIAL/97 PENDING من 164؛ 38 CURRENT/125 UNRECONCILED/1 STALE. 16 direct asset references، U129/U130 مشروطان، 2 pairs identical blobs دون دمج IDs. [الدليل](../06-components/IMPACT-MATRIX.md). لا إغلاق؛ باقي assets/consumers/graph/PAGE/UI/RTL/runtime، Python validator NOT_RUN. JS scoped 1029 FILE/VIEW؛ التالي N10g.

## A08-N10g — المكتبات ومصالحة البحث وduplicate groups
2026-12-04 UTC | 28 assets direct evidence، 6 inherited exact blob evidence، 24 direct refs. 164 paths /124 unique blobs /36 duplicate groups؛ 97 PARTIAL/67 PENDING. 44 CURRENT/119 UNRECONCILED/1 STALE. U131/U132 conditional؛ [الدليل](../06-components/IMPACT-MATRIX.md). لا إغلاق؛ remaining headers/source/consumers/PAGE/UI/RTL/runtime. JS scoped 1029 FILE/VIEW؛ full Python NOT_RUN. التالي N10h.

## A08-N10h — تغطية الأدلة الأولية للأصول
2026-12-04 UTC | 37 direct scans + 32 identical blob evidence؛ 55 theme-resolved references. 164 paths: 164 PARTIAL/0 PENDING؛ 49 CURRENT/114 UNRECONCILED/1 STALE. U133/U134 conditional. [الدليل](../06-components/IMPACT-MATRIX.md). لا قبول: header-only/source freshness/actual consumers/license/PAGE/UI/graph/runtime unresolved؛ JS scoped 1029 FILE/VIEW؛ full Python NOT_RUN. التالي N10i.


## A08-N10i — حداثة الأصول
2026-12-04 UTC | 164/164 target CSS/JS PARTIAL؛ CURRENT=163، STALE=1؛ 114 freshness updates؛ classification candidates only؛ helper resolver source confirmed؛ conditional callers/VIEW/PAGE/UI/graph/runtime unresolved. [الدليل](../06-components/IMPACT-MATRIX.md). JS scoped 596 FILE؛ full Python NOT_RUN؛ لا إغلاق A08؛ N10j.


## A08-N10j — مصالحة الاعتماديات
2026-12-04 UTC | 12 VIEW source reads، 35 new edges/30 existing، 433 VIEW (empty 83→82, unresolved 51)، 62 PAGE/154 direct linked VIEW؛ U135/U136 conditional source findings؛ U132 two proven consumers. [الدليل](../06-components/IMPACT-MATRIX.md). Special assets global reachability unknown؛ UI denominator not closed؛ JS scoped 1089 records/full Python NOT_RUN؛ A08 PARTIAL؛ next N10k.


## A08-N10k — PAGE reconciliation
A08-N10k: 13 source-backed PAGE (9 CMS +4 settings), PAGE 62→75/admin 7→20; 24 initial UI-ELEMENT, 34 source ROUTE dependencies; all 27 prior UI shards scanned for matching source paths, no match for 13; legacy 35 preserved; full UI/role/route/visual/runtime acceptance open; full Python NOT_RUN. [الدليل](../05-pages/admin-support-website-map.md).

## A08-N10l1 — Basic Control UI/SETTING partial
2026-12-04 UTC | parent `6d4957f217fd156a486ccaa58a9511d54204b20e` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 26 UI-ELEMENT و23 SETTING جديدة؛ 24 حقل إعداد متميز، حفظ الجدول وخياراه موثقان؛ U137/U138 مصدرية. [الدليل](../05-pages/admin-support-website-map.md). ما زالت بقية 13 PAGE CMS/Settings وadmin auth/profile/dashboard/staff وspecial assets وgraph/visual/runtime مفتوحة. Scoped JS checks فقط، full Python validator NOT_RUN؛ لا إغلاق.

## A08-N10l2 — CMS Page UI partial
2026-12-04 UTC | parent `e20ed30d130feb195cbc8d70e4a1cdd0a478d11a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 90 UI-ELEMENT في 5 PAGE قائمة؛ U139–U141 source-only، 60 planned visual combinations reused NOT_RUN. [الدليل](../05-pages/admin-support-website-map.md). Content/Menu/Exchange/App/index settings وadmin PAGE/asset consumers/graph/runtime مفتوحة. Scoped JS فقط؛ full Python NOT_RUN؛ لا إغلاق.

## A08-N10l3 — Content/Menu UI partial
2026-12-04 UTC | parent `a46cdd8e515fdb9e9be4c1efc1dedb0a1ef38e29` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 119 UI-ELEMENT في 4 PAGE موجودة؛ 7 menu identities preserved؛ U142–U144 source-only؛ 48 planned visual combinations reused NOT_RUN. [الدليل](../05-pages/admin-support-website-map.md). Config field instances/SETTING/graph، exchange/app/index settings وبقية admin PAGE/asset consumers/runtime مفتوحة. Scoped JS فقط؛ full Python NOT_RUN؛ لا إغلاق.

## A08-N10l4 — remaining CMS/Settings initial UI
2026-12-04 UTC | parent `7f683fc33b32acbe294b54e991c0ab55d1cc754c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 22 UI-ELEMENT و10 SETTING جديدة، 3 PAGE موجودة؛ U145–U147؛ 36 planned combinations NOT_RUN؛ [الدليل](../05-pages/admin-support-website-map.md). 13 PAGE السابقة لها الآن UI inventory أولي، لا قبول DOM/fields/graph/runtime أو مقامات كاملة؛ A09 config instances. Scoped JS فقط، Python NOT_RUN. التالي admin auth/profile/dashboard/staff.

## A08-N10m1 — admin auth PAGE reconciliation
2026-12-04 UTC | parent `04af41ddea2695ae31764e4a19817a90f451bd70` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. PAGE 75→78/admin20→23، 46 UI-ELEMENT جديدة؛ 31 UI shards scanned، 6 matched target/observed blobs، U148/U149؛ 36 planned combinations reused NOT_RUN. [الدليل](../05-pages/admin-auth-batch-02.md). Profile/dashboard/staff 6 page contracts وasset consumers/graph/runtime مفتوحة. Scoped JS فقط، full Python NOT_RUN.

## A08-N10m2 — Profile and Dashboard parent UI
2026-12-04 UTC | parent `b4df4a6258c22ac6af06a16cd5945cac49dda9ee` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 2 PAGE/110 UI-ELEMENT؛ PAGE 78→80/admin23→25؛ 32 UI shards scan، 4 matched blobs، 16 route deps؛ U150/U151 وتوسعة U70؛ 24 planned reused NOT_RUN. [الدليل](../05-pages/admin-route-view-map.md). 5 chart partials/JS bindings ثم 4 staff/role pages وspecial assets/graph/runtime مفتوحة. Scoped JS only/full Python NOT_RUN.

## A08-N10m3 — Dashboard chart partial contracts
2026-12-04 UTC | parent `d7469075fcfe8f98ee9b08153e0bcabe8a3c8377` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 VIEW، 107 UI identities enriched و4 new UI، 10 route consumers، 5 blobs matched، no PAGE new؛ F15/U112–U114 evidence expanded without duplicate issue IDs. 60 planned combinations reused NOT_RUN؛ [الدليل](../05-pages/admin-header-dashboard-partials-map.md). Scoped JS schema/IDs/deps/count، full Python NOT_RUN؛ staff/roles + asset/graph/runtime open.

## A08-N10m4 — staff/role UI
2026-12-04 UTC | parent `1b4db372724bb367785182b450d4ba04de920d8f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE/113 UI-ELEMENT؛ PAGE 80→84/admin25→29؛ 33 UI shards scan/5 matched blobs/14 distinct route dependencies؛ U152–U154 source-only؛ 48 planned reused NOT_RUN. [الدليل](../05-pages/admin-route-view-map.md). تسع صفحات admin-route-view-map لها PAGE identity؛ القبول/asset consumers/graph/runtime مفتوحة. Scoped JS only/full Python NOT_RUN.

## A08-N10n1 — Special asset consumers
2026-12-04 UTC | parent `351ca0dde04fe6dc8078a73cc27db83c7c2f2355` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 19 VIEW direct scans، default-branch search zero non-exhaustive، 1113 FILE/VIEW/PAGE identities unique، four special files zero registered incoming only؛ 21 new edges/43 existing/0 unmatched؛ 5 notification blobs matched. [الدليل](../06-components/IMPACT-MATRIX.md). 82 empty VIEW/51 unresolved (53 refs) before batch; N10n2 reconcile targeted graph. No new PAGE/UI/issue; scoped JS only/full Python NOT_RUN، no closure.

## A08-N10n2 — legacy and direct VIEW edge reconciliation
2026-12-04 UTC | parent `3059df2455193e4a338e085adb7ce278f001da05` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 VIEW source rechecks; 12 new direct registered edges/1 already present; 1 recursive self-alias reconciled without self-edge. 433 VIEW; no-edge VIEW 82→81; unresolved VIEW 51→50; unresolved refs 53→52. [الدليل](../06-components/IMPACT-MATRIX.md). T3 reverse reference/producer/route/runtime remain open. Scoped JS integrity: 433 VIEW rows parsed, required fields/reference-list uniqueness, unique IDs/aliases/source paths, CURRENT SHA, no new self-edge and unchanged unrelated rows; new FILE/ROUTE IDs confirmed in earlier reads of 596 FILE and all 11 ROUTE shards at same parent. Full cross-registry validator NOT_RUN (no complete local checkout in this connector operation); existing global reference validity and all doc paths not asserted. PHP/DB/HTTP/browser NOT_RUN; no new visual combinations/PAGE/UI/issue IDs. No closure; next A08-N10n3.

## A08-N10n3 — historical report provenance and error/API docx edges
2026-12-04 UTC | parent `18f54587585d8fe1efb50ed372230b1b86a7d00b` | source-read snapshot `30012a1c6bc76ecc796ebf0086f56b39524ed341` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 12 VIEW records enriched (10 previously no-edge, 2 historical refs); 43 new edges, 2 historical report refs reclassified as documentary evidence; 433 VIEW, empty 81→71, unresolved VIEW 50→48, unresolved refs 52→50. [الدليل](../06-components/IMPACT-MATRIX.md). No contract execution; root error consumer still unknown, A12/graph/visual/runtime open. Scoped JS integrity on 433 VIEW: JSONL/required fields/unique IDs/aliases/source paths/reference lists/current SHA/no self-edge/unchanged unrelated rows; FILE IDs confirmed from 596 FILE rows and ROUTE IDs from endpoint-01/all 11 endpoint shards at same parent. Full Python validator NOT_RUN (connector-only operation, no complete local checkout); global reference validity/doc-path existence not asserted. No PHP/DB/HTTP/browser/clipboard/remote CDN tests or new PAGE/UI/issue IDs. No closure; next A08-N10n4.

## A08-N10n4 — shared feedback/navigation graph
2026-12-04 UTC | parent `d963cf660ee68baf922d9b0b2bd5687b0fbbd457` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 12 VIEW enriched; 32 new source-backed dependency edges; 433 VIEW, no-edge 71→61, unresolved VIEW 48 (unchanged), unresolved refs 50 (unchanged). All affected records remain PARTIAL. [الدليل](../06-components/IMPACT-MATRIX.md). U117 extended: light welcome image target path missing, render reachability unknown; dark themeTrue unresolved. Pagination RTL CSS reversal rule confirmed statically; no visual assertion. Scoped JS validation: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths, unique reference lists, CURRENT SHA, no self-edges, unchanged unrelated rows; new FILE/ROUTE targets confirmed in 596 FILE rows and 11 endpoint shards at parent. Full Python cross-registry validator NOT_RUN (connector-only operation without complete local checkout); all global references/doc paths not asserted. PHP/DB/HTTP/browser/RTL/storage/network/performance tests NOT_RUN. No new PAGE/UI/issue ID. No closure; next A08-N10n5.

## A08-N10n5 — legacy auth and product-collection dependencies
2026-12-04 UTC | parent `5168819afcd6a458c88a8c5fa0b5315717f47597` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 9 VIEW enriched; 23 new source-backed edges; 433 VIEW; no-edge 61→59; unresolved VIEW 48→50 and unresolved refs 50→53 due to explicit recording of 3 previously unregistered legacy admin auth gaps. No previous gap removed or closed. [الدليل](../06-components/IMPACT-MATRIX.md). Missing legacy layout paths explicitly tracked, U06/U92 retained; source contracts do not prove dispatch, database or render. Scoped JS validation: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths/reference lists, CURRENT source SHA, no self-edge, new VIEW targets and unchanged unrelated rows; new FILE/ROUTE/DB identities checked in four FILE, eleven endpoint and two table shards at parent. Full Python validator NOT_RUN (connector operation without local complete checkout); whole registry and document links not certified. PHP/DB/route:list/HTTP/browser/guard/OTP/email/RTL tests NOT_RUN. No new PAGE/UI/issue IDs. No closure; next A08-N10n6.

## A08-N10n6 — admin header and dashboard graph
2026-12-04 UTC | parent `ec8c4d3e7f6838cd5a1138c39bd51ed985e4840a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 7 VIEW enriched; 50 new source-backed dependency edges (header 14, announcement 3, charts 33); 433 VIEW, no-edge 59→58, unresolved VIEW 50 and refs 53 unchanged. All remain PARTIAL. [الدليل](../06-components/IMPACT-MATRIX.md). Exact main.js read supersedes prior wrong-path 404, search result producer remains UNKNOWN. Announcement config/image and chart libraries/routes evidenced; role/runtime/F15/U111–U114 remain open. Scoped JS validation: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths/reference lists, CURRENT SHA, no self-edge, unchanged unrelated rows; new FILE and ROUTE targets checked against 596 FILE and all 11 endpoint shards at parent. Full Python validator NOT_RUN (connector operation without complete local checkout); global reference/doc path validity not certified. PHP/DB/HTTP/browser/chart/role/Pusher/remote link/runtime tests NOT_RUN. No new PAGE/UI/issue ID. No closure; next A08-N10n7.

## A08-N10n7 — admin language/user-management component graph
2026-12-04 UTC | parent `ba65dc49ec4295ce42b2f22fca6d7ac720723a6a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 18 previously zero-edge VIEW enriched (5 language modals + 13 user-management components); 37 new registered edges; 433 VIEW, no-edge 58→40, unresolved VIEW 50→51, unresolved refs 53→54 because previously untracked payout modal reachability is explicit. All remain PARTIAL. [الدليل](../06-components/IMPACT-MATRIX.md). Language dynamic actions and user-management producer/route contracts proven statically; payout modal missing parent reachability explicitly tracked under existing U06. List STALE retained. Scoped JS integrity: 433 VIEW JSONL parsed, required fields/unique IDs/aliases/source paths/reference lists/CURRENT SHA/no self-edge/unchanged unrelated rows; target IDs verified against 596 FILE and all 11 endpoint shards at same parent. Full Python validator NOT_RUN (connector-only operation without complete local checkout); global references/doc paths not certified. PHP/DB/HTTP/browser/translation provider/identity switch/delete/balance/payment/payout tests NOT_RUN. No new PAGE/UI/issue IDs. No closure; next A08-N10n8.

## A08-N10n8 — shared/root and API/2FA dependencies
2026-12-04 UTC | parent `84866eed4df221f9ee592134c19f549ea656ebbc` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 14 VIEW records enriched, 12 previously zero-edge; 44 new registered edges; 433 VIEW, no-edge 40→28, unresolved VIEW 51 and refs 54 unchanged. One payout ref narrowed; empty table component stays zero-edge. All affected records remain PARTIAL. [الدليل](../06-components/IMPACT-MATRIX.md). Currency modal and shared confirmation routes, locale switch/page-header, SEO/plugins, banned page and dashboard appearance/API/2FA contracts reconciled; missing payout parent retained. Scoped JS integrity: 433 VIEW JSONL parsed, required fields/unique IDs/aliases/source paths/reference lists/CURRENT SHA/no self-edge/unchanged unrelated rows; FILE/ROUTE targets checked in 596 FILE and 11 endpoint shards at parent, VIEW targets checked in full VIEW set. Full Python validator NOT_RUN (connector-only operation without complete local checkout); whole registry/doc path validity not certified. PHP/DB/HTTP/browser/SEO/clipboard/2FA/currency/external SDK tests NOT_RUN. No new PAGE/UI/issue IDs. No closure; next A08-N10n9.

## A08-N10n9 — dashboard account/KYC/support dependency graph
2026-12-04 UTC | parent `dd7659672e5329819693568fad36199689fac015` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 12 VIEW reviewed/enriched, 11 previously zero-edge; 60 new registered edges; 433 VIEW, no-edge 28→17, unresolved VIEW 51→53, refs 54→56 (two explicit Fancybox/stack gaps). Empty daybreak password partial remains zero-edge. All affected records PARTIAL. [الدليل](../06-components/IMPACT-MATRIX.md). Existing U81 extended with gallery asset/stack mismatch, not a runtime failure claim. Empty partial documented without invented edge. Scoped JS integrity: 433 VIEW JSONL parsed, required fields/unique IDs/aliases/source paths/reference lists/CURRENT SHA/no self-edge/unchanged unrelated rows; new FILE and ROUTE targets checked against 596 FILE and 11 endpoint shards at parent, VIEW targets against all 433 VIEW. Full Python validator NOT_RUN (connector-only operation without complete local checkout); global reference/doc path validity not certified. PHP/DB/HTTP/browser/RTL/KYC/password/ticket/attachment tests NOT_RUN. No new PAGE/UI/issue IDs. No closure; next A08-N10n10.

## A08-N10n10 — dashboard payout/marketplace graph
2026-12-04 UTC | parent `7cb8931f8e1fb641bc463fc5d0ef723a550b0578` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 13 VIEW enriched, 112 new registered edges; 433 VIEW; no-edge 17→4, unresolved VIEW 53→60, refs 56→63. A08-U155 source-only missing asset path; U55/U56/U59–U64 retained. [الدليل](../06-components/IMPACT-MATRIX.md). Scoped JS validation: all 433 VIEW records parsed; required fields, unique IDs/aliases/source paths and reference lists, current target SHA for affected rows, no self-edge, 420 unrelated rows unchanged. FILE/ROUTE identities manually matched to prior reads of 4 FILE and 11 endpoint shards at the same parent; VIEW targets checked programmatically. Full Python validator NOT_RUN (no complete local checkout); global registry references/document links not certified. PHP/DB/HTTP/browser/RTL/financial/provider/chat/CDN tests NOT_RUN. No new PAGE/UI; no closure. Next A08-N10n11.

## A08-N10n11 — residual VIEW and image identities
2026-12-05 UTC | parent `61a3fe94f1ad92bac954a191be4ea58cc25d6b12` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 433 VIEW; zero-edge 4→3; unresolved VIEW 60→56; unresolved refs 63→59; FILE 597→601; 8 VIEW enriched, 9 new asset edges, 4 new FILE IDs. Parent recount 597 (441+2+100+54), not 596 in prior batch narrative; historical record preserved. [الدليل](../06-components/IMPACT-MATRIX.md). Scoped JS validation: 433 VIEW and 601 FILE records parsed; required fields, unique IDs/aliases/reference lists, CURRENT SHA, no self-edges, exactly 8 changed VIEW and 4 new FILE, new edge targets present. Full Python validator NOT_RUN (no complete checkout); other registry types/global links not certified. PHP/DB/HTTP/browser/RTL/runtime NOT_RUN. No closure; next A08-N10n12.

## A08-N10n12 — collection and legacy/active route contracts
2026-12-05 UTC | parent `7e2ef0bb2f013dbc5230c95619c20295add5ac7f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 11 VIEW evidence enriched; 4 new registered VIEW edges; 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs (unchanged; no invented resolution). [الدليل](../06-components/IMPACT-MATRIX.md). Scoped JS verification: all 433 VIEW parsed; IDs/aliases/source paths/required fields/reference-list uniqueness, CURRENT SHA, no self-edge, changed rows only; new VIEW target IDs verified. Full Python validator NOT_RUN (no local complete checkout); global refs/doc paths not certified. PHP/DB/HTTP/route:list/browser/RTL/runtime NOT_RUN. No PAGE/UI/issue/test promotion. No closure; next A08-N10n13.

## A08-N10n13 — direct consumer bounds and notification graph
2026-12-05 UTC | parent `41216904a9324962f84cef2c95f890bf243f532d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 6 VIEW enriched, 12 new registered dependency edges; 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs unchanged. [الدليل](../06-components/IMPACT-MATRIX.md). Scoped JS verification: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths/reference lists, CURRENT SHA, no self-edge, exactly 6 changed rows; 12 added edges target 3 ROUTE and 3 FILE identities verified in the 11 endpoint and 4 FILE shards at the same parent. Full Python validator NOT_RUN (connector operation without complete local checkout); global registry references/document links not certified. PHP/DB/HTTP/route:list/browser/RTL/Pusher tests NOT_RUN. No new PAGE/UI/issue/test promotion. No closure; next A08-N10n14.

## A08-N10n14 — special assets and notification event graph
2026-12-05 UTC | parent `a3b8368d13ada92e622ce67938abd2cf358a7a39` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 11 records enriched (9 VIEW/2 FILE), 22 new registered edges (14 VIEW/8 FILE); 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs unchanged; 601 FILE. [الدليل](../06-components/IMPACT-MATRIX.md). Existing U81/U155/A07 notification risks retained, no runtime claim. Scoped JS validation: all 433 VIEW + 601 FILE JSONL records parsed; required fields, unique IDs/aliases/source identities, reference-list uniqueness, CURRENT SHA, no self-edge; every new dependency resolves in same-parent VIEW/FILE inventory, unrelated rows unchanged. Full Python validator NOT_RUN (connector-only, no complete checkout); other registry types, global links and runtime not certified. PHP/DB/HTTP/browser/RTL/broadcast/CDN NOT_RUN. No new PAGE/UI/issue/test promotion. Next A08-N10n15.

## A08-N10n15 — marketplace chat contract graph
2026-12-05 UTC | parent `a0f75cb61cfbb0d112b318b36a2b0e41f8eedb34` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 11 records enriched (3 VIEW/8 FILE); 22 new registered edges; 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs; 601 FILE. One explicit FILE unresolved reference added for update identifier/reachability. [الدليل](../06-components/IMPACT-MATRIX.md). Scoped JS validation: all 433 VIEW and 601 FILE records parsed, required fields, unique IDs/aliases/source identities/reference lists, CURRENT SHA, no self-edges; all new dependency targets present; unrelated rows unchanged. Full Python validator NOT_RUN (no complete local checkout); global reference/document link validity not certified. PHP/DB/HTTP/browser/RTL/Pusher/Firebase NOT_RUN. No closure; next A08-N10n16.

## A08-N10n16 — API documentation route/fragment graph
2026-12-05 UTC | parent `0ba3e2730b723aceb62aeac00eb6e42216b69c6c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 14 VIEW enriched across 7 exact matching blob pairs; 50 new edges (30 documented endpoint references, 20 fragment navigation references); 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs unchanged. [الدليل](../06-components/IMPACT-MATRIX.md). Scoped JS validation: 433 VIEW rows and endpoint-01 parsed, required fields/unique IDs/aliases/source paths/reference lists, CURRENT SHA, no self-edge, all new targets resolve in pinned inventory; 419 unrelated VIEW unchanged. Full Python validator NOT_RUN (no complete local checkout); global reference/document link validity not certified. PHP/DB/HTTP/browser/RTL/clipboard/token/payment NOT_RUN. No closure; next A08-N10n17.

## A08-N10n17 — acceptance gap triage and inventory denominators
2026-12-05 UTC | parent `182ba36baca88eb7a246024a1e32b92b5d09738d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / NOT_ACCEPTED. 433 VIEW (428 CURRENT/5 STALE; 431 PARTIAL dependency/2 UNKNOWN; 3 zero-edge), 56 VIEW/59 unresolved refs classified unchanged; 84 PAGE (all PARTIAL; 82 VISUAL_NOT_TESTED/2 BLOCKED_RENDER; 84 NOT_RUN); 176 distinct direct PAGE→VIEW targets, 257 VIEW without direct PAGE edge; 3545 UI-ELEMENT across 34 shards (3485 VISUAL_NOT_TESTED/60 BLOCKED_RENDER).
### Unresolved reference classification
Each existing string classified exactly once; mixed gaps use dominant category, ownership indicates follow-up not closure or new issue. No deletion, new edges or IDs. Per-record classification in additional_evidence; freshness and source verification dates unchanged.
| Category | References | Follow-up units |
|---|---:|---|
| SOURCE_PATH_MISMATCH | 7 | A08/A12/A13 |
| SOURCE_CONTRACT_OR_PRODUCER | 16 | A08/A07/A09/A12 |
| POLICY_RUNTIME | 13 | A07/A09/A11/A13/A08 |
| REVERSE_GRAPH | 8 | A08/A12 |
| API_CONTRACT_DEFERRED | 14 | A12/A07/A08 |
| EXTERNAL_ASSET | 1 | A08/A13 |

### Acceptance inventory and next source tasks
- UI shard counts 01–34: 131, 55, 59, 48, 64, 520, 141, 100, 100, 17, 41, 152, 39, 104, 234, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 90, 50, 90, 119, 22, 46, 110, 113. 1896 records with direct PAGE dependency and 1649 without (many are component/VIEW-level records; absence of direct PAGE link is not an error or missing page). Per-shard census, not a DOM denominator. No assertion every page/element discovered.
- 84 PAGE IDs all CURRENT/PARTIAL; 176 unique VIEW references resolve; 257 VIEW have no direct PAGE reference. This includes partials, layouts, shared assets and genuine page candidates, not 257 missing pages. Candidate first group: customer daybreak/nightfall dashboard; payout index/request/confirm in both dashboards (reuse VIEW/UI evidence and establish producer routes); admin customer list/profile/add/edit/ledger and marketplace conversation. Register PAGE only when producer/route/role proven, retain STALE evidence for changed user list. Then admin card/top-up order pages and remaining route-view map gaps. Do not fabricate PAGE for modal/partial.
- STALE VIEW (5): `project/project/resources/views/admin/user_management/list.blade.php`, `project/project/resources/views/themes/dark/layouts/app.blade.php`, `project/project/resources/views/themes/light/partials/style.blade.php`, `project/project/resources/views/themes/light/sections/light_exclusive_card.blade.php`, `project/project/resources/views/themes/light/sections/light_top_up.blade.php`. Reconcile observed change separately; target unchanged. Dependency UNKNOWN (2): `project/project/resources/views/themes/dark/user/daybreak/payout/index.blade.php`, `project/project/resources/views/themes/dark/user/nightfall/payout/index.blade.php`. Zero-edge (3): `project/project/resources/views/admin/auth/passwords/change.blade.php`, `project/project/resources/views/errors/error.blade.php`, `project/project/resources/views/themes/dark/user/daybreak/profile/partials/password.blade.php`. Prior classification retained, not equivalent to unused.
- VIEW visual census: 153 VISUAL_NOT_TESTED, 6 BLOCKED_RENDER, 274 unset; runtime 81 NOT_RUN, 352 unset. Unset is not PASS. TEST across two shards: 211 total (161 PENDING, 49 PARTIAL, 1 BLOCKED), no VERIFIED_TEST; includes earlier isolated fixture results, not whole-app acceptance. Do not multiply pages by all roles/themes indiscriminately. Actual page×theme×locale×role×viewport and state coverage unknown.
- Acceptance gates still open: PAGE identity and UI completeness, source delta/freshness, asset classification/consumers, reverse/dynamic graph, design/accessibility/locale/functional fixtures, full validator and independent review. A09 may proceed after remaining source blockers are addressed or explicitly assigned without claiming A08 closed. No scope change.
- Scoped JS validation: 433 VIEW and 84 PAGE parsed together, required VIEW fields, unique VIEW IDs/aliases/paths/reference lists, CURRENT SHA, no self-edge, all PAGE→VIEW targets present, 377 unrelated VIEW unchanged; 34 UI shards read separately at same pinned parent, counts and within-shard ID uniqueness checked; cross-shard UI ID uniqueness and global refs not certified. Full Python validator NOT_RUN (no complete local checkout). No PHP/DB/HTTP/route:list/browser/RTL execution or test promotion.
- Next A08-N10n18: customer dashboard/payout PAGE identities and reuse existing UI rows, starting with HomeController::index and PayoutController index/payout/confirmPayout and respective routes. Then admin customer/marketplace/order PAGE candidates. Keep A08 PARTIAL.

## A08-N10n18 — dashboard/payout PAGE and UI census
2026-12-05 UTC | parent `bc065ca9d59fec7975559f3c570eb07ec388a211` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE and 91 UI-ELEMENT new; 4 VIEW enriched with 20 registered edges; PAGE 84→88, UI 3545→3636, VIEW 433. [الدليل](../05-pages/customer-dashboard-payout-ui-map.md). Scoped JS validation: parsed 433 VIEW/84 existing PAGE, endpoint-03 and file-01; new IDs and references checked against these inventories; 4 changed VIEW, other 429 unchanged. Prior 34 UI shards scanned at pinned parent for matching target paths/IDs (no matches); no full cross-shard validator. Full Python validator NOT_RUN (no complete local checkout); no PHP/DB/HTTP/browser/RTL/provider/financial execution. New UI groups are semantic source census, not complete DOM/visual coverage. 56 VIEW/59 refs unchanged; 2 payout index dependency UNKNOWN→PARTIAL; new PAGE unresolved conditional confirmation contract. Next N10n19.


## A08-N10n19a — customer account PAGE/UI reconciliation
2026-12-05 UTC | parent `5532667eaa7b68fb74153ec7ccf2c27ee0794934` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 PAGE and 88 UI-ELEMENT new; 5 VIEW enriched with 29 new registered edges; PAGE 88→93, UI 3636→3724, VIEW 433. A08 PARTIAL. 
 [الدليل](../05-pages/admin-customer-ledger-map.md). Scoped JS validation: 88 existing PAGE + 100 VIEW in view-02 + endpoint-09 + file-01 parsed; new IDs and all new references checked, 88 new UI IDs unique within new shard; 35 existing UI shards scanned by target namespace before write; other 95 VIEW in shard unchanged; full cross-shard uniqueness, global doc links and Python validator NOT_RUN (no complete local checkout). Next A08-N10n19b: remaining customer histories and activity; marketplace/orders after that.


## A08-N10n19b1 — admin customer transaction/payment histories
2026-12-05 UTC | parent `ad3c1650de056c97009f01cf80432941bd5ced6a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 2 PAGE and 41 UI-ELEMENT new; 2 VIEW enriched with 9 registered edges; PAGE 93→95, UI 3724→3765, VIEW 433. A08 PARTIAL.
 [الدليل](../05-pages/admin-customer-ledger-map.md). Scoped JS validation: pinned parent 93 PAGE/100 VIEW in view-02/47 endpoint-09/file-01 and latest 88 UI records parsed; new IDs, new dependency targets, scope and state checked. Prior N10n19a scanned 35 older UI shards for entire admin/user_management namespace; those were not rescanned here. Global uniqueness/references/doc links and Python validator NOT_RUN (no complete checkout). No PHP/DB/HTTP/route:list/browser or financial execution. Next A08-N10n19b2.


## A08-N10n19b2 — admin customer order/KYC/activity/mail PAGE/UI
2026-12-05 UTC | parent `42d3742b7781b531cdbf2ffbf47ff874040800f9` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 7 PAGE and 116 UI-ELEMENT new; 7 VIEW enriched with 46 registered edges; PAGE 95→102, UI 3765→3881, VIEW 433. A08 PARTIAL.
 [الدليل](../05-pages/admin-customer-ledger-map.md). Scoped JS validation: pinned parent 95 PAGE/100 VIEW in view-02, endpoint-02/09/10/11, file-01, latest UI shards 36–37 parsed; new IDs, dependency targets, source ranges and write scope checked. Earlier 35 UI shards scanned for namespace in N10n19a and not rescanned here. Global uniqueness/references/doc links and Python validator NOT_RUN (no complete checkout). No PHP/DB/HTTP/route:list/browser/queue/mail or financial execution. Next A08-N10n20a: admin marketplace/order PAGE/UI reconciliation.


## A08-N10n20a — admin marketplace PAGE/UI reconciliation
2026-12-05 UTC | parent `df263c41364af14cfe9c471a70589775918404a0` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 7 PAGE and 150 UI-ELEMENT new; 7 VIEW enriched with 44 registered edges; PAGE 102→109, UI 3881→4031, VIEW 433. A08 PARTIAL.
 [الدليل](../05-pages/admin-module-marketplace-map.md). Scoped JS validation: 102 PAGE/100 VIEW in view-02/endpoint-11/file-01 parsed; all 38 existing UI shards (3881 rows) checked at pinned parent for market namespace and new PAGE prefix, zero matching rows; uniqueness checked within two groups 01–19 and 20–38, not cross-group globally. New IDs, references, range bounds, state and docs-only write scope checked. Full Python validator/global links/runtime NOT_RUN (no complete checkout). Next A08-N10n20b: admin topup/card orders PAGE/UI reconciliation.


## A08-N10n20b — admin card/topup order PAGE/UI reconciliation
2026-12-05 UTC | parent `0284638f02ac126bc1840c0e20725921a634e691` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE and 130 UI-ELEMENT new; 4 VIEW enriched with 49 registered edges; PAGE 109→113, UI 4031→4161, VIEW 433. A08 PARTIAL.
 [الدليل](../05-pages/admin-module-orders-map.md). Scoped JS validation: 109 PAGE, view-01/02, endpoint-02/09/10, file-01 parsed; all 39 prior UI shards (4031 rows) checked for target namespace and PAGE prefix, zero matches. New IDs, dependency targets, source range bounds, state and docs-only write scope checked. Global uniqueness/doc links and Python validator NOT_RUN (no complete checkout). No PHP/DB/HTTP/browser/financial delivery or notification execution. Next A08-N10n21a: global financial administration PAGE/UI.


## A08-N10n21a — global financial PAGE/UI
2026-12-07 UTC | parent `eba401da71af3da947d6af92d391a65f9329189e` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE and 135 UI-ELEMENT new; 4 VIEW enriched with 60 registered edges; PAGE 113→117, UI 4161→4296, VIEW 433. A08 PARTIAL.
Scoped JS: 113 PAGE, view-01/02, endpoint-02/09/10, file-01/03/04 parsed; 40 existing UI shards (4161 rows) checked for source paths/new PAGE prefix, zero matches. New IDs, dependency targets and source range bounds checked. Full Python validator/global links/cross-shard uniqueness NOT_RUN (local checkout unavailable; DNS failed). All 4 Blade blobs match observed deployment; controller/route observed drift not rechecked. PHP/DB/HTTP/route:list/browser/financial execution NOT_RUN. Next A08-N10n21b.
[الدليل](../05-pages/admin-customer-ledger-map.md).


## A08-N10n21b — financial method settings PAGE/UI
2026-12-08 UTC | parent `c7285bcb17b3ebccf925e0586129eb9e02d2b66d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 9 PAGE and 282 UI-ELEMENT new; 9 VIEW enriched with 72 registered edges; PAGE 117→126, UI 4296→4578, VIEW 433. A08 PARTIAL.
Scoped JS: 117 PAGE, view-01/02, endpoint-08/10, file-01/03/04 parsed; 41 existing UI shards (4296 rows) checked for source paths/new PAGE prefix, zero matches. New IDs, dependency targets and source range bounds checked. All 9 Blade blobs match observed deployment; controller/route observed drift not rechecked. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/financial execution NOT_RUN. Asset references not found in scoped registry shards (not a missing-file claim): [["payment_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file.svg"],["payment_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file-light.svg"],["payout_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file.svg"],["payout_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file-light.svg"],["payout_methods/withdraw_days","FILE:project/project/assets/admin/img/day-off1.png"]] Next A08-N10n22a.
[الدفع](../05-pages/admin-support-website-map.md) و[السحب](../05-pages/admin-kyc-payout-map.md).


## A08-N10n22a — admin KYC PAGE/UI
2026-12-08 UTC | parent `95873fdf19566b5a0b93abcfa5210f009f8d070c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 PAGE and 152 UI-ELEMENT new; 5 VIEW enriched with 45 registered edges; PAGE 126→131, UI 4578→4730, VIEW 433. A08 PARTIAL.
Scoped JS: 126 PAGE, view-01, endpoint-09/10, file-01/03/04 parsed; 42 existing UI shards (4578 rows) checked for KYC source paths/new PAGE prefix, zero matches. New IDs, dependency targets and source range bounds checked. All 5 Blade blobs match observed deployment; controller/route observed drift not rechecked. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/storage/notification NOT_RUN. All listed asset IDs resolved. Next A08-N10n22b.
[الدليل](../05-pages/admin-kyc-payout-map.md).


## A08-N10n22b — admin support and notification reconciliation
2026-12-08 UTC | parent `6fd55444ef31842a3d7c6f052fdb4120f008141f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 2 PAGE and 82 UI-ELEMENT new; 2 VIEW enriched with 25 registered edges; 1 existing header VIEW and 8 existing UI-ELEMENT enriched (10 UI edges), no new notification PAGE. PAGE 131→133, UI 4730→4812, VIEW 433. A08 PARTIAL.
Scoped JS: 131 PAGE, view-01/02, endpoint-08/09, file-01/03/04, ui-element-12 parsed; 43 existing UI shards (4730 rows) checked for support paths/new PAGE prefix (zero) and header (41 existing, reused). New IDs, dependency targets and source range bounds checked. 3 Blade + 2 controllers + admin.php + custom-filepond.js + 2 events (9 blobs) match observed deployment. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/storage/notification/broadcast NOT_RUN. All listed asset IDs resolved. Next A08-N10n23a.
[الدليل](../05-pages/admin-support-website-map.md).


## A08-N10n23a — CMS page gap reconciliation (existing inventory)
2026-12-08 UTC | parent `97b2cf7f897239dc646bd5d733957aaa35170892` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 existing PAGE and 5 existing VIEW reconciled, 15 of 90 existing UI-ELEMENT enriched; 42 PAGE + 53 VIEW + 28 UI registered edges added; no new PAGE/UI/VIEW. PAGE 133, UI 4812, VIEW 433 unchanged. A08 PARTIAL.
Scoped JS: 133 PAGE, view-01, endpoint-03/08, file-01/03/04 and ui-element-29 parsed; 44 existing UI shards (4812 rows) scanned for five paths and CMS page prefixes; exactly 90 matches in shard29, zero elsewhere. Stable IDs retained; added references checked against registry and existing UI counts. 5 Blade + 2 controllers + admin.php + 2 models + Frontend/Translatable traits + hs-file.min.js (13 blobs) match observed deployment. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/storage/public render/indexing NOT_RUN. Listed new asset references resolved. Next A08-N10n23b.
[الدليل](../05-pages/admin-support-website-map.md).

## A08-N10n23b
2026-12-08 UTC | parent `4122645ba584e1644a949b630651cddca4f9a4fb` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL. 4 PAGE + 5 VIEW + 17 existing UI-ELEMENT enriched; 39 PAGE + 52 VIEW + 58 UI edges added. No new PAGE/UI/VIEW IDs. PAGE 133 / VIEW 433 / UI 4812 last recorded totals unchanged; no new test. U158/U159 source-only issues; W04/U02/U142–144 remain. Scoped JS parsed 890 records in 6 shards; unique IDs within scope, added dependencies resolved, no self-edges, row counts unchanged, cursor checked. Full Python validator/global registry links NOT_RUN (no local checkout). Target→observed compare 11 commits/12 changed paths; none of 22 selected controller/model/helper/provider/config/route/Blade paths in diff. Diff-based parity, not independent blob comparisons. Public nav/footer documented as readers; their registry rows not changed in this scoped batch. No PHP/DB/HTTP/browser/storage/route:list. [الدليل](../05-pages/admin-support-website-map.md). Next A08-N10n24a.

## A08-N10n24a1
2026-12-09 UTC | parent `4c780861452f4e74fb1cbc3074764dccad0d43a8` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. 4 existing VIEW enriched, 24 registered indirect menu model/table edges; no new IDs. 624 rows in view-03/05, file-01, table-01 parsed; scoped IDs, aliases, required fields, reference lists, CURRENT SHA and new dependency targets checked; 4 changed VIEW rows only. 9 target/observed blob SHA pairs equal. Full Python validator/global references NOT_RUN (no full local checkout); PHP/DB/HTTP/browser/RTL NOT_RUN. A08 PARTIAL. [الدليل](../05-pages/admin-support-website-map.md). Next A08-N10n24a2: existing Control Panel PAGE/VIEW/UI gaps.

## A08-N10n24a2
2026-12-09 UTC | {"page-01":3,"view-01":3,"ui-element-28":10,"ui-element-31":11,"setting-01":10} changed rows; {"page-01":23,"view-01":26,"ui-element-28":20,"ui-element-31":17,"setting-01":20} new edges; 1017 scoped rows parsed; no new identities. 11 target/observed blob pairs equal (3 Blade, controller, admin routes, model, Kernel, schedulelist, generalsettings, API HomeController and API routes). Full Python/global registry validation NOT_RUN; PHP/DB/HTTP/browser/scheduler NOT_RUN. A08 PARTIAL. [Evidence](../05-pages/admin-control-panel-map.md). Next A08-EXIT: inventory-based bounded exit sweep, then A09, retaining unresolved acceptance blockers.

## A08-EXIT-01 — حصر نهائي موجه للفجوات لا إعلان إغلاق
2026-12-09 UTC | parent `392913363a9f3a25b654b86d80e6378ccd268d8e` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL. رأس railway-deployment ما زال observed. جرد كامل للأجزاء المسجلة PAGE (1) وVIEW (5) وUI-ELEMENT (44)، وليس جرداً مستقلاً لكل عنصر في شجرة المصدر. لا إعادة تحليل N10n24a1/a2.

| المقياس | PAGE | VIEW | UI-ELEMENT |
|---|---:|---:|---:|
| الصفوف المقروءة |133|433|4812|
| PARTIAL |133|433|4812|
| CURRENT |132|428|4780|
| STALE |1|5|32|
| dependency_state PARTIAL |133|433|4812|
| صفوف unresolved_dependencies |6|56|0|
| مراجع unresolved_dependencies |7|59|0|
| VISUAL_NOT_TESTED |131|غير مقاس لهذا النوع|4752|
| BLOCKED_RENDER |2|غير مقاس لهذا النوع|60|
| runtime_result NOT_RUN |133|غير مقاس لهذا النوع|1928|
| runtime_result غائب (ليس PASS) |0|غير مقاس لهذا النوع|2884|

UI shards 01–15: 1805 (1745 VISUAL_NOT_TESTED/60 BLOCKED_RENDER; 111 NOT_RUN/1694 absent runtime_result), 16–30: 1449 (259 NOT_RUN/1190 absent), 31–44: 1558 (1526 CURRENT/32 STALE; 1558 NOT_RUN). تحقق التفرد داخل كل مجموعة على حدة (1805/1449/1558 IDs) وداخل PAGE+VIEW (566 IDs). لا ادعاء تفرد عبر المجموعات أو تحقق كامل لمراجع السجل خارج PAGE→VIEW. 237 هدف VIEW مباشر مميز من PAGE، جميعها موجودة في VIEW؛ 196 بلا حافة مباشرة (103 admin، 49 dark، 32 light، 12 أخرى). غياب حافة PAGE ليس غياب صفحة: includes/modal/partials/layouts/payment templates قد تكون مستهلكة غير مباشرة؛ لا تولّد PAGE من المسار. لا نسبة إنجاز من 5378 صفًا مختلطًا.

### توزيع الـ196 مرشحًا بحسب المسار (لا تصنيف وظيفي نهائي)
- Admin 103: auth 2، campaign 1، card 12، category 2، control_panel 9، coupon 3، currency 2، delete-modal 1، email_controls 2، frontend_management 2، language 9، layouts 5، notification_templates 9، partials 5، plugin_controls 6، review 1، sms_controls 3، storage 2، subscribe 1، templete 1، topUp 11، translate_controls 2، user_management 12.
- Dark 49: layouts 3، partials 26، sections 13، user 7. Light 32: auth 1، layouts 2، partials 15، sections 14. Other 12: banned 1، components 2، email 1، empty 1، errors 1، instruction-page 1، layouts 2، mobile-payment 1، plugins 1، seo 1.

### حزم الاستكمال المصدرية وحدودها
| الحزمة | نطاق مرشح من الأرقام أعلاه | إجراء ومعيار انتقال |
|---|---|---|
| A08-EXIT-CATALOG | admin card 12 / category 2 / topUp 11 / review 1 | route→controller→Blade؛ تمييز الصفحات عن modals/partials؛ ربط الصفحة والعناصر القائمة أو إنشاء هوية مثبتة فقط، استكمال actions/stock/permissions وإحالة runtime إلى A02/A03/A14 |
| A08-EXIT-CUSTOMER-SHARED | dark user 7، admin user_management 12، admin/auth 2، shared layouts/partials and other fragments | تحديد صفحات سجل الطلبات الفعلية في dashboard variants، مستهلكو المكونات لا صفحات وهمية؛ مراجعة remaining source-contract blockers من IDs القائمة لا إعادة مسح كافة UI؛ مراجعة حواف الثيمات المشتركة وملفات STALE دون تغيير target؛ تسجيل الباقي غير المثبت بأدلة وحدود بحث |
| A09 | control_panel 9، frontend_management 2، language 9، translate_controls 2، currency 2، plugin_controls 6، storage 2 (الأخيران مع A13) | إعدادات/محتوى/ثيم/ترجمة، writer/reader/validation/cache وPAGE/UI في الحزمة المالكة، currency مع A06؛ no duplicate records |
| A10 | campaign 1، coupon 3، subscribe 1 | ربط routes/CRUD/UI/rules/expiry وتسويق، subscribe مع A11 عند ثبوت عقد القناة |
| A11 | email_controls 2، sms_controls 3، notification_templates 9، email 1، templete 1 (تحديد وظيفة الأخير من المصدر قبل الإسناد النهائي) | قنوات وقوالب وخصوصية وفشل وUI، مع A09 للإعدادات |
| A12/A13/A14 | mobile-payment/root/payment resolver، missing producer/runtime assets، 32 UI و5 VIEW و1 PAGE stale، الاختبارات غير المنفذة | تحقق العقد الفعلي والـruntime والتغطية الشاملة وبيئة معزولة؛ إعادة تصنيف عند دليل فقط. لا استثناء للقبول ولا حذف من remaining_units |

هذه حزم نطاق وليست مقامات مستقلة أو مجموعًا إضافيًا للـ196؛ shared components قد تتقاطع. يجب تثبيت مصدر producer لكل مرشح؛ لا تسند جميع مرشحي other أو layouts إلى مرحلة أخرى دون إثبات. الانتقال إلى A09 بعد حزمتي A08 أعلاه وتوثيق الموانع المعروفة والاختبارات المتبقية، لا إعلان VERIFIED.

### دليل المصدر للتركيز في الحزمة التالية
- [admin-module.php L39–135](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L39-L135): category CRUD/list/search؛ top-up list/store/edit/seo/sort/status/delete/services؛ Card/Service/Code groups. [L163–195](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L163-L195): review/coupon/campaign. الـroute المصدرية تثبت المرشحين لا عدد صفحاتها؛ قراءة controllers إلزامية.
- [user-module.php L13–19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/user-module.php#L13-L19): topUp/orders وcard/orders مع module middleware؛ تحقق Daybreak/Nightfall controller resolver قبل PAGE. المسار routes/user.php غير موجود (404)؛ الصحيح routes/module/user-module.php من جرد دليل routes. [frontend-module.php L17–43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L17-L43): مسارات الكتالوج العامة موجودة؛ لا إعادة حصر صفحاتها السابقة.
- تطابق blob SHA للملفات الثلاثة target/observed: admin-module 96d354f2ab6db94c1c951d3a6dcdc8e6a7365979؛ user-module 8d172cff6df1937eadc6123297670f850785e66d؛ frontend-module 0a386e8c5bd4ea15d7a3b448d2c5b98fbaa019e5. ليست مطابقة كل التطبيق.
- الـ3 VIEW صفر حواف: admin/auth/passwords/change (extends admin.layouts.master L1، route admin.home L10 وadmin.change.password L25، ما زال resolver غير مثبت)؛ errors/error (L1–5 يعرض validation error bag، reverse consumers غير مثبتة)؛ dark/user/daybreak/profile/partials/password (blob فارغ، e69de29bb2d1d6434b8b29ae775ad8c2e48c5391، الدليل السابق N10n11 موجود، لا ادعاء عدم الاستهلاك). لا مشكلة جديدة ولا إعادة كتابة سجل مُصالح بلا دليل إضافي.
- STALE محفوظة: admin/user_management/list؛ dark/layouts/app؛ light/partials/style؛ light/sections/light_exclusive_card وlight_top_up؛ PAGE admin-customer-list. لا تبديل target SHA، راجع [SOURCE-DELTA](SOURCE-DELTA.md) و[A08-VIEW-FRESHNESS-RECONCILIATION](A08-VIEW-FRESHNESS-RECONCILIATION.md). 6 PAGE unresolved: customer-product-collection (2)، legacy password change، legacy email link verification، payout-confirm، admin-customer-list، admin-customer-profile (كل منها 1). 56 VIEW/59 refs تبقى؛ التصنيف التاريخي N10n17 لا يُكرر؛ لا حذف strings أو ادعاء حلها.
- اختبار قبول مشترك A14: render + role/route:list + AR/EN/RTL/LTR/theme/360–768–1440 + empty/errors/keyboard + safe mocked provider + source target/observed reconciliation؛ [TEST-MATRIX](../13-testing/TEST-MATRIX.md) مرجع الاختبارات القائمة. Full Python validator NOT_RUN (no full local checkout); PHP/HTTP/DB/browser NOT_RUN. A08 PARTIAL.

## A08-EXIT-CATALOG
2026-12-09 UTC | 13 new PAGE, 329 new UI-ELEMENT, 26 existing VIEW classified/enriched; 161 new VIEW edges; PAGE 133→146, VIEW 433 unchanged, UI 4812→5141. All PARTIAL. 44 prior UI shards/4812 rows checked for scoped paths and new PAGE prefix (zero); 1195 scoped PAGE/VIEW/FILE/ROUTE/DB rows parsed; new IDs/dependencies/range bounds checked. Target→observed compare ahead 11 commits/12 changed paths, none among 26 Blade/7 controllers/admin-module.php. Diff-based parity only. Full Python/global validation/runtime/browser NOT_RUN. Existing VIEW edges outside scope retained: 0. 26 candidates: 13 proven producer pages and 13 included components. Dynamic UI/visual/runtime gaps remain. [الدليل](../05-pages/admin-module-catalog-exit-map.md). Next A08-EXIT-CUSTOMER-SHARED.

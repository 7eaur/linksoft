# كل صفحة وإجراء وحقل ودور وثيم وعقد الإدخال والإخراج

المالك: T3 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PREPARED — لا نتائج فحص حتى الآن.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `page_id,route,role,view,components,forms,inputs,outputs,states`.

## السجلات الموثقة
لا توجد سجلات بعد. أضف سجلات ثابتة المعرف مرتبطة بالمصدر وأرقام الأسطر والأدلة؛ استخدم ملفات تفصيلية عند طول السجل واربطها هنا. لا تستبدل معلومات أخرى أو تعتبر هذا القالب نتيجة.

## دفعة 01 — PARTIAL
[نجاح وفشل الدفع والحظر وغياب المحتوى](../06-components/frontend/root-views-batch-01.md)؛ عقود المسارات معلقة.

## دفعة 02 — PARTIAL
[مصادقة الإدارة](admin-auth-batch-02.md): login/change/confirm/email/reset، الحقول والأحداث وعقود المسارات.

## CARDS-STOCK-02 — PARTIAL
[T3-CARDS-STOCK-02: دورة الأكواد](admin-card-code-lifecycle.md)؛ إضافة/استيراد/تصدير/نموذج CSV/حالة/حذف، العقود والحالات والحقول.

## CARDS-STOCK-02 — تكملة الاعتماديات
[حقلا التاريخ ومسار الإدارة في Basic Controls](../06-components/frontend/card-code-dependencies.md)؛ دراسة جزئية للقالب، وليس كامل شاشة الإعدادات.

## A02-N02 — PARTIAL
[دفع البطاقة في الثيمين](card-checkout.md)؛ [طلبات العميل في تخطيطي الحساب](customer-card-orders.md)؛ [تفاصيل طلب الإدارة](admin-card-order-detail.md)؛ [دورة مخزون الإدارة](admin-card-code-lifecycle.md). المعرفات الفعلية في registry، لا تعتبر القوالب الجزئية صفحات مستقلة.

## A02-N03 — PARTIAL
[قائمة إدارة طلبات البطاقات](admin-card-orders-list.md)؛ بحث/إحصاء/عرض المنتجات/حالات/تأكيد، [عقود الإجراءات](../10-integrations/contracts/ADMIN-CARD-ORDER.md).

## A08-N01 — جرد الواجهات المصدرية (PARTIAL)
2026-12-03 UTC | المالك: محلل التوثيق | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت | parent 26e011083e4dcc06dbe69e7ce539f7ea86b8601f | STATIC_ONLY.
الجرد الحالي في [مطابقة VIEW](../14-audit/VIEW-ROW-RECONCILIATION.md)؛ 433 قالب Blade متعقبًا، 181 إدارة، 144 dark، 66 light، 42 خارج هذه المجموعات. dark/user/daybreak=36 وdark/user/nightfall=31 قالبًا؛ لا مجلد user مقابل تحت light. لا تستنتج أن light غير متاح للحساب؛ افحص اختيار getDash/template والـroute والـcontroller. 97 قالبًا تقع تحت مسارات partials/layouts/components/email (تصنيف اسمي أولي)، وsections وغيرها مكونات مرشحة أيضًا؛ لا يُعتبر الباقي عدد صفحات مستقلة. VIEW وليس PAGE هو المقام المثبت حاليًا. رقم 433 لا يعني 433 شاشة.
الأغلفة الأربعة وموقع الأصول ومسار Firebase/Vite في [مصفوفة الأثر](../06-components/IMPACT-MATRIX.md). الخطوة التالية A08-N02: تحليل اختيار الثيم/لوحة الحساب وربط الأغلفة وpartials/sections وملفاتها المشتركة؛ ثم route→view→page والحقول ومستهلكي JS/CSS والحالات. لا إعادة تحليل صفحات A02/A03/A04/A07 إلا لفجوات أو فرق مصدر. كل نتائج العرض VISUAL_NOT_TESTED.

## A08-N02 — الأغلفة والملاحة
وثقت عقود ثيم المتجر ومظهر الإدارة وتخطيط حساب العميل Daybreak/Nightfall و20 VIEW في [مصفوفة الأثر](../06-components/IMPACT-MATRIX.md). هذه مكونات مشتركة وليست 20 صفحة مستقلة؛ التغطية الفعلية للصفحات والحقول تبقى PARTIAL. لا نتيجة بصرية.

## A08-N03 — التفاعلات والـRTL
[مصفوفة الأثر](../06-components/IMPACT-MATRIX.md) توثق CSS/JS لتخطيطي الحساب، مظهر Daybreak المحلي، القوائم وdatepicker/select2/slider، وتهيئة الرسم المتعارضة في Nightfall. Light dashboard assets موجودة دون consumer مثبت. لا تساوي الأصول صفحات أو نتائج تشغيل. التالي A08-N04 route→view→PAGE.

## A08-N04 — مسارات المتجر والحساب
[المصفوفة](web-route-view-map.md): 129 تعريفًا صريحًا في ثلاثة ملفات، 23 موجودة و106 جديدة، 100 VIEW فريدة مطابقة في مسح السجل؛ الفصل بين HTML/JSON/action/callback/dynamic/unknown. لا مقام PAGE نهائي ولا route:list. N05 الإدارة.

## A08-N05a — مصادقة الإدارة وحسابها ومؤشراتها والموظفون
[مصالحة الإدارة](admin-route-view-map.md): route→controller→VIEW/JSON/action؛ القوالب الجزئية والتسجيل الديناميكي والحقول الكاملة متبقية. لا قبول بصري أو وظيفي؛ مرجع التالي STATE.

## A08-N05b1 — إعدادات الإدارة والبنية المتصلة
[الواجهات والمسارات](admin-control-panel-map.md) و[كتّاب الإعدادات](../09-settings/control-panel-writers.md): حل طرق العرض والحفظ والتنزيل والحقول ومصفوفة العرض؛ جرد PAGE/كل UI-ELEMENT والمستهلكين العالميين غير مكتمل. مرجع الاستكمال STATE؛ لا قبول تشغيل/بصر.

## A08-N05b2 — قوالب الإشعارات والإضافات واللغة
[المصفوفة](admin-notification-language-map.md) و[كتّاب الحقول](../09-settings/notification-language-plugin-writers.md): ربط routes بالقوالب وWeb AJAX/redirect وmodals، وفصل معاينة الترجمة عن الحفظ، مع اختبارات معلقة. لا مقام PAGE نهائي أو قبول بصري.

## A08-N05c1 — الدعم وطرق الدفع وإدارة الموقع
[المصفوفة](admin-support-website-map.md) و[عقود المصدر](../04-modules/controllers/admin-support-website-contracts.md): ربط العرض/البيانات/actions والتعريف المكرر، مع إعادة استخدام عقد سعر الصرف و A06/A07. لا مقام PAGE نهائي أو نجاح بصري/وظيفي.

## A08-N05c2a — المستخدمون والسجلات والمشتركون
[المصفوفة](admin-customer-ledger-map.md) و[العقود](../04-modules/controllers/admin-customer-ledger-contracts.md): ربط 17 هدف VIEW و 13partial وفجوةقالب payout ،معفصل overlay المنشور عن target. success_message هنا return مستقلرغممجلد components. لا مقام PAGE نهائي أو قبولبصري.

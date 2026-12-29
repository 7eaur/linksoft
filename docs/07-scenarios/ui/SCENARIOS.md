# سيناريوهات التصفح والإدارة والنماذج والأزرار والتفاعل

المالك: T3 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PREPARED — لا نتائج فحص حتى الآن.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `scenario_id,page_id,actor,trigger,steps,input,response,state`.

## السجلات الموثقة
لا توجد سجلات بعد. أضف سجلات ثابتة المعرف مرتبطة بالمصدر وأرقام الأسطر والأدلة؛ استخدم ملفات تفصيلية عند طول السجل واربطها هنا. لا تستبدل معلومات أخرى أو تعتبر هذا القالب نتيجة.

## دفعة 01 — PARTIAL
[الأدلة](../../06-components/frontend/root-views-batch-01.md): locale-switch يرسل route(language,target)؛ page-header يبدل statsSection ويحفظ statsVisible محليًا؛ صفحات الدفع تعرض النتيجة ولا تنفذ الدفع.

## دفعة 02 — PARTIAL
T3-S-AUTH-01: guest → login → validation/guard → dashboard أو error. T3-S-AUTH-02: طلب الاستعادة → broker/mail → flash؛ T3-S-AUTH-03: token/email → reset → validation → login. [الأدلة والحالات](../../05-pages/admin-auth-batch-02.md).

## CARDS-STOCK-02 — PARTIAL
[T3-S-CODE-01..06](../../05-pages/admin-card-code-lifecycle.md): الإضافة والتصدير والنموذج والاستيراد وتغيير الحالة والحذف، حالات النجاح/الفشل/إعادة المحاولة. NOT TESTED.

## CARDS-STOCK-02 — تكملة
[سيناريوهات مسح الفلاتر وتحديد الصفوف والتأكيد وCSV واختبارات RTL](../../06-components/frontend/card-code-dependencies.md). لا نتائج متصفح.

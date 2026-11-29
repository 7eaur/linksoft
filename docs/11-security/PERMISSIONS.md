# الصلاحيات — T4 / PARTIAL
المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29 UTC | VERIFIED-SOURCE للطبقات التالية فقط.

| طبقة | القرار | الأثر | دليل |
|---|---|---|---|
| auth:sanctum | حماية المجموعات المعلنة | الهوية من auth؛ إعداد guard قيد الفحص | routes/api.php:33,55 |
| CheckStatusApi | يفحص حالة المستخدم والتحقق البريدي والهاتف و2FA؛ قد يرسل رمزًا ويحفظ المستخدم | 401 بلا مستخدم، 403 تعليق/2FA، أخطاء تحقق عبر ApiValidation؛ مراجعة اتساق الرفض مطلوبة | app/Http/Middleware/CheckStatusApi.php:23–73 |
| apiKYC | يقرأ أنواع KYC النشطة وسجلات المستخدم، يفحص وجود الأنواع وحالة الموافقة | رد failed أو تمرير؛ مراجعة اتساق سياسة الموافقات المتعددة | app/Http/Middleware/apiKYC.php:23–40 |
| ModuleApi | basicControl()->role يحدد التفعيل | failed إذا صفر؛ لا يثبت ملكية السجل | app/Http/Middleware/CheckModuleApi.php:20–26 |
| ValidateRequestData | Purify للمدخلات غير الملفات مع استثناءات محددة | ليس بديلًا عن validation/authorization | app/Http/Middleware/ValidateRequestData.php:18–32 |

المسارات العامة لا تحمل auth في تعريفاتها؛ تحقق controller مطلوب. صلاحيات الإدارة والملكية لكل مورد غير مكتملة. نتائج المخاطر التفصيلية الحساسة لا تنشر في مستودع عام؛ راجع طلبات الفحص الدفاعي في state/T4/findings.md.

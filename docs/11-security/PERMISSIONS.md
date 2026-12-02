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

## A03-N07 — حراس الكتالوج والشراء (SOURCE_ONLY)
[RouteServiceProvider L33-L49](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/RouteServiceProvider.php#L33-L49) يركب /api مع api group، وweb/admin/module routes مع web group؛ [Kernel L33-L84](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Kernel.php#L33-L84) web: session/Language/CSRF/ValidateRequestData/Preview وغيرها، API throttle/bindings/ValidateRequestData. لا إثبات configuration الحية.
| النطاق | الحراس المثبتون في تعريف route | المرجع |
|---|---|---|
| إدارة الفئات | auth:admin وdemo؛ لا permission module إضافية في المجموعة المقروءة | [admin-module L22-L49](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L22-L49) |
| إدارة TopUp / Card | auth:admin/demo + permission:Direct Top Up أو Card | [L51-L135](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L51-L135) |
| الطلبات الإدارية / الحملات والتقييمات | All Orders / All Marketing تحت نفس outer group | [L138-L195](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L138-L195) |
| Web catalog وAJAX | maintenanceMode؛ تفاصيل/قائمة عامة، شراء وسلة وتقييم ضمن auth | [frontend-module L11-L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L11-L61) |
| Web سجل الطلبات | maintenanceMode/auth/userCheck/kyc + module:card/top_up | [user-module L11-L16](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/user-module.php#L11-L16) |
| API campaign العام | api group بلا auth معلن للمسار | [api L48-L55](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L48-L55) |
| API catalog/get-campaign/شراء | auth:sanctum + CheckStatusApi + apiKYC؛ make-order/payment يضيف ModuleApi للنطاق، ليس كل مسارات القراءة | [api L55-L74](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L55-L74) و[L151-L201](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L151-L201) |
[AdminAuthorizeMiddleware L16-L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/AdminAuthorizeMiddleware.php#L16-L27) يقرر وفق role.permission؛ غياب قائمة صلاحيات يحتاج تحقق سياسة الإدارة المقصودة، لا افتراض جميع الأدوار. [Demo L16-L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/Demo.php#L16-L24) يقيد طرق تعديل معينة وفق IS_DEMO. [Module web L17-L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckModule.php#L17-L25) 403 عند basicControl flag صفر؛ [Module API L20-L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckModuleApi.php#L20-L26) JSON error envelope دون HTTP status مخصص في الدالة. الاختلاف بين طبقات الشراء والقراءة/التاريخ ضمن D06؛ تحقق سياسة خادمية موحدة دون إثبات تجاوز عملي.
[KYC web](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/KYC.php#L20-L36) و[apiKYC](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/apiKYC.php#L23-L39) يفحصان الأنواع المطلوبة ووجود موافقة؛ سياسة تعدد الأنواع تحتاج تثبيت العقد واختبار المنع A07. [Rating](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/Rating.php#L17-L44) وتقديم التقييم Web/API: تطابق أهلية المنتج والطلب المدفوع يحتاج مراجعة defensive في A07؛ لا تفاصيل استغلال في Git عام. تحديث D06 لا ID أمني مكرر.

## A04-N02 — حدود تأكيد الدفع
[مرجع الدليل](../07-scenarios/business/order-payment-confirmation.md)؛ admin payment action تحت All Transactions وطلبات TopUp/Card تحت All Orders؛ لا تساوِ صلاحية الإدارة بسلامة انتقال الحالة. D06 يحتاج تحقق مستقل من إثبات الدفع والملكية والحالة ومطابقة المرجع/البوابة والمبلغ/العملة؛ لا تفاصيل استغلال أو اختبار حي.

## A05-N07 — حدود الحراس والتكاملات (SOURCE_ONLY)
[جرد Http](../10-integrations/topup-provider-source-scan.md) | source b405dd9107583929ea280e091a945f0ced4ccba8. Kernel global وWEB/API منفصلان؛ الحراس الحالية للعميل والإدارة والـmodule لا تعادل مصادقة مزود أو صلاحيات حسابه. راجع D06 لاتساق حالات الحساب والتحقق وتعدد الحراس/الأدوار وKYC، وA02 لاستثناءات CSRF. جميع FormRequest التسعة تسمح محليًا في authorize؛ يلزم إثبات صلاحيات المسار والمورد، ولا يُعد ذلك بمفرده ثغرة مثبتة. تحقق من اكتمال aliases وroute:list، وحدود proxy والمحتوى/تحويل المدخلات قبل تصميم callback موقّع؛ اختبارات رفض دفاعية معزولة فقط. لا تشغيل ولا تفاصيل استغلال؛ لا إغلاق A07.

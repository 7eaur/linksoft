# دفع طلب البطاقة — واجهتا المتجر
A02-N02 | المصدر b405dd9107583929ea280e091a945f0ced4ccba8 | 2026-12-01 UTC | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
الدور: عميل مصادق؛ route card.user.order وCardController::order. [عقد التنفيذ والدفع](../07-scenarios/business/card-stock-delivery.md). الواجهة ليست إثبات قبول الدفع.
- [Dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/frontend/card/order.blade.php) blob fe363de2cce1c1b9b78226b58e0966a7cf0416fc؛ [Light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/frontend/card/order.blade.php) blob eb6957c086d94d394e25e87b5e9f0318e8d0c0fa. قالبان منفصلان لا مجرد تغيير لون. @extends(template().layouts.app)، nice-select؛ اختلافات classes وأغلفة المظهر، عقد الوظائف متماثل ضمن المقروء. [الأغلفة](../06-components/frontend/root-views-batch-01.md).

| العنصر أو الدالة | الغرض والعقد | Dark / Light lines |
|---|---|---|
| paymentForm | POST مع CSRF ومعرف الطلب في query؛ gateway_id radio: المحفظة -1 افتراضيًا أو id البوابة الفعالة، اسم/وصف/صورة من gateway | 9–59 / 9–57 |
| ملخص الطلب | رقم الطلب، تاريخ إنشائه، الخصم، السعر، اختيار العملة، الرسوم، الإجمالي وزر الدفع | 161–223 / 157–219 |
| couponApply | حقل couponCode وزر Apply؛ Axios POST إلى المسار المشترك topUp.user.couponApply، يرسل utr وcouponCode. النجاح يعيد discount/amount/total_amount/message ويحدث العرض؛ الخطأ رسالة؛ الاستثناء console فقط | 351–381 / 347–377 |
| calculateAmount | يقرأ البوابة المختارة، يعيد إنشاء HTML؛ عند عرض <=991px يفتح Bootstrap modal ويملأ جسمه، وإلا يملأ side-bar. أعمدة col-lg-8/4 | 161–247 / 157–243 |
| supportCurrency | GET supported.currency بمعرف gateway؛ response.data قائمة العملات؛ عند غيابها fallback USD؛ nice-select update، hidden supported_currency ثم فحص المبلغ | 250–290 / 246–286 |
| change currency / checkAmount | GET deposit.checkAmount مع amount/selected_currency/select_gateway/amountType=yes؛ status يحدد amountStatus وNotiflix عند الخطأ؛ charge/payable_amount/currency إلى العرض | 292–332 / 288–328 |
| submitBtn / showCharge | محاولة ضبط disable/رسالة note وتنسيق الرسوم والإجمالي بمنزلتين | 334–349 / 330–345 |
| amountConvert / التهيئة | العملة من session أو basicControl؛ rate افتراضي1؛ تحويل رقمي بمنزلتين. ready يعيد تحديد المحفظة ويطلق click؛ calculateAmount مستدعاة أيضًا قبل ready | 148–155,383–389 / 144–151,379–385 |

### المكونات المشتركة وعقود التطوير
- القسيمة مشتركة بين البطاقة والشحن: [TopUpController::couponApply L265–314](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Frontend/TopUpController.php#L265-L314) يقرأ طلب المالك غير المدفوع، يمنع نفس القسيمة، يتحقق من الحالة والتاريخ والأهلية والحد، يكتب coupon_id/coupon_code/amount/discount ثم يرجع JSON. اسم المسار TopUp هنا ليس دليل خلل؛ التنفيذ يستقبل Order عام ويستعمل appliesTo؛ قواعد الأهلية التفصيلية A10. لا تكرر handler عند تعديل checkout دون مراجعة الشحن.
- [helpers L472–500](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L472-L500) يفرق بين currencyPosition (عملة النظام وتنسيق fractionNumber) وuserCurrencyPosition (عملة المستخدم وسعر الجلسة). قوالب الدفع تستخدم أيضًا صيغة JavaScript مستقلة؛ تعديل سياسة العملة يحتاج مراجعة المستهلكين، راجع SETTINGS-REGISTRY.
- [مكونات layout/locale](../06-components/frontend/root-views-batch-01.md) توفر lang/dir، CSS الثيم وlocalization.css؛ بيانات البوابة الديناميكية تأتي من DB، وليست ترجمة ثابتة مثبتة.
- وضع الحقول والتنسيق والمساحات والألوان النهائي يحتاج معاينة؛ لا screenshot مصطنع.

### ملاحظات موثقة
A02-UI03: submitBtn يستهدف #submitBtn و#note غير موجودين في القالبين؛ لا أثر تعطيل/ملاحظة محلي مثبت، الخادم يعيد التحقق في CardController. A02-UI04: اختلاف تنسيق المبلغ بين العرض الابتدائي المحول وفرع المحفظة الذي يعرض amountField الخام مع رمز الجلسة؛ التأثير مشروط بسعر صرف مختلف. A02-UI02: Note ورسائل القسائم/الأخطاء الثابتة لا تمر كلها عبر الترجمة. تفاصيل المشكلة والإصلاح المقترح في [KNOWN-ISSUES](../KNOWN-ISSUES.md).
تكرار تسجيل resize داخل calculateAmount وعدم إعادة نقل الملخص عند resize من listener وحده ملاحظة تحتاج تشغيلًا؛ سجل اختبار responsive في TEST-MATRIX ولا ادعاء تسرب أو عطل بصري.

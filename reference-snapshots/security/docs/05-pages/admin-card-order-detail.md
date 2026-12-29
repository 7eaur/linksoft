# VIEW:project/project/resources/views/admin/card/order/view.blade.php — تفاصيل طلب البطاقة
source_sha: b405dd9107583929ea280e091a945f0ced4ccba8; blob a4950693606d86d9e6d42ba889e4f988824bb60b; 2026-12-01 UTC; PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
[المصدر](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/card/order/view.blade.php) · [رحلة التسليم](../07-scenarios/business/card-stock-delivery.md). الدور: إدارة بصلاحية All Orders حسب routes/module/admin-module.php، لا إثبات إتاحتها لكل موظف.

| النطاق | العناصر والبيانات | المصدر |
|---|---|---|
| الرأس والتنقل | breadcrumb، رقم الطلب، مؤشر Paid والحالة: نقص/كامل/استرجاع | L8–30 |
| الإجراءات | قائمة خيارات تظهر للحالة 3؛ إكمال وإلغاء، نافذة تأكيد POST/CSRF | L39–60,270–309 |
| تفاصيل الطلب | وسيلة الدفع، الخدمات، الأكواد، حالة النقص، المبلغ | L77–142 |
| بيانات العميل | بطاقة المستخدم وعد الطلبات ومعلومات القسيمة والتواصل | L154–221 |
| نافذة الأكواد | hidden orderDetailsId، حقول passcode[] ديناميكية بعدد qty، تحديث وإغلاق ونسخ؛ نص النقص من stock_short | L241–268,311–357 |
| أخطاء | قسم أخطاء validation في نهاية القالب | L360 فما بعد |

البيانات تأتي من CardOrderController::view؛ الحقول والتصرفات الإدارية من codeSend/complete/cancel. مرجع المسارات الصحيح admin.orderCard.* في [admin-module](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L149-L157). مصدر عناصر Bootstrap/modal وjQuery/Notiflix ظاهر، نسخ المكتبات وإعداد الثيم والـlayout لم تُحصر هنا.

### نتيجة المصدر
- إجراءات الإكمال والإلغاء في هذا القالب مرتبطة بمسارات TopUp بدل Card، بينما مسارات البطاقة موجودة. الخلل في الربط مثبت من المصدر؛ نتيجة النقر الحية غير مختبرة. مرجع المشكلة A02-UI01 في KNOWN-ISSUES.
- أجزاء Blade تستخدم @lang/__; رسائل التأكيد والنقص والنسخ وplaceholder في JS ثابتة بالإنجليزية في L297–339، وكذلك أجزاء من نصوص حالة النقص. مرجع A02-UI02. لا إثبات أن كل مفتاح آخر مترجم.
- زر النسخ يعتمد Clipboard عبر execCommand، وحالات نجاح/فشل النسخ وبيانات الأكواد الفارغة وتبديل modal تحتاج فحصًا؛ لا عرض لقيم أكواد حقيقية في الوثائق.
- الفحص البصري للـRTL/LTR، اتجاه الأكواد، قراءة الأزرار، المسافات، التداخل، التركيز، الهاتف واللوحي والحاسوب غير منفذ. لا لقطات وهمية. تتبع layout/JS/CSS والألوان والخطوط ضمن A02-N02/A08، مع ربط سجلات المكونات الموجودة بدل التكرار.

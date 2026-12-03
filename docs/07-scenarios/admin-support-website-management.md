# A08-N05c1 — رحلات الدعم وتهيئة البوابات وإدارة الموقع

2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8 | parent 2de0e3f713325fdf8f3028e8f3d85a61724c728e | المالك: محلل التوثيق | PARTIAL / SOURCE_ONLY / NOT_RUN.

[المصدر](../04-modules/controllers/admin-support-website-contracts.md) و[الواجهات](../05-pages/admin-support-website-map.md) و[الصلاحيات](../11-security/PERMISSIONS.md). ROLE:admin و ROLE:admin-staff مع auth:admin/demo وصلاحية المجال. لم تنفذ رحلة بحساب حقيقي.

| الرحلة | البداية والهدف والانتقال | الخطأ والرجوع والأثر |
|---|---|---|
| JOURNEY:support-ticket-authorization — تكملة إدارية للهوية الموجودة | Tickets ثم filter و View ثم Reply بمرفق أو Close ثم back | missing id/validation ورفع فاشل وفشل قناة بعد commit ،حالة التذكرة وملكية التنزيل؛ S30/S31. لا سجل journey مكرر |
| JOURNEY:admin-payment-method-configuration | Automatic/Manual list ثم Edit أو Create Manual ،تعديل العملة/السعر/الحدود/الرسوم/fields/image/status/environment ،ثم Save أو sort/toggle | validation يرجع input ،فشل upload/DB وأزواجالمصفوفات؛ test/live أو active لا يثبت الدفع؛ F19 و S37 |
| JOURNEY:admin-cms-page-publishing | Pages ثم Create/Edit لغة، name/slug/content/sections/breadcrumb/status ،ثم Save و index و public link ؛ SEO خطوةإضافية | duplicate/reserved slug ، missing theme/language ،فشل media/DB/slug AJAX ؛ U14/U15/W10 ؛ public render والأرشفة غيرمختبرين |
| JOURNEY:admin-navigation-custom-links | ManageMenu ثم Add Custom Link بالاسم و URL ، Page type3 متاحة للسحب،ثم Header/Footer و Save ؛ Edit modal لغة أو Delete | الإضافة لا تدرج العنصر تلقائيًا في menu_items ؛فشل AJAX/URL/id/DB ،عزل الثيمين والكاش؛الرابطعام والاسم للغة |
| JOURNEY:admin-content-localization | Content{name} ثم Single لغة أو Add/Edit Multiple ،حقول config ووسائط، Save ثمالقائمة والصفحة العامة المستهلكة | schema غيرصالح 404 ، validation مع errActive ،فشل upload/details أو missing id ،تطابق type/name/language/theme ؛الوسائطقدتكونمشتركة ولا حفظ ذري مفترض |

أربع JOURNEY جديدة،والدعم له دليل إضافي في الهوية القائمة؛لا هوية مكررة لكلدور أوثيم أولغة. حالات النجاح والفشل والمنع والبيانات الفارغة والرجوع فيالاختبارات المعلقة. لا يقبل السلوك من flash success أووجودزر،ولا PHP/DB/HTTP/browser أو دفع أو رسائل فعلية.

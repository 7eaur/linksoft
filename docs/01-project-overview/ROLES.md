# الأدوار المعلنة والمثبتة؛ الصلاحيات الدقيقة في T4

المالك: T1 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة التاريخية: PREPARED قبل GOV-02.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `role_id,actor,entry_points,capabilities,limits,source`.

## السجلات الموثقة
## GOV-02 — حدود الأدوار المصدرية الأولية (PARTIAL)
مصدر b405dd9107583929ea280e091a945f0ced4ccba8. لا اختبار صلاحيات حية أو ادعاء اكتمال مصفوفة.
| الدور/الحد | الدليل والخيارات الأولية |
|---|---|
| الزائر | guest لصفحة الدخول؛ maintenanceMode على مجموعة الويب. [web.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L74-L80) |
| عميل الويب | guard web/session وUser model؛ auth ثم userCheck ثم kyc لمجموعات من الخيارات: التحقق، الملف، لوحة الحساب، المحفظة والسجل، الإشعارات، التذاكر، الإعدادات الأمنية وطلبات السحب. لا إثبات أن كل خيار مفعّل. [auth](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/auth.php#L38-L75) · [web](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L80-L160) |
| الإدارة | guard admin/session وAdmin model؛ auth:admin وdemo، مجموعات permission مثل Manage Staff وControl Panel وWebsite Management وUser Management. لا تفترض منحها لكل موظف. [admin](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L102-L172) · [الموقع](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L306-L346) |
| عميل API | auth:sanctum وCheckStatusApi لمجموعات من المسارات؛ وجود عميل هاتف فعلي يحتاج جرد مستقل. [API](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L55-L65) |
ربط الأدوار بمصفوفة الصلاحيات والرحلات والميزات والجداول واختبار حالات المنع ضمن A07/A12. هذه أدلة استكشافية وليست حصرًا للأدوار الفرعية. لا تعديل أو تجربة حساب حقيقي.
## A07-N01 — هوية الأدوار ومجالات التفويض
2026-12-02 UTC (03 محليًا) | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت | PARTIAL / STATIC_ONLY.
| ID | الفاعل والهوية | حدود الاستخدام |
|---|---|---|
| ROLE:guest | زائر بلا session مصادق؛ guest | تصفح عام ودخول/استعادة؛ ليس دور DB |
| ROLE:web-customer | User عبر web/session | لوحة العميل والتحقق وKYC والشراء والرصيد والدعم وفق الحراس |
| ROLE:api-customer | User عبر Sanctum | API bearer/هوية web بحسب config، لا إثبات عميل هاتف حي أو SPA |
| ROLE:admin | Admin عبر admin/session | حساب إداري، role_id وعلاقة Role؛ لا افتراض أنه مالك أو superadmin مسمى |
| ROLE:admin-staff | Admin مرتبط بدور ديناميكي | قائمة Role.permission وstatus، مجال تفويض حسب module؛ لا أسماء أدوار حية مثبتة |
دليل [auth](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/auth.php#L16-L81)، [Admin](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Admin.php#L13-L30) و[role](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Admin.php#L86-L89)، [Role](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Role.php#L13-L21)، [routes WEB](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L74-L160)، [API](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L33-L73)، [admin](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L87-L148). التمييز بين admin وstaff نطاق تفويض لا guard مستقل؛ null/empty role policy تحتاج تثبيت في [الصلاحيات](../11-security/PERMISSIONS.md). لا حصر حسابات أو قيم أدوار فعلية. الجهات الخارجية والعامل الآلي لا تُحسب كأدوار مصادق عليها دون إثبات عقودها في A07 لاحقًا.

## A07-N05 — تمييز الفاعلين عن الأدوار
2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8 | PARTIAL / STATIC_ONLY. تبقى ROLE الخمسة أعلاه دون إضافة أدوار افتراضية. البائع والمشتري سياقا User في رحلة السوق (JOURNEY:marketplace-ownership)، وموظف الدعم/مراجع KYC/المشرف سياقات تفويض ضمن Admin/Role، لا إثبات guard مستقل أو قيم أدوار حية. العامل الآلي فاعل غير تفاعلي: CodeSendBuyer وUserTrackingJob وUserNotificationTempletes كما في N03c2/N04a؛ يرث سياق السجل/المهمة وليس جلسة عميل؛ حدود enqueue والتنفيذ والإعادة وامتيازات التشغيل تحتاج A13/A12. مزود الدفع/البث/الإشعار هو حد ثقة خارجي وليس ROLE:api-customer؛ اعتماد توريد مستقل غير مثبت (JOURNEY:provider-principal-boundary). راجع [الصلاحيات](../11-security/PERMISSIONS.md) وموانع قبول A07. لا دليل على وجود حسابات أو أدوار فعلية في الإنتاج.

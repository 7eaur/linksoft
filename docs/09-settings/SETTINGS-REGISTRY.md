# كل إعداد وموضع تعديله ومصدره وتأثيره وما لا يمكن تغييره من اللوحة

المالك: T3 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PREPARED — لا نتائج فحص حتى الآن.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `setting_id,ui,permission,input,default,storage,precedence,cache,impact`.

## السجلات الموثقة
لا توجد سجلات بعد. أضف سجلات ثابتة المعرف مرتبطة بالمصدر وأرقام الأسطر والأدلة؛ استخدم ملفات تفصيلية عند طول السجل واربطها هنا. لا تستبدل معلومات أخرى أو تعتبر هذا القالب نتيجة.

## دفعة 01 — PARTIAL
[مستهلكو basicControl](../06-components/frontend/root-views-batch-01.md): site_title, favicon_driver, favicon, primary_color, light_primary_color, dark_primary_color, analytic_status, measurement_id, tawk_status, tawk_id, fb_messenger_status, fb_app_id, fb_page_id, sender_email, contact_number, theme. التخزين والتحقق وقابلية التعديل معلقة.

## دفعة 02 — PARTIAL
T3-SET-AUTH-GOOGLE: google_recaptcha + google_recaptcha_admin_login + GOOGLE_RECAPTCHA_SITE_KEY (اسم فقط)؛ T3-SET-AUTH-MANUAL: manual_recaptcha + manual_recaptcha_admin_login؛ T3-SET-AUTH-DEMO: config demo.IS_DEMO؛ T3-SET-AUTH-PREFIX: basicControl.admin_prefix fallback admin. [المستهلكون والشروط](../05-pages/admin-auth-batch-02.md). مصدر تعديل اللوحة والتخزين والـcache غير محسوم.

## CARDS-STOCK-02 — PARTIAL
[T3-SET-CODE-DATETIME / PREFIX / RTL / THEME](../05-pages/admin-card-code-lifecycle.md): date_time_format في القائمة والتصدير، admin_prefix، locale/session rtl وtheme appearance؛ statsVisible محلي لا إعداد DB. مصادر تعديل اللوحة والتخزين والكاش معلقة.

## CARDS-STOCK-02 — مصدر الإعدادات
[T3-SET-CODE-DATETIME / PREFIX / THEME / RTL](../06-components/frontend/card-code-dependencies.md): UI/route/validation/DB/cache/refresh مثبتة لحقلَي التاريخ والمسار؛ DB defaults وwriter locale غير مستكملة.

## A02-N02 — إعدادات عرض الدفع والحساب
- theme: getTheme يقرأ session ثم basicControl.theme؛ template يفرض dark لمسارات user.*. مرجع إدارة الثيم السابق في FEATURES. لا تخلط بين ثيم المتجر وتخطيط الحساب.
- active_dashboard: UI writer HomeController::changeDashboard يقبل daybreak/nightfall ويحفظ user.active_dashboard؛ getDash fallback nightfall. route user.change.dashboard في web.php L109، تحديد عنصر الاختيار البصري لاحقًا. [المصدر](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/HomeController.php#L316-L332).
- currency: currency_rate/symbol/code في session، fallback من basicControl؛ currencyPosition وuserCurrencyPosition مختلفان في التحويل والموضع والتقريب. [helpers](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L472-L500). إعدادات is_currency_position/has_space_between_currency_and_amount/fraction_number تؤثر في العرض؛ writer/cache الكامل ضمن A06/A09. [المستهلك](../05-pages/card-checkout.md).
- paginate: basicControl()->paginate في User/OrderController::cardOrder؛ UI writer يحتاج تتبع. لا تكرر تعريف هذه الإعدادات في صفحات أخرى.

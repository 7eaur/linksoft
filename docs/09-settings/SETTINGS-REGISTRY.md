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

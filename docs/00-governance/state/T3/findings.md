# T3 — الملاحظات والمشكلات المكتشفة
لا توجد نتائج فحص بعد. أضف معرّفات ثابتة وأدلة ومصدر ومالك وحالة؛ T5 يدمج أو يوجه الطلبات دون ازدواجية.

- T3-F001: seo.blade.php:15 يضع عنوان الصفحة في twitter:card بدل نوع البطاقة؛ خلل metadata مثبت بالمصدر، أثر المعاينة غير مختبر.
- T3-F002: components/page-header.blade.php:57–67 لا يتحقق من وجود statsSection؛ خطر JS مشروط بغياب العنصر، لم يثبت وقوعه.

- T3-F003: admin/auth/passwords/reset.blade.php:13,24,53,71 نصوص إنجليزية غير مترجمة؛ L33,53 ID مكرر. مثبت بالمصدر؛ اختبر RTL وtoggle قبل الإصلاح.
- T3-F004: admin/auth/passwords/email.blade.php:6–11 يفحص status بينما ForgotPasswordController:74–88 يرجع success/error؛ احتمال غياب feedback، يحتاج اختبار.
- T3-F005: LoginController:69–70 وlogin.blade.php:46، change.blade.php:31,39,47 تعيد old input لكلمات المرور؛ تحقق من عدم حفظ/عرض بيانات حساسة؛ لا اختبار حي.
- T3-F006: ResetPasswordController:51–70 دورة حياة رمز الاستعادة تحتاج تدقيق أمني عاجل من T4؛ لا تفاصيل استغلالية، لا اختبار حي.

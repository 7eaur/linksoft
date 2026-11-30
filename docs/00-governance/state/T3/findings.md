# T3 — الملاحظات والمشكلات المكتشفة
لا توجد نتائج فحص بعد. أضف معرّفات ثابتة وأدلة ومصدر ومالك وحالة؛ T5 يدمج أو يوجه الطلبات دون ازدواجية.

- T3-F001: seo.blade.php:15 يضع عنوان الصفحة في twitter:card بدل نوع البطاقة؛ خلل metadata مثبت بالمصدر، أثر المعاينة غير مختبر.
- T3-F002: components/page-header.blade.php:57–67 لا يتحقق من وجود statsSection؛ خطر JS مشروط بغياب العنصر، لم يثبت وقوعه.

- T3-F003: admin/auth/passwords/reset.blade.php:13,24,53,71 نصوص إنجليزية غير مترجمة؛ L33,53 ID مكرر. مثبت بالمصدر؛ اختبر RTL وtoggle قبل الإصلاح.
- T3-F004: admin/auth/passwords/email.blade.php:6–11 يفحص status بينما ForgotPasswordController:74–88 يرجع success/error؛ احتمال غياب feedback، يحتاج اختبار.
- T3-F005: LoginController:69–70 وlogin.blade.php:46، change.blade.php:31,39,47 تعيد old input لكلمات المرور؛ تحقق من عدم حفظ/عرض بيانات حساسة؛ لا اختبار حي.
- T3-F006: ResetPasswordController:51–70 دورة حياة رمز الاستعادة تحتاج تدقيق أمني عاجل من T4؛ لا تفاصيل استغلالية، لا اختبار حي.

## T3-20261130T013452Z-stock02 — CARDS-STOCK-02
- T3-F007: CodeImport:23–41 يتجاوز أخطاء الصفوف وcontroller:196–199 يرجع نجاحًا عامًا؛ CodeExport:30–32 يصدر status نصيًا بينما CodeImport:33 يمرره دون تحويل ظاهر. اختلاف عقد موثق، نتيجة round-trip الفعلية غير مختبرة؛ T2/T4 تحقق وإرجاع ملخص صفوف.
- T3-F008: export-import-modal:45–55 يكرر id=importImg في صور الثيم، و59–63 textTarget يشير إليه؛ احتمال اختيار عنصر غير مقصود؛ تحقق من file-attach والـRTL والثيم.
- T3-F009: index:477–510 لا يظهر callback error أو حماية إعادة الضغط، success يعيد التحميل دون فحص JSON؛ controller:141–159 يقلب الحالة لكل صف لا يعين حالة موحدة. اختبار mixed/timeout/retry/zero selection؛ خطر تجربة وسلامة بيانات.
- T3-F010: store:107–124 لا يظهر validation صريح لمصفوفة passcode؛ multipleDelete/status:126–159 يحتاجان مراجعة قيد نطاق الخدمة والحماية على الخادم؛ إحالة دفاعية إلى T4 لا اختبار استغلال.
المصدر d166a513988abce8b705de057665f63a3fe04e70؛ الأدلة التفصيلية docs/05-pages/admin-card-code-lifecycle.md.

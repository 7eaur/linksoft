> سجل تاريخي محفوظ من الدراسة السابقة؛ تعليمات تشغيل المهام الواردة فيه ملغاة منذ 2026-12-01. المرجع الحالي: [تقدم التحليل](../../../../00-governance/ANALYSIS-PROGRESS.md).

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

## T3-20261130T014410Z-assets — CARDS-STOCK-02
- تحديث T3-F007 (لا ID جديد): assets/code.csv يثبت header code,status وصفين بحالة 0/1؛ export يستخدم Status نصيًا، Import يمرر العمود الثاني؛ round-trip غير مختبر.
- T3-F011: index:298–301,455–468 اختلاف selector #check-all مقابل #datatableCheckAll؛ main.js:14–34 reset مباشر دون تحديث plugins أو reload؛ الأثر البصري غير مختبر. اختبر التحديد وإعادة تطبيق الفلتر.
- T3-F012: delete-modal:56,82,108 معرف عنوان مكرر؛ index:168–170 صفتا id للزر؛ خطر وصولية/DOM مثبت بنيويًا، اختبر Bootstrap/modal focus.
- T3-F013: basic_control.blade.php:189–198 يقرأ old('time_zone') لا date_format ويترجم قيمة format؛ validation في BasicControlController:40 لا يحصر القائمة؛ أثر استعادة الاختيار/التنسيق يحتاج اختبار. 
دليل docs/06-components/frontend/card-code-dependencies.md؛ لا إصلاحات.

## T3-20261130T034521Z-reverse
- استكمال T3-F008 دون ID مكرر. ملف HSFileAttach موجود، وتحميله وتهيئته مثبتان في قوالب أخرى، بينما لم يظهرا في سلسلة مصدر شاشة الأكواد المباشرة. filename listener مستقل. راجع docs/06-components/frontend/card-code-reverse-impact.md، الاختبار التشغيلي NOT TESTED.

- T3-F014 (T3-20261130T034521Z-reverse): change.blade.php:1 وconfirm.blade.php:1 يشيران إلى admin.layouts.master وlayouts.app؛ لا ملفين مطابقين ضمن 433 قالبًا متعقبًا على baseline. يظل كون القالبين القديمين مستهلكين فعليًا سؤالًا مفتوحًا كما في admin-auth-batch-02؛ لا تقرير عطل حي. تفاصيل المرجعين في machine/T3/view-reference-unresolved.csv. الإحالة إلى T2/T4 لتتبع المسارات والاستعمال، وT5 لمنع احتساب القالب المفقود اعتمادًا محلولًا.

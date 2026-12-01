> سجل تاريخي محفوظ من الدراسة السابقة؛ تعليمات تشغيل المهام الواردة فيه ملغاة منذ 2026-12-01. المرجع الحالي: [تقدم التحليل](../../../../00-governance/ANALYSIS-PROGRESS.md).

# T5 — الملاحظات والمشكلات المكتشفة
لا توجد نتائج فحص بعد. أضف معرّفات ثابتة وأدلة ومصدر ومالك وحالة؛ T5 يدمج أو يوجه الطلبات دون ازدواجية.

## T5-20261129T015000Z-manual
المالك: T5 | baseline: d166a513988abce8b705de057665f63a3fe04e70 | run: T5-20261129T015000Z-manual | لقطة الدليل UTC: 2026-11-29T01:53:05Z | HEAD المراجع: cb0d0f36c1ebfb01d9ba5abeaeeb7906659dbeee
- T5-F001: مراجعة 538 صفًا في manifests الأربعة؛ جميعها جزئية/معلقة، لا IDs مكررة داخل كل ملف، لا قبول. دليل COVERAGE، لا عطل تطبيق.
- T3-F001 (تأكيد مستقل): [seo.blade.php:15](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/seo.blade.php#L15) حقل twitter:card يأخذ meta_title بدل نوع البطاقة؛ أثر المعاينة غير مختبر. متوسطة؛ مالك T3.
- T3-F002 (تأكيد مستقل لغياب حارس): [page-header.blade.php:57–66](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/components/page-header.blade.php#L57-L66) يستخدم classList بعد getElementById؛ خطر مشروط بغياب العنصر، لم تثبت حالة تشغيل. مالك T3.
- T1-F001 (تأكيد مستقل): [Dockerfile:9](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/Dockerfile#L9) يكتب healthz ثابتًا؛ لا يختبر DB في هذا الملف. لا ادعاء فشل حي. مالك T1.
- T1-F002: مرشح للربط مع D07/D09 وليس مشكلة مركزية مكررة؛ تحقق المصدر مؤجل. T4-F-001 وT4-F-002 من تقرير المالك، تحقق مستقل مؤجل. لا معلومات حساسة.

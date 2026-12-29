> سجل تاريخي محفوظ من الدراسة السابقة؛ تعليمات تشغيل المهام الواردة فيه ملغاة منذ 2026-12-01. المرجع الحالي: [تقدم التحليل](../../../../00-governance/ANALYSIS-PROGRESS.md).

# T2 — تاريخ الدفعات
الحالة الابتدائية PREPARED؛ لا تشغيل مسجل بعد. أضف بيانات كل تشغيل وفق STATE-SCHEMA ولا تحذف التاريخ.

- T2-20261129T031013Z: استعادة lease منتهية بعد مراجعة HEAD وrun-log الفارغ؛ لا نتائج محفوظة للتشغيل السابق. قراءة Category وTopUp بالكامل وتوثيق دوالهما؛ سجلان PARTIAL لحين حصر المستهلكين، لا اختبار منفذ. التالي TopUpService. تحرير lease. الالتزام السابق 61fb4b3a055329b9bf75aa2d2b887a99bb5b9293.
- T2-20261129T041329Z: قراءة TopUpService بالكامل (76 سطرًا)، توثيق 7 methods وخصائص النموذج؛ 2→3 PARTIAL؛ لا اختبار منفذ. التالي جرد Card والتحقق من مساره ثم scope/job/helpers. تحرير lease. HEAD قبل الحجز e81d3aeae43819a837a5948985ae45a71450f872؛ commit الحجز c6dd6c71f7c79cb2ca30a471f097c7907c048ab6.
- T2-20261129T051135Z: Card 97 سطرًا و9 methods، قراءة مرجعية CardService وEnsureCategoryIdScope وUpdateChildCountJob دون احتسابها مكتملة؛ 3→4 PARTIAL؛ 216→313 سطرًا موثقًا على مستوى الملفات الأربعة. لا اختبار منفذ. التالي CardService. تحرير lease. HEAD قبل الحجز b6dba45312eb3e81486560bc770808e681662668؛ commit الحجز c9d711615b95edbf3377b6ff0cf381eb6ef1824a.
- T2-20261129T060836Z: CardService 80 سطرًا و8 methods؛ 4→5 PARTIAL، 313→393 سطرًا؛ لا اختبار منفذ. التالي Code.php (التحقق من المسار ثم التحليل). تحرير lease؛ HEAD قبل الحجز 351fc8371f3c8c078e51dc3dcdec634ce43a724e؛ commit الحجز 107295f17d64eaf8323da919f85f4448a17fa4de.

## T2-20261129T213203Z-team
استعيد الحجز المنتهي من التزام 3d313ce9 بعد مقارنة HEAD 5a00354f6c68293c4510ce487f25f33787322ae9 والسجلات؛ لم يحفظ التشغيل القديم تحليلًا. اكتملت قراءة Code ونطاق القائمة والبحث، أضيف ملف PARTIAL سادس وحُفظ التسليم في CARDS-STOCK-01. التالي دفعة إنشاء الأكواد بعد جرد T1. حرر الحجز. لا اختبار تشغيل.
T2-20261130T030836Z-recovery | 2026-11-30T03:09:41.815Z | 4 ملفات جديدة، 308 أسطر، 6 handlers؛ 6→10 PARTIAL، 0 VERIFIED، المقام مجهول. استعادة تحليل سابق لم يحفظ بسبب تعارض ref؛ HEAD قبل الحجز 1dcda393e6d42db1d53cf77dcf17051b8611bffc، lease d8a226e14e12fd27800ad1387c5abedd0ed4e21c. التالي reverse refs/config/sample. لا اختبار منفذ. تحرير lease. [الدليل](../../../../04-modules/controllers/card-service-code-lifecycle.md).

## T2-20261130T033935Z-manual
UTC start 2026-11-30T03:39:35.083Z; end 2026-11-30T03:42:07.405Z; baseline d166a513988abce8b705de057665f63a3fe04e70; lease commit 03e48ac715cecaab18b6c2aa022c0844e00bdb22. تعارض الحجز الأول مع T4 في update_ref (GraphQL error 03:39:24Z)، تحقق HEAD ثم نجح CAS. استكمال 4 سجلات دون صفوف جديدة؛ إثبات sample schema وcomposer.lock وvendor config ومستهلكي Sample الثلاثة وcount المستهلك في CardServiceController. config/excel.php 404 على baseline، config.csv 40 صفًا بلا Excel، vendor default مثبت لا runtime. GitHub default-branch search صفر غير موثوق؛ الاستئناف reverse refs/Reader/runtime. docs/06-components/backend/card-code-csv-dependencies.md. PARTIAL، 10 PARTIAL و0 VERIFIED؛ تحرير lease؛ NOT TESTED.

## T2-2026-11-30T11:15:15.261Z
2026-11-30T11:15:57.214Z: استكمال تتبع Reader/Sheet/TransactionManager/DbTransactionHandler وربط معالجة أخطاء الصفوف برسالة الإدارة. الدليل docs/06-components/backend/card-code-csv-dependencies.md. PARTIAL 10؛ لا زيادة مصطنعة في التغطية. NOT TESTED. التالي reverse refs؛ تحرير lease.

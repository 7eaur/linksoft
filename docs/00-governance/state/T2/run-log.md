# T2 — تاريخ الدفعات
الحالة الابتدائية PREPARED؛ لا تشغيل مسجل بعد. أضف بيانات كل تشغيل وفق STATE-SCHEMA ولا تحذف التاريخ.

- T2-20261129T031013Z: استعادة lease منتهية بعد مراجعة HEAD وrun-log الفارغ؛ لا نتائج محفوظة للتشغيل السابق. قراءة Category وTopUp بالكامل وتوثيق دوالهما؛ سجلان PARTIAL لحين حصر المستهلكين، لا اختبار منفذ. التالي TopUpService. تحرير lease. الالتزام السابق 61fb4b3a055329b9bf75aa2d2b887a99bb5b9293.
- T2-20261129T041329Z: قراءة TopUpService بالكامل (76 سطرًا)، توثيق 7 methods وخصائص النموذج؛ 2→3 PARTIAL؛ لا اختبار منفذ. التالي جرد Card والتحقق من مساره ثم scope/job/helpers. تحرير lease. HEAD قبل الحجز e81d3aeae43819a837a5948985ae45a71450f872؛ commit الحجز c6dd6c71f7c79cb2ca30a471f097c7907c048ab6.
- T2-20261129T051135Z: Card 97 سطرًا و9 methods، قراءة مرجعية CardService وEnsureCategoryIdScope وUpdateChildCountJob دون احتسابها مكتملة؛ 3→4 PARTIAL؛ 216→313 سطرًا موثقًا على مستوى الملفات الأربعة. لا اختبار منفذ. التالي CardService. تحرير lease. HEAD قبل الحجز b6dba45312eb3e81486560bc770808e681662668؛ commit الحجز c9d711615b95edbf3377b6ff0cf381eb6ef1824a.
- T2-20261129T060836Z: CardService 80 سطرًا و8 methods؛ 4→5 PARTIAL، 313→393 سطرًا؛ لا اختبار منفذ. التالي Code.php (التحقق من المسار ثم التحليل). تحرير lease؛ HEAD قبل الحجز 351fc8371f3c8c078e51dc3dcdec634ce43a724e؛ commit الحجز 107295f17d64eaf8323da919f85f4448a17fa4de.

## T2-20261129T213203Z-team
استعيد الحجز المنتهي من التزام 3d313ce9 بعد مقارنة HEAD 5a00354f6c68293c4510ce487f25f33787322ae9 والسجلات؛ لم يحفظ التشغيل القديم تحليلًا. اكتملت قراءة Code ونطاق القائمة والبحث، أضيف ملف PARTIAL سادس وحُفظ التسليم في CARDS-STOCK-01. التالي دفعة إنشاء الأكواد بعد جرد T1. حرر الحجز. لا اختبار تشغيل.
T2-20261130T030836Z-recovery | 2026-11-30T03:09:41.815Z | 4 ملفات جديدة، 308 أسطر، 6 handlers؛ 6→10 PARTIAL، 0 VERIFIED، المقام مجهول. استعادة تحليل سابق لم يحفظ بسبب تعارض ref؛ HEAD قبل الحجز 1dcda393e6d42db1d53cf77dcf17051b8611bffc، lease d8a226e14e12fd27800ad1387c5abedd0ed4e21c. التالي reverse refs/config/sample. لا اختبار منفذ. تحرير lease. [الدليل](../../04-modules/controllers/card-service-code-lifecycle.md).

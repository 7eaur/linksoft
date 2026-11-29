# T2 — تاريخ الدفعات
الحالة الابتدائية PREPARED؛ لا تشغيل مسجل بعد. أضف بيانات كل تشغيل وفق STATE-SCHEMA ولا تحذف التاريخ.

- T2-20261129T031013Z: استعادة lease منتهية بعد مراجعة HEAD وrun-log الفارغ؛ لا نتائج محفوظة للتشغيل السابق. قراءة Category وTopUp بالكامل وتوثيق دوالهما؛ سجلان PARTIAL لحين حصر المستهلكين، لا اختبار منفذ. التالي TopUpService. تحرير lease. الالتزام السابق 61fb4b3a055329b9bf75aa2d2b887a99bb5b9293.
- T2-20261129T041329Z: قراءة TopUpService بالكامل (76 سطرًا)، توثيق 7 methods وخصائص النموذج؛ 2→3 PARTIAL؛ لا اختبار منفذ. التالي جرد Card والتحقق من مساره ثم scope/job/helpers. تحرير lease. HEAD قبل الحجز e81d3aeae43819a837a5948985ae45a71450f872؛ commit الحجز c6dd6c71f7c79cb2ca30a471f097c7907c048ab6.
- T2-20261129T051135Z: Card 97 سطرًا و9 methods، قراءة مرجعية CardService وEnsureCategoryIdScope وUpdateChildCountJob دون احتسابها مكتملة؛ 3→4 PARTIAL؛ 216→313 سطرًا موثقًا على مستوى الملفات الأربعة. لا اختبار منفذ. التالي CardService. تحرير lease. HEAD قبل الحجز b6dba45312eb3e81486560bc770808e681662668؛ commit الحجز c9d711615b95edbf3377b6ff0cf381eb6ef1824a.
- T2-20261129T060836Z: CardService 80 سطرًا و8 methods؛ 4→5 PARTIAL، 313→393 سطرًا؛ لا اختبار منفذ. التالي Code.php (التحقق من المسار ثم التحليل). تحرير lease؛ HEAD قبل الحجز 351fc8371f3c8c078e51dc3dcdec634ce43a724e؛ commit الحجز 107295f17d64eaf8323da919f85f4448a17fa4de.

> سجل تاريخي محفوظ من الدراسة السابقة؛ تعليمات تشغيل المهام الواردة فيه ملغاة منذ 2026-12-01. المرجع الحالي: [تقدم التحليل](../../../../00-governance/ANALYSIS-PROGRESS.md).

# T3 — تاريخ الدفعات
الحالة الابتدائية PREPARED؛ لا تشغيل مسجل بعد. أضف بيانات كل تشغيل وفق STATE-SCHEMA ولا تحذف التاريخ.

## T3-20261129T012017Z
جرد 433 ملفًا من شجرة views غير مبتورة؛ قراءة 14 قالبًا وتوثيق جزئي. السابق 291fa96f0f6e5e27d8ef1297d7f311091eb03e18. التالي admin/auth/login.blade.php. لا اختبارات تشغيل. PARTIAL.

## T3-20261129T022642Z
قراءة 6 قوالب مصادقة و4 controllers وroutes/admin.php:1–160؛ 20 PARTIAL و413 PENDING من 433؛ السابق 8ccf5503f284eea00d76e73dd395eebafe22b164؛ التالي T3-VIEW:admin/blog_category/create.blade.php. حفظ دفعة 02؛ لا اختبارات. lease محررة.

## T3-20261129T213540Z-pilot
- CARDS-STOCK-01: حُلل قالب قائمة الأكواد والبحث والفلاتر والجدول والاعتماديات على المصدر الثابت وحُفظ تسليم T3. قالب واحد انتقل من PENDING إلى PARTIAL والتغطية الحالية 21 جزئيًا من 433. يتبقى فحص المتصفح ومسار CARDS-STOCK-02. استمر cursor السابق للجرد العام.

## T3-20261130T013452Z-stock02 — CARDS-STOCK-02
- بدء 2026-11-30T01:34:52.806Z؛ نهاية 2026-11-30T01:38:09.828Z؛ baseline d166a513988abce8b705de057665f63a3fe04e70؛ HEAD الحجز e019e02af3011072894bdd34f11ad6c1913f6f1d.
- حفظ docs/05-pages/admin-card-code-lifecycle.md والسجلات الأصلية الأربعة وfindings/handoffs وmanifest/backlog/checkpoint/results/run-log/queue. تحليل نوافذ الإضافة والاستيراد والتصدير والإجراءات الجماعية، 6 handlers وارتباطات CodeImport/Export/Code/Sample؛ قالبان جديدان PARTIAL وتوسيع قالب القائمة السابق دون مضاعفة العد.
- قبل 21 PARTIAL/412 PENDING؛ بعد 23 PARTIAL/410 PENDING من 433؛ 0 VERIFIED. قياس القوالب فقط من manifest. NOT TESTED. T3-F007..010 وT3-H003. الوحدة PARTIAL، lease محررة. التالي استكمال CSV sample/assets/reverse consumers ضمن CARDS-STOCK-02؛ cursor الجرد العام محفوظ. لا تغيير تطبيق.

## T3-20261130T014410Z-assets — CARDS-STOCK-02 dependency follow-up
- بدء 2026-11-30T01:44:10.032Z، نهاية 2026-11-30T01:48:12.249Z، baseline d166a513988abce8b705de057665f63a3fe04e70، HEAD الحجز 89648a246df23d5b6f8a4c810f01d4d718fda80a.
- تحقق من CSV sample، CSS RTL، main.js، مؤشرات theme.min.js وصور الرفع، كامل delete-modal باستكمال الجزء الأخير، حقلي date_format/admin_prefix ومسار التحكم والتخزين والكاش. حفظ docs/06-components/frontend/card-code-dependencies.md والسجلات التابعة؛ قالبان جديدان PARTIAL. F011–013 وتوسيع دليل F007؛ T3-H003 محدث.
- قياس من manifest: 23→25 PARTIAL، 410→408 PENDING، 0 VERIFIED، 433 إجمالي القوالب. لا إضافة للأصول إلى مقام القوالب. NOT TESTED. حجز أول تعارض مع تحديث T4 (GraphQL UNKNOWN في update_ref، 2026-11-30T01:43:56Z)، تحقق من HEAD ثم حجز آمن نجح. التالي reverse consumers/تهيئة file-attach/writer locale؛ cursor الجرد العام محفوظ. lease محررة. لا تغيير تطبيق.
- تعارض الحفظ update_ref GraphQL UNKNOWN عند 01:48:19Z؛ compare_commits أثبت تعديلات T1/T4 فقط والطابور المشترك؛ إعادة تركيب فوق e723b46256a7d9fca8b7f9538bdaedb13894bfcd مع دمج دور T3 فقط في queue، والتحقق من ref بعد المحاولة.

## T3-20261130T034521Z-reverse
المصدر d166a513988abce8b705de057665f63a3fe04e70. مسح 433 قالبًا واستكمال المستهلكين الحرفيين وتهيئة plugin ومصدر كتابة locale/RTL. 11 مستهلكًا لنافذة التأكيد، 130 للتخطيط، 28 للمرشحات، 55 لـmarkup الرفع، و48 لمراجع plugin، و14 لمدخل CSS اللغوي. الأدلة في docs/06-components/frontend/card-code-reverse-impact.md وmachine/T3/code-shared-consumers.*. بقي 25 قالبًا PARTIAL و408 PENDING من 433، دون احتساب البحث الحرفي اكتمالًا دلاليًا للصفحات. اختبار متصفح NOT TESTED. التالي CARDS-CATALOG admin/card/create.

جرى التحقق من بصمات 20 دليل مصدر بصيغة blob منفردة وتحويلها إلى روابط SHA/path/line بعد مطابقتها مع المصدر. لم تتغير حالة التغطية. مؤشر الجرد العام السابق admin/blog_category/create ما زال عنصرًا PENDING محفوظًا في backlog.

## ربط مراجع Blade الحرفية

أضاف الاستخراج عبر 433 قالبًا 311 إحالة حرفية محلولة بين 187 ملفًا مستهلكًا و55 ملفًا مستهدفًا، مع 2 إحالة حرفية غير محلولة محفوظة للمراجعة. رُبطت معرفات القوالب المستهدفة الموجودة بالفعل في manifest/backlog. أصبح عدد صفوف manifest ذات تبعيات 191 من433. الدليل [CSV](../../../../17-indexes/machine/T3/view-reference-edges.csv) و[الحدود والمقاييس](../../../../17-indexes/machine/T3/view-reference-graph.json). لا تحسم هذه المطابقة الشروط الديناميكية أو معنى كل واجهة، ولم تتغير حالات PENDING/PARTIAL.

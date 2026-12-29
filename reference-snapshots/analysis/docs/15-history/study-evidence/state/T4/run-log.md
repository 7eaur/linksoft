> سجل تاريخي محفوظ من الدراسة السابقة؛ تعليمات تشغيل المهام الواردة فيه ملغاة منذ 2026-12-01. المرجع الحالي: [تقدم التحليل](../../../../00-governance/ANALYSIS-PROGRESS.md).

# T4 — تاريخ الدفعات
الحالة الابتدائية PREPARED؛ لا تشغيل مسجل بعد. أضف بيانات كل تشغيل وفق STATE-SCHEMA ولا تحذف التاريخ.

## T4-20261129T013951Z
2026-11-29T01:43:00Z | baseline d166a513988abce8b705de057665f63a3fe04e70 | previous 550297f35d195d5220622b2a13e295d5d67e887f. جرد 95 مسارًا API، تحليل 4 handlers للتحقق وطبقات الحماية و6 تعريفات جدولة. جميع العقود PARTIAL بسبب التبعيات والعميل والاختبارات. التالي AuthController::registerUserForm ثم بقية AuthController. لا تغيير للكود أو تشغيل خدمات.

## T4-20261129T024048Z
2026-11-29T02:44:00Z | baseline d166a513988abce8b705de057665f63a3fe04e70 | previous 601826f4b7ecdcd719ef50f3cdf00ed26e83259b. تحليل سبعة handlers للمصادقة من AuthController:24–264 وربط User وApiValidation. 95 endpoint PARTIAL، صفر مكتمل، المقام الشامل مجهول. التالي HomeController::language (L49)؛ L33 closure وjobs manifest وT5-G004/G005 لا تزال مفتوحة. NOT TESTED. lease released.

## T4-20261129T063649Z
2026-11-29T06:40:00Z | baseline d166a513988abce8b705de057665f63a3fe04e70 | previous 60debaf6eda2cf99807667325db01dc522960fc2. توثيق language (L49) في HOME.md مع LocalizationService وLanguage وApiValidation؛ 12 handlers مفحوصة، 95 endpoint PARTIAL، صفر مكتمل، المقام الشامل مجهول. التالي appConfig L50. NOT TESTED. lease released.

## T4-20261129T213730Z-pilot
تسليم عقدي إدارة قائمة أكواد البطاقة والبحث بعد اعتماد تسليمي T2 وT3. أضيف صفان PARTIAL للمسارين؛ اختبارات التشغيل ليست ضمن الدفعة. بقي cursor جرد API السابق.

## T4-20261130T014342Z-home
2026-11-30T01:43:42.136Z – 2026-11-30T01:46:09.833Z | baseline d166a513988abce8b705de057665f63a3fe04e70 | previous b184649b7ced4f801047b6fa26d2b492a906e329. تحليل 3 handlers مترابطة L50/L51/L52، HOME.md وAPI-CONTRACTS.md وmanifest/backlog؛ T4-F-004 دفاعية. 12 → 15 handlers API مفحوصة من 95 تعريفًا؛ 97 صفًا PARTIAL كما قبل (تشمل 2 إدارة)، 0 VERIFIED، المقام العام غير مقاس. لا تغيير queue لأن العمل المستقل ليس تسليم وحدة. NOT TESTED؛ next HomeController::pusherConfig L76، والفجوات السابقة مفتوحة. lease released.

- حفظ الدفعة: update_ref الأول عند 2026-11-30T01:46:19Z أعاد GithubGraphQLAPIError UNKNOWN (request EBB8:2F6E44:C890D6:13C5B79:6B0CD56A). HEAD تقدم من b184649b7ced4f801047b6fa26d2b492a906e329 إلى 788b3409025daffdc8e887c56e15dc393b325ba7؛ compare_commits أثبت تغييرات checkpoint T1/T3 فقط، لا تعارض مع ملفات T4. إعادة بناء tree فوق HEAD الحالي مع تحرير lease؛ draft ff88c94ab37c007c9e535b17c7b62c3cabe43366 لم يُحتسب كحفظ مستقل.

## T4-20261130T033915Z-stock02
2026-11-30T03:39:15.466Z – 2026-11-30T03:41:52.745Z | baseline d166a513988abce8b705de057665f63a3fe04e70 | previous 6e90a2c7f6bec1679762768eadceb0004ef0cb1a. حفظ 6 عقود CARDS-STOCK-02 L127/128/129/131/132/133 مع مطابقة machine CSV وsource وT2/T3، 97 → 103 PARTIAL، صفر VERIFIED، 15 API handlers سابقًا + 8 admin endpoints مفحوصة إجمالًا؛ المقام العام مجهول. T4-F-005/006، queue T4 PARTIAL (T2/T3 PARTIAL). NOT TESTED. cursor API L76 محفوظ دون تغيير؛ التالي pusherConfig/dashboard ثم ربط فجوات stock02. lease released.

- update_ref الأول: GithubGraphQLAPIError UNKNOWN عند 2026-11-30T03:41:58Z (request 6696:19E317:1325C1D:21F8F13:6B0CF086). HEAD تقدم من 6e90a2c7f6bec1679762768eadceb0004ef0cb1a إلى 03e48ac715cecaab18b6c2aa022c0844e00bdb22؛ compare_commits أثبت تعديل checkpoint T2 فقط. لا تعارض في ملفات T4 أو queue. أعيد بناء tree فوق HEAD الجديد؛ draft e76ca7d83417dd93400494bf018c5e9fc6837092 لا يحتسب كحفظ مستقل.

- update_ref الثاني: GithubGraphQLAPIError UNKNOWN عند 03:42:22Z (request 8368:3114E0:12D5391:21A8C21:6B0CF09D). HEAD تقدم إلى c3b7be2c52cb1efcfd617f280f7d9fd7ac3690e0؛ compare_commits أثبت ملفات T2 وqueue فقط. دمج T4 role فوق queue الحية دون تغيير بقية الأدوار. لا احتساب للمسودات غير المرتبطة بالفرع.

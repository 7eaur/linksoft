# RUNBOOK — مسار التشغيل الموحد T1–T5، v2.0

المصدر: لقطة الحوكمة bd124f01699be308df7afafed578187410c9cfca. هذه حزمة قراءة مشتقة من 8 ملفات أصلية، لا سجل معرفة موازٍ. عند تعديل أي قاعدة مشتركة يجب تحديث الحزمة في نفس commit. تعارض القواعد الموضوعية يُحسم بالأصل؛ إجراءات القراءة والحفظ التالية تحل محل القراءة المنفصلة المتكررة فقط. اقرأ الحزمة وتكليفك وحالتك الحالية على HEAD واحد. لا تعيد جلب الوثائق المشتركة فرديًا دون تغيير أو تعارض مثبت.

## بدء التشغيل v2.0
[EVIDENCE-PIPELINE.md](EVIDENCE-PIPELINE.md) هو المسار التنفيذي المختصر المعتمد. عند تعارض خطوات البدء والانتظار القديمة معه، يطبق المسار الجديد؛ تبقى الشروط الموضوعية والملكية والحجز وCAS والقبول كما هي.

## بوابات التسليم بين الأدوار
اقرأ [تشغيل الوحدات](TEAM-WORKFLOW.md) و[طابور التسليم](team/queue.json) على HEAD نفسه. تُطبق البوابات قبل اختيار دفعة، مع إبقاء متطلبات القراءة والحفظ أدناه.

## المسار السريع الإلزامي
1. اجلب HEAD وcheckpoint أولًا؛ إن ACCEPTED بلا فجوة جديدة أو lease نشطة لمهمتك فتوقف دون ادعاء إنجاز. اقرأ RUNBOOK وتكليفك وstate/T5/handoffs.md (للملاك) وثائق الحالة اللازمة على نفس HEAD. إذا انتهت lease قديمة، راجع run-log وآخر commit ونتائج المهمة قبل حجز جديد. لا توقف المهمة بسبب lease منتهية. لا تعد من البداية.
2. احجز RUNNING قبل دراسة المصدر عبر tree + commit + update_ref expected_sha وforce=false، 60 دقيقة من heartbeat. لا تترك كل وقت التشغيل للحجز أو القراءة الإدارية: اختر من cursor دفعة مترابطة، واستعمل كل الوقت المتاح للإنجاز المصدرّي ثم الحفظ المبكر.
3. استخدم قراءة ملفات مترابطة في مجموعات 4–8 (أصغر عند الخطأ)، واستعمل أدوات Git trees للجرد الآلي للشجرات مع فحص truncated وتقسيم الشجرة عند الحاجة. احسب IDs والأسطر والمقامات ومطابقة CSV والروابط في الكود مباشرة حيث تتوفر بيئة حساب؛ لا تطبع محتويات الشجرات/manifest الكبيرة في المحادثة. أخرج العد والفجوات والجزء المطلوب فقط. لا تخفّض عمق التحليل أو تعتبر الجرد وصفًا. اقرأ الملفات الطويلة بنطاقات. لا تفتح ملفات أسرار أو تعرض قيمًا حساسة.
4. اختر أكبر دفعة مترابطة يمكن توثيقها والتحقق منها وحفظها بأمان ضمن التشغيل؛ هدف ابتدائي مرن (ليس حصة قبول): عدة ملفات صغيرة أو مجموعة دوال/قوالب مترابطة، أو جرد شجرة كاملة غير مبتورة. إذا طال الملف قسّمه وفق الرمز. لا تكتف بتقرير التخطيط. أنجز أول وحدة واحفظها قبل توسيع الدفعة التالية. T1 يجرد الشجرات آليًا مع فصل vendor/assets؛ T2 يجمع دوال الوحدة ومستهلكيها؛ T3 يجمع قوالب نفس الميزة مع مكوناتها؛ T4 يجمع handlers لنفس controller؛ T5 يتحقق آليًا من IDs/السطور/المقامات ثم يراجع عينة مصدرية وعلاقات متقاطعة، دون اعتبار العينة تغطية شاملة.
5. لا تطلب ملفات السجل كاملة لمجرد عرضها للموديل: اقرأ checkpoint وملخص التقرير وآخر سجل وطلبات handoff ذات الصلة، وجلب backlog/manifest كاملين عند تعديلهما مع تحليل آلي واستخراج الصفوف المطلوبة. اقرأ محتوى السجلات التي ستعدلها كاملًا عند الحفظ وحافظ على بقية الصفوف/التاريخ. إن تجاوز الملف حد القراءة قسّمه بالنطاقات بدون إسقاط المحتوى. لا تستبدل سجلات بأخرى فارغة. اقرأ findings/proposals عند الإضافة أو المراجعة. استعمل نسخة الملف المقروءة في التشغيل دون إعادة طلب إلا عند تغير HEAD وملكية التعديل.
6. اجمع كل الوثائق المتغيرة + checkpoint/manifest/backlog/run-log/results في create_tree واحد على base tree (يجوز تمرير SHA التزام HEAD المثبت في base_tree_sha)، ثم create_commit وupdate_ref expected_sha وforce=false. عند تحرك HEAD افحص تغييرات الملفات التي ستكتبها وأعد بناء tree فوق أحدث HEAD فقط إن لم تتعارض؛ عند تعارض حقيقي احفظ ما يمكن دون مساس بعمل آخر، وإلا سجل العائق. لا تكرر محاولة لا تفيد. تحقق من HEAD والـcheckpoint بعد الحفظ. لا تعدّ عملًا غير محفوظ منجزًا. عند انتهاء التشغيل حرر lease في checkpoint. إذا حفظت دفعات متعددة فاحتفظ بحجزك حتى نهاية آخر دفعة.
7. سجل السبب الفعلي عند التعثر (اسم العملية، نوع الخطأ، نطاق العنصر، آخر SHA محفوظ)، وليس عبارة عامة. لا توقف الجدولة بسبب خطأ مؤقت. إذا تكرر العائق مرتين سجله في handoffs واطلب تدخل المستخدم فقط عند الحاجة؛ إذا لم تتوفر صلاحية الحفظ صرّح أن العائق لم يحفظ. لا ضمان لإلغاء حدود المنصة. لا تغير التطبيق أو DB أو Railway أو تنشر أو تنفذ معاملات. معايير القبول الكاملة أدناه لا تتغير.

## مصادر الحزمة
- AGENTS.md — blob 4c1f022f22e5ec4a219e33b13a4699a636d09a9e (قبل إضافة تفويض v1.2 أدناه)
- docs/00-governance/PROTOCOL.md — blob 7628cbe96708df3a6874e3577626abebda2cbc60
- docs/00-governance/BASELINE.md — blob 2db1641720ec9511c1b516de9e86a5f53cb93ff7
- docs/00-governance/TEMPLATES.md — blob 86f2a6e8a9ad94442c3cf85d938a0e94bfda5143
- docs/00-governance/TASK-BOARD.md — blob 4c34dbc379f8541652c0a0dbddb37ecb039331b1
- docs/00-governance/RESUME-PROTOCOL.md — blob 4e7fe02e9cbe7eaab3c247e7e9cebc4a857a9d96
- docs/00-governance/STATE-SCHEMA.md — blob bb6cbfab3fb9aa6fc3374e83325497a38fc47e1f
- docs/00-governance/REGISTRY-MAP.md — blob 203daf7912d00f03acfb959fdf85ddbe75d87679

---

## النص الكامل: AGENTS.md

# Linksoft Engineering & Knowledge Protocol
نقطة دخول لأي مطور أو وكيل. المرجع المركزي للتوثيق هو فرع docs/change-history في 7eaur/linksoft؛ هذا الملف على فرع التوثيق فقط ولا يؤثر على تشغيل المتجر. اقرأ docs/00-governance/PROTOCOL.md وdocs/README.md وdocs/00-governance/BASELINE.md وdocs/00-governance/TASK-BOARD.md. عند مهمة تطوير اقرأ سجل المشاكل والتعديلات والقرارات ووثائق الوحدة والملفات والمكونات والسيناريوهات المعنية. لا تعدل قبل التحقق من النسخة الحية من الكود وتحليل الأثر؛ التوثيق ليس بديلًا عن المصدر. أثناء الدراسة: كتابة توثيق فقط على فرع docs/change-history؛ ممنوع تعديل main أو railway-deployment أو work/ar-localization أو البيانات الحية أو إعدادات الاستضافة. اقرأ ملفات التكليف الخمسة في docs/00-governance/tasks. سجل النتائج والقيود، وأرفق الأدلة، لا تدّع اكتمالًا غير مثبت. لا أسرار أو بيانات عملاء في Git العام. 
أي تشغيل متكرر يجب أن يقرأ docs/00-governance/RESUME-PROTOCOL.md وSTATE-SCHEMA.md وREGISTRY-MAP.md، وحالة مهمته قبل العمل، ويحفظ كل دفعة بمرجع commit مشروط. لا يعيد الدراسة من البداية.

## مسار التشغيل السريع (v1.2)
للمهام المجدولة T1–T5 يجوز تنفيذ قراءة الحوكمة المشتركة عبر [RUNBOOK.md](docs/00-governance/RUNBOOK.md)، وهو نسخة تشغيلية مجمعة كاملة من القواعد وليس اختصارًا لمعايير القبول. اقرأ معه تكليف المهمة وحالتها الحية، ولا تعيد قراءة النسخ المشتركة المنسوخة في نفس التشغيل. عند تعديل قاعدة مشتركة، حدّث RUNBOOK في الالتزام نفسه؛ إن ثبت اختلاف، ارجع للملف الأصلي. لا يمس هذا التفويض النطاق أو الأدلة أو lease/CAS أو القبول. تعليمات الكفاءة في مقدمة RUNBOOK هي الإجراء المعتمد للقراءة والحفظ الدوري، مع إبقاء السجلات الأصلية وتاريخها.

## تسليم الوحدات (v1.3)
تطبّق المهام T1–T5 [تشغيل الوحدات](docs/00-governance/TEAM-WORKFLOW.md) و[طابور التسليم](docs/00-governance/team/queue.json) مع RUNBOOK. بوابات الوحدة تنظّم دور العمل، وتبقى نقاط الاستئناف والسجلات السابقة ومعايير القبول مرجعًا.

---

## النص الكامل: docs/00-governance/PROTOCOL.md

# البروتوكول الإلزامي v1.0
## 1. الدقة والنسخة
- كل وثيقة تحمل ID ثابتًا، SHA المصدر، نطاق/ملفات/أسطر وأدلة، تاريخ UTC، المالك، حالة DRAFT / VERIFIED-SOURCE / VERIFIED-TEST / PARTIAL / BLOCKED / STALE. الاستنتاج لا يُعرض كحقيقة. الأرقام من أدوات قياس حقيقية لا تقدير. افصل الموجود والمستخدم والغير مستخدم ظاهريًا والمفقود والمخطط.
- اقرأ المصدر الفعلي عند التوثيق أو التعديل؛ لا تكتف باسم الملف أو ملخص سابق. اربط الشرح بالدوال وأجزاء الأسطر لا تنسخ الملفات الضخمة. لا تحذف نصًا لمجرد عدم وجود استدعاء ثابت (قد يكون ديناميكيًا). اذكر الأدلة وحدود البحث.
- افهرس جميع الملفات المتعقبة في الخط الأساس: مسار، نوع، bytes، hash عند توفره، أسطر فعلية للملفات النصية (تعريف القياس)، تصنيف ومالك ومكان وثيقته. ثنائي: N/A للأسطر. احصر vendor والمكتبات المجمعة والأصول والملفات المولدة والحزم والأرشيفات كجرد لا شرح يدوي لكل دالة طرف ثالث؛ اذكر الإصدار والرخصة والتبعيات والاستخدام. ملفاتنا: شرح لكل ملف ولكل class/function/method وكتلة مهمة ومسؤولية ومدخل ومخرج واعتماد وتأثير. لا تختلق أعدادًا أو تدّع أن الجرد الكامل تم إن لم تحصل على الشجرة الكاملة.
## 2. قواعد الدراسة
- ابدأ بخط الأساس. اعمل بالقراءة فقط على المصدر والبيانات؛ لا migrations ولا seed ولا تشغيل طابور/cron ولا اتصالات دفع أو رسائل أو APIs حية ولا فحص استغلال ولا تغيير ملفات التطبيق. اختبارات محلية مع بيانات وهمية فقط إذا كانت البيئة متاحة؛ لا تُنشئ موارد أو تكاليف دون إذن.
- المستودع عام: لا تُدرج مفاتيح أو tokens أو hash كلمات مرور أو dumps حقيقية أو PII أو تفاصيل تشغيل استغلالية؛ سجل معرف خطر ومرجع الكود ووصف الأثر والإصلاح الدفاعي. افصل التفاصيل الحساسة في مرجع خاص عند توفره. لا تفتح ملفات أسرار لا يلزم محتواها.
- وثّق جميع الأدوار الفعلية (زائر، عميل، إدارة، صلاحيات فرعية، عامل/cron، API ومزود حيث يثبت)، لا تفترض صلاحيات. راجع الحماية على الخادم لا اختفاء زر فقط.
- لكل تدفق: نقطة بدء وشرط مسبق، مدخلات وvalidation، المكونات المستخدمة، HTTP/route/middleware/controller/service/model، DB read/write وtransaction، events/jobs/cache، استجابة HTML/JSON/redirect وstatus، عرض الخطأ، كل فرع وفشل واسترجاع، من يستقبل البيانات وأين يعرضها. كل حالة وانتقال مع حارسها.
- التطبيق المحمول: احصر API version/endpoint وmethod وauth وheaders وquery/body/types/required/default/response schema/pagination/status/error/locale/rate-limit، الكيانات والحقول المرسلة والمخفية وملكية السجل والعميل المستهلك؛ أمثلة اصطناعية من العقد الفعلي فقط. إذا لم يوجد مصدر تطبيق فقل API متاح/عميل غير متحقق، ولا تختلق شاشات أو بروتوكولًا. افصل Web AJAX عن API تطبيق وعن callbacks/webhooks.
- المكونات المشتركة (UI، layouts، CSS selectors، JS globals/events، helpers/traits/services/middleware/models/validation، API schema، DB field، translations): سجل المستهلكين المباشرين وغير المباشرين، نوع الاعتماد، مكان التنفيذ وأماكن override، التأثير في كل theme/role/locale/device، أظهر forward/reverse graph وimpact matrix. لا تغيير على مكون دون قراءة المستهلكين واختبارهم.
- الإعدادات: registry لكل field/env/config/feature flag/status، مصدر الحقيقة وأولوية override، مكان تعديلها، المسار والصلاحية والvalidation، القيمة الافتراضية، التخزين والتحميل والكاش، أثرها، حدود لوحة التحكم، هل يحتاج إعادة نشر أو migration أو refresh. افصل configurable/not exposed/unsupported/broken.
## 3. منع التداخل
- خمس مهام بأجزاء مملوكة منفصلة؛ لا تكتب ملفات مهمة أخرى. اقرأ أحدث HEAD لسجل الوثائق، استخدم commit صغير وexpected_sha أو rebase آمن؛ لا force push أو overwrite. قبل كل دفعة سجل RUN-ID ومالك/نطاق وbaseline وحالة؛ إذا وجدت تضاربًا توقف عن الملف المتداخل وأبلغ. لا تعيد تحليل ملف وثّقته مهمة أخرى إلا للتحقق المتقاطع. تكتب كل مهمة manifest ونتائج وطلبات ربط للمهمة الخامسة. تحديث سجل مركزي append-only، لا نسخ متعارضة.
- لا يفترض الموعد المجدول اكتمال سابقه؛ إن لم ينته فاعمل على الجزء المستقل فقط، سجل dependency BLOCKED وأبقِ التسليم PARTIAL. لا تقبل المرحلة الخامسة ما دام نقص يمنع القبول. حفظ checkpoint يسمح باستكمال الدفعات؛ لا إعادة بناء من الصفر.
## 4. بوابات التطوير بعد الدراسة
1. تحديد المطلوب/فرع/commit والموافقة ونطاق العمل؛ اقرأ AGENTS ووثائق الفهرس ذات الصلة والمشكلات والقرارات؛ تحقق من المصدر الحالي وسجل الوثائق stale إن اختلف.
2. تحليل سبب جذري مع أثر عكسي/أمامي: ملفات ودوال/صفحات/أدوار/حالات/جداول/عقود API وتكاملات/إعدادات/Cache/Queue/RTL/اختبارات. قارن إعادة الاستخدام والتعديل والإضافة؛ تجنب التكرار وطبقات workaround.
3. خطة إصلاح قابلة للتراجع؛ لا حذف بيانات أو تغيير مالي أو أسرار أو تكاليف أو نشر أو إعادة هندسة خارج التفويض. حافظ على عقود API والتوافق ومخطط DB أو استخدم migration مدروسة ونسخة واستعادة.
4. تنفيذ أصغر تغيير جذري واضح في فرع مستقل؛ لا ملفات vendor أو كود مولد أو ملفات غير مرتبطة إلا بإذن وسبب. لا تعطيل أمان لتجاوز عطل. اختبر قبل/بعد الحالات الإيجابية والسلبية والفشل والتزامن عند الحاجة.
5. حدّث الوثائق المتأثرة، فهارس reverse dependencies، changelog بالفرق قبل/بعد (أرقام hunks وcommit)، issues/proposals/decisions/status، ونتيجة PASS/FAIL/NOT TESTED/BLOCKED. لا تضع أسرارًا في الفرق. راجع الجودة، سلّم PR، لا تنشر تلقائيًا.
## 5. تعريف اكتمال الدراسة
معادلات تغطية من manifest (متوقع/موثق/مستثنى مبرر/غير مفحوص) لكل ملفاتنا، رموزها، صفحاتها، مساراتها، جداولها، أعمدتها، الإعدادات، السيناريوهات، المكونات، API endpoints، وظائف cron/jobs، الأدوار والتكاملات. تحقق اتساق الإحالات والمعرفات، لا روابط مكسورة، لا وثيقة فارغة محسوبة مكتملة. كل حقل/زر/route/input/output/hook/status وكل أثر ضمن النطاق له توثيق أو سبب استثناء. الاختبارات غير المنفذة تذكر صراحة. اختبار وكيل جديد بمهام نموذجية دون مسح شامل، مع مراجعة نقاط الكود الضرورية.

## 6. التنفيذ الدوري (إضافة v1.1)
[RESUME-PROTOCOL.md](RESUME-PROTOCOL.md) و[STATE-SCHEMA.md](STATE-SCHEMA.md) و[REGISTRY-MAP.md](REGISTRY-MAP.md) قواعد ملزمة. استأنف من حالة محفوظة، واحفظ تقدمًا حقيقيًا على دفعات؛ لا تكرر المكتمل. لكل مهمة نطاق كتابة مستقل؛ T5 وحده يدمج اكتشافات المهام في السجلات المركزية ويعيد الفجوات لأصحابها.


---

## النص الكامل: docs/00-governance/BASELINE.md

# النسخة المرجعية
المستودع 7eaur/linksoft. خط أساس الدراسة: فرع railway-deployment، commit d166a513988abce8b705de057665f63a3fe04e70 (دمج التعريب). جذر التطبيق project/project؛ الأصل SQL project/SQL/install.sql؛ اقرأ الترحيلات لتحديد المخطط الفعلي للنسخة. التوثيق على docs/change-history، والكود المرجعي يُقرأ من SHA المثبت لا من نسخة كود التوثيق القديمة. هذه المراجعة لا تفترض أن كل إعداد حي مطابق للمصدر. سجّل أي اختلاف في الإنتاج كدليل منفصل مع تاريخ، وأي commit لاحق كفرق معزول؛ لا تُغيّر خط الأساس تلقائيًا. لا تنشر أو تتصل بخدمات مدفوعة.

---

## النص الكامل: docs/00-governance/TEMPLATES.md

# قوالب إلزامية
ترويسة كل سجل: id، title، owner_task، baseline_sha، source_path:lines، evidence_type، status، last_verified_utc، related_ids، open_questions.
- FILE: path, bytes, total_lines, code/comment/blank (إن أمكن مع ذكر الأداة والقياس)، type, package, مسؤولية، قائمة symbols (class/function/method/field)، ملخص كل كتلة ومعناها وأرقامها، caller/callee، input/output/type، شروط وexceptions، DB read/write، async/events/cache/storage، config، visibility، dependencies وreverse references، tests، change points، linked IDs. ملف طويل يقسم بكتل، لا شرح سطحي.
- DB/ENTITY: table, migration/dump version, column/type/nullable/default/meaning/status enum, PK/FK/unique/index, cardinality actual vs logical, relation/pivot/polymorphic, model, fillable/casts/scopes/events, readers/writers, data lifecycle, transactions/locking/retention, sensitive data classification, ERD.
- ROUTE/API: route name, method, URI template, API version, controller, middleware/guard/policy, auth/role, request headers/query/body/form types/required/limits/validation, response HTTP status/schema/fields/errors/pagination/redirect/view, sample synthetic request/response, consumers (web/mobile/external), ownership, side effects, related DB/settings/components/tests.
- PAGE: role, route, controller+view, layout/theme/lang/dir, all sections/actions/buttons/forms/modals, each input name/type/required/default/options/validation/visible conditions, source of display data, output/state/loading/empty/error, events/AJAX, assets, shared components+all consumers, responsive/RTL cases, permissions, linked scenario, tests.
- COMPONENT: ID/path/symbol, contract props/slots/events/state/styles/selectors/JS, inputs/outputs/defaults, dependencies, direct+transitive consumers with file:line and variant, override points, side-effects, impact matrix, safe change guidance and regression tests.
- SCENARIO: actors/preconditions, trigger, ordered steps per layer, payload/schema, read/write, decisions/branches, status state machine (initial/transitions/terminal/retry), permissions, success/error/rollback/duplicate/concurrency, external/async, UI and API outputs, test fixture and result, Mermaid sequence/flow.
- SETTING: key, category, editable from UI/ENV/code/not supported, form label/type/default/options/validation, permission, route+handler, storage/precedence/cache/refresh/restart, affected pages/modules/jobs/API/DB, safe value change and test.
- INTEGRATION/JOB: service and purpose, inbound/outbound contract, auth secrets names only, timeout/retry/idempotency/schedule/timezone/queue/worker, errors/fallback/security/privacy, actual implementation vs stub, dependencies, isolated test.
- ISSUE: ID, evidence, actual vs expected, risk/severity, affected IDs, status, suggested remediation/test, no exploit instructions or secrets, owner; distinction proven vs suspected.
- CHANGE/DECISION/PROPOSAL: ID, status (proposed/approved/rejected/implemented), reason, alternatives, before/after paths/hunks/commit links, impact, tests, rollout/rollback, owner/date; proposal not implementation.
- MANIFEST: per item ID,type,source SHA,path/symbol,owner,status,doc path, evidence, dependency IDs, last verified, exclusion reason. CSV/JSONL acceptable; no secret data. Report totals calculated from manifest, not guessed.

---

## النص الكامل: docs/00-governance/TASK-BOARD.md

# سجل المهام الخمس — جدولة متكررة
الطلب: كل مهمة مرة في الساعة، بتوقيت اليمن Asia/Aden، على الدقائق 00/12/24/36/48. بدء الدورة من 29 نوفمبر 2026 الساعة 04:00. تحقق من جدولة الخدمة الفعلية؛ هذا الجدول يصف الخطة وليس دليل تنفيذ. مواعيد البدء ليست ضمانًا لانتهاء السابق؛ اتبع RESUME-PROTOCOL وSTATE-SCHEMA. خط الأساس d166a513988abce8b705de057665f63a3fe04e70 ثابت. دراسة وتوثيق فقط. لا توقف أو تعيد ضبط مهمة أخرى. حالة كل مهمة في checkpoint الخاص بها لا في صف يدوي يتقادم.
| ID | التكليف | الدقيقة كل ساعة | حالة/نقطة الاستئناف |
|---|---|---:|---|
| T1 | [البنية والملفات وقاعدة البيانات](tasks/01-foundation.md) | :00 | [checkpoint](state/T1/checkpoint.json) / [تقرير](results/T1.md) |
| T2 | [الباكند والمنطق التجاري](tasks/02-backend.md) | :12 | [checkpoint](state/T2/checkpoint.json) / [تقرير](results/T2.md) |
| T3 | [الواجهات والمكونات والإعدادات](tasks/03-frontend.md) | :24 | [checkpoint](state/T3/checkpoint.json) / [تقرير](results/T3.md) |
| T4 | [API والتكاملات والأمان](tasks/04-contracts.md) | :36 | [checkpoint](state/T4/checkpoint.json) / [تقرير](results/T4.md) |
| T5 | [المراجعة والتغطية والربط](tasks/05-acceptance.md) | :48 | [checkpoint](state/T5/checkpoint.json) / [تقرير](results/T5.md) |


---

## النص الكامل: docs/00-governance/RESUME-PROTOCOL.md

# بروتوكول التنفيذ المتكرر واستئناف الدراسة — v1.1
المرجع docs/change-history؛ المصدر الثابت في BASELINE.md؛ جميع المسارات التالية نسبة إلى docs. كل تشغيل هو دفعة دراسة واحدة قابلة للاستئناف وليس مهمة جديدة. لا تغيّر المصدر أو قاعدة البيانات أو الاستضافة أو المهام الأخرى. لا تستخدم ذاكرة المحادثة بدل الحالة المحفوظة.

## قبل العمل
1. اقرأ AGENTS وPROTOCOL وTEMPLATES وTASK-BOARD وملف تكليفك. اقرأ أحدث HEAD ثم state/Tn/checkpoint.json وbacklog.csv وrun-log.md وmanifest-Tn.csv وresults/Tn.md؛ راجع فجوات T5 الموجهة إليك. لا تستبدل هذه الملفات بملفات فارغة ولا تبدأ من الصفر.
2. سجل run_id فريدًا UTC ومعرف المهمة وSHA الخط الأساس وHEAD التوثيق، وحالة RUNNING في checkpoint باستخدام compare-and-swap عبر expected_sha. إذا ظهر تشغيل آخر للمهمة نفسها وله lease صالح فلا تبدأ دراسة ثانية؛ اخرج بتقرير SKIPPED. lease تنسيقي لا قفل منصّة؛ مدته 60 دقيقة من آخر heartbeat، ولا تسترجع lease منتهية إلا بعد مراجعة آخر commit ونتائجها. عند تعارض HEAD اقرأ أحدث الملفات وادمج تحديثاتك الخاصة فقط، دون force أو الكتابة فوق غيرك.
3. أنشئ أو وسّع backlog من جرد حقيقي للملفات/الرموز/الصفحات/الحقول/الكيانات حسب نطاقك. أعط كل عنصر ID ثابتًا، مصدرًا ومالكًا، حالة، تبعيات، ترتيبًا؛ لا تحسب العنصر قبل حصره. T1 يجرد الشجرة كاملة على دفعات دون اعتماد على استجابة recursive مبتورة. T2–T4 يعملون على النطاق المستقل المتاح حتى إن لم يكتمل T1، ويصالحون الجرد لاحقًا.

## أثناء العمل
4. اختر دفعة من PENDING/PARTIAL/BLOCKED القابلة للاستكمال وفق التبعيات. لا تعيد فحص VERIFIED بلا سبب موثق (تعارض دليل/تغير المصدر/طلب T5 محدد). احفظ last_item وnext_item وsource path + line/range + symbol + cursor/subtree عند الحاجة. الملف الطويل يمكن تقسيمه حسب الدوال/الكتل؛ لا يعتبر مكتملًا إلا بعد استكمال الكتل.
5. عبئ ملفات المعرفة الأصلية المحددة في REGISTRY-MAP.md وقوالب TEMPLATES: لكل ملف حجم وعدد أسطر حقيقي وأقسام ودوال ومدخلات ومخرجات واعتماديات ومستهلكون وآثار جانبية؛ لكل صفحة كل عنصر ومدخل/مخرج وسيناريو؛ لكل كيان وجدول حقل وعلاقة؛ لكل API عقد بيانات ومدخلات/مخرجات ومستهلكون وحالات؛ لكل مكون أماكن الاستخدام والأثر. لا تكتب نتائج عامة فقط. استعمل IDs وروابط وإحالات بدل نسخ الحقيقة بين أقسام متعددة. ملفات السجل الكبيرة تقسم إلى أجزاء ذات IDs مستقرة وروابط من السجل الأساسي.
6. سجل اكتشاف المشكلة في state/Tn/findings.md فورًا (معرف ثابت، دليل، أثر، درجة الثقة، توصية دفاعية). سجل الاقتراح في state/Tn/proposals.md، والطلب على مهمة أخرى في state/Tn/handoffs.md. T5 مالك دمج هذه السجلات في KNOWN-ISSUES وPROPOSALS وTECHNICAL-DEBT وDECISIONS دون تكرار أو اعتبار اقتراح معتمدًا. لا تخزن أسرارًا أو بيانات خاصة أو تعليمات استغلال؛ المصدر العام لا يبرر نشرها. التعديل الفعلي فقط يسجل في CHANGELOG مع الفرق وSHA؛ الدراسة لا تعدل كودًا.
7. احفظ كل دفعة صغيرة مكتملة فعليًا في Git: الوثائق + manifest + backlog + checkpoint + run-log في commit واحد قدر الإمكان. لا تترك جميع المخرجات حتى نهاية التشغيل. حدّث heartbeat وcoverage وcursor. إذا انقطع التشغيل قبل commit فلا تعدّ الدفعة محفوظة؛ يبدأ التشغيل القادم من آخر commit مثبت. لا تدّع اختبارًا غير منفذ.

## قبل انتهاء كل تشغيل
8. حدّث results/Tn.md بتقرير تراكمي لا يمحو تاريخ run-log: المنجز بالدليل، المتبقي حسب الفئات، blockers/unknown، gaps IDs، آخر ملف/رمز، التالي بالتحديد، commit سابق مثبت، حدود الفحص، قياسات محسوبة من manifest الفعلي (expected/verified/excluded_with_reason/partial/blocked/pending/unknown). لا تعتبر unknown أو ملفات placeholder مكتملة؛ التغطية غير معلومة حتى الحصر.
9. اكتب checkpoint.json بالحالة PARTIAL أو BLOCKED أو READY_FOR_REVIEW وأفرغ lease عند انتهاء التشغيل. لا تضع COMPLETE قبل مطابقة scope والـmanifest وعدم وجود فجوات لازمة. T5 يراجع كل ساعة الفجوات والتحقق المتقاطع ويكتب state/T5/handoffs.md ومعرفات return-to-owner؛ لا يعيد عمل T1–T4، ولا يقر الاكتمال إذا بقي أي نقص. كل مالك يقرأ طلبات T5 في التشغيل التالي ويغلقها بالدليل.
10. عند READY_FOR_REVIEW انتظر التحقق أو عالج طلبات التغطية الجديدة بدل إعادة التحليل. عند ACCEPTED من T5 (مع دليل شامل) اجعل التشغيل التالي no-op ما لم توجد فجوة جديدة/تغيير معتمد في baseline؛ أبلغ المستخدم أن الدراسة جاهزة للمراجعة وأن إيقاف الجدولة ممكن، ولا تعدل جدولة مهمة أخرى من داخل التشغيل. لا تكرر تقريرًا بلا تقدم. التكرار كل ساعة لكل مهمة، وليس تشغيلًا مضمون المدة أو حاجزًا يمنع تزامنها مع الأخرى.


---

## النص الكامل: docs/00-governance/STATE-SCHEMA.md

# عقد الحالة المستمرة
لكل T1..T5 مجلد state/Tn. checkpoint.json مصدر الحالة اللحظية؛ backlog.csv الأعمال حسب IDs؛ run-log.md تاريخ تشغيل append-only؛ findings.md ملاحظات؛ proposals.md اقتراحات؛ handoffs.md طلبات ربط/تغطية موجهة. manifest-Tn.csv دليل التغطية؛ results/Tn.md تقرير تراكمي. لا تضع محتوى وهميًا في هذه الملفات. الحقول:
- checkpoint: schema_version, task_id, baseline_sha, status (PREPARED/RUNNING/PARTIAL/BLOCKED/READY_FOR_REVIEW/ACCEPTED), run_id, lease_until_utc, heartbeat_utc, last_saved_utc, last_completed_item_id, next_item_id, cursor (source_path,line_start,line_end,symbol,subtree/page), counts (expected,verified,excluded_with_reason,partial,blocked,pending,unknown), blockers, dependencies, previous_verified_doc_commit. null يعني لم يُقَس، لا صفر. لا يمكن تسجيل SHA الالتزام الذي يحتوي نفسه؛ previous_verified_doc_commit يشير إلى سابقه؛ اقرأ HEAD لإثبات commit الحالي.
- backlog: item_id,type,source_path,symbol_or_range,priority,status,depends_on,doc_path,evidence_ref,exclusion_reason,last_run_id,next_step. حالة PENDING/PARTIAL/BLOCKED/VERIFIED/EXCLUDED. ID مشتق من type+path+symbol أو معرف مستقر.
- manifest: item_id,type,source_sha,source_path,symbol_or_range,owner,status,doc_path,evidence_ref,dependency_ids,last_verified_utc,exclusion_reason. عنصر واحد لكل ID؛ ادمج لا تكرر.
- run-log: run_id، بدء/نهاية UTC، baseline، commit قبلي، عناصر/وثائق تم حفظها، قياسات قبل/بعد، next cursor، blockers، نتيجة التشغيل. أضف صفًا أو فقرة لكل دفعة/تشغيل؛ لا تحذف التاريخ.
- نتائج T5: ACCEPTED يتطلب تغطية جميع الفئات من الجرد، مستندات فعلية، روابط صحيحة، اختبارات موثقة أو حدود صريحة، فجوات مانعة = صفر؛ لا يعادل الجاهزية التجارية. حالة التعارض تعاد إلى مالكها، لا تعدل مخرجاته مباشرة.


---

## النص الكامل: docs/00-governance/REGISTRY-MAP.md

# خريطة الملفات الثابتة وملاكها
هذه الملفات نقاط دخول حقيقية، تُملأ بالبيانات الموثقة تدريجيًا. لكل ملف مالك؛ لا تتكرر الحقائق بين الملفات. يمكن إضافة ملفات تفصيلية تحت مجلد الملف وتربط بالفهرس. لا يحسب الهيكل أو الصفوف الفارغة توثيقًا. سجلات المشروع الأصلية CHANGELOG.md وKNOWN-ISSUES.md وLOCALIZATION-SYSTEM.md وPROJECT-ROADMAP.md لا تُنسخ؛ سجلات 15-history/DECISIONS.md وTECHNICAL-DEBT.md و16-roadmap/PROPOSALS.md تدمج بإشراف T5. كل مهمة تكتب state/Tn وmanifest-Tn وresults/Tn.

| الملف | المالك | الغرض |
|---|---|---|
| [01-project-overview/FEATURES.md](../01-project-overview/FEATURES.md) | T1 | المميزات الفعلية والأدوار والحدود ومدخلات كل ميزة |
| [01-project-overview/ROLES.md](../01-project-overview/ROLES.md) | T1 | الأدوار المعلنة والمثبتة؛ الصلاحيات الدقيقة في T4 |
| [02-architecture/TECH-STACK.md](../02-architecture/TECH-STACK.md) | T1 | التقنيات والإصدارات والاعتماديات والتراخيص |
| [02-architecture/FILE-CATALOG.md](../02-architecture/FILE-CATALOG.md) | T1 | فهرس ملفات المصدر ومقاييسها وتصنيفها؛ التفاصيل الرمزية T2/T3/T4 |
| [02-architecture/REQUEST-LIFECYCLE.md](../02-architecture/REQUEST-LIFECYCLE.md) | T1 | مخططات المعمارية والطلب والاستجابة والتدفقات العامة |
| [03-database/TABLES.md](../03-database/TABLES.md) | T1 | جميع الجداول والحقول والمفاتيح والفهارس والقيود وقيم الحالات |
| [03-database/ENTITIES-RELATIONS.md](../03-database/ENTITIES-RELATIONS.md) | T1 | الكيانات والعلاقات الحقيقية والمنطقية وقارئية وكاتبو الحقول |
| [03-database/ERD.md](../03-database/ERD.md) | T1 | مخطط ERD شامل ومخططات فرعية موثقة |
| [04-modules/MODULE-CATALOG.md](../04-modules/MODULE-CATALOG.md) | T2 | كل وحدة ومكون خلفي ودواله ومسؤولياته وسيناريوهاته |
| [04-modules/FILE-DETAILS.md](../04-modules/FILE-DETAILS.md) | T2 | فهرس وثائق كل ملف خلفي ودالة وكتلة كود |
| [05-pages/PAGE-CATALOG.md](../05-pages/PAGE-CATALOG.md) | T3 | كل صفحة وإجراء وحقل ودور وثيم وعقد الإدخال والإخراج |
| [06-components/backend/COMPONENTS.md](../06-components/backend/COMPONENTS.md) | T2 | المكونات الخلفية المشتركة وجميع مستهلكيها |
| [06-components/frontend/COMPONENTS.md](../06-components/frontend/COMPONENTS.md) | T3 | المكونات الأمامية المشتركة والـlayouts والـCSS/JS وأماكن الاستخدام |
| [06-components/IMPACT-MATRIX.md](../06-components/IMPACT-MATRIX.md) | T5 | مصفوفة مجمعة لأثر تعديل أي مكون على الصفحات والسيناريوهات والعقود |
| [07-scenarios/business/SCENARIOS.md](../07-scenarios/business/SCENARIOS.md) | T2 | سيناريوهات الأعمال والمنتجات والطلبات والمخزون والمحفظة وكل حالات الفشل |
| [07-scenarios/ui/SCENARIOS.md](../07-scenarios/ui/SCENARIOS.md) | T3 | سيناريوهات التصفح والإدارة والنماذج والأزرار والتفاعل |
| [07-scenarios/integrations/SCENARIOS.md](../07-scenarios/integrations/SCENARIOS.md) | T4 | سيناريوهات API والمزودين والإشعارات والتكاملات |
| [08-business-rules/RULES.md](../08-business-rules/RULES.md) | T2 | الشروط التجارية والمعادلات والأسعار والحدود وانتقالات الحالة |
| [09-settings/SETTINGS-REGISTRY.md](../09-settings/SETTINGS-REGISTRY.md) | T3 | كل إعداد وموضع تعديله ومصدره وتأثيره وما لا يمكن تغييره من اللوحة |
| [10-integrations/API-CONTRACTS.md](../10-integrations/API-CONTRACTS.md) | T4 | عقود بيانات التطبيق وWeb AJAX والطلبات والاستجابات |
| [10-integrations/PROVIDERS.md](../10-integrations/PROVIDERS.md) | T4 | المزودون والتكاملات الخارجية الفعلية أو غير المكتملة |
| [11-security/PERMISSIONS.md](../11-security/PERMISSIONS.md) | T4 | مصفوفة أدوار وصلاحيات وملكية وحماية المدخلات |
| [12-infrastructure/foundation/RUNTIME.md](../12-infrastructure/foundation/RUNTIME.md) | T1 | البنية التحتية والخدمات والنطاقات والروابط والتخزين والنشر |
| [12-infrastructure/jobs/JOBS-SCHEDULER.md](../12-infrastructure/jobs/JOBS-SCHEDULER.md) | T4 | كل job/cron وتوقيته ومدخلاته ومخرجاته وتبعياته وآثاره |
| [13-testing/TEST-MATRIX.md](../13-testing/TEST-MATRIX.md) | T5 | مصفوفة حالات الاختبار والأدلة والتغطية |
| [14-audit/COVERAGE.md](../14-audit/COVERAGE.md) | T5 | مراجعة التغطية الكاملة والمقامات والفجوات |
| [14-audit/GAPS.md](../14-audit/GAPS.md) | T5 | طلبات التغطية المتقاطعة الموجهة للمهام المالكة |
| [17-indexes/MASTER-INDEX.md](../17-indexes/MASTER-INDEX.md) | T5 | فهرس واحد للانتقال من أي ملف أو صفحة أو جدول أو عقد إلى التوثيق |


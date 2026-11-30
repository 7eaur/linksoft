# مكونات مخزون الأكواد وعلاقات التأثير واللغة

المعرف T3-CARDS-CODE-REVERSE. المالك T3. المصدر `d166a513988abce8b705de057665f63a3fe04e70`. التشغيل `T3-20261130T034521Z-reverse`. تحقق المصدر 2026-11-30T03:48:44.348171Z. الحالة PARTIAL. الأدلة مصدر ثابت واستخراج حرفي على 433 قالب Blade. الاختبارات التشغيلية والبصرية NOT TESTED.

## المقام وطريقة القياس

حُصرت ملفات `project/project/resources/views` المتعقبة على SHA المثبت. قُرئ نص كل قالب، وجُمعت مواضع المطابقة الحرفية بحسب السطر. تحفظ [CSV](../../17-indexes/machine/T3/code-shared-consumers.csv) جميع المواضع الملتقطة و[JSON](../../17-indexes/machine/T3/code-shared-consumers.json) الأنماط والعدادات والحدود. مرجع blob لكل ملف موجود في `resources.csv` المشترك. لا يتضمن الاستخراج قيم أكواد أو بيانات من قاعدة حية.

| العقد المشترك | ملفات ذات تطابق | مواضع حرفية | ما يثبته |
| --- | --- | --- | --- |
| include لمكون admin.delete-modal | 11 | 11 | المستهلكون المباشرون للمكون المشترك وفق صيغة include المحصورة |
| extends لتخطيط admin.layouts.app | 130 | 130 | مسار وصول JS والتنسيق والمظهر من تخطيط الإدارة إلى القوالب الملتقطة |
| معرفات الفلتر الثلاثة في main.js | 28 | 75 | مواضع يجب مراجعتها عند تغيير reset والإغلاق ومسح التاريخ |
| markup رفع الملف | 55 | 156 | مواضع صنف أو metadata الرفع، لا دليل تفعيل منفصل لكل موضع |
| مرجع أو تهيئة HSFileAttach | 48 | راجع CSV | تحميل أو إنشاء صريح للمكتبة في قوالب أخرى |
| include للتنسيق اللغوي العام | 14 | 14 | جذور دخول CSS إلى المتجر والإدارة والدفع والحالات |

المقام 433 لقوالب Blade. أعداد الصفوف نتائج بحث حرفي. ملفات المستهلكين تحتاج تحليلها الخاص قبل قبولها، ولا يحول فحص مرجع داخلها صفها إلى VERIFIED. الصيغ الديناميكية وتوليد DOM خارج هذه الأنماط تحتاج تحققًا مستقلًا.

## تهيئة رفع CSV واختلافها عن بقية الإدارة

- [project/project/resources/views/admin/card/code/index.blade.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L352-L378) يحمل TomSelect وDataTables وFlatpickr وselect، ويكتب اسم الملف في importFilename عبر textContent. [project/project/resources/views/admin/layouts/app.blade.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/layouts/app.blade.php#L119-L137) يحمل ملفات التخطيط العامة وmain.js، دون تحميل صريح لمكتبة HSFileAttach في هذه السلسلة.
- ملف المكتبة موجود بالفعل في `project/project/assets/admin/js/hs-file-attach.min.js`، blob `7ab580e6dd344b8a01ea9f9e597e9a646d6a9e27`، 6,492 بايت. ترويسة الكود تعلن الإصدار 3.0.0 بتاريخ 22 فبراير 2021 ورخصة Htmlstream Libraries. فحص metadata يثبت مفاتيح textTarget وallowTypes وmaxFileSize ورسائل الخطأ. المصدر مجمع في سطر واحد؛ هذه قراءة لعقد الإدماج، وليست تدقيقًا لجميع وظائف الطرف الثالث.
- مثال تهيئة فعلي [project/project/resources/views/admin/profile.blade.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/profile.blade.php#L357-L373) يحمل الملف وينشئ `new HSFileAttach('.js-file-attach')`. مثال مستقل [project/project/resources/views/admin/card/create.blade.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/create.blade.php#L183-L212) يفعل الشيء نفسه. يستبقي هذا الفرق مثبتًا على المصدر بدل افتراض غياب المكتبة من المشروع.
- النافذة [project/project/resources/views/admin/card/code/export-import-modal.blade.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/export-import-modal.blade.php#L44-L67) تضع class وخيارات allowTypes للرفع. لم يُرصد تحميل أو إنشاء صريح للمكتبة على سلسلة شاشة الأكواد المذكورة. لا يمكن اعتماد metadata وحدها ضمانًا لفحص نوع الملف في المتصفح. يبقى تحقق MIME على الخادم وفق متحكم الاستيراد، واسم الملف يعرض بواسطة listener محلي مستقل.
- ID importImg مكرر بين صورتي المظهر. تهيئة المكتبة كحل محتمل تستلزم أولًا اختيار هدف فريد وتحقق default/dark واسم الملف الطويل. هذه توصية تحقق وليست تعديلًا مطبقًا. لا تشغيل للواجهة أو طلب استيراد حي.

## الكاتب والقارئ لتفضيل اللغة والاتجاه

1. [project/project/routes/web.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/web.php#L47-L53) هو GET language/{locale}. يفحص canSelect قبل setPreference، ثم يعيد back. [project/project/app/Http/Controllers/FrontendController.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/FrontendController.php#L383-L404) يكتب التفضيل نفسه من settingChange بعد التحقق من language. تحديث العملة جزء مستقل في هذا الطلب.
2. [project/project/app/Http/Middleware/Language.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Middleware/Language.php#L26-L43) يعطي الأولوية لكوكي site_locale المضافة إلى طابور الاستجابة، ثم الكوكي الواردة إذا كانت صالحة، ثم session lang، ثم اختيار اللغة الافتراضية النشطة عند توافر العربية، وأخيرًا fallback ar. منطق ar/en مقبول صراحة في canSelect؛ اللغات الإضافية تحتاج سجلًا نشطًا واسمًا مطابقًا للنمط.
3. [project/project/app/Http/Middleware/Language.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Middleware/Language.php#L46-L74) يحول ar إلى RTL وen إلى LTR، أو يقرأ rtl من اللغة الإضافية. setPreference يضع الكوكي بعمر الجلسة أو صفر عند expire_on_close، ويكتب lang/rtl ويغير app locale. هذه أولوية الاختيار الفعلية، وليست قراءة lang من HTML فقط.
4. [project/project/app/Http/Kernel.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Kernel.php#L33-L45) يضع Middleware اللغة بعد StartSession وقبل CSRF وPreview داخل web. handle يعيد كتابة lang وrtl لكل طلب web وفق الأولوية السابقة. [project/project/resources/views/admin/layouts/app.blade.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/layouts/app.blade.php#L2-L2) يقرأ session rtl مع fallback للغة ar، بينما الخط يتبع lang. تغيير اتجاه الجلسة منفردًا قد تعيده طبقة اللغة في الطلب التالي.
5. تاريخ CSV صادر من إعداد date_time_format، لا من اختيار اللغة تلقائيًا. مخطط basic_controls يعلن admin_prefix عند install.sql:87 وdate_time_format عند :138 كحقول nullable مع DEFAULT NULL. لا تُنسخ صفوف dump. لا توجد دلالة في هذه الحقول على تحويل أرقام الحالة إلى نص مترجم في ملف CSV.

## مصفوفة الأثر وخطة التحقق

| التغيير المحتمل | مسار الأثر ومراجعة المستهلكين | اختبار معزول مطلوب |
| --- | --- | --- |
| ID أو class داخل نافذة التأكيد | 11 include مباشرًا، ثم handlers المالك لكل صفحة؛ تشابه class لا يعني تطابق payload | تأكيد وإلغاء وEsc وتركيز وطلب فاشل وتحديد متعدد |
| main.js reset أو إغلاق القائمة | 28 قالبًا تحمل معرفات الفلتر الملتقطة، تحت مسار التخطيط العام | TomSelect وFlatpickr وقيم النموذج وطلب DataTables بعد reset |
| تحميل أو تهيئة مكون الرفع عالميًا | 55 ملف markup و48 ملف تحميل/إنشاء؛ افحص خطر التهيئة المزدوجة قبل نقلها إلى layout | اسم الملف وملف فارغ وامتداد غير مسموح والظهور في المظهرين |
| تغيير Language writer أو ترتيب web | جميع مستهلكي تخطيطات locale، ومنهم الإدارة وشاشة المخزون | switch ar/en قبل طلب موازٍ، كوكي أقدم من session، لغة إضافية معطلة، حفظ RTL/LTR |
| CSS لغوي عام | 14 موضع include مباشرًا ومنها تخطيط الإدارة و130 extends ملتقطًا | هاتف/حاسوب وجدول ومودال وحقول أكواد مختلطة دون تمرير زائد |

هذه المصفوفة تحدد مسارات المراجعة قبل أي تعديل للمكونات المشتركة. تبقى الملفات نفسها دون تغيير. فحص المراجع مكتمل ضمن الأنماط والمقام المعلنين، بينما التحقق البصري والتحليل الدلالي الكامل لكل صفحة مستهلكة لم ينفذا.

## التسليم والاستئناف

تُغلق فجوة العثور على ملف plugin ومراجع تحميله، وتُستكمل سلسلة writer/reader للغة وDDL حقلي الوحدة. يبقى T3-CARDS-STOCK-02 جزئيًا حتى التحقق البصري والتهيئة الفعلية وحدود المكونات الديناميكية. يحفظ هذا التشغيل تقدمًا دلاليًا وإحالات جديدة دون زيادة صورية في عدد القوالب المكتملة. الخطوة التالية محددة بتوثيق شاشة إدارة البطاقة في CARDS-CATALOG بالاعتماد على نطاق T1، مع إبقاء اختبارات هذه الوحدة في المتبقي.

## ربط مراجع Blade الحرفية

أضاف الاستخراج عبر 433 قالبًا 311 إحالة حرفية محلولة بين 187 ملفًا مستهلكًا و55 ملفًا مستهدفًا، مع 2 إحالة حرفية غير محلولة محفوظة للمراجعة. رُبطت معرفات القوالب المستهدفة الموجودة بالفعل في manifest/backlog. أصبح عدد صفوف manifest ذات تبعيات 191 من433. الدليل [CSV](../../17-indexes/machine/T3/view-reference-edges.csv) و[الحدود والمقاييس](../../17-indexes/machine/T3/view-reference-graph.json). لا تحسم هذه المطابقة الشروط الديناميكية أو معنى كل واجهة، ولم تتغير حالات PENDING/PARTIAL.

المرجعان غير المحلولين هما admin.layouts.master من admin/auth/passwords/change.blade.php:1، وlayouts.app من admin/auth/passwords/confirm.blade.php:1. قورنت المسارات بقائمة ملفات المصدر المتعقبة. يتطلب أثرهما التشغيلي إثبات مسار يصل إلى القالبين، مع الرجوع إلى تحليل auth السابق وT3-F014.

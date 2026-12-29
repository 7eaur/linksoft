# قائمة أكواد خدمة البطاقة والبحث في الإدارة

المعرف T3-CARDS-STOCK-01. المالك T3. المصدر [d166a513](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php). التشغيل T3-20261129T213540Z-pilot. قبول هذا التسليم على مستوى نطاق القائمة والبحث. التغطية للقالب PARTIAL بسبب النوافذ والتغييرات الجماعية المتبقية. الاختبار بصريًا وتشغيليًا NOT TESTED.

| الوظيفة | المدخلات والسلوك المصدرّي |
| --- | --- |
| الرأس والإحصاءات | `admin.layouts.app` ثم `x-page-header`. اسم الخدمة من `service.name`. المقاييس القابلة للعرض في `statsSection` هي المتاح وغير المتاح والمنشأ اليوم وهذا الشهر، مع الإجمالي والنسب. انظر [6–91](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L6-L91). |
| تغيير الخدمة | قائمة `services` من البطاقة نفسها. اسم البطاقة من `service.card`، والقائمة تستخدم `service_id` في رابط `admin.cardServiceCode.list` وتبرز الخدمة الحالية. تاريخ إنشاء الخدمة يأخذ تنسيق الإعداد `basicControl()->date_time_format`. [93–121](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L93-L121) |
| البحث والترشيح | بحث سريع `#datatableSearch` مربوط بالجدول. نموذج البحث المتقدم يقرأ حقل الكود `name`، الحالة `filterStatus` بقيم `all/1/0`، و`filterDate` بصيغة `d/m/Y` أو مدى. يعيد تحميل `admin.cardServiceCode.search` لنفس الخدمة. [129–141](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L129-L141) · [189–270](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L189-L270) · [444–452](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L444-L452) |
| النتائج | DataTables يعالج الطلب في الخادم. الأعمدة المتوقعة `checkbox`، `passcode`، `status` و`created_at`، مع عداد التحديد والتنقل وحجم الصفحة. تستدعي خانة الكود دالة النسخ من الصف، من دون إظهار قيم أكواد في التوثيق. [274–341](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L274-L341) · [397–442](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L397-L442) |
| التعريب والمقاسات | اتجاه الصفحة وإعداد المظهر يرثان تخطيط الإدارة؛ العمودان `col-lg-4` و`col-lg-8` والجدول `table-responsive`. تنبيه عدم وجود نتائج مترجم وله أصلان للمظهر العادي والداكن. النصوص `Service Codes` و`Any status` و`Copied:` حرفية في المصدر المثبت. [التخطيط](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/layouts/app.blade.php#L2-L29) · [397–439](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L397-L439) |

مدخلات العرض الثلاثة تأتي من `CardServiceCodeController::list` أسطر 20–38. عقد نتائج `search` ينتقل إلى T4. يرتبط القالب بنوافذ الإنشاء والاستيراد والتصدير والحذف، ومكوّن الرأس وملفات JS/CSS في التخطيط. حالات النوافذ والتعديلات الجماعية ضمن CARDS-STOCK-02. آثار تغييرات قالب التخطيط تعم مستهلكيه. PASS هنا لمطابقة المصدر لهذا النطاق. لا لقطات أو نتائج متصفح.

## A02-R02 — تنفيذ معالجات التحديد بوحدة JavaScript معزولة
2026-12-04 UTC | رأس الوثائق `1d43689000c3a6bab1c33761d89fbe3a3a94ba85` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL. هذه عودة لفجوة اختبار قائمة `TEST:admin-card-stock-selection-contract` وA08-U29، لا إعادة تحليل كل صفحة المخزون ولا تغيير نقطة A08.

### المصدر وطريقة التجربة
[الفاحص](../13-testing/checks/card_stock_selection_unit.cjs) يستخرج المعالجات الأربعة الأصلية من index.blade.php L455–510 دون تعديل أجسامها، ويشغّلها في Node VM. يستخرج أيضًا جسم `HSCore.components.HSDatatables.select` من `assets/admin/js/theme.min.js` (byte offsets 33645–34607، النهاية exclusive). [نتيجة target](../17-indexes/machine/manual/A02-selection-unit-target.json) و[نتيجة observed](../17-indexes/machine/manual/A02-selection-unit-observed.json) تحفظان SHA/blob وبصمة المقاطع والنتائج المتوقعة والفعلية؛ الملفان ومقطعاهما متطابقان بين النسختين.

jQuery وDataTable وDOM بدائل محدودة لعقود العمليات المستخدمة، وليست المكتبات الحقيقية. AJAX يلتقط IDs وهمية فقط دون إرسال، ولا يشغّل callback النجاح أو إعادة التحميل. ترتيب direct handler ثم delegated handler مُنمذج صراحة. أحداث DataTable select/deselect تستدعى من بيانات الاختبار؛ لم يثبت أنها تُصدر فعليًا في المتصفح بهذه الصفحة. لا PHP أو DB أو HTTP أو بيانات عملاء أو أكواد صالحة للصرف.

| الاختبار في كل SHA | النتيجة | الدلالة وحدودها |
|---|---|---|
| رأس الجدول يحدد صفوف المخزون في المعالج المحلي | PASS_UNIT_JS | الصفان الوهميان يصبحان محددين |
| الرأس لا يغير checkbox خارج الجدول، في المعالج المحلي | FAIL_UNIT_JS | `input:checkbox` عام؛ غيّر عنصر fixture خارجيًا. وجود هذا العنصر في الصفحة الحية غير مثبت |
| تحديد الصفوف فرديًا يحدث الرأس، في المعالج المحلي وحده | FAIL_UNIT_JS | يكتب إلى `#check-all` بينما الرأس `#datatableCheckAll` |
| إلغاء صف يحدث الرأس، في المعالج المحلي وحده | FAIL_UNIT_JS | السبب المحلي نفسه؛ ليس إثباتًا لفشل الصفحة المتكاملة |
| حذف جماعي يرسل الصف المحدد فقط | PASS_UNIT_JS | نوع POST وIDs/action محاكاة؛ URL Blade والخادم والملكية غير مختبرة |
| تغيير حالة جماعي يرسل الصف المحدد فقط | PASS_UNIT_JS | لا تغيير بيانات أو اختبار نجاح الخادم |
| معالج HSCore الأصلي يحدث الصفوف والعداد وإظهار العداد | PASS_UNIT_JS | DataTable double؛ لا تشغيل المكتبة الفعلية |
| HSCore ثم المعالج المحلي يحافظان على checkbox الخارجي | FAIL_UNIT_JS | المعالج المحلي العام يغيره بعد المعالج المباشر |
| حدث select لجزء من الصفوف يبقي الرأس غير محدد | PASS_UNIT_JS | تحت نموذج DataTable |
| حدث select لجميع الصفوف يصحح الرأس رغم mismatch المحلي | PASS_UNIT_JS | مسار تعويض مصدره HSCore؛ يمنع تعميم إخفاق المعالج المحلي على الصفحة |
| حدث deselect يصحح الرأس رغم mismatch المحلي | PASS_UNIT_JS | مسار التعويض نفسه |

**لكل SHA: 7 ناجحة و4 فاشلة، exit=1.** الإجمالي 22 تنفيذًا =14 نجاحًا و8 إخفاقات من11 حالة فريدة على مصدرين متطابقين. لا تُسمّى الإخفاقات نجاحًا لمجرد أنها متوقعة، ولا تُحسب التجربتان ميزتين أو اختبارين مرئيين. الاختبار Aggregate لا يجتاز القبول، وتبقى المرحلة PARTIAL.

### الاعتماد الذي يغيّر تفسير A08-U29
layout الإدارة L119 يحمل jQuery، وL126 يدرج stack الخاص بالصفحة (DataTables وselect.min.js في index L358–362)، ثم L134 يحمل theme.min.js، وL199 يدرج المعالجات المحلية. في wrapper init، الشرط `n.select&&t.select(...)` يربط `select` و`deselect` بالعداد والرأس عبر classMap.checkAll الصحيح؛ تهيئة الصفحة تمرر هذا المفتاح L425–432. لذلك mismatch `#check-all` محلي مثبت، لكن الاستنتاج بأن الرأس لا يتحدث في المنتج كاملًا **غير مثبت**؛ توجد آلية تعويض في الاعتماد. A08-U29 تظل مفتوحة لاختبار التداخل الفعلي وترتيب الأحداث والتصفح والفلترة، دون إصلاح أو مشكلة مكررة.

### محاولة البيئة والاختبارات الباقية
محاولة Playwright الافتراضية محجوبة لغياب executable المتصفح. `/usr/bin/chromium` موجود كـlauncher لكن `/usr/lib/chromium/chromium` غير موجود؛ تشغيله لم ينجح. لا screenshots أو نتائج browser، ولم تنزّل حزم أو تتصل بخدمة خارجية. هذا أدق من القول إن Node أو Playwright غير متاحين: Node والمكتبة متاحان، المتصفح التنفيذي غير مكتمل.

إعادة التنفيذ: `node docs/13-testing/checks/card_stock_selection_unit.cjs SHA OUTPUT_JSON`؛ يجب توقع exit1 للحالات الفاشلة في النسخ المثبتة، مع قراءة JSON لا قلب النتيجة. لإكمال الاختبار يلزم Chromium صالح، DOM وjQuery وDataTables الفعليان على fixtures، ثم اختبار الصفحة المولدة مع PHP/DB معزولين. تغيير الصفحة/الفلتر، العداد في DataTables الحقيقي، تأكيد الإجراءات، منع طلب خارج الخدمة، failure/retry، النسخ دون عرض الرمز، ar/en وRTL والأحجام تبقى غير منفذة.

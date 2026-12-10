# دراسة آلية اللغات والترجمة الموجودة في Linksoft

المصدر: فرع railway-deployment عند b8e08d03def0a2c1b4d478aaa7c5f9f740b56fbd، بتاريخ 2026-11-29 حسب توقيت اليمن. مراجعة قراءة فقط؛ لم تُضف لغة أو تُفعّل API أو تُعدل بيانات حية. مسارات الملفات نسبة إلى project/project.

## الدراسة التاريخية للنسخة الأولى

تصف الأقسام التالية سلوك المرجع المذكور أعلاه. تُقرأ نتيجة المقارنة بالنسخة المنشورة في [المراجعة اللاحقة](#a14-l10n-01--مقارنة-الأصل-بمصدر-النشر).

## إدارة اللغة
- routes/admin.php:239–263 يعرّف إعدادات API وإضافة/تعديل/حذف/تفعيل اللغة وإدارة الكلمات والترجمة الفردية والجماعية.
- app/Http/Controllers/Admin/LanguageController.php: store يتحقق من الاسم والرمز والاتجاه والحالة والعلم، ينشئ Language ثم يستدعي LocalizationService::createLang(defaultLang()->short_name,...). update يغير السجل ويعيد تسمية الملفات. إذا عُينت لغة افتراضية يضبط lang وrtl في الجلسة ويزيل default_status من الآخرين. destroy يمنع حذف الافتراضية ويحذف علاقات محتوى اللغة وقوالب إشعاراتها قبل حذف الملف. changeStatus يمنع تعطيل الافتراضية. لا توجد معاملة ذرية تجمع DB وملفات اللغة في المسارات التي قرأناها.
- جدول languages: name,short_name,status,rtl,default_status,flag,flag_driver. العلم يُرفع عبر Upload إلى مجلد language حسب config/filelocation.php.
- app/Services/LocalizationService.php ينسخ JSON للغة المصدر في resources/lang/ وresources/lang/default/ إن وجد، ويعدل/يحذف/يعيد تسمية الملفات. إضافة اللغة لا تترجم النصوص، ولا تنشئ جميع تفاصيل الصفحات والمحتوى.
- resources/lang في النسخة المراجعة: en.json وab.json وae.json ومجلد en لملفات PHP؛ en.json يحتوي مفتاحين فقط: About Us وOur Service. لا يوجد ar.json ولا مجلد default في الشجرة المقروءة. config/test.php يحوي قائمة طويلة من النصوص (585 سطرًا)، ليس قاموس ترجمة فعليًا. يجب استخراج المفاتيح الفعلية من Blade/PHP/JS وعدم الاعتماد على القائمة وحدها. Laravel المرفق يستخدم resources/lang لوجود المجلد (vendor/laravel/framework/src/Illuminate/Foundation/Application.php:376–379).
- واجهة Keywords تعرض مفاتيح JSON وقيمها وتتيح إضافة/تعديل/حذف واستيراد نسخة من لغة أخرى (ليس رفع ملف بالضرورة)، وترجمة مفردة وجماعية. الاستيراد ينسخ الملف كاملًا إلى لغة غير افتراضية، وقد يستبدل ترجماتها.

## اختيار اللغة والعرض
- app/Http/Middleware/Language.php يختار lang وrtl من الجلسة أو اللغة النشطة الافتراضية في DB، ثم app()->setLocale. config/app.php:86,99 locale وfallback_locale=en.
- FrontendController::settingChange (384 وما بعدها) يتحقق من وجود رمز اللغة، لا يشترط status=1، يخزن اللغة واتجاهها في الجلسة، يغير العملة إن وجدت نشطة، ويفرغ الكاش كاملًا. ينبغي معالجة تحقق اللغة النشطة، وإبطال الكاش حسب اللغة لا بصورة شاملة.
- قوالب themes/dark/layouts/app.blade.php وthemes/light/layouts/app.blade.php وadmin/layouts/app.blade.php وadmin/layouts/login.blade.php تبدأ بـ html lang="en" ثابت دون dir ديناميكي في السطر 2. حفظ rtl في الجلسة ليس ضمانًا لدعم اتجاه الواجهة؛ اختبر CSS/JS.
- helpers.php:932–953 getPageDetails يعتمد على جلسة اللغة في الاستعلام لكن cache key لا يشمل اللغة؛ احتمال خلط اللغات بين الجلسات. FrontendController::page يقرأ PageDetail بحسب slug/theme دون language_id واضح؛ راجع آلية اختيار المحتوى في كل استعلام.
- PageController وContentController في الإدارة يدعمان language_id لتفاصيل الصفحات والمحتوى. Language يرتبط notificationTemplates,pageDetails,contentDetails. هذه بيانات DB منفصلة عن JSON، وتحتاج ترجمة/seed آمن وفحص fallback. أسماء المنتجات والفئات والحقول التجارية ليست مغطاة تلقائيًا بترجمة الكلمات.

## Translate API
- config/translateconfig.php يسجل Azure فقط كخيار ظاهر، الافتراضي TRANSLATE_METHOD=azure؛ END_POINT_URL,SUBSCRIPTION_KEY,SUBSCRIPTION_REGION من env. لا تسجل قيم مفاتيح أو تستخدم مفاتيح الحزمة.
- TranslateAPISettingController يقرأ/يعدل الإعدادات ويعين طريقة افتراضية عبر BasicService::setEnv. هذه الدالة تفتح .env وتستبدل أسطرًا موجودة فقط. نشر Railway يحذف .env ويعتمد على متغيرات البيئة؛ لذلك حفظ الإعدادات من اللوحة غير مضمون وقد يفشل. لا توجد نتيجة اختبار حي لتلك الصفحة.
- BaseTranslateService يختار Facade حسب اسم المزود، ويفوض allKeywordTranslate/singleKeywordTranslate.
- AzureTranslateService يرسل مفاتيح اللغة الإنجليزية (from=en) إلى اللغة الهدف (to=shortName) في طلب HTTP POST إلى translator/text/v3.0/translate على endpoint المهيأ؛ ينقل Subscription Key وRegion في headers. الترجمة الجماعية ترسل جميع المفاتيح دفعة واحدة ثم تربط الاستجابات بترتيب المفاتيح؛ LanguageController يدمجها في JSON، وقد يستبدل ترجمة يدوية موجودة. الفردية تكتب قيمة المفتاح فقط. لا استدعاء ترجمة تلقائي عند إضافة اللغة. لا يترجم هذا المسار DB أو النصوص غير المدرجة في JSON. لا تحقق كافٍ من استجابة المزود/تقسيم الدفعات/الفشل الجزئي في الكود المقروء؛ راجع أيضًا placeholders وHTML وترميز JSON.
- GoogleTranslateService موجود لكنه غير مسجل في translateconfig، يقرأ اعتمادًا من مسار ثابت (استبعدت ملفات الاعتماد الأصلية من Docker)، allKeywordTranslate يستخدم target=en ولا يحفظ استجابة translateBatch ويعيد مصفوفة المدخلات؛ اسم editKeywordTranslate لا يطابق singleKeywordTranslate الذي يتوقعه BaseTranslateService. ليس مزودًا جاهزًا للاستخدام في الوضع الحالي.
- API يستخدم بيانات نصية للترجمة وليس نظام تعريب شامل. لم تُجر أي اتصالات خارجية أو نفقات.

## التخزين على Railway
Dockerfile ينسخ المصدر إلى /app؛ start.sh يربط /app/storage و/app/assets/upload فقط بـ /data، ويضبط ملكيتهما وbootstrap/cache. resources/lang غير مربوط بتخزين دائم ولا تظهر تهيئة صلاحيات كتابة www-data له في السكربت. لذلك إنشاء/تعديل JSON من الإدارة قد يفشل أو يضيع عند إعادة نشر الحاوية، بينما سجل languages يبقى في MySQL. يجب إثبات ذلك باختبار معزول، وتحديد مصدر حقيقة واحد للترجمات (Git + تخزين دائم مضبوط/قاعدة بيانات عند دعم التحرير)، وعدم الاعتماد على تغييرات داخل الحاوية. لا تستخدم chmod شاملًا.

## توصيات للمرحلة الجارية
1. إعادة استخدام إدارة اللغات القائمة بدل بناء نظام موازٍ، واستخراج جميع المفاتيح وفصل نصوص الواجهة من محتوى DB.
2. تجهيز en/ar كاملين، مفاتيح إنجليزية ثابتة، مراجعة عربية بشرية، وحماية placeholders؛ ترجمة محتوى الصفحات والإشعارات بشكل مستقل.
3. إنشاء ar نشطة بعد تجهيز البيانات والملفات؛ تفعيل default_status بعد التحقق من أن المحتوى العربي والفallback والاتجاه يعملان. إضافة اللغة كافتراضية أثناء الإنشاء قبل النسخ تحمل احتمال اختيار مصدر غير صحيح لأن defaultLang يقرأ أول سجل default_status.
4. إصلاح اختيار اللغة في المحتوى والكاش واستمرارية تحرير ملفات اللغة، والاتجاه الديناميكي في جميع القوالب.
5. عدم استخدام Azure/Google قبل إصلاح التكامل واختباره بمزود وهمي واعتماد مفاتيح المستخدم فقط إذا لزم. الترجمة اليدوية في Git لا تحتاج API.
6. اختبر إضافة/تعديل/تبديل اللغة، إعادة النشر، الوضعين، لوحة الإدارة والمتجر والرسائل، وعدم فقدان الإنجليزية. اربط كل إصلاح بسجل CHANGELOG.

الحالة: تحليل أولي موثق، لا تغيير وظيفي. لا يُعد التعريب منجزًا.

## A14-L10N-01 — مقارنة الأصل بمصدر النشر

الأصل `953056b3cd9f4019e8f3847be2dc175994b5c830` على `main`، ومصدر النشر المرصود `55e286591ac09b60129153c364212d4d5f1067aa` في الحالة الهندسية. المقارنة ثابتة بين أشجار Git، مع فحص JSON محلي. قاعدة الإنتاج وواجهة المتصفح وLaravel وAzure خارج الاختبار المنفذ.

| المجال | الأصل وطريقة التعريب في مصدر النشر | أثر التداخل |
| --- | --- | --- |
| نصوص الواجهة | الأصل يملك إدارة لغات تكتب ملفات JSON. توسعت القواميس في [9c04d74](https://github.com/7eaur/linksoft/commit/9c04d74d4)، ثم أضاف [29b5150](https://github.com/7eaur/linksoft/commit/29b5150ac) قارئًا فوق محمّل Laravel. يدمج ملفات الإصدار مع `language_catalog_overrides.entries`، فتتقدم قيمة لوحة الإدارة على قيمة الملف عند التطابق. [القارئ](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Translation/CatalogLoader.php#L14-L21) و[خدمة الدمج](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Services/LocalizationService.php#L14-L47). | تغيير الملف قد لا يظهر مع override سابق. محرر الكلمات يقرأ القيم المدمجة، وملفات PHP المجمعة مثل `validation.php` خارج طبقة overrides. |
| اختيار اللغة والاتجاه | الويب يأخذ `site_locale` ثم الجلسة ثم اللغة النشطة الافتراضية، مع العربية كاحتياط وRTL مثبت للعربية. قارئ إشعارات العميل يأخذ `users.language_id`. [Middleware](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Http/Middleware/Language.php#L26-L65) و[مرسل البريد](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Traits/Notify.php#L58-L85). | يمكن اختلاف لغة التصفح والإشعار. مكوّن التبديل السريع يحصر خياريه في العربية والإنجليزية، بينما يمكن لإدارة اللغات حفظ لغات أخرى. |
| محتوى قاعدة البيانات | أُعيد استخدام صفوف الترجمة التابعة للصفحات والأقسام والمقالات. الاختيار لكل سجل تابع يفضل اللغة المطلوبة ثم الإنجليزية المفعلة، ويختار أول id عند التعدد. أُدرجت ترجمات لعينات معروفة عبر migration، مع مهيّئ السياسات اختياريًا. [النطاق](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Traits/Translatable.php#L11-L32) و[الترحيل](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/database/migrations/2026_11_29_010000_add_arabic_store_content.php#L11-L24). | قد تجمع الصفحة أقسامًا عربية وأخرى إنجليزية. الاختيار على مستوى السجل ولا يملأ الحقول الفارغة من لغة أخرى؛ أسماء الفئات في القائمة مثال على العرض المباشر من البيانات. [القائمة](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Helpers/helpers.php#L958-L975). |
| الترجمة الآلية | الفردية تعطي Azure المفتاح الإنجليزي كما هو وتعرض معاينة. الجماعية تبدأ بالقيمة من `en.json` المرفق وتكتب التعديلات وفق خيار الاستبدال وحماية اللقطة. [مسارا الطلب](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Http/Controllers/Admin/LanguageController.php#L194-L220) و[اختيار النص](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Services/LocalizationService.php#L127-L153). | المفتاح `You have sufficient balance to order` يحمل في الملف الإنجليزي معنى عدم كفاية الرصيد. الفردية والجماعية تستلمان معنيين متعاكسين. النص العربي المرفق صحيح لهذا المفتاح، ونتيجة أي ترجمة آلية فعلية غير مرصودة. [قيمة الإنجليزية](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/lang/en.json#L2356) و[العربية](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/resources/lang/ar.json#L2356). |

### فحص القواميس ورسائل الإدارة

- قراءة JSON مع حفظ أزواج المفتاح والقيمة قبل بناء القاموس. الأصل يضم مفتاحين في `en.json` ولا يضم `ar.json`. في مصدر النشر 2356 مفتاحًا لكل ملف، وتطابق مجموعة المفاتيح كامل، ولا تكرار للمفتاح داخل الملفين. جميع المتغيرات تطابقت بين القيم وفق أنماط اختبار المستودع، والقيمة المطابقة الوحيدة بين الملفين هي `Tawk`. هذا القياس يفحص الملفات فقط.
- ثلاث رسائل نجاح لتحرير قوالب SMS والإشعار الداخلي والدفع الفوري موجودة بالعربية في القاموس، بينما يمرر الكنترولر العبارات الإنجليزية مباشرة إلى الجلسة. [مسار الرسائل](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/project/project/app/Http/Controllers/Admin/NotificationTemplateController.php#L192-L204). راجع أيضًا الخلل الموروث A08-U10 في [هوية حفظ قالب الإشعار](09-settings/notification-language-plugin-writers.md)، حيث يطابق الكاتب لغة السجل فقط في القنوات الثلاث، ويطابق القارئ اللغة والمفتاح والجمهور.
- بوابة القبول المعزولة المطلوبة: تعديل مفتاح موجود من لوحة الإدارة ثم إعادة نشر المختبر، مطابقة مدخل الفردية والجماعية باستخدام مزود وهمي، عرض سجل CMS جزئي، وحفظ قالبين مختلفين لنفس اللغة والتحقق من هوية القالب والرسالة. التشغيل الفعلي وقيم overrides وتفعيل Azure ومصدر إنشاء النصوص العربية المرفقة غير مثبتة.

[التسلسل الكامل لدفعات التعريب ومفاتيحها وملفاتها مقابل الأصل](14-audit/ORIGINAL-TO-PUBLICATION.md).

[خطة صيانة التعريب لجعل العربية أصل النظام وإتاحة الإنجليزية من قاعدة البيانات](09-settings/ARABIC-FIRST-LOCALIZATION-PLAN.md).

# A08-N05b2 — قوالب الإشعار و SMS والإضافات واللغة

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `26c43a2ccb8ca60a041aa49aeeaced6ccf390f6f` | PARTIAL / STATIC_ONLY.

قراءة كاملة للمتحكمات الخمسة في هذه الدفعة، ومسح موجّه للـ views/الحقول والأحداث وقراءة مواضع الخدمات/الموديلات الموضحة. لا مراجعة نهائية لكل CSS/JS أو DDL. [الواجهات والمسارات](../05-pages/admin-notification-language-map.md)، [الرحلات](../07-scenarios/admin-notification-language-settings.md)، [عقود الإشعارات السابقة](notification-localization-config-contracts.md)، [محمل القاموس](../04-modules/controllers/mail-localization-loader.md)، [المشكلات](../KNOWN-ISSUES.md). لا قيم اعتماد أو نصوص عملاء أو إرسال خارجي؛ وجود إعداد لا يعني نجاحه في الإنتاج.

## قوالب الإشعار

[NotificationTemplateController L15–360](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/NotificationTemplateController.php#L15). الإدخال من لوحة Control Panel ؛ الأدوار وحماية المسارات في A07 ، لا API محمول هنا. القوائم الأربع تنتقي id/language_id/name/template_key/status ثم unique(template_key)، وتحرير القالب يجلب جميع Language وسجلات template_key نفسه؛ لا تقييد notify_for ظاهر في هذين الاستعلامين. مجموع اللغات لا يساوي مجموعة اللغات المفعلة فقط.

| الإجراء | الحقول والقواعد | الحفظ والرد والمستهلك |
|---|---|---|
| defaultTemplate GET/POST L15–46 | sender_email required email:rfc,dns ؛ sender_email_name string max100 ؛ email_description required string | GET قالب wrapper ؛ POST BasicControl ثم MAIL_FROM_ADDRESS/MAIL_FROM_NAME عبر BasicService::setEnv ، back success/error. EmailConfig السابق يحدث email_from لكل NotificationTemplate بينما هذا الكاتب لا يفعل ذلك؛ M27 يراجع precedence لا إفتراض أن تغيير المرسل ينعكس في جميع الرسائل |
| updateEmailTemplate L71–130 | name.* string max255 ، subject.* max200 ، email_from.* string max100 ، email_template.* string ، mail_status nullable integer0/1 | updateOrCreate بمعيار language_id من URI +template_key ؛ values من حقول request مفهرسة بحسب اللغة المحلولة، short_keys/لغة/status من القالب؛ email strip_tags ؛ back/errors/input. email_from هنا ليس validation email مثل الإعداد العام |
| updateSmsTemplate L155–208 | name.* max255 ، sms_template.* required|string ، sms_status nullable0/1 | updateOrCreate بمعيار language_id فقط؛ يحفظ template_key/short_keys/sms strip_tags/status/lang_code ؛ back success أو alert/error input |
| updateInAppNotificationTemplate L233–285 | name.* max255 ، in_app_notification_template.* required|string ، in_app_status nullable0/1 | معيار language_id فقط، حفظ in_app strip_tags وباقي هوية القالب؛ back success/error input |
| updatePushNotificationTemplate L308–360 | name.* max255 ، push_notification_template.* required|string ، push_status nullable0/1 | معيار language_id فقط، حفظ push strip_tags وباقي الهوية؛ back success/error input |

لا validation صريحة لوجود المصفوفات الأم أو مطابقة جميع معرفات حقولها مع URI/لغة القالب/جمهوره في المواضع المقروءة؛ قواعد wildcard لا تحصر وحدها هوية الهدف. تتطلب الرسائل الاختبارية فصل الجمهور والقناة واللغة والمحافظة على القنوات الأخرى. [NotificationTemplate L12–51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/NotificationTemplate.php#L12) fillable يشمل notify_for ، casts لـ status/short_keys ، و forRecipient يقرأ template_key +notify_for مع fallback preferred→en→default للغات المفعلة ثم id ؛ اختلاف كاتب القالب عن قارئه يؤثر في الاستعادة والتحقق والطلبات والتنبيهات، لا إثبات رسالة خاطئة أرسلت.

A08-U10: معيار SMS/in-app/push language_id وحده لا يعزل template_key أو notify_for ؛ استدعاء updateOrCreate على model محمل لا يضيف تلقائيًا قيد id. تحقق المصدر المرجعي Laravel [Model::__call L2320](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php#L2320) يفوض newQuery ، و[Builder::updateOrCreate L598](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php#L598) يطابق attributes الممررة ثم fill/save. البريد يضيف template_key لكن لا notify_for. القوالب المرئية تقرن اللغات والسجلات بحسب موضع $key في collections بدل فهرس language_id ؛ الاختلاف في الترتيب/النقص مرشح لعرض بيانات لغة أخرى. اقترح هوية محفوظة موحدة (لغة/مفتاح/جمهور) وربط العرض بالمعرف واختبار صفوف متعددة، مع مصالحة DDL قبل قيد unique ؛ توسعة M50/S34 لا تكرار لهما. لا DB أو تلف بيانات حي مثبت.

المحرر rich-text في Email edit و default يستخدم Summernote ؛ updateEmailTemplate يحفظ strip_tags بينما default email_description يحفظ النص كما هو؛ عقد formatting مختلف، ليس إثبات تصميم بريد سليم أو HTML مسموح آمن. اختبار plain/rich/short_keys و escaping في M17 والواجهة مطلوب. status جديد مشتق من status القالب المصدر بتبديل قناة موجودة فقط؛ لا ادعاء بقاء حالة كل قناة في سجل هدف آخر دون اختبار U10.

## إعداد SMS

[SmsConfigController L14–147](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SmsConfigController.php#L14). index يعرض config SMSConfig.SMS/default ؛ smsConfigEdit يختار manual_sms_config عندما method=manual ، وإلا sms_config ب parameters من config ؛ ليس GET يرسل رسالة. smsConfigUpdate يفرض method_name string3–100 و sms_notification/sms_verification nullable0/1 ، ويضيف required/max191 للمفاتيح الديناميكية التي وصلت وتطابق المخطط. يكتب مجموعة مفاتيح transports عبر setEnv ثم BasicControl للعلمَين؛ smsSetAsDefault يكتب SMS_METHOD من URI. لا allowlist صريحة عند اختيار default في هذا الكاتب؛ config/SDK/status والـ cache إلى A11/A13 ، M25/SMS01/SMS02/M23/M27 قائمة. VONAGE_FROM يكتب قيمة حرفية في هذا المسار، لا افتراض أنه sender مهيأ صحيحًا.

manualSmsMethodUpdate يحفظ ManualSmsConfig id1: actionMethod GET/POST ، actionUrl URL ، headerDataKeys/Values و paramKeys/Values و formDataKeys/Values ، ثم JSON في header_data/param_data/form_data و BasicControl flags. لا إرسال أو curl حي في مسار الحفظ نفسه. قواعد required_with تشير لأسماء headerValue/headerKey و paramValue/paramKey و formDataValue/formDataKey المختلفة عن أسماء inputs الفعلية، ثم array_combine قبل أي catch محلي ودون count/array parent rules صريحة. A08-U12: أزواج ناقصة/مختلفة الطول/غياب المصفوفة تحتاج validation بنيويًا قبل الجمع ومعالجة فشل واضحة. لا فشل PHP منفذ. سياسة وجهة الطلب والترويسات والاعتماد والـ timeouts للمستهلك في A07-S37/A11/A13 ؛ لا بيانات أو وجهة حية.

## الإضافات و CAPTCHA

[PluginController L15–208](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PluginController.php#L15).

| الميزة | المدخل/الحفظ | الإتاحة والمخرج والأثر |
|---|---|---|
| Tawk | tawk_id string min3 و status integer0/1 →BasicControl.tawk_id/tawk_status | GET إعداد؛ POST back success/error ؛ المستهلك root scripts في A08/A09 ، لا widget حي أو محادثة |
| Facebook Messenger | fb_app_id/fb_page_id string min3 ، fb_messenger_status0/1 →BasicControl | back ؛ لا OAuth أو إرسال، أثر injection scripts السابق يحتاج سياسة خارجية/موافقة وهوية المشروع |
| Google Analytics | MEASUREMENT_ID required min3 ، analytic_status0/1 →measurement_id/analytic_status | back ، catch withErrors ؛ حفظ معرف لا يثبت تحليلات/تتبعًا فعالًا |
| Google CAPTCHA | site/secret/verify URL required|string min3 ، flags google_reCapture_admin_login/google_reCaptcha_status_login/registration integer0/1 | BasicControl ثم GOOGLE_RECAPTCHA_* env ثم config:clear/cache:clear ؛ لا اختبار HTTP verification ؛ قواعد الوجهة/الأسرار S37 والدليل D06 |
| Manual CAPTCHA | admin_login_recaptcha/user_login_recaptcha/user_registration_recaptcha required0/1 | يكتب recaptcha_admin_login/reCaptcha_status_login/reCaptcha_status_registration ؛ back |
| activeRecaptcha | googleRecaptcha/manualRecaptcha nullable integer0/1 | يكتب google_recaptcha/manual_recaptcha ويرد JSON success/message أو success:false/message ؛ error لا يعني بالضرورة HTTP4xx ؛ UI يشاهد success نفسه |

A08-U11: admin login يقرأ manual_recaptcha_admin_login و google_recaptcha_admin_login [L56–62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/Auth/LoginController.php#L56)، بينما الكتّاب أعلاه يستعملون recaptcha_admin_login و google_reCapture_admin_login. كذلك hidden0 في نموذج Google يحمل أسماء manual مختلفة عن checkboxes Google ؛ عند uncheck لا يرسل صفراً بالاسم نفسه. لا تعمم الاختلاف على login/register العميل: الأسماء reCaptcha_status_login/registration و google_reCaptcha_status_login/registration تقرأ فيهما فعليًا. أثر تفعيل الإدارة يحتاج مصالحة schema/aliases/UI/server ومصفوفة checked/unchecked وكاش؛ لا ادعاء تعطيل حي. اربط A07-S02/S05/D06 ، لا تشغيل CAPTCHA أو اتصال خارجي.

## اللغة وإدارة الكلمات والترجمة

[LanguageController L20–312](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/LanguageController.php#L20) يعتمد LocalizationService و BaseTranslateService. [محمل القاموس](../04-modules/controllers/mail-localization-loader.md) مرجع القراءة والـ fallback. لا كتابة إلى JSON المرفق مثبتة من هذه المسارات.

| الإجراء | المدخل والقواعد | الأثر والمخرج والحالات |
|---|---|---|
| store/update | name required unique max100 ، short_name lowercase regex2–3 حروف و unique ؛ rtl/status/default_lang boolean ؛ flag image jpg/png/jpeg/webp max10240KB | Upload قبل transaction ، lock للغات وفحص uniqueness دون حساسية case ؛ createCatalog أو carryCatalogOnRename وتحديث lang_code للقوالب عند rename ؛ حذف flag الجديد عند فشل transaction ؛ back/redirect أو validation/404 |
| default/core | default_lang يحتاج status ؛ ar/en تبقيان code/status/direction ؛ لا إزالة default قبل اختيار غيره | setDefault يصفّر default_status للغات الأخرى؛ لا افتراض قيد DDL. تحديث preference عند rename للغة الجلسة المفعلة، ثم forget language/footer_language |
| destroy/changeStatus | id ، منع default/core ؛ فحص users/page_details/content_details/blog_details/sell_post_category_details/notification_templates قبل delete | transaction ثم delete أو toggle ، back success ؛ لا حذف للمحتوى المرتبط؛ بقية مراجع DB إلى A12 |
| keywords | shortName موجود، catalog merge و Language::all ؛ canTranslate عند غير en ومزود configured | HTML ، لا ترجمة تلقائية لمجرد العرض |
| addKeyword/updateKeyword/updateKey | key string max1000 و value max4000 بحسب الإجراء؛ updateKey يقبل id أو short_name ؛ routeKey يبدأ~ يفك URL-safe base64 ويتحقق UTF-8 وإلا urldecode | الخدمة تحمي placeholders/markup وتقفل السجل؛ JSON{url} و flash ، ثم reload عبر Web AJAX ؛ لا عقد تطبيق محمول مفترض |
| deleteKeyword | shortName/key | bundled override في core يزال ليعود الأصل؛ bundled بلا override يرفض الحذف؛ بعض الكلمات الأخرى تحجب بقيمة null في overrides ؛ back success ، لا مسح كل اللغات |
| importJson | my_lang/lang_id موجودان ومختلفان؛ overwrite boolean ؛ هدف en ممنوع | نسخ catalog لغة إلى أخرى بالخدمة، وليس upload JSON ؛ back success أو validation |
| singleKeywordTranslate | shortName موجود و key max1000 وموجود بالقاموس | Azure عبر BaseTranslateService ؛ JSON message/translatedText لمعاينة ثم Save مستقل؛ المصدر key لا value المرسل من UI ؛ technical keywords قد ترفض |
| allKeywordTranslate | shortName و overwrite boolean | snapshot ثم candidates ثم translate ثم publish ؛ رفض catalog متغير، وفحص توافق placeholders داخل lock ؛ back count. لا queue/job أو نجاح فعلي مثبت |

[LocalizationService L63–96/L120–187](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/LocalizationService.php#L63) يفحص تطابق tokens و markup ، ويمنع إنشاء key جديد يتضمن<، ويقارن snapshot قبل publish. توثيق هذا الحارس لا يعني نجاحه تحت التزامن أو تطبيقه على كل نوع ترجمة دون اختبار.

[TranslateAPISettingController L10–39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/TranslateAPISettingController.php#L10) يعرض configured وتعليمات البيئة. edit/update/setDefault يقبل azure فقط وإلا 404 ؛ POST يعيد redirect/warning بلا كتابة DB/env. [BaseTranslateService L13–28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Translate/BaseTranslateService.php#L13) يدعم Azure فقط، ويرفض en أو locale غير 2–3 حروف أو missing configuration. isConfigured فحص شكل config ، لا healthcheck أو صلاحية اشتراك أو رصيد؛ لا طلب ترجمة مدفوع نفذ.

## أربعة إعدادات بهوية مستقلة

| ID | الكاتب والتخزين والافتراضي | القارئ والأثر والحدود |
|---|---|---|
| SETTING:basic-controls.google_recaptcha | Plugin::activeRecaptcha من googleRecaptcha إلى BasicControl ؛ default DB غير محسوم | gates فيمصادقة الإدارة والعميل والواجهة؛ مستقل عن flags الرحلة وعننجاح verification ، D06/U11 |
| SETTING:sms.default | SmsConfig::smsSetAsDefault إلى SMS_METHOD ؛ config SMSConfig default manual | Notify/BaseSmsService يختاران manual أو SDK ؛ allowlist/cache/restart والموصلات إلى A11/A13 |
| SETTING:languages.default_status | Language::store/update/setDefault في DB ضمن transaction | اختيار locale و fallback والقوالب؛ defaults DDL وكل consumers غيرمكتملة، A09/A12 |
| SETTING:translation.provider | translateconfig.default من TRANSLATE_METHOD ؛ الواجهة تعليمات بلا writer | BaseTranslateService::isConfigured ؛ قابل للضبط بالبيئة خارجيًا، لا إدارة اعتمادات من اللوحة ولا healthcheck |

روابط التنفيذ ROUTE→controller→VIEW ، و VIEW→layout/sidebar/modals ، و controller→model/service. خمس FEATURE وثلاث JOURNEY مرتبطة في مراجعها، لا مساواة بين وجود route ونجاح الوظيفة. القبول PARTIAL والاختبارات في TEST-MATRIX ، وجميع التوليفات VISUAL_NOT_TESTED. لم تنفذ PHP/DB/browser/HTTP/SMTP/SMS/Azure ، ولم تقرأ أسرار أو تعدّل التطبيق.

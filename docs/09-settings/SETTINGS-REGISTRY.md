# كل إعداد وموضع تعديله ومصدره وتأثيره وما لا يمكن تغييره من اللوحة

المالك: T3 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PREPARED — لا نتائج فحص حتى الآن.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `setting_id,ui,permission,input,default,storage,precedence,cache,impact`.

## السجلات الموثقة
لا توجد سجلات بعد. أضف سجلات ثابتة المعرف مرتبطة بالمصدر وأرقام الأسطر والأدلة؛ استخدم ملفات تفصيلية عند طول السجل واربطها هنا. لا تستبدل معلومات أخرى أو تعتبر هذا القالب نتيجة.

## دفعة 01 — PARTIAL
[مستهلكو basicControl](../06-components/frontend/root-views-batch-01.md): site_title, favicon_driver, favicon, primary_color, light_primary_color, dark_primary_color, analytic_status, measurement_id, tawk_status, tawk_id, fb_messenger_status, fb_app_id, fb_page_id, sender_email, contact_number, theme. التخزين والتحقق وقابلية التعديل معلقة.

## دفعة 02 — PARTIAL
T3-SET-AUTH-GOOGLE: google_recaptcha + google_recaptcha_admin_login + GOOGLE_RECAPTCHA_SITE_KEY (اسم فقط)؛ T3-SET-AUTH-MANUAL: manual_recaptcha + manual_recaptcha_admin_login؛ T3-SET-AUTH-DEMO: config demo.IS_DEMO؛ T3-SET-AUTH-PREFIX: basicControl.admin_prefix fallback admin. [المستهلكون والشروط](../05-pages/admin-auth-batch-02.md). مصدر تعديل اللوحة والتخزين والـcache غير محسوم.

## CARDS-STOCK-02 — PARTIAL
[T3-SET-CODE-DATETIME / PREFIX / RTL / THEME](../05-pages/admin-card-code-lifecycle.md): date_time_format في القائمة والتصدير، admin_prefix، locale/session rtl وtheme appearance؛ statsVisible محلي لا إعداد DB. مصادر تعديل اللوحة والتخزين والكاش معلقة.

## CARDS-STOCK-02 — مصدر الإعدادات
[T3-SET-CODE-DATETIME / PREFIX / THEME / RTL](../06-components/frontend/card-code-dependencies.md): UI/route/validation/DB/cache/refresh مثبتة لحقلَي التاريخ والمسار؛ DB defaults وwriter locale غير مستكملة.

## A02-N02 — إعدادات عرض الدفع والحساب
- theme: getTheme يقرأ session ثم basicControl.theme؛ template يفرض dark لمسارات user.*. مرجع إدارة الثيم السابق في FEATURES. لا تخلط بين ثيم المتجر وتخطيط الحساب.
- active_dashboard: UI writer HomeController::changeDashboard يقبل daybreak/nightfall ويحفظ user.active_dashboard؛ getDash fallback nightfall. route user.change.dashboard في web.php L109، تحديد عنصر الاختيار البصري لاحقًا. [المصدر](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/HomeController.php#L316-L332).
- currency: currency_rate/symbol/code في session، fallback من basicControl؛ currencyPosition وuserCurrencyPosition مختلفان في التحويل والموضع والتقريب. [helpers](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L472-L500). إعدادات is_currency_position/has_space_between_currency_and_amount/fraction_number تؤثر في العرض؛ writer/cache الكامل ضمن A06/A09. [المستهلك](../05-pages/card-checkout.md).
- paginate: basicControl()->paginate في User/OrderController::cardOrder؛ UI writer يحتاج تتبع. لا تكرر تعريف هذه الإعدادات في صفحات أخرى.

## A03-N07 — إعدادات الكتالوج والكاش (PARTIAL)
- card / top_up: [BasicControlController L87-L125](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/BasicControlController.php#L87-L125) basicControlActivityUpdate يقبل nullable numeric in:0,1 ويحفظ BasicControl؛ saved hook يبطل ConfigureSetting ثم optimize:clear. المستهلكون Module/ModuleApi، Shop list والواجهة؛ ليست كل routes متطابقة (PERMISSIONS). قيم default من DDL تحتاج مطابقة A09، لا قيمة حية مفترضة.
- theme: إدارة التغيير في FEATURES وA03-N06؛ [Preview L16-L21](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/Preview.php#L16-L21) session override من config basic.themes؛ getTheme يقدم session على basicControl.theme، headerMenu لا يتبع نفس الأولوية. لا ادعاء اختبار.
- CACHE_DRIVER default file وCACHE_PREFIX من [config/cache.php L18-L55](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/cache.php#L18-L55) و[L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/cache.php#L109-L109)، storage path/lock path مثبتان؛ env أسماء فقط، لا UI writer أو قيمة تشغيل متحقق. يؤثر على cache menu/category/price، التشغيل A13.
- [Language L16-L65](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/Language.php#L16-L65) يضبط locale/session rtl، cookie preference ثم session ثم default؛ ar/en لهما اتجاه ثابت، غيرهما enabledLanguage. لا إعادة تحليل إدارة الكلمات؛ A09. لا runtime.

## A05-N08 — إعدادات اتصال الخدمات (SOURCE_ONLY)
[الأدلة](../10-integrations/topup-provider-source-scan.md) | source b405dd9107583929ea280e091a945f0ced4ccba8. أسماء الإعدادات دون قيم: translateconfig.default وtranslateconfig.translate_method.azure.{end_point_url,subscription_key,subscription_region}. BaseTranslateService يعتمد Azure فقط وisConfigured يتحقق من شكل الإعداد؛ TranslateAPISettingController واجهة حالة لا إثبات حفظ في البيئة. language_catalog_overrides.entries JSON يتجاوز القاموس المرفق، snapshot/transaction يمنع الكتابة فوق تعديل متزامن؛ مراجعة schema/loader/cache A09/A12. SMSConfig.default من SMS_METHOD (manual افتراضيًا)، manual إعداد DB مستقل، الموصلات الأخرى تقرأ إعدادات البيئة؛ A05-SMS01/02. basicControl.base_currency/currency_layer_access_key تؤثر على FX لا سعر تكلفة المورد؛ S04/S05 وA05-F01. لا تحقق من القيم الحية أو حفظ الإعدادات أو واجهة الإدارة.

## A05-N21 — إعدادات البنية التحتية (SOURCE_ONLY)
[العقود التفصيلية ومستهلكوها وحدودها](infrastructure-config-contracts.md) هي مرجع auth/defaults/guards/providers/passwords، session.*، sanctum.*، cors.*، hashing.*، cache.* (توسيع المرجع السابق لا تعريف مكرر)، database.*، filesystems.*، logging.*، broadcasting.*. القيم الافتراضية من المصدر لا القيم الحية؛ env أسماء دون أسرار. StorageController writer لـFileStorage وFILESYSTEM_DRIVER مثبت، بقية UI writers غير محصورة. A07/A09/A11/A12/A13 لإكمال المستهلكين والتكوين والقبول. لا تغيير.

## A05-N22 — إعدادات الإشعارات والهوية الخارجية واللغة (SOURCE_ONLY)
[العقود والمستهلكون](notification-localization-config-contracts.md): SMSConfig.* (توسعة N08)، infobip.*، mail.*، mailconfig.*، firebase.*، google.*، socialite.*، translateconfig.* (توسعة N08)، languages.country/langCode. UI writers مثبتون للبريد/SMS/reCAPTCHA/socialite؛ Azure تُدار من البيئة لا اللوحة في المسار الحالي. قيم حية غير متحققة، لا قيم أسرار أو اختبار مزود. A07/A09/A11/A12/A13 لإكمال القبول.

## A05-N23 — إعدادات المحتوى والعرض والوسائط والتحقق (SOURCE_ONLY)
[العقود التفصيلية وجدول الحقول والقواعد](content-presentation-config-contracts.md): contents.* (26 مفاتيح أقسام و2 مساعدة)، country، datatables.*، dateformat، filelocation.*، image.driver، purify.*، themes، view.*. UI writer للمحتوى ContentController، dateformat option من BasicControlController، theme runtime منفصل (session/basicControl/preview). المستهلكون والحدود موثقون؛ القيم الحية والقبول A07/A08/A09/A12/A13 غير متحققين.

## A05-N24 — إعدادات السحب والتثبيت والعرض (SOURCE_ONLY)
[العقود](payout-demo-install-config-contracts.md): banks.* (16 نوعًا)، withdrawaldays.* (7 أيام، writer PayoutMethodController)، demo.IS_DEMO، requirements.*، test قائمة عبارات لا اختبار آلي مثبت. لا قيمة حية، لا بيانات اعتماد أو تحويل أو تثبيت. A06/A07/A09/A12/A13 للقبول.

## A05-N30 — هوية المتجر في الرأس المرصود
[دليل الفرق](../14-audit/SOURCE-DELTA.md)؛ observed 55e286591ac09b60129153c364212d4d5f1067aa. migration الهوية يكتب site_title/logo/logo_driver/admin_logo/admin_logo_driver/admin_dark_mode_logo/admin_dark_mode_logo_driver على أول basic_controls ويستخدم local disk، ثم ConfigureSetting cache invalidation. nav للثيمين يقرأ logo/driver، light alt من site_title؛ لا إثبات كل مستهلكي الإدارة وSEO أو القيم الحية. D01/D03، A09/A12/A13؛ down لا يستعيد القيم. لا تغيير تعريف DDL.

## A08-N02 — استكمال مستهلكي الثيم والمظهر
[مصفوفة الأثر](../06-components/IMPACT-MATRIX.md) مرجع الواجهات: basic_controls.theme عبر TempleteController (config dark/light، حفظ DB، إزالة session theme الحالية)؛ User.active_dashboard عبر customSidebar radio/POST (daybreak/nightfall، حفظ DB/reload)؛ session themeMode للإدارة (auto افتراضي، GET writer)، مستقلة عن locale وcurrency. A03-W04 توسعة cache footer/header؛ لا قيم حية أو اختبار استمرار. A09 يراجع كافة الحقول والكتابة/التخزين والـcache.

## A08-N05b1 — كتّاب لوحة التحكم (PARTIAL)
[العقود والحقول والتحميل والأثر](control-panel-writers.md)؛ SETTING:basic-controls.admin_prefix وSETTING:basic-controls.is_maintenance_mode وSETTING:filesystems.default ثلاثة حقول منفصلة مسجلة، لا جميع إعدادات المشروع. باقي حقول الجداول في المرجع تنتظر مصالحة فردية للسجل/DDL/كل المستهلكين. [الواجهات](../05-pages/admin-control-panel-map.md)؛ لا قيم حية أو نجاح اتصال.

## A08-N05b2 — الإشعارات وSMS والإضافات واللغة
[الحقول والمصادر والقراء](notification-language-plugin-writers.md): أضيفت SETTING:basic-controls.google_recaptcha وSETTING:sms.default وSETTING:languages.default_status وSETTING:translation.provider. source-only، لا مقام جميع الخيارات؛ credentials الترجمة تدار بالبيئة، وليست قابلة للحفظ منواجهة الإدارة الحالية. بقية الحقول تنتظر مصالحة منفردة/DDL/consumers.

## A08-N05c1 — إعدادات Gateway و CMS (PARTIAL)
[عقود الكاتب والقارئ والحقول](../04-modules/controllers/admin-support-website-contracts.md). ثلاثة خيارات مسجلة، ليست مقامكلإعداداتالموقع؛ default DDL/كل consumers/runtime متبقية.

| ID | المصدر والسلوك |
|---|---|
| SETTING:gateway.environment | اختيار test/live من test_environment ؛ update في Gateway.environment ؛ الأثر فيموصلات A06 ، لا تغيير بيئة فعلي. |
| SETTING:cms.page-breadcrumb-status | breadcrumb_status0/1 وصورة؛ خيار لكل Page وليس global ، المستهلك FrontendController و pageSeo. |
| SETTING:cms.header-menu-items | menu_item nullable array إلى ManageMenu.menu_items للقسم header والثيم الحالي؛ saved hook يبطل cache ، القارئ الثيمان. |

## A08-N05c2a — تفضيلات لكل مستخدم (PARTIAL)
[الحقول والكاتب والقارئ وحدودالقيم](../04-modules/controllers/admin-customer-ledger-contracts.md). خيارانمن User ،لاإعدادانعامان ولا مقامكلالحقول.

| ID | العقد |
|---|---|
| SETTING:users.language_id | قائمةمن Language::all ،تكتب preferencesUpdate في User ؛لا تثبتتفعيلاللغةأو default الموقع. |
| SETTING:users.time_zone | string1–100 في preferencesUpdate إلى User ؛ membership في timezone list و defaults DDL غيرمحسومة. |

## A09-N01a — مصالحة الثيم واللغة
[عقد الثيم](control-panel-writers.md#a09-n01a--عقد-إعداد-الثيم-العام-والمعاينة) و[عقد اللغة](notification-language-plugin-writers.md#a09-n01a--مصالحة-خيارات-إدارة-اللغة-وحفظها). أضيفت ست هويات SETTING: basic-controls.theme وlanguages.name/short_name/rtl/status/flag، وتوسعة languages.default_status القائمة. flag_driver مشتق موثق وليس خيارًا مستقلًا؛ لا مقام كامل ولا قبول تشغيل. A03-W04/A08-U24/A05-M42 قائمة.

## A09-N01b1 — الهوية والصفحات والقوائم وSEO
[عقد الهوية](control-panel-writers.md) · [عقود CMS](content-presentation-config-contracts.md). 19 SETTING جديدة و2 توسعة للقائم؛ driver/sections مشتقة لا خيارات مستقلة. fields الديناميكية لكل section/type/field في N01b2، لا مقام كامل أو قبول تشغيل.

## A09-N01b2 — حقول المحتوى الديناميكية
[العقد](content-presentation-config-contracts.md) و[السجل الفردي](../17-indexes/registry/setting-02.jsonl): 141 خيارًا في 26 قسمًا/33 مجموعة؛ 34 media مشتركة و107 نصوص/قيم لكل لغة. PARTIAL؛ التغطية هنا مقام schema لا كل إعدادات المشروع أو نجاح جميع المستهلكين. A05-M31/U159/A09-S01.

## A09-N01c-N02 — استكمال حزم الترجمة والعملات والقنوات
[قاموس الترجمة](notification-language-plugin-writers.md) · [العملات](currency-catalog-contracts.md) · [الصيانة والقنوات](control-panel-writers.md). [setting-03](../17-indexes/registry/setting-03.jsonl) 98 خيارًا جديدًا؛ total 309 هويات عبر 3 أجزاء؛ لا مقام كل إعدادات المشروع. scope خيارات schema وكتّاب DB/env/config/operation، لا قيم حية ولا أسرار. A09-S02.

## A09-EXIT — تسليم الإعدادات
[مصفوفة التسليم والفجوات](A09-HANDOFF.md)؛ 15 SETTING جديدة، الإجمالي 324 عبر ثلاثة أجزاء. تصنيف PARTIAL؛ لا مقام كامل للمشروع ولا نجاح تشغيل. انتقال المسار إلى A10 مع بقاء A09 في remaining_units.

## A10-N01 — خيارات التسويق
[عقد السعر والحملة والقسيمة](../08-business-rules/marketing-price-lifecycle.md) · [setting-04](../17-indexes/registry/setting-04.jsonl): 25 هوية جديدة (11 coupon +14 campaign)، لا total_use/offered_sell/old_data كخيارات إدارية؛ مشتقة من lifecycle. الإجمالي 349 عبر 4 أجزاء؛ PARTIAL.

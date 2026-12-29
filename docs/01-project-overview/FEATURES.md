# المميزات الفعلية والأدوار والحدود ومدخلات كل ميزة

المالك: T1 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PARTIAL — نتائج مصدرية أولية.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `feature_id,role,scope,source,evidence,related_scenarios`.

## السجلات الموثقة
## FEATURE-CARDS-CATALOG — جرد النطاق الأولي
T1-20261130T010400Z-manual | d166a513988abce8b705de057665f63a3fe04e70 | PARTIAL على مستوى المشروع. الإدارة: تصنيف وعرض وإنشاء/تعديل/حالة/ترتيب وحذف الأقسام؛ بطاقات مع SEO/trending؛ خدمات سعر/خصم وحالة واستيراد/تصدير؛ إعداد حملات. العميل: قائمة وتصنيفات وتفاصيل/خدمات وAPI. الأدوار: admin وواجهة العميل وعميل API؛ إذن Card مثبت لمجموعتي البطاقة والخدمة؛ المصفوفة الدقيقة T4. مدخلات مثبتة: catId/slug/card_id، category_id/sort_by، name/price/discount/discount_type، selectedIds وبيانات حملة؛ المخرجات views/JSON وبيانات الأسعار؛ سيناريوهات شراء/مخزون منفصلة. [المسارات والكيانات والأدلة والتسليم](../15-history/study-evidence/team/CARDS-CATALOG.md).

## FEATURE-CARDS-ORDER
T1-20261130T014409Z-manual | d166a513988abce8b705de057665f63a3fe04e70 | PARTIAL للمشروع. العميل يطلب خدمة واحدة أو سلة، يدفع بمحفظة أو بوابة، ويتابع الأكواد/النقص؛ الإدارة تستعرض الطلبات المدفوعة وترسل الأكواد يدويًا أو تكمل أو تعيد المبلغ للمحفظة. تسليم المخزون آلي بعد تأكيد الدفع بواسطة CodeSendBuyer. مدخلات serviceId/quantity/serviceIds/utr/gateway_id/supported_currency/orderDetailsId/passcode؛ مخرجات views/JSON/redirect وحالات الطلب. آثار مالية ومخزون وإشعارات مثبتة من الكود فقط. [النطاق والسيناريو والأدلة](../15-history/study-evidence/team/CARDS-ORDER.md).

## أدلة نطاق أولية — GOV-02 / نسخة النشر b405dd9107583929ea280e091a945f0ced4ccba8
هذه نقاط دخول مثبتة من المصدر، ليست اعتمادًا وظيفيًا أو جردًا نهائيًا. عند تعبئة السجل راجع العناصر الحالية والـaliases أولًا.
- إدارة الصفحات: إنشاء وتعديل وحذف وتغيير slug وصفحات ثابتة وإعداد SEO بحسب الثيم؛ routes/admin.php L306–321. [المصدر](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L306-L321).
- إدارة قوائم الرأس والتذييل والروابط المخصصة: routes/admin.php L323–332. [المصدر](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L323-L332).
- إدارة المحتوى الفردي والمتعدد بحسب الاسم واللغة: routes/admin.php L334–343. [المصدر](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L334-L343). جميعها ضمن Website Management؛ لا ادعاء تفعيل الصلاحية الحية أو نجاح حفظ المحتوى.
- إدارة الثيم: TempleteController يقبل مفاتيح config('themes')، يخزن basic_control.theme عبر BasicControl ويحذف theme من session ويعيد JSON؛ القيم dark وlight من config/themes.php. [المتحكم](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/TempleteController.php#L12-L33) · [الإعداد](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/themes.php). تحديد المستهلكين والكاش والواجهة واختبار التحول متبقٍ.
- إدارة اللغات: LanguageController يتضمن إنشاء وتحديث وتعطيل/حذف وفق حراس وإدارة الكلمات واستيراد JSON وترجمة مفردة وجماعية، ويمنع تغيير اتجاه/تعطيل العربية والإنجليزية في المسارات المعنية. [المصدر](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/LanguageController.php#L24-L222). وجود الشروط لا يثبت صحة العرض المرئي أو التنفيذ في كل سياق. مرجع A09؛ لا تكرر تعريف الإعدادات هنا.

## استكمال FEATURE-CARDS-ORDER — A02-N02
إمكانيات العميل المثبتة من المصدر الحالي: اختيار المحفظة أو بوابة، تطبيق قسيمة مؤهلة، عرض ملخص ورسوم وعملة، متابعة الطلب المدفوع وفلاتر الحالة والبحث، عرض الأكواد ونسخها ومتابعة النقص. المتجر يملك قالبَي دفع مستقلين (light/dark)، وحساب المستخدم يختار Daybreak/Nightfall ضمن dark بغض النظر عن ثيم المتجر. إدارة الأكواد تتيح إضافة متعددة واستيراد/تصدير CSV وتغيير الحالة والحذف. شرح الواجهات: [الدفع](../05-pages/card-checkout.md)، [طلبات العميل](../05-pages/customer-card-orders.md)، [المخزون](../05-pages/admin-card-code-lifecycle.md). وجود مصدر فقط؛ التفعيل والإتاحة والتجربة التشغيلية غير متحققة. لا سجل ميزة مكرر.

## FEATURE-CARDS-ORDER — A02-N03
لوحة الإدارة: إحصاءات الطلبات المدفوعة، البحث والترشيح حسب الطلب/الخدمة/الحالة/التاريخ، إظهار المنتجات والأسعار والكميات، رابط تفاصيل العميل والطلب، إكمال/إلغاء عند حالة نقص الأكواد، وتخصيص حجم الصفحة وإظهار الإحصاءات محليًا. [الواجهة](../05-pages/admin-card-orders-list.md)، [العقد](../10-integrations/contracts/ADMIN-CARD-ORDER.md). SOURCE_ONLY، لا إثبات إتاحة فعلية أو صحة جميع الحالات. تعريف الميزة السابق محفوظ ولا ميزة مكررة.

## FEATURE-CARDS-CATALOG — A03-N01
استكمال الإدارة: إحصاءات وفلاتر وترتيب وإنشاء/تعديل/حذف وحالة، trending فردي/جماعي، صور ووصف ودليل وSEO، نوافذ name/icon. [الواجهة](../05-pages/admin-card-catalog.md) · [المتحكمان](../04-modules/controllers/admin-card-category.md) · [العقد](../10-integrations/contracts/ADMIN-CARD-CATALOG.md). SOURCE_ONLY؛ الخدمات وTopUp والمستهلكون والـDDL والاختبارات متبقية.

## FEATURE-CARDS-CATALOG — A03-N02
إدارة خدمة البطاقة: السعر والخصم النسبي/الثابت والصورة والحالة والترتيب والأكواد وشارة الحملة، CRUD فردي/جماعي وتقرير CSV وعينة واستيراد. [الواجهة](../05-pages/admin-card-service.md) · [الحقول والآثار](../04-modules/controllers/admin-card-service.md) · [عقد CSV](../10-integrations/contracts/ADMIN-CARD-SERVICE.md). SOURCE_ONLY، لا إثبات تشغيل.

## FEATURE-TOPUP-CATALOG — A03-N03 (PARTIAL)
إدارة منتجات Direct Top Up وأقسامها وخدماتها: حالة وترتيب وصور ومحتوى وSEO وأسعار وخصومات وحملات وCSV؛ تخصيص حقول طلب text/select وأسماء/قيم خيارات. WEB/API يقرآن order_information ويخزنان info في الطلب. لا مخزون codes في نموذج TopUpService ولا إثبات تنفيذ مزود تلقائي. [المتحكم](../04-modules/controllers/admin-topup.md) · [الواجهة](../05-pages/admin-topup-catalog.md) · [العقد](../10-integrations/contracts/ADMIN-TOPUP-CATALOG.md). SOURCE_ONLY؛ التنفيذ A04/A05.

## A03-N04 — عرض الكتالوج ومستهلكوه (PARTIAL)
Web lists/details وAJAX وnav search، Home sections، API reading (Shop وCard/TopUp/Home)، live counts والكاش، price وdynamic fields، campaign rendering في الثيمين. [المتحكم](../04-modules/controllers/storefront-catalog.md) · [الواجهات](../05-pages/storefront-catalog.md) · [العقود](../10-integrations/contracts/STOREFRONT-CATALOG.md). لا اختبار تشغيل.

## استكمال FEATURE-CARDS-CATALOG / FEATURE-TOPUP-CATALOG — A03-N07
الكتالوج: إدارة الفئات والمنتجات والخدمات والوسائط/SEO/الحقول الديناميكية/الأسعار، قراءة Web/AJAX/API، الحملة، التقييمات والعدادات. implemented على مستوى المواضع المقروءة، إتاحة حية UNKNOWN وNOT_TESTED. حراس الأدوار والقراءة/الشراء في [PERMISSIONS](../11-security/PERMISSIONS.md)، مفاتيح التفعيل في [SETTINGS](../09-settings/SETTINGS-REGISTRY.md)، التقييم/الكاش في [storefront](../04-modules/controllers/storefront-catalog.md)، مصفوفة القبول في [TEST-MATRIX](../13-testing/TEST-MATRIX.md). لا ميزات مكررة ولا اكتمال الوحدة؛ نقل البواقي المتقاطعة إلى A07/A08/A12/A13/A14 ثم الانتقال A04.

## A05-N01 — الشحن المباشر وتنفيذ الطلب
[دليل الجاهزية](../10-integrations/topup-provider-readiness.md)؛ التنفيذ الإداري اليدوي مثبت في source: الدفع منفصل عن status، complete/cancel من الإدارة، instant_delivery وسم وليس تفعيلًا مثبتًا. لا provider dispatch في MakeOrder المقروء؛ A05-P01/P02. لا إضافة ميزة مزود مفترضة أو تغطية مكتملة.

## A05-N14 — توسيع الأدلة الوظيفية لا إنشاء ميزات مكررة
[عقود نماذج الإدارة والمحتوى والكتالوج](../04-modules/models/core-admin-content-catalog.md) تربط خصائص إدارة المقالات والتصنيفات وSEO وترجمة التفاصيل والبحث، إدارة المحتوى الفردي والمتعدد والوسائط، الإعدادات العامة والكاش، هوية الإدارة والأدوار والحضور والإشعارات، والحملات والكتالوج والمخزون بمصادرها الفعلية. FEATURE-CARDS-CATALOG/CARDS-ORDER/TOPUP-CATALOG تبقى مراجع الميزات الموجودة. النطاق الجديد evidence أولي لA07/A09/A10/A11/A12؛ جرد كل خيار وصفحة ودور/صلاحية وحقل وميزة بمعرف ثابت واستقلال الإتاحة عن التنفيذ لا يزال مطلوبًا. SOURCE_ONLY/PARTIAL؛ لا إثبات مرئي أو تشغيلي.

## A08-N05b2 — خمس ميزات إدارية بهويات مستقلة (PARTIAL)
2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8. هذه أول سجلات FEATURE مستقلة في registry الحالي، ولا تستبدل أدلة المميزات التاريخية أو تمثل مقام المشروع. ROLE:admin وROLE:admin-staff بإذن Control Panel؛ implemented من وجود التنفيذ، إتاحتها الحية UNKNOWN وتشغيلها NOT_TESTED.

| ID | الغرض والحدود | الرحلة/الدليل |
|---|---|---|
| FEATURE:admin-notification-template-management | إدارة قوالب البريد وSMS والإشعارات الداخلية وPush لكل لغة؛ المصدر يشمل القراءة والتعديل وwrapper، مع فجوة U10 في الهوية. | [العقود](../09-settings/notification-language-plugin-writers.md)؛ [الرحلات](../07-scenarios/admin-notification-language-settings.md) |
| FEATURE:admin-sms-configuration | تهيئة ناقل SMS أوmanual وflags واختيارdefault، دون إرسال اختباري مثبت. | [العقود](../09-settings/notification-language-plugin-writers.md)؛ [الرحلات](../07-scenarios/admin-notification-language-settings.md) |
| FEATURE:admin-plugin-configuration | تهيئة widgets وAnalytics وCAPTCHA؛ JSON للمفتاحين العامين وforms لبقية الحقول. | [العقود](../09-settings/notification-language-plugin-writers.md)؛ [الرحلات](../07-scenarios/admin-notification-language-settings.md) |
| FEATURE:admin-language-catalog-management | إدارة اللغة والـdefault وRTL وoverride الكلمات والاستيراد ومعاينة/نشر الترجمة، مع حمايةcore. | [العقود](../09-settings/notification-language-plugin-writers.md)؛ [الرحلات](../07-scenarios/admin-notification-language-settings.md) |
| FEATURE:admin-translation-config-status | عرض حالة Azure وتعليمات البيئة؛ POSTقديم redirect/warning بلاwriter للاعتماد. | [العقود](../09-settings/notification-language-plugin-writers.md)؛ [الرحلات](../07-scenarios/admin-notification-language-settings.md) |

## A08-N05c1 — ميزات الدعم وتهيئة الدفع و CMS (PARTIAL)
2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8. الأدوار ROLE:admin و ROLE:admin-staff ، الإتاحة الحية UNKNOWN والتشغيل NOT_TESTED.

| ID | الغرض والحدود | الصلاحية المصدرية |
|---|---|---|
| FEATURE:admin-support-ticket-management | عرض وبحث التذاكر والرد والمرفقات والإغلاق؛ حذف route غير محسوم، والتنزيل والإشعارات خارج القبول. | Support Ticket ؛ [الدليل](../04-modules/controllers/admin-support-website-contracts.md) |
| FEATURE:admin-payment-method-configuration | تهيئة بوابات automatic/manual والعملات والحدود والحقول وترتيب الحالة؛ لا إثبات دفع أو تفعيل حي. | Payment Methods ؛ [الدليل](../04-modules/controllers/admin-support-website-contracts.md) |
| FEATURE:admin-cms-page-management | إدارة صفحات الثيم وتفاصيل اللغة والمحتوى و slug و breadcrumb و SEO ؛ U14/U15 و W10 مفتوحة. | Website Management ؛ [الدليل](../04-modules/controllers/admin-support-website-contracts.md) |
| FEATURE:admin-navigation-menu-management | قوائم الرأس والتذييل وروابط Page type3 وأسماء اللغات؛ route edit محلي غير محسوم بينما UI يستعمل modal. | Website Management ؛ [الدليل](../04-modules/controllers/admin-support-website-contracts.md) |
| FEATURE:admin-content-schema-management | محتوى single/multiple من config مع وسائط وحقول مترجمة؛ جرد كل schema/field والمستهلكين غير كامل. | Website Management ؛ [الدليل](../04-modules/controllers/admin-support-website-contracts.md) |

## A08-N05c2a — ثلاث ميزات إدارية (PARTIAL)
2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8. ROLE:admin و ROLE:admin-staff بصلاحيةالمجال،إتاحةالإنتاج UNKNOWN والتشغيل NOT_TESTED.

| ID | الوظيفة والحدود | الصلاحية |
|---|---|---|
| FEATURE:admin-customer-management | حسابات المستخدمين وحقولها وسجلاتها و modals ؛ مع 3 handlers غيرمحسومة وقالب payout غيرمطابق. | User Management ؛ [العقود](../04-modules/controllers/admin-customer-ledger-contracts.md) |
| FEATURE:admin-financial-log-review | قراءة المعاملات والإيداعات ومراجعة pending ؛ لا مصالحة أوتسويةمالية معتمدة. | All Transactions ؛ [العقود](../04-modules/controllers/admin-customer-ledger-contracts.md) |
| FEATURE:admin-subscriber-review | قراءة المشتركين والمؤشرات والفلاتر فقط، لا إرسال Campaign مثبت. | All Marketing ؛ [العقود](../04-modules/controllers/admin-customer-ledger-contracts.md) |

## A08-N05c2b1 — إدارة المدونة (PARTIAL)
| ID | الوظيفة والإتاحة | الدليل |
|---|---|---|
| FEATURE:admin-blog-category-management | CRUD وتصنيف وحالة؛ Website Management؛ U06/M51 مفتوحة | [العقد](../04-modules/controllers/admin-blog-contracts.md) |
| FEATURE:admin-blog-content-management | مقالات وترجمات وصور وslug وSEO؛ التنفيذ partial مع U20–U23، live UNKNOWN وNOT_TESTED | [العقد](../04-modules/controllers/admin-blog-contracts.md) |

## A08-N09b — storefront blog (PARTIAL)
| FEATURE | السلوك | الدليل |
|---|---|---|
| FEATURE:storefront-blog-reading | عرض عام، تصنيف/بحث/قراءة/مشاركة؛ implemented source، الإتاحة الحية UNKNOWN، NOT_RUN؛ U22/U23/U95–U99 | [PAGE/UI](../05-pages/storefront-blog-ui-map.md) |

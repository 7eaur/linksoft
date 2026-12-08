# A08-N05c1 — عقود الدعم والإشعارات والدفع وإدارة الموقع

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `2de0e3f713325fdf8f3028e8f3d85a61724c728e` | PARTIAL / STATIC_ONLY.

النطاق admin.php L266–345. قرئت ستة controllers إدارية كاملة و InAppNotificationController كاملًا، مع إعادة استخدام عقد BasicControlController السابق لتعريف مكرر. [المسارات والواجهات](../../05-pages/admin-support-website-map.md) و[الرحلات](../../07-scenarios/admin-support-website-management.md). هذا ربط جديد للمسارات والحقول والمستهلكين، لا إعادة اعتماد مالي أو أمني للأدلة السابقة. لا تطبيق أو DB أو API خارجي شغّل، ولا بيانات عملاء قرئت.

## الدعم والإشعارات

[SupportTicketController L23–260](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SupportTicketController.php#L23). نطاق Support Ticket داخل auth:admin/demo/permission ؛ الحماية التفصيلية في A07-S30/S31. tickets يعرض إحصاءات status0/1/2/3 من cache ticketRecord أو تجميع DB ، ثم HTML. ticketSearch يقرأ subject/filterStatus/filterDate/search[value]، يقيد بوجود user ، ويرجع DataTables مع user/profile/status/lastReply/action ؛ تصنيف route status ليس filter خادميًا مستقلًا في signature المقروءة، ويلزم اختبار العقد مع query الفعلية. نطاق التاريخ d/m/Y ، الخطأ/الفترة والبيانات الفارغة ضمن الاختبارات، لا دليل بصري أو إحصاء حي.

ticketView يجد SupportTicket مع user/messages أو 404 ؛ ticketReplySend يفرض message required|string ، يبدأ transaction ثم يكتب last_reply/status1 ورسالة admin_id ، ويرفع attachments ويحفظ metadata و driver ثم commit. بعد commit يستدعي قنوات Push/Firebase/Mail/SMS للعميل. catch الخارجي يعيد back/error دون rollback محلي شامل ظاهر؛ فشل النقل بعد commit قد يعرض خطأ رغم بقاء الرد، والملفات ليست معاملة DB. هذه توسعة S31/M23 وليست حادثًا مثبتًا. نوع/حجم/عدد المرفقات لا تفرضه قاعدة message وحدها؛ لا تعتبر حدود FilePond تحققًا خادميًا.

ticketClosed يحدث status3 ويرجع back. ticketDownload يفك معرف attachment ، يجلب الرسالة/التذكرة، ويبني getFile ثم headers/readfile ؛ ليس Laravel response تنزيل موحدًا ولا ضمان Content-Type صحيحًا. الملكية/الترويسات/remote disk/فشل التخزين إلى S31/A13. ticketDelete معرف في routes ولا method محلي له؛ بحث function في شجرة app المثبتة لم يجده، ولا عطل حي أو استعمال زر مثبت. توسعة A08-U06 ، لا endpoint حذف منفذ مفترض.

[InAppNotificationController L13–98](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/InAppNotificationController.php#L13) يعيد showByAdmin collection لنوع Admin ومعرف Auth ، و readAllByAdmin يحذف المجموعة ويرسل event عند وجود حذف؛ readAt يحذف سجل id ثم يختار event بحسب guard ويرجع status. هذه GET مصدرية لتغيير/حذف، وليست صفحات HTML أو تعليم قراءة محفوظًا. الحراسة هنا auth:admin/demo دون permission خاصة إضافية في تعريف المجموعة؛ ملكية النوع/المعرف والحارس A07-S33 ، لا كشف أو حذف حي مثبت. مستهلكها header الإداري موثق في PERMISSIONS و IMPACT-MATRIX ، لا إعادة تحليل قنوات Pusher.

## طرق الدفع الإدارية — ربط عقد موجود

مرجع التنفيذ المالي [A06: الإدارة والإعداد](../../07-scenarios/business/wallet-funding-ledger.md) و A06-F19/F18. [PaymentMethodController L16–155](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PaymentMethodController.php#L16): قائمة automatic و edit ، sort يكتب sort_by بحسب code ولا return صريح، deactivate يبدل status. update يفرض name/description و receivable_currencies[] وفيها name/currency_symbol/conversion_rate/min_limit/max_limit/percentage_charge/fixed_charge ؛ environment test/live اختياري، is_active0/1 ، image MIME وحجم. parameters ديناميكية للمفاتيح التي وصلت؛ upload ثم Gateway.update ، و back success/errors/input/selectedCurrencyList. لا تسمية نتيجة sort بأنها JSON مثبتة، ولا اختبار حفظ اعتماد أو تحويل بيئة.

[ManualGatewayController L17–227](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/ManualGatewayController.php#L17): list/create/edit ، store/update يحفظان name/description/note/image والعملات و parameters كمخطط حقول دفع للعميل. field_name/input_type/is_required مصفوفات متوازية؛ الأنواع text/textarea/file/date/number ، والوجوب required/optional. إنشاء البوابة يبني المصفوفة ويرفع الصورة قبل validate ، ويقرأ status رغم أن rule اسمها manual_gateway_status ؛ الواجهة ترسل status عند الإنشاء و manual_gateway_status عند التعديل. update يمنع id<1000 محليًا، و index يستعمل scope manual ؛ لا يساوي ذلك تدقيق تعريف manual في كل مستهلك. F19 يتوسع لأطوال المصفوفات وترتيب validation/رفع الملفات وتطابق اسم الحقل؛ numeric وحده لا يثبت rate موجبًا أو min≤max. لا دفع أو تفعيل خدمة أو تغيير مالي.

هذه صفحات إعداد Gateway ، وليست صفحات الدفع في payment/*.blade.php. القيم المشتركة تستهلكها PaymentValidationCheck/PaymentController وموصلات A06 ؛ أثر تغيير العملة/الرسوم/بيئة النقل يجب اختباره في عقد quote والتأكيد مع fake ، دون إعادة اختبارات حية هنا.

## تسجيل مكرر لإعداد سعر الصرف

A08-U13: admin.php L154 يعرف GET تحت Control Panel ، و L303 يعرف MATCH GET/POST لنفس URI والاسم تحت auth:admin/demo فقط، وكلاهما إلى currencyExchangeApiConfig ؛ POST الأخير عرض فقط لا كاتب الحفظ. [RouteCollection::addToCollections L60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vendor/laravel/framework/src/Illuminate/Routing/RouteCollection.php#L60) يستبدل مفتاح method/domain/URI عند تكراره. اختلاف الحراسة وترتيب التسجيل يحتاج توحيد تعريف واختبار route cache و reverse naming/permissions ؛ استنتاج من المصدر، لا فحص تجاوز أو إثبات إعداد حي. هوية GET السابقة محفوظة في endpoint-06 والمصالحة لا تدمج التعريفين أو تمحو دليلًا.

## الصفحات والمحتوى والتصميم

[PageController L22–390](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PageController.php#L22). index يأخذ theme من BasicControl رغم theme في URI ، ويعرض صفحات ذلك الثيم مع detail اللغة الافتراضية. create/edit يفحصان theme في getThemesNames ؛ getPageSections يقرأ ملفات sections من template() الحالي [helpers L87](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L87)، فلا تفترض أن URI وحده يغير مصدر قائمة الأقسام.

| الإجراء | الإدخال والقواعد/البيانات | المخرج والأثر |
|---|---|---|
| store/update صفحة مخصصة | name ، slug مع AlphaDashWithoutSlashes/unique بحسب theme وأسماء محجوزة، page_content ، status ، breadcrumb_status/image ؛ store لا يفرض language_id بقاعدة محلية مماثلة لـ static | Page ثم PageDetail.content/sections من [[section]]، رفع صورة و redirect إلى index ؛ لا transaction شاملة ظاهرة. M14/M34 للـ slug ومسار الصورة، C02/M23/M35 للوسائط |
| update تعطيل صفحة | عندما status==0 يعدل القوائم قبل validate لبقية الحقول؛ يختار أول header/footer دون theme | A08-U14: يسند مصفوفة footer إلى menuHeader ويحفظ header للمرة الثانية بدل footer ؛ احتمال تغيير قائمة حتى لو فشل التحقق لاحقًا. W10 للعزل بحسب الثيم، لا تغيير قوائم حي مثبت |
| edit/update صفحة ثابتة | edit يجلب page/language ويعيد edit_static ؛ update يفرض language_id موجودًا و name/status/breadcrumb | A08-U15: edit لا يمرر theme محليًا بينما Blade يستعمله في form والنص؛ لم يعثر البحث الموجّه في providers على share/composer مباشر للاسم، وبقية الحقن الديناميكي غير محسوم. اختبر render قبل الحكم النهائي. update يغير Page و detail.name فقط |
| updateSlug | pageId موجود و newSlug مع قيد unique بحسب theme الحالي | JSON errors دون status422 صريح، أو success/slug ؛ branch غياب Page back. الواجهة تعالج response.errors ، فلا تحول العقد إلى 422 افتراضيًا |
| delete | Page والقوائم و meta image و details | يحرر روابط header/footer ثم يحذف؛ لا transaction شاملة أو استعادة مؤكدة. W10 لعزل القوائم، اختبر الغياب/الفشل/التاريخ |
| pageSEO/update | page_title/meta_title/meta_keywords[]/meta_description/og_description/meta_robots[]/meta_image | JSON cast لل keywords و robots كسلسلة فاصلة؛ image driver ، back flash. قيد robots يسمح strings عامة، لا يثبت سياسة index/noindex أو نجاح الفهرسة |

القارئ المثبت [FrontendController::page L33–62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/FrontendController.php#L33) يقرأ PageDetail مع page/language و theme/slug ، يبني SEO ، ثم getSectionsData ويعرض themes.{selectedTheme}.page. لا يساوي حفظ CMS نجاح العرض العام أو اعتماد جميع حراس status/لغة/ثيم. Page.details hasOne في الموديل مع شروط لغة عند بعض الاستعلامات؛ مصالحة cardinality و fallback و DDL A12 ، لا تغيير العلاقة.

A08-U16: يستورد PageController النوع Http\Client\Exception، وتستعمل بعض فروع store/update/updateStaticPage catch(Exception) دون البادئة العامة، بينما فروع أخرى تستعمل \Exception. لذلك لا توثّق جميع أخطاء DB/upload على أنها back/error معالجة؛ يلزم توحيد عقد الخطأ ومعالجة التعويض واختبار فشل مصطنع. هذا اختلاف مصدر محدد، لا خطأ تشغيل أو صفحة500 مثبتة.

## القوائم والروابط المخصصة

[ManageMenuController L15–195](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/ManageMenuController.php#L15) يقرأ صفحات الثيم الحالي و header/footer لذلكالثيم. حفظ menu_item nullable|array يكتب JSON للقسمالمحدد؛ ManageMenu.saved يبطل headerMenu/footerMenu ،ولا يثبت ذلك حصر كل cache consumers. الرأس يدعمبنية متداخلة،والتذييل useful_link/support_link ،وأسماءالعناصر مشتقةمن Page.name.

addCustomLink يفرض link_text2–100 و link URL ،ويخلق Page type3 و PageDetail للغةالافتراضية؛هذهإضافة كيان متاحللسحب،لا إدراجه تلقائيًا في menu_items. updateCustomLink يحفظ custom_link مشتركًا و name للغةمحددة،مع link.* required/max100 دون URL rule مماثلةللإنشاء؛ language_id required فقط،والقيمة 0 قدتترك pageDetails غيرمعرف قبلالفحص. getCustomLinkData يعيد name/custom_link JSON أو نصينفارغين؛ deleteCustomLink يرشح header/footer بحسب theme ثم يحذف Page. سلامة details/الوسائط/الفشل إلى A12.

editCustomLink معرف في routes لكنبلا method محلي أو نتيجةبحث function في app ؛الواجهةالمقروءة تستخدم modal/getCustomLinkData/update ولايثبت استعمالها له. توسعة U06 ،لاصفحةمفقودةحيةمزعومة. إعداد الرابط باسم مختلف لكللغةلايعني URL مختلفًا لكللغة لأن custom_link محفوظفي Page.

## المحتوى حسب مخطط config

[ContentController L18–273](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/ContentController.php#L18) يتحققمن allowlist في contents. الحقولوالتحققوالحجمومعاينة single/multiple تأتيمن config ،ولاتنشئأسماء URI قوالب VIEW مختلفة. المخططله 26 قسمًاو message/content_media كمساعدين وفقجرد A05 ؛ليس 26 صفحة. اللغات مرتبة default أولًا؛ single data مجمعة language_id و multiple list بلغة default.

store يكتب Content بهوية name ثم type single ،و media من file أو قيمةلغة،ثم ContentDetails بزوج content_id/language_id. إنشاء multiple يضيف Content type multiple ثم media/details ؛قراءة edit تقيد name/type ،بينما update يجد Content بالـ id ثم يطبق schema الاسم المرسل. اختبارتطابق id/name/type مطلوب. لا transaction شاملةللوسائط/details فيالمواضعالمقروءة؛ language0 والحقولالغائبة وفشلالرفع/الحذف تحتاج اختبارات. Content.media و ContentDetails.description لهما object casts ،و Translatable لقراءةتفصيلاللغة؛الوسائطقدتكونمشتركة عمدًا،لاتصنفهاخللًا دونتثبيتالعقد.

ContentDelete يحذف Content ثم image ثم details ؛بقية media غير image و DB constraints والـ cache والمستهلكون العالميون غيرمحصورين. تمثيل HTML/URL والتخزين إلى A09/A12/A13 ؛ M23/M35/C02 قائمة. جردكل field فيكل schema وتحويلهإلى SETTING/COLUMN مستقل متبقٍ،لااكتمالقبول.

## قبول وحدود

SOURCE_ONLY لكلإجراء؛لا PHP/DB/route:list أو HTTP/browser أو SMTP/مدفوعات. العلاقات نوعية لتنفيذ/render/بيانات/مكونات،و header_menu تكراريذاتيًا دون self-edge في registry. [TEST-MATRIX](../../13-testing/TEST-MATRIX.md) يحددالاختباراتالمعلقة. المميزاتوالرحلاتوالإعدادات PARTIAL ؛لاانتهاء A08 أو A09 أو A11/A12/A13.

## A08-N10n23b
[مصالحة CMS](../../05-pages/admin-support-website-map.md) و[عقود schema](../../09-settings/content-presentation-config-contracts.md). [app/Http/Controllers/Admin/ManageMenuController.php L29-L195](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/ManageMenuController.php#L29-L195) URL مشترك والاسم مترجم؛ filterCustomLinkRecursive يحتفظ parent array المطابق (U158). [app/Http/Controllers/Admin/ContentController.php L18-L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/ContentController.php#L18-L104) single read/write باسم القسم بلا type discriminator (U159)؛ multiple update id-only وbranch allowlist حدود للعقد. [app/Helpers/helpers.php L835-L1077](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L835-L1077) المستهلكون و[app/Providers/AppServiceProvider.php L41-L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/AppServiceProvider.php#L41-L83) composer/cache؛ W04/U02/U144 لا إغلاق. STATIC_ONLY.

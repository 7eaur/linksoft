# A08-N05c2b1 — واجهات المدونة والتصنيفات

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `619abcf68891743802456f7127c893ee42350e37` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.


نطاق admin.php L424–435 فقط من نقطة N05c2b؛ بقية L438–490 لم تدخل هذه الدفعة. ROLE:admin و ROLE:admin-staff داخل web/P/auth:admin/demo/permission:Website Management؛ P بادئة إدارية متغيرة. [العقود](../04-modules/controllers/admin-blog-contracts.md) و[الرحلة](../07-scenarios/admin-blog-management.md).

## المقام والتسجيل الديناميكي

تعريفان resource و7 تعريفات صريحة؛ توسعة المصدر الافتراضية تعطي 14 إجراء resource +7 صريحة =21 هوية endpoint، وليست 21 صفحة ولا نتيجة route:list. resource update يسجل MATCH بوسيلتي PUT/PATCH، وGET قد يشمل HEAD ضمن Laravel دون هوية أخرى. مصدر التوسعة [ResourceRegistrar](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vendor/laravel/framework/src/Illuminate/Routing/ResourceRegistrar.php#L21): register L80–123، index/create/store/show/edit/update/destroy L269–397، wildcard L590–600. البحث في app/routes عن تخصيص ResourceRegistrar/resourceParameters/resourceVerbs/singularResourceParameters لم يرجع مطابقات؛ boot/runtime غير مختبر.

4 أهداف بلا method محلي: BlogCategoryController::show وBlogController::show/edit/update؛ لا يوجد use trait في هذين الصنفين، Controller الأب يستخدم AuthorizesRequests/ValidatesRequests. هذا فرق عقد مصدري U06، لا فشل HTTP مثبت. الواجهة تستعمل blogEdit/blogUpdate الخاصة بدل resource edit/update للمقالات؛ لا تحذف هذه المسارات بناءً على عدم ظهور مستهلك مباشر.

## العرض والحقول والتفاعل

كل القوالب تمد admin.layouts.app؛ مسح موجّه للحقول وroutes وJS والرسائل، لا قبول كل CSS أو عناصر UI المستقلة.

| VIEW تحت admin/ | الأسطر | المحتوى والحالات |
|---|---:|---|
| blog_category/list |169| جدول اسم وحالة وإجراءات؛ Add/Edit؛ تأكيد status وDELETE مع CSRF؛ empty بصور default/dark؛ JS يضع action في modal |
| blog_category/create |69| name ونموذج POST، old/error وزر حفظ |
| blog_category/edit |69| name وPUT spoof/CSRF، إعادة الاسم القديم أو المحفوظ |
| blogs/list |212| عنوان/تصنيف/حالة، أعلام اللغات وروابط التحرير، SEO وstatus/delete modals؛ defaultLanguage مطلوب في روابط التحرير، empty |
| blogs/create |298| language_id مخفي؛ title/category_id/slug/description، description_image/banner_image، زرا status=1/0، breadcrumb_status/breadcrumb_image؛ Summernote/TomSelect/HSFileAttach وتوليد slug من lower-case/whitespace فقط |
| blogs/edit |401| بيانات لغة URI، ترجمات وروابط لغات مفعلة؛ نفس الوسائط وأزرار النشر والترويسة؛ تعديل slug عبر POST AJAX منفصل مع تحديث النص قبل استجابة الخادم، error callback فارغ؛ الحقل name=slug يبقى ضمن نموذج الحفظ |
| blogs/seo |151| page_title/meta_title/meta_keywords[]/meta_description/meta_image؛ TomSelect وpreview؛ id=SeoImg مكرر للمظهرين، allowTypes يتضمن json، @error يستعمل seo_meta_image |

الأزرار والحقول الظاهرة لا تثبت الحفظ: U20 للنشر/الترويسة؛ U21 للـslug؛ U22 للصور والتحقق؛ U23 لمستهلكي حالة النشر. ترجمة معظم labels عبر __/@lang؛ placeholder Summernote في edit نص إنجليزي عن manual payment، وفي create وصف مدونة إنجليزي؛ placeholder Meta Keywords ثابت. لا حكم بصري على RTL أو سلامة التركيز أو التباين. لا استدعاء خدمة أو إرسال بريد في العقد الإداري المقروء؛ Upload أثر تخزين، وقواعد اللغة وlayout مشتركة.

7 VIEW ×default/dark الإدارة ×ar/en ×360/768/1440 =84 تركيبة عرض مخططة فقط، جميعها VISUAL_NOT_TESTED. الأجزاء/modal داخل الصفحة لا صفحات مستقلة. باقي public blog UI/كل selectors/الأصول/حقول COLUMN/SETTING المستقلة ومخطط DB الحي غير مكتمل؛ A08/A09/A12.

## مصفوفة endpoints

URI محلية دون P. RESOURCE_DERIVED استنتاج من framework المثبت، EXPLICIT تعريف مباشر. MATCH resource=PUT/PATCH؛ ANY لا تقييد وسيلة محلية. كل استجابة فعلية NOT_RUN.

| L | method / URI | handler | أصل/حل محلي |
|---|---|---|---|
| [426](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L426) | GET `blog-category` | BlogCategoryController::index | RESOURCE_DERIVED / method موجود |
| [426](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L426) | GET `blog-category/create` | BlogCategoryController::create | RESOURCE_DERIVED / method موجود |
| [426](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L426) | POST `blog-category` | BlogCategoryController::store | RESOURCE_DERIVED / method موجود |
| [426](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L426) | GET `blog-category/{blog_category}` | BlogCategoryController::show | RESOURCE_DERIVED / HANDLER_UNRESOLVED |
| [426](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L426) | GET `blog-category/{blog_category}/edit` | BlogCategoryController::edit | RESOURCE_DERIVED / method موجود |
| [426](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L426) | MATCH `blog-category/{blog_category}` | BlogCategoryController::update | RESOURCE_DERIVED / method موجود |
| [426](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L426) | DELETE `blog-category/{blog_category}` | BlogCategoryController::destroy | RESOURCE_DERIVED / method موجود |
| [427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L427) | GET `blogs` | BlogController::index | RESOURCE_DERIVED / method موجود |
| [427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L427) | GET `blogs/create` | BlogController::create | RESOURCE_DERIVED / method موجود |
| [427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L427) | POST `blogs` | BlogController::store | RESOURCE_DERIVED / method موجود |
| [427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L427) | GET `blogs/{blog}` | BlogController::show | RESOURCE_DERIVED / HANDLER_UNRESOLVED |
| [427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L427) | GET `blogs/{blog}/edit` | BlogController::edit | RESOURCE_DERIVED / HANDLER_UNRESOLVED |
| [427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L427) | MATCH `blogs/{blog}` | BlogController::update | RESOURCE_DERIVED / HANDLER_UNRESOLVED |
| [427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L427) | DELETE `blogs/{blog}` | BlogController::destroy | RESOURCE_DERIVED / method موجود |
| [428](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L428) | GET `blogs/edit/{id}/{language}` | BlogController::blogEdit | EXPLICIT / method موجود |
| [429](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L429) | POST `blogs/update/{id}/{language}` | BlogController::blogUpdate | EXPLICIT / method موجود |
| [430](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L430) | POST `blogs/slug/update` | BlogController::slugUpdate | EXPLICIT / method موجود |
| [431](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L431) | GET `blogs/seo-page/{id}` | BlogController::blogSeo | EXPLICIT / method موجود |
| [432](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L432) | POST `blogs/seo-update/{id}` | BlogController::blogSeoUpdate | EXPLICIT / method موجود |
| [433](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L433) | ANY `blog/{id}/status` | BlogController::status | EXPLICIT / method موجود |
| [434](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L434) | ANY `blog-category/{id}/status` | BlogCategoryController::status | EXPLICIT / method موجود |

## A08-N09d — مصالحة PAGE/UI مع السجل النشط

2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `70b1957929c92ed80ad089eb2baacfbddbbaa9fb` | PARTIAL / STATIC_ONLY. إعادة قراءة موجهة للقوالب السبعة نفسها لأجل فجوة registry؛ لا إعادة حصر 21 endpoint أو CRUD. الأدوار والحراس والعقود من N05c2b1 أعلاه. تصحيح الوصف السابق: blogs/list L30–42/45–117 يعرض رقم/عنوان/حالة/لغات/إجراءات وليس عمود تصنيف. القوائم تعيد الترقيم عند كل page ولا توجد links() أو paginator controls محلية في القالبين، رغم paginate(10) في المعالجين السابقين. U105. لا استنتاج أن route query page لا يعمل. في blogs/list L69 استعلام BlogDetails::where(...)->pluck(language_id) داخل كل صف؛ N+1 مصدري محتمل، لا قياس للزمن أو query count. U106. type !== 2 في L72، مصدر type/DB يحتاج مصالحة A12، لا حذف شرط مفترض. لا إعادة تحليل schema.

- create L70–82 وedit L71–83: category_id بلا error محلي أو old selected؛ create يعرض placeholder بعد فشل validation، edit يقرأ القيمة المخزنة؛ label for=NameLabel يشير لحقل title؛ TomSelect placeholder إنجليزي. create L126–137 description_image يعرض error breadcrumb_image بدل description_image؛ allow SVG في UI مقابل store MIME المقيد. توسعة U22 للوسائط وU107 لعقد استعادة المدخلات والرسائل؛ لا إثبات رفع ناجح. create L90 يعرض root لا /blog-details مقابل edit L92/108؛ توسعة U21.
- قوائم L67/L94 تعيد id=productsEditDropdown1 داخل الحلقة؛ صور create/edit L115/121 وL146/152 وغيرها لها IDs متكررة في نسختي المظهر، ضمن U22 ومشاكل IDs القائمة. empty colspan=8 مقابل 4 أعمدة للتصنيف و5 أقسام رأس للمقالات؛ language flag headers ديناميكية ضمن خلية واحدة. اختبار accessibility/keyboard/RTL/preview والصفوف المتعددة. literal Edit/N/A وplaceholder غير مترجم. لا ادعاء فشل بصري. U108.
- status modal GET مع ANY route وحفظ toggle حسب العقود: توسعة U24/D06، لا معرف أمني مكرر؛ DELETE POST+CSRF+spoof. SEO L74 يستخدم @lang للـvalue والـlabel معًا؛ قد يغير نص keyword عند حفظ لغة أخرى إذا توفر ترجمة للقيمة؛ L66–80 لا old keywords، توسعة U107. لا تغيير فعلي. Summernote وصف rich HTML ضمن U97، نشر/ترويسة U20، slug U21، إتاحة U23.
- PAGE مستقل لكل غرض من السبعة، modal/حقول/مكونات ليست صفحات. مصفوفة 84 عرضًا نفسها المذكورة سابقًا لا تضاف كاختبارات منفذة؛ 7×2×2×3 VISUAL_NOT_TESTED. المكونات المشتركة admin layout/HS/TomSelect والسجلات والحقول الإضافية تحتاج إكمال عالمي؛ لا ادعاء حصر CSS كامل.

### PAGE:admin-blog-category-create
[القالب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L1) — إنشاء تصنيف.
| UI | دليل | العقد |
|---|---|---|
| breadcrumb | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L11) | رابط dashboard غير قابل للتنقل |
| heading | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L19) | عنوان الصفحة |
| card-title | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L29) | Add Blog Category |
| form | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L32) | POST store |
| csrf | [L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L34) | CSRF |
| name-label | [L38](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L38) | Category Name |
| name-input | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L39) | name, old |
| name-error | [L43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L43) | validation |
| save | [L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/create.blade.php#L50) | submit |

### PAGE:admin-blog-category-edit
[القالب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L1) — تحرير تصنيف.
| UI | دليل | العقد |
|---|---|---|
| breadcrumb | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L11) | dashboard |
| heading | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L19) | عنوان |
| card-title | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L29) | Edit Blog Category |
| form | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L32) | POST update |
| csrf | [L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L34) | CSRF |
| method | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L35) | PUT spoof |
| name-label | [L38](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L38) | Category Name |
| name-input | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L39) | old/name |
| name-error | [L43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L43) | validation |
| save | [L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/edit.blade.php#L50) | submit |

### PAGE:admin-blog-category-list
[القالب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L1) — قائمة التصنيفات.
| UI | دليل | العقد |
|---|---|---|
| breadcrumb | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L11) | dashboard |
| heading | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L18) | Blog Category |
| card-title | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L24) | Add Category |
| add | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L25) | create route |
| number-header | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L32) | No. |
| name-header | [L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L33) | Name |
| status-header | [L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L34) | Status |
| action-header | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L35) | Action |
| rows | [L40](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L40) | forelse paginator |
| number | [L42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L42) | loop index resets |
| name | [L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L44) | translated name |
| status | [L47](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L47) | Active/Inactive/Unknown |
| edit | [L63](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L63) | edit route |
| dropdown | [L67](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L67) | repeated ID |
| status-action | [L70](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L70) | status modal |
| delete-action | [L76](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L76) | delete modal |
| empty | [L88](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L88) | colspan8 / four columns |
| empty-image | [L89](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L89) | default/dark |
| empty-message | [L91](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L91) | No data to show |
| status-modal | [L100](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L100) | confirmation |
| status-dismiss | [L108](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L108) | close icon |
| status-form | [L110](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L110) | GET action from JS |
| status-close | [L116](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L116) | dismiss |
| status-confirm | [L117](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L117) | submit |
| delete-modal | [L125](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L125) | confirmation |
| delete-dismiss | [L133](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L133) | close icon |
| delete-form | [L135](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L135) | POST CSRF DELETE |
| delete-close | [L142](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L142) | dismiss |
| delete-confirm | [L143](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L143) | submit |
| delete-handler | [L156](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L156) | set route |
| status-handler | [L160](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blog_category/list.blade.php#L160) | set route |

### PAGE:admin-blog-create
[القالب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L1) — إنشاء مقال.
| UI | دليل | العقد |
|---|---|---|
| breadcrumb | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L10) | dashboard |
| heading | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L17) | Create Blog |
| language-alert-image | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L25) | default/dark |
| form | [L41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L41) | multipart POST |
| csrf | [L42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L42) | CSRF |
| card-title | [L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L48) | Create Blog |
| language-id | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L51) | hidden default language |
| title-label | [L55](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L55) | Title |
| title | [L57](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L57) | old/title |
| title-error | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L61) | validation |
| category-label | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L68) | for NameLabel mismatched |
| category-select | [L70](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L70) | TomSelect hideSearch / no old selected |
| category-placeholder | [L75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L75) | Select a category |
| category-option | [L77](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L77) | id/name |
| slug-label | [L87](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L87) | Permalink |
| slug-prefix | [L90](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L90) | root URL only |
| slug | [L91](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L91) | old slug |
| slug-error | [L96](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L96) | validation |
| description-label | [L103](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L103) | Description |
| description | [L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L104) | Summernote old |
| description-error | [L105](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L105) | validation |
| preview-label | [L113](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L113) | Description Image |
| preview-image | [L115](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L115) | duplicate BlogImg across theme |
| preview-file | [L126](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L126) | description_image allow SVG UI |
| preview-error | [L135](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L135) | wrong breadcrumb_image error |
| banner-label | [L143](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L143) | Banner Image |
| banner-preview | [L145](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L145) | duplicate BannerImg |
| banner-file | [L156](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L156) | banner_image |
| banner-hint | [L165](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L165) | config dimension |
| banner-error | [L166](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L166) | validation |
| publish-heading | [L180](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L180) | Publish |
| publish | [L184](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L184) | status=1 |
| draft | [L186](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L186) | status=0 |
| breadcrumb-heading | [L193](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L193) | Breadcrumb Status |
| breadcrumb-hidden | [L205](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L205) | 0 |
| breadcrumb-switch | [L206](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L206) | 1 |
| breadcrumb-image-heading | [L215](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L215) | Breadcrumb Image |
| breadcrumb-preview | [L221](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L221) | duplicate logoImg |
| breadcrumb-file | [L232](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L232) | breadcrumb_image |
| breadcrumb-error | [L241](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L241) | validation |
| select-init | [L270](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L270) | TomSelect |
| file-init | [L271](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L271) | HSFileAttach |
| slug-generation | [L272](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L272) | lowercase/whitespace |
| editor-init | [L278](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/create.blade.php#L278) | Summernote |

### PAGE:admin-blog-edit
[القالب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L1) — تحرير مقال وترجمته.
| UI | دليل | العقد |
|---|---|---|
| breadcrumb | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L10) | dashboard |
| heading | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L17) | Edit Blog |
| language-alert-image | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L25) | default/dark |
| form | [L41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L41) | multipart POST with URI language |
| csrf | [L43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L43) | CSRF |
| card-title | [L49](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L49) | Edit Blog |
| language-id | [L52](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L52) | hidden default language |
| title-label | [L56](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L56) | Title |
| title | [L58](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L58) | old/details.title |
| title-error | [L63](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L63) | validation |
| category-label | [L69](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L69) | for NameLabel |
| category-select | [L71](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L71) | TomSelect / persisted category not old |
| category-placeholder | [L76](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L76) | Select category |
| category-option | [L79](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L79) | selected stored id |
| slug-guard | [L86](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L86) | default language only |
| slug-label | [L90](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L90) | Permalink |
| slug-prefix | [L92](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L92) | /blog-details |
| slug-display | [L93](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L93) | stored slug |
| slug-edit | [L96](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L96) | toggle |
| slug-error-display | [L99](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L99) | validation |
| slug-input | [L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L109) | name=slug |
| slug-ok | [L113](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L113) | AJAX |
| slug-cancel | [L117](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L117) | cancel |
| slug-error-edit | [L123](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L123) | validation |
| slug-feedback | [L126](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L126) | newSlug |
| description-label | [L133](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L133) | Description |
| description | [L134](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L134) | old/details description |
| description-error | [L136](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L136) | validation |
| preview-label | [L144](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L144) | Preview Image |
| preview-image | [L146](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L146) | duplicate BlogImg |
| preview-file | [L157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L157) | description_image |
| preview-hint | [L166](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L166) | config size |
| preview-error | [L167](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L167) | validation |
| banner-label | [L175](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L175) | Banner Image |
| banner-preview | [L177](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L177) | duplicate BannerImg |
| banner-file | [L188](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L188) | banner_image |
| banner-hint | [L197](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L197) | config size |
| banner-error | [L198](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L198) | validation |
| publish-heading | [L212](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L212) | Publish |
| publish | [L216](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L216) | status=1 |
| draft | [L218](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L218) | status=0 |
| languages-heading | [L226](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L226) | Language |
| languages-loop | [L230](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L230) | active languages except current name |
| language-flag | [L235](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L235) | flag |
| language-name | [L242](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L242) | translated |
| language-edit | [L245](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L245) | other translation link |
| breadcrumb-heading | [L261](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L261) | Breadcrumb Status |
| breadcrumb-hidden | [L273](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L273) | 0 |
| breadcrumb-switch | [L274](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L274) | 1 |
| breadcrumb-image-heading | [L283](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L283) | Breadcrumb Image |
| breadcrumb-preview | [L289](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L289) | duplicate logoImg |
| breadcrumb-file | [L300](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L300) | breadcrumb_image |
| breadcrumb-error | [L309](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L309) | validation |
| select-init | [L338](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L338) | TomSelect |
| file-init | [L339](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L339) | HSFileAttach |
| slug-edit-handler | [L342](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L342) | toggle |
| slug-ok-handler | [L347](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L347) | update display before AJAX |
| slug-ajax | [L355](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L355) | POST |
| slug-cancel-handler | [L384](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L384) | toggle |
| editor-init | [L389](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/edit.blade.php#L389) | Summernote; unrelated manual payment placeholder |

### PAGE:admin-blog-list
[القالب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L1) — قائمة المقالات والترجمات.
| UI | دليل | العقد |
|---|---|---|
| breadcrumb | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L11) | dashboard |
| heading | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L18) | Blogs |
| card-title | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L24) | Blogs |
| add | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L25) | create route |
| number-header | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L32) | No. |
| title-header | [L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L33) | Title |
| status-header | [L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L34) | Status |
| language-header | [L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L36) | active flags |
| action-header | [L42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L42) | Action |
| rows | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L46) | forelse paginator |
| number | [L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L48) | loop index |
| title | [L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L50) | optional details.title |
| status | [L53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L53) | Active/Inactive/Unknown |
| translation-query | [L69](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L69) | per-row language_id pluck |
| translation-guard | [L72](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L72) | type !== 2 |
| translation-existing | [L75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L75) | check icon/edit |
| translation-missing | [L79](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L79) | pencil/new tab |
| translation-na | [L85](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L85) | literal N/A |
| edit | [L90](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L90) | defaultLanguage id / literal Edit |
| dropdown | [L94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L94) | duplicate ID |
| status-action | [L96](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L96) | status modal |
| seo-action | [L102](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L102) | SEO |
| delete-action | [L107](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L107) | delete modal |
| empty | [L121](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L121) | colspan8 |
| empty-image | [L123](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L123) | default/dark |
| empty-message | [L129](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L129) | No data |
| status-modal | [L140](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L140) | confirmation |
| status-dismiss | [L148](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L148) | close icon |
| status-form | [L150](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L150) | GET action |
| status-close | [L156](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L156) | dismiss |
| status-confirm | [L157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L157) | submit |
| delete-modal | [L164](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L164) | confirmation |
| delete-dismiss | [L172](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L172) | close icon |
| delete-form | [L174](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L174) | POST CSRF DELETE |
| delete-close | [L181](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L181) | dismiss |
| delete-confirm | [L182](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L182) | submit |
| delete-handler | [L199](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L199) | set route |
| status-handler | [L203](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/list.blade.php#L203) | set route |

### PAGE:admin-blog-seo
[القالب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L1) — تحرير SEO المقال.
| UI | دليل | العقد |
|---|---|---|
| breadcrumb | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L11) | dashboard |
| heading | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L17) | Blog SEO |
| card-title | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L27) | Edit SEO Meta |
| form | [L30](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L30) | POST update |
| csrf | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L32) | CSRF |
| page-title-label | [L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L36) | Page Title |
| page-title | [L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L37) | old/persisted |
| page-title-error | [L42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L42) | validation |
| meta-title-label | [L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L50) | Meta Title |
| meta-title | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L51) | old/persisted |
| meta-title-error | [L56](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L56) | validation |
| keywords-label | [L64](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L64) | Meta Keywords |
| keywords | [L66](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L66) | multiple create TomSelect |
| keywords-option | [L74](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L74) | translated value and label |
| keywords-error | [L78](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L78) | validation |
| description-label | [L85](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L85) | Meta Description |
| description | [L87](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L87) | old/persisted |
| description-error | [L88](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L88) | validation |
| image-label | [L97](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L97) | file picker |
| image-preview | [L98](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L98) | duplicate SeoImg |
| image-file | [L107](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L107) | meta_image / allows json UI |
| image-error | [L116](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L116) | seo_meta_image |
| save | [L123](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L123) | submit |
| file-init | [L147](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L147) | HSFileAttach |
| select-init | [L148](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/blogs/seo.blade.php#L148) | TomSelect |

### نتيجة المصالحة
7 PAGE/217 UI-ELEMENT/7 VIEW PENDING→PARTIAL، 2 TEST PENDING وتحديث 5 TEST موجودة، U105–U108 وتوسعات U21/U22/U24/D06/U97؛ 84 VISUAL_NOT_TESTED السابقة؛ no PHP/DB/HTTP/browser. سجل UI جديد shards 08–10 بحسب العدد؛ لا قبول بصري أو وظيفي. روابط dependences ضمن الأجزاء المقروءة، والمستهلكون العامون جزئيون.

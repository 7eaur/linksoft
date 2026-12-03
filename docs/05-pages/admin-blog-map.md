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

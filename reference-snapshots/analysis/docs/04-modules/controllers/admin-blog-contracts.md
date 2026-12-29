# A08-N05c2b1 — عقود المدونة وحقولها ومستهلكوها

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `619abcf68891743802456f7127c893ee42350e37` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.


[الواجهات](../../05-pages/admin-blog-map.md) و[الرحلة](../../07-scenarios/admin-blog-management.md). قراءة كاملة للمعالجين الإداريين (109 و287 سطرًا) والنماذج الثلاثة وFrontend/BlogController (85)، ومراجعة Translatable وAlphaDashWithoutSlashes. قوالب الإدارة قراءة موجهة، ومستهلكا blog_details العامان بحث لمواضع البيانات فقط. لا إعادة تدقيق شامل للرفع أو الحراس أو DDL.

## الوظيفة الطبيعية والعقد

| الرمز في Admin/ | المدخل/التحقق/الكتابة | المخرج والحالات |
|---|---|---|
| BlogCategoryController::index/create/edit L12–49 | paginate(10) للتصنيفات؛ id في edit مع firstOr | list/create/edit HTML؛ عند فقد edit يرجع back/error |
| store/update L23–74 | name مطلوب فقط، Str::slug(name)؛ BlogCategory create/update؛ لا تحقق uniqueness/طول صريح هنا | back/success أو catch Exception ورسالة؛ validation خارج try |
| destroy/status L79–108 | حذف تصنيف أو toggle status 0/1 وحفظ؛ لا مراجعة blogs قبل الحذف محليًا | back مع success/error؛ قيود FK/يتيم مقيدة بمخاطر M51 وA12 |
| BlogController::index/create L20–35 | defaultLanguage أول default_status، allLanguage المفعلة، blogs مع category/details paginate10؛ التصنيفات كلها في create | HTML list/create؛ غياب defaultLanguage أو اللغات/التصنيفات حالة اختبار |
| store L37–80 | category exists numeric/not0؛ title3–200، slug3–200 alpha_dash unique، description min3، description_image png/jpg/jpeg max50000 KB؛ رفع description وbanner إن وجد؛ Blog.create ثم details.create(title/language_id/description) | back/success أو error؛ language_id بلا قاعدة صريحة، banner_image مرفوع بلا قاعدة ملف في store؛ لا transaction محلية أو rollback للرفع |
| blogEdit L86–101 | id وlanguage URI؛ details مقيدة باللغة، Language بحسب id، default واللغات المفعلة والتصنيفات | HTML edit؛ فقد blog يرمي خارج catch محلي، language مجهول قد ينتج null |
| blogUpdate L106–157 | title3–1000 وdescription nullable/min3؛ الصورتان nullable mimes/max50000؛ category exists؛ Blog.update ثم details.updateOrCreate(language_id من URI) | back؛ لغة URI بلا exists/status صريح؛ title حد مختلف عن store، رفع/DB/details غير ذرية محليًا |
| destroy/status L159–178 و268–285 | حذف تفاصيل المقال ثم blog، أو toggle status؛ لا إزالة صور صريحة هنا | back؛ حذف جزئي/ملفات يتيمة/سباق toggle حالات قبول، لا تعارض حي مثبت |
| slugUpdate L180–212 | blogId exists، newSlug1–100 وAlphaDashWithoutSlashes وunique مع ignore وnotIn لأسماء دخول | JSON errors دون status خطأ صريح، أو success/slug؛ rule يسمح بالحالة الكبيرة ويمرر / استثناءً رغم الرسالة، ولا يمثل سياسة create نفسها |
| blogSeo/blogSeoUpdate L214–267 | HTML أو back؛ page_title/meta_title3–100، keywords[]1–300، description1–300؛ تحقق seo_meta_image sometimes/mimes/max10240 مقابل hasFile(meta_image)؛ يحفظ meta fields وملف Upload | back/error أو success؛ meta_keywords cast array؛ لا يوجد dimension أو إصلاح صورة هنا |

زرا status وحقلا breadcrumb_status/breadcrumb_image غير مستخدمين في مصفوفتَي store/blogUpdate؛ نموذج الحفظ العادي يكتب slug دون قواعد slug في blogUpdate، مع وجود مسار AJAX آخر يطبق قواعده. لا وصف ذلك كنشر مضمون أو تغيير آمن للرابط. U20/U21/U22 مرجع المشكلة والإصلاح المقترح.

## الجداول واللغة والأثر

Blog: guarded id، meta_keywords array، details hasOne BlogDetails وcategory belongsTo BlogCategory. BlogCategory: fillable name/slug وblogs hasMany category_id. BlogDetails: guarded id، belongsTo Blog وTranslatable(parent=blog_id). الـtrait يختار ترجمة فعالة بحسب locale ثم fallback ثم id، ويتجاوز scope إذا default auth driver admin؛ هذا شرط مصدري لا إثبات سياق runtime. تحديث BlogDetails من لغة أخرى يكتب نفس Blog للصور/category/slug، لذا الأثر مشترك بين الترجمات. اللغة في نموذج edit مخفية بالقيمة الافتراضية لكن update يستعمل URI؛ لا تتساوى مع لغة الترجمة تلقائيًا.

مراجع DB: blogs/category_id/slug/blog_image/driver/banner_image/driver/meta fields؛ blog_details/blog_id/language_id/title/description؛ blog_categories/name/slug/status؛ languages. أنواع الحقول وFK/unique الفعلية لا تستنتج من validation؛ A05-M51/M52 وA12 مرجع مخطط التثبيت/الترحيل.

Forward: route → Admin controller → Blog/Category/Details → Upload أو Translatable → HTML/JSON/back. Reverse: تغيير روابط/لغة/صورة/حالة يؤثر في قوائم الإدارة والتحرير والترجمات، وفي Frontend/BlogController::blog L17–49 وblogDetails L51–84 وlight/dark blog_details. هذه edges مصدرية جزئية لا حصر كامل لكل مستهلك.

Frontend blog يجلب Blog مع category/details ومرشحات category.slug وtitle ثم paginate؛ details يجلب بالـslug ويعرض popular وcategories. لا قيد status في هذين الاستعلامين أو scope status في النماذج المقروءة؛ U23. SEO details L78/80 يقرأ driver عبر optional(blogDetails->page) بينما الملف عبر blog، ولا علاقة page معرفة في BlogDetails؛ يلزم مصالحة مصدر/اختبار قبل قبول الصورة. القالبان العامان يعرضان description بصيغة raw HTML؛ سياسة تنقية/صلاحية المحتوى تُراجع في A07/A09 ولا يعد دليل حادث أو تنفيذ. لا فحص XSS أو طلب HTTP.

## الحدود

لا PHP/DB/HTTP/browser أو رفع أو حذف أو نشر مقال أو تغيير حالة جرى. لا اعتماد بصري أو وظيفي. كل مشاكل هذه الدفعة SOURCE_ONLY؛ STATE التالي لبقية الإدارة. لا تعديل تطبيق.

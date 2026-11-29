# T2-FILE-Card — نموذج البطاقة
T2 | d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T05:11:35Z | PARTIAL | دليل المصدر المباشر: project/project/app/Models/Card.php L1–97، blob 13c343f989cc0500c10bd3203d590fe75cf2434e. 2647 bytes UTF-8، 97 سطرًا (استبعاد الفراغ الناتج عن newline النهائي). PHP/Eloquent. المستهلكون الخارجيون والقيود غير محصورين.
## الكتل والعقود
- L3–19: Card extends Model؛ HasFactory وSoftDeletes؛ guarded id فقط (لا يثبت السماح بالمدخلات HTTP)، casts image object وmeta_keywords array؛ appends preview_image وcard_detail_route. جدول cards وفق اصطلاح Eloquent؛ المخطط الفعلي مع T1.
- booted L21–36 protected static: تسجيل saving وsaved؛ المدخل model ضمن الحدث، لا return وظيفي. saving يحول name الموجود إلى slug عبر helper؛ saved عند غياب category_id يضيف EnsureCategoryIdScope ثم refresh، ثم dispatch UpdateChildCountJob(category_id,'card'). scope L11–14 يضيف category_id إلى select فقط؛ لا يصلح FK ولا يثبت وجود القسم. قد يتغير نطاق الاستعلامات اللاحقة؛ يحتاج اختبار. لا يثبت توقيت التنفيذ الفعلي للـqueue.
- category L38–41: public بلا معاملات؛ belongsTo Category عبر category_id؛ قراءة علاقة.
- services L43–46: hasMany CardService عبر card_id، جميع الحالات.
- activeServices L48–51: نفس العلاقة مع status=1 وترتيب sort_by ASC؛ لا شرط مخزون.
- activeCodeCount L54–62: بلا معاملات؛ يستدعي activeServices ثم withCount codes بشرط status=1، get ثم sum؛ يعيد مجموع الأكواد النشطة عبر الخدمات النشطة. لا حجز أو خصم مخزون. Code polymorphic عبر CardService::codes L37–40. مثال اصطناعي: خدمتان نشطتان فيهما 2 و3 أكواد نشطة → 5؛ خدمة معطلة لا تدخل.
- serviceWithLowestPrice L64–72: Cache::get بمفتاح lowPriceData_ + id؛ عند miss يرتب مجموعة activeServices حسب price الخام ويختار أولًا أو CardService جديدًا، ثم Cache::put بلا TTL صريح. يعيد نموذج خدمة، لا رقمًا. لا invalidation ظاهر هنا. لا شرط توفر الأكواد أو السعر بعد الخصم. حصر cache writers/readers مطلوب.
- reviewByReviewer L74–77: morphOne Review عبر reviewable مع user_id=auth()->id()؛ لا يثبت صلاحية HTTP؛ تحقق من guard والمستهلكين.
- getPreviewImageAttribute L79–84: accessor يعيد getFile(preview_driver,preview) عند وجود الحقلين في image object، وإلا null ضمنيًا؛ helper لم يفحص.
- getCardDetailRouteAttribute L86–91: route('card.details',slug) إذا وجد slug وإلا null؛ route definition غير مفحوص؛ قد يفشل توليد الرابط إذا غاب المسار.
- getMetaRobots L93–96: explode(',',meta_robots) يعيد array؛ لا default أو trim ظاهر؛ تحقق من nullable/schema.
## الاعتماديات والمستهلكون المثبتون
CardService::card L32–35 عكس علاقة services؛ CardService::saved L23–29 يستدعي job باستخدام card.category_id. UpdateChildCountJob::handle L38–41 يستعمل Card::activeServices عبر whereHas، ويشترط Card.status=1؛ L49–51 يكتب Category.active_children. job لا يحسب الأكواد. Card::activeCodeCount وserviceWithLowestPrice مستهلكان داخليان لـactiveServices. Category::withLiveCounts سبق توثيقه في [catalog-category-topup](catalog-category-topup.md). بقية Controllers/API/views/helpers غير مفحوصة. لا تعد هذه الإحالات توثيقًا كاملًا لملفات CardService/scope/job.
## السيناريو والاختبارات
حفظ البطاقة عبر Eloquent → saving slug → حفظ السجل → saved استرجاع category_id عند غيابه → dispatch job → عد البطاقات النشطة ذات خدمة نشطة → كتابة active_children. مسار HTTP والـvalidation والـtransaction والـrollback غير مثبتة؛ الحذف الناعم وتغيير القسم يحتاجان تتبع hooks والمستهلكين. الاختبارات المقترحة: خدمة نشطة بلا مخزون، خدمة معطلة بأكواد نشطة، تغيير السعر/الحالة بعد cache hit، تغيير القسم والحذف الناعم، غياب category_id في projection، serialization دون slug/image، مراجعة المستخدم. جميعها NOT TESTED. لا تغيير للكود.

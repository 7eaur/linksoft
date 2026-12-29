# T2 — نماذج الأقسام والشحن
المالك T2 | SHA d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T03:10:13Z | VERIFIED-SOURCE لقراءة الملفين؛ PARTIAL لحصر المستهلكين والسيناريو الكامل. الاختبارات NOT TESTED.
## T2-FILE-Category
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/Category.php#L1-L59) — blob 1847070dc4cf45ca005ac481d7eb026c7a246b4a. 59 سطرًا (النهاية newline لا تعد سطرًا إضافيًا). bytes غير مقاسة.
- L3–14: App Models، Eloquent Model، HasFactory، SoftDeletes، Upload؛ guarded id. الحذف الناعم؛ لا تحقق مدخلات داخل النموذج.
- L16–23 booted(): يسجل saved/deleted/restored callbacks؛ كل حدث يمحو cat_data من Cache؛ لا قيمة إرجاع صريحة. تعليق المصدر يحدد قائمة رأس الصفحة كمستهلك، مسار المستهلك غير محصور.
- L30–42 withLiveCounts($categories): iterable من كائنات أقسام، لكل نوع card/top_up استعلام مجمع على Card/TopUp بشرط status=1 ووجود activeServices؛ groupBy category_id ثم pluck العدد. يضع active_children كعدد صحيح، صفر عند عدم وجود النوع/المعرف؛ يعيد المجموعة نفسها، لا save هنا. قراءتان مجمعتان؛ تعديل في الذاكرة لا كتابة DB. لا تحقق نوع المعامل ولا معالجة استثناءات صريحة.
- L44–47 scopeActive($query): يعيد builder بشرط status=1. L49–52 scopeType($query,$type): فلتر type. L54–57 scopeSort($query): ترتيب sort_by ASC. التنفيذ الفعلي عند استهلاك builder.
## T2-FILE-TopUp
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/TopUp.php#L1-L81) — blob c4772d36aa59b32fc324ae410172193afc225d8d. 81 سطرًا بالطريقة نفسها؛ bytes غير مقاسة.
- L3–20: Eloquent + HasFactory؛ guarded id؛ image وorder_information كائنات، meta_keywords مصفوفة؛ appends preview_image وtop_up_detail_route عند serialization. هذه ليست ضمانًا لعقد API النهائي.
- L22–37 booted(): saving يولد slug(name) إن وجد الاسم؛ saved إن لم يوجد category_id يضيف EnsureCategoryIdScope ويعيد تحميل النموذج ثم dispatch UpdateChildCountJob(category_id,'top_up'). تنفيذ scope/job وتوقيت queue ومعاملات DB غير مفحوصة.
- L39–42 category(): belongsTo Category عبر category_id. L44–47 services(): hasMany TopUpService عبر top_up_id. L49–52 activeServices(): العلاقة نفسها مع status=1 وترتيب sort_by ASC. المخرجات relation builders؛ cardinality الفعلية والقيود في T1.
- L54–57 reviewByReviewer(): morphOne Review عبر reviewable مع user_id=auth()->id()؛ يعتمد سياق المصادقة؛ سلوك الزائر غير مختبر.
- L59–64 getPreviewImageAttribute(): إن وجدت image.preview_driver وimage.preview يستدعي getFile ويعيد ناتجه، وإلا null ضمنيًا. نوع URL الفعلي يعتمد helper.
- L66–71 getTopUpDetailRouteAttribute(): route('topUp.details',slug) عند وجود slug وإلا null ضمنيًا؛ route/helper قد يرمي استثناءً، لا catch محلي.
- L72–75 serviceWithLowestPrice(): يرتب collection activeServices حسب price ويعيد الأول أو TopUpService جديد غير محفوظ؛ ليس حساب السعر بعد الخصم. L77–80 getMetaRobots(): explode بفاصلة على meta_robots؛ يعيد array، null/empty غير مختبر.
## الربط والأثر
Category::withLiveCounts → TopUp::activeServices (L35–36 / L49–52)؛ تغيير شرط النشاط يؤثر على العدد الحي وعلى اختيار أقل سعر (L74). Card::activeServices مستهلك/اعتماد موازٍ يحتاج قراءة. TopUp saving → slug → detail route؛ saved → job. تعديل cast أو appends قد يغير serialization؛ T4 يتحقق من المستهلكين الفعليين. لا يُفترض أن العد وحده يثبت ظهور المنتج أو إمكانية الشراء.
## اختبارات مقترحة
قسم بلا منتجات، منتج معطل، منتج نشط بلا خدمة نشطة، خدمات متعددة وترتيب السعر، slug بعد تغيير الاسم، صورة ناقصة، حفظ/حذف/استعادة قسم وتفريغ cache، حفظ TopUp مع category_id مفقود. جميعها NOT TESTED. المطلوب التالي: TopUpService ثم Card، ثم scope/job/helpers والبحث عن الاستدعاءات العكسية.

## A03-N03 — TopUp في المصدر الحالي
blob c4772d36aa59b32fc324ae410172193afc225d8d مطابق للمرجع؛ b405dd9107583929ea280e091a945f0ced4ccba8. [إدارة المنتج وعقد order_information](../controllers/admin-topup.md). لا إعادة تحليل Category، PARTIAL.

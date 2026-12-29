# T2-FILE-CardService — خدمة البطاقة
المالك T2 | المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T06:08:36Z | PARTIAL | دليل مصدر [L1–80](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/CardService.php#L1-L80).
80 سطرًا فعليًا (تقسيم LF دون السطر الفارغ الناتج عن LF الختامي)، 2151 bytes UTF-8. PHP/Eloquent، namespace App\\Models. لا اختبار منفذ. المستهلكون العكسيون الخارجيون والقيود غير محصورين.
## الكتل والرموز
- L1–12: imports EnsureCardIdScope, Upload, HasFactory, Model؛ class CardService extends Model؛ traits HasFactory وUpload.
- L14–19: guarded=id فقط (mass assignment ليس validation)؛ appends=image_path؛ old_data وcampaign_data cast object. جدول card_services مستنتج من convention؛ تحقق T1.
| الدالة / الدليل | المدخلات والمخرجات | الاعتماد والأثر |
|---|---|---|
| protected static booted L21–30 | لا معاملات؛ تسجيل saved callback يستقبل model؛ لا return صريح | عند غياب card_id يضيف global scope ثم refresh؛ يقرأ card.category_id ويرسل UpdateChildCountJob بنوع card. أثر DB غير مباشر عبر job؛ توقيت queue غير مثبت |
| card L32–35 | لا معاملات؛ BelongsTo | Card عبر card_id؛ علاقة غائبة ممكنة حسب القيود |
| codes L37–40 | لا معاملات؛ MorphMany | Code عبر codeable؛ جميع الحالات ضمن scopes الفعلية |
| activeCodes L42–45 | لا معاملات؛ MorphMany مقيد status=1 | قراءة المخزون المتاح وفق هذا الشرط فقط؛ لا حجز أو خصم |
| setImageAttribute L47–56 | image غير typed؛ لا return صريح | truthy image → Upload::fileUpload مع config filelocation.cardService.path/size، webp quality 60؛ عند نتيجة truthy يضبط image وimage_driver؛ عند falsy لا يضبطهما؛ exceptions/تنظيف الملف القديم غير مثبتين |
| getImagePathAttribute L58–61 | لا معاملات؛ ناتج getFile | image_driver/image؛ يدخل في serialization عبر appends |
| imagePath L63–66 | لا معاملات؛ ناتج getFile | نفس عقد accessor؛ نوع الرابط/البديل يعتمد على helper |
| getDiscount L68–79 | لا معاملات؛ رقم أو قيمة discount المخزنة | default 0؛ إذا price وdiscount truthy: percentage=discount*price/100، flat=discount؛ نوع آخر 0؛ لا تقريب صريح أو حد أقصى هنا؛ لا كتابة |
## الاعتماد والتأثير
Card::activeCodeCount (راجع [Card](card.md) L54–62) مستهلك مثبت لعد الأكواد؛ علاقة Card::services/activeServices تربط الخدمة بالمنتج. تغيير status filter يؤثر على العد؛ تغيير الخصم يؤثر على مستهلكي التسعير غير المحصورين؛ تغيير image_path قد يكسر serialization. لا تغير العقد قبل حصر controllers/resources/views وقيود DB. لا orderDetails method في هذا الملف؛ لا يستنتج غياب علاقة الطلب من بقية النظام.
## السيناريو الجزئي
حفظ خدمة Eloquent → saved → استكمال العلاقة عند الحاجة → dispatch عد القسم. رفع صورة عند تعيين attribute قبل الحفظ؛ فشل upload أو علاقة أو queue يحتاج تحقق؛ لا HTTP/role/transaction مثبتة هنا. قراءة المخزون لا تعني تسليمًا أو حجزًا.
## الاختبارات المقترحة (NOT TESTED)
خدمة بسعر 19.99 وخصم 12.5%: ناتج الصيغة 2.49875 قبل أي تقريب خارجي؛ قارن TopUpService وقواعد checkout. أكواد status=1 وغير ذلك؛ صورة فارغة/رفع فاشل/ناجح؛ حفظ مع علاقة صحيحة/غائبة في fixture معزول؛ تحقق من تحديث عد القسم والكاش. راجع T2-FIND-006/007 وT2-HO-006. لا تنفيذ حي.

## A03-N02 — المصدر الحالي
blob f2992e6537cf459e514eb5e2598b3ce61ba12f37، b405dd9107583929ea280e091a945f0ced4ccba8. مراجعة المستهلكين المثبتين والخصم والعداد والكاش في [إدارة الخدمة](../controllers/admin-card-service.md). لا إعادة تعريف الدوال؛ لا حصر كامل للمستهلكين، PARTIAL.

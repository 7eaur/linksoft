# T2-FILE-TopUpService — خدمة الشحن
المالك T2 | d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T04:13:29Z | PARTIAL (المصدر مقروء بالكامل؛ المستهلكون والقيود لم يحصروا) | دليل ثابت [المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/TopUpService.php#L1-L76).
2067 bytes UTF-8؛ 76 سطرًا دون عد السطر الفارغ الناتج عن newline الأخير؛ blob 1666757075593e742921ec6765cc0fd8f0003d58. PHP Eloquent، namespace App\Models. L1–12 imports وHasFactory وUpload؛ L14–19 guarded id فقط، appends image_path، old_data وcampaign_data cast object؛ لا يثبت ذلك validation أو صلاحية كتابة بقية الحقول.
| الرمز | المدخل والمخرج | التنفيذ والأثر |
|---|---|---|
| booted L21–30 | protected static؛ callback saved يستقبل model؛ لا قيمة صريحة | عند غياب top_up_id يضيف EnsureTopUpIdScope ثم refresh؛ يستدعي topUp->category_id ويرسل UpdateChildCountJob(category_id, 'top_up')؛ قراءة DB محتملة وإرسال job بعد الحفظ؛ لا حارس null ظاهر للعلاقة؛ تفاصيل scope/queue/transaction قيد الفحص |
| topUp L32–35 | public بلا معاملات؛ BelongsTo | علاقة TopUp عبر top_up_id؛ قراءة عند الوصول؛ قيد FK الفعلي غير متحقق |
| getImagePathAttribute L37–40 | public بلا معاملات؛ قيمة getFile | image_driver وimage إلى helper؛ يظهر image_path ضمن serialization |
| imagePath L43–46 | public بلا معاملات؛ قيمة getFile | نفس المدخلات والنتيجة؛ المستهلكون غير محصورين |
| setImageAttribute L48–57 | public image غير محدد النوع؛ لا return صريح | إذا truthy يستدعي Upload::fileUpload مع config filelocation.topUpService.path/size، null، webp، 60؛ إذا نجح يكتب attributes image وimage_driver؛ التخزين الخارجي المحتمل؛ إذا falsy أو فشل لا يكتب هنا؛ validation وحذف القديم ومعالجة exceptions في trait/caller غير متحققة |
| getDiscount L59–70 | public بلا معاملات؛ round إلى منزلتين | يبدأ 0؛ إذا discount وprice truthy: percentage = discount*price/100، flat = discount؛ النوع الآخر 0؛ لا clamp ظاهر؛ لا يطرح الخصم من السعر ولا يكتب DB |
| orderDetails L72–75 | public بلا معاملات؛ MorphMany | OrderDetail عبر detailable؛ قراءة/إمكانية كتابة عبر العلاقة؛ نوع discriminator والقيود تحتاج T1 |
الاعتماديات: EnsureTopUpIdScope، Upload، getFile، config، TopUp، OrderDetail، UpdateChildCountJob، Eloquent. المستهلك المثبت من الدفعة السابقة: TopUp::activeServices/serviceWithLowestPrice ضمن [سجل الكتالوج](catalog-category-topup.md)؛ الربط الدقيق مع getDiscount وimagePath في controllers/views/API غير محصور. لا تغيير آمن على السعر أو serialization أو saved hook قبل حصر المستهلكين. اختبارات مقترحة غير منفذة: سعر 100 وخصم 12.345% => 12.35؛ flat 5 => 5؛ نوع غير معروف => 0؛ سعر صفر => 0؛ اختبار صورة غائبة/رفع فاشل/ناجح مع storage fake؛ حفظ مع علاقة صحيحة وغياب العلاقة باستخدام queue fake؛ تحقق من transaction/rollback. لا اختبار حي.

## A03-N03 — المصدر الحالي
blob 1666757075593e742921ec6765cc0fd8f0003d58، b405dd9107583929ea280e091a945f0ced4ccba8؛ [إدارة الخدمة والفرق في التقريب والـCSV](../controllers/admin-topup.md). لا حصر نهائي للمستهلكين؛ PARTIAL.

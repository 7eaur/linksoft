# M02 — اتصال مخزون البطاقات بتسليم الطلب

ID: M02-CARD-STOCK-DELIVERY | المالك: المساعد المباشر | التاريخ: 2026-12-01 UTC
baseline_sha: `d166a513988abce8b705de057665f63a3fe04e70`
الحالة: PARTIAL للوحدة؛ VERIFIED-SOURCE للمواضع المقروءة فقط. لا اختبار PHP/DB/متصفح.

يكمل هذا الجزء CARDS-STOCK-02 من نقطة حصر المستهلكين العكسيين؛ يربطها ببداية CARDS-ORDER دون اعتبار الطلب والدفع والاسترداد محللة بالكامل. التفاصيل السابقة في [دورة الأكواد](../../04-modules/controllers/card-service-code-lifecycle.md) و[تبعيات CSV](../../06-components/backend/card-code-csv-dependencies.md).

## طريقة القياس والأدلة
شُغّل [الفاحص القابل للإعادة](../../13-testing/checks/card_stock_source.py) على جميع ملفات PHP المتعقبة تحت app في خط الأساس: 305 ملفات، 16 مطابقة في10 ملفات لثلاث مجموعات أنماط: CodeImport/CodeExport/csvSampleDownload، activeCodes/codes()، CodeSendBuyer. [الناتج الخام](../../17-indexes/machine/manual/card-stock-consumers.json) يحمل المسارات والأسطر وبصمات blobs. لا ينقل passcodes أو بيانات الطلبات. هذا بحث حرفي محدود؛ لا يثبت جميع النداءات الديناميكية أو الاستعمالات في القوالب أو vendor.

مصادر التفاصيل كلها على [خط الأساس المثبت](https://github.com/7eaur/linksoft/tree/d166a513988abce8b705de057665f63a3fe04e70/project/project):

| الملف | الأسطر المقروءة | ما يثبته |
|---|---|---|
| app/Imports/CodeImport.php | 1–43 | تجاوز أول صف، firstOrCreate على type/id/passcode، status عند الإنشاء، التقاط Exception والاستمرار |
| app/Jobs/CodeSendBuyer.php | 1–69 | جميع دوال العامل وكتله موضحة أدناه |
| app/Traits/MakeOrder.php | 87–109 | orderCompleteAction يثبت الدفع ويحفظه، يزيد مبيعات الحملة واستعمال الكوبون، يسجل المعاملة والإشعارات، ثم dispatch للتسليم إذا order_for=card، وبعده تتبع المستخدم |
| app/Models/Code.php | 1–23 | morphTo ونطاق serviceWise؛ لا SoftDeletes أو boot محلي في هذا الملف |
| app/Models/CardService.php | 21–45 | hook حفظ الخدمة وعلاقة codes وactiveCodes |
| app/Models/OrderDetail.php | 1–27 | guarded=id، تحويل info إلى object، detailable morphTo وorder belongsTo؛ لا cast صريح لـcard_codes |
| app/Models/Order.php | 18–36 | own يقيد user_id=auth()->id، payment يقيد payment_status=1، type يقيد order_for، علاقة تفاصيل الطلب |
| app/Http/Controllers/Frontend/CardController.php | 78–100 | تحميل activeServices.activeCodes لصفحة المنتج، لا يثبت وحده ما يعرضه القالب |
| app/Http/Controllers/Api/MyOrderController.php | 100–165 | قائمة طلبات البطاقات المدفوعة الخاصة بالمستخدم، وفك card_codes إلى array ومخرج stock_short نصي |
| database/migrations/2024_08_07_120923_create_order_details_table.php | 1–38 | qty افتراضي1 وstock_short افتراضي0 وstatus افتراضي0 وcard_codes نص nullable؛ مرجع migration لا مخطط الإنتاج |
| routes/api.php | 55،113 | المجموعة auth:sanctum ومسار card/order عليه ModuleApi:card؛ بقية middleware والـURI المركب تحتاج استكمال العقد |

## CodeSendBuyer: الدوال والمدخلات والمخرجات
- تعريف الكلاس L11–15: implements ShouldQueue مع Dispatchable/InteractsWithQueue/Queueable/SerializesModels، ويحفظ order في خاصية public. لا queue أو connection أو tries أو backoff خاص ظاهر. سياسات العامل العامة وQUEUE_CONNECTION لم تُختبر.
- constructor L20–23 يستقبل order دون type صريح، ويخزنه؛ لا تحميل أو تحقق أو كتابة هنا.
- handle L28–36: لا return value، يبدأ orderStatus=1 ويمر على orderDetails. detailable هو الخدمة. إذا الخدمة مفقودة ينفذ continue، ولا يسجل نقصًا أو يغير orderStatus في هذا الفرع.
- L38–40: يقرأ codes الخاصة بالخدمة حيث status=1 وبحد qty، ثم pluck(passcode) ويحسب max(0, qty-count). لا orderBy أو lockForUpdate ظاهر في هذا الاستعلام. علاقة الخدمة تقيد النوع والمعرف بخلاف استعلامات bulk الإدارية.
- L42–49: يستبدل card_codes بالقائمة التي قرأها ويكتب stock_short وحالة التفاصيل1 عند الاكتمال أو3 عند النقص، ثم save. أي نقص يجعل حالة الطلب3؛ لا جمع مع أكواد محفوظة سابقًا ولا خصم عددها من qty ظاهر في هذا العامل.
- L51–55: يحذف كل كود مختار بعد حفظ التفاصيل، ثم يقرأ card بعمودي id وsell_count ويمرره إلى addedSellList. لا transaction أو catch محلي يربط حفظ التفاصيل والحذف وزيادة المبيعات.
- L58–59: يحفظ status على الطلب بعد انتهاء الحلقة. فشل قبلها يترك بعض الآثار السابقة محفوظة بحسب سياق المعاملة الخارجي.
- addedSellList L62–68: إذا card موجود يزيد sell_count بمقدار1 ثم save، بصرف النظر عن qty وstock_short. هذا وصف التنفيذ؛ هل المقصود عد الطلبات أو الوحدات قاعدة أعمال لم تُحسم. ليس increment ذريًا في هذه الدالة.

## مصفوفة المدخلات والآثار

| البداية | القراءة | الكتابة | المستهلك/النتيجة |
|---|---|---|---|
| إضافة/استيراد كود | هوية الخدمة والرمز | codes؛ status عند الإنشاء | availability وعد الإدارة وصفحة المنتج والعامل |
| تغيير حالة إداري | IDs والحالة الحالية | قلب status | الأكواد المؤهلة للتسليم تتغير؛ retry يقلبها ثانية |
| حذف إداري | IDs دون scope محلي | حذف codes | يقل المخزون؛ تفاصيل تسليم سابقة تحمل نسخة نصية ولا تُمحى بهذه الدالة مباشرة |
| اكتمال دفع بطاقة | order وorderDetails والخدمة وأكواد نشطة | card_codes، stock_short، detail.status؛ حذف codes؛ card.sell_count؛ order.status | API طلباتي يفك النسخة المحفوظة إلى مصفوفة؛ عميل التطبيق الفعلي غير متحقق |

## نتائج دفاعية تحتاج اختبارًا

| ID | الدليل المؤكد | المخاطرة المستنتجة وحدودها | التحقق المطلوب |
|---|---|---|---|
| M02-I01 | handle لا يفحص حالة التسليم السابقة ويستبدل card_codes، L38–45 | إعادة تشغيل العامل قد تسحب أكواد إضافية وتستبدل المرجع السابق؛ لم نفحص كل حواجز dispatch أو تنفيذ queue | إعادة نفس العامل مرتين على طلب وهمي جزئي وكامل |
| M02-I02 | قراءة أكواد ثم حفظ تفاصيل ثم حذف، دون lock/transaction محلي | تعارض عاملين أو تغيير إداري متزامن قد يفسد التخصيص؛ غياب محلي ليس إثبات غياب حماية خارجية | عاملان محليان بالتزامن، وفشل بين save/delete |
| M02-I03 | خدمة غائبة تؤدي continue وorderStatus يبدأ1 | قد ينتهي الطلب كاملًا مع تفاصيل لم تُسلَّم إذا لم يضبطه قيد آخر | طلب بخدمة محذوفة، ومزيج تفاصيل صحيحة ومفقودة |
| M02-I04 | import يقارن الأكواد الموجودة في codes فقط، والعامل يحذفها بعد التسليم | إعادة استيراد رمز سبق تسليمه قد تعيده إلى المخزون؛ CodeImport لا يفحص card_codes في تفاصيل الطلبات | تسليم رمز وهمي ثم إعادة استيراده عبر الإدارة؛ لا تعمم هذه النتيجة على بذرة demo التي لها منطق مستقل |

هذه ملاحظات خط الأساس، لا ادعاء أعطال منشورة حاليًا ولا إصلاحات. توجد تعديلات تطبيق لاحقة لخط الأساس؛ يجب قراءة فرقها قبل تقرير حالة الإنتاج.

## التحقق والحدود والمتبقي
نجحت7 تحققات اتساق مصدرية: scope الكود النشط، ترتيب snapshot قبل الحذف، غياب lock وtransaction داخل العامل، dispatch للبطاقات، التقاط Exception داخل importer، وثلاثة نداءات لقالب CSV المشترك. ليست اختبارات وظائف أو أمان أو تزامن. لم يتوفر أمر php في بيئة هذه الدفعة؛ DB/HTTP/queue/browser كلها NOT TESTED. لا معاملات أو رسائل أو اتصال بقاعدة الإنتاج.

التالي: إعداد اختبار PHP/DB محلي معزول لاستيراد CSV وتغيير الحالة والحذف وإعادة التسليم، وفحص جميع نداءات إتمام الدفع وحراس التكرار والاسترداد، وعرض الأكواد في القوالب وAPI دون تسريب. استكمال إنشاء الكتالوج من admin/card/create.blade.php بعد توثيق النواقص السابقة. لا قبول شامل للوحدة.

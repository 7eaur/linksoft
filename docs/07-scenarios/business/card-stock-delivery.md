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
| app/Models/OrderDetail.php | 1–36 | guarded=id، cast code إلى array (ليس info أو card_codes)، detailable morphTo وorder/user belongsTo؛ صُحح وصف M02 في A02-R01 بعد مطابقة النسخ الثلاث |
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

## A02-N01 — مراجعة النسخة الحالية ومسارات الدفع والتسليم (2026-12-01)
source_sha: b405dd9107583929ea280e091a945f0ced4ccba8. فحص مصدر فقط، PARTIAL. لا تكرار لجرد 305 ملفات من M02. رأس فرع النشر يطابق الهدف المحفوظ. المقارنة تثبت تغير اختيار أعمدة Card في العامل فقط؛ أدلة خط الأساس محفوظة.

### سلسلة التسليم الحالية
| القناة | نقطة الدخول والحارس الظاهر | العمل والمخرجات |
|---|---|---|
| Web | [frontend-module L33–45](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L33-L45)، maintenanceMode وauth | [CardController::order L168–212](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Frontend/CardController.php#L168-L212): صفحة الدفع حسب template؛ الطلب ينتظر الدفع. المحفظة تستدعي payByWallet ثم redirect إلى الطلبات مع flash؛ البوابة تنشئ Deposit وتنتقل للدفع. فحص ملكية السجل والحدود الشاملة متبقٍ. |
| API | [api.php L55–73](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L55-L73) و[L151–163](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L151-L163): auth:sanctum/CheckStatusApi/apiKYC/ModuleApi بحسب المجموعة | [ShopController::cardMakePayment L387–442](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/ShopController.php#L387-L442): validation، معاملة محلية، المحفظة أو deposit، JSON نجاح/خطأ. فحص اتساق الحراس وملكية الطلب ومنع تكرار المعالجة مطلوب؛ لا اختبار حي. |
| بوابات/دفع يدوي | [PaymentController L67–113](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/PaymentController.php#L67-L113) و[PaymentLogController L350–370](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PaymentLogController.php#L350-L370) | [BasicService::preparePaymentUpgradation L29–53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/BasicService.php#L29-L53): يقبل deposit بحالة 0/2، يحفظ 1، ثم إتمام الطلب أو إضافة رصيد. تفاصيل كل gateway والتحقق الخاص به ضمن A06، لا ادعاء حصر كل المتصلين. |
| مشترك | [MakeOrder L87–109,208–257](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L87-L109) · [المحفظة](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L208-L257) | كتابة payment_status وعدادات الحملات/الكوبون والمعاملة والإشعارات ثم dispatch لـCodeSendBuyer للبطاقة. payByWallet يخصم الرصيد قبل الإتمام وينشئ كائن Deposit غير محفوظ في هذه الدالة؛ يسجل نتيجة نجاح/خطأ. تختلف حدود المعاملة بين Web وAPI. |
| العامل | [CodeSendBuyer L28–68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Jobs/CodeSendBuyer.php#L28-L68) | يقرأ المخزون النشط، يحفظ snapshot وstock_short والحالة، يحذف الأكواد، يزيد sell_count، يحفظ حالة الطلب. اختيار category_id المضاف في النسخة الحالية يتصل بـCard::saved وUpdateChildCountJob؛ العد هو المنتجات النشطة ذات الخدمات النشطة، وليس رصيد الأكواد. |
| إدارة الطلب | [admin-module L138–159](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L138-L159) | permission:All Orders تحت auth:admin/demo. [CardOrderController L207–340](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/Module/CardOrderController.php#L207-L340): عرض وتحديث أكواد يدوي وإكمال واسترجاع للمحفظة، مع إشعارات. تحليل الواجهة [هنا](../../05-pages/admin-card-order-detail.md). |
| متابعة العميل | [User/OrderController L56–94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/OrderController.php#L56-L94) و[API MyOrderController L100–165](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/MyOrderController.php#L100-L165) | Web: own/payment/type، فلاتر الحالات والبحث، template + getDash. API: قائمة مدفوعة، تفاصيل الأكواد ونقص المخزون. فحص ربط البحث بملكية البيانات والترجمة في المستهلكين متبقٍ. |

### توضيح الفرق بين البذر والاستيراد
[UpdateCardDemoStockSeeder::run L14–47](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/seeders/UpdateCardDemoStockSeeder.php#L14-L47) يقرأ catalog JSON، يفتح transaction ويقفل صف BasicControl، يجمع أكواد demo المسلمة من order_details، يمر على فئات card والخدمات ويستدعي firstOrCreate للأكواد التجريبية غير المسلمة. هذه حماية محددة لبيانات demo؛ لا تثبت قفلًا مشتركًا مع عامل التسليم ولا تصلح CodeImport العام. [CodeImport L21–42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Imports/CodeImport.php#L21-L42) بقي مطابقًا في blob للخط الأساس. المخاطر M02-I01..04 ما زالت ظاهرة في المصدر الحالي؛ لا تصنف كأعطال تشغيلية مثبتة.

### ملاحظات إضافية
سجل المشكلات الرسمي [KNOWN-ISSUES](../../KNOWN-ISSUES.md) يحمل تحديث Q03/M02 وD06، وملاحظات سلامة المعالجة والواجهة دون تفاصيل استغلال. لا إصلاحات. اختبار PHP/DB/HTTP/queue/browser لم يُنفذ؛ الاختبارات الموجودة في المصدر ليست نتيجة تشغيل هذه الدفعة. الاختبارات المعزولة المتبقية محفوظة في [TEST-MATRIX](../../13-testing/TEST-MATRIX.md).

### حدود الدفعة والاستكمال
تمت مراجعة نداءات الإتمام المباشرة المذكورة وملفات الحراس المختارة، لا حصر شامل لجميع gateways أو نداءات dynamic. لا اكتمال A02. التالي A02-N02: قوالب عرض الطلب لدى العميل (الثيمان والتخطيطات الموجودة فعليًا)، قوالب checkout/CSV، ربط النصوص بالعربية والإنجليزية وأثر حالة الطلب ونقص الأكواد؛ ثم حصر الفجوات التشغيلية دون تكرار المراجعة الحالية. مرجع الحالة الوحيد ANALYSIS-STATE.json.

## A02-N02 — استكمال العرض والرحلة
تتبع checkout بالثيمين ومودال العميل بالتخطيطين وربط القسيمة والمكونات واللغة والإعدادات في [الدفع](../../05-pages/card-checkout.md) و[طلبات العميل](../../05-pages/customer-card-orders.md). القوالب الإدارية للمخزون مطابقة لبصمات التحليل السابق. المصدر b405dd9107583929ea280e091a945f0ced4ccba8. لا تشغيل. باقي نطاق A02: شاشة قائمة الطلبات الإدارية، مراجعة الحقول والارتباطات المطلوبة لإغلاق النطاق الساكن، وترك العوائق التشغيلية موثقة صراحة قبل الانتقال إلى A03. لا تكرر M02/A02-N01/N02.

## A02-N03 — استكمال النطاق الساكن
[قائمة الإدارة](../../05-pages/admin-card-orders-list.md) و[العقد](../../10-integrations/contracts/ADMIN-CARD-ORDER.md) و[DDL الأصلي](../../03-database/TABLES.md) توثق خيارات الإدارة وقراءات البيانات والحالات. تم حسم أن Nightfall يوفر الفلاتر عبر sidebar. نطاق A02 الساكن الأساسي غُطي جزئيًا (القائمة/المخزون/CSV/التسليم/الدفع/عرض العميل والإدارة)؛ لا قبول نهائي لأن التحقق الوظيفي والمرئي والقيود الفعلية وحصر الاعتماديات غير مكتملة. أحل الفجوات المشتركة إلى A04/A06/A07/A08/A12، ولا تعد تحليلها في A03 بلا سبب. الانتقال للكتالوج A03-N01 مع إبقاء A02 في remaining_units وA02-RUNTIME. لا إصلاح.

## A02-R01 — إعادة تحقق الأدلة وتصحيح عقد OrderDetail
2026-12-04 UTC | parent `cb6d485ec6632f953433b362c74d5047cd77f3ee`؛ baseline d166a513/target b405dd91/observed55e28659. [فاحص المصدر](../../13-testing/checks/card_stock_source.py) أصبح يقبل --source SHA و--output منفصلًا؛ يمنع استبدال ناتج baseline التاريخي عند اختيار SHA آخر دون output جديد. لا تعديل التطبيق.

- أعيد فحص جميع305 app PHP في كل نسخة:16 موضعًا/10 ملفات و7/7 assertions مصدرية في كل منها (21/21 تنفيذًا،7 قواعد فريدة لا21 وظيفة). [baseline](../../17-indexes/machine/manual/A02-review-baseline.json)،[target](../../17-indexes/machine/manual/A02-review-target.json)،[observed](../../17-indexes/machine/manual/A02-review-observed.json). حقل baseline_sha التاريخي في صيغة الناتج يحمل SHA المطلوب بـ--source؛ لا يعني أن observed هو خط الأساس المعتمد. ملفات الدليل التاريخية لم تستبدل.
- قراءة يدوية كاملة موجهة: CodeSendBuyer/CodeImport/CodeExport/Sample/Code/CardService/OrderDetail علىtarget، ومطابقة OrderDetail علىbaseline والمرصود. casts الفعلية `code => array`؛ لا info cast في OrderDetail. تصحيح الوصف الخاطئ في جدول M02 أعلاه؛ [TABLES](../../03-database/TABLES.md) و[ENTITIES-RELATIONS](../../03-database/ENTITIES-RELATIONS.md) كانا أدق بالفعل. لا اكتشاف عطل حي أو مشكلة مالية جديدة؛ A02-D01 خطأ توثيق مصحح.
- إعادة قراءة Reader::read L100–140 وDbTransactionHandler::__invoke L28–31 وexcel config L269–280 علىtarget تؤكد تغليف المكتبة الاستيراد افتراضيًا بـDB transaction. لذلك غياب transaction محلية في CodeImport لا ينفي تغليف المكتبة؛ catch/continue يظل يمنع بعض الاستثناءات من الصعود. لا runtime override أو DB أو CSV parser اختبر.
- Q03/M02-I01–04 بقيت ملاحظات مصدرية للتحقق: snapshot قبل الحذف، غياب lock/transaction محلية فيjob، الخدمة الغائبةcontinue، import firstOrCreate ضمن المخزون الحالي فقط. لا يثبت ذلك تخصيصًا مكررًا أو فقدًا حيًا، ولا يثبت نجاح الاستيراد أو الخصم أو التسليم. الاختبار المستقبلي والاقتراح الدفاعي في الجدول القائم؛ لا تكرار IDs.

A02 قبل/بعد PARTIAL؛ المقام الدلالي الكامل لكلUI/DDL/consumer ما زال غير محسوم، والاختبارات الوظيفية والمالية/التزامن والمرئية محجوبة لغيابPHP/MySQL/Composer. لا تشغيلqueue/cron/migration/seeder أو إنتاج. A00-D02 مانع إضافي لفاحص التوثيق عند رأسcb6d؛ نقطةA08 محفوظة.


## A02-R04 — تشغيل العامل والاستيراد والتصدير كوحدات PHP معزولة
2026-12-04 UTC؛target `b405dd9107583929ea280e091a945f0ced4ccba8`؛parent `c7b34737fd64a36264547e0df2a3969a81abe8ba`. [النتائج والمدخلات الاصطناعية](../../17-indexes/machine/manual/A02-R04-isolated-php.json)؛[المشغل](../../13-testing/checks/run_isolated_php_units.py) يقرأ3ملفاتpinned منGit،ويمررها إلىPHP8.2.32 `-n` دونComposer أوautoload أوbootstrap أوenv. وظائفNetwork/process محجوبة وallow_url_fopen=0؛كلالأكوادSYNTHETIC. تحميل تعريفات class الأصلية كاملة،لا إعادة كتابة خوارزمياتها. Collection/query/model/Excel/queue traits بدائل ذاكرة؛لميشغلqueue worker أوSQL أوmigration/seeder.

السلوك الطبيعي: CodeSendBuyer::handle L28–59 يقرأالمخزونالنشطبحسبqty،يحفظcard_codes/stock_short/status،يحذفالمختار،يزيدsell_countثمstatusالطلب؛CodeImport::collection L21–42يتجاوزالرأسويرسلkey(type,id,passcode)إلىfirstOrCreateمعstatusفيقيمالإنشاء؛CodeExport::collection/headings L21–47يصدرتقرير3أعمدةمعحالةنصيةوتاريخمنسق. صلاحياتالاستدعاءالخادميةوعقدCSVالحقيقيخارجالوحدة.

| حالة الوحدة | المتوقع | الفعلي/النتيجة | المرجع |
|---|---|---|---|
| مخزون2/طلب2 | اكتمالوتسليم2وحذف2 | مطابق PASS | Q03 |
| مخزون1/طلب2 | حالة3/نقص1/تسليم1 | مطابق PASS | Q03 |
| خدمةغيرموجودة | عدمإعلانالاكتمال | order.status=1؛FAIL | M02-I03 |
| إعادةنفسjob | حفظsnapshotالأول | استبدلبالرمزالثاني؛FAIL | M02-I01 |
| شرطالدفعفيjob | لاخصمفيfixtureغيرمدفوع | jobيخصمالكود؛FAIL_UNIT فقط | Q03 |
| interleaveقراءتينمصطنعتين | عدمتخصيصنفسالكود | snapshotمشتركلكلاالتفصيلين؛FAIL_SIMULATED | M02-I02 |
| تكرارصفimport | نفسkeyلاينشئجديدًا،statusالقائملايتبدل | keyمطابقفيبديلfirstOrCreate؛PASS | M02-I04 |
| استثناءكتابةimport | نتيجةتفصحعنالفشل | returntrueمع0صف؛FAIL | A03-S04 |
| عناوينexport | Code/Status/Created At | مطابق PASS | A03-S05 |
| report→import | statusنشطعددي1 | literalActiveيمرإلىالبديل؛FAIL_CONTRACT | A03-S05 |

المحصلة4PASS_UNIT_PHP/6FAIL_UNIT_PHP،exit1محفوظ. إعادةالتنفيذمتاحةبالأمر `python3 docs/13-testing/checks/run_isolated_php_units.py A02 --php /path/to/php` معمكتباتالمفسرالمناسبة. الأخطاءمانعةلقبولالعقدمقارنةبالتوقعاتالدفاعية،لاادعاءفشلCSV/Eloquent/MySQLحي. العقدالفعليلقاعدةالبياناتقديرفضالنصبدلتمريره؛المثبتعدموجودتحويلبينexport/import. interleaveمحاكاةقابلةللتفسير،لااختبارقفلأوعمليةمتزامنةحقيقية؛المعاملةالخارجيةممكنةوتحتاجاختبارالتكامل.

فشلJSالثمانيالسابقراجعتمنملفيA02-selection-unit-target/observed:4توقعاتمتكررةلكلنسخة(7PASS/4FAIL)،منهاcheckboxخارجيواختلافرأسالتحديدالمحلي؛HSCoreيعوّضالرأسفيثلاثحالاتموثقة. لمأعداختبارًامطابقًابلامصدرتغيرولمأحذفFAIL؛A08-U29تبقىمشروطة. المتبقي:DBunique/locking/rollback،CSVreaderومحاذاةExcel،ownership/HTTP،DOM/DataTablesالحقيقي،RTLوالبصري. لاإصلاح؛A02PARTIAL.

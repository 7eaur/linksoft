# T2-COMP-CODE-CSV-DEPS — تبعيات CSV والمستهلكون المباشرون
owner_task: T2 | baseline_sha: d166a513988abce8b705de057665f63a3fe04e70 | last_verified_utc: 2026-11-30T03:42:07.405Z | run: T2-20261130T033935Z-manual | status: PARTIAL | evidence_type: VERIFIED-SOURCE (المواضع المحددة) | related_ids: T2-COMP-CODE-IO, T2-MOD-CARDS-STOCK-02, T2-FILE-CodeImport, T2-FILE-CodeExport, T2-FILE-Sample, T2-FIND-008, T2-FIND-012, T2-HO-007.
open_questions: حصر reverse references كاملًا على baseline، override الإعدادات في runtime، parser/status conversion، التزامن مع الشراء؛ NOT TESTED.

## أدلة التكوين وتنسيق الملفات
| المصدر المثبت | blob SHA | نتيجة التحقق |
|---|---|---|
| [assets/code.csv](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/assets/code.csv) | 2460e9f81c2720e901d7cf58e2a052c3990b1774 | ثلاث سطور: header=code,status وصفان لكل منهما عمودان؛ الحالة الرقمية 1 و0؛ لا نقل لقيم الرموز |
| [composer.lock](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/composer.lock) | 81b77cba12fd3a2d7366419ee0aeedecf5026f4d | maatwebsite/excel 3.1.48 وphpoffice/phpspreadsheet 1.29.10 من packages؛ لا إثبات إصدار runtime |
| [vendor/maatwebsite/excel/config/excel.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/vendor/maatwebsite/excel/config/excel.php) | 987883ea71d8ef1e4aa5f46f740392300729a331 | إعداد افتراضي للمكتبة، ليس ضمانًا للتكوين الفعلي |
| docs/17-indexes/machine/config.csv | ce57d15e458abded193472f20d903a39adbf037a | 40 صفًا ولا مسار excel/spreadsheet؛ fetch project/project/config/excel.php على baseline أعاد HTTP 404؛ لا استنتاج بشأن override ديناميكي |
| docs/17-indexes/machine/app.csv | e8e81aac9347bc99ff7ed6305824d73e55f7d4ba | مرشحات controllers وImports/Exports/Traits؛ لا إثبات اكتمال المستهلكين |

## عقد CSV والتأثير
- نموذج العينة: code,status؛ الصف الأول يتوافق مع تجاوز key=0 في CodeImport::collection L23–35؛ العمود الثاني رقمي. export headings Code, Status, Created At (CodeExport L37–44)، وStatus نصي Active/In-active (L30–32). لذلك لا يوجد تحويل status صريح من النص المصدر إلى قيمة رقمية داخل CodeImport L33. التوافق الفعلي يتوقف على binder/DB ولم يُختبر. لا يجوز وصف export كملف استرجاع مضمون.
- vendor config L44–46 delimiter comma وenclosure quotes للتصدير؛ L34 strict_null_comparison=false؛ L89 read_only=true؛ L102 ignore_empty=false؛ L125–130 delimiter=null/enclosure quotes/escape backslash/input_encoding UTF-8 للاستيراد. النطاق مصدر الإعدادات فقط؛ لا claim عن تفسير صف بعينه.
- vendor config L269–280 يذكر المعاملة الافتراضية ويحدد transactions.handler=db. هذا يصحح احتمال عدم وجود معاملة: controller وCodeImport لا يبدآنها صراحة، وقد تغلف المكتبة الاستيراد. لكن catch Exception لكل صف في CodeImport L37–39 يمنع وصول بعض الأخطاء إلى المستوى الأعلى؛ لا يمكن افتراض rollback شامل ولا نجاح جزئي دائم؛ يلزم اختبار DB المعزول ومراجعة Reader/transaction handler والـruntime config.
- export uses collection ثم get، وليس FromQuery؛ قيمة chunk_size=1000 في vendor config L13–17 تخص FromQuery كما يذكر التعليق؛ لا دليل أنها تقسم استعلام هذا المصدر.
- Sample::csvSampleDownload يستعمل assets نسبيًا؛ وجود asset مثبت، لا إثبات cwd في الخادم أو نجاح header/readfile. schema فقط وليس بيانات العملاء. لا اختبار تنزيل حي.

## المستهلكون المثبتون وأثر التعديل
| المستهلك | دليل المصدر | الأثر |
|---|---|---|
| CardServiceCodeController::sample | [L174–181](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L174-L181) | code.csv / code-sample؛ يحدد قالب استيراد الأكواد |
| CardServiceController::serviceSample | [L11–20](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L11-L20), [L279–286](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L279-L286); blob 98242709c05b0ee888565b63ad79d3791043bdf2 | card-service-sample.csv؛ أي تغيير لمسار/headers/return في Sample يؤثر في تنزيل قالب الخدمات أيضًا |
| TopUpServiceController::serviceSample | [L11–20](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/TopUpServiceController.php#L11-L20), [L269–275](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/TopUpServiceController.php#L269-L275); blob 78d13a065874d66a1db86db4c285c102e256bcae | topUp-service-sample.csv؛ نفس مكون التنزيل |
| CardServiceController::serviceSearch | [L49–51](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L49-L51) | withCount(codes status=1)؛ أي تعديل حالة/حذف/إضافة يؤثر على عدد الأكواد النشطة المعروض في جدول الخدمات؛ الاستعلام يقرأ العلاقة ولا يخزن العدد |
| CardServiceController::serviceExport/serviceImport | [L270–302](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L270-L302) | يستهلكان CardServiceExport/CardServiceImport لا CodeExport/CodeImport؛ مسار مستقل لخدمات البطاقات، طلبات importFile وcard_id؛ يستفيد من إعدادات Excel المشتركة |
المرشحات route-candidates.csv طابقت admin-module.php L117–119 وL127–133; لا route:list. البحث GitHub الافتراضي عن CodeImport وCodeExport وcsvSampleDownload أعاد صفرًا رغم وجود مستهلكين مثبتين، وهو ليس بحث baseline شاملًا. لا اعتماد على الصفر؛ الثلاثة المستهلكون للـtrait مثبتون لا حصريون. MakeOrder.php لم يظهر فيه مرشح Code::/activeCodes/passcode في فحص نصي محدد؛ لا استنتاج حول بقية الشراء.

## حالات التحقق المقترحة
1. ملف اصطناعي header وصف active وآخر inactive؛ تحقق من status والعدد في serviceSearch، والمكرر لا يغير حالته. 2. export ثم import في بيئة معزولة، تحقق من توافق labels ومن عدم فقدان leading zeros. 3. صف صالح وآخر فاشل وثالث صالح، افحص rollback/الرسالة/عدد المحفوظ. 4. اختبار تنزيل قوالب الوحدات الثلاث وMIME/filename ومسار ملف مفقود. 5. تغيير حالة وإعادة قراءة count، اختبار فصل خدمة أخرى. جميعها NOT TESTED.
التغطية: استُكمل دليل asset وإعدادات الحزمة وثلاثة مستهلكين لـSample ومستهلك لعدد الأكواد؛ بقيت بقية reverse refs وReader/runtime وقيود schema والشراء. لا تسليم نهائي. هذه الوثيقة امتداد [الدورة](../../04-modules/controllers/card-service-code-lifecycle.md)، لا صفوف مصدر جديدة في manifest؛ الملفات المملوكة الأربعة ما زالت PARTIAL.
## تتبع التنفيذ الفعلي للمعاملة — T2-2026-11-30T11:15:15.261Z
baseline d166a513988abce8b705de057665f63a3fe04e70. Reader.php blob d955b53b304e76c561f8ebd6ba0a7a10e5b1a5bc L100–140: getReader قبل try؛ CodeImport implements ToCollection فقط (L9)، فلا يسلك WithChunkReading. loadSpreadsheet قبل المعاملة؛ transaction callback يستدعي Sheet::import لكل sheet؛ afterImport بعد المعاملة؛ Throwable داخل try يرفع ImportFailed وينظف ثم يعيد الرمي. Sheet.php blob 40810a497342b7147ce3602afa78f019f7b82e11 L238–268: يحول الصفوف إلى collection؛ WithValidation مشروط وغير مطبق في CodeImport؛ يستدعي collection دون استخدام القيمة المرجعة. TransactionManager.php blob 1a7646e4980df2ccc489f94399f460240c72d642 L12–32 يختار handler من config ويستخدم DB::connection(config excel.transactions.db.connection). DbTransactionHandler.php blob 3e0733d26b780864c06183dfa297dc3fe579679c L28–31 يفوض connection->transaction(callback). جميعها تحت project/project/vendor/maatwebsite/excel/src/. CodeImport.php blob 14810cd356ef1f2bc8b71aadc350ab3e4a517dfb L21–42 يتجاوز الصف الأول، firstOrCreate بمفتاح type/id/passcode، status عند الإنشاء فقط؛ catch Exception يتابع ولا يبلغ Reader. Controller blob acda46fdfe01edb0301641f9a20401da452f1165 L183–201 يتحقق من الملف والخدمة ثم يعرض نجاحًا عند عودة Excel بلا استثناء. النتيجة المصدرية: خطأ صف ملتقط لا يفرض rollback بنفسه ولا يصل إلى رسالة الإدارة؛ نجاح جزئي محتمل إذا قبلت DB بقية المعاملة؛ Throwable غير Exception قد يتجاوز catch التطبيق. فشل afterImport قد يقع بعد انتهاء المعاملة، فلا يجوز تفسير كل رسالة خطأ كعدم حفظ. لا إثبات runtime أو نتيجة DB. حالات اختبار اصطناعية: صف صالح/مكرر/فاشل؛ خطأ parser قبل المعاملة؛ فشل callback غير ملتقط؛ فشل afterImport؛ مقارنة عدد المحفوظ برسالة الإدارة. NOT TESTED. بقي حصر reverse refs. لا ملفات مصدر جديدة محسوبة؛ app.csv وroute-candidates.csv L133 يؤكدان مرشح المتحكم ومسار POST فقط.

## استكمال مباشر M02 — 2026-12-01
أُنجز حصر حرفي للـ305 ملفات PHP تحت app على baseline:16 مطابقة في10 ملفات ضمن الأنماط الموثقة. ثلاثة call sites لـcsvSampleDownload مثبتة داخل app في هذا النطاق، مع ربط CodeSendBuyer كمستهلك codes() وFrontend/CardController كمستهلك activeCodes. [التفاصيل والحدود](../../07-scenarios/business/card-stock-delivery.md). هذا يحل نقص الحصر الحرفي المحدد، ولا يغلق تحليل المستهلكين الديناميكيين أو اختبارات المعاملات. نتائج Reader/Sheet/TransactionManager المحفوظة سابقًا باقية، ولا يعاد تحليلها من الصفر.

## A02-R03 — مصالحة هويات النطاق واعتمادات المصدر
2026-12-04 UTC | parent `266a70b83503147adac4d296cd1c2076a43617ad` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | baseline d166a513/observed55e28659. PARTIAL. الفجوة: السجل احتفظ بأسماء دفعتين قديمتين كمراجع غير محلولة، بينما معرفا SCOPE موجودان؛ كما غابت اعتمادات مباشرة مثبتة من بعض FILE records. لا تعديل التطبيق أو نقطة A08.

### الهوية التاريخية مقابل اعتماد التشغيل
طابقت الوثيقتين الأصليتين في `15-history/study-evidence/team/CARDS-STOCK-01.md` و`CARDS-STOCK-02.md` مع سجلّي النطاق: أضيف alias لكل من `CARDS-STOCK-01` و`CARDS-STOCK-02` إلى SCOPE المناظر فقط. لا إعادة كتابة للوثائق التاريخية أو معرف جديد أو إحياء تعليمات الملاك القديمة.

حُلت **21 إحالة في20 سجلًا**، تشمل FILE/VIEW/ENDPOINT/SCOPE. حُفظت القيم السابقة في additional_evidence، ونُقلت هوية المرجع المحلولة إلى resolved_historical_references مع توضيح أنها نطاق دراسة لا اعتماد تشغيل. لم تتحول هذه الأسماء آليًا إلى dependencies ولم تُحذف فجوة وظيفية أو اختبار؛ الحالات PARTIAL/UNKNOWN وما بقي من أسئلة المصدر والتشغيل محفوظة. [تفاصيل كل إحالة](../../17-indexes/machine/manual/A02-stock-reference-reconciliation.json).

### اتجاه الاعتماد المثبت من الكود
الفاحص [stock_dependency_source.py](../../13-testing/checks/stock_dependency_source.py) يطابق14علاقة مطلوبة، كانت4مسجلة وأضيفت10علاقات ناقصة؛ لا يستنتج علاقة من import غير مستخدم. هذه عينة اعتمادات مباشرة، لا graph كامل للمشروع.

| المستهلك | الاعتماد | دليل الاستخدام الطبيعي |
|---|---|---|
| CardServiceCodeController | Code وCardService | استعلام الخدمة والقائمة والبحث والإضافة والحذف وتغيير الحالة |
| CardServiceCodeController | CodeImport وCodeExport | Excel::import وExcel::download بكائنات محددة |
| CardServiceCodeController | Sample | trait مستخدم ونداء csvSampleDownload في sample |
| CardServiceCodeController | Controller الأساسي | extends Controller؛ الأب يستخدم ValidatesRequests وAuthorizesRequests؛ لا يثبت وحده سياسة الصلاحيات |
| CardServiceCodeController | VIEW قائمة الأكواد | view('admin.card.code.index', data) هو منتج بيانات الصفحة |
| CardServiceCodeController وCodeExport | helpers.php | dateTime وbasicControl؛ تعاريفهما مطابقة للمصدر |
| CodeImport وCodeExport | Code | firstOrCreate/where؛ ليست عقود مزود خارجي |
| Code | DB:codes | Code extends Eloquent Model دون override للجدول؛ getTable فيframework L1859–1862 يطبق قاعدة التسمية. هذا استدلال convention من المصدر لا فحص schema حي |
| CardServiceController وTopUpServiceController | Sample | import/use trait ونداء تنزيل عينة الخدمة؛ لا استنتاج باقي المستهلكين الديناميكيين |

خمسة ملفات أساسية (CodeController/CodeImport/CodeExport/Code/Sample) قورنت بالـblob على baseline وtarget وobserved وكانت متطابقة؛ حُفظ دليل النسخة القديمة قبل تحديث freshness للهدف. إكمال هذه المصالحة لا يساوي اكتمال دوال الملف أو كل المستهلكين. خصوصًا Carbon وExcel وDataTables والـfacades والقيد polymorphic والـCWD/headers وصلاحيات الملفات واختباراتCSV وDB ما زالت جزئية.

### الأثر الذي يحتاجه المطور
تغيير Code أو قيد serviceWise يؤثر على قراء وكتاب المخزون، ثم تنسيق القائمة والاستيراد والتصدير؛ وجود القيد لا يجعله authorization. تغيير Sample له ثلاثة مستهلكين مثبتين، لا تنزيل الأكواد وحده. تغيير helpers قد يمتد إلى تنسيق التاريخ وإعداد العملة/cache/session: basicControl يكتب themeMode عند غيابه وقد يستدعيfirstOrCreate عند فراغ إعداداته؛ [عقد الكاش القائم](../../09-settings/infrastructure-config-contracts.md) مصدر التفاصيل، لا مشكلة جديدة مكررة. snapshot التسليم والعامل خارج هذه العلاقات المباشرة موثقان في رحلة المخزون؛ التأثير العكسي من السجل مرشح مراجعة، وليس تحليلًا كاملًا لكل dynamic dispatch.

### نتائج التحقق وحدود القبول
قبل المصالحة:4PASS/13FAIL من17توقعًا عن الهوية والعلاقات المسجلة؛ هذا نقص فيmetadata، لا13عطلًا فيالتطبيق. بعد المصالحة: **17PASS_SOURCE_GRAPH/0FAIL** (14علاقة،هويتان،عدمبقاءالاسمين كمراجعغيرمحلولة). [النتيجة قبل](../../17-indexes/machine/manual/A02-stock-dependency-before.json) و[بعد](../../17-indexes/machine/manual/A02-stock-dependency-source.json). لم يغيّر ذلك إخفاقات وحدةJS فيA02-R02، ولمينفذ PHP/DB/CSV/browser/authorization/concurrency. لا ترقية إلىVERIFIED أوإغلاقA00/A02،ولا نسبةتغطيةمنعددالإحالاتالمحلولة.

[ملخص مرشحي الأثر](../../17-indexes/machine/manual/A02-code-impact-summary.json):2713مرشحًا متعديًا منالسجلالقائم،وليس2713مستهلكًا فعليًا مثبتًا. توسع المكونات المشتركة والدوائر المرجعية القائمة يجعلها قائمة مراجعة؛ الأمرالموثق يعيدالقائمةالكاملة،ولا تُعدتغطيةاختبارأوسببًالتغييركلالعناصر.

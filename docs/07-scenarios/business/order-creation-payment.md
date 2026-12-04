# A04-N01 — إنشاء الطلب والسلة وبدء الدفع WEB/API
ID A04-N01 | source_sha b405dd9107583929ea280e091a945f0ced4ccba8 | UTC 2026-12-01 | المالك: التحليل الهندسي | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
HEAD السابق d11eac074e7d32dcfb07871a3ea9b21dfbb671fc؛ رأس railway-deployment مطابق للهدف؛ نشر Railway الفعلي غير متحقق. لا تعديل التطبيق أو DB. مراجع سابقة: [المخزون والتسليم](card-stock-delivery.md)، [دفع البطاقة](../../05-pages/card-checkout.md)، [الحملة](../../04-modules/controllers/campaign-lifecycle.md)، [الجداول](../../03-database/TABLES.md)، [API](../../10-integrations/API-CONTRACTS.md).
## المسارات والعقود
WEB [routes/module/frontend-module.php L11-L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L11-L61): maintenanceMode وauth على السلة والشراء والدفع؛ route any للدفع، handler يعالج GET/POST. API [routes/api.php L55-L73](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L55-L73) و[routes/api.php L151-L159](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L151-L159): auth:sanctum/CheckStatusApi/apiKYC وModuleApi بحسب نوع الطلب؛ تنفيذ الحراس العام وعميل التطبيق غير متحقق.
| الدالة/مسار | مدخلات/شرط | نتيجة |
|---|---|---|
| cart.user.fetch | جلسة مصادق | frontend.card.cart حسب template |
| cart.user.addCart | serviceId,quantity؛ خدمة status1 | session cart keyed by service ID؛ JSON status/cartCount/message |
| cart.user.getCartItems | session cart | status/items/totalPrice/totalSubtotal/totalDiscount؛ items id/name/image/quantity/price/actualPrice/discount/totalPrice |
| cart.user.quantityUpdate | serviceId,type | يزيد quantity؛ JSON status/message |
| cart.user.remove | serviceId | unset session؛ status/message |
| cart.user.cartCount | session | status/cartCount/sessionCard/totalDiscountAmount/subTotal؛ count البنود |
| card.user.singleOrder | serviceId,quantity؛ status1 | transaction order/details؛ JSON status/route أو message |
| card.user.buy | session cart، خدمات وأب نشطان | transaction order/details؛ redirect checkout أو back error |
| topUp.user.buy | topUpId/serviceId required numeric؛ حقول order_information required وselect in | transaction order/detail qty1؛ session topupPrice؛ redirect أو back error |
| POST card/make-order | serviceIds,quantity required فقط، خدمات وأب نشطان | withSuccess utr أو withErrors؛ API صريح، لا beginTransaction ظاهر |
| POST top-up/make-order | topUpId/serviceId numeric، الحقول الديناميكية مثل WEB | withSuccess utr أو withErrors؛ افتراضي WEB، لا transaction ظاهر |
| card.user.order/topUp.user.order GET | utr ونوع وحالة دفع/تنفيذ 0؛ D06 | theme checkout + gateways status1 |
| نفس المسارين POST | amount موجب، wallet أو gateway_id integer min1/supported_currency | wallet → flash/redirect؛ gateway → Deposit/payment.process؛ خطأ back |
| POST top-up/make-payment | gateway_id nullable numeric، supported_currency nullable | transaction؛ withSuccess رسالة wallet أو deposit id، withErrors |
| POST card/make-payment | utr required، gateway_id nullable numeric، selectedCurrency nullable بينما القراءة supported_currency | نفس الشكل |
الأدلة: [app/Http/Controllers/Frontend/CartController.php L13-L149](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Frontend/CartController.php#L13-L149)؛ [app/Http/Controllers/Frontend/CardController.php L102-L212](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Frontend/CardController.php#L102-L212)؛ [app/Http/Controllers/Frontend/TopUpController.php L113-L217](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Frontend/TopUpController.php#L113-L217)؛ [app/Http/Controllers/Api/ShopController.php L229-L442](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/ShopController.php#L229-L442). أغلفة الاستجابة وHTTP status/حراس middleware غير مكتملة.
## السلة والسعر والكمية
CartController L54-L84 يخزن السعر والخصم والصورة والاسم والكمية وقت الإضافة؛ تحديث quantity لا يجدد snapshot. getCartItems L18-L52 يحسب الخصم من price*qty بواسطة helper؛ cartCount L111-L149 يحسب price-actualPrice لكل وحدة. عقد flat غير متحقق؛ CardController::buy L131-L157 يعيد جلب الخدمات النشطة وحساب showActualPrice، لذلك احتمال اختلاف السعر والبنود عند checkout. لا رفض صريح لسلة فارغة أو عناصر مستبعدة؛ لا حجز مخزون مثبت (M02).
API cardOrder L350-L384 يربط الكميات بترتيب collection whereIn بلا orderBy أو map بحسب ID؛ required لا يثبت array/size/positive integer/unique. WEB يستخدم service ID. topUpId مطلوب رقميًا لكن الأب من الخدمة بلا مقارنة صريحة في WEB/API. الحقول المخصصة تحفظ field/value؛ select keys؛ حدود النوع والطول والخصوصية A07/A12.
## snapshot والنماذج
[app/Traits/MakeOrder.php L23-L65](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L23-L65): orderCreate يكتب user_id/amount/info/payment_status=0/status=0/order_for/utr/order_interface. details: user_id/order_id/parent_id/detailable_type/id/name/image/image_driver/price/discount=getDiscount()/qty/timestamps؛ WEB qty keyed by ID، API positional key، fallback1. لا snapshot هوية الحملة (A03-CA08) أو المزود هنا. السعر والخصم من الخدمة؛ لا validation في trait. القسائم A10.
[app/Models/Order.php L13-L79](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Order.php#L13-L79): guarded id، info cast object، own scope auth id، payment scope payment_status=1، type order_for؛ hasMany details، belongsTo user/gateway/coupon؛ creating يولد utr إذا غاب، generateOrderNumber يقرأ trx_id الأخير ثم يبحث utr. MakeOrder يعطي utr صراحة؛ لا تعميم uniqueness أو القفل، DDL حي مجهول.
[app/Models/OrderDetail.php L12-L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/OrderDetail.php#L12-L36): guarded id، appends image_path/getFile، cast code array وليس card_codes، belongsTo order/user وmorphTo detailable. راجع TABLES/M02؛ النموذج ليس DDL.
## الدفع
WEB checkout يرشح حالة الدفع والتنفيذ والنوع؛ API لا يطبق الحراس نفسها محليًا؛ D06 دفاعي بلا تفاصيل استغلال. [app/Traits/MakeOrder.php L208-L257](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L208-L257): wallet يخصم ويحفظ الرصيد ثم يبني Deposit غير محفوظ ويستدعي orderCompleteAction؛ لا قفل/معاملة داخل الدالة. WEB checkout لا يبدأ معاملة ظاهرة؛ API يبدأ معاملة لكن فروع return error بلا rollback محلي، وcatch داخل wallet يحول exception إلى false؛ سلوك اتصال DB غير مختبر. [app/Traits/MakeOrder.php L67-L85](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L67-L85): depositCreate يكتب gateway/currency/amount/base/charges/payable/status0/polymorphic order. callback متبقٍ. [app/Traits/MakeOrder.php L87-L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L87-L109): payment_status=1 لا يعني اكتمال التنفيذ؛ card dispatch CodeSendBuyer، لا dispatch مزود topup في هذه الدالة. الحملة والكوبون والمعاملة والإشعار/tracking راجع A03 وA02-P01/Q03. لا idempotency محلي؛ notifyToAll L141-L182 catch dd قد يقطع المسار. WEB card يمسح cart عند بدء دفع بوابة فقط، لا في نجاح wallet هنا؛ لا حكم على بقية المستهلكين.
## أثر التغيير والقبول
Cart → session → CardController::buy → MakeOrder → Order/OrderDetail → DB orders/order_details؛ TopUpController/ShopController يشتركان في trait؛ checkout → PaymentValidationCheck/gateway → Deposit أو wallet → transaction/notify/queue. تغيير الكمية والسعر يؤثر على checkout/API/طلبات العميل والإدارة والتسليم والحملة. info قد تتضمن معرف لاعب؛ لا تسجل قيم العملاء. حصر المستهلكين العالمي A12. سجل المشكلات [KNOWN-ISSUES](../../KNOWN-ISSUES.md)، الاختبارات [TEST-MATRIX](../../13-testing/TEST-MATRIX.md).
9 ملفات مصدرية مقروءة: trait، 4 controllers، نموذجان، ملفا routes؛ نطاقات الشراء والدفع فقط لبعضها. PHP/DB/HTTP/queue/browser غير منفذة؛ cart وtopup checkout × light/dark × ar/en × 360/768/1440 = 24 توليفة أساسية VISUAL_NOT_TESTED. مرجع checkout البطاقة A02. A04 ليس مكتملًا؛ التالي callback وDeposit وBasicService وPaymentValidationCheck وطلبات العميل والإدارة والاسترداد.

## A04-R01 — إعادة تحقق محددة: عقود API المحلية للطلب والدفع
2026-12-04 UTC | parent `a016cf85ce9978655af824efda7115e08578b731` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. قبل/بعد PARTIAL. هذه مراجعة فجوة محددة لا ادعاء قراءة أو إغلاق كل نطاق المرحلة.

ملفان: routes/api.php وApi/ShopController.php. راجعت تسجيل walletPayment دون method محلية، وعقد cardMakePayment الذي يتحقق من selectedCurrency ويقرأ supported_currency. A04-O09/A04-O04 موجودتان مسبقًا؛ لا مشكلة جديدة أو حسم dispatch الديناميكي/الميراث/runtime. الطبيعي: route→handler، حقول طلب الدفع→تحقق→محفظة أو Deposit ثم تأكيد مستقل كما في الدليل.

[الناتج المقاس](../../17-indexes/machine/manual/A04-review-target.json) و[الفاحص offline](../../13-testing/checks/review_stage_evidence.py)؛ مصدر 2 ملفات فريدة ضمن هذه الدفعة فقط، 2 PASS_STATIC و0 FAIL_STATIC. جميعblobs في هذا النطاق مطابقة للمرصود: 2/2؛ لا يعنيذلك تطابق بقية المشروع أوالإنتاج. locations تربط كلclaim بأسطر وblob؛ وجودالدليل لايعني اجتيازسلوكالتطبيق. لا إضافةمشكلة لهاID سابق ولا تخفيض خطورةدون اختبار.

المتبقي: route:list/inheritance/HTTP/ملكية الطلب/حالات الفشل والإلغاء والاسترداد/التزامن/واجهة الدفع؛ كلها NOT_RUN هنا. المقام الشامل لكلميزة/زر/حقل/اعتمادية/عمود/علاقة/دالة لايزالغيرمحسوم لهذهالمرحلة؛ هذه الملفات ليست مقامهاالكامل. لاتحويلPARTIAL إلىVERIFIED أوادعاءتغطيةشاملة. فحصالتوثيق بهذهالدفعة: exit=0، records=5509،errors=0،warnings=89؛ لا أخطاء بنيوية. A00-D02 موروثة إذا استمرت؛ current_unit/next_action محفوظان. لا تطبيق/DB/HTTP/browser أو خدمةحية أوqueue/cron/migration/seeder.


## A04-R02 — تنفيذ الإنشاء والتفاصيل والدفع والإتمام دون التطبيق
2026-12-04 UTC؛target `b405dd9107583929ea280e091a945f0ced4ccba8`؛parent `1ceac26712873c03e60c69978ca3e9d6628305c9`. [النتائج](../../17-indexes/machine/manual/A04-R02-isolated-php.json) منrun_isolated_php_units.py A04 وPHP8.2.32. MakeOrderالأصليةكاملةمعCodeSendBuyerكتعريفclassفقط؛dispatchيلتقطنوعالمهمةولاينفذها. Order/OrderDetail/Deposit/auth/request/clockوقرّاء/كتّابالبياناتبدائلذاكرة؛harnessيستبدلincreaseCampaignSell/newTransaction/notifyToAllعندحدودالاستدعاءليعدالآثارويحقنفشلًا،فلاتحسبهتنفيذًاكاملًالهذهالتبعيات.

| العقد | الفعل الطبيعي أو invariant | نتيجة الوحدة |
|---|---|---|
| payByWallet/رصيدكافٍ |10−3=7؛paid1؛ledger1/notify1/dispatch2(card+tracking)| PASS |
| رصيدغيركافٍ | رفضبلاخصمأوتسليم | PASS |
| retryلنفسpaidorder | عدمخصم3ثانية | FAIL؛balance4بدل7 |
| فشلnotify | status=false | PASS |
| localatomicityمعفشلnotify | بقاءbalance10/paid0 | FAIL؛7/1ببديلالذاكرة |
| تكرارorderCompleteAction | ledgerمرةواحدة | FAIL؛مرتان |
| تكرارالكوبونلنفسالطلب | total_useمرةواحدة | FAIL؛مرتان |
| orderCreateAPI | user202/amount12/paid0/status0/API | PASS |
| orderCreateبدونقناة | auth101/WEB | PASS؛هذهdefaultوليستإثباتتسجيلAPIمنcontroller |
| detailsWEB |qtyمنserviceID77→4؛price12/discount2/parent55 | PASS |
| detailsAPI |qtyمنindex0→6 | PASS؛هويةربطcollectionفيcontrollerغيرمختبرة |

11حالة=7PASS_UNIT_PHP/4FAIL_UNIT_PHP،exit1. مساراتMakeOrder:orderCreate L23–37،details L40–65،completion L87–109،wallet L208–257؛سجلالأثرQ03/A02-P01/A03-CA09/A04-O01/O03. لااختبارملكيةHTTPأوتحققدفعأوإثباتذريّةقاعدةبيانات؛معاملةخارجيةأوmiddlewareقدتغيرالنتيجةالتكاملية،ولمتُشغل. كلأمثلةالمعرفاتوالرصيداصطناعية؛لاpayableحقيقي.

المتبقيالمحدد:Card/TopUp/Marketplacetransitionsوالفشل/الإلغاء/الاستردادمعledgerوالمخزون،guards/ownership،route:list/runtimecontainerوالواجهات. AppServiceProvider::boot L34–38يحاولDBوالإعدادات؛لمأشغلbootstrapببيئةالمستودعأوأقرأenv،ولميجهزمخططتطبيقاصطناعيمصرح؛وجودPHPوحدهلايبررتشغيلartisanبالتكوينالقائم. route:list NOT_RUN،لاادعاءتعذرهتقنيًاللأبد. إحالةحالاتrefund/DepositإلىدفعةA06المتسلسلةمعحفظروابطالطلب؛A04PARTIAL،لااكتماللكلمستهلكأوtransition.

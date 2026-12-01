# عقود API — T4
المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29 UTC | PARTIAL | قراءة ثابتة فقط.

## جرد routes/api.php
95 تعريفًا صريحًا؛ ليست نتيجة route:list ولا جرد AJAX/webhooks. لا إصدار رقمي في prefix. RouteServiceProvider:29–36 يحدد /api و60 طلبًا/دقيقة حسب المستخدم أو IP. Http/Kernel:48–53 يطبق throttle وbindings وتنقية المدخلات؛ middleware جلسة Sanctum معلق. العميل المحمول غير متحقق. أسماء المسارات غير مصرح بها في هذه التعريفات.

| ID | Method | URI | Handler | Gate | حالة العقد |
|---|---|---|---|---|---|
| T4-API-L33 | GET | /api/user | Closure | Sanctum  | PARTIAL (route only) |
| T4-API-L38 | GET | /api/register/form | AuthController::registerUserForm | public  | PARTIAL (route only) |
| T4-API-L39 | POST | /api/register | AuthController::registerUser | public  | PARTIAL (route only) |
| T4-API-L40 | POST | /api/login | AuthController::loginUser | public  | PARTIAL (route only) |
| T4-API-L41 | POST | /api/recovery-pass/get-email | AuthController::getEmailForRecoverPass | public  | PARTIAL (route only) |
| T4-API-L42 | POST | /api/recovery-pass/get-code | AuthController::getCodeForRecoverPass | public  | PARTIAL (route only) |
| T4-API-L43 | POST | /api/update-pass | AuthController::updatePass | public  | PARTIAL (route only) |
| T4-API-L45 | POST | /api/generate/authorization-token | AuthController::generateBearer | public  | PARTIAL (route only) |
| T4-API-L49 | GET | /api/language/{id?} | HomeController::language | public  | PARTIAL (route only) |
| T4-API-L50 | GET | /api/app/config | HomeController::appConfig | public  | PARTIAL ([handler reviewed](contracts/HOME.md)) |
| T4-API-L51 | GET | /api/get/gateways | HomeController::getGateways | public  | PARTIAL ([handler reviewed](contracts/HOME.md)) |
| T4-API-L52 | GET | /api/campaign | HomeController::campaign | public  | PARTIAL ([handler reviewed](contracts/HOME.md)) |
| T4-API-L58 | POST | /api/twoFA-Verify | VerificationController::twoFAverify | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L59 | POST | /api/mail-verify | VerificationController::mailVerify | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L60 | POST | /api/sms-verify | VerificationController::smsVerify | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L61 | GET | /api/resend-code | VerificationController::resendCode | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L67 | POST | /api/profile/kyc/submit | ProfileController::kycSubmit | Sanctum CheckStatusApi  | PARTIAL (route only) |
| T4-API-L68 | GET | /api/profile | ProfileController::profile | Sanctum CheckStatusApi  | PARTIAL (route only) |
| T4-API-L69 | DELETE | /api/account/delete | ProfileController::accountDelete | Sanctum CheckStatusApi  | PARTIAL (route only) |
| T4-API-L70 | POST | /api/firebase-token/save | ProfileController::firebaseTokenSave | Sanctum CheckStatusApi  | PARTIAL (route only) |
| T4-API-L76 | GET | /api/pusher/config | HomeController::pusherConfig | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L77 | GET | /api/dashboard | HomeController::dashboard | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L79 | GET | /api/transaction | HomeController::transaction | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L80 | GET | /api/transaction/search | HomeController::transactionSearch | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L82 | GET | /api/payment-log | HomeController::paymentHistory | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L83 | GET | /api/payment-log/search | HomeController::paymentHistorySearch | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L85 | GET | /api/payout-history | HomeController::payoutHistory | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L86 | GET | /api/payout-history/search | HomeController::payoutHistorySearch | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L88 | GET | /api/api-key | HomeController::apiKey | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L89 | POST | /api/api-key | HomeController::apiKeyUpdate | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L93 | POST | /api/profile/image/upload | ProfileController::profileImageUpload | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L94 | POST | /api/profile/information/update | ProfileController::profileInfoUpdate | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L95 | POST | /api/profile/password/update | ProfileController::profilePassUpdate | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L99 | GET | /api/2FA-security | TwoFASecurityController::twoFASecurity | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L100 | POST | /api/2FA-security/enable | TwoFASecurityController::twoFASecurityEnable | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L101 | POST | /api/2FA-security/disable | TwoFASecurityController::twoFASecurityDisable | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L105 | GET | /api/support-ticket/list | SupportTicketController::ticketList | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L106 | POST | /api/support-ticket/create | SupportTicketController::ticketCreate | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L107 | GET | /api/support-ticket/view/{id} | SupportTicketController::ticketView | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L108 | POST | /api/support-ticket/reply | SupportTicketController::ticketReply | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L112 | GET | /api/topUp/order | MyOrderController::topUpOrder | Sanctum CheckStatusApi apiKYC ModuleApi:top_up | PARTIAL (route only) |
| T4-API-L113 | GET | /api/card/order | MyOrderController::cardOrder | Sanctum CheckStatusApi apiKYC ModuleApi:card | PARTIAL (route only) |
| T4-API-L118 | GET | /api/id/purchases | MyOrderController::idPurchase | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L119 | GET | /api/my/order | MyOrderController::myOrder | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L123 | GET | /api/sell-post/category | SellPostController::sellPostCategory | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L124 | POST | /api/sell-post/create | SellPostController::sellPostCreate | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L125 | GET | /api/sell-post/list | SellPostController::sellPostList | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L126 | GET | /api/sell-post/edit | SellPostController::sellPostEdit | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L127 | POST | /api/sell-post/update | SellPostController::sellPostUpdate | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L128 | DELETE | /api/sell-post/delete | SellPostController::sellPostDelete | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L130 | GET | /api/offer/list | SellPostController::offerList | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L131 | POST | /api/offer/accept | SellPostController::offerAccept | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L132 | POST | /api/offer/reject | SellPostController::offerReject | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L133 | POST | /api/offer/remove | SellPostController::offerRemove | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L134 | GET | /api/offer/conversation | SellPostController::offerConversation | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L135 | POST | /api/offer/new-message | SellPostController::offerNewMessage | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L137 | POST | /api/offer/payment-lock | SellPostController::paymentLock | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L143 | GET | /api/payout | PayoutController::payout | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L144 | POST | /api/payout/get-bank/list | PayoutController::payoutGetBankList | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L145 | POST | /api/payout/get-bank/from | PayoutController::payoutGetBankFrom | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L146 | POST | /api/payout/paystack/submit | PayoutController::payoutPaystackSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L147 | POST | /api/payout/flutterwave/submit | PayoutController::payoutFlutterwaveSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L148 | POST | /api/payout/submit/confirm | PayoutController::payoutSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L152 | GET | /api/top-up/list | ShopController::topUpList | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L153 | GET | /api/top-up/details | ShopController::topUpDetails | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L154 | GET | /api/top-up/categories | ShopController::topUpCategories | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L156 | POST | /api/top-up/make-order | ShopController::topUpOrder | Sanctum CheckStatusApi apiKYC ModuleApi:top_up | PARTIAL (route only) |
| T4-API-L157 | POST | /api/top-up/make-payment | ShopController::topUpMakePayment | Sanctum CheckStatusApi apiKYC ModuleApi:top_up | PARTIAL (route only) |
| T4-API-L158 | POST | /api/card/make-order | ShopController::cardOrder | Sanctum CheckStatusApi apiKYC ModuleApi:card | PARTIAL (route only) |
| T4-API-L159 | POST | /api/card/make-payment | ShopController::cardMakePayment | Sanctum CheckStatusApi apiKYC ModuleApi:card | PARTIAL (route only) |
| T4-API-L160 | POST | /api/add-fund | ShopController::addFund | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L162 | POST | /api/wallet-payment | ShopController::walletPayment | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L163 | POST | /api/payment-done | ShopController::paymentDone | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L164 | POST | /api/card-payment | ShopController::cardPayment | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L165 | POST | /api/show-other-payment | ShopController::showOtherPayment | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L166 | POST | /api/manual-payment | ShopController::manualPaymentSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L170 | GET | /api/coupons | CouponController::coupons | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L171 | POST | /api/apply-coupon | CouponController::couponApply | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L176 | GET | /api/topup/services | TopUpController::topUpServices | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L177 | GET | /api/topup/review | TopUpController::topUpReview | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L178 | POST | /api/topup/review | TopUpController::topUpReviewPost | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L179 | GET | /api/get-topup/orders | TopUpController::getTopUpOrder | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L183 | GET | /api/get-card | CardController::getCard | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L184 | GET | /api/card/categories | CardController::cardCategories | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L185 | GET | /api/card/details | CardController::cardDetails | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L186 | GET | /api/card/services | CardController::cardServices | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L187 | GET | /api/card/review | CardController::cardReview | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L188 | POST | /api/card/review | CardController::cardReviewPost | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L192 | GET | /api/buy/id | BuyController::buyList | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L193 | GET | /api/buy/id/details | BuyController::buyIdDetails | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L194 | POST | /api/buy/id/make-payment | BuyController::buyIdMakePayment | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L195 | POST | /api/make/offer | BuyController::makeOffer | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL (route only) |
| T4-API-L199 | GET | /api/get-category | HomeController::getCategory | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L200 | GET | /api/get-campaign | HomeController::getCampaign | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |
| T4-API-L201 | POST | /api/make/payment | HomeController::makePayment | Sanctum CheckStatusApi apiKYC  | PARTIAL (route only) |

[مصدر المسارات](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L33) · [تسجيل المسارات](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Providers/RouteServiceProvider.php#L29) · [Kernel](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Kernel.php#L48)

## عقود التحقق (T4-API-L58..61)
جميعها auth:sanctum فقط على مستوى المسار؛ خارج CheckStatusApi وapiKYC لتسمح بإكمال التحقق. توقع Authorization Bearer لعميل token؛ إعداد guard الفعلي قيد الفحص. Accept: application/json مناسب؛ لا شرط صريح داخل handler. لا pagination. المستخدم من auth وليس من ID مرسل. ApiValidation:25–33 يعيد {status: failed/success, message: value}؛ الاستجابات الصريحة هنا HTTP 200 حتى أخطاء التحقق؛ أخطاء middleware منفصلة. message قد يكون collection/نصًا، لا schema ثابتًا. لا اختبار حي.

| ID | Input | Output / side effect | Source |
|---|---|---|---|
| T4-API-L58 | POST code مطلوب فقط، النوع غير مقيد | تحقق Google2FA من السر المخزن؛ نجاح يكتب two_fa_verify=1 ويحفظ User؛ خطأ validation/رمز/exception يعيد failed | [18–46](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Api/VerificationController.php#L18) |
| T4-API-L59 | POST code مطلوب فقط | checkValidCode؛ نجاح email_verification=1 ومسح verify_code وsent_at وحفظ؛ فشل أو exception يعيد failed | [48–75](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Api/VerificationController.php#L48) |
| T4-API-L60 | POST code مطلوب فقط | نفس helper؛ نجاح sms_verification=1 ومسح حقول الرمز وحفظ؛ فشل يعيد failed | [77–105](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Api/VerificationController.php#L77) |
| T4-API-L61 | GET query type=email أو mobile؛ لا validator صريح | يتحقق من مهلة إعادة الإرسال، يحدث الرمز/وقت الإرسال ويحفظ ثم Notify::verifyToMail/Sms بقالب VERIFICATION_CODE؛ النوع غير المعروف يعيد failed؛ لا catch محلي | [116–148](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Api/VerificationController.php#L116) |

مثال اصطناعي لرد ناجح: `{"status":"success","message":"Verified Successfully."}`. مثال فشل: `{"status":"failed","message":"Wrong Verification Code."}`. لا بيانات حقيقية. helper checkValidCode (107–114) يقارن الرمز والوقت؛ سياسة الصلاحية تحتاج مراجعة دفاعية. User::boot (50–56) يمسح userRecord cache عند الحفظ. تفاصيل Notify وعميل الهاتف غير مفحوصة؛ لا يعتبر هذا قبولًا شاملًا للعقود.

## عقود المصادقة — دفعة ثانية
[AUTH.md](contracts/AUTH.md) يوثق سبعة handlers T4-API-L38/39/40/41/42/43/45 مع الحقول والاستجابات والتبعيات. الحالة PARTIAL حتى ربط العميل والحماية العامة والاختبارات.

## عقود Home — دفعة ثالثة
[HOME.md](contracts/HOME.md#t4-api-l49--language) — T4-API-L49: قائمة اللغات وكتالوج الترجمة، عقد المدخلات والمخرجات والتبعيات. PARTIAL حتى ربط المستهلك والاختبارات.

[HOME.md](contracts/HOME.md) — T4-API-L50/L51/L52: إعدادات التطبيق وكتالوج بوابات الدفع والحملات؛ عقود مصدرية جزئية، لا اعتماد للعميل أو الاختبارات.

## CARDS-STOCK-02 — عقود دورة مخزون الأكواد
[التفاصيل](contracts/ADMIN-CARD-CODE-LIFECYCLE.md)
- T4-ADMIN-PORT-CODE-L127 | ANY /{admin_prefix}/card/service/code/store | store | web auth:admin/demo/permission:Card | PARTIAL, [source](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L107-L124).
- T4-ADMIN-PORT-CODE-L128 | POST /{admin_prefix}/card/service/code/multiple/status-change | multipleStatusChange | web auth:admin/demo/permission:Card | PARTIAL, [source](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L141-L159).
- T4-ADMIN-PORT-CODE-L129 | POST /{admin_prefix}/card/service/code/multiple-delete | multipleDelete | web auth:admin/demo/permission:Card | PARTIAL, [source](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L126-L139).
- T4-ADMIN-PORT-CODE-L131 | GET /{admin_prefix}/card/service/code/export | export | web auth:admin/demo/permission:Card | PARTIAL, [source](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L161-L172).
- T4-ADMIN-PORT-CODE-L132 | GET /{admin_prefix}/card/service/code/sample | sample | web auth:admin/demo/permission:Card | PARTIAL, [source](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L174-L181).
- T4-ADMIN-PORT-CODE-L133 | POST /{admin_prefix}/card/service/code/import | import | web auth:admin/demo/permission:Card | PARTIAL, [source](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L183-L201).

## A04-N01 — عقود بدء الطلب والدفع
T4-API-L156..L159: PARTIAL/SOURCE_ONLY؛ [المدخلات والمخرجات والحراس](../07-scenarios/business/order-creation-payment.md). utr في نجاح الإنشاء، id deposit أو رسالة wallet في نجاح الدفع؛ withErrors عند الرفض. HTTP status وأغلفة الاستجابة وعميل التطبيق غير متحققة.

## A04-N02 — تأكيد الدفع وعرض الطلبات
[عقود ApiPayment/MyOrder](../07-scenarios/business/order-payment-confirmation.md). L163–166 handlers عبر trait ApiPayment؛ L112–113 lists own/payment/type مع paginate؛ withSuccess/withErrors = status success/failed + message عبر ApiValidation. L162 walletPayment غير محسوم، تحقق بقية traits/inheritance. لا تأكيد تطبيق الهاتف أو HTTP حي. D06/A04-O06/O08.

## A04-N04 — عرض بوابات الدفع وwalletPayment
[قوالب الدفع WEB/mobile](../05-pages/payment-gateway-views.md)؛ ApiPayment::paymentView mapping يحتاج فحص view/redirect/native لكل adapter؛ L162 walletPayment: hierarchy المحلية + Laravel BaseController تثبت SOURCE_MISMATCH، dispatch حي NOT TESTED. لا عميل mobile مثبت.

## A05-N01 — API الوارد مقابل مزود الشحن
[تحليل المصدر](topup-provider-readiness.md). ShopController::topUpOrder/topUpMakePayment هما التسجيل الفعلي المقروء L156–157؛ Api/TopUpController::topUpOrder L178–244 بديل method بلا route ظاهر في مجموعة L175–180. getTopUpOrder L179 يعيد message.orders من الطلبات المدفوعة المحلية بلا pagination ظاهر؛ لا external status/ref. مفاتيح العميل ليست اعتماد مزود. A05-P03؛ لا route:list أو عميل حي.

## A05-N02 — حصر التسجيل
ملفات routes الثمانية مقروءة في [مسح N02](topup-provider-source-scan.md)، لا تعريف صريح لـApi/TopUpController::topUpOrder خارج ShopController المسجل ولا callback مزود شحن ظاهر. A05-P03 يبقى مشروطًا بفحص التسجيل الديناميكي وroute:list. [عقد مقترح](../16-proposals/multi-provider-topup-architecture.md) غير منفذ؛ لا إضافة endpoint وهمي.

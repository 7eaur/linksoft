# عقود API — T4
المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29 UTC | PARTIAL | قراءة ثابتة فقط.

## جرد routes/api.php
95 تعريفًا صريحًا؛ ليست نتيجة route:list ولا جرد AJAX/webhooks. لا إصدار رقمي في prefix. RouteServiceProvider:29–36 يحدد /api و60 طلبًا/دقيقة حسب المستخدم أو IP. Http/Kernel:48–53 يطبق throttle وbindings وتنقية المدخلات؛ middleware جلسة Sanctum معلق. العميل المحمول غير متحقق. أسماء المسارات غير مصرح بها في هذه التعريفات.

| ID | Method | URI | Handler | Gate | حالة العقد |
|---|---|---|---|---|---|
| T4-API-L33 | GET | /api/user | Closure | Sanctum  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L38 | GET | /api/register/form | AuthController::registerUserForm | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L39 | POST | /api/register | AuthController::registerUser | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L40 | POST | /api/login | AuthController::loginUser | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L41 | POST | /api/recovery-pass/get-email | AuthController::getEmailForRecoverPass | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L42 | POST | /api/recovery-pass/get-code | AuthController::getCodeForRecoverPass | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L43 | POST | /api/update-pass | AuthController::updatePass | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L45 | POST | /api/generate/authorization-token | AuthController::generateBearer | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L49 | GET | /api/language/{id?} | HomeController::language | public  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L50 | GET | /api/app/config | HomeController::appConfig | public  | PARTIAL ([handler reviewed](contracts/HOME.md)) |
| T4-API-L51 | GET | /api/get/gateways | HomeController::getGateways | public  | PARTIAL ([handler reviewed](contracts/HOME.md)) |
| T4-API-L52 | GET | /api/campaign | HomeController::campaign | public  | PARTIAL ([handler reviewed](contracts/HOME.md)) |
| T4-API-L58 | POST | /api/twoFA-Verify | VerificationController::twoFAverify | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L59 | POST | /api/mail-verify | VerificationController::mailVerify | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L60 | POST | /api/sms-verify | VerificationController::smsVerify | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L61 | GET | /api/resend-code | VerificationController::resendCode | Sanctum  | VERIFIED-SOURCE (handler) |
| T4-API-L67 | POST | /api/profile/kyc/submit | ProfileController::kycSubmit | Sanctum CheckStatusApi  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L68 | GET | /api/profile | ProfileController::profile | Sanctum CheckStatusApi  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L69 | DELETE | /api/account/delete | ProfileController::accountDelete | Sanctum CheckStatusApi  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L70 | POST | /api/firebase-token/save | ProfileController::firebaseTokenSave | Sanctum CheckStatusApi  | PARTIAL ([معالج البيانات](#a12-n01)) |
| T4-API-L76 | GET | /api/pusher/config | HomeController::pusherConfig | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L77 | GET | /api/dashboard | HomeController::dashboard | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L79 | GET | /api/transaction | HomeController::transaction | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L80 | GET | /api/transaction/search | HomeController::transactionSearch | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L82 | GET | /api/payment-log | HomeController::paymentHistory | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L83 | GET | /api/payment-log/search | HomeController::paymentHistorySearch | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L85 | GET | /api/payout-history | HomeController::payoutHistory | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L86 | GET | /api/payout-history/search | HomeController::payoutHistorySearch | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L88 | GET | /api/api-key | HomeController::apiKey | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L89 | POST | /api/api-key | HomeController::apiKeyUpdate | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L93 | POST | /api/profile/image/upload | ProfileController::profileImageUpload | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L94 | POST | /api/profile/information/update | ProfileController::profileInfoUpdate | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L95 | POST | /api/profile/password/update | ProfileController::profilePassUpdate | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L99 | GET | /api/2FA-security | TwoFASecurityController::twoFASecurity | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L100 | POST | /api/2FA-security/enable | TwoFASecurityController::twoFASecurityEnable | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L101 | POST | /api/2FA-security/disable | TwoFASecurityController::twoFASecurityDisable | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n06)) |
| T4-API-L105 | GET | /api/support-ticket/list | SupportTicketController::ticketList | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n01)) |
| T4-API-L106 | POST | /api/support-ticket/create | SupportTicketController::ticketCreate | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n01)) |
| T4-API-L107 | GET | /api/support-ticket/view/{id} | SupportTicketController::ticketView | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n01)) |
| T4-API-L108 | POST | /api/support-ticket/reply | SupportTicketController::ticketReply | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n01)) |
| T4-API-L112 | GET | /api/topUp/order | MyOrderController::topUpOrder | Sanctum CheckStatusApi apiKYC ModuleApi:top_up | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L113 | GET | /api/card/order | MyOrderController::cardOrder | Sanctum CheckStatusApi apiKYC ModuleApi:card | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L118 | GET | /api/id/purchases | MyOrderController::idPurchase | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L119 | GET | /api/my/order | MyOrderController::myOrder | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L123 | GET | /api/sell-post/category | SellPostController::sellPostCategory | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L124 | POST | /api/sell-post/create | SellPostController::sellPostCreate | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L125 | GET | /api/sell-post/list | SellPostController::sellPostList | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L126 | GET | /api/sell-post/edit | SellPostController::sellPostEdit | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L127 | POST | /api/sell-post/update | SellPostController::sellPostUpdate | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L128 | DELETE | /api/sell-post/delete | SellPostController::sellPostDelete | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L130 | GET | /api/offer/list | SellPostController::offerList | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n02)) |
| T4-API-L131 | POST | /api/offer/accept | SellPostController::offerAccept | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n02)) |
| T4-API-L132 | POST | /api/offer/reject | SellPostController::offerReject | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n02)) |
| T4-API-L133 | POST | /api/offer/remove | SellPostController::offerRemove | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n02)) |
| T4-API-L134 | GET | /api/offer/conversation | SellPostController::offerConversation | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n02)) |
| T4-API-L135 | POST | /api/offer/new-message | SellPostController::offerNewMessage | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n02)) |
| T4-API-L137 | POST | /api/offer/payment-lock | SellPostController::paymentLock | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n02)) |
| T4-API-L143 | GET | /api/payout | PayoutController::payout | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L144 | POST | /api/payout/get-bank/list | PayoutController::payoutGetBankList | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L145 | POST | /api/payout/get-bank/from | PayoutController::payoutGetBankFrom | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L146 | POST | /api/payout/paystack/submit | PayoutController::payoutPaystackSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L147 | POST | /api/payout/flutterwave/submit | PayoutController::payoutFlutterwaveSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L148 | POST | /api/payout/submit/confirm | PayoutController::payoutSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L152 | GET | /api/top-up/list | ShopController::topUpList | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L153 | GET | /api/top-up/details | ShopController::topUpDetails | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L154 | GET | /api/top-up/categories | ShopController::topUpCategories | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L156 | POST | /api/top-up/make-order | ShopController::topUpOrder | Sanctum CheckStatusApi apiKYC ModuleApi:top_up | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L157 | POST | /api/top-up/make-payment | ShopController::topUpMakePayment | Sanctum CheckStatusApi apiKYC ModuleApi:top_up | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L158 | POST | /api/card/make-order | ShopController::cardOrder | Sanctum CheckStatusApi apiKYC ModuleApi:card | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L159 | POST | /api/card/make-payment | ShopController::cardMakePayment | Sanctum CheckStatusApi apiKYC ModuleApi:card | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L160 | POST | /api/add-fund | ShopController::addFund | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n03)) |
| T4-API-L162 | POST | /api/wallet-payment | ShopController::walletPayment | Sanctum CheckStatusApi apiKYC  | PARTIAL (handler غير محسوم؛ A04-O09/A08-U06) |
| T4-API-L163 | POST | /api/payment-done | ShopController::paymentDone | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L164 | POST | /api/card-payment | ShopController::cardPayment | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L165 | POST | /api/show-other-payment | ShopController::showOtherPayment | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L166 | POST | /api/manual-payment | ShopController::manualPaymentSubmit | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n04)) |
| T4-API-L170 | GET | /api/coupons | CouponController::coupons | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L171 | POST | /api/apply-coupon | CouponController::couponApply | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L176 | GET | /api/topup/services | TopUpController::topUpServices | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L177 | GET | /api/topup/review | TopUpController::topUpReview | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L178 | POST | /api/topup/review | TopUpController::topUpReviewPost | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L179 | GET | /api/get-topup/orders | TopUpController::getTopUpOrder | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L183 | GET | /api/get-card | CardController::getCard | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L184 | GET | /api/card/categories | CardController::cardCategories | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L185 | GET | /api/card/details | CardController::cardDetails | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L186 | GET | /api/card/services | CardController::cardServices | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L187 | GET | /api/card/review | CardController::cardReview | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L188 | POST | /api/card/review | CardController::cardReviewPost | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L192 | GET | /api/buy/id | BuyController::buyList | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L193 | GET | /api/buy/id/details | BuyController::buyIdDetails | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L194 | POST | /api/buy/id/make-payment | BuyController::buyIdMakePayment | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L195 | POST | /api/make/offer | BuyController::makeOffer | Sanctum CheckStatusApi apiKYC ModuleApi:sell_post | PARTIAL ([معالج البيانات](#a12-n07)) |
| T4-API-L199 | GET | /api/get-category | HomeController::getCategory | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L200 | GET | /api/get-campaign | HomeController::getCampaign | Sanctum CheckStatusApi apiKYC  | PARTIAL ([معالج البيانات](#a12-n05)) |
| T4-API-L201 | POST | /api/make/payment | HomeController::makePayment | Sanctum CheckStatusApi apiKYC  | PARTIAL (handler غير محسوم؛ A04-O09/A08-U06) |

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

## A08-N07a — مصالحة التسجيل API على target

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `846bd233876a82644511e8b738aeef348943892b` | PARTIAL / STATIC_ONLY.

[api.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L33) blob `d44d30a3eb672049845477e43178b69050b04428` مطابق baseline حرفيًا، وكذلك [RouteServiceProvider](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/RouteServiceProvider.php#L27) و[Kernel](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Kernel.php#L48). 95/95 تعريفًا صريحًا طابقت هويات endpoint-01 بلا إضافة/حذف؛ 73 سجلًا نُقل من freshness غير CURRENT إلى CURRENT، لا يعني قبول العقد أو العميل. GET 46، POST 47، DELETE 2. لا version رقمي أو names ظاهرة. prefix /api مثبت مصدريًا؛ route:list NOT_RUN.

| مجموعات الحماية المصدرية | التعريفات |
|---|---:|
| api/auth:sanctum | 5 |
| api/public | 11 |
| api/auth:sanctum/CheckStatusApi | 4 |
| api/auth:sanctum/CheckStatusApi/apiKYC | 51 |
| api/auth:sanctum/CheckStatusApi/apiKYC/ModuleApi:top_up | 3 |
| api/auth:sanctum/CheckStatusApi/apiKYC/ModuleApi:card | 3 |
| api/auth:sanctum/CheckStatusApi/apiKYC/ModuleApi:sell_post | 18 |

- [provider](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/RouteServiceProvider.php#L27) معدل 60/minute بمفتاح user id أو IP؛ [Kernel](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Kernel.php#L48) throttle:api، SubstituteBindings وValidateRequestData؛ stateful Sanctum معلق، لا web session/CSRF group في هذا التسجيل. [ValidateRequestData](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/ValidateRequestData.php#L20) ينقي المدخلات غير الملفات مع استثناءات حقول المحتوى؛ لا ضمان أمني شامل. A05-M21/S08/S10.
- [CheckStatusApi](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckStatusApi.php#L22) يقرأ حالة الحساب وأعلام التحقق ويستدعي إشعارًا وحفظًا في بعض الفروع؛ يجب فصل قرار الوصول عن إعادة الإرسال، A07-S10. [apiKYC](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/apiKYC.php#L23) يقرأ Kyc/UserKyc، يغطي وجود الأنواع النشطة لكن قرار الاعتماد يحتاج مطابقة كل نوع مع السياسة؛ A07-S14. [CheckModuleApi](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckModuleApi.php#L22) يقرأ basicControl حسب وسيط الوحدة؛ 24 تعريفًا عليه بحسب السجل (راجع المقامات أعلاه)؛ لا افتراض أن flag واجهة يحمي بقية المسارات. A07-S21. لا تشغيل أو رموز أو بيانات حية.
- GET /api/user (L33) closure يعيد request->user مباشرة وليس envelope مثبتًا؛ راجع A07-S08 وحقول serialization في A12؛ لا بيانات شخصية. عقد المصادقة [AUTH](contracts/AUTH.md)، bootstrap/locale [HOME](contracts/HOME.md)، الطلبات A04/A06، ملكية الأدوار [PERMISSIONS](../11-security/PERMISSIONS.md). لا شاشة عميل مثبتة. لا إعادة كتابة العقود القديمة.
- مسح أسماء الدوال في 14 controller على target: 94 controller definitions، 6 بلا method محلي؛ 4 منها محلولة عبر [ApiPayment](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/ApiPayment.php#L77) L77/97/132/185 (L163–166)، 2 غير محلولة (L162 walletPayment معروف A04-O09؛ L201 HomeController::makePayment لا method محلي ولا في ApiValidation/Notify المقروءتين؛ مجرد import MakeOrder/PaymentValidationCheck ليس استخدام trait). [Controller](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Controller.php#L9) طبقة الميراث المحلية. لا ادعاء dispatch حي أو حسم framework ديناميكي. النتيجة 88 محلية +4 trait +2 UNRESOLVED +1 closure =95. U06/A04-O09.
- مقارنة بصمات ملفات Controllers/Api بين baseline/target: 13/14 متطابقة؛ CouponController تغير (`7bd00c24614ee0b78a00551f780b8c9004b90191`). [المعالج الحالي](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/CouponController.php#L17): coupons يقرأ قائمة نهاية غير منتهية/بلا نهاية، بينما couponApply يتحقق utr/couponCode وown/payment_status=0 وstatus/start/end/appliesTo/usage قبل discountFor وكتابة order.coupon_id/coupon_code/amount/discount؛ نجاح JSON envelope، الرفض withErrors؛ القائمة لا تعني أهلية التطبيق. راجع A03/المسار المالي وA10 لسياسة العرض والخصومات؛ لا اختبار أو تعديل مالي. تطابق بقية controllers لا يثبت تطابق جميع تبعياتهم.
- المستهلكون: عميل API غير مثبت، وظائف المصادقة وbootstrap والحساب والسجل والدعم والكتالوج والشراء والتسويات والمحادثة والقسائم حسب أسماء وعقود المسارات المقروءة. قوالب بوابات الدفع موثقة في A04؛ لا تسجيل PAGE/VIEW وهمي لكل JSON endpoint، ولا زيادة مقام UI. A12 يعيد مصالحة الحقول والأنواع والأغلفة ونسخة العميل عند توفرها؛ A08-N07b للتسجيل الديناميكي وweb/module.

## A12-N01

2026-12-09 UTC | المالك ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. تدقيق أجسام خمسة معالجات قائمة. نطاق API Sanctum وCheckStatusApi، وتضاف apiKYC للتذاكر. كل الاستدعاءات أدناه معرفة تحت /api عبر RouteServiceProvider؛ إصدار العميل الفعلي غير مثبت. [تعريفات المسارات](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L54-L109)

| الهوية | المدخلات وسلوك الحفظ | خرج المعالج وحدوده |
|---|---|---|
| T4-API-L105 | قائمة مالك الجلسة، صفحة paginator، الحجم من basicControl.paginate | message يعيد paginator يحوي ticket وsubject وstatus المعربة وlastReply؛ حالة غياب جلسة أو exception تعود بغلاف failed داخل المعالج. |
| T4-API-L106 | subject مطلوب حتى 100، message مطلوب، attachments اختيارية. ينشئ تذكرة 0 ورسالة ومرفقات ويطلب إشعار الإدارة | message نص نجاح أو خطأ. الفشل الجزئي وصحة validator للمرفقات ضمن S31 وA11-T04 لطباعة الاسم. |
| T4-API-L107 | قيمة المسار تمثل رقم التذكرة المعروض. يقرأ المحادثة، بينما lastReply النسبي يظهر في القائمة | message كائن id/page_title/userImage/userUsername/status وmessages عند وجودها؛ حقول الرسالة من النموذج مع adminImage وattachments. الملكية والتسلسل وحصر الإسقاط موثقة في S30 وA11-T01. |
| T4-API-L108 | replayTicket يحدد الرد أو الإغلاق وid مفتاح داخلي. الرد يكتب رسالة ومرفقات وحالة 2، والإغلاق يكتب حالة 3، وكلاهما يحدّث last_reply | message نص. التحقق من message في فرع وجود المرفقات، وبعض أخطاء التحقق أو عدم العثور في الإغلاق خارج catch المحلي. |
| T4-API-L70 | fcm_token مطلوب باختبار truthy محلي. firstOrCreate يبحث بالرمز أولًا ويكتب نوع User ومعرف الجلسة في فرع الإنشاء | status/message مع نص حفظ، أو failed عند غياب القيمة أو catch. نجاح طلب لرمز مسجل سابقًا لا يثبت نقل ملكيته أو إبطال تسجيله القديم. S34/S19. |

المسارات الخمسة PARTIAL. أغلفة المعالج `status: success/failed` و`message`، وresponse()->json بلا رمز صريح في الفروع المغلفة. رموز HTTP التي تسبق المعالج أو تأتي من التحقق والاستثناءات غير المغلفة تحتاج fixtures لحراس Sanctum وCheckStatusApi وapiKYC. اعتمد التحقق من تسلسل الرسائل على سياسات الإسقاط واللغة والخصوصية، ومن التسجيل على تبديل حساب اصطناعي بنفس الجهاز. لا عميل تطبيق مثبت لهذا النطاق. [ApiValidation L25–32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/ApiValidation.php#L25-L32) · [التذاكر L19–257](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/SupportTicketController.php#L19-L257) · [الأجهزة L244–265](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/ProfileController.php#L244-L265) · [DDL](../03-database/TABLES.md)

## A12-N02

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. سبعة معالجات داخل Sanctum/CheckStatusApi/apiKYC/ModuleApi:sell_post. الأغلفة المصدرية status/message، وبعض أخطاء findOrFail تصل لإدارة الاستثناءات. [المسارات L116–138](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L116-L138)

| تعريف | المدخلات والأثر | الاستجابة وحدود التحقق |
|---|---|---|
| T4-API-L130 | مرشحات datetrx/postId/remark/sortBy والصفحة، حقول العرض + عرض التصنيف والعلاقات المرتبطة بالمستخدم والإعلان. | sellPostAll للإعلانات النشطة للمالك وsellPostOffer paginator مع status نصية. نطاق العضوية وتداخل الفلاتر ضمن S25؛ فرع processing يقارن تاريخ القفل فيما يعرض المحوّل انتهاءه بدقة الوقت. A12-M01. |
| T4-API-L131 | offer_id وdescription مطلوبان؛ القبول يكتب UUID وحالة 1 ووقت المحاولة ورسالة أولى ضمن المعاملة ثم ينادي الإشعار. | نص قبول أو فشل. بعض فروع الخروج المبكر تقع بعد بدء المعاملة وقبل الإنهاء المحلي، ولا يظهر شرط ملكية الكاتب في جلبه لهذا المعالج. S25؛ تحقق من الذرّية وحدود المعاملة. |
| T4-API-L132/L133 | offer_id مطلوب. الرفض يكتب 2 ويرسل إشعارًا، والإزالة تحذف العرض. | أغلفة نجاح/فشل؛ تضييق القراءة والكتابة بحسب الطرف وقرار حذف المحادثة بعد العرض المفتوح يحتاج تحقق S25/S32. |
| T4-API-L134 | uuid مطلوب. التاريخ يقرأ الرسائل المرتبطة بالإعلان والعرض، ويطبق المعالج عضوية طرفي العرض قبل رد النجاح. صفحة Web تقيد العضوية قبل قراءة الرسائل. | loginUserId/isAuthor/offerRequest/siteNotifications؛ إسقاط الإعلان وبيانات المرسل يحتاج مراجعة حقول لازمة فقط. S25/S32. |
| T4-API-L135 | offer_id وsell_post_id وmessage مطلوبة. يطابق المعالج العرض بإعلانه ويحفظ الرسالة باسم المرسل ثم يطلب بثًا وإشعارات للطرفين. | نص الإرسال؛ التحقق من عضوية الكاتب وحالة المحادثة وتقليل بيانات الحدث ضمن S32/S35. |
| T4-API-L137 | offer_id رقمي وamount رقمي لا يقل عن 1، ويتحقق المعالج من صاحب العرض في جهة الإعلان ومن سبق القفل أو وجود مرجع دفع. | يكتب مبلغ العرض ثم حالة قفل الإعلان ووقته والمشتري والمرجع بإجرائين، ثم الإشعار؛ اختبارات الفشل الجزئي والتزامن والتسوية تبقى في A06-F05. |

[معالجات API L624–1034](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/SellPostController.php#L624-L1034) · [Web L892–955](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/SellPostController.php#L892-L955) · [واجهة العروض](../05-pages/customer-marketplace-offers-ui-map.md) · [واجهة المحادثة](../05-pages/customer-marketplace-chat-ui-map.md). العميل المحمول واختبارات HTTP/DB والواجهات والبث والدفع غير متحققة.

## A12-N03

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. مصالحة 13 معالج API تحت Sanctum وCheckStatusApi وapiKYC، مع قيد ModuleApi المناسب لمسارات Card/TopUp. صفحات القوائم تستعمل basicControl.paginate وترد عبر status/message. أخطاء الحارس والتحقق خارج الأغلفة تحتاج HTTP معزول. [المسارات L73–160](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L73-L160)

| API rows | القراءة أو الكتابة | الخرج والفروق |
|---|---|---|
| L79/80 | سجل Transaction لمالك الجلسة. البحث transaction_id/remark/datetrx يرشّح trx_id/remarks/created_at. | paginator لمرجع الحركة والاتجاه والتصنيف والمبلغ والعملة الحالية والوقت. A06-F03/F07/F18. |
| L82/83 | Deposit لمالك الجلسة مع استبعاد status=0؛ البحث name/date_time/status. | paginator لاسم البوابة وصورتها والمرجع والمبلغ والحالة والوقت. اسم البوابة يعالج غياب العلاقة، وقراءة حقول الصورة تعتمد على وجودها. |
| L85/86 | Payout لمالك الجلسة مع استبعاد status=0؛ البحث name/date_time/status. | paginator لصورة الطريقة واسمها والمبالغ والعملات والحالة والتغذية الإدارية ومعلومات الدفع المتغيرة. list/search يعكسان gateway/gatewayImage؛ A06-F14. |
| L112/113 | طلبات TopUp/Card المدفوعة لمالك الجلسة عبر own/payment/type؛ datetrx وtransaction_id. | paginator لمرجع utr والسعر والحالة والتفاصيل ومعلومات الطلب. فلتر transaction_id يقرأ orders.transaction الغائب من dump المقروء؛ A04-O08. حدود تسليم البطاقة وفقد علاقة الخدمة ضمن A04/A07. |
| L156/158 | إنشاء TopUp عبر topUpId/serviceId وحقول الخدمة، وCard عبر serviceIds/quantity للخدمات النشطة. يكتب orders/order_details. | message يحمل utr. إنشاء TopUp عبر API يرث WEB من وسيط MakeOrder الافتراضي، وإنشاء Card يصرّح API. A12-M02. |
| L157/159 | يجلب الطلب حسب utr ثم يطلب الإتمام بالمحفظة أو ينشئ Deposit مرتبطًا بالطلب. TopUp يقرأ supported_currency؛ Card يتحقق من selectedCurrency ويقرأ supported_currency. | message يحوي id للإيداع أو نتيجة الطلب. قيد مالك الطلب يحتاج تطبيقًا على مستوى الكائن في المعالجات المقروءة A04/A07، وعقد حقول العملة A04-O04. |
| L160 | amount/gateway/selectedCurrency ثم تحقق مبلغ وطريقة، ويكتب Deposit بانتظار الدفع. | message يحوي trxId وبيانات التحقق المستخدمة في العرض. A06-F01 لمصالحة charge_base_currency مقابل dump وفرق الرسوم. |

[سجل المال L74–375](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/HomeController.php#L74-L375) · [سجل الطلبات L17–187](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/MyOrderController.php#L17-L187) · [كتابة الطلب والدفع L229–442](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/ShopController.php#L229-L442) · [تمويل المحفظة L33–73](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/ShopController.php#L33-L73) · [المخطط](../03-database/TABLES.md#a12-n03--طلبات-الشراء-والدفتر-المالي). walletPayment يبقى handler محليًا غير محسوم A04-O09؛ معالجات تنفيذ مزود الدفع والسحب تؤخذ في حزمة العقود المتبقية. عميل الهاتف وDB/HTTP NOT_RUN.

## A12-N04

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. مصالحة 12 معالجًا في تعريفات API قائمة، مع بقاء walletPayment دون حل محلي. رأس التطبيق المرصود `55e286591ac09b60129153c364212d4d5f1067aa` لا يغير الملفات المقروءة. المسارات ضمن Sanctum/CheckStatusApi/apiKYC؛ تضاف ModuleApi:sell_post لمشتريات السوق. [المسارات](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L116-L166)

| API rows | المدخل والأثر | الخرج والحدود |
|---|---|---|
| L118/L119 | transaction_id وdatetrx مرشحان اختياريان. كلا المسارين يقرأ SellPostPayment المدفوع لصاحب الجلسة، مع الإعلان وعلاقة التصنيف. | paginator عبر status/message. idPurchase يعرض مرجع السجل وسعر الشراء والخصم ومعلومات التسليم من الإعلان الحالي. myOrder يعرض حالة الإعلان وقيمة العرض وحقول التسليم والمواصفات. قيمة العرض تقرأ حقلاً غائبًا من dump، وشرط الحالة العام يحجب فرعي 2 و3. A12-M03. |
| L143 | قائمة طرق السحب الفعالة مع حل رابط الشعار. | message.gateways يحوي إسقاط النموذج كما هو في المعالج. A06-F09 للحقول المسموح إرجاعها. |
| L144/L145 | L144 يأخذ currencyCode لإرجاع بنوك Paystack. L145 يأخذ bankName لاختيار بيانات banks ثم جلب البنوك عند إعداد API. | L144 يغلف جواب الموصل، وL145 يعيد bank/input_form. يلزم عقد ثابت للقيمة غير المعروفة والموصل الغائب وعدم كفاية إعدادات البنك. |
| L146/L147 | gateway/currency/amount ثم تحقق يوم السحب والمبلغ والرصيد ومدخلات الطريقة. يسجلان payout أوليًا ثم ينتقلان إلى 1 ويحاولان خصم الرصيد وتسجيل حركة. | نص انتظار التأكيد. Paystack يحفظ صفًا أوليًا قبل التحقق من الحقول الديناميكية، وترتيب المعاملات في قيد Flutterwave يختلف عن توقيع BasicService. A12-M04 وA06-F08. |
| L148 | gateway/currency_code/amount ثم نموذج الطريقة ومرفقات عند الحاجة. يسجل payout أوليًا ويجهز حالة 1، ثم يخصم الرصيد ويسجل حركة ويرسل إشعارًا قبل الحفظ النهائي. | نص انتظار التأكيد أو خطأ. لا معاملة ذرية جامعة ظاهرة في هذا المعالج؛ يلزم اختبار الفشل بعد كل أثر واستعادة الرصيد. |
| L163 | معرف محاولة الدفع، ثم يفوض تغيير الحالة إلى BasicService. | يعيد غلاف نجاح بعد رجوع الدالة، مع أن الدالة لا تعيد حالة إتمام وقد تلتقط الاستثناء داخليًا. التمويل والطلب لهما فرعان مثبتان، وتسوية سوق الحسابات تحتاج مصالحة A06-F11. يظل فصل إثبات التحصيل وتفويض المالك عن مدخل العميل ضمن S23. |
| L164 | معرف المحاولة وحقول البطاقة المطلوبة؛ يفوض إلى mobileIpn لموصل الطريقة إن كان موجودًا. | غلاف نجاح عند ناتج الموصل success، وأخطاء عند غياب السجل أو الميثود أو عدم نجاح الجواب. تحقق من أقل قدر من البيانات وحفظها وإخفائها من السجلات، وملكية المحاولة قبل طلب المزود. |
| L165 | معرف المحاولة، ويعيد message.url لعرض الدفع. العرض مرتبط بتعريف Web مستقل يستدعي prepareData. | قد يعيد مسار العرض redirect أو قالب mobile-payment أو خطأ. عقد أهلية العرض والملكية وفشل الموصل ضمن S23، ويحتاج معاينة القالب دون نقل حي. |
| L166 | معرف المحاولة ثم حقول طريقة الدفع اليدوي حسب parameters، بما فيها الملفات عند طلبها. | يحفظ information وحالة 2 ويعيد ضبط created_at، ثم ينادي إشعار الإدارة. يلزم اختبار نطاق الحقول والتحقق قبل الكتابة وعزل التخزين وفشل الإشعار. |

[مشتريات السوق L189–282](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/MyOrderController.php#L189-L282) · [السحب L27–518](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/PayoutController.php#L27-L518) · [ApiPayment L77–284](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/ApiPayment.php#L77-L284) · [خدمة الإتمام L29–65](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/BasicService.php#L29-L65) · [مخطط الطلبات والدفتر](../03-database/TABLES.md#a12-n03--طلبات-الشراء-والدفتر-المالي)

L162 يبقى PARTIAL مع handler غير محسوم A04-O09. HTTP/DB/Storage/queue/providers واستهلاك تطبيق الهاتف NOT_RUN؛ حالات الملكية وإثبات التحصيل وتكرار المسار واختبارات الواجهة تبقى من أدلة A04/A06/A07/A08 القائمة.

## A12-N05

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. وثّقت 18 معالجًا معرفًا. /api/campaign خارج مجموعة Sanctum، وبقية التعريفات هنا ضمن Sanctum/CheckStatusApi/apiKYC دون ModuleApi محلي على سطورها. مخرجات المعالجات عادة status/message؛ TopUpDetails يضيف 404/500 في فروع الاستثناء. [الحملة العامة](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L48-L53) · [المسارات المحمية](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L151-L200)

| API rows | المدخلات والمخرجات | حدود العقد |
|---|---|---|
| L152–154 | قائمة TopUp تستخدم مرشحات category_id/sortByCategory/search/sort_by/offered عند تحقق فروعها، وتعيد items وبيانات الصفحات. التفاصيل تطلب slug وتعيد topUp/activeServices وreviewStatic وgateways النشطة. قائمة الفئات تقيد type=top_up والحالة. | قائمة API تقرأ services كاملة، ويقع الفرز والعروض داخل شرط تفعيل مرشحات أخرى. حجم الصفحة يأتي من استدعاء config بحقل paginate ثم fallback. A03-W08 يحتاج اختبار حضور كل مرشح منفردًا. |
| L183–186 | Card list يقرأ category_id وsort_by ويعيد cards دون paginator. الفئات تقيد card. التفاصيل تقرأ card_id رقميًا وتعيد المنتج والخدمات والأسعار وملخص التقييم والبوابات؛ قائمة الخدمات تقرأ card_id اختياريًا. | التفاصيل تحمل services دون قيد نشط أو ترتيب activeServices. قائمة الخدمات تقيد حالة الخدمة دون قيد ظاهر لحالة الأب. قارئ تفاصيل الشحن يستخدم activeServices. A12-M05. إسقاط البوابة يحتاج مراجعة حقول عامة. |
| L176–178/L187–188 | top_up_id/card_id لمراجعات نشطة مع بيانات المستخدم المختارة وpagination. كتابة TopUp تقرأ topUpId وCard تقرأ card_id مع rating رقمي 1–5 وcomment حتى 200. | هوية المستخدم من مساعد ApiValidation داخل المسار المصادق. الكاتب يتحقق من سجل طلب مدفوع ويحدث التقييم بالمنتج/النوع/المستخدم. تحقق ربط أهلية الشراء بالمنتج من A07/A05-M54. TopUp يطلق مهمة إعادة التجميع، وCard ينادي إشعار الإدارة دون المهمة نفسها في جسمه. S03/Q02. |
| L179 | getTopUpOrder يحل هوية المستخدم ويقرأ طلباته المدفوعة من نوع TopUp وتفاصيلها. | message.orders مجموعة كاملة بلا pagination مع utr ومعلومات الطلب وتفاصيل الخدمة والمنتج. خصوصية حقول الطلب ومقارنة شكلها مع L112 تحتاج تحقق. |
| L170/171 | قائمة القسائم ترشح end_date فقط. التطبيق يتحقق من utr/couponCode، ويقرأ الطلب غير المدفوع للمالك، ويفحص الحالة والوقت والنطاق والسقف قبل حفظ سعر الطلب والخصم. | القائمة قد تعرض قسيمة موقوفة أو مستقبلية، وموعد الحد بين القائمة والتطبيق مختلف. A12-M06. التطبيق يعيد discount/amount/total_amount. |
| L52/L199/L200 | campaign العامة تعيد الحملة وخدمات TopUp النشطة المعلّمة، وgetCampaign تعيد مجموعتي Card/TopUp، وgetCategory تعيد التصنيفات النشطة بالترتيب. | حالة الحملة والقيد الزمني مستمدان من عقد دورة الحملة والـworker. الخروج يتأثر بالخدمات المخزنة والعلاقات، واختبار تعطل التحديث والحذف مع A03/A13. |

[معالجات Card](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/CardController.php#L24-L228) · [معالجات TopUp](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/TopUpController.php#L67-L287) · [Shop L75–227](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/ShopController.php#L75-L227) · [Coupon L18–94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/CouponController.php#L18-L94) · [المخطط](../03-database/TABLES.md#a12-n05--مطابقة-الكتالوج-والمخزون). عميل الهاتف وHTTP/DB والـworker وواجهات العرض NOT_RUN.

## A12-N06

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. عقود الهوية والملف الشخصي. [مصدر المسارات L33–101](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L33-L101)

| التعريفات | المدخل والتحقق | المخرجات والتأثير |
|---|---|---|
| L33 | Sanctum | يرجع نموذج مستخدم الطلب مباشرة. يجب التحقق من إسقاط الاستجابة بأقل الحقول اللازمة، مع S19 وسياسة بيانات الهوية. |
| L38–45 | التسجيل والدخول والاستعادة وإصدار Bearer كما في عقد AUTH. | التسجيل/الدخول يعيدان token منفصلًا عن message؛ إصدار Bearer يعيد bearer_token، ويرفض اعتمادًا غير صالح بـ401. التحقق من الحساب ودورة حياة الرمز والاستعادة عبر S08/S10/S11/S19. [عقد AUTH](contracts/AUTH.md) |
| L49 | id اختياري؛ عند توفيره يبحث عن لغة مفعلة. | قائمة لغات أو كائن قاموس مختار عبر LocalizationService. الفشل ضمن غلاف status/message. |
| L58–61 | Sanctum فقط لتتمكن الجلسة من استكمال التحقق. | عقود الرمز/العامل الثاني وإعادة الإرسال أعلاه. لا تشغيل أو إثبات إرسال. |
| L67–69 | KYC يقرأ id لنوع نشط ثم قواعد الحقول الديناميكية. الملف يقرأ صاحب الجلسة. الحذف ينطلق من المستخدم المصادق. | KYC يحدّث طلبًا معلقًا أو ينشئ طلبًا جديدًا؛ الملف يعيد معلومات الملف واللغة وأنواع KYC وحالاتها؛ الحذف يرسل job ثم forceDelete في المعالج. S13–S16/S20 وQ04. |
| L76/77 | إعدادات إشعار ولوحة مستخدم مصادق. | إعداد قنوات العميل ومؤشرات الطلبات والرصيد والسوق والدعم. راجع تطابق هوية قناة المحادثة مع حدث البث، ونطاق تجميع upcoming ضمن S35/F06. |
| L88/89 | مفاتيح المستخدم المصادق. GET يُنشئ عند الغياب، وPOST يدور الاعتماد. | GET يعيد القيم المقروءة أولًا، وPOST يعيد رسالة نجاح. إبطال الرموز المشتقة وآثار التدوير والتسلسل ضمن S19. |
| L93–95 | image، أو firstname/lastname/address وحقول اللغة والاسم والمنطقة الزمنية، أو current_password وكلمة مرور مؤكدة. | كتابة الملف أو البيانات أو كلمة المرور؛ تحقّق من حفظ الحقول الاختيارية، اتساق قواعد التعقيد، MIME/الحجم، والاستجابة عند فشل التخزين. |
| L99–101 | عرض إعداد العامل الثاني، تفعيل بالرمز، وتعطيل بكلمة المرور. | يعرض بيانات الإعداد وQR ضمن نطاق الحساب ويهيئ السر عند غيابه، ويكتب حالة العامل الثاني. تبقى سياسة إعادة التحقق والإبطال وعزل الأسرار ضمن A07. |

العقود المقروءة تعتمد على users وpersonal_access_tokens وkycs وuser_kycs وlanguages. إصدار الرموز يعتمد على Sanctum؛ استعادة API الحالية تتعامل مع حقول User، ومسار Web broker له عقد منفصل. التسجيل يبحث عن sponsor داخل نطاق مشروط لكنه لا يحفظه في user create المقروء؛ عقد الإحالة يبقى UNKNOWN كما في A10. [Auth](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/AuthController.php#L24-L264) · [Profile](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/ProfileController.php#L25-L241) · [TwoFA](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/TwoFASecurityController.php#L18-L88) · [الصلاحيات](../11-security/PERMISSIONS.md)

## A12-N07

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. عقود إنشاء الإعلان وشرائه وإرسال العرض. حالة المصادقة والقيود المحددة في صفوف المسارات، وstatus/message غلاف مشترك. [المسارات](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L116-L195)

| التعريفات | المدخلات والقراءة | الخرج والكتابة |
|---|---|---|
| L123 | category_id اختياري؛ تصنيفات نشطة مع التفاصيل. | category عند تحديده أو مجموعة فئات؛ غلاف failure للسجل المفقود. |
| L124 | category وprice رقمي موجب وtitle/comments/image وحقول ديناميكية من التصنيف. | ينشئ إعلانًا لمالك الجلسة بمواصفاته وملفاته. توثّق A07-S24 وA05-M56 فشل التخزين والقيود. |
| L125/L126 | قائمة المالك مع title/datetrx والصفحة؛ تعديل بالمعرف ضمن المالك للقراءة. | القائمة paginator، ونموذج التعديل يعيد الإعلان وتعريفات حقول التصنيف لاستعادة المدخلات. راجع حصر حقول التسليم. |
| L127/L128 | المعرف وحقول التحرير في الأول، والمعرف في الحذف. | تحديث الإعلان والمرفقات وسجل النشاط، أو حذف الإعلان وصوره. افحص تفويض صاحب الكائن وحالة العرض/الدفع قبل الكتابة، وفشل التخزين والاحتفاظ بالسجلات التابعة. A07-S24. |
| L192/L193 | قائمة سوق مع الفئة والبحث ونطاق السعر والفرز، وتفاصيل إعلان نشط حسب المعرف مع أفضل العروض والبوابات. | paginator مع الفئات وحدود السعر أو عقد التفاصيل وحالة الشراء وسعر العرض. تقليل بيانات الإعلان إلى الحقول العامة وسياسة حالة الإعلان والعلاقة ضمن A07-S24/S25. |
| L194 | sellPostId وgateway/selectedCurrency الاختياريان. | يكتب SellPostPayment؛ المحفظة تؤثر في الرصيد والإعلان والعروض والدفتر، والوسيلة الخارجية تهيئ Deposit وتعيد trxId. مصالحة A12-M07 وA06-F05/F11. |
| L195 | sell_post_id وamount وdescription وفق حالة المعروض وإتاحة الشراء. | ينشئ عرضًا أو يعيد تقديمه ويرسل الإشعار. حدود التأثير والملكية وتواريخ القفل والردود ضمن S25 وA12-N02. |

السحب من المحفظة عند مساواة الرصيد للمبلغ وقيد المعاملة يحتاج اختبار قبول موحد. فصل عرض بيانات الإعلان قبل الشراء عن التسليم بعد تحقق الدفع ضمن الضوابط القائمة. [SellPostController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/SellPostController.php#L27) · [BuyController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/BuyController.php#L27-L352) · [المخطط](../03-database/TABLES.md#a12-n02--مطابقة-مخطط-السوق)

### مصالحة A12 للنطاق المصدرّي

جدول L33–201 يضم 95 تعريفًا، 93 موثقة عبر هذا المرجع وعقوده المرتبطة، وتعريفان غير محسومين هما L162 وL201. [تسليم A12](../14-audit/A12-HANDOFF.md)

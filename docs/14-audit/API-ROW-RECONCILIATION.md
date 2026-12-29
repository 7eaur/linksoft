# T5-AUDIT-API-ROWS — مطابقة مصدرية فردية

المالك T5 | baseline d166a513988abce8b705de057665f63a3fe04e70 | source project/project/routes/api.php | blob d44d30a3eb672049845477e43178b69050b04428 | HEAD المراجع c44d60c90b9aa58ebac1ba0636fb387298a0704d | 2026-11-30T02:19:06.857Z | VERIFIED-SOURCE (مطابقة الصفوف فقط).

## المنهج والنتيجة
95 تعريفًا مصدريًا، 95 صف API، 95 مطابقًا في ID/line/owner/baseline/evidence، 0 مفقود، 0 غير مطابق، 0 سطر manifest مكرر، 0 مفتاح method+URI محلي مكرر، 0 controller غير محدد بعد التصحيح. 95 صفًا دون dependency_ids. 95 PARTIAL.

قراءة الملف الفعلي كاملة؛ تحليل CSV باقتباساته؛ مطابقة رقم السطر وID والدليل وSHA والمالك والنوع، استخراج method/URI/controller/handler من صيغة التسجيل الصريحة ومجموعة controller وفق المسافة البادئة. لا route:list أو تنفيذ HTTP. مجموعات middleware وصحة تنفيذ handlers والمستهلكين ليست مثبتة بهذا الفحص. المصدر [api.php](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php) و[manifest T4](https://github.com/7eaur/linksoft/blob/c44d60c90b9aa58ebac1ba0636fb387298a0704d/docs/17-indexes/manifest-T4.csv).

## الفجوات والتداخلات
- T5-G004: 95 من 95 صفًا بلا dependency_ids؛ مطلوب ربط IDs المستهلكين والكيانات والمكونات وjobs حيث يثبت، لا استنتاج أن المستهلك غير موجود.
- T5-G004/T5-G005: اختلاف وجود ModuleApi موضعيًا بين مسارات قراءة الكتالوج ومسارات الطلب؛ يلزم T4/T2 التحقق من الحراسة داخل handlers ومن قواعد إتاحة الوحدة، لا يصنف كخلل أمني مؤكد. تشمل المراجعة ShopController وCardController وTopUpController.
- تقاطع وظيفي: مسارات TopUp/Card في ShopController مع مسارات العرض والمراجعة في TopUpController/CardController ومع MyOrderController. يجب تعريف عقود منفصلة وتحديد من يقرأ/ينشئ الطلب ومن يغير حالته؛ لا نفترض ازدواجية تنفيذ أو تعارض URI. مسارات payment في ShopController وHomeController تستلزم مطابقة الحالة والملكية وعدم التكرار.
- حدود الوثائق: docs/10-integrations/API-CONTRACTS.md: 84؛ docs/10-integrations/contracts/AUTH.md: 7؛ docs/10-integrations/contracts/HOME.md: 4. وجود doc_path لا يثبت اكتمال المحتوى.
- مخالفات المطابقة: {"missing":[],"mismatch":[],"duplicates":[],"routeDup":[],"unknownController":[]}.

## جدول المطابقة (المصدر الثابت)
| ID | L | Method | URI محلي | Controller::handler | Manifest |
|---|---:|---|---|---|---|
| T4-API-L33 | [33](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L33) | GET | `user` | closure::closure | PARTIAL |
| T4-API-L38 | [38](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L38) | GET | `register/form` | AuthController::registerUserForm | PARTIAL |
| T4-API-L39 | [39](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L39) | POST | `register` | AuthController::registerUser | PARTIAL |
| T4-API-L40 | [40](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L40) | POST | `login` | AuthController::loginUser | PARTIAL |
| T4-API-L41 | [41](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L41) | POST | `recovery-pass/get-email` | AuthController::getEmailForRecoverPass | PARTIAL |
| T4-API-L42 | [42](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L42) | POST | `recovery-pass/get-code` | AuthController::getCodeForRecoverPass | PARTIAL |
| T4-API-L43 | [43](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L43) | POST | `update-pass` | AuthController::updatePass | PARTIAL |
| T4-API-L45 | [45](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L45) | POST | `generate/authorization-token` | AuthController::generateBearer | PARTIAL |
| T4-API-L49 | [49](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L49) | GET | `language/{id?}` | HomeController::language | PARTIAL |
| T4-API-L50 | [50](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L50) | GET | `app/config` | HomeController::appConfig | PARTIAL |
| T4-API-L51 | [51](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L51) | GET | `get/gateways` | HomeController::getGateways | PARTIAL |
| T4-API-L52 | [52](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L52) | GET | `campaign` | HomeController::campaign | PARTIAL |
| T4-API-L58 | [58](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L58) | POST | `twoFA-Verify` | VerificationController::twoFAverify | PARTIAL |
| T4-API-L59 | [59](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L59) | POST | `mail-verify` | VerificationController::mailVerify | PARTIAL |
| T4-API-L60 | [60](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L60) | POST | `sms-verify` | VerificationController::smsVerify | PARTIAL |
| T4-API-L61 | [61](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L61) | GET | `resend-code` | VerificationController::resendCode | PARTIAL |
| T4-API-L67 | [67](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L67) | POST | `profile/kyc/submit` | ProfileController::kycSubmit | PARTIAL |
| T4-API-L68 | [68](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L68) | GET | `profile` | ProfileController::profile | PARTIAL |
| T4-API-L69 | [69](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L69) | DELETE | `account/delete` | ProfileController::accountDelete | PARTIAL |
| T4-API-L70 | [70](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L70) | POST | `firebase-token/save` | ProfileController::firebaseTokenSave | PARTIAL |
| T4-API-L76 | [76](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L76) | GET | `pusher/config` | HomeController::pusherConfig | PARTIAL |
| T4-API-L77 | [77](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L77) | GET | `dashboard` | HomeController::dashboard | PARTIAL |
| T4-API-L79 | [79](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L79) | GET | `transaction` | HomeController::transaction | PARTIAL |
| T4-API-L80 | [80](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L80) | GET | `transaction/search` | HomeController::transactionSearch | PARTIAL |
| T4-API-L82 | [82](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L82) | GET | `payment-log` | HomeController::paymentHistory | PARTIAL |
| T4-API-L83 | [83](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L83) | GET | `payment-log/search` | HomeController::paymentHistorySearch | PARTIAL |
| T4-API-L85 | [85](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L85) | GET | `payout-history` | HomeController::payoutHistory | PARTIAL |
| T4-API-L86 | [86](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L86) | GET | `payout-history/search` | HomeController::payoutHistorySearch | PARTIAL |
| T4-API-L88 | [88](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L88) | GET | `api-key` | HomeController::apiKey | PARTIAL |
| T4-API-L89 | [89](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L89) | POST | `api-key` | HomeController::apiKeyUpdate | PARTIAL |
| T4-API-L93 | [93](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L93) | POST | `profile/image/upload` | ProfileController::profileImageUpload | PARTIAL |
| T4-API-L94 | [94](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L94) | POST | `profile/information/update` | ProfileController::profileInfoUpdate | PARTIAL |
| T4-API-L95 | [95](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L95) | POST | `profile/password/update` | ProfileController::profilePassUpdate | PARTIAL |
| T4-API-L99 | [99](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L99) | GET | `2FA-security` | TwoFASecurityController::twoFASecurity | PARTIAL |
| T4-API-L100 | [100](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L100) | POST | `2FA-security/enable` | TwoFASecurityController::twoFASecurityEnable | PARTIAL |
| T4-API-L101 | [101](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L101) | POST | `2FA-security/disable` | TwoFASecurityController::twoFASecurityDisable | PARTIAL |
| T4-API-L105 | [105](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L105) | GET | `support-ticket/list` | SupportTicketController::ticketList | PARTIAL |
| T4-API-L106 | [106](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L106) | POST | `support-ticket/create` | SupportTicketController::ticketCreate | PARTIAL |
| T4-API-L107 | [107](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L107) | GET | `support-ticket/view/{id}` | SupportTicketController::ticketView | PARTIAL |
| T4-API-L108 | [108](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L108) | POST | `support-ticket/reply` | SupportTicketController::ticketReply | PARTIAL |
| T4-API-L112 | [112](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L112) | GET | `topUp/order` | MyOrderController::topUpOrder | PARTIAL |
| T4-API-L113 | [113](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L113) | GET | `card/order` | MyOrderController::cardOrder | PARTIAL |
| T4-API-L118 | [118](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L118) | GET | `id/purchases` | MyOrderController::idPurchase | PARTIAL |
| T4-API-L119 | [119](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L119) | GET | `my/order` | MyOrderController::myOrder | PARTIAL |
| T4-API-L123 | [123](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L123) | GET | `sell-post/category` | SellPostController::sellPostCategory | PARTIAL |
| T4-API-L124 | [124](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L124) | POST | `sell-post/create` | SellPostController::sellPostCreate | PARTIAL |
| T4-API-L125 | [125](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L125) | GET | `sell-post/list` | SellPostController::sellPostList | PARTIAL |
| T4-API-L126 | [126](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L126) | GET | `sell-post/edit` | SellPostController::sellPostEdit | PARTIAL |
| T4-API-L127 | [127](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L127) | POST | `sell-post/update` | SellPostController::sellPostUpdate | PARTIAL |
| T4-API-L128 | [128](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L128) | DELETE | `sell-post/delete` | SellPostController::sellPostDelete | PARTIAL |
| T4-API-L130 | [130](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L130) | GET | `offer/list` | SellPostController::offerList | PARTIAL |
| T4-API-L131 | [131](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L131) | POST | `offer/accept` | SellPostController::offerAccept | PARTIAL |
| T4-API-L132 | [132](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L132) | POST | `offer/reject` | SellPostController::offerReject | PARTIAL |
| T4-API-L133 | [133](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L133) | POST | `offer/remove` | SellPostController::offerRemove | PARTIAL |
| T4-API-L134 | [134](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L134) | GET | `offer/conversation` | SellPostController::offerConversation | PARTIAL |
| T4-API-L135 | [135](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L135) | POST | `offer/new-message` | SellPostController::offerNewMessage | PARTIAL |
| T4-API-L137 | [137](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L137) | POST | `offer/payment-lock` | SellPostController::paymentLock | PARTIAL |
| T4-API-L143 | [143](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L143) | GET | `payout` | PayoutController::payout | PARTIAL |
| T4-API-L144 | [144](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L144) | POST | `payout/get-bank/list` | PayoutController::payoutGetBankList | PARTIAL |
| T4-API-L145 | [145](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L145) | POST | `payout/get-bank/from` | PayoutController::payoutGetBankFrom | PARTIAL |
| T4-API-L146 | [146](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L146) | POST | `payout/paystack/submit` | PayoutController::payoutPaystackSubmit | PARTIAL |
| T4-API-L147 | [147](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L147) | POST | `payout/flutterwave/submit` | PayoutController::payoutFlutterwaveSubmit | PARTIAL |
| T4-API-L148 | [148](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L148) | POST | `payout/submit/confirm` | PayoutController::payoutSubmit | PARTIAL |
| T4-API-L152 | [152](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L152) | GET | `top-up/list` | ShopController::topUpList | PARTIAL |
| T4-API-L153 | [153](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L153) | GET | `top-up/details` | ShopController::topUpDetails | PARTIAL |
| T4-API-L154 | [154](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L154) | GET | `top-up/categories` | ShopController::topUpCategories | PARTIAL |
| T4-API-L156 | [156](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L156) | POST | `top-up/make-order` | ShopController::topUpOrder | PARTIAL |
| T4-API-L157 | [157](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L157) | POST | `top-up/make-payment` | ShopController::topUpMakePayment | PARTIAL |
| T4-API-L158 | [158](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L158) | POST | `card/make-order` | ShopController::cardOrder | PARTIAL |
| T4-API-L159 | [159](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L159) | POST | `card/make-payment` | ShopController::cardMakePayment | PARTIAL |
| T4-API-L160 | [160](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L160) | POST | `add-fund` | ShopController::addFund | PARTIAL |
| T4-API-L162 | [162](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L162) | POST | `wallet-payment` | ShopController::walletPayment | PARTIAL |
| T4-API-L163 | [163](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L163) | POST | `payment-done` | ShopController::paymentDone | PARTIAL |
| T4-API-L164 | [164](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L164) | POST | `card-payment` | ShopController::cardPayment | PARTIAL |
| T4-API-L165 | [165](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L165) | POST | `show-other-payment` | ShopController::showOtherPayment | PARTIAL |
| T4-API-L166 | [166](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L166) | POST | `manual-payment` | ShopController::manualPaymentSubmit | PARTIAL |
| T4-API-L170 | [170](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L170) | GET | `coupons` | CouponController::coupons | PARTIAL |
| T4-API-L171 | [171](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L171) | POST | `apply-coupon` | CouponController::couponApply | PARTIAL |
| T4-API-L176 | [176](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L176) | GET | `topup/services` | TopUpController::topUpServices | PARTIAL |
| T4-API-L177 | [177](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L177) | GET | `topup/review` | TopUpController::topUpReview | PARTIAL |
| T4-API-L178 | [178](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L178) | POST | `topup/review` | TopUpController::topUpReviewPost | PARTIAL |
| T4-API-L179 | [179](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L179) | GET | `get-topup/orders` | TopUpController::getTopUpOrder | PARTIAL |
| T4-API-L183 | [183](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L183) | GET | `get-card` | CardController::getCard | PARTIAL |
| T4-API-L184 | [184](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L184) | GET | `card/categories` | CardController::cardCategories | PARTIAL |
| T4-API-L185 | [185](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L185) | GET | `card/details` | CardController::cardDetails | PARTIAL |
| T4-API-L186 | [186](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L186) | GET | `card/services` | CardController::cardServices | PARTIAL |
| T4-API-L187 | [187](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L187) | GET | `card/review` | CardController::cardReview | PARTIAL |
| T4-API-L188 | [188](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L188) | POST | `card/review` | CardController::cardReviewPost | PARTIAL |
| T4-API-L192 | [192](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L192) | GET | `buy/id` | BuyController::buyList | PARTIAL |
| T4-API-L193 | [193](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L193) | GET | `buy/id/details` | BuyController::buyIdDetails | PARTIAL |
| T4-API-L194 | [194](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L194) | POST | `buy/id/make-payment` | BuyController::buyIdMakePayment | PARTIAL |
| T4-API-L195 | [195](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L195) | POST | `make/offer` | BuyController::makeOffer | PARTIAL |
| T4-API-L199 | [199](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L199) | GET | `get-category` | HomeController::getCategory | PARTIAL |
| T4-API-L200 | [200](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L200) | GET | `get-campaign` | HomeController::getCampaign | PARTIAL |
| T4-API-L201 | [201](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/api.php#L201) | POST | `make/payment` | HomeController::makePayment | PARTIAL |

التالي: مطابقة شجرة Blade مع T3، ثم ربط المستهلكين ومصفوفة الأثر. لا قبول عام؛ الاختبارات التشغيلية NOT TESTED.

## تصحيح سياق المتحكم — 2026-11-30T02:20:20.241Z
النسخة الأولى أظهرت 26 UNKNOWN بسبب معالجة الأسطر الفارغة في مستخرج سياق controller. بعد تجاهل الأسطر الفارغة والتعليقات وإعادة مطابقة المصدر، تحدد سياق جميع 95 تعريفًا (14 متحكمًا وتعريف closure واحد). لا تغيير في نتيجة مطابقة IDs أو التكرار. الحالة النهائية لهذا البند VERIFIED-SOURCE للمطابقة المصدرية فقط؛ 95 عقدًا ما تزال PARTIAL وتبعياتها غير مربوطة. لا اختبار تشغيل.

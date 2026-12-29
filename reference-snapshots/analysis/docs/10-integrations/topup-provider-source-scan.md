# A05-N02 — مسح المصدر الموجّه لمزودي الشحن
ID A05-N02 | source_sha b405dd9107583929ea280e091a945f0ced4ccba8 | date 2026-12-02 | المالك التحليل الهندسي | PARTIAL / STATIC_ONLY.
مرجع [الجاهزية](topup-provider-readiness.md)، [التصور المقترح](../16-proposals/multi-provider-topup-architecture.md). رأس التوثيق السابق 207544cd0ae446ceb9fb5d2ba6fa23b18c7bed42، هدف النشر مطابق. القراءة فقط؛ لا اتصال بخدمة مالية أو مزود أو DB.
## منهج وحدود
تم طلب محتويات الملفات المثبتة SHA عبر GitHub fetch_file، ثم فحص أسطرها بتعبيرات دلالية للاتصال HTTP/curl/Guzzle/BasicCurl/dispatch/TopUpService/orderCompleteAction/instant_delivery/provider_id/supplier/fulfill/recharge/external_product/external_order/webhook/callback، مع قراءة تعريفات المسارات ونطاقات الدوال ذات الصلة. الأنماط بين المجموعات ليست متطابقة (أول مجموعة Traits استعملت حدود كلمات؛ قد تفوت curl_ أو استدعاء ديناميكي)، لذلك هذا scan استكشافي وليس إثباتًا لعدم وجود تكامل في كل ملف. لا نقل قيم أسرار أو payloads. git ls-remote في بيئة container فشل DNS؛ لا checkout محلي ولا تحليل AST/grep كامل ولا تشغيل validator Python. استخدم connector بدل الادعاء بتنفيذها.
## المقام الفعلي
app subtree 4c44934fd70c31181bed7617050e4b6706f6a49e: 305 PHP blobs، 386 entries، truncated=false. 46 من 305 قرئت محتوياتها في هذه الدفعة (ليس اكتمال التحليل الدلالي)، 259 لم تمسح ضمن هذه الدفعة. routes 8/8 من الملفات المدرجة سابقًا، config 7 من 40 ملف PHP في الشجرة، migrations 5 ملفات ذات صلة، لا إعادة قراءة dump الكامل؛ DDL المحدد مثبت سابقًا في TABLES.md. 66 ملفًا إجمالًا. قائمة المسارات أدناه قابلة للاستئناف وليست سجل تقدم مستقلًا؛ next_action في STATE.
| مجموعة app | المقروء / المقام |
|---|---:|
| Traits | 16/16 |
| Helpers | 3/3 |
| Jobs | 6/6 |
| Console | 6/6 |
| Services | 3/65 |
| Models | 4/54 |
| Providers | 3/5 |
| Http | 5/128 |
| Events | 0/6 |
| Exceptions | 0/1 |
| Exports | 0/3 |
| Imports | 0/3 |
| Mail | 0/3 |
| Rules | 0/2 |
| Scopes | 0/3 |
| Translation | 0/1 |
## نتائج وربط الأدلة
- [routes/api.php L152-L179](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L152-L179) تسجيل ShopController::topUpOrder وtopUpMakePayment وApi/TopUpController::getTopUpOrder؛ في جميع ملفات routes المقروءة لا تسجيل method البديل Api/TopUpController::topUpOrder أو مسار callback مزود شحن ظاهر. [app/Providers/RouteServiceProvider.php L33-L54](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/RouteServiceProvider.php#L33-L54) يحدد التسجيل؛ dynamic/package routes وroute:list لم تفحص. A05-P03 محدث دون تكرار.
- [app/Traits/MakeOrder.php L87-L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L87-L109) و[app/Services/BasicService.php L29-L54](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/BasicService.php#L29-L54) تأكيد الدفع يرسل CodeSendBuyer للبطاقات فقط؛ TopUp يظل يدويًا في المسار المثبت؛ [app/Models/TopUp.php L22-L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/TopUp.php#L22-L36) و[app/Models/TopUpService.php L21-L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/TopUpService.php#L21-L29) عداد فئة فقط. [app/Http/Controllers/Admin/Module/TopUpOrderController.php L216-L292](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/Module/TopUpOrderController.php#L216-L292) complete/cancel ماليان/إشعارات لا إرسال مزود. A05-P01/P02؛ لا إعادة اختلاق مشكلة.
- [app/Console/Commands/CampaignCheck.php L36-L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Console/Commands/CampaignCheck.php#L36-L37) يعالج حملات محلية، [app/Console/Commands/GatewayCurrencyUpdate.php L64-L64](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Console/Commands/GatewayCurrencyUpdate.php#L64-L64) و[app/Console/Commands/PayoutCurrencyUpdateCron.php L67-L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Console/Commands/PayoutCurrencyUpdateCron.php#L67-L68) و[app/Services/CurrencyLayerService.php L38-L38](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/CurrencyLayerService.php#L38-L38) أسعار صرف؛ Bkash/ToyyibPay HTTP يتعلق بالدفع لا شحن المنتج. BasicCurl عام لا عقد مزود. لا تطابق اسمي يُعد إثباتًا وحده.
- [config/app.php L166-L170](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/app.php#L166-L170) تسجيل Laravel providers؛ [app/Providers/EventServiceProvider.php L17-L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/EventServiceProvider.php#L17-L36) لا listener للطلب. [config/queue.php L16-L71](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/queue.php#L16-L71) default sync إذا لم تضبط البيئة، عدة connections retry_after=90 وafter_commit=false. هذه إعدادات مصدرية، ليست قيم Railway الحية. إضافة fulfillment تستلزم outbox/afterCommit ومعاملات idempotent؛ لا تعتمد على queue وحدها أو تغير retry_after عشوائيًا؛ A05-P04 (مخاطر جاهزية قبل الربط)، A13 لتشغيل worker.
- [database/migrations/2024_06_29_161429_create_top_ups_table.php L13-L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_06_29_161429_create_top_ups_table.php#L13-L29) و[database/migrations/2024_07_02_102744_create_top_up_services_table.php L13-L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_07_02_102744_create_top_up_services_table.php#L13-L26) و[database/migrations/2024_08_07_110557_create_orders_table.php L13-L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_08_07_110557_create_orders_table.php#L13-L24) و[database/migrations/2024_08_07_120923_create_order_details_table.php L13-L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_08_07_120923_create_order_details_table.php#L13-L28) محلية، [database/migrations/2025_10_12_104959_version4.1.php L15-L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_10_12_104959_version4.1.php#L15-L44) تغييرات SEO؛ لا إضافة fulfillment/sku في هذه الخمسة. [DDL المرجعي](../03-database/TABLES.md) لا مخطط حي.
## حصر المسارات المقروءة في N02 (لا عد مكرر)
### Traits
- app/Traits/ApiPayment.php
- app/Traits/ApiValidation.php
- app/Traits/Bkash.php
- app/Traits/ContentDelete.php
- app/Traits/CurrencyRateUpdate.php
- app/Traits/Frontend.php
- app/Traits/MakeOrder.php
- app/Traits/Nagad.php
- app/Traits/Notify.php
- app/Traits/PaymentValidationCheck.php
- app/Traits/Rating.php
- app/Traits/Sample.php
- app/Traits/SellPostTrait.php
- app/Traits/ToyyibPay.php
- app/Traits/Translatable.php
- app/Traits/Upload.php
### Helpers
- app/Helpers/helpers.php
- app/Helpers/GoogleAuthenticator.php
- app/Helpers/UserSystemInfo.php
### Jobs
- app/Jobs/CodeSendBuyer.php
- app/Jobs/UpdateChildCountJob.php
- app/Jobs/UpdateReviewAndRatingJob.php
- app/Jobs/UserAllRecordDeleteJob.php
- app/Jobs/UserNotificationTempletes.php
- app/Jobs/UserTrackingJob.php
### Console
- app/Console/Kernel.php
- app/Console/Commands/CampaignCheck.php
- app/Console/Commands/GatewayCurrencyUpdate.php
- app/Console/Commands/PayoutCurrencyUpdateCron.php
- app/Console/Commands/ReviewCount.php
- app/Console/Commands/SellPostPaymentRelease.php
### app selected
- app/Services/BasicService.php
- app/Services/BasicCurl.php
- app/Services/CurrencyLayerService.php
- app/Models/Order.php
- app/Models/OrderDetail.php
- app/Models/TopUp.php
- app/Models/TopUpService.php
- app/Providers/AppServiceProvider.php
- app/Providers/EventServiceProvider.php
- app/Providers/RouteServiceProvider.php
- app/Http/Controllers/Api/TopUpController.php
- app/Http/Controllers/Api/ShopController.php
- app/Http/Controllers/Frontend/TopUpController.php
- app/Http/Controllers/Admin/Module/TopUpOrderController.php
- app/Http/Controllers/Admin/Module/TopUpServiceController.php
### routes
- routes/api.php
- routes/web.php
- routes/admin.php
- routes/module/admin-module.php
- routes/module/frontend-module.php
- routes/module/user-module.php
- routes/console.php
- routes/channels.php
### config
- config/app.php
- config/basic.php
- config/generalsettings.php
- config/services.php
- config/queue.php
- config/role.php
- config/schedulelist.php
### migrations
- database/migrations/2024_06_29_161429_create_top_ups_table.php
- database/migrations/2024_07_02_102744_create_top_up_services_table.php
- database/migrations/2024_08_07_110557_create_orders_table.php
- database/migrations/2024_08_07_120923_create_order_details_table.php
- database/migrations/2025_10_12_104959_version4.1.php
## الاستنتاج
A05-P01 مستمر: لا تنفيذ مزود في المسار المالي/الإداري المقروء، ولا route مزود مسجل صراحة في الملفات الثمانية. لا نفي عالمي حتى تتمة مسح app وconfig/migrations وDDL وdynamic registration/SDK. المصدر يبرر تصورًا هندسيًا مستقلًا ولا يبرر تعديل التطبيق الآن. A05 PARTIAL. لا PHP/HTTP/DB/queue/browser أو فاحص توثيق Python؛ لا نسبة جاهزية كلية.

## A05-N03 — توسعة Http: دفعة 36 controller
ID A05-N03 | 2026-12-02 | source equivalence: b405dd9107583929ea280e091a945f0ced4ccba8 ↔ c8e78e8736f8b20951e4966ac7f960042971a107، tree مطابق (انظر [SOURCE-DELTA](../14-audit/SOURCE-DELTA.md)). طلبت محتويات 36 ملفًا كاملًا عبر connector في ثلاث دفعات من 12 بعد محاولة bulk تجاوزت حد الاستدعاءات ولم تُحسب؛ كل الـ36 نجحت. نمط scan موحد لهذه الدفعة: Http:: / GuzzleHttp / BasicCurl / curl_* / file_get_contents / socket / dispatch / TopUp / top_up / instant_delivery / orderCompleteAction / provider_id / supplier / fulfillment / recharge / external product/order / webhook / callback / call_user_func / dynamic app/resolve. لا يثبت عدم وجود تكامل عند no hit؛ استدعاءات wrapper/alias/dynamic وSDK تحتاج تتبعًا. أسطر العد split newline تشمل نهاية الملف إن وجدت. لا قيم credentials أو بيانات عملاء.
| المسار (كلها داخل app/Http/Controllers) | عدد أسطر القراءة | دليل/تصنيف |
|---|---:|---|
| [app/Http/Controllers/Api/BuyController.php L1-L354](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/BuyController.php#L1-L354) | 354 | sell-post offers/payment; no hit; methods L27–350 |
| [app/Http/Controllers/Api/CardController.php L1-L230](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/CardController.php#L1-L230) | 230 | no hit; card scope |
| [app/Http/Controllers/Api/HomeController.php L1-L529](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/HomeController.php#L1-L529) | 529 | module flag L64; trending L123; paid-order counts L455; campaign L493; tracking L523 |
| [app/Http/Controllers/Api/MyOrderController.php L1-L285](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/MyOrderController.php#L1-L285) | 285 | local topup history L17–92; live catalog/review fields L58–74 |
| [app/Http/Controllers/Api/PayoutController.php L1-L556](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/PayoutController.php#L1-L556) | 556 | no hit; payout |
| [app/Http/Controllers/Api/SellPostController.php L1-L1051](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/SellPostController.php#L1-L1051) | 1051 | no hit; sell-post |
| [app/Http/Controllers/Api/CouponController.php L1-L97](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/CouponController.php#L1-L97) | 97 | no hit |
| [app/Http/Controllers/Admin/Module/CardOrderController.php L1-L343](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/Module/CardOrderController.php#L1-L343) | 343 | no hit; card |
| [app/Http/Controllers/Admin/Module/TopUpController.php L1-L449](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/Module/TopUpController.php#L1-L449) | 449 | instant_delivery badge L108–116; product local CRUD L184–308 |
| [app/Http/Controllers/Admin/Module/CampaignController.php L1-L122](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/Module/CampaignController.php#L1-L122) | 122 | local service offer data L74–83; update price/campaign not supplier |
| [app/Http/Controllers/PaymentController.php L1-L234](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/PaymentController.php#L1-L234) | 234 | payment adapter L94–112; payout dynamic webhook L115–122; no product supplier |
| [app/Http/Controllers/User/OrderController.php L1-L96](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/OrderController.php#L1-L96) | 96 | topup list L13–53 |
| [app/Http/Controllers/Admin/BasicControlController.php L1-L196](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/BasicControlController.php#L1-L196) | 196 | module flag validation/persistence L93/L110 |
| [app/Http/Controllers/Admin/PluginController.php L1-L210](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/PluginController.php#L1-L210) | 210 | Guzzle import L11; plugin UI methods L15–203 Tawk/Messenger/recaptcha/analytics; no supplier |
| [app/Http/Controllers/Admin/PaymentMethodController.php L1-L158](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/PaymentMethodController.php#L1-L158) | 158 | no hit; payment |
| [app/Http/Controllers/Admin/PaymentLogController.php L1-L402](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/PaymentLogController.php#L1-L402) | 402 | no hit; payment |
| [app/Http/Controllers/Admin/UsersController.php L1-L1649](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/UsersController.php#L1-L1649) | 1649 | delete job L227/L527; customer admin topup history L1284–1428 |
| [app/Http/Controllers/Admin/DashboardController.php L1-L344](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/DashboardController.php#L1-L344) | 344 | counts L245–248; monthly aggregation L276–293; L315 type filter |
| [app/Http/Controllers/Admin/Module/CategoryController.php L1-L211](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/Module/CategoryController.php#L1-L211) | 211 | type L20/L152; child route L113–114 |
| [app/Http/Controllers/Admin/Module/ReviewController.php L1-L184](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/Module/ReviewController.php#L1-L184) | 184 | TopUp review link L87–88 |
| [app/Http/Controllers/Admin/Module/CardServiceController.php L1-L304](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/Module/CardServiceController.php#L1-L304) | 304 | no hit |
| [app/Http/Controllers/FrontendController.php L1-L407](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/FrontendController.php#L1-L407) | 407 | search local products/services L160–188; reviews L106–107 |
| [app/Http/Controllers/Frontend/CardController.php L1-L258](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Frontend/CardController.php#L1-L258) | 258 | no hit |
| [app/Http/Controllers/Frontend/CartController.php L1-L152](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Frontend/CartController.php#L1-L152) | 152 | TopUpService import L7 only within pattern |
| [app/Http/Controllers/User/DashboardController.php L1-L62](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/DashboardController.php#L1-L62) | 62 | monthly aggregation L34–51; TopUpService import L9 |
| [app/Http/Controllers/User/DepositController.php L1-L71](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/DepositController.php#L1-L71) | 71 | no hit |
| [app/Http/Controllers/User/HomeController.php L1-L335](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/HomeController.php#L1-L335) | 335 | local count L72; tracking L112/L160/L198/L310 |
| [app/Http/Controllers/User/PayoutController.php L1-L626](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/PayoutController.php#L1-L626) | 626 | no hit |
| [app/Http/Controllers/User/SellPostController.php L1-L1232](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/SellPostController.php#L1-L1232) | 1232 | no hit |
| [app/Http/Controllers/Api/AuthController.php L1-L266](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/AuthController.php#L1-L266) | 266 | no hit |
| [app/Http/Controllers/Api/ProfileController.php L1-L267](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/ProfileController.php#L1-L267) | 267 | delete job L236 |
| [app/Http/Controllers/Api/SupportTicketController.php L1-L259](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/SupportTicketController.php#L1-L259) | 259 | no hit |
| [app/Http/Controllers/Api/TwoFASecurityController.php L1-L91](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/TwoFASecurityController.php#L1-L91) | 91 | no hit |
| [app/Http/Controllers/Api/VerificationController.php L1-L150](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/VerificationController.php#L1-L150) | 150 | no hit |
| [app/Http/Controllers/Admin/PayoutMethodController.php L1-L357](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/PayoutMethodController.php#L1-L357) | 357 | no hit |
| [app/Http/Controllers/Admin/PayoutLogController.php L1-L263](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/PayoutLogController.php#L1-L263) | 263 | no hit |
### نتائج التتبع
- [app/Http/Controllers/PaymentController.php L94-L122](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/PaymentController.php#L94-L122) الـdynamic class dispatch محصور هنا في Gateway Payment::ipn أو Payout Card::webhook؛ لا supplier callback من هذا المتحكم. Coinbase branch L73–91 إثبات الدفع لا إثبات التسليم. A06/A07 لمراجعة callback، D06. 
- [app/Http/Controllers/Admin/PluginController.php L15-L203](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/PluginController.php#L15-L203) integrations Tawk/Facebook Messenger/Google Recaptcha/Analytics/manual Recaptcha؛ Guzzle import وحده ليس integration شحن. [app/Http/Controllers/Admin/BasicControlController.php L93-L110](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/BasicControlController.php#L93-L110) top_up flag مجرد module enable/disable، لا mode provider. A05-P01/P02 لا تغيير التصنيف.
- [app/Http/Controllers/Admin/UsersController.php L1284-L1428](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/UsersController.php#L1284-L1428) تاريخ الطلب في حساب الإدارة يحتاج فصل paid vs fulfilled عند توسيع الحالات؛ [app/Http/Controllers/Admin/DashboardController.php L245-L248](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/DashboardController.php#L245-L248) عدد topup المدفوع، L276–293 aggregation؛ [app/Http/Controllers/User/DashboardController.php L34-L51](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/DashboardController.php#L34-L51) إحصاءات شهرية، [app/Http/Controllers/User/HomeController.php L72-L72](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/HomeController.php#L72-L72) و[app/Http/Controllers/Api/HomeController.php L455-L455](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/HomeController.php#L455-L455) local counts. لا ادعاء أن العدد mislabeled قبل مراجعة جميع UI والتصفية؛ افصل المقاييس في المقترح.
- [app/Http/Controllers/FrontendController.php L160-L188](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/FrontendController.php#L160-L188) البحث يقرأ TopUp/TopUpService المحليين؛ لا feed مزود. [app/Http/Controllers/Admin/Module/CampaignController.php L74-L83](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Admin/Module/CampaignController.php#L74-L83) الحملات تغير أسعار/خصومات الخدمة المحلية، و[app/Http/Controllers/Api/HomeController.php L493-L493](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/HomeController.php#L493-L493) تعرض offered services؛ cost/availability الخارجي يحتاج الفصل عن retail/campaign. [المقترح](../16-proposals/multi-provider-topup-architecture.md).
- [app/Http/Controllers/Api/BuyController.php L223-L350](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/BuyController.php#L223-L350) يعالج شراء sell-post لا TopUp؛ الاسم Buy ليس fulfillment. [app/Http/Controllers/Api/MyOrderController.php L17-L92](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/Api/MyOrderController.php#L17-L92) و[app/Http/Controllers/User/OrderController.php L13-L53](https://github.com/7eaur/linksoft/blob/c8e78e8736f8b20951e4966ac7f960042971a107/project/project/app/Http/Controllers/User/OrderController.php#L13-L53) مستهلكا الحالات الحالية، A02-UI05/D06. لا تغيير عقد حالي.
### قائمة المسارات الجديدة (مستقلة عن N02)
- app/Http/Controllers/Api/BuyController.php
- app/Http/Controllers/Api/CardController.php
- app/Http/Controllers/Api/HomeController.php
- app/Http/Controllers/Api/MyOrderController.php
- app/Http/Controllers/Api/PayoutController.php
- app/Http/Controllers/Api/SellPostController.php
- app/Http/Controllers/Api/CouponController.php
- app/Http/Controllers/Admin/Module/CardOrderController.php
- app/Http/Controllers/Admin/Module/TopUpController.php
- app/Http/Controllers/Admin/Module/CampaignController.php
- app/Http/Controllers/PaymentController.php
- app/Http/Controllers/User/OrderController.php
- app/Http/Controllers/Admin/BasicControlController.php
- app/Http/Controllers/Admin/PluginController.php
- app/Http/Controllers/Admin/PaymentMethodController.php
- app/Http/Controllers/Admin/PaymentLogController.php
- app/Http/Controllers/Admin/UsersController.php
- app/Http/Controllers/Admin/DashboardController.php
- app/Http/Controllers/Admin/Module/CategoryController.php
- app/Http/Controllers/Admin/Module/ReviewController.php
- app/Http/Controllers/Admin/Module/CardServiceController.php
- app/Http/Controllers/FrontendController.php
- app/Http/Controllers/Frontend/CardController.php
- app/Http/Controllers/Frontend/CartController.php
- app/Http/Controllers/User/DashboardController.php
- app/Http/Controllers/User/DepositController.php
- app/Http/Controllers/User/HomeController.php
- app/Http/Controllers/User/PayoutController.php
- app/Http/Controllers/User/SellPostController.php
- app/Http/Controllers/Api/AuthController.php
- app/Http/Controllers/Api/ProfileController.php
- app/Http/Controllers/Api/SupportTicketController.php
- app/Http/Controllers/Api/TwoFASecurityController.php
- app/Http/Controllers/Api/VerificationController.php
- app/Http/Controllers/Admin/PayoutMethodController.php
- app/Http/Controllers/Admin/PayoutLogController.php
### مقام الاستئناف المحدث
N02:46 + N03:36 = 82/305 app PHP فحص محتوى موجّه، 223 متبقية؛ Http 41/128، 87 متبقية؛ Services 3/65، Models 4/54، Providers 3/5، باقي المقامات N02 دون تغيير. لا ادعاء مسح كل المحتوى أو قبول A05. لا تشغيل PHP/DB/HTTP/queue/browser/validator Python أو اتصال مزود؛ لا تغيير التطبيق.


## A05-N04 — توسعة Http: 24 متحكمًا إداريًا
ID A05-N04 | تاريخ 2026-12-01 UTC (2026-12-02 محليًا) | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source pinned b405dd9107583929ea280e091a945f0ced4ccba8؛ قرئت الملفات من 44decf75a9e186755a972a682f64c75fbbbd57df، وفرق الرأس لا يمس app أو config/routes؛ [SOURCE-DELTA](../14-audit/SOURCE-DELTA.md). دفعتان ناجحتان من 12 ملفًا؛ نفس النمط N03، عد الأسطر split newline. لا إعادة لملفات N02/N03. no hit يعني عدم تطابق النمط لا غياب تكامل؛ لا تحليل AST أو إغلاق وظيفي.

| مسار app/Http/Controllers | أسطر | نتيجة/رموز ذات صلة |
|---|---:|---|
| [app/Http/Controllers/Admin/Module/CardController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Module/CardController.php#L1-L463) | 463 | L116–117 و214 badge/column instant_delivery؛ L377–420 تسمية متغير topUP في معالجة صور Card؛ ليس مزودًا. |
| [app/Http/Controllers/Admin/Module/CardServiceCodeController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L1-L203) | 203 | no hit؛ L107–201 مخزون وإدارة CSV؛ A02. |
| [app/Http/Controllers/Admin/Module/CouponController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Module/CouponController.php#L1-L192) | 192 | L53 تحميل TopUp محلي؛ L116–153 topUpTypeChange وتعديل top_up_list (L125–144)؛ IDs محلية لا SKU. |
| [app/Http/Controllers/Admin/Module/SellPostCategoryController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Module/SellPostCategoryController.php#L1-L683) | 683 | no hit؛ إدارة sell-post/category والرسائل L28–661. |
| [app/Http/Controllers/Admin/Module/SellSummaryController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Module/SellSummaryController.php#L1-L215) | 215 | L8 import TopUpSell فقط في النمط؛ L196–205 hold/unhold، لا دليل fulfillment. |
| [app/Http/Controllers/Admin/ManualGatewayController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/ManualGatewayController.php#L1-L230) | 230 | no hit؛ L17–130 CRUD بوابة دفع يدوية، A06. |
| [app/Http/Controllers/Admin/TransactionLogController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/TransactionLogController.php#L1-L102) | 102 | no hit؛ L16–21 سجل وبحث المعاملات، A06. |
| [app/Http/Controllers/Admin/GoogleApiSettingController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/GoogleApiSettingController.php#L1-L53) | 53 | no hit؛ L13–18 إعداد Google API ورفع الاعتماد؛ لا قيم حساسة في الوثيقة. |
| [app/Http/Controllers/Admin/TranslateAPISettingController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/TranslateAPISettingController.php#L1-L42) | 42 | no hit بالنمط؛ L10 حقن BaseTranslateService، L14–35 إعداد/تحديث/default/externalConfiguration؛ wrapper ترجمة مرشح للتتبع A09. |
| [app/Http/Controllers/Admin/ContentController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/ContentController.php#L1-L276) | 276 | no hit؛ L18–255 إدارة المحتوى والأجزاء المتعددة. |
| [app/Http/Controllers/Admin/PageController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/PageController.php#L1-L393) | 393 | no hit؛ L22–346 صفحات وslug وSEO. |
| [app/Http/Controllers/Admin/ManageMenuController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/ManageMenuController.php#L1-L197) | 197 | no hit؛ L15–181 القوائم والروابط المخصصة. |
| [app/Http/Controllers/Admin/AdminProfileSettingController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/AdminProfileSettingController.php#L1-L101) | 101 | no hit؛ L17–87 ملف الإدارة وكلمة السر وإذن الإشعارات. |
| [app/Http/Controllers/Admin/Auth/ConfirmPasswordController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Auth/ConfirmPasswordController.php#L1-L41) | 41 | no hit؛ constructor L36؛ سلوك trait خارج النطاق. |
| [app/Http/Controllers/Admin/Auth/ForgotPasswordController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Auth/ForgotPasswordController.php#L1-L102) | 102 | no hit؛ L34–97 reset link/broker. |
| [app/Http/Controllers/Admin/Auth/LoginController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Auth/LoginController.php#L1-L151) | 151 | no hit؛ L33–129 login/logout/guard/authenticated. |
| [app/Http/Controllers/Admin/Auth/ResetPasswordController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Auth/ResetPasswordController.php#L1-L95) | 95 | no hit؛ L43–90 reset/broker/guard. |
| [app/Http/Controllers/Admin/Auth/VerificationController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/Auth/VerificationController.php#L1-L43) | 43 | no hit؛ constructor L36؛ trait خارج النطاق. |
| [app/Http/Controllers/Admin/BlogCategoryController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/BlogCategoryController.php#L1-L110) | 110 | no hit؛ L12–91 CRUD/status. |
| [app/Http/Controllers/Admin/BlogController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/BlogController.php#L1-L288) | 288 | no hit؛ L20–268 blog/SEO/status. |
| [app/Http/Controllers/Admin/CookiePolicyController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/CookiePolicyController.php#L1-L40) | 40 | no hit؛ L13–17 إعداد سياسة cookies. |
| [app/Http/Controllers/Admin/CurrencyController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/CurrencyController.php#L1-L256) | 256 | no hit؛ L223 multipleRateUpdate، wrapper تحديث الصرف يُتتبع مع A06؛ ليس إثبات نفي اتصالات غير مباشرة. |
| [app/Http/Controllers/Admin/EmailConfigController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/EmailConfigController.php#L1-L131) | 131 | no hit؛ L15–112 config/default/testEmail؛ خدمة إرسال وليست fulfillment. |
| [app/Http/Controllers/Admin/FirebaseConfigController.php](https://github.com/7eaur/linksoft/blob/44decf75a9e186755a972a682f64c75fbbbd57df/project/project/app/Http/Controllers/Admin/FirebaseConfigController.php#L1-L89) | 89 | no hit؛ L12–78 إعداد/رفع/تنزيل؛ لا قراءة قيم الاعتماد في التوثيق. |

### الدلالة على بنية المزود
- A05-P01/P02: CouponController::topUpTypeChange يستعمل top_up_list محلية؛ مزامنة كتالوج مزود يجب أن تحافظ على معرف TopUp المحلي، وقواعد الأهلية الحالية ولا تستبدلها بمعرف خارجي. CardController::processImages/uploadImage اسم topUP ليس دليل مزود؛ instant_delivery في الجدول إشارة عرض، لا تنفيذ. SellSummaryController import ليس استدعاءً. لا مشكلة جديدة مؤكدة، لا تعديل.
- Admin/TranslateAPISettingController يحقن BaseTranslateService؛ يجب تتبع الخدمة في مرحلة Services قبل استبعاد wrappers. CurrencyController::multipleRateUpdate وGoogle/Firebase/email إعدادات مجالاتها، لا دليل شحن خارجي في النطاق؛ لا نفي ديناميكي. A06/A09/A11/A07 لأدوار وإعدادات وعقود هذه المسارات. لا إعادة تحليل A02/A03 لوجود مستهلك مشترك.
- أثر فرق الهوية وCSS ومigration وstart.sh مستقل؛ لا يعمم استنتاج A05 على تغيير الواجهة أو تشغيل DB. [فرق المصدر](../14-audit/SOURCE-DELTA.md).
- cumulative 106/305 app PHP scan موجّه (199 متبقية)، Http 65/128 (63 متبقية، 31 controller + Kernel/Middleware/Requests = 32)؛ config 7/40، migrations 5 من الهدف السابق، migration جديدة تنتظر المراجعة. لا PHP/DB/HTTP/queue/browser/validator Python؛ لا ادعاء اختبار أو قبول A05.

## A05-N05 — 12 متحكمًا إداريًا
ID A05-N05 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent be16220d1f0035b55eede12b13a9be335c792373. قراءة المحتوى عبر connector؛ فحص موجّه للدوال والواردات وHTTP/curl/Guzzle/provider/supplier/topup/fulfillment/dispatch وعمليات الحفظ. عد split newline؛ لا AST ولا نفي اتصال غير مباشر.

| المسار | أسطر | الرموز والدلالة |
|---|---:|---|
| [app/Http/Controllers/Admin/KycController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/KycController.php#L1-L359) | 359 | Kyc/UserKyc, store L31–81, update L99–155, search L178–273, action L287–320, notify L324, mandatory L341–350; A07/A11 |
| [app/Http/Controllers/Admin/LanguageController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/LanguageController.php#L1-L314) | 314 | LocalizationService/BaseTranslateService L20, CRUD L34–133, keywords/import L136–191, translate L194–220, default/cache L273–306; A09 |
| [app/Http/Controllers/Admin/LogoController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/LogoController.php#L1-L84) | 84 | logoSetting L13, logoUpdate L19–79, basic controls; A09/A12 |
| [app/Http/Controllers/Admin/MaintenanceModeController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/MaintenanceModeController.php#L1-L62) | 62 | update L22–58 MaintenanceMode/basic controls; A09/A13 |
| [app/Http/Controllers/Admin/NotificationTemplateController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/NotificationTemplateController.php#L1-L362) | 362 | default L15–43, email L48–128, SMS L133–206, in-app L211–283, push L287–358; A11/A09 |
| [app/Http/Controllers/Admin/PusherConfigController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PusherConfigController.php#L1-L49) | 49 | config/update L11–45; realtime messaging |
| [app/Http/Controllers/Admin/RolePermissionController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/RolePermissionController.php#L1-L307) | 307 | staff L18–46/L108–246; roles L51–100/L251–304; A07 |
| [app/Http/Controllers/Admin/SellPostCategoryController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SellPostCategoryController.php#L1-L683) | 683 | category L28–265, listing/edit L268–559, action L566–609, image L614–632, offers/chat L635–674; distinct marketplace |
| [app/Http/Controllers/Admin/SmsConfigController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SmsConfigController.php#L1-L150) | 150 | SMS config L14–85/manual L90–132/default L135–146; not product supplier |
| [app/Http/Controllers/Admin/SocialiteController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SocialiteController.php#L1-L143) | 143 | OAuth configuration L18–126, env set L130; A07/A13 |
| [app/Http/Controllers/Admin/StorageController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/StorageController.php#L1-L137) | 137 | FileStorage L14–60, setDefault L63–87, envWrite/set L91–135; A09/A13 |
| [app/Http/Controllers/Admin/SubscribeController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SubscribeController.php#L1-L76) | 76 | index L13–29, email filter L30–75; A10 |

- LanguageController L194–220 يستدعي translator->translate؛ تابع BaseTranslateService قبل استبعاد wrapper. Kyc/NotificationTemplate/Sms/Pusher تحقق وإشعارات؛ Socialite/Storage تكاملات خارجية لأغراض أخرى. RolePermission يثبت إدارة أدوار لا صلاحية supplier؛ P-A05-01 يحتاج مصفوفة حراس منفصلة. لا دليل عقد شحن مباشر بهذه الملفات ولا مشكلة جديدة مؤكدة في المسح نفسه؛ A05-P01/P02 مفتوحة.
- cumulative 118/305 app PHP (187 متبقية)، Http 77/128 (51 متبقية، 19 controller و32 Kernel/Middleware/Requests)، config 7/40؛ migrations 5 بالهدف. قراءة فرق User.php وmigration الهوية خارج المقام [SOURCE-DELTA](../14-audit/SOURCE-DELTA.md). لا تشغيل PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N06 — إكمال المتحكمات المتبقية (19 ملفًا)
ID A05-N06 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 9d698bfe6696c608d4d6445cae57e5017f2ac75a. رأس railway-deployment ثابت 55e286591ac09b60129153c364212d4d5f1067aa مقارنة بآخر observed؛ لا فرق جديد، ولا نقل target. شجرة app 4c44934fd70c31181bed7617050e4b6706f6a49e recursive truncated=false؛ 128 Http PHP، طرح المسارات المذكورة N02..N05 أعطى 51 مسارًا بالضبط منها 19 controller. قرئت 12 ثم 7 ملفات كاملة من SHA الهدف وفحصت الدوال والواردات والاتصال والdispatch والرموز المتعلقة بالشحن؛ لا تحليل AST أو نفي ديناميكي.

| المسار | أسطر (split newline) | الرموز والدلالة |
|---|---:|---|
| [app/Http/Controllers/Admin/SupportTicketController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SupportTicketController.php#L1-L263) | 263 | tickets/search L23–143; view L144; reply L152–240; close/download L241–260; SupportTicket/Message/Attachment, Upload/Notify |
| [app/Http/Controllers/Admin/TempleteController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/TempleteController.php#L1-L35) | 35 | index L12–16; selectTemplete L18–32 validates config(themes), writes BasicControl.theme, clears session theme, JSON 422/200; A09 |
| [app/Http/Controllers/Auth/ConfirmPasswordController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/ConfirmPasswordController.php#L1-L41) | 41 | constructor L36, HOME redirect L29; inherited auth trait, A07 |
| [app/Http/Controllers/Auth/ForgotPasswordController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/ForgotPasswordController.php#L1-L75) | 75 | form L34; submitForgetPassword L43–73; User/Notify, A07/A11 |
| [app/Http/Controllers/Auth/LoginController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/LoginController.php#L1-L184) | 184 | form L52; validation L60–85; login L94–136; response L137–158; authenticated L159–180; GoogleRecaptchaService/UserLogin, A07 |
| [app/Http/Controllers/Auth/RegisterController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/RegisterController.php#L1-L201) | 201 | validator L84; create L124–142; register L144–164; registered L166–193; UserLogin, Registered event, UserNotificationTempletes dispatch L192; TopUp import L12 not fulfillment |
| [app/Http/Controllers/Auth/ResetPasswordController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/ResetPasswordController.php#L1-L44) | 44 | showResetForm L33–43, HOME L31; reset trait outside scope |
| [app/Http/Controllers/Auth/VerificationController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/VerificationController.php#L1-L57) | 57 | constructor L37; show L44–55; inherited verification trait |
| [app/Http/Controllers/ChatNotificationController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/ChatNotificationController.php#L1-L228) | 228 | show/newMessage L19–93; admin L94–171; read L172–226; SellPostChat/Offer, event UpdateOfferChatNotification; A11 |
| [app/Http/Controllers/Controller.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Controller.php#L1-L13) | 13 | base controller traits only, no supplier-specific method |
| [app/Http/Controllers/FaSecurityController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/FaSecurityController.php#L1-L99) | 99 | 2FA view/regenerate L18–42, generate L43, enable L52–76, disable L77–98; A07 |
| [app/Http/Controllers/Frontend/BlogController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Frontend/BlogController.php#L1-L86) | 86 | blog L17–50, details L51–84; Blog/Category/Details/Page, A09 |
| [app/Http/Controllers/InAppNotificationController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/InAppNotificationController.php#L1-L100) | 100 | show admin/user L14–42; readAt/readAll L43–98; InAppNotification and update events, A11 |
| [app/Http/Controllers/ManualRecaptchaController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/ManualRecaptchaController.php#L1-L14) | 14 | reCaptCha L9–12 invokes renderCaptCha helper; A07 |
| [app/Http/Controllers/User/KycVerificationController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/KycVerificationController.php#L1-L128) | 128 | form L18–33, submit L34–121, history L122–127; Kyc/UserKyc/Upload/Notify; A07 |
| [app/Http/Controllers/User/NotificationController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/NotificationController.php#L1-L47) | 47 | index L14–23; notificationSettingsChanges L24–45, NotificationSettings/Template; A11 |
| [app/Http/Controllers/User/SocialiteController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/SocialiteController.php#L1-L88) | 88 | socialiteLogin L20–28, callback L29–63, extraWorkWithRegister L64–85; social OAuth, User/UserLogin, A07 |
| [app/Http/Controllers/User/SupportTicketController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/SupportTicketController.php#L1-L254) | 254 | index/create/store L23–75; view L76–83; reply/close L84–165; validation L169; saveTicket/Msg/Attachment L198–253; UserTrackingJob L59/L161 |
| [app/Http/Controllers/User/VerificationController.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/VerificationController.php#L1-L179) | 179 | checkValidCode/check L20–71; resend L72–104; mail/sms/2FA L105–177; Notify/GoogleAuthenticator, A07/A11 |

- RegisterController L7/L12 imports UpdateReviewAndRatingJob/TopUp؛ registered L190–192 يطلق Registered وUserNotificationTempletes لا طلب شحن. LoginController GoogleRecaptchaService وSocialiteController وManualRecaptcha وUserTrackingJob اتصالات/وظائف تحقق أو تسجيل نشاط، لا supplier fulfillment مثبت. ChatNotificationController وInAppNotificationController أحداث محلية للإشعار؛ تتبع المستمعين عند Events، ولا ادعاء استبعاد كل تكامل خارجي. TempleteController يحفظ الثيم في BasicControl ويمحو session theme، لا إعداد مزود؛ A09 cache/consumers ما زالت مفتوحة.
- فجوة عقد UserTrackingJob في إغلاق التذكرة: [SupportTicketController L58–59/L153–163](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/SupportTicketController.php) مقابل [UserTrackingJob L25–29/L39–53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Jobs/UserTrackingJob.php). إنشاء التذكرة يمرر user_id، الإغلاق يمرر ticket id إلى وسيط userId الذي يكتب user_id؛ أثر محتمل إسناد نشاط خاطئ أو فشل قيد DB، حسب schema والبيانات. A05-S01 في KNOWN-ISSUES؛ تتبع حماية الملكية في A07/A11 دون نشر تفاصيل حساسة، وQ06 قائم لمخاطر Location::get. لا اختبار حي ولا إصلاح.
- cumulative 137/305 app PHP (168 متبقية)، Http 96/128 (32 متبقية، جميع controller files ممسوحة موجّهًا؛ لا قبول وظيفي/أمني شامل). config 7/40، migrations 5 بالهدف. إعادة قراءة UserTrackingJob للتحقق من عقد محدد لا تدخل المقام. التالي Kernel/Middleware/Requests. لا PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N07 — إكمال مسح Http: Kernel/Middleware/Requests (32 ملفًا)
ID A05-N07 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 5f142269272a2bec5657bcef52ee26efae966f5d. observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. شجرة app المثبتة 4c44934fd70c31181bed7617050e4b6706f6a49e: 128 Http PHP، طرح N02..N06 أعطى 32 مسارًا (1 Kernel +22 Middleware +9 Requests)، قرئت كاملة في دفعات 12+11+9. لبعضها أدلة نطاقات سابقة في A03/T4؛ هذه قراءة موجّهة لسد فجوة A05 لا إعادة تحليل النطاق السابق أو مضاعفة IDs. split newline؛ لا AST أو runtime.

| المسار | أسطر | الدلالة |
|---|---:|---|
| [app/Http/Kernel.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Kernel.php#L1-L86) | 86 | global L18–26; web/API L33–54; aliases L63–84; no supplier-specific alias; unresolved alias inventory A07 |
| [app/Http/Middleware/ActivityByUser.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/ActivityByUser.php#L1-L41) | 41 | L22–34; web/admin cache presence 2 min and last_seen DB write on each matching web request; performance A13 |
| [app/Http/Middleware/AdminAuthorizeMiddleware.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/AdminAuthorizeMiddleware.php#L1-L29) | 29 | L16–27; admin role permission, redirect on denial; policy D06 |
| [app/Http/Middleware/Authenticate.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/Authenticate.php#L1-L23) | 23 | L13–21; HTML login redirect according to prefix, JSON handled by framework |
| [app/Http/Middleware/CheckModule.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckModule.php#L1-L26) | 26 | L17–24; basicControl module flag; 403 when disabled |
| [app/Http/Middleware/CheckModuleApi.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckModuleApi.php#L1-L28) | 28 | L20–26; same flag, JSON error without explicit status |
| [app/Http/Middleware/CheckStatusApi.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckStatusApi.php#L1-L76) | 76 | L23–73; authentication/verification/status, Notify and user writes; D06 |
| [app/Http/Middleware/CheckUserStatus.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/CheckUserStatus.php#L1-L33) | 33 | L17–29; web status/social account decision; D06 |
| [app/Http/Middleware/Demo.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/Demo.php#L1-L26) | 26 | L16–24; IS_DEMO and method-based restriction; no provider execution mode |
| [app/Http/Middleware/EncryptCookies.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/EncryptCookies.php#L1-L18) | 18 | L14–16; no local encryption exclusions |
| [app/Http/Middleware/KYC.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/KYC.php#L1-L42) | 42 | L20–36; active Kyc types/UserKyc, redirect; existing policy gap D06 |
| [app/Http/Middleware/Language.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/Language.php#L1-L77) | 77 | L16–24 session locale/rtl; L26–44 cookie/session/default; L46–74 direction/preference/enabled lookup; A09 |
| [app/Http/Middleware/MaintenanceMode.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/MaintenanceMode.php#L1-L25) | 25 | L16–23; basicControl flag and redirect; A13 |
| [app/Http/Middleware/PreventRequestsDuringMaintenance.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/PreventRequestsDuringMaintenance.php#L1-L18) | 18 | L14–16; inherited framework maintenance, no local exceptions |
| [app/Http/Middleware/Preview.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/Preview.php#L1-L24) | 24 | L16–22; config basic.themes allowlist, session theme |
| [app/Http/Middleware/RedirectIfAuthenticated.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/RedirectIfAuthenticated.php#L1-L36) | 36 | L18–34; guest guard redirect; multiple-guard behavior A07 |
| [app/Http/Middleware/TrimStrings.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/TrimStrings.php#L1-L20) | 20 | L14–18; password fields excluded from trim |
| [app/Http/Middleware/TrustHosts.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/TrustHosts.php#L1-L21) | 21 | L14–19; application URL subdomains; not enabled in Kernel global stack |
| [app/Http/Middleware/TrustProxies.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/TrustProxies.php#L1-L29) | 29 | L15–27; deployment trust boundary assumption; verify Railway topology A13 |
| [app/Http/Middleware/ValidateRequestData.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/ValidateRequestData.php#L1-L34) | 34 | L18–32; Purify shared WEB/API input transform, content/translation exceptions; not auth or signature validation |
| [app/Http/Middleware/ValidateSignature.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/ValidateSignature.php#L1-L23) | 23 | L14–21; inherited signature verification, no local query exceptions |
| [app/Http/Middleware/VerifyCsrfToken.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/VerifyCsrfToken.php#L1-L25) | 25 | L14–23; existing A02 security review, not supplier webhook contract |
| [app/Http/Middleware/apiKYC.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/apiKYC.php#L1-L42) | 42 | L23–40; active Kyc/UserKyc and JSON errors; D06 |
| [app/Http/Requests/BannerSettingStoreRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/BannerSettingStoreRequest.php#L1-L33) | 33 | authorize L12–15; L22–30 required heading/title/button_name/button_link, image conditional on update, MIME list |
| [app/Http/Requests/CardServiceRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/CardServiceRequest.php#L1-L33) | 33 | L22–30 name/image/price/discount/discount_type, local price and nonnegative discount; A03-S02 |
| [app/Http/Requests/CardStoreRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/CardStoreRequest.php#L1-L42) | 42 | L23–40 GET empty rules; category exists type card, name/region |
| [app/Http/Requests/CategoryStoreRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/CategoryStoreRequest.php#L1-L31) | 31 | L22–28 required name and nullable icon, min/max |
| [app/Http/Requests/CategoryUpdateRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/CategoryUpdateRequest.php#L1-L30) | 30 | L22–28 same name/icon rules |
| [app/Http/Requests/CurrencyStoreRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/CurrencyStoreRequest.php#L1-L32) | 32 | L22–30 name/code/symbol/rate; rate required only; A05-F01 |
| [app/Http/Requests/GameStoreRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/GameStoreRequest.php#L1-L42) | 42 | L23–40 GET empty rules; category exists type game, name/region, optional video URL |
| [app/Http/Requests/TopUpServiceRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/TopUpServiceRequest.php#L1-L35) | 35 | L23–33 name/image/price/discount/discount_type; A03-S02 |
| [app/Http/Requests/TopUpStoreRequest.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Requests/TopUpStoreRequest.php#L1-L41) | 41 | L23–39 GET empty rules; category exists type top_up, name/region; no supplier mapping |

- Kernel يفرق stack العام وWEB/API؛ لا alias صريح لتنفيذ مزود الشحن. alias مرشح لمراجعة اكتمال الجرد في A07 ولا ادعاء فشل route قبل route:list. الحراس الحالية للعميل والإدارة وmodule ليست صلاحيات حسابات مزودين. [PERMISSIONS](../11-security/PERMISSIONS.md) مرجع D06، [P-A05-01](../16-proposals/multi-provider-topup-architecture.md) مقترح فقط.
- ValidateRequestData وTrimStrings يغيران مدخلات WEB/API؛ عند تصميم adapter لا تمرر payload مزود خام عبر مسار تحويل عام دون مراجعة عقد التوقيع/التطابق؛ افصل callbacks الخارجية عن واجهة الشراء، تحقق مستقل من المصدر والمرجع والحالة والتكرار. لا تفاصيل تشغيل حساسة أو اختبار حي.
- جميع FormRequest التسعة authorize() يعيد true محليًا؛ حماية المورد تعتمد على route/controller/policy. قواعد Card/TopUp catalog محلية ولا external SKU/provider cost؛ A03-S02 وA03-T01 مفتوحة. CurrencyStoreRequest L28 يقبل rate بقاعدة required فقط، [CurrencyController L130–153](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/CurrencyController.php) يحفظ المدخلات عبر fill، [Currency model](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Currency.php) guarded id فقط؛ لا ضمان domain validation لسعر صرف موجب في هذا المسار. A05-F01، A06/A12. مراجعة model/controller محددة لسد فجوة العقد لا تدخل مقام app scan.
- ActivityByUser L24–33 يكتب cache وlast_seen لكل guard نشط في web group؛ حمل DB محتمل مع AJAX والزيارات المتكررة. A05-R01، A13؛ لا قياس أداء أو ربط سببي مثبت بمشكلة المستخدمين السابقة.
- cumulative 169/305 app PHP (136 متبقية)، Http 128/128 (96 controller +1 Kernel +22 Middleware +9 Requests): اكتمل المسح الموجّه فقط، لا اكتمال أمني/وظيفي/بصري. config 7/40، migrations 5 بالهدف. لا PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N08 — خدمات الترجمة والرسائل والتحقق والعملات
ID A05-N08 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 92a7132a05941c49d8b6b160cc2ab68002b801a6. observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. شجرة app المثبتة 4c44934fd70c31181bed7617050e4b6706f6a49e؛ 65 Services PHP منها 3 في N02؛ طرح القائمة أعطى 62. قرئت 10 خدمات جديدة كاملة وملفا CurrencyLayerService وCurrencyRateUpdate لإغلاق تتبع wrapper فقط (لا احتسابهما مرتين). لا إرسال أو اتصال خارجي أو أسرار.

| المسار | أسطر (split newline) | الدلالة |
|---|---:|---|
| [app/Services/Translate/BaseTranslateService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Translate/BaseTranslateService.php#L1-L31) | 31 | L9–16 constructor/config Azure; L18–29 target locale validation, delegates to Azure; no Google fallback |
| [app/Services/Translate/AzureTranslateService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Translate/AzureTranslateService.php#L1-L132) | 132 | L16–25 config validation; L27–66 token masking/batches; L68–111 HTTPS JSON/timeouts/response validation; L113–130 technical exclusions/config/error |
| [app/Services/Translate/GoogleTranslateService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Translate/GoogleTranslateService.php#L1-L67) | 67 | L12–20 legacy SDK configuration (no values reproduced); L22–45 bulk, L47–65 single; not selected by current BaseTranslateService; A05-L01 |
| [app/Services/LocalizationService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/LocalizationService.php#L1-L218) | 218 | L14–48 bundled/DB override/fallback; L50–118 catalog CRUD/import; L120–155 translation snapshot/publish; L157–178 token compatibility; L180–211 transaction/lock/JSON persistence |
| [app/Services/Google/GoogleRecaptchaService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Google/GoogleRecaptchaService.php#L1-L28) | 28 | L10–26 external challenge verification, heterogeneous return contract; D06 review |
| [app/Services/SMS/BaseSmsService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/SMS/BaseSmsService.php#L1-L14) | 14 | L7–12 dynamic facade from SMSConfig.default; getConnection/sendMessage; no normalized result |
| [app/Services/SMS/InfobipService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/SMS/InfobipService.php#L1-L52) | 52 | L19–28 SDK config; L30–48 sends message/destination, returns SDK result or error array |
| [app/Services/SMS/PlivoService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/SMS/PlivoService.php#L1-L33) | 33 | L14–19 PHLO connection; L21–30 incomplete send/debug path; A05-SMS01 |
| [app/Services/SMS/TwilioService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/SMS/TwilioService.php#L1-L37) | 37 | L13–17 client; L19–35 destination/body/from and SID or error array |
| [app/Services/SMS/VonageService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/SMS/VonageService.php#L1-L46) | 46 | L15–21 client; L24–43 SMS send, success/failure string or error array |

### عقود الاتصال والمستهلكون
- [LanguageController L194–220](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/LanguageController.php) و[TranslateAPISettingController L10–38](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/TranslateAPISettingController.php) → BaseTranslateService L13–28 → AzureTranslateService L27–111 → LocalizationService snapshot/publish L120–155. المدخل locale + مصفوفة keyword/text؛ لا en كهدف، إعداد Azure حصري؛ ترسل batches JSON حتى 50 عنصرًا/12000 حرف بحسب الكود، timeout 5 اتصال/12 طلب، دون redirects؛ الرد مصفوفة مطابقة العدد واللغة والنص والرموز، الفشل ValidationException قبل نشر الترجمات. الحفظ يراجع snapshot تحت transaction/lock ويكتب language_catalog_overrides.entries JSON؛ read fallback إلى القواميس عند QueryException. لا إثبات عمل Azure أو DB أو واجهة ar/en. لا عقد توريد منتجات. GoogleTranslateService قديم وغير مختار في المسار الحالي؛ لا نفي مستهلك آخر (A05-L01). A03 القديم لمخاطر الاعتمادات دون إعادة نسخها.
- [Notify L104–177/L223–284](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/Notify.php) → مسار manual مستقل أو BaseSmsService::sendSMS، ثم facade حسب [SMSConfig](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/SMSConfig.php)؛ default من SMS_METHOD (manual)، Plivo ضمن الخيارات المصدرية. المدخل رقم الوجهة والنص؛ الرد SDK object أو SID array أو string أو error array حسب الموصل، لا عقد موحد؛ المستدعي لا يستهلك النتيجة في الموضعين. لا إثبات تسليم حقيقي. Plivo غير مكتمل ويتضمن إيقاف debug في المسار L21–28؛ A05-SMS01/02. SMS_CONFIG لا يصلح لإدارة مزود شحن أو رصيد مورد.
- [GoogleRecaptchaService L10–26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Google/GoogleRecaptchaService.php) خدمة تحقق لا شحن؛ contract غير موحد ويحتاج ضمان رفض صريح في المستهلكين؛ راجع [LoginController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/LoginController.php) و[RegisterController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/RegisterController.php) ضمن D06 دون نشر تفاصيل تجاوز أو إجراء اختبار حي.
- [CurrencyController L223–251](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/CurrencyController.php) → [CurrencyRateUpdate::fiatRateUpdate L10–36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/CurrencyRateUpdate.php) → BasicCurl::curlGetRequest → JSON quotes؛ و[CurrencyLayerService L12–44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/CurrencyLayerService.php) مسار آخر لسعر صرف السحب. S04/S05 يتسعان لهذين المسارين؛ النقل والتحقق من نتيجة المزود وسلامة quotes بحاجة مراجعة (تحقق من قيمة success لا مجرد وجودها، schema وأسعار موجبة، اكتمال/حداثة). لا تكرر ID ولا تعمم استهلاك CurrencyLayerService قبل حصر callers. A05-F01 يظل عقد الإدخال اليدوي منفصلًا. لا إعادة استخدام النقل العام للربط المالي قبل مراجعة دفاعية.
- cumulative 179/305 app PHP (126 متبقية)، Services 13/65 (52 متبقية: 45 Gateway +7 Payout بحسب الشجرة)، Http 128/128، config 7/40، migrations 5 بالهدف. إعادة قراءة ملفات Notify/controller/FX/config/model context لا تدخل المقام الجديد. A05 PARTIAL؛ لا تشغيل PHP/DB/HTTP/queue/browser أو اتصال بمزود.

## A05-N09 — Gateway دفعة أولى (12 ملفًا)
ID A05-N09 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 3bd7a0296ec44c4dc81fb968e5f135e69fd21710. observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. شجرة app 4c44934fd70c31181bed7617050e4b6706f6a49e؛ طرح قائمة N02..N08 أثبت 52 Services متبقية؛ قرئت أول 12 ملفًا كاملة وفحصت تعريفات الدوال والاتصالات والنتائج، مع مراجعة فروع الدفع ذات الصلة. عد split newline، لا AST ولا اختبار مالي أو خدمة خارجية. هذه مراجعة لسد فجوة A05 لا قبول A06.

| المسار | أسطر | الدلالة |
|---|---:|---|
| [app/Services/Gateway/authorizenet/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/authorizenet/Payment.php#L1-L118) | 118 | prepareData L16–19؛ ipn L22–71 charge SDK/deposit؛ mobileIpn L73–115؛ BasicService upgrade؛ PCI/A06 |
| [app/Services/Gateway/binance/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/binance/Payment.php#L1-L133) | 133 | prepareData L11–78 signed payment create؛ ipn L81–130 remote order query and upgrade؛ D06/A02-P01 |
| [app/Services/Gateway/bkash/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/bkash/Payment.php#L1-L120) | 120 | prepareData L13–42 via Bkash trait؛ ipn L47–80 execute/query؛ refund L85–116؛ payment/refund only |
| [app/Services/Gateway/blockchain/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/blockchain/Payment.php#L1-L65) | 65 | prepareData L10–45 price/receiving address/QR and saved deposit fields؛ ipn L48–62 financial confirmation؛ D06 |
| [app/Services/Gateway/cashmaal/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/cashmaal/Payment.php#L1-L39) | 39 | prepareData L10–26 payment form؛ ipn L29–37 Deposit lookup and upgrade؛ D06 |
| [app/Services/Gateway/cashonex/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/cashonex/Payment.php#L1-L96) | 96 | prepareData L10–21؛ ipn L24–92 initiates payment with card data, stores reference and redirects؛ not final fulfillment؛ A05-G02 |
| [app/Services/Gateway/cashonexHosted/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/cashonexHosted/Payment.php#L1-L69) | 69 | prepareData L13–58 hosted payment request/reference؛ ipn L61–65 upgrade؛ D06/A05-G02 |
| [app/Services/Gateway/cinetpay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/cinetpay/Payment.php#L1-L91) | 91 | prepareData L11–14؛ ipn L17–88 SDK status/upgrade path interrupted by debug؛ A05-G01 |
| [app/Services/Gateway/coinbasecommerce/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/coinbasecommerce/Payment.php#L1-L73) | 73 | prepareData L11–46 charge and redirect؛ ipn L49–70 webhook validation and upgrade؛ D06 |
| [app/Services/Gateway/coingate/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/coingate/Payment.php#L1-L69) | 69 | prepareData L12–54 payment order/sandbox selection؛ ipn L57–67 callback check and upgrade؛ D06 |
| [app/Services/Gateway/coinpayments/CoinPaymentHosted.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/coinpayments/CoinPaymentHosted.php#L1-L183) | 183 | Setup L11؛ rates/balances/transactions L21–76؛ withdrawal/transfer L87–129؛ api_call L136–180 signed SDK transport؛ no product SKU/order contract |
| [app/Services/Gateway/coinpayments/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/coinpayments/Payment.php#L1-L106) | 106 | prepareData L9–75 hosted/form or crypto address؛ ipn L78–103 financial callback and upgrade؛ A05-G03/D06 |

- النمط المشترك prepareData(deposit/order,gateway) يبني JSON form/view/redirect أو مرجع دفع؛ ipn يأخذ request/gateway وسجل مالي ومرجع حسب الموصل؛ بعض الفروع ترجع status/msg/redirect وبعضها لا يعيد عقدًا موحدًا. BasicService::preparePaymentUpgradation نقطة مشتركة لأثر الدفع، لا عقد fulfillment خارجي. A02-P01/D06؛ لا اعتماد status من واجهة العميل وحدها. تطبيق SDK خارجي لا يثبت صحة التفعيل الحي.
- CinetPay مسار غير مكتمل وفيه debug يقطع التنفيذ قبل التحقق، A05-G01. Cashonex direct/hosted يحتاج مراجعة اتساق النموذج المالي ومبالغ payable/final ومرجع المحاولة وحماية البيانات، A05-G02؛ بدء الدفع وredirect لا يساوي settlement. CoinPayments ipn لا يضمن استجابة موحدة لجميع الفروع، A05-G03. لا تفاصيل استغلال أو بيانات بطاقة/اعتماد في الوثيقة.
- D06 تحديث نطاق: Binance وBlockchain وCashmaal وCashonexHosted وCinetPay وCoinbaseCommerce وCoinGate وCoinPayments تحتاج قبولًا دفاعيًا لعقد تأكيد الدفع الصحيح، وربط المرجع والمبلغ والعملة والحالة ومصدر الرد، وعدم تكرار الأثر؛ لا إعادة سرد الشروط الحساسة أو خطوات اختبار حي. A06 لمراجعة كل adapter وA07 للحراس؛ لا claim بأن بوابة قابلة للاستغلال فعليًا أو مفعلة.
- CoinPaymentHosted يوفر عمليات مالية عامة (balance/rates/transactions/withdrawal/transfer)، وbKash يوفر refund؛ هذه ليست منتجات رقمية أو SKU mapping أو supplier order/status. لا تعمم وجود balance/transfer على توفر مزود شحن. P-A05-01: افصل initiate/confirm/refund عن submit/reconcile fulfillment، واستخدم contract موحدًا وإثباتًا مستقلًا لكل انتقال.
- cumulative 191/305 app PHP (114 متبقية)، Services 25/65 (40 متبقية: 33 Gateway +7 Payout)، Http 128/128، config 7/40، migrations 5 بالهدف. لا تعديل التطبيق، لا اختبار PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N10 — Gateway دفعة ثانية (12 ملفًا)
ID A05-N10 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 78b23cef02130e807c2bd683390e4993cb29fa6c. observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. شجرة app المثبتة 4c44934fd70c31181bed7617050e4b6706f6a49e؛ طرح قائمة N02..N09 أعطى 40 Services متبقية. قرئت 12 ملفات كاملة وفحصت الدوال والاتصالات والتعامل مع الردود/المبلغ/المرجع، مع قراءة مركزة لبعض الفروع. split newline؛ لا AST ولا اتصال بمزود أو تنفيذ مالي. مسح A05 لا قبول A06.

| المسار | أسطر | الدلالة |
|---|---:|---|
| [app/Services/Gateway/eCitizen/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/eCitizen/Payment.php#L1-L117) | 117 | prepareData L12–60 builds bill/form/financial metadata; ipn L63–101 handles deposit/status and result; updateAndMessage L104–115; D06 |
| [app/Services/Gateway/fastpay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/fastpay/Payment.php#L1-L111) | 111 | prepareData L10–60 initiates redirect, live/staging; ipn L63–107 remote validation; amount integer conversion and unlimited timeout A05-G04/G05 |
| [app/Services/Gateway/flutterwave/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/flutterwave/Payment.php#L1-L55) | 55 | prepareData L11–20 payment view data; ipn L23–52 queries financial result and upgrade; D06 |
| [app/Services/Gateway/freekassa/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/freekassa/Payment.php#L1-L86) | 86 | prepareData L9–32 payment form/signature; ipn L36–73 financial callback and upgrade, getIP L79–82; D06/A07 |
| [app/Services/Gateway/imepay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/imepay/Payment.php#L1-L107) | 107 | prepareData L18–82 remote token then form/deposit reference; ipn L86–104 parses financial response and upgrade; unlimited timeout A05-G05 |
| [app/Services/Gateway/instamojo/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/instamojo/Payment.php#L1-L61) | 61 | prepareData L10–44 hosted payment initiation; ipn L47–59 financial callback and upgrade; D06/result contract |
| [app/Services/Gateway/khalti/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/khalti/Payment.php#L1-L73) | 73 | prepareData L19–26 payment data; ipn L29–70 remote verification/deposit upgrade; whole-unit rounding A05-G04 |
| [app/Services/Gateway/konnect/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/konnect/Payment.php#L1-L105) | 105 | prepareData L11–63 remote initiation/reference; ipn L66–102 remote status/amount and upgrade; amount conversion A05-G04 |
| [app/Services/Gateway/mercadopago/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/mercadopago/Payment.php#L1-L93) | 93 | prepareData L18–69 preference/redirect; ipn L72–90 payment status query and upgrade; D06 |
| [app/Services/Gateway/midtrans/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/midtrans/Payment.php#L1-L93) | 93 | prepareData L12–44 Snap SDK token; ipn L55–90 status/amount/currency; amount scaling A05-G04 |
| [app/Services/Gateway/mollie/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/mollie/Payment.php#L1-L56) | 56 | prepareData L10–34 SDK payment/checkout URL/session reference; ipn L37–53 result/upgrade; reference lifecycle A05-G06 |
| [app/Services/Gateway/monnify/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/monnify/Payment.php#L1-L66) | 66 | prepareData L16–29 payment view data; ipn L32–63 remote transaction query/financial checks and upgrade; D06 |

### نتائج العقود والمخاطر
- جميع الملفات الاثني عشر تتعلق بتحصيل الدفع أو التحقق منه؛ prepareData يبني view/form/redirect أو ينشئ payment token/reference؛ ipn يعالج نتيجة مالية ويستخدم BasicService::preparePaymentUpgradation. لا عقد توريد منتج أو SKU/fulfillment attempt مثبت. وجود imports قديمة لأسماء ProductOrder/Voucher في بعض الملفات ليس دليل استخدام، ويجب مطابقة الشجرة/الـcallers قبل أي استنتاج عن النماذج.
- A05-G04: FastPay L16 وKonnect L18–20/L86–89 وKhalti L24/L34 وMidtrans L29/L70 تتعامل مع التقريب/التحويل للوحدات المالية بطرق مختلفة. احتمال فقد الكسور أو عدم اتساق وحدة المبلغ مع عقد البوابة؛ لا نفترض أن كل تقريب خطأ، فبعض العملات أو العقود قد تشترط وحدات صحيحة. حسم عقد decimal/minor unit لكل عملة وبوابة، اختبار الحدود والكسور والتقريب، ومنع إتمام أثر مالي غير مطابق. لا قياس خسارة حيّة.
- A05-G05: FastPay L32/L82 وIME Pay L47 تستخدم timeout غير محدود صراحة في cURL. خطر استمرار الطلب/احتجاز worker عند بطء المزود؛ حدود connect/request timeout ونتيجة unknown ثم reconcile آمن قبل retry. لا اختبارات اتصال حقيقي، ولا تعميم إعداد BasicCurl على كل الخدمات.
- A05-G06: Mollie L27/L40 يخزن/يقرأ مرجع الدفع في session؛ يلزم عقد مرجع محاولة دائم مربوط بالسجل المالي، مستقل عن جلسة المتصفح ويدعم الطلبات المتعددة والعودة بعد انتهاء الجلسة. لا تفاصيل استغلال أو ادعاء حادث مالي. D06 لتأكيد المصدر/الملكية/الحالة/المبلغ والعملة، A02-P01 للذرية وإعادة التنفيذ؛ لا تكرار IDs. بقية موصلات هذه الدفعة تحتاج عقد نتيجة موحدًا والتحقق من رد ناقص وحالات pending/failed/replay في A06.
- P-A05-01: خدمة مزود الشحن المستقبلية تستفيد من فصل initiate/query والمرجع الدائم والوحدات المالية والtimeout، لكن payment confirmation لا يساوي fulfillment success. لا استعمال session مرجعًا وحيدًا لمهمة شحن غير متزامنة. لا تعديل للمقترح التنفيذي أو التطبيق.
- cumulative 203/305 app PHP (102 متبقية)، Services 37/65 (28 متبقية: 21 Gateway +7 Payout)، Http 128/128، config 7/40، migrations 5 بالهدف. لا PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N11 — Gateway دفعة ثالثة (12 ملفًا)
ID A05-N11 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 079a91a5e60acd79c632ef537f4dc44f210d400b. observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. شجرة app المثبتة 4c44934fd70c31181bed7617050e4b6706f6a49e؛ طرح N02..N10 أعطى 28 Services متبقية. قرئت 12 ملفات كاملة وفحصت الدوال والاتصالات والمراجع والحالات؛ إعادة قراءة مركزة لبعض الدوال لتثبيت الدليل، لا احتساب مزدوج. split newline؛ لا AST ولا اتصال مالي حي. A05 لا يغلق A06.

| المسار | أسطر | الدلالة |
|---|---:|---|
| [app/Services/Gateway/mypay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/mypay/Payment.php#L1-L97) | 97 | prepareData L13–54 initiation/reference; ipn L58–95 scans pending deposits and queries status; A05-G07/G04 |
| [app/Services/Gateway/nagad/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/nagad/Payment.php#L1-L159) | 159 | prepareData L15–66 initialize/complete; ipn L70–112 maps states/verify; verifyPayment L115–128; refund L131–155 |
| [app/Services/Gateway/nowpayments/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/nowpayments/Payment.php#L1-L126) | 126 | prepareData L17–71 creates crypto payment/address/reference; ipn L74–124 pending deposits/status reconciliation; A05-G07/G08/G05 |
| [app/Services/Gateway/payeer/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/payeer/Payment.php#L1-L87) | 87 | prepareData L16–40 form/signature; ipn L43–84 financial callback/result; D06 |
| [app/Services/Gateway/paypal/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/paypal/Payment.php#L1-L58) | 58 | prepareData L11–20 view data; ipn L23–55 remote status/amount/currency and upgrade; D06 |
| [app/Services/Gateway/paystack/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/paystack/Payment.php#L1-L67) | 67 | prepareData L12–20 minor units/metadata; ipn L23–64 remote verification/result; A05-G04/D06 |
| [app/Services/Gateway/paytm/PayTM.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/paytm/PayTM.php#L1-L252) | 252 | L10–145 checksum/serialization helpers; L148–171 redirect/status/refund; L174–192/L227–249 transport; A05-G09 |
| [app/Services/Gateway/paytm/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/paytm/Payment.php#L1-L109) | 109 | prepareData L13–30 form; ipn L34–92 status query; getcURLRequest L95–104; D06/A05-G03 |
| [app/Services/Gateway/paytm/PaytmChecksum.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/paytm/PaytmChecksum.php#L1-L120) | 120 | L9–42 encrypt/decrypt; L45–73 generate/verify; L76–117 serialization/hash/padding; helper not product adapter |
| [app/Services/Gateway/payumoney/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/payumoney/Payment.php#L1-L80) | 80 | prepareData L9–43 form; ipn L46–77 financial result; D06 |
| [app/Services/Gateway/peachpayments/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/peachpayments/Payment.php#L1-L92) | 92 | prepareData L10–49 checkout reference; ipn L52–88 remote result; A05-G09/G04/G03 |
| [app/Services/Gateway/perfectmoney/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/perfectmoney/Payment.php#L1-L62) | 62 | prepareData L16–35 payment form; ipn L38–59 financial callback; D06 |

### نتائج العقود والمخاطر
- prepareData/ ipn في هذه الدفعة يخدمان تحصيل الدفع أو الاستعلام عن تسويته؛ Nagad يقدم verifyPayment/refund؛ PayTM وPaytmChecksum مساعدات اتصال وتوقيع لا عقد منتج. لا SKU mapping أو إرسال fulfillment مثبت في الملفات المقروءة. لا تعميم على الخدمات الباقية. BasicService::preparePaymentUpgradation يبقى نقطة مشتركة للأثر المالي (A02-P01/D06).
- A05-G07: MyPay L67–92 وNOWPayments L83–120 يجلبان مجموعة deposits معلقة ثم يعالجانها عبر foreach في ipn؛ لا تقسيم دفعات أو حد عدد ظاهر في تلك الاستعلامات. قد يتضخم زمن المعالجة والطلبات الخارجية مع تراكم السجلات؛ يجب فصل مصالحة دورية bounded عن معالجة رد واحد، مع قفل/idempotency ومراعاة نطاق الحساب المالي. لا نشر تفاصيل استغلال ولا اختبار حي.
- A05-G08: NOWPayments L90 يحتوي اختلافًا نصيًا في اسم عمود مرجع الدفع عن الاسم الذي يكتبه prepareData L61؛ تحقق من DDL/SQL المعزول قبل الجزم بخطأ query الفعلي؛ احتمال فشل المصالحة. اقترح توحيد اسم الحقل واختبار سجل اصطناعي مؤهل وغير مؤهل.
- A05-G09: مراجعة النقل الآمن في مساعد PayTM القديم وفي PeachPayments تبين عدم فرض تحقق TLS كامل في بعض الاتصالات. لا اعتماد قبل مراجعة النقل وحصر المستهلكين وإثبات تحقق الشهادة والاسم ورفض الاتصال غير الموثوق في بيئة اختبار فقط. لا تفاصيل تشغيل حساسة أو قيم اعتماد. D06/A06/A13؛ لا ادعاء وصول فعلي للمسارات أو تفعيلها.
- A05-G04 تحديث: MyPay L32 وPeachPayments L13 تقريب للوحدة الصحيحة، Paystack L16/L37–38 تحويل ×100؛ عقد العملة/البوابة يحتاج تحقق، لا حكم على كل تحويل. A05-G05 تحديث: NOWPayments L40/L101 timeout غير محدود صراحة. A05-G03 تحديث: تنوع نتائج بعض الفروع والمساعدات ومنها أخطاء نقل غير موحدة؛ D06 لتأكيد مصدر الرد والمبلغ والعملة والمرجع والحالة وعدم التكرار، لا IDs مكررة أو تفاصيل استغلال.
- P-A05-01: فصل الدفع عن fulfillment؛ عند تصميم الربط لا تعالج كل الطلبات المعلقة في طلب HTTP واحد، واستخدم queue مقيدة وreconcile ومرجعًا دائمًا ونتيجة unknown ومهلات محددة وعقد TLS آمن. لا تنفيذ.
- cumulative 215/305 app PHP (90 متبقية)، Services 49/65 (16 متبقية: 9 Gateway +7 Payout)، Http 128/128، config 7/40، migrations 5 بالهدف. لا PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N12 — إكمال Gateway (9 ملفات)
ID A05-N12 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 4e06277dcd74a961bf441bc205d4e721c220d609. observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. شجرة app 4c44934fd70c31181bed7617050e4b6706f6a49e؛ طرح قائمة N02..N11 أعطى 16 Services متبقية (9 Gateway و7 Payout). قرئت آخر 9 ملفات Gateway كاملة وفحصت الدوال والاتصال والمبالغ والمراجع والحالات؛ لا احتساب إعادة القراءة. split newline؛ لا AST ولا اتصال مالي حي. مسح Gateway مكتمل ضمن A05 فقط، لا قبول A06.

| المسار | أسطر | الدلالة |
|---|---:|---|
| [app/Services/Gateway/razorpay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/razorpay/Payment.php#L1-L72) | 72 | prepareData L11–49 SDK order/form; ipn L52–69 payment confirmation and upgrade; D06/A05-G04 |
| [app/Services/Gateway/shkeeper/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/shkeeper/Payment.php#L1-L97) | 97 | prepareData L11–55 crypto request/address/QR; ipn L58–94 invoice query and upgrade; response-shape review A05-G03 |
| [app/Services/Gateway/skrill/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/skrill/Payment.php#L1-L54) | 54 | prepareData L18–37 payment form; ipn L40–51 financial callback and upgrade; D06 |
| [app/Services/Gateway/stripe/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/stripe/Payment.php#L1-L69) | 69 | prepareData L12–40 checkout session and amount; ipn L43–66 payment result and upgrade; A05-G04/D06 |
| [app/Services/Gateway/swagger/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/swagger/Payment.php#L1-L69) | 69 | prepareData L11–56 payment initiation; ipn L59–66 deposit lookup and confirmation; currency contract A05-G10 |
| [app/Services/Gateway/toyyibpay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/toyyibpay/Payment.php#L1-L86) | 86 | prepareData L16–58 creates bill and stores reference; ipn L62–83 delegates verification to trait; D06/A05-G03 |
| [app/Services/Gateway/twocheckout/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/twocheckout/Payment.php#L1-L54) | 54 | prepareData L10–28 payment form; ipn L31–51 deposit lookup/confirmation/result; D06 |
| [app/Services/Gateway/uddoktapay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/uddoktapay/Payment.php#L1-L109) | 109 | prepareData L9–57 payment initiation; ipn L60–106 verification and upgrade; explicit timeout L33/L76; D06 |
| [app/Services/Gateway/voguepay/Payment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Gateway/voguepay/Payment.php#L1-L49) | 49 | prepareData L11–25 payment view data; ipn L28–46 remote status and financial confirmation; D06/A04-UI07 |

### نتائج العقود والمخاطر
- جميع ملفات الدفعة خدمات تحصيل/تأكيد دفع؛ prepareData ينشئ checkout أو invoice/payment request أو form، وipn يعالج نتيجة مالية عبر BasicService::preparePaymentUpgradation. Shkeeper يستعلم عن invoice مالية وليس كتالوج منتجات رقمية؛ ToyyibPay يمر عبر trait للتحقق؛ لا عقد توريد SKU أو fulfillment attempt مثبت.
- A05-G04 تحديث: Stripe L15 يقرب payable_amount للوحدة الصحيحة قبل تحويل ×100، وSwagger L15 وL63 يستخدمان وحدات صحيحة، وRazorpay L17 وToyyibPay L27 يعتمدان ×100 بصيغ تقريب مختلفة. يلزم عقد decimal/minor unit موحد لكل عملة وبوابة، لا افتراض كل تحويل خطأ ولا إثبات خسارة. A05-G10: Swagger L16 يستعمل معرف طريقة الدفع لحقل العملة بينما مسار التأكيد L63 يعتمد gateway_currency؛ تحقق من عقد مزود العملة وحقول Deposit الفعلية قبل الجزم بالأثر. اقترح mapping صريح واختبارات fake/DDL.
- A05-G03 تحديث: Shkeeper L44–55/L81–94 وToyyibPay L43–58/L69–83 يحتاجان تحقق شكل الرد الناقص ونتيجة موحدة في جميع الفروع. UddoktaPay L33/L76 يضبط timeout صريحًا؛ لا تعميم A05-G05 على كل البوابات، ولا إثبات كفاية مهلة واحدة. D06 تحديث نطاق تأكيد المصدر/المرجع/المبلغ/العملة والحالة وعدم تكرار الأثر؛ لا تفاصيل استغلال أو قيم اعتماد. A04-UI07 (VoguePay) يبقى متعلقًا بتوافق UI والعقد، لا يغلق بمجرد قراءة adapter.
- Gateway 45/45 ملفات PHP ممسوحة ضمن N09..N12 (12+12+12+9؛ تشمل مساعدين لا 45 مزودًا مستقلاً). لا عقد supplier fulfillment مثبت فيها؛ لا نفي عالمي قبل بقية app/schema/config والـruntime. P-A05-01: فصل payment confirmation عن fulfillment، مرجع دائم، money object واضح، عقد رد صارم، reconcile قبل retry؛ لا تنفيذ.
- cumulative 224/305 app PHP (81 متبقية)، Services 58/65 (7 Payout متبقية)، Http 128/128، config 7/40، migrations 5 بالهدف. لا PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N13 — إكمال Services: Payout (7 ملفات)
ID A05-N13 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent e5d942e690ba7fa7f226bef5c84aabf5ccf30069. observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. شجرة app 4c44934fd70c31181bed7617050e4b6706f6a49e، 305 PHP. عدّ المسارات المدرجة صراحة في bullet/table لا كل ذكر سياقي: 224 فريدة قبل الدفعة، 81 متبقية؛ ذكر Currency model سابقًا كان دليلًا سياقيًا لا scan جديد. قرئت 7 ملفات Payout كاملة وفحصت الدوال/الاتصال/النتائج، وأعيدت قراءة نطاقات المستهلكين لتثبيت العقد دون احتساب مزدوج. split newline؛ لا AST أو اتصال مالي حي.

| المسار | أسطر | الدلالة |
|---|---:|---|
| [app/Services/Payout/binance/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/binance/Card.php#L1-L128) | 128 | payouts L12–72 signed withdrawal; getStatus L74–109 withdrawal history; buildQuery L113–125; amount integer conversion A05-G04 |
| [app/Services/Payout/coinbase/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/coinbase/Card.php#L1-L55) | 55 | payouts L11–40 signed financial transfer via Http; getHeaders L43–53; immediate result contract A06 |
| [app/Services/Payout/flutterwave/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/flutterwave/Card.php#L1-L107) | 107 | getBank L13–43; payouts L45–83 transfer with bank/form fields; webhook L85–104 local status update; A05-G04 |
| [app/Services/Payout/paypal/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/paypal/Card.php#L1-L92) | 92 | payouts L13–68 batch transfer; webhook L71–90 status update; data contract A05-W01 |
| [app/Services/Payout/paystack/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/paystack/Card.php#L1-L142) | 142 | getBank L12–46; payouts L48–92 recipient/transfer; createRecipient L94–121; webhook L123–140; A05-W01 |
| [app/Services/Payout/perfectmoney/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/perfectmoney/Card.php#L1-L66) | 66 | payouts L10–64 financial transfer and result; immediate completion path A06 |
| [app/Services/Payout/razorpay/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/razorpay/Card.php#L1-L163) | 163 | payouts L13–69 contact/fund/transfer; createContact L71–103; createFund L105–134; webhook L136–160; A05-W01/W02 |

### عقود السحب وحدودها
- [Admin/PayoutLogController L213–261](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PayoutLogController.php) يستدعي Card::payouts ديناميكيًا حسب PayoutMethod.code؛ ينتظر status/data عند الفشل وresponse_id لبعض النجاح، ويستكمل يدويًا أو عبر Coinbase/PerfectMoney، وبقية البوابات يحفظ المرجع. [User/PayoutController L573–589](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/PayoutController.php) مسار تلقائي آخر يحتاج إثبات تكافؤ النتيجة والحفظ. [PaymentController L115–122](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/PaymentController.php) يوجه webhook ديناميكيًا؛ حصر التسجيلات والحراسة A06/A07، لا إثبات callback متاح أو مفعل. تتبع Binance history في A13 قبل الادعاء بوجود مصالحة مجدولة. Card هنا اسم adapter للسحب وليس بطاقة شحن أو SKU.
- [Payout model L13–14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Payout.php) و[User/PayoutController L243–298/L358–399/L467–540](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/PayoutController.php) يثبتان information/field_value وpayout_currency_code في مسار الكتابة الحالي. PayPal L16/L28–30/L48 وPaystack L69–70 وRazorpay L39–42 تقرأ أسماء/بنية موروثة مختلفة؛ A05-W01، احتمال عدم توفر قيمة أو خطأ تحويل؛ DDL وaccessors/dynamic consumers بحاجة قبول A12. قراءة Model هنا محددة لعقد السحب ولا تحتسبه مسحًا جديدًا.
- Razorpay createContact L71–103 يعيد نوعًا غير موحد عند وجود contact سابق مقارنة بإنشائه، بينما payouts L22–31 يستهلك status/data؛ A05-W02. اختبر contact جديد/قائم ببيانات اصطناعية. A05-W03: انتقالات webhook والردود المالية في Flutterwave/PayPal/Paystack/Razorpay تحتاج تعريفًا موحدًا للحالات وآثار الرصيد ومصالحة refund/failure بشكل ذري؛ لا خطوات استغلال أو بيانات مالية؛ تحقق دفاعي من المصدر والمرجع والانتقال ومنع التكرار ضمن D06/A02-P01/P02. حالات 6 في adapters مقابل عرض admin للحالات 0..3 يحتاج A08، ولا نفي وجود مستهلك آخر.
- A05-G04 تحديث: Binance L32 وFlutterwave L66 وPaystack L70 وRazorpay L42 تستعمل تحويل integer؛ عقد وحدة العملة بما فيها الكسور يجب التحقق منه قبل أي سحب. A05-G03 تحديث: contract status/data/response_id موحد لازم، لا اعتبار acceptance الخارجي تسوية نهائية. لا نشر قيم اعتماد أو بيانات وجهات.
- P-A05-01: فصل payout وpayment عن supplier fulfillment، ومرجع دائم وحالة pending/unknown/reconcile وعدم تكرار الأثر المالي. لم يظهر عقد منتجات في Services 65/65 بعد مسحها، لا نفي عالمي قبل بقية app/config/migrations/DDL وruntime.
- cumulative 231/305 app PHP (74 متبقية)، Services 65/65 (45 Gateway +7 Payout +13 أخرى)، Http 128/128، config 7/40، migrations 5 بالهدف. المتبقي حسب الشجرة وقائمة المسح الصريحة: 50 Models، 2 Providers، 6 Events، 1 Exceptions، 3 Exports، 3 Imports، 3 Mail، 2 Rules، 3 Scopes، 1 Translation. لا PHP/DB/HTTP/queue/browser؛ A05 PARTIAL.

## A05-N14 — Models دفعة أولى (12 ملفًا) وتوثيق وظيفي
ID A05-N14 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 802aaf41c55d61af5f557edc6898d1d0aad48d81 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 231 مسارًا صريحًا قبل الدفعة؛ 74 متبقية. قراءة 12 نموذجًا كاملة، وفحص عقدها الطبيعي والحقول/العلاقات/الأحداث والمستهلكين وأثر التعديل؛ إعادة قراءة المتحكمات والـtrait/helper/cron للسياق لا تدخل العدد. [المرجع الوظيفي](../04-modules/models/core-admin-content-catalog.md) يربط الوثائق الموجودة بدل نسخها. 
| المسار | أسطر split newline | الوظيفة / الدلالة |
|---|---:|---|
| [app/Models/ActivityLog.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ActivityLog.php#L1-L18) | 19 | سجل نشاط polymorphic؛ activityable؛ Admin.activities؛ المستهلكون الآخرون والحفظ A07/A12 |
| [app/Models/Admin.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Admin.php#L1-L91) | 92 | هوية الإدارة وrole/notifications/activities/chat/profile وpresence؛ serialization؛ A07/A11 |
| [app/Models/BasicControl.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/BasicControl.php#L1-L29) | 30 | إعدادات مشتركة؛ metaKeywords accessor، ConfigureSetting invalidation؛ A09/A13 |
| [app/Models/Blog.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Blog.php#L1-L27) | 28 | رأس المقال وSEO وdetails/category؛ A09/A12 |
| [app/Models/BlogCategory.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/BlogCategory.php#L1-L18) | 19 | تصنيف المقالات؛ fillable name/slug؛ blogs hasMany |
| [app/Models/BlogDetails.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/BlogDetails.php#L1-L21) | 22 | تفاصيل لغة المقال؛ Translatable global scope؛ blog_id |
| [app/Models/Campaign.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Campaign.php#L1-L13) | 14 | إعداد حملة؛ guarded id؛ Controller/cron يطبقان قواعد الأعمال |
| [app/Models/Card.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Card.php#L1-L97) | 98 | منتج بطاقة؛ soft delete/slug/activeServices/code count/cache/SEO؛ وثيقة Card القائمة |
| [app/Models/CardService.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/CardService.php#L1-L80) | 81 | خدمة/مخزون/خصم/campaign snapshots/image upload؛ وثيقة قائمة |
| [app/Models/Category.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Category.php#L1-L59) | 60 | أقسام card/top_up؛ live counts/soft delete/cache/scopes؛ وثيقة قائمة |
| [app/Models/Code.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Code.php#L1-L24) | 25 | مخزون رمز polymorphic؛ serviceWise وcodeable؛ وثيقة قائمة |
| [app/Models/Content.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Content.php#L1-L21) | 22 | رأس قسم محتوى single/multiple؛ media object؛ contentDetails؛ A09 |

لا عقد توريد خارجي في هذه الدفعة؛ ActivityLog/Admin/BasicControl/Blog/Content/Campaign والكتالوج كيانات محلية، لا تجعل تشابه اسم model/feature إثبات إتاحة. Blog::category يستنتج category_id من اسم العلاقة، متسق مبدئيًا مع متحكم الإدارة والعلاقة العكسية؛ تحقق DDL وEloquent معزول. لا مشكلة جديدة مؤكدة في هذه الدفعة. المستهلكون غير المحصورين وschema/UI/RTL لاحقًا. cumulative 243/305 app (62 متبقية)، Models 16/54 (38 متبقية)، Services 65/65، Http 128/128، config 7/40، migrations 5 بالهدف. لا PHP/DB/HTTP/queue/browser. A05 PARTIAL.

## A05-N15 — Models دفعة ثانية (12 ملفًا)
ID A05-N15 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 068ad597e109b06a6646a2424f9f44bd19a63f42 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. قرئت النماذج كاملة؛ المستهلكون المعاد قراءتهم سياق لا احتساب مزدوج. [العقود الوظيفية](../04-modules/models/content-finance-settings-notifications.md).
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [app/Models/ContentDetails.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ContentDetails.php#L1-L24) | 25 | تفاصيل المحتوى لكل لغة؛ cast object وعلاقة Content وglobal scope |
| [app/Models/Coupon.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Coupon.php#L1-L61) | 62 | أهلية القسيمة والخصم وحالة الوقت؛ Order |
| [app/Models/Currency.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Currency.php#L1-L13) | 14 | سجل عملة وسعر صرف؛ guarded id |
| [app/Models/Deposit.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Deposit.php#L1-L109) | 110 | محاولة الدفع/الإيداع؛ العلاقات والرقم والكاش والتنظيف |
| [app/Models/FileStorage.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/FileStorage.php#L1-L15) | 16 | إعداد وسيط التخزين وparameters array |
| [app/Models/FireBaseToken.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/FireBaseToken.php#L1-L18) | 19 | رمز جهاز polymorphic للإشعارات |
| [app/Models/Gateway.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Gateway.php#L1-L64) | 65 | إعداد بوابة دفع وscopes وتصنيف وعملات |
| [app/Models/InAppNotification.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/InAppNotification.php#L1-L28) | 29 | إشعار داخل التطبيق ومالك polymorphic وتاريخ عرض |
| [app/Models/Kyc.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Kyc.php#L1-L21) | 22 | قالب تحقق هوية ديناميكي وعلاقته بطلبات المستخدم |
| [app/Models/Language.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Language.php#L1-L60) | 61 | سجل لغة وتفضيل وRTL وعلاقات تفاصيل وقوالب |
| [app/Models/MaintenanceMode.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/MaintenanceMode.php#L1-L13) | 14 | محتوى صفحة الصيانة منفصل عن مفتاح التفعيل |
| [app/Models/ManageMenu.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ManageMenu.php#L1-L23) | 24 | القوائم المرتبة لكل ثيم وإبطال cache عند الحفظ |
لا عقد توريد جديد مثبت؛ Gateway/Deposit ماليات، Coupon/Currency محليان، بقية النماذج محتوى/إدارة/إشعارات. A05-M01 فجوة تهيئة/حفظ الصيانة؛ A03-W04/S06/A05-F01/A04-O05 تحديث سياق فقط، لا تكرار. A07/A11 ملكية وعزل الإشعارات وA08/A09/A12/A13 للمستهلكين والبيانات والاختبار. cumulative 255/305 app (50 متبقية)، Models 28/54 (26 متبقية)، Http 128/128، Services 65/65، config 7/40، migrations 5 بالهدف. لا PHP/DB/HTTP/queue/browser. A05 PARTIAL.

## A05-N16 — Models دفعة ثالثة
ID A05-N16 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent f8af7085f97c4271bd76755cf9eeb3d9d56a5237 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../04-modules/models/order-page-notification-payout-role.md). 12 قراءة كاملة؛ Order وOrderDetail محسوبان N02؛ 10 ملفات جديدة فقط.
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [app/Models/ManualSmsConfig.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ManualSmsConfig.php#L1-L14) | 15 | إعداد إرسال SMS يدوي |
| [app/Models/NotificationSettings.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/NotificationSettings.php#L1-L25) | 26 | تفضيلات قنوات الإشعار لكل مالك |
| [app/Models/NotificationTemplate.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/NotificationTemplate.php#L1-L51) | 52 | اختيار القالب حسب اللغة والجمهور |
| [app/Models/Order.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Order.php#L1-L80) | 81 | رأس الطلب وعلاقاته والمرجع؛ دليل مكمل لا احتساب جديد |
| [app/Models/OrderDetail.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/OrderDetail.php#L1-L37) | 38 | لقطة تفاصيل الطلب وعلاقة polymorphic؛ دليل مكمل لا احتساب جديد |
| [app/Models/Page.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Page.php#L1-L40) | 41 | رأس صفحة وSEO وعلاقة التفاصيل |
| [app/Models/PageDetail.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/PageDetail.php#L1-L30) | 31 | تفاصيل صفحة حسب اللغة والأقسام |
| [app/Models/Payout.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Payout.php#L1-L102) | 103 | سجل سحب ومرجع وحالة وكاش |
| [app/Models/PayoutMethod.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/PayoutMethod.php#L1-L28) | 29 | تعريف وسيلة سحب ومبالغ وإعدادات |
| [app/Models/RazorpayContact.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/RazorpayContact.php#L1-L13) | 14 | ربط جهة اتصال بالسحب |
| [app/Models/Review.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Review.php#L1-L23) | 24 | تقييم منتج ومالك polymorphic |
| [app/Models/Role.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Role.php#L1-L22) | 23 | دور وصلاحيات وعلاقة الموظفين |
لا عقد توريد جديد مثبت. A05-M02–M05 مخاطر مشروطة، W02 توسيع؛ A04-O08/A02-P01 مراجع سابقة. cumulative 265/305 app (40 متبقية)، Models 38/54 (16 متبقية)، Http 128/128، Services 65/65، config 7/40، migrations 5 بالهدف. لا تشغيل؛ A05 PARTIAL.

## A05-N17 — Models دفعة رابعة
ID A05-N17 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent f9b90ec71fc578147ecc3f7d0850580167bdd854 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../04-modules/models/marketplace-support-transactions.md). 12 قراءة جديدة كاملة.
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [app/Models/SellPost.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPost.php#L1-L126) | 127 | إعلان بيع حساب، حالات ووسائط وعروض |
| [app/Models/SellPostCategory.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostCategory.php#L1-L49) | 50 | تصنيف ونموذج ديناميكي وإعلانات نشطة |
| [app/Models/SellPostCategoryDetail.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostCategoryDetail.php#L1-L18) | 19 | اسم تصنيف لكل لغة |
| [app/Models/SellPostChat.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostChat.php#L1-L37) | 38 | رسالة محادثة عرض |
| [app/Models/SellPostOffer.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostOffer.php#L1-L46) | 47 | عرض شراء ومحادثاته |
| [app/Models/SellPostPayment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostPayment.php#L1-L34) | 35 | دفع سوق الحسابات وربط البائع |
| [app/Models/SmsControl.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SmsControl.php#L1-L17) | 18 | سجل مرشح لإعداد SMS |
| [app/Models/Subscriber.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Subscriber.php#L1-L11) | 12 | اشتراك قائمة بريدية |
| [app/Models/SupportTicket.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicket.php#L1-L47) | 48 | تذكرة دعم وحالتها وآخر رسالة |
| [app/Models/SupportTicketAttachment.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicketAttachment.php#L1-L24) | 25 | مرفق رسالة دعم ومرجع التخزين |
| [app/Models/SupportTicketMessage.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicketMessage.php#L1-L29) | 30 | رسالة دعم وعلاقة الإدارة والمرفقات |
| [app/Models/Transaction.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Transaction.php#L1-L69) | 70 | سجل حركة مالية ومرجع وترجمة الوصف |
لا عقد توريد جديد مثبت؛ A05-M06–M10 فجوات مصدرية مشروطة، S01/SMS01/SMS02/A04-O07 تحديث سياق فقط. cumulative 277/305 app (28 متبقية)، Models 50/54 (4 متبقية)، Http 128/128، Services 65/65، config 7/40، migrations 5 بالهدف. لا تشغيل؛ A05 PARTIAL.

## A05-N18 — إتمام مسح Models/Providers/Events
ID A05-N18 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 736df29017453a2d013c51a7c3bda0baf78d4171 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../04-modules/models/user-identity-broadcast.md). 12 قراءة جديدة كاملة.
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [app/Models/User.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/User.php#L1-L154) | 155 | حساب العميل والعلاقات والحضور والتسلسل |
| [app/Models/UserKyc.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/UserKyc.php#L1-L37) | 38 | طلب تحقق هوية وعلاقات وكاش |
| [app/Models/UserLogin.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/UserLogin.php#L1-L14) | 15 | سجل تسجيل الدخول ومعلومات الجهاز |
| [app/Models/UserTracking.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/UserTracking.php#L1-L15) | 16 | سجل تتبع النشاط وعلاقة المستخدم |
| [app/Providers/AuthServiceProvider.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/AuthServiceProvider.php#L1-L26) | 27 | تهيئة التفويض دون policy mapping محلي |
| [app/Providers/BroadcastServiceProvider.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/BroadcastServiceProvider.php#L1-L19) | 20 | تسجيل مسارات وقنوات البث |
| [app/Events/AdminNotification.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Events/AdminNotification.php#L1-L35) | 36 | حدث إشعار إدارة فوري |
| [app/Events/OfferChatNotification.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Events/OfferChatNotification.php#L1-L32) | 33 | حدث محادثة عرض فوري |
| [app/Events/UpdateAdminNotification.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Events/UpdateAdminNotification.php#L1-L33) | 34 | حدث تحديث إشعارات الإدارة |
| [app/Events/UpdateOfferChatNotification.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Events/UpdateOfferChatNotification.php#L1-L36) | 37 | حدث تحديث محادثة العرض |
| [app/Events/UpdateUserNotification.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Events/UpdateUserNotification.php#L1-L30) | 31 | حدث تحديث إشعارات العميل |
| [app/Events/UserNotification.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Events/UserNotification.php#L1-L27) | 28 | حدث إشعار العميل الفوري |
جرد البقية بالشجرات الفرعية ومطابقة مسارات جدول المسح: 16 ملفًا Exceptions/Handler.php، Exports/CardServiceExport.php، Exports/CodeExport.php، Exports/TopUpServiceExport.php، Imports/CardServiceImport.php، Imports/CodeImport.php، Imports/TopUpServiceImport.php، Mail/SendMail.php، Mail/TestMail.php، Mail/sendTestMail.php، Rules/AlphaDashWithoutSlashes.php، Rules/PhoneLength.php، Scopes/EnsureCardIdScope.php، Scopes/EnsureCategoryIdScope.php، Scopes/EnsureTopUpIdScope.php، Translation/CatalogLoader.php. لا عقد توريد جديد مثبت. A05-M11/M12 مخاطر مصدرية، M08 توسعة، Q06/A05-S01/M02 قائمة. cumulative 289/305 app، Models 54/54، Providers 5/5، Events 6/6، Http 128/128، Services 65/65، config 7/40، migrations 5 بالهدف. لا تشغيل؛ A05 PARTIAL.

## A05-N19 — Imports/Exports/Rules/Scopes/Exceptions
ID A05-N19 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 63bd53d6bb9a6b4b42b931879403df7da646adea | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../04-modules/controllers/import-export-validation-scopes.md). 12 قراءة كاملة، 7 سجلات registry سابقة تستكمل بلا تكرار؛ لم تدخل هذه الملفات مقام A05 سابقًا.
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [app/Exceptions/Handler.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Exceptions/Handler.php#L1-L30) | 31 | معالج استثناءات Laravel |
| [app/Exports/CardServiceExport.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Exports/CardServiceExport.php#L1-L55) | 56 | تقرير خدمات البطاقات |
| [app/Exports/CodeExport.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Exports/CodeExport.php#L1-L45) | 46 | تقرير مخزون الأكواد |
| [app/Exports/TopUpServiceExport.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Exports/TopUpServiceExport.php#L1-L56) | 57 | تقرير خدمات الشحن |
| [app/Imports/CardServiceImport.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Imports/CardServiceImport.php#L1-L45) | 46 | استيراد فئات البطاقة |
| [app/Imports/CodeImport.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Imports/CodeImport.php#L1-L43) | 44 | استيراد أكواد المخزون |
| [app/Imports/TopUpServiceImport.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Imports/TopUpServiceImport.php#L1-L46) | 47 | استيراد فئات الشحن |
| [app/Rules/AlphaDashWithoutSlashes.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Rules/AlphaDashWithoutSlashes.php#L1-L26) | 27 | تحقق slug الصفحة |
| [app/Rules/PhoneLength.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Rules/PhoneLength.php#L1-L51) | 52 | تحقق طول الهاتف حسب رمز الدولة |
| [app/Scopes/EnsureCardIdScope.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Scopes/EnsureCardIdScope.php#L1-L15) | 16 | إضافة card_id إلى الإسقاط |
| [app/Scopes/EnsureCategoryIdScope.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Scopes/EnsureCategoryIdScope.php#L1-L15) | 16 | إضافة category_id إلى الإسقاط |
| [app/Scopes/EnsureTopUpIdScope.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Scopes/EnsureTopUpIdScope.php#L1-L15) | 16 | إضافة top_up_id إلى الإسقاط |
لا عقد توريد خارجي جديد مثبت؛ A05-M13–M16 ملاحظات مصدرية، M02-I04/A03-S04/S05 قائمة. cumulative 301/305 app؛ 4 متبقية Mail/SendMail.php, Mail/TestMail.php, Mail/sendTestMail.php, Translation/CatalogLoader.php. لا تشغيل؛ A05 PARTIAL.

## A05-N20 — إتمام المسح الموجه لـ app والبريد ومحمل الترجمة
ID A05-N20 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent de8f9d59c9641d4b83703b7bfae81bef1b6c1be4 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../04-modules/controllers/mail-localization-loader.md). 4 قراءة كاملة.
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [app/Mail/SendMail.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Mail/SendMail.php#L1-L44) | 45 | رسالة الإشعار العامة وتثبيت locale |
| [app/Mail/TestMail.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Mail/TestMail.php#L1-L54) | 55 | رسالة اختبار Mailgun مرشحة |
| [app/Mail/sendTestMail.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Mail/sendTestMail.php#L1-L68) | 69 | رسالة اختبار إعداد البريد للإدارة |
| [app/Translation/CatalogLoader.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Translation/CatalogLoader.php#L1-L37) | 38 | غلاف محمل ترجمة JSON |
مسح app 305/305 (المقام الموجه فقط)، config 7/40؛ جرد 33 ملفًا غير مقروءة في مقام المسح في الوثيقة. A05-M17/18 مشروطتان، M02 قائمة. لا عقد مورد جديد مثبت ولا تشغيل؛ A05 PARTIAL.

## A05-N21 — إعدادات البنية التحتية والأمان
ID A05-N21 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 8a3468edb293995ddc65633a009a77c02e7eb902 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../09-settings/infrastructure-config-contracts.md). 10 قراءات كاملة.
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [config/auth.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/auth.php#L1-L130) | 131 | guards/providers/reset brokers |
| [config/session.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/session.php#L1-L201) | 202 | الجلسة والكوكيز |
| [config/sanctum.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/sanctum.php#L1-L67) | 68 | مصادقة API |
| [config/cors.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/cors.php#L1-L34) | 35 | سياسة طلبات المتصفح عبر origins |
| [config/hashing.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/hashing.php#L1-L52) | 53 | تجزئة كلمات المرور |
| [config/cache.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/cache.php#L1-L111) | 112 | مخازن cache والأقفال |
| [config/database.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/database.php#L1-L151) | 152 | اتصالات DB وRedis |
| [config/filesystems.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/filesystems.php#L1-L113) | 114 | أقراص الملفات وروابطها |
| [config/logging.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/logging.php#L1-L131) | 132 | قنوات التسجيل والاحتفاظ |
| [config/broadcasting.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/broadcasting.php#L1-L71) | 72 | ناقل بث الأحداث |
app 305/305، config 17/40؛ 23 متبقية. A05-M19–M24 مشروطة، لا عقد مورد جديد مثبت ولا تشغيل. A05 PARTIAL.

## A05-N22 — إعدادات الإشعارات والهوية الخارجية واللغة
ID A05-N22 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 01c806b21fc94fecf46629b7072e4cb1262bf654 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../09-settings/notification-localization-config-contracts.md). 9 قراءات كاملة.
| المسار | أسطر split newline | الوظيفة |
|---|---:|---|
| [config/SMSConfig.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/SMSConfig.php#L1-L29) | 30 | إعداد قنوات SMS وحقول اللوحة |
| [config/mail.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/mail.php#L1-L144) | 145 | ناقل البريد وfailover |
| [config/mailconfig.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/mailconfig.php#L1-L34) | 35 | مخطط إعداد مزودي البريد |
| [config/firebase.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/firebase.php#L1-L18) | 19 | push وإشعارات الواجهة |
| [config/infobip.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/infobip.php#L1-L56) | 57 | إعداد SDK Infobip |
| [config/google.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/google.php#L1-L7) | 8 | reCAPTCHA |
| [config/socialite.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/socialite.php#L1-L5) | 6 | مفاتيح تفعيل OAuth |
| [config/translateconfig.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/translateconfig.php#L1-L14) | 15 | موصل الترجمة Azure |
| [config/languages.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/languages.php#L1-L436) | 437 | قائمة رموز اللغات والدول |
app 305/305، config 26/40؛ 14 متبقية. A05-M25–M30 مشروطة، SMS01/02/D06/L01 قائمة. لا عقد مورد جديد مثبت ولا تشغيل. A05 PARTIAL.

## A05-N23 — إعدادات المحتوى والعرض والوسائط والتحقق
ID A05-N23 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent f336a1b204ee359d9423dff30f847acc81e33f03 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../09-settings/content-presentation-config-contracts.md). 9 قراءات كاملة.
| المسار | آخر سطر مصدر | الوظيفة |
|---|---:|---|
| [config/contents.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/contents.php#L1-L677) | 677 | مخطط أقسام المحتوى للثيمين |
| [config/country.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/country.php#L1-L1635) | 1635 | دليل الدول والهواتف والأعلام |
| [config/datatables.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/datatables.php#L1-L127) | 127 | محركات الجداول والبحث والتسلسل |
| [config/dateformat.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/dateformat.php#L1-L26) | 26 | خيارات تنسيق التاريخ |
| [config/filelocation.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/filelocation.php#L1-L140) | 140 | مسارات وأبعاد الملفات |
| [config/image.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/image.php#L1-L20) | 20 | محرك معالجة الصور |
| [config/purify.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/purify.php#L1-L95) | 95 | تنقية HTML وCSS |
| [config/themes.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/themes.php#L1-L11) | 11 | تعريف الثيمين ومعايناتهما |
| [config/view.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/view.php#L1-L36) | 36 | مسارات Blade والكاش المترجم |
app 305/305، config 35/40؛ 5 متبقية. 26 مفاتيح محتوى و2 مساعدة. A05-M31–M36 مشروطة، M15/M23/A03-C02 قائمة. لا عقد مورد جديد مثبت ولا تشغيل. A05 PARTIAL.

## A05-N24 — إتمام config وجرد migrations
ID A05-N24 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent ef0f07f30bec277a67ba52ec32d05266bb2843d9 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود](../09-settings/payout-demo-install-config-contracts.md). 5 قراءات كاملة.
| المسار | آخر سطر مصدر | الوظيفة |
|---|---:|---|
| [config/banks.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/banks.php#L1-L262) | 262 | مخطط حقول السحب البنكي |
| [config/demo.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/demo.php#L1-L4) | 4 | مفتاح وضع العرض |
| [config/requirements.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/requirements.php#L1-L18) | 18 | متطلبات التثبيت |
| [config/test.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/test.php#L1-L584) | 584 | قائمة عبارات إنجليزية |
| [config/withdrawaldays.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/withdrawaldays.php#L1-L9) | 9 | أيام إتاحة السحب |
app 305/305، config 40/40؛ migrations 5/60 (55 متبقية) وinstall.sql حصر metadata. [الجرد](../03-database/migration-inventory-a05.md). A05-M37–39 مشروطة، D02/W02/W03 قائمة. لا عقد مورد جديد مثبت ولا تشغيل. A05 PARTIAL.

## A05-N25 — الترحيلات والـDDL: الهوية والإعدادات والدعم
ID A05-N25 | 2026-12-02 UTC | PARTIAL / STATIC_ONLY_TARGETED_SCAN | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent ca29e4bda4a05e61de4f176272c0848a5c41cace | observed 55e286591ac09b60129153c364212d4d5f1067aa. [العقود والحقول](../03-database/TABLES.md). 12 قراءة كاملة.
| المسار | آخر سطر مصدر | الوظيفة |
|---|---:|---|
| [database/migrations/2014_10_12_000000_create_users_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2014_10_12_000000_create_users_table.php#L1-L62) | 62 | هوية العميل والمحفظة والتحقق واللغة |
| [database/migrations/2014_10_12_100000_create_password_reset_tokens_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2014_10_12_100000_create_password_reset_tokens_table.php#L1-L27) | 27 | رموز استعادة الحساب |
| [database/migrations/2014_10_12_100000_create_password_resets_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2014_10_12_100000_create_password_resets_table.php#L1-L32) | 32 | مخطط استعادة قديم؛ المستهلك الحالي غير مثبت |
| [database/migrations/2019_08_19_000000_create_failed_jobs_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2019_08_19_000000_create_failed_jobs_table.php#L1-L32) | 32 | تسجيل مهام queue الفاشلة |
| [database/migrations/2019_12_14_000001_create_personal_access_tokens_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2019_12_14_000001_create_personal_access_tokens_table.php#L1-L33) | 33 | رموز Sanctum وحالة استخدامها |
| [database/migrations/2023_06_07_064911_create_admins_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_07_064911_create_admins_table.php#L1-L39) | 39 | حساب الإدارة والصلاحيات والحضور |
| [database/migrations/2023_06_10_061241_create_basic_controls_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_10_061241_create_basic_controls_table.php#L1-L80) | 80 | إعدادات الهوية والمال والمميزات والإشعارات |
| [database/migrations/2023_06_10_123329_create_file_storages_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_10_123329_create_file_storages_table.php#L1-L32) | 32 | تعريف مزودي الملفات والتهيئة |
| [database/migrations/2023_06_17_085447_create_languages_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_17_085447_create_languages_table.php#L1-L34) | 34 | اللغة واتجاهها وحالتها |
| [database/migrations/2023_06_20_080624_create_support_tickets_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_20_080624_create_support_tickets_table.php#L1-L31) | 31 | تذاكر الدعم وحالتها |
| [database/migrations/2023_06_20_080731_create_support_ticket_messages_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_20_080731_create_support_ticket_messages_table.php#L1-L29) | 29 | ردود التذاكر وهوية الإدارة |
| [database/migrations/2023_06_20_080833_create_support_ticket_attachments_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_20_080833_create_support_ticket_attachments_table.php#L1-L29) | 29 | مرفقات الرسائل ومكان تخزينها |
app 305/305، config 40/40، migrations 17/60؛ 43 متبقية. 12 DB و205 COLUMN جديدة من DDL المحدد. A05-M40–43 مشروطة. لا عقد مورد جديد مثبت ولا تشغيل. A05 PARTIAL.

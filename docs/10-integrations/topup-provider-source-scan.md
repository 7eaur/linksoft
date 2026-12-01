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

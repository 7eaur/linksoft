# P-A05-01 — تصور معماري متعدد المزودين (مقترح فقط)
ID P-A05-01 | source_sha b405dd9107583929ea280e091a945f0ced4ccba8 | date 2026-12-02 | المالك التحليل الهندسي | PROPOSED / NOT IMPLEMENTED.
[الأدلة الحالية](../10-integrations/topup-provider-readiness.md) · [مسح N02](../10-integrations/topup-provider-source-scan.md) · [المشكلات](../KNOWN-ISSUES.md). أسماء الجداول والوظائف والحالات التالية مقترحات، ليست موجودة أو مفوضة للتنفيذ. لا إضافة سجلات DB/FILE/ROUTE لها بوصفها موجودة. لا عقد فعلي لميجا سنتر أو أي مزود خارجي في هذه الدفعة؛ يجب قراءة وثائقه الرسمية عند تكليف دراسة تكامله، دون اتصال مدفوع.
## 1. الحدود والمكونات
| مكون | القرار | السبب/الأثر |
|---|---|---|
| TopUp/TopUpService/category | reuse | يبقى كتالوج متجر مستقل، خدمة واحدة قد تقابل عدة SKU |
| Order/OrderDetail/Deposit/User/Transaction | reuse + تعديل مخطط مدروس بعد حل A02-P01/P02 وD06 | ماليات منفصلة عن التنفيذ؛ لا نقل حالات الدفع إلى مزود |
| MakeOrder::orderCompleteAction | refactor مقترح | بوابة واحدة لأثر الدفع المؤكد، outbox بعد commit، لا HTTP داخل transaction |
| Admin TopUpOrderController | refactor مقترح | manual mode فقط أو قرار مصالحة بصلاحية وتدقيق؛ منع complete/cancel على محاولة غير محسومة |
| BasicCurl | لا إعادة استخدام غير مشروطة | transport موحد HTTPS/timeouts/status/error/schema/redaction |
| ProviderAdapter interface | new | catalog/balance/submit/status، capabilities اختيارية cancel/webhook/validate; adapters per vendor، contract tests |
| ProviderCatalogSync | new | staging/diff/approve/update، source cost/currency/available، لا overwrite محتوى محلي |
| ProviderSelector | new | eligibility ثم سياسة priority/cost/health/region/limits/reservation، snapshot |
| FulfillmentService/worker | new | state machine وidempotency/locking/outbox/reconciliation |
| Provider admin/UI | new | إعداد وربط ومزامنة ومراقبة ومصالحة، فصل الصلاحيات |
## 2. بيانات مقترحة (ليس DDL فعليًا)
- providers: id/code unique/name/adapter_type/enabled/capability profile؛ provider_accounts: provider_id/label/credential_ref encrypted at rest أو secret store/endpoint allowlist/environment/status/last_health_at/limits. لا raw secret في UI/log/export. فصل الحسابات والعملات.
- provider_products: account_id/external_sku unique مركب/name/category/region/input_schema_version/cost decimal/currency/availability/last_seen_at/sync_version/raw response sanitized أو hash؛ upsert stable key، ليس name؛ لا حذف عند feed جزئي.
- provider_product_mappings: local top_up_service_id/provider_product_id/priority/enabled/field_mapping_version/quantity rule/currency policy/max_cost؛ unique mapping pair، active approvals، mapping many-to-many؛ label قابل للترجمة لكن field key ثابت (A03-T01/T02). افصل manual/card-stock mode عن external topup.
- fulfillments: order_detail_id unique per unit أو aggregate وفق عقد الكمية/qty snapshot، execution_mode/status/version/request_fingerprint/correlation_id/selected mapping snapshot/paid amount/cost quote + currency/fx timestamps/lease expiry. لا حالة نجاح إلا evidence موثوق.
- fulfillment_attempts: fulfillment_id/account_id/mapping snapshot/attempt number/idempotency_key unique ضمن scope مزود/external_reference nullable (unique حين يضمنه المزود)/submitted_at/confirmed_at/error classification/reconcile_after/response_digest؛ حفظ attempts السابقة؛ لا إعادة كتابة المرجع أثناء failover.
- outbox_events: aggregate/event_type/idempotency/event payload minimal/available_at/processed_at/attempt count؛ unique event identity؛ transaction مع payment/status، consumer dedup.
- provider_sync_runs: account_id/cursor/status/counts/errors sanitized/start/end/checkpoint؛ provider_events inbox: account_id/event_id unique عند توفره/signature verification result/received_at/status/match reference/redacted hash. لا PII غير لازمة.
- provider_ledger: account_id/fulfillment_attempt_id/reference/type reserved/settled/released/adjustment/amount decimal/currency/occurred_at، idempotent entries؛ لا خلط wallet العميل برصيد حساب المزود، no floats في التصميم المالي الجديد. التقارير تعرض الإيراد المدفوع/تكلفة محققة/رسوم وصرف/refund margin منفصلة.
هذه مجموعات وظيفية وأسماء جداول مقترحة وليست عدد جداول معتمد؛ فصل accounts/products/mappings/attempts/events/ledger حسب مراجعة DDL. قيود FK/index/retention/precision/nullable وتصميم migration/rollback في A12 قبل التنفيذ. لا أسرار/PII في أمثلة.
## 3. دورة الطلب والحالات
1. العميل يختار local service، يرسل stable inputs؛ validate parent/active/mapping/region/currency/limits، لا يرسل للعميل secret أو cost داخلي. snapshot السعر والحقول/version والخصم؛ لا طلب خارجي قبل تأكيد دفع موثوق.
2. transaction مالي ذري idempotent: تثبيت paid/ledger/order snapshot وoutbox unique. لا خصم أو إشعار مكرر. commit ثم worker؛ poll outbox لإصلاح فجوة crash بين commit وdispatch.
3. worker يأخذ lease/row lock قصير ويختار mapping صالح من snapshots، يحجز تكلفة محاسبيًا، يسجل attempt durable قبل الاتصال. لا قفل DB طويل عبر الشبكة. request key ثابت لنفس المحاولة؛ capability idempotency مثبتة حسب مزود. timeout محدود وbackoff؛ لا blind retries.
4. submit response: accepted/pending/external ref محفوظ، ثم poll أو webhook verified. success النهائي = fulfilled ثم complete للعميل وإشعار واحد؛ pending لا success؛ failure النهائي المثبت = release reservation ثم policy manual/failover/refund.
5. unknown (timeout/disconnect/malformed/HTTP error بعد الإرسال): reconcile status بالمرجع أو key، no automatic refund/failover/re-submit ما لم تثبت عدم التنفيذ أو يضمن المزود idempotency؛ إذا لا status/lookup، مراجعة بشرية ووقف محاولة جديدة.
6. refund بعد definitive non-delivery أو تسوية تعويض معتمدة، transaction unique مع ledger، lock يتنافس مع completion؛ لا rollback خارجي مفترض. نجاح جزئي/qty يتطلب فصل الوحدات أو سياسة تعويض مدروسة.
الحالات المقترحة: unpaid→paid→queued→submitting→pending/unknown→fulfilled أو confirmed_failed→retryable/manual_review/refund_pending→refunded. unknown ليس failed. قواعد انتقال موحدة compare-and-set/version؛ لا انتقال backward من fulfilled بسبب event متأخر. events مكررة/out-of-order تخزن وتدقق.
توافق legacy orders.status: 0 يبقى انتظار/معالجة (queued/submitting/pending/unknown/manual review)، 1 فقط fulfilled، 2 فقط refund settled. لا تحويل حالة رقمية مباشرة؛ API إضافي fulfillment_status وupdated_at فقط بعد عقد version/compatibility tests. order_detail status الخاص بالبطاقات لا يخلط بـ provider status. الترحيل يحافظ على الطلبات السابقة manual.
## 4. الربط والاستيراد والأسعار
المزود catalog→staging→preview new/changed/missing→approve link existing أو create local category/product/service→publish. لا auto-publish قبل مراجعة النص والصور والحقوق والحقول المخصصة والربح. ترجمة الاسم/وصف محلي لا يطغى عليه sync. تحديث cost/availability مستقل عن retail price؛ policy margin floor/rounding/FX stale/max change/disable if unprofitable وcampaign/coupon snapshot. عند feed جزئي أو timeout احتفظ بآخر قيمة سليمة وعلّم stale لا تعتبر المنتج محذوفًا. استيراد عدة مزودين لا يكرر SKU محليًا؛ mapping يحدد region/denomination/account requirements. فشل الرصيد يوقف إرسال جديد فقط؛ لا يسقط الطلبات المدفوعة.
## 5. إدارة وواجهات وأدوار (اقتراح)
- إدارة المزودين: قائمة account/adapter/status/balance currency/health/last sync، create/edit/disable/credential rotation masked، اختبار اتصال read-only فقط بتفويض، سجل تدقيق. صلاحيات proposed provider.manage/provider.credentials/provider.sync منفصلة.
- Catalog mapping: import preview/filters/فرق cost/availability/field validation، link to local service/priority/enable/price policy، approve changes، no mass destructive sync. حقول secret لا تظهر.
- الطلبات: paid vs execution status، attempt timeline/ref masked/latency/cost/currency، actions reconcile/assign manual/refund approval وفق state؛ no arbitrary force complete، إشعار للعميل دون تفاصيل حساب المزود. صلاحيات منفصلة fulfill.reconcile/refund.approve؛ maker-checker للماليات إذا اعتمد.
- واجهة العميل WEB light/dark وdashboard Daybreak/Nightfall وAPI: progress/estimated time only when grounded، pending/error/help، منع زر retry الشحن من العميل، ترجمة ar/en، RTL للحقول مع LTR للأكواد/refs، empty/disabled/loading. إدارة responsive/table/modal/keyboard/mobile 360/768/1440؛ تصميم فعلي واختبارات غير منفذة.
## 6. خطة تطوير مستقبلية بالترتيب (غير مفوضة)
P0 invariants المالية وownership/validation/unique keys وmigration rollback؛ P1 adapter contract + fake provider + transport؛ P2 provider/mapping/catalog staging وadmin permissions؛ P3 outbox/state machine/worker/reconcile/manual; P4 live adapter محدد بعقد موثق واختبارات sandbox بتفويض؛ P5 migration compatibility/monitoring/canary/kill switch/rollback. لا rollout قبل acceptance.
## 7. مصفوفة فشل وقبول
| حالة | التوقع المقترح |
|---|---|
| دفع مكرر/callback مكرر/crash بعد commit | أثر مالي واحد وoutbox واحد |
| عاملان لنفس fulfillment | محاولة نشطة واحدة |
| timeout بعد submit / response ضائع | unknown، reconcile أولًا، لا failover/refund أعمى |
| رفض مثبت / provider unavailable قبل submit | اختيار بديل إن السياسة تسمح، لا خصم مزود مكرر |
| pending أو webhook متأخر/مكرر/غير موثق | لا complete حتى تحقق، لا rollback لحالة نهائية |
| insufficient balance/price change/FX stale | توقف أو review وفق margin/limits، لا بيع خسارة دون سياسة |
| sync partial/duplicate SKU/deleted product | staging diff، حفظ local content/last good state |
| refund مقابل success متزامن/partial qty | lock/version/ledger واحد، سياسة وحدات |
| manual complete على محاولة مجهولة | منع وتصعيد مصالحة |
| restart/worker timeout/dead letter | outbox/reconcile يعيدان الاتساق، تنبيه ومقاييس |
| ar/en × layouts × 360/768/1440 | RTL/locale/accessibility/status consistency |
كلها NOT IMPLEMENTED / NOT TESTED. لا اختبار حي. مصدر المشكلات A05-P01..P04 وA02-P01/P02 وD06 وA03-T01/T02؛ لا سجل مشكلة مكرر.

## ملحق أثر التغيير — A05-N03
[مسح N03](../10-integrations/topup-provider-source-scan.md) و[تكافؤ نسخة التراجع](../14-audit/SOURCE-DELTA.md). قائمة مستهلكين مثبتة إضافية: Api/HomeController (module/trending/campaign/count)، FrontendController search، Admin/Module/CampaignController، Admin/UsersController (topup history)، Admin/DashboardController/User/DashboardController/User/HomeController (counts/metrics)، Api/MyOrderController/User/OrderController (legacy history)، Admin/BasicControlController (module flag). عند التطوير لا تخلط paid/fulfilled في التقارير، ولا تُخرج provider costs أو account identifiers أو raw payload إلى العميل. احتفظ بمعنى top_up module flag منفصلًا عن execution_mode؛ لا تضف إعدادات supplier إلى PluginController أو Gateway؛ واجهة مستقلة مقترحة. لا تغييرات تنفيذية؛ اختبار العقود/metrics/RTL/legacy compatibility متبقٍ.

# A08-N05c2b2b — رحلات الإدارة KYC والسحب

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `6be9fa5289dbc1267486bb8049cab53e02782319` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

ROLE:admin/admin-staff؛ التفويض موضع S01/S12/D06. [العرض](../05-pages/admin-kyc-payout-map.md) و[العقود](../04-modules/controllers/admin-kyc-payout-contracts.md). لا تكرار JOURNEY:kyc-form-management وkyc-review وkyc-submission؛ مرجع A07؛ رحلة السحب المالية A06.

| المسار الطبيعي | حالات القبول غير المنفذة |
|---|---|
| KYC list → إنشاء/تحرير النوع → حقول ديناميكية → حفظ وتفعيل | mismatch error/status، duplicate/empty/schema versioning، old values؛ mandatory واتساق WEB/API |
| KYC review → بحث/filter → تفاصيل → قبول/رفض | الاسم الفعلي لإعادة التحميل، سبب رفض، سجل مفقود، منع غير المخول، مستند اصطناعي خاص، إشعار بعد حفظ ناجح |
| Withdraw methods → إنشاء/تحرير → عملات وحدود ورسوم وحقول → حفظ/تفعيل | validation failed وإعادة تعبئة الرسوم، currency rate صالح، حدود متسقة، credentials وهمية فقط، ترتيب وعودة آمنة |
| Withdraw days → تعديل switches → حفظ | استمرارية بعد restart وتغير cache؛ لا كتابة config فعلية |
| Withdraw logs → فلترة → modal → قبول/رفض | حالة غير قابلة للقرار، تكرار متزامن، timeout/failure ومطابقة ledger، حماية البيانات؛ fake adapter فقط |

إعادة استخدام TEST:security-kyc-state-contract / security-kyc-document-privacy / security-kyc-ui-contract؛ TEST:admin-payout-method-config-roundtrip وTEST:admin-payout-log-ui-contract وTEST:admin-tail-route-resolution PENDING/NOT_RUN. لا قبول بصري أو مالي.

# A08-N06a — رحلة إدارة العملات

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `80f74d3457f836a3ace712764e52ba14e57c1ab9` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

ROLE:admin/admin-staff؛ لا حصر تفويض خاص في المجموعة المحلية؛ S01/D06. [العرض](../05-pages/admin-module-currency-catalog-map.md) و[العقد](../04-modules/controllers/admin-currency-contracts.md).

| المسار الطبيعي | حالات القبول غير المنفذة |
|---|---|
| Currency list → بحث/فلترة/sort → Add/Edit → name/code/symbol/rate → حفظ | empty/missing/duplicate/invalid rate أو رمز، old/errors، اتساق سعر الأساس، رفض غير المخول |
| اختيار صف أو مجموعة → status/delete → تأكيد | حالة غير صالحة أو صف مفقود، إلغاء، علاقة عملة تاريخية، تزامن، دلالات HTTP |
| اختيار مجموعة → rate update → انتظار → نتيجة | fake success/partial/failure/timeout، رسالة صحيحة، حفظ آخر قيمة سليمة عند الفشل، إزالة loading دائمًا |

TEST:admin-currency-crud-ui وTEST:admin-currency-rate-refresh-failure PENDING/NOT_RUN؛ لا عملات أو أسعار حية، لا تغيير DB أو اختبار بصري. رحلة الكتالوج السابقة A03 محفوظة.

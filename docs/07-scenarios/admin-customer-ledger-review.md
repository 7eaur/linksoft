# A08-N05c2a — رحلات إدارة المستخدم والمراجعة المالية والمشتركين

2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8 | parent 883bb3dc0d1d736caacdb66554510b1c6f5cac2c | المالك: محلل التوثيق | PARTIAL / SOURCE_ONLY / NOT_RUN.

[العقود](../04-modules/controllers/admin-customer-ledger-contracts.md) و[الواجهات](../05-pages/admin-customer-ledger-map.md). ROLE:admin و ROLE:admin-staff ،مع auth:admin/demo وصلاحيةالمجال؛لا حساب أو رصيد أو إرسال جرب.

| JOURNEY | البداية والانتقال والهدف | الفشل والرجوع والأثر |
|---|---|---|
| JOURNEY:admin-customer-management — توسيع الهوية القائمة | Users ثمبحث/Profile/Edit أو Add/Success ،روابطسجلات/طلبات/KYC/نشاط،و modals للتعليق/login/balance/delete | missingid/validation/upload/job/DB ، S17/S18/F04 ؛سحبالفرد VIEW غيرموجود،والعودةوالفلاتر U18/U19. لا إجراءات حساسة تنفذ للفحص |
| JOURNEY:admin-payment-log-review | Transactions/Payments أو pendingmanual ،ثم filters و detailmodal و feedback/status و PUT ثم back | هوية وحالة الهدف،منعالتكرار وفشل الأثر أوالإشعار؛الموافقةتفوض BasicService والرفضقديحفظقبلقناةفاشلة، A04/A06/S18/F10 |
| JOURNEY:admin-subscriber-review | Subscriberlist ،إحصاءات، email/date/search ، DataTables أوفراغ | malformed date/emptyaggregate/0rows/JSONerror ،التاريخ واللغة والأدوار؛لا Campaign أو unsubscribe أوإرسال مثبت |

رحلتان جديدتان وتوسعة admin-customer-management ،لاهوية مكررة لكلثيم أو لغة. حالاتالقبول فيالاختبارات المعلقة؛ flashsuccess لايثبت انتهاء job أوتسليمبريد أو مصالحةمعاملة.

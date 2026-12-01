# سيناريوهات الأعمال والمنتجات والطلبات والمخزون والمحفظة وكل حالات الفشل
المالك T2 | d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T05:11:35Z | PARTIAL
## T2-SCN-CARD-SAVE
الممثل: مستدعي حفظ نموذج Eloquent (الدور وHTTP غير محصورين). المدخل model.name/category_id؛ شرط وجود name لتوليد slug. saving → حفظ → saved → refresh عند غياب category_id → dispatch job → عد البطاقات status=1 ذات activeServices → تحديث Category.active_children. المخرج أثر قاعدة البيانات لا استجابة HTTP مثبتة. حالات فشل العلاقة/queue/transaction قيد الفحص. [الأدلة والاختبارات](../../04-modules/models/card.md). NOT TESTED.

## T2-SCN-CARD-SERVICE-SAVE
حفظ خدمة Eloquent → saved → refresh عند غياب card_id → dispatch عد القسم؛ رفع الصورة عند تعيين attribute. الدور وHTTP والقيود قيد الحصر. [الدليل](../../04-modules/models/card-service.md). NOT TESTED.
T2-SCN-STOCK-02 — إدارة المخزون والإضافة والاستيراد والتصدير والتغيير والحذف؛ [التدفق والفشل](../../04-modules/controllers/card-service-code-lifecycle.md). NOT TESTED.

## M02-CARD-STOCK-DELIVERY
[من مخزون الأكواد إلى نسخة الأكواد في تفاصيل الطلب ومخرج API](card-stock-delivery.md). يشمل حالات النقص والخدمة المفقودة وإعادة التشغيل؛ حالات PHP/DB NOT TESTED.

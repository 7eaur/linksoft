# المميزات الفعلية والأدوار والحدود ومدخلات كل ميزة

المالك: T1 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PARTIAL — نتائج مصدرية أولية.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `feature_id,role,scope,source,evidence,related_scenarios`.

## السجلات الموثقة
## FEATURE-CARDS-CATALOG — جرد النطاق الأولي
T1-20261130T010400Z-manual | d166a513988abce8b705de057665f63a3fe04e70 | PARTIAL على مستوى المشروع. الإدارة: تصنيف وعرض وإنشاء/تعديل/حالة/ترتيب وحذف الأقسام؛ بطاقات مع SEO/trending؛ خدمات سعر/خصم وحالة واستيراد/تصدير؛ إعداد حملات. العميل: قائمة وتصنيفات وتفاصيل/خدمات وAPI. الأدوار: admin وواجهة العميل وعميل API؛ إذن Card مثبت لمجموعتي البطاقة والخدمة؛ المصفوفة الدقيقة T4. مدخلات مثبتة: catId/slug/card_id، category_id/sort_by، name/price/discount/discount_type، selectedIds وبيانات حملة؛ المخرجات views/JSON وبيانات الأسعار؛ سيناريوهات شراء/مخزون منفصلة. [المسارات والكيانات والأدلة والتسليم](../15-history/study-evidence/team/CARDS-CATALOG.md).

## FEATURE-CARDS-ORDER
T1-20261130T014409Z-manual | d166a513988abce8b705de057665f63a3fe04e70 | PARTIAL للمشروع. العميل يطلب خدمة واحدة أو سلة، يدفع بمحفظة أو بوابة، ويتابع الأكواد/النقص؛ الإدارة تستعرض الطلبات المدفوعة وترسل الأكواد يدويًا أو تكمل أو تعيد المبلغ للمحفظة. تسليم المخزون آلي بعد تأكيد الدفع بواسطة CodeSendBuyer. مدخلات serviceId/quantity/serviceIds/utr/gateway_id/supported_currency/orderDetailsId/passcode؛ مخرجات views/JSON/redirect وحالات الطلب. آثار مالية ومخزون وإشعارات مثبتة من الكود فقط. [النطاق والسيناريو والأدلة](../15-history/study-evidence/team/CARDS-ORDER.md).

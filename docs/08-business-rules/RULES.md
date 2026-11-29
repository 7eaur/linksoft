# القواعد التجارية
المالك T2 | المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T04:13:29Z | PARTIAL

T2-RULE-LIVE-COUNT: المنتج status=1 وله activeServices يدخل في عد القسم الحي؛ الأنواع card/top_up فقط في هذا الحساب؛ العدد غير محفوظ هنا. T2-RULE-LOWEST: اختيار أقل price من الخدمات النشطة أو نموذج جديد. [الأدلة](../04-modules/models/catalog-category-topup.md).
T2-RULE-TOPUP-DISCOUNT: getDiscount يحسب مبلغ الخصم لا السعر النهائي؛ percentage أو flat مع شرط truthy للسعر والخصم وتقريب منزلتين. [الدليل L59–70](../04-modules/models/topup-service.md). قيود المدخلات والمستهلكون غير محصورين.

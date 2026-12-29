# القواعد التجارية
المالك T2 | المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T05:11:35Z | PARTIAL

T2-RULE-LIVE-COUNT: المنتج status=1 وله activeServices يدخل في عد القسم الحي؛ الأنواع card/top_up فقط في هذا الحساب؛ العدد غير محفوظ هنا. T2-RULE-LOWEST: اختيار أقل price من الخدمات النشطة أو نموذج جديد. [الأدلة](../04-modules/models/catalog-category-topup.md).
T2-RULE-TOPUP-DISCOUNT: getDiscount يحسب مبلغ الخصم لا السعر النهائي؛ percentage أو flat مع شرط truthy للسعر والخصم وتقريب منزلتين. [الدليل L59–70](../04-modules/models/topup-service.md). قيود المدخلات والمستهلكون غير محصورين.
T2-RULE-CARD-STOCK: Card L54–62 يجمع الأكواد status=1 للخدمات status=1 فقط؛ لا حجز. T2-RULE-CARD-LOWEST: L64–72 سعر خام من الخدمات النشطة مع cache، دون شرط مخزون. T2-RULE-CARD-COUNT: UpdateChildCountJob L38–51 يعد البطاقات النشطة ذات خدمة نشطة ويكتب active_children؛ لا يشترط كودًا متاحًا. [الأدلة](../04-modules/models/card.md).

T2-RULE-CARD-DISCOUNT: CardService L68–79 يحسب مبلغ الخصم percentage/flat دون تقريب صريح، خلاف TopUpService؛ لا يثبت اختلاف المبلغ النهائي. T2-RULE-CARD-CODES: activeCodes L42–45 يرشح status=1 دون حجز. [الدليل](../04-modules/models/card-service.md).
T2-RULE-STOCK-WRITE — firstOrCreate لا يغير الموجود، default status=1، import يحدد الحالة عند الإنشاء، toggle يعكسها؛ [الأدلة](../04-modules/controllers/card-service-code-lifecycle.md).

A02-RULE-DELIVERY: في المصدر الحالي يخصص العامل أكواد status=1 حتى qty، يسجل النقص والنتيجة على التفاصيل ثم الطلب؛ الإدارة تستطيع إكمال/إلغاء الطلب الناقص وتعديل الأكواد. هذه وصف التنفيذ لا قواعد أعمال معتمدة لجميع الحالات؛ اتساق التكرار والكمية والاسترجاع محل مراجعة. [السيناريو](../07-scenarios/business/card-stock-delivery.md).

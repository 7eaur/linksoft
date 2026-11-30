# الكيانات والعلاقات الحقيقية والمنطقية وقارئية وكاتبو الحقول

المالك: T1 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PARTIAL — نتائج مصدرية أولية.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `entity_id,relation,cardinality,FK,model,readers,writers,evidence`.

## السجلات الموثقة
## ENTITY-CATALOG-01 — علاقات منطقية مثبتة في الكود (PARTIAL)
T1-20261130T010400Z-manual | d166a513988abce8b705de057665f63a3fe04e70. Category 1:N Card عبر category_id (Card::category)، Card 1:N CardService عبر card_id (services/activeServices؛ active status=1 sorted)، CardService 1:N Code polymorphic (codes/activeCodes؛ status=1)، Card 1:1 Review منطقي مقيّد بالمراجع الحالي (reviewByReviewer؛ morphOne، لا قيد uniqueness مثبت). [app/Models/Card.php:38-76](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/Card.php#L38-L76)؛ [app/Models/CardService.php:32-45](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/CardService.php#L32-L45). Category وCard يستخدمان SoftDeletes؛ CardService لا يعلنها. Campaign ↔ CardService اقتران وظيفي عبر campaign_data وis_offered؛ لا FK مثبت. القراء: frontend/API CardController، الإدارة، UpdateChildCountJob. الكتّاب: Admin Category/Card/CardServiceController وCampaignController؛ job يحدّث active_children. تفاصيل الحذف/الاستيراد/المعاملات/retention والـdump تحتاج T2/فحص لاحق. [نطاق المستهلكين](../00-governance/team/CARDS-CATALOG.md).


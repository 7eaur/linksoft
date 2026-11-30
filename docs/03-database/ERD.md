# مخطط ERD شامل ومخططات فرعية موثقة

المالك: T1 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PARTIAL — نتائج مصدرية أولية.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `entity_id,relationship,cardinality,diagram,evidence`.

## السجلات الموثقة
## ERD-CATALOG-01 — علاقات Eloquent منطقية؛ لا إثبات قيد DB حي
```mermaid
erDiagram
  CATEGORY ||--o{ CARD : category_id
  CARD ||--o{ CARD_SERVICE : card_id
  CARD_SERVICE ||--o{ CODE : codeable
```
المصدر [app/Models/Card.php:38-62](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/Card.php#L38-L62) و[app/Models/CardService.php:32-45](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/CardService.php#L32-L45). الشكل يوضح الاتجاه والكثرة المنطقية لا FK أو حد cardinality مادي؛ Campaign وReview في سجل [العلاقات](ENTITIES-RELATIONS.md). الحالة PARTIAL؛ بقية الجداول والمخطط النهائي تنتظر الجرد.


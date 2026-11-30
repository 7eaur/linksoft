# جميع الجداول والحقول والمفاتيح والفهارس والقيود وقيم الحالات

المالك: T1 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PARTIAL — نتائج مصدرية أولية.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `table_id,column,type,default,nullable,constraints,meaning,source`.

## السجلات الموثقة
## DB-CATALOG-INITIAL — مخطط إنشاء أربع جداول (PARTIAL)
المصدر d166a513988abce8b705de057665f63a3fe04e70 | T1-20261130T010400Z-manual. الحالة: توثيق إنشاء الجداول فقط، لا مطابقة dump أو مخطط حي. id هو PK من id()؛ timestamps() created_at/updated_at (قابلان لـnull في Laravel)، softDeletes() deleted_at nullable. لا FK فعلي مصرح به في هذه التعريفات سوى index في حقلي الربط. لا بيانات حقيقية.

| جدول / مصدر | الأعمدة والأنواع والقيود / الدلالة |
|---|---|
| categories — [database/migrations/2024_06_26_153713_create_categories_table.php:13-24](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/database/migrations/2024_06_26_153713_create_categories_table.php#L13-L24) | id PK؛ name string nullable اسم؛ image text nullable صورة؛ driver string nullable تخزين؛ type enum(top_up,card,game) default card؛ status bool default 1 (0 inactive/1 active)؛ sort_by int default 1؛ active_children int default 0 عداد؛ deleted_at؛ timestamps |
| cards — [database/migrations/2024_07_06_192044_create_cards_table.php:13-30](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/database/migrations/2024_07_06_192044_create_cards_table.php#L13-L30) | id PK؛ category_id foreignId index non-null؛ name/slug/region string nullable؛ note text nullable؛ status bool default 1؛ is_trending bool default 0 (0 no/1 yes)؛ instant_delivery bool default 1؛ image text nullable؛ description/guide longText nullable؛ sort_by int nullable؛ sell_count int default 0؛ deleted_at؛ timestamps |
| card_services — [database/migrations/2024_07_07_114057_create_card_services_table.php:13-26](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/database/migrations/2024_07_07_114057_create_card_services_table.php#L13-L26) | id PK؛ card_id foreignId index non-null؛ name string nullable؛ image text nullable؛ image_driver string nullable؛ price double nullable؛ discount double default 0؛ discount_type enum(flat,percentage) default flat؛ status bool default 1 (0 off/1 on)؛ is_offered bool default 0 (0 no/1 yes)؛ sort_by int default 1؛ timestamps |
| campaigns — [database/migrations/2024_11_11_113154_create_campaigns_table.php:13-19](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/database/migrations/2024_11_11_113154_create_campaigns_table.php#L13-L19) | id PK؛ name string nullable؛ date date nullable؛ status bool default 0 (0 off/1 on)؛ timestamps |

فجوة: version4.1 يعدل cards؛ النموذج/المتحكم يستخدم meta_keywords/meta_robots وcampaign_data وold_data وstart_date/end_date، غير موجودة في تعريفات الإنشاء أعلاه. لا نقرر خللًا في الإنتاج دون مطابقة dump والترحيلات. التالي: جرد ملفات SQL وفحص تعديلات schema ثم تحديث كل جدول بمصدر نهائي، indexes/unique/FK المثبتة. تفاصيل المستهلكين [تسليم CARDS-CATALOG](../00-governance/team/CARDS-CATALOG.md).


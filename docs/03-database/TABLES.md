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

فجوة: version4.1 يعدل cards؛ النموذج/المتحكم يستخدم meta_keywords/meta_robots وcampaign_data وold_data وstart_date/end_date، غير موجودة في تعريفات الإنشاء أعلاه. لا نقرر خللًا في الإنتاج دون مطابقة dump والترحيلات. التالي: جرد ملفات SQL وفحص تعديلات schema ثم تحديث كل جدول بمصدر نهائي، indexes/unique/FK المثبتة. تفاصيل المستهلكين [تسليم CARDS-CATALOG](../15-history/study-evidence/team/CARDS-CATALOG.md).

## DB-CARDS-ORDER-INITIAL — تعريفات إنشاء 3 جداول (PARTIAL)
T1-20261130T014409Z-manual | d166a513988abce8b705de057665f63a3fe04e70. id PK؛ timestamps created_at/updated_at nullable وفق Laravel؛ morphs يضيف type string/id unsigned bigint وفهرس مركب؛ لا FK صريح في هذه التعريفات. لا dump ولا DB حية.
| الجدول والدليل | الحقول والقيود الأصلية |
|---|---|
| orders [database/migrations/2024_08_07_110557_create_orders_table.php:13-24](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/database/migrations/2024_08_07_110557_create_orders_table.php#L13-L24) | id PK؛ user_id foreignId nullable index؛ payment_method_id foreignId nullable (التعليق -1 للمحفظة)؛ amount double default 0.00؛ info text nullable؛ payment_status bool default 0 (0 incomplete/1 complete)؛ status tinyInteger default 0 (0 initiate/1 complete/2 refund في التعليق)؛ order_for enum(topup,card)؛ utr string nullable؛ timestamps |
| order_details [database/migrations/2024_08_07_120923_create_order_details_table.php:13-28](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/database/migrations/2024_08_07_120923_create_order_details_table.php#L13-L28) | id PK؛ user_id foreignId nullable index؛ order_id foreignId index؛ morphs(detailable)؛ name/image/image_driver string nullable؛ price/discount double default 0.00؛ qty integer default 1؛ stock_short integer default 0؛ status tinyInteger default 0 (0 initiate/1 complete/2 refund/3 stock_short)؛ card_codes text nullable (حساس)؛ timestamps |
| codes [database/migrations/2024_07_07_133317_create_codes_table.php:13-19](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/database/migrations/2024_07_07_133317_create_codes_table.php#L13-L19) | id PK؛ morphs(codeable)؛ passcode string nullable (حساس)؛ status bool default 1 (0 inactive/1 active)؛ timestamps |
فجوات مطابقة: orders.status=3 مستخدم بالكود؛ payment_method_id=-1 قد يتعارض مع unsigned foreignId الأصلي؛ order_interface/coupon_id/discount وorder_details.parent_id مستخدمة في الكود وغير ظاهرة في تعريفات الإنشاء. تحقق DDL النهائي قبل إثبات خلل. لا قيم أسرار. [سجل التدفق](../15-history/study-evidence/team/CARDS-ORDER.md).

## GOV-02 — دليل جرد ملفات المهاجرات في نسخة النشر
المصدر b405dd9107583929ea280e091a945f0ced4ccba8؛ عدد ملفات مجلد database/migrations المباشرة 60 (ليس عدد الجداول؛ قد توجد عدة migrations لجدول واحد أو عمليات تغيير، وجداول خارجها). [شجرة المصدر](https://github.com/7eaur/linksoft/tree/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations). لا قراءة dump إنتاج أو تشغيل migrations. الأسماء أدلة حصر أولية؛ عند التحليل اربطها بالسجل الموحد ومخطط install.sql ثم اقرأ up/down وSchema/queries، وميز create/alter/drop/rename. مثال ظاهر من الاسم فقط: ملفان باسم create_notification_settings_table في 2024؛ لا يُصنف تعارضًا دون قراءة التنفيذ. المهاجرات الحديثة للغة والمحتوى تدخل فرق النشر. التفاصيل والفهرس والـERD بعد التحقق، لا ادعاء عدد جداول.

## A02-N01 — قراء وكتاب الحقول المتصلة بالتسليم (PARTIAL)
- codes: العامل يقرأ الأكواد النشطة المرتبطة بالخدمة ويحذف المخصص؛ CodeImport والبذرة التجريبية يكتبان المخزون. 
- order_details: card_codes snapshot، stock_short مقدار النقص، qty الكمية المطلوبة، status حالة التفاصيل؛ العامل والإدارة يكتبان، API وعرض الإدارة يقرآن. البذرة تقرأ snapshot التجريبي.
- orders: payment_status يفصل الدفع عن status للتنفيذ؛ MakeOrder يكتب حالة الدفع، العامل والإدارة يكتبان حالة التنفيذ. 
- cards/category: sell_count يزيد في العامل، وCard::saved يطلق تحديث categories.active_children؛ عدد المنتجات الفعالة ذات الخدمات النشطة ليس عدد الأكواد.
هذه أدلة استخدام من المصدر الحالي وليست تعريف schema كاملًا؛ القيود والمهاجرات والـERD ضمن A12. [مسار البيانات](../07-scenarios/business/card-stock-delivery.md).

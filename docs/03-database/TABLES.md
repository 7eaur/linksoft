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

## A02-N03 — مطابقة DDL الأصلي ومهاجرات الإنشاء
source_sha b405dd9107583929ea280e091a945f0ced4ccba8؛ install.sql blob 66eb43f2eda641e36f9a7a4b6b65b3f000779294. فحص CREATE/ALTER فقط دون استخراج قيم INSERT. [codes](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L373-L381) · [orders](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1075-L1091) · [order_details](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1099-L1117). 39 عمودًا في 3 جداول من DDL الأصلي، لا عدد حقول المخطط الحي. جميعها InnoDB/utf8mb4_unicode_ci. الجداول الأصلية والمهاجرات الابتدائية مقروءة؛ لم نحصر كل الترحيلات الديناميكية. version4.1 يغير cards/top_ups/sell_posts، لا هذه الجداول في تعريفه المقروء. لا استنتاج أن تثبيت الإنتاج استعمل طريقة محددة.

| الجدول | الفرق عن migration الإنشاء | قيود SQL الأصلية |
|---|---|---|
| codes (7) | الأعمدة متطابقة في المعنى؛ passcode varchar(255) nullable، status tinyint(1) default1 | PK id auto_increment؛ index(codeable_type,codeable_id) [L1854–1856](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1854-L1856)؛ لا unique مركب أو FK صريح في DDL/ALTER المقروء |
| orders (15) | payment_method_id int signed بدل foreignId الأصلي؛ discount float default0، coupon_code varchar(20) nullable، coupon_id int nullable، order_interface enum(WEB,API) default WEB؛ utr varchar(50)؛ تعليق status يشمل 3 | PK id auto_increment؛ index(user_id) [L1984–1986](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1984-L1986)؛ لا unique utr أو FK صريح في التعريف الأصلي |
| order_details (17) | parent_id int nullable موجود في SQL دون migration الإنشاء؛ بقية الحقول الأصلية وفق CREATE | PK id auto_increment؛ indexes(detailable_type,detailable_id),user_id,order_id [L1991–1995](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1991-L1995)؛ لا FK صريح |

### قاموس الحقول (DDL الأصلي، لا مخطط حي)
| COLUMN:codes.* | النوع/القيد | الغرض والقراء/الكتاب |
|---|---|---|
| id | bigint unsigned PK auto | هوية صف المخزون؛ إدارة التحديد والحذف والحالة |
| codeable_type, codeable_id | varchar255 وbigint unsigned NOT NULL، index مركب | علاقة polymorphic من Code::codeable/ServiceWise إلى الخدمة؛ CardService::codes/activeCodes؛ استيراد/تسليم |
| passcode | varchar255 NULL | رمز حساس؛ إدخال/CSV/البذرة، العامل يقرأ ويحذف المخصص |
| status | tinyint1 NOT NULL default1 | نشط/غير نشط؛ إدارة الحالة وفلتر العامل |
| created_at, updated_at | timestamp NULL | تاريخ الإدخال والتغيير؛ تصفية/تصدير |
| COLUMN:orders.* | النوع/القيد | الغرض والقراء/الكتاب |
| id | bigint unsigned PK auto | هوية الطلب وعلاقة التفاصيل والمعاملة |
| user_id | bigint unsigned NULL index | مالك الطلب؛ scopeOwn وعلاقة User؛ إنشاء الطلب |
| payment_method_id | int signed NULL | بوابة الدفع أو -1 محفظة؛ MakeOrder، عرض الإدارة |
| amount | double NOT NULL default0 | إجمالي الطلب؛ إنشاء/قسيمة/دفع/استرجاع/عرض |
| discount | float NOT NULL default0 | خصم الطلب؛ couponApply والملخص |
| coupon_code, coupon_id | varchar20 وint NULL | مرجع القسيمة وsnapshot الرمز؛ couponApply وعلاقة Coupon |
| info | text NULL | بيانات ديناميكية؛ Order cast object، orderCreate؛ محتواها حسب نوع الطلب |
| payment_status | tinyint1 NOT NULL default0 | 0 غير مدفوع،1 مدفوع؛ scopePayment |
| status | tinyint4 NOT NULL default0 | 0 بدء،1 مكتمل،2 استرجاع،3 نقص؛ العامل والإدارة والواجهات |
| order_for | enum(topup,card) NOT NULL | نوع الطلب؛ scopeType |
| utr | varchar50 NULL | مرجع عرض الطلب والبحث؛ orderCreate/creating hook |
| order_interface | enum(WEB,API) NOT NULL default WEB | قناة الإنشاء وتحديد قراءة الكميات في MakeOrder |
| created_at, updated_at | timestamp NULL | ترتيب وبحث وتاريخ وإحصاء اليوم |
| COLUMN:order_details.* | النوع/القيد | الغرض والقراء/الكتاب |
| id | bigint unsigned PK auto | هوية التفاصيل وإجراء التسليم اليدوي |
| user_id, order_id | bigint unsigned (user NULL/order NOT NULL) indexes | المالك والطلب؛ MakeOrder وعلاقات OrderDetail |
| parent_id | int NULL | المنتج الرئيسي Card أو TopUp؛ MakeOrder L49؛ أهلية القسيمة |
| detailable_type, detailable_id | varchar255 وbigint unsigned NOT NULL index مركب | الخدمة polymorphic؛ التنفيذ والعرض والتقييم |
| name, image, image_driver | varchar255 NULL | snapshot للعرض التاريخي؛ MakeOrder، image_path accessor، الإدارة |
| price, discount | double NOT NULL default0 | سعر وخصم الوحدة وقت الإنشاء؛ ملخص المنتجات |
| qty | int NOT NULL default1 | الكمية المطلوبة؛ العامل والمودال |
| stock_short | int NOT NULL default0 | عدد الأكواد غير المسلمة؛ العامل والإدارة وAPI والعميل |
| status | tinyint4 NOT NULL default0 | حالة التفاصيل 0/1/2/3؛ العامل والإدارة |
| card_codes | text NULL | snapshot أكواد حساسة؛ JSON في التنفيذ، وليس عمود JSON في DDL؛ عامل/إدارة يكتبان، واجهات وAPI تقرأ |
| created_at, updated_at | timestamp NULL | تاريخ الإنشاء/التغيير؛ MakeOrder insert |

### العلاقات والأثر
[Order L13–51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Order.php#L13-L51): guarded id، info object، scopes own/payment/type، hasMany details، belongsTo user/gateway/coupon. [OrderDetail L12–36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/OrderDetail.php#L12-L36): guarded id، appends image_path من image/image_driver، casts code=array (ليس card_codes)، belongsTo order/user، morphTo detailable. [Code L12–22](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Code.php#L12-L22): scopeServiceWise وmorphTo. [MakeOrder L23–65](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L23-L65) يكتب snapshot وقناة الطلب، والربط المنطقي ليس FK فعليًا. لا تعمم غياب القيود على schema حي. فرق signed payment_method_id وحقول الطلبات مثبت في dump؛ D09/D07 يبقيان مفتوحين لمطابقة مسارات التثبيت والترحيلات الفعلية في A12. لا تخزين أسرار في التوثيق.

## A03-N05 — DDL الكتالوج في install.sql (PARTIAL)
source_sha b405dd9107583929ea280e091a945f0ced4ccba8؛ 6 جداول و102 أعمدة من CREATE الفعلي، لا مخطط DB حي. جميعها InnoDB/utf8mb4_unicode_ci، id PK auto_increment. فهارس cards.category_id وcard_services.card_id وtop_ups.category_id وtop_up_services.top_up_id؛ لا FK/unique للحملة أو slug مثبت في ALTER لهذه الستة. [ALTER](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1828-L1849) و[ALTER TopUp](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2133-L2142). تعريفات DDL دون INSERT أو بيانات.
### DB:campaigns
[CREATE L277-L285](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L277-L285)
| الحقل | تعريف DDL |
|---|---|
| id | `bigint(20) UNSIGNED NOT NULL` |
| name | `varchar(255) DEFAULT NULL` |
| start_date | `date DEFAULT NULL` |
| end_date | `date DEFAULT NULL` |
| status | `tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=>off,1=>on'` |
| created_at | `timestamp NULL DEFAULT NULL` |
| updated_at | `timestamp NULL DEFAULT NULL` |

### DB:cards
[CREATE L293-L320](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L293-L320)
| الحقل | تعريف DDL |
|---|---|
| id | `bigint(20) UNSIGNED NOT NULL` |
| category_id | `bigint(20) UNSIGNED NOT NULL` |
| name | `varchar(255) DEFAULT NULL` |
| slug | `varchar(255) DEFAULT NULL` |
| region | `varchar(255) DEFAULT NULL` |
| note | `text DEFAULT NULL` |
| status | `tinyint(1) NOT NULL DEFAULT 1` |
| instant_delivery | `tinyint(1) NOT NULL DEFAULT 1` |
| image | `text DEFAULT NULL` |
| description | `longtext DEFAULT NULL` |
| guide | `longtext DEFAULT NULL` |
| sort_by | `int(11) DEFAULT NULL` |
| sell_count | `int(11) NOT NULL DEFAULT 0` |
| total_review | `int(11) NOT NULL DEFAULT 0` |
| avg_rating | `float NOT NULL DEFAULT 0` |
| trending | `tinyint(1) NOT NULL DEFAULT 0` |
| deleted_at | `timestamp NULL DEFAULT NULL` |
| created_at | `timestamp NULL DEFAULT NULL` |
| updated_at | `timestamp NULL DEFAULT NULL` |
| meta_title | `varchar(255) DEFAULT NULL` |
| meta_keywords | `text DEFAULT NULL` |
| meta_description | `text DEFAULT NULL` |
| og_description | `text DEFAULT NULL` |
| meta_robots | `text DEFAULT NULL` |
| meta_image | `varchar(255) DEFAULT NULL` |
| meta_image_driver | `varchar(255) DEFAULT NULL` |

### DB:card_services
[CREATE L328-L346](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L328-L346)
| الحقل | تعريف DDL |
|---|---|
| id | `bigint(20) UNSIGNED NOT NULL` |
| card_id | `bigint(20) UNSIGNED NOT NULL` |
| name | `varchar(255) DEFAULT NULL` |
| image | `text DEFAULT NULL` |
| image_driver | `varchar(255) DEFAULT NULL` |
| price | `double DEFAULT NULL` |
| discount | `double NOT NULL DEFAULT 0` |
| discount_type | `enum('flat','percentage') NOT NULL DEFAULT 'flat'` |
| status | `tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=>off 1=>on'` |
| is_offered | `tinyint(1) NOT NULL DEFAULT 0` |
| offered_sell | `int(11) NOT NULL DEFAULT 0 COMMENT 'how many sell at the campaign'` |
| max_sell | `int(11) NOT NULL DEFAULT 0 COMMENT 'max limit of sell in campaign'` |
| sort_by | `int(11) NOT NULL DEFAULT 1` |
| old_data | `text DEFAULT NULL` |
| campaign_data | `text DEFAULT NULL` |
| created_at | `timestamp NULL DEFAULT NULL` |
| updated_at | `timestamp NULL DEFAULT NULL` |

### DB:categories
[CREATE L354-L365](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L354-L365)
| الحقل | تعريف DDL |
|---|---|
| id | `bigint(20) UNSIGNED NOT NULL` |
| name | `varchar(255) DEFAULT NULL` |
| icon | `varchar(255) DEFAULT NULL` |
| type | `enum('top_up','card','game') NOT NULL DEFAULT 'card'` |
| status | `tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=>inactive,1=>active'` |
| sort_by | `int(11) NOT NULL DEFAULT 1` |
| active_children | `int(11) NOT NULL DEFAULT 0` |
| deleted_at | `timestamp NULL DEFAULT NULL` |
| created_at | `timestamp NULL DEFAULT NULL` |
| updated_at | `timestamp NULL DEFAULT NULL` |

### DB:top_ups
[CREATE L1588-L1614](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1588-L1614)
| الحقل | تعريف DDL |
|---|---|
| id | `bigint(20) UNSIGNED NOT NULL` |
| category_id | `int(11) DEFAULT NULL` |
| name | `varchar(255) DEFAULT NULL` |
| slug | `varchar(255) DEFAULT NULL` |
| region | `varchar(255) DEFAULT NULL` |
| note | `text DEFAULT NULL` |
| status | `tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=>inactive,1=>active'` |
| instant_delivery | `tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=>inactive,1=>active'` |
| image | `text DEFAULT NULL` |
| order_information | `longtext DEFAULT NULL` |
| description | `longtext DEFAULT NULL` |
| guide | `longtext DEFAULT NULL` |
| total_review | `int(11) NOT NULL DEFAULT 0` |
| avg_rating | `float NOT NULL DEFAULT 0` |
| sort_by | `int(11) NOT NULL DEFAULT 1` |
| deleted_at | `timestamp NULL DEFAULT NULL` |
| created_at | `timestamp NULL DEFAULT NULL` |
| updated_at | `timestamp NULL DEFAULT NULL` |
| meta_title | `varchar(255) DEFAULT NULL` |
| meta_keywords | `text DEFAULT NULL` |
| meta_description | `text DEFAULT NULL` |
| og_description | `text DEFAULT NULL` |
| meta_robots | `text DEFAULT NULL` |
| meta_image | `varchar(255) DEFAULT NULL` |
| meta_image_driver | `varchar(255) DEFAULT NULL` |

### DB:top_up_services
[CREATE L1622-L1640](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1622-L1640)
| الحقل | تعريف DDL |
|---|---|
| id | `bigint(20) UNSIGNED NOT NULL` |
| top_up_id | `bigint(20) UNSIGNED DEFAULT NULL` |
| name | `varchar(255) DEFAULT NULL` |
| image | `text DEFAULT NULL` |
| image_driver | `varchar(20) DEFAULT NULL` |
| price | `double DEFAULT NULL` |
| discount | `double NOT NULL DEFAULT 0` |
| discount_type | `enum('flat','percentage') NOT NULL DEFAULT 'flat'` |
| status | `tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=>off,1=>on'` |
| is_offered | `tinyint(1) NOT NULL DEFAULT 0` |
| offered_sell | `int(11) NOT NULL DEFAULT 0 COMMENT 'how many sell at the campaign'` |
| max_sell | `int(11) NOT NULL DEFAULT 0 COMMENT 'max limit of sell in campaign'` |
| sort_by | `int(11) NOT NULL DEFAULT 1` |
| old_data | `text DEFAULT NULL` |
| campaign_data | `text DEFAULT NULL` |
| created_at | `timestamp NULL DEFAULT NULL` |
| updated_at | `timestamp NULL DEFAULT NULL` |

### فرق الإنشاء والمستهلكون
- campaigns migration L14-L18 فيه date منفرد مقابل start_date/end_date في dump. services migrations L14-L25 تفتقد offered_sell/max_sell/old_data/campaign_data؛ dump يضمها، snapshots TEXT مع cast object. categories migration L14-L23 فيه image/driver مقابل icon. cards migration L14-L29 فيه is_trending مقابل trending ويفتقد review/rating. top_ups migration L14-L29 فيه is_trending غير موجود في dump، category_id unsigned bigint مقابل int signed nullable، review/rating غائبان في migration. image_driver top_up_services varchar(20) في dump مقابل string default255 في migration. [version4.1 L15-L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_10_12_104959_version4.1.php#L15-L33) يضيف سبعة حقول SEO موجودة في dump. [railway/start.sh L11-L16](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/railway/start.sh#L11-L16) يستورد dump عند DB فارغة، [L40-L66](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/railway/start.sh#L40-L66) ينتقي ثلاث migrations للغة/المحتوى. A03-CA07: لا تكافؤ bootstrap مثبت. لا تشغيل migration ولا مخطط حي. حصر التغييرات الديناميكية/الحديثة متبقٍ.
- name/status/start_date/end_date → controller writes، view/API/home/command reads؛ price/discount/discount_type → الإدارة والأمر writes وgetDiscount/عرض/شراء/API reads؛ is_offered → controller/command writes وhome/API/admin reads؛ old_data → command snapshot/restore/clear؛ campaign_data → controller writes/command clear وAPI enrich؛ max_sell → controller snapshot/command apply/restore؛ offered_sell → command compare/reset، API Shop filter، increment writer UNKNOWN. علاقات المنتجات والفئات في A03-N01..04، لا campaign_id. بقية consumers/constraints/DDL حي متبقٍ؛ الحصر ليس اكتمالًا.

## A03-N06 — أثر migrations اللغة على DDL الكتالوج
[enable_arabic_locale L8-L60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_28_000000_enable_arabic_locale.php#L8-L60): يكتب languages فقط، يفعّل en LTR وar RTL/default، down يعيد en default مع إبقاء الصفوف. [create_language_catalog_overrides L9-L21](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_29_000000_create_language_catalog_overrides.php#L9-L21): جدول جديد language_id unsigned bigint PK/FK languages.id cascade delete، entries JSON non-null؛ لا timestamps. ليس تعديلًا لجداول الكتالوج الستة. [add_arabic_store_content L11-L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_29_010000_add_arabic_store_content.php#L11-L24): transaction يطلق ثلاثة seeders؛ down لا يعكس الترجمات. [ContentSeeder L28-L78](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/seeders/ArabicDemoContentSeeder.php#L28-L78) يقرأ languages/content_details، يضيف محتوى عربيًا ويفرغ manage_content_ar/footer_content_ar؛ [ArticleSeeder L10-L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/seeders/ArabicDemoArticleSeeder.php#L10-L44) blog_details؛ [NotificationSeeder L12-L62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/seeders/ArabicDemoNotificationSeeder.php#L12-L62) notification_templates. لا schema alteration للكتالوج في هذه الثلاثة. لا تعميم على كل seeders أو مخطط فعلي. مسار Railway الانتقائي في A03-N05؛ فرق dump/create migrations يبقى A03-CA07، تفاصيل اللغة A09/A12. offered_sell writer موثق في [campaign-lifecycle](../04-modules/controllers/campaign-lifecycle.md)، max_sell حارس دوري فقط في النطاق المقروء، qty snapshot في MakeOrder. لا migration/DB runtime.

## A03-N07 — دلالة حقول التقييم والحذف والتصنيف
[Card model L10-L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Card.php#L10-L36) يستخدم SoftDeletes، image object/meta_keywords array، slug من name في saving وUpdateChildCountJob في saved. [TopUp model L9-L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/TopUp.php#L9-L37) لا يستخدم SoftDeletes رغم deleted_at في dump/migration، image وorder_information object، meta_keywords array، slug/save hooks مماثلة. [TopUpController L234-L251](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/Module/TopUpController.php#L234-L251) يحذف ملفات الصور ثم delete للمنتج؛ لا SoftDeletes في النموذج المقروء، ولا FK مثبت في dump للservices. A03-W11: الحذف الفعلي مقابل soft للبطاقات، خطر service/history orphan وغياب restore واضح؛ لا إثبات بيانات يتيمة في الإنتاج. يتصل A02-UI05/Q01، ولا يكرر مشكلة حذف خدمة مستقلة.
| الحقول | المستهلكون/الكتابة المثبتة | حد التغطية |
|---|---|---|
| cards/top_ups.total_review, avg_rating | ReviewCount يكتب لكلا النوعين، UpdateReviewAndRatingJob يكتب TopUp؛ Web/API parent/select/filter وHome تظهر العد/المتوسط | شروط status/نافذة الأمر مختلفة؛ S03/Q02 |
| cards.sell_count | CodeSendBuyer::addedSellList يزيد لكل بند كما M02؛ Card list يفرز الأكثر مبيعًا | معنى الوحدة/الطلب غير محسوم |
| cards/top_ups.deleted_at | Card SoftDeletes مقابل TopUp عدم استخدامه | حذف/استعادة/تاريخ الطلب A04/A12 |
| name/slug/image/SEO | Admin controllers/model casts، Web details يبني metadata من meta_* وgetFile؛ slug مشتق عند حفظ الاسم | تفرّد slug والروابط القديمة A12 |
| category_id/status/sort_by/active_children | الإدارة وsaved hooks/job وlive counts، API وheader؛ اختلاف حارس الظهور كما A03-W06 | كامل المستهلكين/المخطط الحي BLOCKED |
لا تغيير DDL أو تكرار 102 سجلًا. تعريفات الحقول في A03-N05، باقي المستهلكين في A12. [مصدر التقييمات](../04-modules/controllers/storefront-catalog.md).

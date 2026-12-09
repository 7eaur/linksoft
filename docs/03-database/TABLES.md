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

## A05-N25 — الهوية والإعدادات واللغة والدعم والمهام
2026-12-02 UTC | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent ca29e4bda4a05e61de4f176272c0848a5c41cace | observed 55e286591ac09b60129153c364212d4d5f1067aa | PARTIAL / STATIC_ONLY. 12 ملفات إنشاء قرئت بالكامل. استخرجنا CREATE/ALTER للجداول المحددة من install.sql (blob 66eb43f2eda641e36f9a7a4b6b65b3f000779294) دون إدراج INSERT أو بيانات أو أرقام auto increment الحالية؛ ليست schema حية. الجدول أدناه تعريف DDL الحالي في dump، لا مخطط ناتج بعد جميع الترحيلات؛ فرق migrations يذكر منفصلًا. عدد الحقول 205، كل حقل معرف COLUMN:table.field في السجل. المعاني أولية؛ نطاق كل writer/reader والاحتفاظ والحذف وUI/role يحتاج A07/A09/A11/A12/A13. لا اختبارات تشغيل.

### users — هوية العميل والمحفظة والتحقق واللغة
[database/migrations/2014_10_12_000000_create_users_table.php L1-L62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2014_10_12_000000_create_users_table.php#L1-L62) · [install.sql L1667-L1714](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1667-L1714). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/User.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/User.php). قيود dump: [install.sql L2154-L2156](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2154-L2156) ADD PRIMARY KEY (`id`),؛ ADD UNIQUE KEY `users_email_unique` (`email`)؛ [install.sql L2504-L2505](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2504-L2505) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L1668-L1668](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1668-L1668) |
| firstname | varchar(255) DEFAULT NULL | الاسم الأول | [install.sql L1669-L1669](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1669-L1669) |
| lastname | varchar(255) DEFAULT NULL | اسم العائلة | [install.sql L1670-L1670](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1670-L1670) |
| username | varchar(255) DEFAULT NULL | اسم الدخول | [install.sql L1671-L1671](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1671-L1671) |
| balance | double NOT NULL DEFAULT 0 | رصيد العميل المالي | [install.sql L1672-L1672](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1672-L1672) |
| referral_id | int(11) DEFAULT NULL | مرجع الإحالة المنطقي | [install.sql L1673-L1673](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1673-L1673) |
| language_id | int(11) DEFAULT NULL | مرجع اللغة المنطقي | [install.sql L1674-L1674](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1674-L1674) |
| email | varchar(255) NOT NULL | البريد ومعرف الحساب/الاستعادة بحسب الجدول | [install.sql L1675-L1675](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1675-L1675) |
| country_code | varchar(255) DEFAULT NULL | رمز الدولة | [install.sql L1676-L1676](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1676-L1676) |
| country | varchar(255) DEFAULT NULL | الدولة | [install.sql L1677-L1677](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1677-L1677) |
| phone_code | varchar(255) DEFAULT NULL | رمز الاتصال | [install.sql L1678-L1678](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1678-L1678) |
| phone | varchar(255) DEFAULT NULL | الهاتف | [install.sql L1679-L1679](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1679-L1679) |
| image | varchar(255) DEFAULT NULL | مرجع صورة | [install.sql L1680-L1680](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1680-L1680) |
| image_driver | varchar(50) DEFAULT NULL | قرص الصورة | [install.sql L1681-L1681](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1681-L1681) |
| state | varchar(255) DEFAULT NULL | المنطقة | [install.sql L1682-L1682](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1682-L1682) |
| city | varchar(255) DEFAULT NULL | المدينة | [install.sql L1683-L1683](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1683-L1683) |
| zip_code | varchar(255) DEFAULT NULL | الرمز البريدي | [install.sql L1684-L1684](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1684-L1684) |
| address_one | text DEFAULT NULL | العنوان الأول | [install.sql L1685-L1685](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1685-L1685) |
| address_two | text DEFAULT NULL | العنوان الثاني | [install.sql L1686-L1686](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1686-L1686) |
| status | tinyint(1) NOT NULL DEFAULT 1 | حالة السجل حسب الجدول | [install.sql L1687-L1687](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1687-L1687) |
| identity_verify | tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 => Not Applied, 1=> Applied, 2=> Approved, 3 => Rejected	' | حالة تحقق الهوية | [install.sql L1688-L1688](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1688-L1688) |
| address_verify | tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 => Not Applied, 1=> Applied, 2=> Approved, 3 => Rejected' | حالة تحقق العنوان | [install.sql L1689-L1689](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1689-L1689) |
| two_fa | tinyint(1) NOT NULL DEFAULT 0 | تمكين التحقق الثنائي | [install.sql L1690-L1690](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1690-L1690) |
| two_fa_verify | tinyint(1) NOT NULL DEFAULT 1 | حالة التحقق الثنائي | [install.sql L1691-L1691](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1691-L1691) |
| two_fa_code | varchar(255) DEFAULT NULL | اعتماد التحقق الثنائي حساس | [install.sql L1692-L1692](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1692-L1692) |
| email_verification | tinyint(1) NOT NULL DEFAULT 1 | حالة التحقق بالبريد | [install.sql L1693-L1693](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1693-L1693) |
| sms_verification | tinyint(1) NOT NULL DEFAULT 1 | حالة التحقق بالرسائل | [install.sql L1694-L1694](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1694-L1694) |
| verify_code | varchar(255) DEFAULT NULL | رمز تحقق حساس | [install.sql L1695-L1695](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1695-L1695) |
| sent_at | datetime DEFAULT NULL | وقت إرسال رمز | [install.sql L1696-L1696](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1696-L1696) |
| last_login | datetime DEFAULT NULL | آخر دخول | [install.sql L1697-L1697](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1697-L1697) |
| last_seen | datetime DEFAULT NULL | آخر نشاط | [install.sql L1698-L1698](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1698-L1698) |
| time_zone | varchar(255) DEFAULT NULL | حقل المنطقة الزمنية؛ مطابقة timezone | [install.sql L1699-L1699](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1699-L1699) |
| password | varchar(255) NOT NULL | تجزئة كلمة المرور؛ لا قيمة | [install.sql L1700-L1700](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1700-L1700) |
| email_verified_at | timestamp NULL DEFAULT NULL | وقت تحقق البريد | [install.sql L1701-L1701](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1701-L1701) |
| deleted_at | timestamp NULL DEFAULT NULL | وقت الحذف المنطقي؛ تحقق من model | [install.sql L1702-L1702](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1702-L1702) |
| timezone | varchar(255) DEFAULT NULL | حقل المنطقة الزمنية؛ مطابقة time_zone | [install.sql L1703-L1703](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1703-L1703) |
| remember_token | varchar(100) DEFAULT NULL | رمز تذكر الجلسة | [install.sql L1704-L1704](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1704-L1704) |
| public_key | varchar(255) DEFAULT NULL | معرف اعتماد API؛ حساس بحسب الاستعمال | [install.sql L1705-L1705](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1705-L1705) |
| secret_key | varchar(255) DEFAULT NULL | اعتماد API حساس | [install.sql L1706-L1706](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1706-L1706) |
| active_dashboard | varchar(50) DEFAULT NULL | اختيار تخطيط الحساب | [install.sql L1707-L1707](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1707-L1707) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L1708-L1708](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1708-L1708) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L1709-L1709](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1709-L1709) |
| github_id | text DEFAULT NULL | معرف حساب خارجي | [install.sql L1710-L1710](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1710-L1710) |
| google_id | text DEFAULT NULL | معرف حساب خارجي | [install.sql L1711-L1711](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1711-L1711) |
| facebook_id | text DEFAULT NULL | معرف حساب خارجي | [install.sql L1712-L1712](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1712-L1712) |
| update_password_token | varchar(255) DEFAULT NULL | اعتماد استعادة حساس | [install.sql L1713-L1713](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1713-L1713) |

### password_reset_tokens — رموز استعادة الحساب
[database/migrations/2014_10_12_100000_create_password_reset_tokens_table.php L1-L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2014_10_12_100000_create_password_reset_tokens_table.php#L1-L27) · [install.sql L1240-L1244](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1240-L1244). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Framework/usage details below. قيود dump: [install.sql L2018-L2019](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2018-L2019) ADD PRIMARY KEY (`email`). لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| email | varchar(255) NOT NULL | البريد ومعرف الحساب/الاستعادة بحسب الجدول | [install.sql L1241-L1241](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1241-L1241) |
| token | varchar(255) NOT NULL | رمز اعتماد حساس؛ لا قيمة | [install.sql L1242-L1242](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1242-L1242) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L1243-L1243](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1243-L1243) |

### password_resets — مخطط استعادة قديم؛ المستهلك الحالي غير مثبت
[database/migrations/2014_10_12_100000_create_password_resets_table.php L1-L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2014_10_12_100000_create_password_resets_table.php#L1-L32) · [install.sql L1228-L1232](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1228-L1232). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Framework/usage details below. قيود dump: [install.sql L2012-L2013](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2012-L2013) ADD KEY `password_resets_email_index` (`email`). لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| email | varchar(255) NOT NULL | البريد ومعرف الحساب/الاستعادة بحسب الجدول | [install.sql L1229-L1229](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1229-L1229) |
| token | varchar(255) NOT NULL | رمز اعتماد حساس؛ لا قيمة | [install.sql L1230-L1230](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1230-L1230) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L1231-L1231](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1231-L1231) |

### failed_jobs — تسجيل مهام queue الفاشلة
[database/migrations/2019_08_19_000000_create_failed_jobs_table.php L1-L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2019_08_19_000000_create_failed_jobs_table.php#L1-L32) · [install.sql L636-L644](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L636-L644). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Framework/usage details below. قيود dump: [install.sql L1896-L1898](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1896-L1898) ADD PRIMARY KEY (`id`),؛ ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)؛ [install.sql L2282-L2283](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2282-L2283) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L637-L637](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L637-L637) |
| uuid | varchar(255) NOT NULL | معرف مهمة فريدة | [install.sql L638-L638](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L638-L638) |
| connection | text NOT NULL | اتصال queue | [install.sql L639-L639](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L639-L639) |
| queue | text NOT NULL | اسم قائمة العمل | [install.sql L640-L640](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L640-L640) |
| payload | longtext NOT NULL | حمولة المهمة؛ محتوى حساس محتمل | [install.sql L641-L641](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L641-L641) |
| exception | longtext NOT NULL | تفاصيل الفشل؛ محتوى حساس محتمل | [install.sql L642-L642](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L642-L642) |
| failed_at | timestamp NOT NULL DEFAULT current_timestamp() | وقت الفشل | [install.sql L643-L643](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L643-L643) |

### personal_access_tokens — رموز Sanctum وحالة استخدامها
[database/migrations/2019_12_14_000001_create_personal_access_tokens_table.php L1-L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2019_12_14_000001_create_personal_access_tokens_table.php#L1-L33) · [install.sql L1327-L1338](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1327-L1338). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Framework/usage details below. قيود dump: [install.sql L2036-L2039](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2036-L2039) ADD PRIMARY KEY (`id`),؛ ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),؛ ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)؛ [install.sql L2402-L2403](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2402-L2403) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L1328-L1328](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1328-L1328) |
| tokenable_type | varchar(255) NOT NULL | نوع مالك الرمز | [install.sql L1329-L1329](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1329-L1329) |
| tokenable_id | bigint(20) UNSIGNED NOT NULL | معرف مالك الرمز | [install.sql L1330-L1330](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1330-L1330) |
| name | varchar(255) NOT NULL | التسمية | [install.sql L1331-L1331](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1331-L1331) |
| token | varchar(64) NOT NULL | رمز اعتماد حساس؛ لا قيمة | [install.sql L1332-L1332](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1332-L1332) |
| abilities | text DEFAULT NULL | صلاحيات الرمز | [install.sql L1333-L1333](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1333-L1333) |
| last_used_at | timestamp NULL DEFAULT NULL | آخر استخدام | [install.sql L1334-L1334](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1334-L1334) |
| expires_at | timestamp NULL DEFAULT NULL | انتهاء الرمز | [install.sql L1335-L1335](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1335-L1335) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L1336-L1336](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1336-L1336) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L1337-L1337](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1337-L1337) |

### admins — حساب الإدارة والصلاحيات والحضور
[database/migrations/2023_06_07_064911_create_admins_table.php L1-L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_07_064911_create_admins_table.php#L1-L39) · [install.sql L47-L65](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L47-L65). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/Admin.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Admin.php). قيود dump: [install.sql L1796-L1799](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1796-L1799) ADD PRIMARY KEY (`id`),؛ ADD UNIQUE KEY `admins_username_unique` (`username`),؛ ADD UNIQUE KEY `admins_email_unique` (`email`)؛ [install.sql L2192-L2193](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2192-L2193) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L48-L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L48-L48) |
| name | varchar(100) DEFAULT NULL | التسمية | [install.sql L49-L49](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L49-L49) |
| username | varchar(50) DEFAULT NULL | اسم الدخول | [install.sql L50-L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L50-L50) |
| email | varchar(191) DEFAULT NULL | البريد ومعرف الحساب/الاستعادة بحسب الجدول | [install.sql L51-L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L51-L51) |
| password | varchar(191) DEFAULT NULL | تجزئة كلمة المرور؛ لا قيمة | [install.sql L52-L52](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L52-L52) |
| image | varchar(191) DEFAULT NULL | مرجع صورة | [install.sql L53-L53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L53-L53) |
| image_driver | varchar(20) DEFAULT NULL | قرص الصورة | [install.sql L54-L54](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L54-L54) |
| phone | varchar(191) DEFAULT NULL | الهاتف | [install.sql L55-L55](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L55-L55) |
| address | text DEFAULT NULL | عنوان الإدارة | [install.sql L56-L56](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L56-L56) |
| role_id | int(11) DEFAULT NULL | مرجع الدور المنطقي | [install.sql L57-L57](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L57-L57) |
| admin_access | text DEFAULT NULL | صلاحيات الإدارة القديمة/المخزنة؛ يلزم المطابقة | [install.sql L58-L58](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L58-L58) |
| last_login | varchar(50) DEFAULT NULL | آخر دخول | [install.sql L59-L59](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L59-L59) |
| last_seen | datetime DEFAULT NULL | آخر نشاط | [install.sql L60-L60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L60-L60) |
| status | tinyint(4) DEFAULT 0 | حالة السجل حسب الجدول | [install.sql L61-L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L61-L61) |
| remember_token | varchar(100) DEFAULT NULL | رمز تذكر الجلسة | [install.sql L62-L62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L62-L62) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L63-L63](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L63-L63) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L64-L64](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L64-L64) |

### basic_controls — إعدادات الهوية والمال والمميزات والإشعارات
[database/migrations/2023_06_10_061241_create_basic_controls_table.php L1-L80](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_10_061241_create_basic_controls_table.php#L1-L80) · [install.sql L80-L163](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L80-L163). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/BasicControl.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/BasicControl.php). قيود dump: [install.sql L1804-L1805](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1804-L1805) ADD PRIMARY KEY (`id`)؛ [install.sql L2198-L2199](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2198-L2199) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L81-L81](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L81-L81) |
| theme | varchar(50) DEFAULT NULL | ثيم المتجر | [install.sql L82-L82](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L82-L82) |
| site_title | varchar(255) DEFAULT NULL | اسم الموقع | [install.sql L83-L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L83-L83) |
| time_zone | varchar(50) DEFAULT NULL | حقل المنطقة الزمنية؛ مطابقة timezone | [install.sql L84-L84](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L84-L84) |
| base_currency | varchar(20) DEFAULT NULL | العملة الأساسية | [install.sql L85-L85](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L85-L85) |
| currency_symbol | varchar(20) DEFAULT NULL | رمز العملة | [install.sql L86-L86](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L86-L86) |
| admin_prefix | varchar(191) DEFAULT NULL | بادئة مسار الإدارة | [install.sql L87-L87](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L87-L87) |
| is_currency_position | enum('left','right') NOT NULL DEFAULT 'left' | موضع العملة | [install.sql L88-L88](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L88-L88) |
| has_space_between_currency_and_amount | tinyint(1) NOT NULL DEFAULT 0 | فاصل العرض | [install.sql L89-L89](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L89-L89) |
| is_force_ssl | tinyint(1) NOT NULL DEFAULT 0 | فرض HTTPS | [install.sql L90-L90](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L90-L90) |
| is_maintenance_mode | tinyint(1) NOT NULL DEFAULT 0 | وضع الصيانة | [install.sql L91-L91](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L91-L91) |
| paginate | int(11) DEFAULT NULL | حجم الصفحة | [install.sql L92-L92](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L92-L92) |
| strong_password | tinyint(1) NOT NULL DEFAULT 0 | سياسة كلمة المرور | [install.sql L93-L93](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L93-L93) |
| registration | tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 => disable, 1 => enable' | إتاحة التسجيل | [install.sql L94-L94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L94-L94) |
| fraction_number | int(11) DEFAULT NULL | عدد الكسور | [install.sql L95-L95](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L95-L95) |
| sender_email | varchar(255) DEFAULT NULL | عنوان المرسل | [install.sql L96-L96](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L96-L96) |
| sender_email_name | varchar(255) DEFAULT NULL | اسم المرسل | [install.sql L97-L97](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L97-L97) |
| email_description | text DEFAULT NULL | محتوى البريد | [install.sql L98-L98](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L98-L98) |
| push_notification | tinyint(1) NOT NULL DEFAULT 0 | تمكين push | [install.sql L99-L99](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L99-L99) |
| in_app_notification | tinyint(1) NOT NULL DEFAULT 0 | تمكين إشعار داخل التطبيق | [install.sql L100-L100](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L100-L100) |
| active_in_app | enum('pusher','reverb') NOT NULL DEFAULT 'pusher' | ناقل البث | [install.sql L101-L101](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L101-L101) |
| email_notification | tinyint(1) NOT NULL DEFAULT 0 | تمكين البريد | [install.sql L102-L102](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L102-L102) |
| email_verification | tinyint(1) NOT NULL DEFAULT 0 | حالة التحقق بالبريد | [install.sql L103-L103](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L103-L103) |
| sms_notification | tinyint(1) NOT NULL DEFAULT 0 | تمكين SMS | [install.sql L104-L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L104-L104) |
| sms_verification | tinyint(1) NOT NULL DEFAULT 0 | حالة التحقق بالرسائل | [install.sql L105-L105](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L105-L105) |
| tawk_id | varchar(255) DEFAULT NULL | معرف محادثة | [install.sql L106-L106](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L106-L106) |
| tawk_status | tinyint(1) NOT NULL DEFAULT 0 | تمكين Tawk | [install.sql L107-L107](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L107-L107) |
| fb_messenger_status | tinyint(1) NOT NULL DEFAULT 0 | تمكين Messenger | [install.sql L108-L108](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L108-L108) |
| fb_app_id | varchar(255) DEFAULT NULL | معرف تطبيق | [install.sql L109-L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L109-L109) |
| fb_page_id | varchar(255) DEFAULT NULL | معرف صفحة | [install.sql L110-L110](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L110-L110) |
| manual_recaptcha | tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 =>inactive, 1 => active' | تمكين CAPTCHA يدوي | [install.sql L111-L111](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L111-L111) |
| google_recaptcha | tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=>inactive, 1 =>active' | تمكين Google reCAPTCHA | [install.sql L112-L112](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L112-L112) |
| recaptcha_admin_login | tinyint(1) NOT NULL DEFAULT 0 COMMENT '	0 => inactive, 1 => active' | مفتاح تحقق CAPTCHA حسب المسار | [install.sql L113-L113](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L113-L113) |
| google_reCapture_admin_login | tinyint(1) NOT NULL DEFAULT 0 COMMENT '	0 => inactive, 1 => active' | حقل إعداد؛ المستهلك التفصيلي في A09 | [install.sql L114-L114](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L114-L114) |
| google_reCaptcha_status_login | tinyint(1) NOT NULL DEFAULT 0 COMMENT '	0 => inactive, 1 => active' | مفتاح تحقق CAPTCHA حسب المسار | [install.sql L115-L115](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L115-L115) |
| google_recaptcha_admin_login | tinyint(1) NOT NULL DEFAULT 0 COMMENT '	0 => inactive, 1 => active' | مفتاح تحقق CAPTCHA حسب المسار | [install.sql L116-L116](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L116-L116) |
| google_reCaptcha_status_registration | tinyint(1) NOT NULL DEFAULT 0 COMMENT '	0 => inactive, 1 => active' | مفتاح تحقق CAPTCHA حسب المسار | [install.sql L117-L117](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L117-L117) |
| reCaptcha_status_login | tinyint(1) NOT NULL DEFAULT 0 COMMENT '	0 => inactive, 1 => active' | مفتاح تحقق CAPTCHA حسب المسار | [install.sql L118-L118](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L118-L118) |
| reCaptcha_status_registration | tinyint(1) NOT NULL DEFAULT 0 COMMENT '	0 => inactive, 1 => active' | مفتاح تحقق CAPTCHA حسب المسار | [install.sql L119-L119](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L119-L119) |
| measurement_id | varchar(255) DEFAULT NULL | معرف القياس | [install.sql L120-L120](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L120-L120) |
| analytic_status | tinyint(1) DEFAULT NULL | تمكين التحليلات | [install.sql L121-L121](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L121-L121) |
| error_log | tinyint(1) DEFAULT NULL | مفتاح التسجيل | [install.sql L122-L122](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L122-L122) |
| is_active_cron_notification | tinyint(1) DEFAULT NULL | إشعارات cron | [install.sql L123-L123](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L123-L123) |
| logo | varchar(255) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L124-L124](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L124-L124) |
| logo_driver | varchar(20) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L125-L125](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L125-L125) |
| favicon | varchar(255) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L126-L126](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L126-L126) |
| favicon_driver | varchar(20) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L127-L127](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L127-L127) |
| admin_logo | varchar(255) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L128-L128](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L128-L128) |
| admin_logo_driver | varchar(20) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L129-L129](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L129-L129) |
| admin_dark_mode_logo | varchar(255) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L130-L130](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L130-L130) |
| admin_dark_mode_logo_driver | varchar(50) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L131-L131](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L131-L131) |
| currency_layer_access_key | varchar(191) DEFAULT NULL | إعداد تحديث أسعار الصرف؛ المفتاح حساس | [install.sql L132-L132](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L132-L132) |
| currency_layer_auto_update_at | varchar(191) DEFAULT NULL | إعداد تحديث أسعار الصرف؛ المفتاح حساس | [install.sql L133-L133](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L133-L133) |
| currency_layer_auto_update | tinyint(1) NOT NULL DEFAULT 0 | إعداد تحديث أسعار الصرف؛ المفتاح حساس | [install.sql L134-L134](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L134-L134) |
| coin_market_cap_app_key | varchar(191) DEFAULT NULL | إعداد تحديث أسعار الصرف؛ المفتاح حساس | [install.sql L135-L135](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L135-L135) |
| coin_market_cap_auto_update_at | varchar(191) DEFAULT NULL | إعداد تحديث أسعار الصرف؛ المفتاح حساس | [install.sql L136-L136](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L136-L136) |
| coin_market_cap_auto_update | tinyint(1) NOT NULL DEFAULT 0 | إعداد تحديث أسعار الصرف؛ المفتاح حساس | [install.sql L137-L137](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L137-L137) |
| date_time_format | varchar(255) DEFAULT NULL | تنسيق التاريخ | [install.sql L138-L138](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L138-L138) |
| contact_number | varchar(20) DEFAULT NULL | رقم التواصل | [install.sql L139-L139](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L139-L139) |
| cookie_status | tinyint(1) NOT NULL DEFAULT 0 | تمكين إشعار الكوكيز | [install.sql L140-L140](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L140-L140) |
| cookie_heading | varchar(255) DEFAULT NULL | محتوى إشعار الكوكيز | [install.sql L141-L141](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L141-L141) |
| cookie_description | text DEFAULT NULL | محتوى إشعار الكوكيز | [install.sql L142-L142](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L142-L142) |
| cookie_button | varchar(255) DEFAULT NULL | محتوى إشعار الكوكيز | [install.sql L143-L143](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L143-L143) |
| cookie_button_link | varchar(255) DEFAULT NULL | محتوى إشعار الكوكيز | [install.sql L144-L144](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L144-L144) |
| cookie_image | varchar(200) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L145-L145](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L145-L145) |
| cookie_image_driver | varchar(50) DEFAULT NULL | مرجع وسائط الهوية/الكوكيز أو قرصها | [install.sql L146-L146](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L146-L146) |
| table_view | enum('flex','scrolling') NOT NULL DEFAULT 'scrolling' COMMENT 'How to show user pannel mobile version table view' | عرض جداول الهاتف | [install.sql L147-L147](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L147-L147) |
| sell_post | tinyint(1) NOT NULL DEFAULT 1 | تمكين بيع الحسابات | [install.sql L148-L148](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L148-L148) |
| payment_expired | int(11) NOT NULL DEFAULT 15 | حد انتهاء الدفع؛ الوحدة تحتاج عقدًا | [install.sql L149-L149](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L149-L149) |
| payment_released | int(11) NOT NULL DEFAULT 7 | حد تحرير الدفع؛ الوحدة تحتاج عقدًا | [install.sql L150-L150](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L150-L150) |
| top_up | tinyint(1) NOT NULL DEFAULT 1 | تمكين الشحن | [install.sql L151-L151](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L151-L151) |
| card | tinyint(1) NOT NULL DEFAULT 1 | تمكين البطاقات | [install.sql L152-L152](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L152-L152) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L153-L153](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L153-L153) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L154-L154](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L154-L154) |
| app_color | varchar(255) DEFAULT NULL | لون التطبيق | [install.sql L155-L155](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L155-L155) |
| app_version | varchar(255) DEFAULT NULL | إصدار التطبيق | [install.sql L156-L156](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L156-L156) |
| app_build | varchar(255) DEFAULT NULL | رقم البناء | [install.sql L157-L157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L157-L157) |
| is_major | varchar(255) DEFAULT NULL | وصف تحديث رئيسي | [install.sql L158-L158](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L158-L158) |
| light_primary_color | varchar(50) DEFAULT NULL | إعداد لون الثيم أو التطبيق | [install.sql L159-L159](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L159-L159) |
| light_secondary_color | varchar(50) DEFAULT NULL | إعداد لون الثيم أو التطبيق | [install.sql L160-L160](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L160-L160) |
| dark_primary_color | varchar(50) DEFAULT NULL | إعداد لون الثيم أو التطبيق | [install.sql L161-L161](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L161-L161) |
| dark_secondary_color | varchar(50) DEFAULT NULL | إعداد لون الثيم أو التطبيق | [install.sql L162-L162](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L162-L162) |

### file_storages — تعريف مزودي الملفات والتهيئة
[database/migrations/2023_06_10_123329_create_file_storages_table.php L1-L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_10_123329_create_file_storages_table.php#L1-L32) · [install.sql L652-L660](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L652-L660). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/FileStorage.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/FileStorage.php). قيود dump: [install.sql L1903-L1904](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1903-L1904) ADD PRIMARY KEY (`id`)؛ [install.sql L2288-L2289](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2288-L2289) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L653-L653](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L653-L653) |
| code | varchar(255) DEFAULT NULL | رمز مزود التخزين | [install.sql L654-L654](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L654-L654) |
| name | varchar(255) DEFAULT NULL | التسمية | [install.sql L655-L655](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L655-L655) |
| status | tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 => active, 0 => inactive' | حالة السجل حسب الجدول | [install.sql L656-L656](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L656-L656) |
| parameters | text DEFAULT NULL | تهيئة مزود التخزين؛ محتوى حساس محتمل | [install.sql L657-L657](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L657-L657) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L658-L658](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L658-L658) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L659-L659](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L659-L659) |

### languages — اللغة واتجاهها وحالتها
[database/migrations/2023_06_17_085447_create_languages_table.php L1-L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_17_085447_create_languages_table.php#L1-L34) · [install.sql L818-L829](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L818-L829). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/Language.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Language.php). قيود dump: [install.sql L1941-L1942](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1941-L1942) ADD PRIMARY KEY (`id`)؛ [install.sql L2324-L2325](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2324-L2325) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L819-L819](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L819-L819) |
| name | varchar(255) DEFAULT NULL | التسمية | [install.sql L820-L820](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L820-L820) |
| short_name | varchar(255) DEFAULT NULL | رمز locale | [install.sql L821-L821](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L821-L821) |
| flag | varchar(255) DEFAULT NULL | مرجع العلم | [install.sql L822-L822](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L822-L822) |
| flag_driver | varchar(255) DEFAULT NULL | قرص العلم | [install.sql L823-L823](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L823-L823) |
| status | tinyint(1) NOT NULL DEFAULT 1 COMMENT '0 => Inactive, 1 => Active' | حالة السجل حسب الجدول | [install.sql L824-L824](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L824-L824) |
| rtl | tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 => Inactive, 1 => Active' | اتجاه RTL | [install.sql L825-L825](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L825-L825) |
| default_status | tinyint(1) NOT NULL DEFAULT 0 | اللغة الافتراضية | [install.sql L826-L826](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L826-L826) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L827-L827](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L827-L827) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L828-L828](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L828-L828) |

### support_tickets — تذاكر الدعم وحالتها
[database/migrations/2023_06_20_080624_create_support_tickets_table.php L1-L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_20_080624_create_support_tickets_table.php#L1-L31) · [install.sql L1541-L1550](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1541-L1550). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/SupportTicket.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicket.php). قيود dump: [install.sql L2112-L2114](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2112-L2114) ADD PRIMARY KEY (`id`),؛ ADD KEY `support_tickets_user_id_index` (`user_id`)؛ [install.sql L2468-L2469](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2468-L2469) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L1542-L1542](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1542-L1542) |
| user_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع صاحب التذكرة | [install.sql L1543-L1543](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1543-L1543) |
| ticket | varchar(255) DEFAULT NULL | مرجع التذكرة | [install.sql L1544-L1544](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1544-L1544) |
| subject | text DEFAULT NULL | موضوع التذكرة | [install.sql L1545-L1545](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1545-L1545) |
| status | tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 => Open, 1 => Answered, 2 => Replied, 3 => Closed	' | 0 open / 1 answered / 2 replied / 3 closed | [install.sql L1546-L1546](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1546-L1546) |
| last_reply | timestamp NULL DEFAULT NULL | وقت آخر رد | [install.sql L1547-L1547](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1547-L1547) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L1548-L1548](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1548-L1548) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L1549-L1549](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1549-L1549) |

### support_ticket_messages — ردود التذاكر وهوية الإدارة
[database/migrations/2023_06_20_080731_create_support_ticket_messages_table.php L1-L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_20_080731_create_support_ticket_messages_table.php#L1-L29) · [install.sql L1573-L1580](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1573-L1580). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/SupportTicketMessage.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicketMessage.php). قيود dump: [install.sql L2125-L2128](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2125-L2128) ADD PRIMARY KEY (`id`),؛ ADD KEY `support_ticket_messages_support_ticket_id_index` (`support_ticket_id`),؛ ADD KEY `support_ticket_messages_admin_id_index` (`admin_id`)؛ [install.sql L2480-L2481](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2480-L2481) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L1574-L1574](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1574-L1574) |
| support_ticket_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع التذكرة | [install.sql L1575-L1575](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1575-L1575) |
| admin_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع الإدارة المجيبة | [install.sql L1576-L1576](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1576-L1576) |
| message | text DEFAULT NULL | نص الرد؛ قد يحوي بيانات خاصة | [install.sql L1577-L1577](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1577-L1577) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L1578-L1578](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1578-L1578) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L1579-L1579](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1579-L1579) |

### support_ticket_attachments — مرفقات الرسائل ومكان تخزينها
[database/migrations/2023_06_20_080833_create_support_ticket_attachments_table.php L1-L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_20_080833_create_support_ticket_attachments_table.php#L1-L29) · [install.sql L1558-L1565](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1558-L1565). up: create، down: dropIfExists (حذف جدول وبياناته إذا نفذ؛ لم ينفذ). Model: [app/Models/SupportTicketAttachment.php ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicketAttachment.php). قيود dump: [install.sql L2119-L2120](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2119-L2120) ADD PRIMARY KEY (`id`)؛ [install.sql L2474-L2475](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2474-L2475) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT. لا FK معلن ضمن ALTER blocks المستخرجة لهذه الجداول؛ العلاقات المنطقية لا تساوي قيدًا.
| الحقل | نوع/nullable/default من DDL | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف الداخلي | [install.sql L1559-L1559](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1559-L1559) |
| support_ticket_message_id | int(11) DEFAULT NULL | مرجع الرسالة | [install.sql L1560-L1560](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1560-L1560) |
| file | varchar(255) DEFAULT NULL | مرجع المرفق | [install.sql L1561-L1561](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1561-L1561) |
| driver | varchar(255) DEFAULT NULL | قرص المرفق | [install.sql L1562-L1562](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1562-L1562) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [install.sql L1563-L1563](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1563-L1563) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التعديل | [install.sql L1564-L1564](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1564-L1564) |

### مطابقة migration ↔ dump والعلاقات والمستهلكون
- users: dump يزيد public_key/secret_key/active_dashboard/github_id/google_id/facebook_id/update_password_token على create الأصلي. لا تفترض نقصًا حاليًا: ترحيلات 2025/4.1 اللاحقة تحتاج مصالحة ترتيبًا. balance double في المصدرين، email unique، username/phone لا unique في DDL، language_id/referral_id int nullable بلا FK معلن. time_zone وtimezone موجودان معًا. [هوية المستخدم](../04-modules/models/user-identity-broadcast.md) يصف casts/hidden/saved hook. [app/Http/Controllers/Auth/RegisterController.php L84-L144](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/RegisterController.php#L84-L144) و[app/Http/Controllers/Api/AuthController.php L43-L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/AuthController.php#L43-L104) إنشاء حساب، [app/Http/Controllers/Api/AuthController.php L151-L262](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/AuthController.php#L151-L262) recovery/token، UsersController L78–120 قراءة/بحث؛ لا إثبات عزل كل الحقول. A05-M11/M15/M19/M21/A05-M22 قائمة. A05-M40: توحيد سياسة تفرد username/phone عند تزامن التسجيل والمراجع ونوعي المنطقة الزمنية، والتحقق من دقة الرصيد ضمن A06/A12. لا دليل فساد مالي أو ازدواج حي.
- admins: dump يزيد role_id int nullable على migration. [app/Models/Admin.php L86-L88](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Admin.php#L86-L88) belongsTo Role؛ guard admin في config/auth؛ username/email nullable unique في الاثنين. A07/A12 مطابقة role_id مع role migration/dump وadmin_access ومستهلكي التفويض؛ لا إثبات صلاحية فعلية. صلاحية وحذف الحساب والإشعارات مرتبطة.
- password_reset_tokens وpassword_resets: التطابق في الأعمدة، الأول PK email والثاني index email بلا PK؛ [config/auth.php L102-L114](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/auth.php#L102-L114) brokers يستخدمان الأول. الثاني UNKNOWN_USAGE، لا حذف أو حكم أنه مهجور. A05-M19 قائم؛ تحقق من عزل العميل/الإدارة والاحتفاظ والانتهاء دون رموز حقيقية. personal_access_tokens morph type/id + composite index/token unique، expires_at nullable؛ [app/Http/Controllers/Api/AuthController.php L91-L143](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/AuthController.php#L91-L143) وL262 createToken؛ A05-M21 قائم، تحقق revocation/abilities/expiry والملكية لا نسخ token. failed_jobs مطابق create وdump، config/queue.php L106 table failed_jobs؛ payload/exception حساس محتمل وuuid unique، A05-M24/A13 لسياسة الاحتفاظ وتنقيح بيانات المهام وإعادة المحاولة.
- basic_controls: dump يزيد coin_market_cap_app_key/auto_update_at/auto_update، contact_number، cookie fields، table_view، sell_post/payment_expired/payment_released/top_up/card، app_* وis_major وألوان light/dark؛ currency_layer_access_key وcurrency_layer_auto_update_at في dump varchar191 مقابل string الافتراضي في create. راجع version4.1/app/colors migrations قبل تقرير فرق نهائي. [app/Models/BasicControl.php L13-L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/BasicControl.php#L13-L26) guarded id وsaved يبطل ConfigureSetting، helpers.php L161–166 cache، BasicControlController وPluginController وEmailConfigController writers من N21/N22؛ [سجل الإعدادات](../09-settings/SETTINGS-REGISTRY.md). تكرار أسماء CAPTCHA القريبة لا يثبت تعارض وظيفي؛ A09/A12 لتتبع كل خيار؛ لا قيمة حية.
- file_storages: create يضيف logo text nullable وdriver string nullable غير موجودين في dump، [app/Models/FileStorage.php L12-L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/FileStorage.php#L12-L14) fillable يتضمنهما وparameters cast array، [app/Http/Controllers/Admin/StorageController.php L45-L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/StorageController.php#L45-L83) يكتب parameters/status وenv. A05-M41: مصالحة مخطط التثبيت والترحيل مع الحقول التي تُكتب فعليًا؛ لا إثبات خطأ حي، A05-M23 قائم للخصوصية/التهيئة. لا قراءة قيم parameters.
- languages: create وdump متوافقان، short_name nullable بلا unique صريح وdefault_status بلا قيد يضمن صفًا واحدًا. [app/Models/Language.php L12-L57](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Language.php#L12-L57) preferredId وhasMany templates/page/content؛ [app/Http/Controllers/Admin/LanguageController.php L34-L129](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/LanguageController.php#L34-L129) transactions وlocks على اللغات وحماية core. A05-M42: تحقق من invariants اللغة الفريدة/افتراضية واحدة/تزامن الكتّاب، ولا ادعاء غياب الحماية التطبيقية أو خلل حي. راجع migrations locale/overrides وN20/N22.
- support_tickets/messages/attachments: create/dump مطابقان؛ tickets user_id indexed unsigned bigint، messages ticket/admin indexed unsigned bigint، attachment support_ticket_message_id signed int بلا index معلن مقابل parent bigint unsigned. علاقات [app/Models/SupportTicket.php L31-L43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicket.php#L31-L43) belongsTo User وhasMany/lastReply، [app/Models/SupportTicketMessage.php L14-L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicketMessage.php#L14-L24) belongsTo ticket/admin وhasMany attachments، [app/Models/SupportTicketAttachment.php L15-L20](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SupportTicketAttachment.php#L15-L20) belongsTo message؛ لا FK فعلي في DDL المستخرج. A05-M43: تحقق نوع مرجع المرفق وفهرسته وعزل الملكية وسياسة حذف الرد/التذكرة/الملفات، لا إثبات orphan حي. A05-M09/M10 وA05-M23 قائمة. [العقود السابقة](../04-modules/models/marketplace-support-transactions.md)؛ A07/A11/A12.
- المقام A05 migrations 17/60؛ 43 متبقية، app 305/305، config 40/40. قراءة dump مقتصرة في المخرجات على DDL المحدد؛ لا قبول بقية DDL أو كل المستهلكين. لا تشغيل PHP/DB أو migrations/rollback أو validator Python كامل أو browser. A05 PARTIAL.


## A05-N26 — الإشعارات والدفع والمحتوى وسجل الدخول
2026-12-02 UTC | PARTIAL / STATIC_ONLY؛ target b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. CREATE/ALTER فقط دون نقل INSERT أو بيانات. كل up في الدفعة ينشئ الجدول وdown يستخدم dropIfExists (لم ينفذ). لا FK معلن في ALTER blocks المستخرجة؛ علاقات النماذج ليست قيود DB. لا مخطط حي أو حصر كامل لمستهلكي الوظائف/اللغة/الثيمين/الواجهة؛ VISUAL_NOT_TESTED.

### fire_base_tokens
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_20_212143_create_fire_base_tokens_table.php) · [DDL L679–686](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L679-L686) · [FireBaseToken](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/FireBaseToken.php). رموز push؛ fillable للحقول الثلاثة وtokenable morphTo. الرمز حساس؛ المرجع polymorphic int signed بلا index مركب معلن؛ تدوير الرمز والملكية والحذف A07/A11/A12 (M49).
قيود: [L1909–1910](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1909-L1910) ADD PRIMARY KEY (`id`)؛ [L2294–2295](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2294-L2295) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L680](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L680-L680) |
| tokenable_id | int(11) DEFAULT NULL | معرف صاحب الرمز | [L681](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L681-L681) |
| tokenable_type | varchar(255) DEFAULT NULL | نوع صاحب الرمز | [L682](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L682-L682) |
| token | text DEFAULT NULL | رمز push حساس | [L683](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L683-L683) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L684](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L684-L684) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L685](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L685-L685) |

### in_app_notifications
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_21_124322_create_in_app_notifications_table.php) · [DDL L771–778](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L771-L778) · [InAppNotification](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/InAppNotification.php). إشعارات داخل التطبيق؛ description cast object وformatted_date من created_at وmorphTo. created_at nullable رغم accessor؛ المرجع polymorphic int signed بلا index مركب. شكل JSON واللغة وملكية الإشعار A08/A11/A12 (M49).
قيود: [L1922–1923](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1922-L1923) ADD PRIMARY KEY (`id`)؛ [L2306–2307](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2306-L2307) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L772](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L772-L772) |
| in_app_notificationable_id | int(11) DEFAULT NULL | معرف المستهدف | [L773](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L773-L773) |
| in_app_notificationable_type | varchar(255) DEFAULT NULL | نوع المستهدف | [L774](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L774-L774) |
| description | text NOT NULL | الوصف أو المحتوى؛ cast حسب النموذج | [L775](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L775-L775) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L776](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L776-L776) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L777](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L777-L777) |

### gateways
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_06_22_084256_create_gateways_table.php) · [DDL L694–715](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L694-L715) · [Gateway](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Gateway.php). بوابات الدفع؛ casts object للمعلمات والعملات؛ scopeAutomatic/scopeManual يفصلان id عند 1000 لا is_manual؛ countGatewayCurrency يقرأ currencies. create يحوي is_subscription/subscription_on غير موجودين في dump؛ sort_by/is_manual nullable في dump خلاف create؛ unique(code) في dump غير معلن في create. إدارة/checkout/IPN A06/A07/A09/A12 (M44).
قيود: [L1915–1917](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1915-L1917) ADD PRIMARY KEY (`id`),؛ ADD UNIQUE KEY `gateways_code_unique` (`code`)؛ [L2300–2301](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2300-L2301) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L695](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L695-L695) |
| code | varchar(191) NOT NULL | رمز البوابة | [L696](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L696-L696) |
| name | varchar(191) NOT NULL | الاسم | [L697](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L697-L697) |
| sort_by | int(11) DEFAULT 1 | ترتيب العرض | [L698](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L698-L698) |
| image | varchar(191) DEFAULT NULL | مرجع الصورة | [L699](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L699-L699) |
| driver | varchar(20) DEFAULT NULL | مشغل التخزين | [L700](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L700-L700) |
| status | tinyint(1) NOT NULL DEFAULT 1 COMMENT '0: inactive, 1: active' | الحالة وفق تعليق DDL | [L701](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L701-L701) |
| parameters | text DEFAULT NULL | معلمات حساسة محتملة | [L702](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L702-L702) |
| currencies | text DEFAULT NULL | تهيئة العملات | [L703](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L703-L703) |
| extra_parameters | text DEFAULT NULL | معلمات إضافية حساسة محتملة | [L704](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L704-L704) |
| supported_currency | varchar(255) DEFAULT NULL | العملات المدعومة | [L705](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L705-L705) |
| receivable_currencies | text DEFAULT NULL | عملات الاستلام | [L706](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L706-L706) |
| description | text DEFAULT NULL | الوصف أو المحتوى؛ cast حسب النموذج | [L707](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L707-L707) |
| currency_type | tinyint(1) NOT NULL DEFAULT 1 | نوع العملة؛ القيم تحتاج تدقيق | [L708](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L708-L708) |
| is_sandbox | tinyint(1) NOT NULL DEFAULT 0 | علامة sandbox | [L709](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L709-L709) |
| environment | enum('test','live') NOT NULL DEFAULT 'live' | بيئة test/live | [L710](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L710-L710) |
| is_manual | tinyint(1) DEFAULT 1 | علامة يدوي | [L711](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L711-L711) |
| note | text DEFAULT NULL | ملاحظة | [L712](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L712-L712) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L713](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L713-L713) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L714](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L714-L714) |

### pages
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_07_18_084411_create_pages_table.php) · [DDL L1125–1147](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1125-L1147) · [Page](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Page.php). الصفحة وSEO والقالب والرابط؛ details hasOne بلا تصفية لغة في العلاقة نفسها، getLanguageEditClass يفحص page_id/language_id، getMetaRobots يقرأ meta_robots. create meta_keywords string مقابل text في dump؛ og_description/meta_robots في dump لا في create. version4.1 يضيف SEO إلى cards/top_ups/sell_posts لا pages في المقاطع المقروءة. A08/A09/A12 (M45).
قيود: [L2000–2001](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2000-L2001) ADD PRIMARY KEY (`id`)؛ [L2378–2379](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2378-L2379) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L1126](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1126-L1126) |
| name | varchar(255) DEFAULT NULL | الاسم | [L1127](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1127-L1127) |
| slug | varchar(255) DEFAULT NULL | مسار الصفحة | [L1128](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1128-L1128) |
| template_name | varchar(191) DEFAULT NULL | اسم القالب | [L1129](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1129-L1129) |
| custom_link | varchar(255) DEFAULT NULL | رابط مخصص | [L1130](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1130-L1130) |
| page_title | varchar(255) DEFAULT NULL | عنوان الصفحة | [L1131](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1131-L1131) |
| meta_title | varchar(255) DEFAULT NULL | عنوان SEO | [L1132](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1132-L1132) |
| meta_keywords | text DEFAULT NULL | كلمات SEO | [L1133](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1133-L1133) |
| meta_description | text DEFAULT NULL | وصف SEO | [L1134](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1134-L1134) |
| og_description | text DEFAULT NULL | وصف المشاركة | [L1135](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1135-L1135) |
| meta_robots | text DEFAULT NULL | تعليمات الفهرسة | [L1136](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1136-L1136) |
| meta_image | varchar(255) DEFAULT NULL | صورة metadata | [L1137](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1137-L1137) |
| meta_image_driver | varchar(50) DEFAULT NULL | مشغل تخزينها | [L1138](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1138-L1138) |
| breadcrumb_image | varchar(255) DEFAULT NULL | صورة مسار التنقل | [L1139](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1139-L1139) |
| breadcrumb_image_driver | varchar(50) DEFAULT NULL | مشغل تخزينها | [L1140](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1140-L1140) |
| breadcrumb_status | tinyint(4) NOT NULL DEFAULT 1 COMMENT '0 => inactive, 1 => active' | إتاحة مسار التنقل | [L1141](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1141-L1141) |
| status | tinyint(4) NOT NULL DEFAULT 1 COMMENT '0 => unpublish, 1 => publish' | الحالة وفق تعليق DDL | [L1142](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1142-L1142) |
| type | tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 => admin create, 1 => developer create, 2 => create for menus' | نوع السجل حسب السياق | [L1143](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1143-L1143) |
| is_breadcrumb_img | tinyint(4) NOT NULL DEFAULT 1 | علامة صورة مسار التنقل | [L1144](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1144-L1144) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1145](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1145-L1145) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1146](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1146-L1146) |

### manage_menus
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_07_22_130913_create_manage_menus_table.php) · [DDL L867–874](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L867-L874) · [ManageMenu](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ManageMenu.php). القائمة؛ menu_items cast array وsaved يمسح headerMenu/footerMenu؛ theme في dump لا create ولا fillable. تتبع الثيمين ومسار الكتابة A08/A09/A13 (M45).
قيود: [L1953–1954](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1953-L1954) ADD PRIMARY KEY (`id`)؛ [L2336–2337](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2336-L2337) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L868](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L868-L868) |
| menu_section | varchar(255) NOT NULL | قسم القائمة | [L869](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L869-L869) |
| theme | varchar(50) DEFAULT NULL | الثيم | [L870](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L870-L870) |
| menu_items | varchar(255) NOT NULL | عناصر القائمة؛ array | [L871](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L871-L871) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L872](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L872-L872) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L873](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L873-L873) |

### contents
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_08_20_140757_create_contents_table.php) · [DDL L389–396](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L389-L396) · [Content](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Content.php). كتل المحتوى؛ media cast object وcontentDetails hasMany؛ ربط نوع الكتلة والأصول ومستهلكي العرض والتحرير A08/A09.
قيود: [L1861–1862](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1861-L1862) ADD PRIMARY KEY (`id`)؛ [L2252–2253](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2252-L2253) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L390](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L390-L390) |
| name | varchar(255) DEFAULT NULL | الاسم | [L391](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L391-L391) |
| type | varchar(255) DEFAULT NULL | نوع السجل حسب السياق | [L392](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L392-L392) |
| media | text DEFAULT NULL | وسائط؛ object | [L393](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L393-L393) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L394](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L394-L394) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L395](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L395-L395) |

### content_details
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_08_20_140808_create_content_details_table.php) · [DDL L476–483](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L476-L483) · [ContentDetails](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ContentDetails.php). ترجمات الكتل؛ description cast object وTranslatable بمفتاح content_id وbelongsTo Content؛ index منفصل لكل مرجع وليس unique مركبًا؛ fallback والتفرد A09/A12 (M48).
قيود: [L1867–1870](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1867-L1870) ADD PRIMARY KEY (`id`),؛ ADD KEY `content_details_content_id_index` (`content_id`),؛ ADD KEY `content_details_language_id_index` (`language_id`)؛ [L2258–2259](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2258-L2259) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L477](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L477-L477) |
| content_id | bigint(20) UNSIGNED NOT NULL | مرجع الكتلة | [L478](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L478-L478) |
| language_id | bigint(20) UNSIGNED NOT NULL | مرجع اللغة | [L479](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L479-L479) |
| description | longtext DEFAULT NULL | الوصف أو المحتوى؛ cast حسب النموذج | [L480](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L480-L480) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L481](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L481-L481) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L482](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L482-L482) |

### user_logins
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_09_07_151706_create_user_logins_table.php) · [DDL L1741–1755](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1741-L1755) · [UserLogin](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/UserLogin.php). تاريخ تسجيل الدخول؛ fillable لحقول المستخدم والموقع والجهاز؛ بيانات شخصية؛ الكاتب وعرض الإدارة والاحتفاظ والصلاحيات A07/A12.
قيود: [L2168–2170](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2168-L2170) ADD PRIMARY KEY (`id`),؛ ADD KEY `user_logins_user_id_index` (`user_id`)؛ [L2516–2517](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2516-L2517) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L1742](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1742-L1742) |
| user_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع المستخدم | [L1743](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1743-L1743) |
| longitude | varchar(255) DEFAULT NULL | خط الطول؛ حساس | [L1744](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1744-L1744) |
| latitude | varchar(255) DEFAULT NULL | خط العرض؛ حساس | [L1745](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1745-L1745) |
| country_code | varchar(255) DEFAULT NULL | رمز البلد | [L1746](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1746-L1746) |
| location | varchar(255) DEFAULT NULL | الموقع؛ حساس | [L1747](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1747-L1747) |
| country | varchar(255) DEFAULT NULL | البلد | [L1748](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1748-L1748) |
| ip_address | varchar(255) DEFAULT NULL | عنوان IP؛ حساس | [L1749](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1749-L1749) |
| browser | varchar(255) DEFAULT NULL | المتصفح | [L1750](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1750-L1750) |
| os | varchar(255) DEFAULT NULL | نظام التشغيل | [L1751](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1751-L1751) |
| get_device | varchar(255) DEFAULT NULL | الجهاز | [L1752](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1752-L1752) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1753](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1753-L1753) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1754](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1754-L1754) |

### transactions
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_09_09_105217_create_transactions_table.php) · [DDL L1648–1659](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1648-L1659) · [Transaction](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Transaction.php). حركة مالية؛ user belongsTo وtransactional morphTo؛ localizedRemarks يترجم بعض أنواع الطلبات ويرجع النص؛ creating يولد trx_id داخل generateOrderNumber مع lockForUpdate وexists؛ trx_id بلا unique معلن وamount_in_base double nullable؛ التزامن والتقريب A06/A12 (M47).
قيود: [L2147–2149](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2147-L2149) ADD PRIMARY KEY (`id`),؛ ADD KEY `transactions_user_id_index` (`user_id`)؛ [L2498–2499](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2498-L2499) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L1649](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1649-L1649) |
| transactional_id | int(11) DEFAULT NULL | معرف الكيان المالي | [L1650](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1650-L1650) |
| transactional_type | varchar(255) DEFAULT NULL | نوع الكيان المالي | [L1651](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1651-L1651) |
| user_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع المستخدم | [L1652](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1652-L1652) |
| amount_in_base | double DEFAULT 0 | مبلغ بالعملة الأساسية؛ double | [L1653](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1653-L1653) |
| trx_type | varchar(255) DEFAULT NULL | نوع الحركة | [L1654](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1654-L1654) |
| remarks | varchar(255) DEFAULT NULL | وصف الحركة | [L1655](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1655-L1655) |
| trx_id | varchar(255) DEFAULT NULL | مرجع العملية | [L1656](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1656-L1656) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1657](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1657-L1657) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1658](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1658-L1658) |

### deposits
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_09_19_131540_create_deposits_table.php) · [DDL L605–628](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L605-L628) · [Deposit](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Deposit.php). إيداع/دفع؛ information cast object، depositable morphTo وtransactional morphOne وuser/gateway belongsTo؛ saved يمسح paymentRecord؛ creating يولد trx_id؛ prunable يستهدف pending الأقدم من يومين عند تشغيل pruning؛ getStatusClass للحالة. payment_crypto_currency في dump لا create؛ يضيفه migration 2025_01_22_131841_add_field_to_deposits_table.php L13–15 وdown لا يعكسه L23–25 (M46). trx_id بلا unique معلن وamount_in_base double (M47). callback والتسوية A06/A07/A13.
قيود: [L1888–1891](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1888-L1891) ADD PRIMARY KEY (`id`),؛ ADD KEY `deposits_user_id_index` (`user_id`),؛ ADD KEY `deposits_payment_method_id_index` (`payment_method_id`)؛ [L2276–2277](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2276-L2277) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L606](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L606-L606) |
| depositable_id | int(11) DEFAULT NULL | معرف الكيان المدفوع له | [L607](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L607-L607) |
| depositable_type | varchar(255) DEFAULT NULL | نوع الكيان المدفوع له | [L608](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L608-L608) |
| user_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع المستخدم | [L609](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L609-L609) |
| payment_method_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع البوابة | [L610](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L610-L610) |
| payment_method_currency | varchar(255) DEFAULT NULL | عملة وسيلة الدفع | [L611](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L611-L611) |
| amount | decimal(18,8) NOT NULL DEFAULT 0.00000000 | المبلغ | [L612](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L612-L612) |
| amount_in_base | double NOT NULL DEFAULT 0 | مبلغ بالعملة الأساسية؛ double | [L613](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L613-L613) |
| percentage_charge | decimal(18,8) NOT NULL DEFAULT 0.00000000 | عمولة نسبية | [L614](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L614-L614) |
| fixed_charge | decimal(18,8) NOT NULL DEFAULT 0.00000000 | عمولة ثابتة | [L615](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L615-L615) |
| charge | decimal(18,8) NOT NULL DEFAULT 0.00000000 | إجمالي الرسوم | [L616](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L616-L616) |
| payable_amount | decimal(18,8) NOT NULL DEFAULT 0.00000000 COMMENT 'Amount payed' | المبلغ المستحق للدفع | [L617](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L617-L617) |
| btc_amount | decimal(18,8) DEFAULT NULL | مبلغ BTC | [L618](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L618-L618) |
| btc_wallet | varchar(255) DEFAULT NULL | عنوان المحفظة؛ حساس محتمل | [L619](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L619-L619) |
| payment_id | varchar(255) DEFAULT NULL | مرجع خارجي للدفع | [L620](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L620-L620) |
| information | text DEFAULT NULL | بيانات دفع؛ object وحساسة محتملة | [L621](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L621-L621) |
| trx_id | varchar(255) DEFAULT NULL | مرجع العملية | [L622](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L622-L622) |
| status | tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=pending, 1=success, 2=request, 3=rejected' | الحالة وفق تعليق DDL | [L623](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L623-L623) |
| note | text DEFAULT NULL | ملاحظة | [L624](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L624-L624) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L625](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L625-L625) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L626](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L626-L626) |
| payment_crypto_currency | varchar(255) DEFAULT NULL | عملة الدفع الرقمية | [L627](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L627-L627) |

### page_details
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_10_02_162152_create_page_details_table.php) · [DDL L1182–1191](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1182-L1191) · [PageDetail](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/PageDetail.php). محتوى صفحة مترجم؛ Translatable بمفتاح page_id وsections cast array وpage/language belongsTo. لا unique مركب أو index للصفحة/اللغة معلن؛ اختيار اللغة والأقسام A08/A09/A12 (M48).
قيود: [L2006–2007](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2006-L2007) ADD PRIMARY KEY (`id`)؛ [L2384–2385](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2384-L2385) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L1183](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1183-L1183) |
| page_id | bigint(20) UNSIGNED DEFAULT NULL | مرجع الصفحة | [L1184](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1184-L1184) |
| language_id | int(10) UNSIGNED DEFAULT NULL | مرجع اللغة | [L1185](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1185-L1185) |
| name | varchar(255) DEFAULT NULL | الاسم | [L1186](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1186-L1186) |
| content | longtext DEFAULT NULL | محتوى الصفحة | [L1187](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1187-L1187) |
| sections | text DEFAULT NULL | أقسام الصفحة؛ array | [L1188](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1188-L1188) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1189](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1189-L1189) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1190](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1190-L1190) |

### maintenance_modes
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_10_04_102054_create_maintenance_modes_table.php) · [DDL L844–852](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L844-L852) · [MaintenanceMode](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/MaintenanceMode.php). شاشة الصيانة؛ fillable heading/description/image/image_driver؛ مصدر التفعيل والتخزين والتخطي A08/A09/A13.
قيود: [L1947–1948](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1947-L1948) ADD PRIMARY KEY (`id`)؛ [L2330–2331](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2330-L2331) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | معرف داخلي | [L845](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L845-L845) |
| heading | varchar(255) NOT NULL | عنوان الصيانة | [L846](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L846-L846) |
| description | text NOT NULL | الوصف أو المحتوى؛ cast حسب النموذج | [L847](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L847-L847) |
| image | varchar(255) NOT NULL | مرجع الصورة | [L848](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L848-L848) |
| image_driver | varchar(255) NOT NULL | مشغل تخزين الصورة | [L849](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L849-L849) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L850](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L850-L850) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L851](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L851-L851) |

### حدود التحقق
131 عمودًا من dump؛ حقلا الاشتراك في create فقط لا يدخلان مقام DDL وسيصالحان في A12. فروق null/default/نوع وقيد موثقة أعلاه؛ لم يثبت مخطط حي. [KNOWN-ISSUES](../KNOWN-ISSUES.md) A05-M44–49. [عقود المحتوى والمال](../04-modules/models/content-finance-settings-notifications.md) و[الطلبات والصفحات والإشعارات](../04-modules/models/order-page-notification-payout-role.md). حصر جميع المستهلكين والاختبارات في الوحدات المالكة.


## A05-N27 — قوالب الإشعارات والمدونات والطوابير والكتالوج والتقييمات
2026-12-02 UTC | PARTIAL / STATIC_ONLY؛ target b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. قراءة 12 create بالترتيب وترحيلين لاحقين لحسم التعارض؛ لا إعادة في الدفعة التالية. CREATE/ALTER دون نقل INSERT. كل create له down dropIfExists؛ لم ينفذ. لا FK معلن في ALTER blocks المستخرجة. [نماذج المحتوى والكتالوج](../04-modules/models/core-admin-content-catalog.md) توثق Admin/BlogController L20–273 CRUD/SEO/status وBlogCategoryController L12–96 وFrontend/BlogController L17–68 عرض/بحث/فلترة؛ [الإشعارات](../04-modules/models/order-page-notification-payout-role.md) و[البنية](../09-settings/infrastructure-config-contracts.md). لا حصر جميع المستهلكين أو اختبار وظيفي/بصري.

### notification_templates
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_10_05_124445_create_notify_templates_table.php) · [DDL L1017–1034](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1017-L1034) · [NotificationTemplate](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/NotificationTemplate.php). قوالب mail/sms/in_app/push؛ status وshort_keys cast array؛ forRecipient يختار لغة فعالة مفضلة ثم en ثم default ويطابق template_key وnotify_for ويرتب id؛ لا unique مركب للغة/المفتاح/الجمهور. M50؛ A09/A11/A12. create مطابق للـDDL.
قيود: [L1977–1979](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1977-L1979) ADD PRIMARY KEY (`id`),؛ ADD KEY `notification_templates_language_id_index` (`language_id`)؛ [L2360–2361](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2360-L2361) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1018](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1018-L1018) |
| language_id | bigint(20) UNSIGNED NOT NULL | مرجع اللغة | [L1019](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1019-L1019) |
| name | varchar(255) DEFAULT NULL | الاسم | [L1020](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1020-L1020) |
| email_from | varchar(255) DEFAULT NULL | هوية مرسل البريد | [L1021](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1021-L1021) |
| template_key | varchar(255) DEFAULT NULL | مفتاح القالب | [L1022](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1022-L1022) |
| subject | text DEFAULT NULL | عنوان الرسالة | [L1023](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1023-L1023) |
| short_keys | text DEFAULT NULL | متغيرات القالب؛ array | [L1024](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1024-L1024) |
| email | text DEFAULT NULL | محتوى البريد | [L1025](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1025-L1025) |
| sms | text DEFAULT NULL | محتوى SMS | [L1026](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1026-L1026) |
| in_app | text DEFAULT NULL | محتوى الإشعار الداخلي | [L1027](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1027-L1027) |
| push | text DEFAULT NULL | محتوى push | [L1028](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1028-L1028) |
| status | text DEFAULT NULL COMMENT '	mail = 0(inactive), mail = 1(active), sms = 0(inactive), sms = 1(active), in_app = 0(inactive), in_app = 1(active), push = 0(inactive), push = 1(active)' | الحالة وفق عقد الجدول | [L1029](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1029-L1029) |
| notify_for | tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 => user, 1 => admin' | الجمهور 0 عميل/1 إدارة | [L1030](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1030-L1030) |
| lang_code | varchar(255) DEFAULT NULL | رمز اللغة | [L1031](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1031-L1031) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء؛ Unix في jobs | [L1032](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1032-L1032) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1033](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1033-L1033) |

### manual_sms_configs
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_10_19_140559_create_manual_sms_configs_table.php) · [DDL L892–901](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L892-L901) · [ManualSmsConfig](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ManualSmsConfig.php). طلب SMS اليدوي: method/url وheader/param/form؛ fillable لهذه الحقول دون cast معلن. لا نقل القيم أو إرسال طلب؛ create مطابق. حماية الإعداد والتحقق من الوجهة A07/A09/A11.
قيود: [L1959–1960](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1959-L1960) ADD PRIMARY KEY (`id`)؛ [L2342–2343](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2342-L2343) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L893](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L893-L893) |
| action_method | varchar(255) DEFAULT NULL | طريقة HTTP | [L894](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L894-L894) |
| action_url | varchar(255) DEFAULT NULL | وجهة HTTP | [L895](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L895-L895) |
| header_data | text DEFAULT NULL | تهيئة headers؛ حساسة محتملة | [L896](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L896-L896) |
| param_data | text DEFAULT NULL | تهيئة query؛ حساسة محتملة | [L897](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L897-L897) |
| form_data | text DEFAULT NULL | تهيئة body؛ حساسة محتملة | [L898](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L898-L898) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء؛ Unix في jobs | [L899](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L899-L899) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L900](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L900-L900) |

### jobs
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_10_19_161530_create_jobs_table.php) · [DDL L786–794](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L786-L794) · [queue config](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/queue.php). طابور Laravel database؛ queue indexed وpayload longtext وattempts unsigned tinyint وحقول Unix unsigned int. config/queue.php default sync، database.table=jobs، retry_after=90، after_commit=false. لا إثبات عامل حي؛ create مطابق. A13 وQ01.
قيود: [L1928–1930](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1928-L1930) ADD PRIMARY KEY (`id`),؛ ADD KEY `jobs_queue_index` (`queue`)؛ [L2312–2313](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2312-L2313) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L787](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L787-L787) |
| queue | varchar(255) NOT NULL | اسم الطابور | [L788](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L788-L788) |
| payload | longtext NOT NULL | حمولة المهمة؛ حساسة محتملة | [L789](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L789-L789) |
| attempts | tinyint(3) UNSIGNED NOT NULL | عدد المحاولات | [L790](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L790-L790) |
| reserved_at | int(10) UNSIGNED DEFAULT NULL | وقت الحجز Unix | [L791](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L791-L791) |
| available_at | int(10) UNSIGNED NOT NULL | وقت الإتاحة Unix | [L792](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L792-L792) |
| created_at | int(10) UNSIGNED NOT NULL | وقت الإنشاء؛ Unix في jobs | [L793](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L793-L793) |

### blog_categories
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_12_10_085818_create_blog_categories_table.php) · [DDL L218–225](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L218-L225) · [BlogCategory](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/BlogCategory.php). تصنيف المقالات؛ blogs hasMany وfillable name/slug؛ status int default 1 في dump غائب من create؛ الإدارة تضبط الحالة عبر مسار مستقل موثق. M51؛ A09/A12.
قيود: [L1816–1817](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1816-L1817) ADD PRIMARY KEY (`id`)؛ [L2210–2211](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2210-L2211) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L219](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L219-L219) |
| name | varchar(100) DEFAULT NULL | الاسم | [L220](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L220-L220) |
| slug | varchar(100) DEFAULT NULL | مسار الرابط | [L221](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L221-L221) |
| status | int(11) NOT NULL DEFAULT 1 | الحالة وفق عقد الجدول | [L222](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L222-L222) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء؛ Unix في jobs | [L223](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L223-L223) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L224](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L224-L224) |

### blogs
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_12_10_094858_create_blogs_table.php) · [DDL L178–198](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L178-L198) · [Blog](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Blog.php). رأس المقال وصوره وSEO والنشر؛ details hasOne بلا لغة في العلاقة، category belongsTo، meta_keywords cast array؛ banner_image_driver string default255 مقابل varchar(10) dump، category_id signed int بلا index مقابل PK bigint unsigned. slug موجود في create/dump ثم يضاف ثانية في 2025-01-20 دون guard. M51/M52؛ A09/A12/A13.
قيود: [L1810–1811](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1810-L1811) ADD PRIMARY KEY (`id`)؛ [L2204–2205](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2204-L2205) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L179](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L179-L179) |
| category_id | int(11) DEFAULT NULL | مرجع التصنيف | [L180](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L180-L180) |
| slug | varchar(255) DEFAULT NULL | مسار الرابط | [L181](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L181-L181) |
| blog_image | varchar(255) DEFAULT NULL | صورة المقال | [L182](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L182-L182) |
| blog_image_driver | varchar(255) DEFAULT NULL | مشغل تخزينها | [L183](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L183-L183) |
| banner_image | text DEFAULT NULL | صورة البانر | [L184](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L184-L184) |
| banner_image_driver | varchar(10) DEFAULT NULL | مشغل تخزينها | [L185](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L185-L185) |
| breadcrumb_status | varchar(255) DEFAULT NULL | إتاحة مسار التنقل | [L186](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L186-L186) |
| breadcrumb_image | varchar(255) DEFAULT NULL | صورة مسار التنقل | [L187](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L187-L187) |
| breadcrumb_image_driver | varchar(255) DEFAULT NULL | مشغل تخزينها | [L188](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L188-L188) |
| status | tinyint(1) NOT NULL DEFAULT 0 | الحالة وفق عقد الجدول | [L189](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L189-L189) |
| page_title | varchar(255) DEFAULT NULL | عنوان الصفحة | [L190](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L190-L190) |
| meta_title | varchar(255) DEFAULT NULL | عنوان SEO | [L191](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L191-L191) |
| meta_keywords | varchar(255) DEFAULT NULL | كلمات SEO؛ array في Blog | [L192](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L192-L192) |
| meta_description | text DEFAULT NULL | وصف SEO | [L193](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L193-L193) |
| meta_image | varchar(255) DEFAULT NULL | صورة metadata | [L194](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L194-L194) |
| meta_image_driver | varchar(255) DEFAULT NULL | مشغل تخزينها | [L195](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L195-L195) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء؛ Unix في jobs | [L196](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L196-L196) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L197](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L197-L197) |

### blog_details
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2023_12_10_094925_create_blog_details_table.php) · [DDL L243–251](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L243-L251) · [BlogDetails](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/BlogDetails.php). محتوى المقال المترجم؛ Translatable بمفتاح blog_id وbelongsTo Blog؛ pin_title في create لا dump؛ blog_id/language_id signed int nullable بلا index/unique مركب ولا FK معلن. M51؛ راجع M48. A09/A12.
قيود: [L1822–1823](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1822-L1823) ADD PRIMARY KEY (`id`)؛ [L2216–2217](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2216-L2217) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L244](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L244-L244) |
| blog_id | int(11) DEFAULT NULL | مرجع المقال | [L245](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L245-L245) |
| language_id | int(11) DEFAULT NULL | مرجع اللغة | [L246](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L246-L246) |
| title | varchar(255) DEFAULT NULL | العنوان المترجم | [L247](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L247-L247) |
| description | text DEFAULT NULL | المحتوى المترجم | [L248](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L248-L248) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء؛ Unix في jobs | [L249](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L249-L249) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L250](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L250-L250) |

### notification_settings
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_04_30_091056_create_notification_settings_table.php) · [DDL L999–1009](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L999-L1009) · [NotificationSettings](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/NotificationSettings.php). تفضيلات المستلم polymorphic؛ مفاتيح القنوات الأربعة cast array وnotifyable morphTo؛ create الأول مطابق؛ create الثاني 2024-12-23 ينشئ الاسم نفسه مع id/timestamps فقط بلا guard؛ كلا down يحذف الجدول. M53؛ A11/A12/A13.
قيود: [L1971–1972](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1971-L1972) ADD PRIMARY KEY (`id`)؛ [L2354–2355](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2354-L2355) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1000](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1000-L1000) |
| notifyable_id | int(11) DEFAULT NULL | معرف المستلم | [L1001](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1001-L1001) |
| notifyable_type | varchar(255) DEFAULT NULL | نوع المستلم | [L1002](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1002-L1002) |
| template_email_key | text DEFAULT NULL | تفضيلات البريد؛ array | [L1003](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1003-L1003) |
| template_sms_key | text DEFAULT NULL | تفضيلات SMS؛ array | [L1004](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1004-L1004) |
| template_in_app_key | text DEFAULT NULL | تفضيلات داخل التطبيق؛ array | [L1005](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1005-L1005) |
| template_push_key | text DEFAULT NULL | تفضيلات push؛ array | [L1006](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1006-L1006) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء؛ Unix في jobs | [L1007](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1007-L1007) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1008](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1008-L1008) |

### categories
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_06_26_153713_create_categories_table.php) · [DDL L354–365](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L354-L365) · [Category](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Category.php). إعادة قراءة create في target: image/driver مقابل icon؛ الحالة والنوع والترتيب والعداد والحذف الناعم مثبتة سابقًا. Category withLiveCounts وcat_data وUpdateChildCountJob موثقة؛ راجع A03-N05/N07.
قيود: [L1848–1849](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1848-L1849) ADD PRIMARY KEY (`id`)؛ [L2240–2241](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2240-L2241) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.
تمت مطابقة 10 COLUMN موجودة دون تكرار؛ قاموس الحقول في TABLES A02/A03؛ وُسع DB بدليل create.

### cards
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_07_06_192044_create_cards_table.php) · [DDL L293–320](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L293-L320) · [Card](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Card.php). create: is_trending مقابل trending؛ total_review/avg_rating وSEO غائبة من create؛ version4.1 يضيف SEO. SoftDeletes وslug saving وUpdateChildCountJob saved؛ راجع A03-N05/N07 وA02.
قيود: [L1834–1836](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1834-L1836) ADD PRIMARY KEY (`id`),؛ ADD KEY `cards_category_id_index` (`category_id`)؛ [L2228–2229](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2228-L2229) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.
تمت مطابقة 26 COLUMN موجودة دون تكرار؛ قاموس الحقول في TABLES A02/A03؛ وُسع DB بدليل create.

### card_services
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_07_07_114057_create_card_services_table.php) · [DDL L328–346](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L328-L346) · [CardService](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/CardService.php). create: offered_sell/max_sell/old_data/campaign_data غائبة؛ السعر والخصم والعروض في A03-N05، snapshots/عدادات A03-CA03/CA08؛ لا تكرار المشكلة.
قيود: [L1841–1843](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1841-L1843) ADD PRIMARY KEY (`id`),؛ ADD KEY `card_services_card_id_index` (`card_id`)؛ [L2234–2235](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2234-L2235) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.
تمت مطابقة 17 COLUMN موجودة دون تكرار؛ قاموس الحقول في TABLES A02/A03؛ وُسع DB بدليل create.

### codes
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_07_07_133317_create_codes_table.php) · [DDL L373–381](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L373-L381) · [Code](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Code.php). create: morphs(codeable) يطابق dump، passcode nullable وحالة active/inactive، index مركب غير unique؛ أسرار البطاقات لا تُنسخ؛ الاستيراد والتسليم والتزامن في A02-N01/N03.
قيود: [L1854–1856](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1854-L1856) ADD PRIMARY KEY (`id`),؛ ADD KEY `codes_codeable_type_codeable_id_index` (`codeable_type`,`codeable_id`)؛ [L2246–2247](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2246-L2247) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.
تمت مطابقة 7 COLUMN موجودة دون تكرار؛ قاموس الحقول في TABLES A02/A03؛ وُسع DB بدليل create.

### reviews
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_08_22_182852_create_reviews_table.php) · [DDL L1362–1372](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1362-L1372) · [Review](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Review.php). تقييم polymorphic؛ user belongsTo وreviewable morphTo وguarded id؛ create مطابق؛ rating tinyint بلا CHECK معلن للنطاق ولا unique للمستخدم/الكيان؛ تحقق قواعد التقييم والحارس والعدادات. M54؛ A03-N07/A07/A12.
قيود: [L2050–2053](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2050-L2053) ADD PRIMARY KEY (`id`),؛ ADD KEY `reviews_reviewable_type_reviewable_id_index` (`reviewable_type`,`reviewable_id`),؛ ADD KEY `reviews_user_id_index` (`user_id`)؛ [L2414–2415](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2414-L2415) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1363](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1363-L1363) |
| reviewable_type | varchar(255) NOT NULL | نوع الكيان المقيّم | [L1364](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1364-L1364) |
| reviewable_id | bigint(20) UNSIGNED NOT NULL | معرف الكيان المقيّم | [L1365](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1365-L1365) |
| user_id | bigint(20) UNSIGNED NOT NULL | معرف العميل | [L1366](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1366-L1366) |
| rating | tinyint(4) NOT NULL | درجة التقييم | [L1367](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1367-L1367) |
| comment | text NOT NULL | نص التقييم؛ قد يحوي بيانات خاصة | [L1368](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1368-L1368) |
| status | tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=>inactive,1=>active' | الحالة وفق عقد الجدول | [L1369](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1369-L1369) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء؛ Unix في jobs | [L1370](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1370-L1370) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1371](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1371-L1371) |

### ترحيلات لاحقة حُسمت ضمن الدفعة
- [2024_12_23_183941_create_notification_settings_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_12_23_183941_create_notification_settings_table.php) — up ينشئ الاسم نفسه بـid/timestamps فقط بلا guard، down dropIfExists؛ يتعارض مع create الأول إذا نفذا بالتسلسل على DB جديدة؛ M53.
- [2025_01_20_133622_add_slug_to_blogs_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_01_20_133622_add_slug_to_blogs_table.php) — up يضيف slug nullable بعد category_id الموجود أصلًا في create وdump دون guard؛ down لا يعكس الإضافة؛ M52.

### حدود التحقق
141 عمودًا في 12 جدولًا، منها 81 جديدة و60 مثبتة سابقًا دون تكرار. حقول create-only خارج مقام dump وتحتاج مصالحة A12. لا تنفيذ تثبيت/rollback أو مخطط حي. [KNOWN-ISSUES](../KNOWN-ISSUES.md) M50–54. A05 PARTIAL؛ 43/60 migrations.


## A05-N28 — سوق بيع الحسابات والمجموعات والعملات وتغييرات الإعدادات
2026-12-02 UTC | PARTIAL / STATIC_ONLY؛ target b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. قراءة 12 migration (9 create، 3 alter)، مطابقة CREATE/ALTER دون نقل INSERT أو بيانات. لا تشغيل أو إثبات مخطط حي؛ كل create down dropIfExists؛ الثلاثة alter down لا تعكس الإضافة. لا FK معلن في ALTER blocks المستخرجة؛ اسم index المنتهي foreign لا يساوي FK. عقود السوق والمستهلكون في [marketplace-support-transactions](../04-modules/models/marketplace-support-transactions.md) و[content-finance-settings-notifications](../04-modules/models/content-finance-settings-notifications.md). لا حصر كل المستهلكين ولا اختبار وظيفي/بصري.

### collections
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php). migration-only؛ user_id foreignId indexed وmorphs(collectable) وفهرس مركب للنوع/المعرف؛ غياب CREATE/ALTER من dump المستهدف؛ لا Model باسم Collection في جرد Models ولا علاقة collect في User المقروء. لا حكم على استخدام ديناميكي أو إتاحة ميزة. M55.

| الحقل | تعريف migration/دلالة | المصدر |
|---|---|---|
| id | id()؛ PK unsigned bigint auto increment بحسب Blueprint | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php#L13-L13) |
| user_id | foreignId indexed؛ unsigned bigint non-null بحسب Blueprint؛ لا constrained | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php#L14-L14) |
| collectable_type | morphs؛ string non-null بحسب Blueprint | [L15](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php#L15-L15) |
| collectable_id | morphs؛ unsigned bigint non-null بحسب إعداد morph key الافتراضي؛ نوع فعلي غير مختبر | [L15](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php#L15-L15) |
| created_at | timestamps؛ nullable | [L16](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php#L16-L16) |
| updated_at | timestamps؛ nullable | [L16](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php#L16-L16) |

### campaigns
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_11_11_113154_create_campaigns_table.php) · [Campaign](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Campaign.php). create يحوي date منفردًا مقابل start_date/end_date في dump؛ سبق توثيقه A03-N05، دون إعادة تعريف الحقول. قواعد الحالة والحملات والحدود والعدادات في A03/A10؛ لا مشكلة مكررة.
[DDL L277–285](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L277-L285). قيود: [L1828–1829](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1828-L1829) ADD PRIMARY KEY (`id`)؛ [L2222–2223](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2222-L2223) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.
تمت مطابقة 7 COLUMN موجودة دون تكرار؛ قاموس الحقول في TABLES A03؛ وُسع DB بدليل create.

### sell_posts
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_12_26_111104_create_sell_posts_table.php) · [SellPost](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPost.php). إعلان بيع حساب؛ create هيكلي id/timestamps فقط؛ dump يحوي حقول المالك والتصنيف والحالة والسعر والمواصفات والقفل والدفع والـSEO. Model guarded id وcasts image/credential/post_specification_form object وmeta_keywords array، user/category belongsTo وactivites hasMany؛ حالات المراجعة 0–5 ليست حراس انتقال. User/SellPostController L92–180 إنشاء وL292–435 قائمة/تعديل، API L61–165/L329، Admin/Module/SellPostCategoryController L273–425/L544–570 مراجعة واعتماد؛ [عقد السوق](../04-modules/models/marketplace-support-transactions.md). credential حساس (M06)، lock_for signed int مقابل users bigint، price int مقابل عروض decimal، payment_uuid بلا unique معلن. M56/M57.
[DDL L1396–1424](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1396-L1424). قيود: [L2065–2067](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2065-L2067) ADD PRIMARY KEY (`id`),؛ ADD KEY `game_sells_category_id_foreign` (`category_id`)؛ [L2426–2427](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2426-L2427) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1397](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1397-L1397) |
| user_id | bigint(20) UNSIGNED NOT NULL | معرف المستخدم | [L1398](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1398-L1398) |
| category_id | bigint(20) UNSIGNED NOT NULL | معرف التصنيف | [L1399](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1399-L1399) |
| title | varchar(255) NOT NULL | العنوان | [L1400](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1400-L1400) |
| price | int(11) NOT NULL | سعر الإعلان؛ int | [L1401](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1401-L1401) |
| details | longtext NOT NULL | تفاصيل الإعلان | [L1402](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1402-L1402) |
| comments | mediumtext NOT NULL | ملاحظات/تعليقات | [L1403](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1403-L1403) |
| credential | longtext NOT NULL | اعتماد الحساب؛ حساس | [L1404](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1404-L1404) |
| post_specification_form | text NOT NULL | مواصفات الإعلان؛ object في SellPost | [L1405](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1405-L1405) |
| sell_charge | decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'coloum carry percentage value' | عمولة البيع | [L1406](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1406-L1406) |
| image | text DEFAULT NULL | مرجع الصورة | [L1407](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1407-L1407) |
| image_driver | varchar(20) DEFAULT NULL | مشغل تخزينها | [L1408](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1408-L1408) |
| status | int(2) NOT NULL DEFAULT 0 COMMENT '0=> not approve, 1=>approve, 2=>Re submission, 3=>hold, 4=>soft Rejected, 5=>hard Rejected\r\n ' | الحالة حسب تعليق DDL | [L1409](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1409-L1409) |
| lock_for | int(11) DEFAULT NULL COMMENT 'buyer id' | معرف المشتري المقفل له | [L1410](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1410-L1410) |
| lock_at | timestamp NULL DEFAULT NULL | وقت القفل | [L1411](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1411-L1411) |
| payment_lock | tinyint(1) NOT NULL DEFAULT 0 | علامة قفل الدفع | [L1412](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1412-L1412) |
| payment_status | tinyint(1) NOT NULL DEFAULT 0 COMMENT ' 1=> payment complete, 2=> Reject, 3 => Pending' | حالة الدفع حسب الجدول | [L1413](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1413-L1413) |
| payment_uuid | varchar(191) NOT NULL | مرجع الدفع | [L1414](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1414-L1414) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1415](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1415-L1415) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1416](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1416-L1416) |
| meta_title | varchar(255) DEFAULT NULL | عنوان SEO | [L1417](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1417-L1417) |
| meta_keywords | text DEFAULT NULL | كلمات SEO | [L1418](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1418-L1418) |
| meta_description | text DEFAULT NULL | وصف SEO | [L1419](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1419-L1419) |
| og_description | text DEFAULT NULL | وصف المشاركة | [L1420](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1420-L1420) |
| meta_robots | text DEFAULT NULL | تعليمات الفهرسة | [L1421](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1421-L1421) |
| meta_image | varchar(255) DEFAULT NULL | صورة metadata | [L1422](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1422-L1422) |
| meta_image_driver | varchar(255) DEFAULT NULL | مشغل تخزينها | [L1423](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1423-L1423) |

### sell_post_categories
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_12_26_111232_create_sell_post_categories_table.php) · [SellPostCategory](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostCategory.php). تصنيف البيع، حقول ديناميكية form_field/post_specification_form cast object وعمولة وحالة؛ details hasOne وpost/activePost hasMany؛ activePost يقيد status=1 وpayment_status !=1، ليس تحقق دفع كامل. create هيكلي فقط. M56، راجع M07.
[DDL L1432–1442](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1432-L1442). قيود: [L2072–2073](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2072-L2073) ADD PRIMARY KEY (`id`)؛ [L2432–2433](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2432-L2433) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1433](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1433-L1433) |
| image | varchar(255) NOT NULL | مرجع الصورة | [L1434](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1434-L1434) |
| image_driver | varchar(20) DEFAULT NULL | مشغل تخزينها | [L1435](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1435-L1435) |
| form_field | text NOT NULL | تعريف حقول النموذج | [L1436](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1436-L1436) |
| post_specification_form | text NOT NULL | مواصفات الإعلان؛ object في SellPost | [L1437](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1437-L1437) |
| sell_charge | decimal(10,2) NOT NULL DEFAULT 0.00 | عمولة البيع | [L1438](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1438-L1438) |
| status | tinyint(1) NOT NULL DEFAULT 1 | الحالة حسب تعليق DDL | [L1439](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1439-L1439) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1440](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1440-L1440) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1441](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1441-L1441) |

### sell_post_category_details
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_12_26_111315_create_sell_post_category_details_table.php) · [SellPostCategoryDetail](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostCategoryDetail.php). اسم التصنيف باللغة؛ belongsTo SellPostCategory، لا Translatable محلي، language_id signed int nullable بلا index/unique مركب. create هيكلي؛ راجع M07/M48 وM56/M57. اختيار اللغة والحذف A09/A12.
[DDL L1450–1457](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1450-L1457). قيود: [L2078–2080](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2078-L2080) ADD PRIMARY KEY (`id`),؛ ADD KEY `sell_post_category_details_sell_post_category_id_foreign` (`sell_post_category_id`)؛ [L2438–2439](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2438-L2439) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1451](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1451-L1451) |
| sell_post_category_id | bigint(20) UNSIGNED NOT NULL | مرجع تصنيف البيع | [L1452](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1452-L1452) |
| language_id | int(11) DEFAULT NULL | مرجع اللغة | [L1453](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1453-L1453) |
| name | varchar(255) NOT NULL | الاسم | [L1454](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1454-L1454) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1455](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1455-L1455) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1456](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1456-L1456) |

### sell_post_chats
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_12_26_111417_create_sell_post_chats_table.php) · [SellPostChat](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostChat.php). محادثة العرض والإعلان؛ chatable morphTo وsellPost/sellPostOffer belongsTo، formatted_date من created_at؛ flags قراءة المستخدم والإدارة. offer_id signed int بلا index معلن مقابل offers bigint، لا FK. create هيكلي؛ M56/M57، ملكية الرسائل وخصوصيتها A07/A11/A12.
[DDL L1465–1476](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1465-L1476). قيود: [L2085–2088](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2085-L2088) ADD PRIMARY KEY (`id`),؛ ADD KEY `sell_post_chats_sell_post_id_foreign` (`sell_post_id`),؛ ADD KEY `sell_post_chats_chat_type_chat_id_index` (`chatable_type`,`chatable_id`)؛ [L2444–2445](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2444-L2445) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1466](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1466-L1466) |
| sell_post_id | bigint(20) UNSIGNED NOT NULL | معرف الإعلان | [L1467](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1467-L1467) |
| offer_id | int(11) NOT NULL | معرف العرض | [L1468](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1468-L1468) |
| chatable_type | varchar(255) NOT NULL | نوع مرسل المحادثة | [L1469](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1469-L1469) |
| chatable_id | bigint(20) UNSIGNED NOT NULL | معرف المرسل | [L1470](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1470-L1470) |
| description | longtext DEFAULT NULL | النص أو الوصف؛ حساس محتمل | [L1471](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1471-L1471) |
| is_read | tinyint(1) NOT NULL DEFAULT 0 | علامة قراءة المستخدم | [L1472](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1472-L1472) |
| is_read_admin | tinyint(1) NOT NULL DEFAULT 0 | علامة قراءة الإدارة | [L1473](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1473-L1473) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1474](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1474-L1474) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1475](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1475-L1475) |

### sell_post_offers
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_12_26_111549_create_sell_post_offers_table.php) · [SellPostOffer](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/SellPostOffer.php). عرض سعر وتفاوض؛ user/author/sellPost belongsTo وmessages hasMany وlastMessage latest، dateParse من created_at. status 0 pending/1 accept/2 reject/3 resubmission؛ payment_status 1 complete. author_id signed int مقابل users bigint، uuid بلا unique معلن، sell_post_id nullable بلا index معلن. create هيكلي؛ M56/M57، تسوية S01/A06/A07/A12.
[DDL L1484–1497](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1484-L1497). قيود: [L2093–2095](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2093-L2095) ADD PRIMARY KEY (`id`),؛ ADD KEY `user_id` (`user_id`)؛ [L2450–2451](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2450-L2451) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L1485](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1485-L1485) |
| user_id | bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Proposed by\r\n' | معرف المستخدم | [L1486](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1486-L1486) |
| author_id | int(11) NOT NULL COMMENT 'Post author id' | معرف صاحب الإعلان | [L1487](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1487-L1487) |
| sell_post_id | bigint(20) UNSIGNED DEFAULT NULL | معرف الإعلان | [L1488](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1488-L1488) |
| amount | decimal(11,2) DEFAULT NULL | قيمة العرض | [L1489](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1489-L1489) |
| description | mediumtext DEFAULT NULL | النص أو الوصف؛ حساس محتمل | [L1490](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1490-L1490) |
| status | tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=>pending, 1=>accept, 2=>reject, 3=>Resubmission\r\n' | الحالة حسب تعليق DDL | [L1491](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1491-L1491) |
| uuid | varchar(191) DEFAULT NULL | معرف العرض الخارجي | [L1492](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1492-L1492) |
| attempt_at | datetime DEFAULT NULL | وقت المحاولة | [L1493](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1493-L1493) |
| payment_status | tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 => complete' | حالة الدفع حسب الجدول | [L1494](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1494-L1494) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L1495](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1495-L1495) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L1496](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1496-L1496) |

### activity_logs
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_12_26_111956_create_activity_logs_table.php) · [ActivityLog](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/ActivityLog.php). تاريخ نشاط إعلان؛ activityable morphTo وUser/Admin activities، activityable_id/type من نوع text nullable في dump، sell_post_id indexed. create هيكلي؛ M56/M57؛ مراجعة دقة المالك والاحتفاظ والخصوصية A07/A12.
[DDL L30–39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L30-L39). قيود: [L1789–1791](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1789-L1791) ADD PRIMARY KEY (`id`),؛ ADD KEY `activity_logs_sell_post_id_foreign` (`sell_post_id`)؛ [L2186–2187](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2186-L2187) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L31-L31) |
| sell_post_id | bigint(20) UNSIGNED NOT NULL | معرف الإعلان | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L32-L32) |
| activityable_id | text DEFAULT NULL | معرف صاحب النشاط | [L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L33-L33) |
| activityable_type | text DEFAULT NULL | نوع صاحب النشاط | [L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L34-L34) |
| title | varchar(191) NOT NULL | العنوان | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L35-L35) |
| description | longtext NOT NULL | النص أو الوصف؛ حساس محتمل | [L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L36-L36) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L37-L37) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L38](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L38-L38) |

### currencies
[Migration up/down](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_01_02_105204_create_currencies_table.php) · [Currency](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Currency.php). عملة المتجر وسعر الصرف؛ Model guarded id دون cast؛ CurrencyController L18–108/L130–181/L188–245 بحث/إنشاء/تعديل/حالة/ترتيب/حذف/تحديث جماعي. rate double (1 base currency = rate)، symbol string في create مقابل text في dump، code بلا unique معلن ولا CHECK موجب للسعر. راجع A05-F01 وM47/S04/S05؛ M58 لفجوة التفرد/مصالحة النوع. A06/A09/A12.
[DDL L587–597](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L587-L597). قيود: [L1882–1883](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1882-L1883) ADD PRIMARY KEY (`id`)؛ [L2270–2271](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L2270-L2271) MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT.

| الحقل | النوع/null/default من dump | الدلالة | المصدر |
|---|---|---|---|
| id | bigint(20) UNSIGNED NOT NULL | المعرف | [L588](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L588-L588) |
| name | varchar(255) NOT NULL | الاسم | [L589](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L589-L589) |
| code | varchar(255) NOT NULL | رمز العملة | [L590](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L590-L590) |
| symbol | text DEFAULT NULL | رمز العرض | [L591](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L591-L591) |
| rate | double NOT NULL DEFAULT 1 COMMENT '1 base currency = rate' | سعر الصرف | [L592](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L592-L592) |
| status | tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=>inactive,1=>active' | الحالة حسب تعليق DDL | [L593](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L593-L593) |
| sort_by | int(11) NOT NULL DEFAULT 1 | ترتيب العرض | [L594](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L594-L594) |
| created_at | timestamp NULL DEFAULT NULL | وقت الإنشاء | [L595](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L595-L595) |
| updated_at | timestamp NULL DEFAULT NULL | وقت التحديث | [L596](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L596-L596) |

### تغييرات جداول موثقة سابقًا
- [2025_01_12_122246_add_social_to_users_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_01_12_122246_add_social_to_users_table.php) — DB:users: [github_id](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1710-L1710)، [google_id](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1711-L1711)، [facebook_id](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1712-L1712). up يضيف 3 text nullable، down فارغ؛ User/SocialiteController L20–69 يختار اسم عمود المزود ديناميكيًا ويبحث بالمعرف ثم يسجل عند الحاجة. لا unique معلن للمعرفات في dump؛ تحقق allowlist وربط الهوية والتفرد والحماية A07/A12. M59.
- [2025_01_20_155048_add_app_settings_to_basic_controls_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_01_20_155048_add_app_settings_to_basic_controls_table.php) — DB:basic_controls: [app_color](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L155-L155)، [app_version](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L156-L156)، [app_build](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L157-L157)، [is_major](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L158-L158). up يضيف 4 string nullable، down فارغ؛ الحقول مطابقة للـdump؛ إعدادات مظهر/إصدار/بناء/علامة major بحسب الأسماء، لا إثبات شكل payload أو إلزام التحديث أو وجود عميل جوال؛ راجع BasicControlController وعقود A09/A12. M59.
- [2025_01_22_131841_add_field_to_deposits_table.php](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_01_22_131841_add_field_to_deposits_table.php) — DB:deposits: [payment_crypto_currency](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L627-L627). up يضيف string nullable، down فارغ؛ سبق قراءة الفرق في N26/M46؛ هنا تسجيل FILE وربط العمود الموجود دون إعادة فتح المشكلة. A06/A12/A13.

### حدود التحقق
88 حقلًا في 8 جداول dump + 6 حقول migration-only في collections + 8 حقول alter موثقة مسبقًا. 87 COLUMN جديدة إجمالًا. لا يساوي ذلك المخطط الفعلي؛ حقول create-only مثل campaigns.date تحتاج مصالحة A12. حقول SEO لـsell_posts يضيفها version4.1؛ لا يكفي لتوفير حقول العمل الأساسية. [KNOWN-ISSUES](../KNOWN-ISSUES.md) M55–59؛ ربط M06/M07/M46/A05-F01 بدل تكرارها. A05 PARTIAL؛ 55/60 migrations.

## A05-N29 — استكمال ترحيلات الهوية والثيم واللغة والمحتوى
2026-12-02 UTC | PARTIAL / STATIC_ONLY؛ target b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. خمسة ترحيلات: 2 alter، 1 create، 2 بيانات. قراءة المصدر دون تنفيذ أو نسخ بيانات حساسة. استكمال N25/N26 وA03-N06 بلا إعادة قاموس. [عقد loader](../04-modules/controllers/mail-localization-loader.md) و[سجل الإعدادات](../09-settings/SETTINGS-REGISTRY.md) و[الهوية](../04-modules/models/user-identity-broadcast.md). لا مخطط حي أو قبول بصري.

### users
[Migration](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_01_30_114415_add_another_field_to_users_table.php) · [DDL L1713](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1713-L1713). update_password_token string nullable، down لا يعكسه؛ حقل حساس لاستعادة كلمة المرور في API. راجع [Api/AuthController L186–246](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/AuthController.php#L186-L246) وUser L25–31؛ مراجعة دفاعية لدورة حياة الرمز وإسقاط الحقول الحساسة من الاستجابات، M60 وM11/M19. لا تفاصيل هجومية أو قيمة حقيقية.

### basic_controls
[Migration](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_02_27_131453_add_colours_to_basic_controls_table.php) · [DDL L159–162](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L159-L162). light_primary_color/light_secondary_color/dark_primary_color/dark_secondary_color أربع string(50) nullable، down لا يعكسها. [BasicControlController::basicControlUpdate L31–68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/BasicControlController.php#L31-L68) يتحقق من اللونين الأساسيين required|string ويكتبهما؛ لا كتابة للثانويين في هذه الدالة، لا حكم على بقية المسارات. L73–82 تحديث إعداد البيئة ومسح optimize cache؛ تحقق صيغة/طول الألوان والقيم الافتراضية والـRTL/LTR والثيمين A08/A09/A12/A13؛ M61.

### languages — تفعيل العربية
[Migration](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_28_000000_enable_arabic_locale.php#L8-L60): transaction؛ يجد en/ar بحسب short_name، ينشئ الغائب، يفعّل en LTR وar RTL/default ويزيل default من بقية الصفوف؛ down يبقي اللغات والمحتوى ويزيل default الحالي ثم يعيّن en افتراضيًا. ليس استرجاعًا لتهيئة سابقة متعددة اللغات؛ لا snapshot. لا unique معلن لـshort_name/default في dump (M42)، تحقق التزامن وcache واللغة المفضلة؛ M62 يغطي rollback.

### language_catalog_overrides — قاموس التعديلات المخزن في DB (migration-only)
[Migration](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_29_000000_create_language_catalog_overrides.php#L9-L21): لا يوجد في dump الأقدم؛ down dropIfExists يحذف القاموس المضاف. لا timestamps؛ FK إلى languages.id مع cascadeOnDelete؛ PK يعني صفر أو سجل واحد لكل لغة.

| الحقل | تعريف المصدر | الدلالة |
|---|---|---|
| language_id | unsignedBigInteger PK، non-null، FK cascade | هوية اللغة، حذفها يحذف تعديلات قاموسها |
| entries | JSON non-null، بلا default معلن | خريطة مفاتيح/قيم الترجمة؛ لا قيم محفوظة في التوثيق |

[LocalizationService L27–47](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/LocalizationService.php#L27-L47) يقرأ بواسطة join ويفضل overrides فوق القاموس، fallback عند QueryException؛ [L180–209](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/LocalizationService.php#L180-L209) mutate يقفل Language داخل transaction، يقرأ entries ويكتب updateOrInsert keyed بـlanguage_id؛ encode/decode JSON مع throw. CatalogLoader يطبقها على JSON wildcard لا كل مجموعات PHP/vendor. snapshot/publish موثقة سابقًا. التراجع عن create يحذف overrides القابلة للتحرير؛ يلزم قرار backup/restore وسياسة حذف اللغة قبل تطوير، M62.

### ترجمة محتوى المتجر — migration بيانات لا schema
[Migration](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_29_010000_add_arabic_store_content.php#L11-L24) يستدعي ثلاثة seeders داخل transaction؛ down يبقي النصوص القابلة للتحرير. تمت قراءة seeders للتحقق من نطاق الكتابة:

| المصدر | القراءات والكتابات وشروطها | أثر المستهلك |
|---|---|---|
| [ArabicDemoContentSeeder L28–78](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/seeders/ArabicDemoContentSeeder.php#L28-L78) | يقفل صف ar ويقرأ en وcontents/content_details لأقسام محددة؛ يتخطى JSON غير الملائم أو وجود ترجمة عربية؛ يضيف فقط عند تغير النص ويفرغ cache manage_content_ar/footer_content_ar | أقسام الواجهة والتذييل؛ لا استبدال الصفوف العربية الموجودة |
| [ArabicDemoArticleSeeder L10–44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/seeders/ArabicDemoArticleSeeder.php#L10-L44) | يقفل ar ويقرأ en، يمر على blog_details بـchunkById(100)، يطابق fingerprint مع قاموس معلوم ويضيف ترجمة إن لم توجد | صفحة المقال والبحث؛ المقالات غير المطابقة لا تترجم |
| [ArabicDemoNotificationSeeder L12–62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/seeders/ArabicDemoNotificationSeeder.php#L12-L62) | يقفل ar ويقرأ قوالب en، يتخطى القالب إذا غاب نص مترجم مطلوب؛ يفحص وجود اللغة/template_key/notify_for قبل insert | البريد وSMS وin-app وpush حسب القنوات والحالة؛ لا إرسال في الدراسة |

الجميع يتطلب وجود اللغتين؛ لا ترجمة عامة لكل محتوى DB ولا إثبات تغطية كل قالب. التحقق من counts الفعلية وidempotency وتعارض تحرير الإدارة وfallback وcache والواجهة في A09/A11/A12/A13؛ M48/M50، M63 يخص حدود تغطية seeding. لا تشغيل seeder أو API ترجمة أو بريد.

### إغلاق مقام مسح الترحيلات وحدوده
60/60 في migration inventory للـtarget المثبت، app 305/305 وconfig 40/40 وفق السجل؛ لا يعني اكتمال A05/A12 أو تغطية كل dump/seeders/jobs/واجهات. 2 FILE جديدة و3 FILE سابقة وسعت أدلتها، 1 DB و2 COLUMN جديدة، توسيع 7 DB سابقة بلا تكرار. رصد فرق target...observed 12 ملفًا؛ لا نقل target قبل قراءة الفرق ومصالحة freshness في N30. [SOURCE-DELTA](../14-audit/SOURCE-DELTA.md). لا تنفيذ validator Python الكامل أو PHP/DB/HTTP/browser.

## A01-R02 — المقام الكامل لتعريفات install.sql ومصالحة السجل
2026-12-04 UTC | documentation parent `963ab53f7a1ce63790c85b0639e763df3b1e020f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL / SOURCE_DDL_ONLY. هذه دفعة لاستكمال مقام البيانات اللازم لمراجعة A01–A07، لا استبدال عمل A08 أو قبول A12. لم يتغير STATE ولم تنفذ قاعدة بيانات.

[الجرد البنيوي المنقح](../17-indexes/machine/manual/A01-install-ddl-census.json) و[مصالحة السجل قبل/بعد](../17-indexes/machine/manual/A01-install-ddl-reconciliation.json) من تعريفات DDL فقط. الفاحص [ddl_source_census.py](../13-testing/checks/ddl_source_census.py) يفصل SQL إلى statements مع احترام الاقتباس والتعليقات، ويتجاهل INSERT/REPLACE/SET ولا يصدّر صفوفها. لا يصدّر القيم النصية الافتراضية غير الفارغة أو أعضاء enum أو تعليقات/CHECK أو أرقام تسلسل auto-increment؛ يلزم الرجوع للمصدر المعتمد لمراجعة هذه التفاصيل عند الحاجة. هذا نطاق جرد آلي محدد، لا ادعاء توثيق كل قاعدة أعمال.

### المقامات المثبتة

| النطاق | العدد | حد التحقق |
|---|---:|---|
| CREATE TABLE | 59 | كل تعريف صريح في ملف التثبيت |
| ALTER TABLE | 117 | دُمجت عمليات المفتاح/الفهرس/تعديل الأعمدة، دون تنفيذ SQL |
| أعمدة DDL بعد الدمج | 764 | MODIFY لا ينشئ عمودًا مكررًا؛ مواضع الإنشاء والتعديل محفوظة |
| مفاتيح PRIMARY | 58 | قيود صريحة؛ لا افتراض PK للجدول المتبقي |
| UNIQUE | 7 | تعريفات فهارس فريدة، لا إثبات تفرد بيانات حية |
| فهارس INDEX غير فريدة | 33 | مع الأعمدة وأطوال prefix حيث وجدت |
| FOREIGN KEY | 1 | roles.user_id → users.id في L2533؛ يختلف عن علاقة Eloquent منطقية |
| أعمدة AUTO_INCREMENT | 57 | خاصية تعريفية، دون قيمة العداد |
| DDL غير مدعوم في الملف | 0 | لا statement DDL غير معالج في الملف المثبت؛ ليست أداة MySQL عامة |

blob ملفSQL متطابق على baseline d166a513 وtarget b405dd91 وobserved55e28659: فُحص محتوى واحد فريد، لا ثلاثة اختبارات تشغيلية. قبل المصالحة كان السجل50جدولًا/647عمودًا؛48جدولًا و639عمودًا منها تطابق dump. غابت11هويةجدول و125هويةعمود، فأضيفت دون تكرار المعرفات السابقة. الأسماء كانت قد ذُكرت في عقود وظائف أخرى؛ غيابها من السجل لا يعني غياب الميزة أو أنها غير مدروسة نهائيًا.

### الجداول المستكملة في السجل

| الجدول | أعمدة dump | الوظيفة ومصدر السلوك القائم |
|---|---:|---|
| `coupons` | 15 | أهلية القسيمة وقوائم المنتجات واحتساب الخصم وحالة الفترة؛ [عقد النموذج](../04-modules/models/content-finance-settings-notifications.md) |
| `kycs` | 7 | تعريف نماذج التحقق من الهوية وحقولها وحالتها؛ [عقد النموذج](../04-modules/models/content-finance-settings-notifications.md) |
| `migrations` | 3 | سجل Laravel لأسماء الترحيلات ودفعاتها؛ لا يثبت تطابق المخطط أو سلامة التنفيذ؛ `DatabaseMigrationRepository::getRan/log/delete/createRepository` من framework؛ لم تُستدع |
| `payout_methods` | 23 | إعدادات طرق السحب والعملات والحقول والمدخلات الديناميكية؛ [عقد النموذج](../04-modules/models/order-page-notification-payout-role.md) |
| `payouts` | 19 | طلبات السحب ومبالغها ورسومها ومراجعها وحالاتها؛ [عقد النموذج](../04-modules/models/order-page-notification-payout-role.md) |
| `razorpay_contacts` | 7 | مرجع جهة الاتصال لدى موصل Razorpay، لا إثبات صلاحية الموصل؛ [عقد النموذج](../04-modules/models/order-page-notification-payout-role.md) |
| `roles` | 7 | تعريف الصلاحيات وارتباط موظفي الإدارة عبر role_id؛ [عقد النموذج](../04-modules/models/order-page-notification-payout-role.md) |
| `sell_post_payments` | 14 | مدفوعات سوق الحسابات والشراء والقفل والتسوية؛ [عقد النموذج](../04-modules/models/marketplace-support-transactions.md) |
| `subscribers` | 4 | حفظ اشتراك البريد؛ لا إثبات إرسال تسويقي أو موافقة فعلية؛ [عقد النموذج](../04-modules/models/marketplace-support-transactions.md) |
| `user_kycs` | 10 | طلبات التحقق الخاصة بالمستخدم وبياناتها وقرار المراجعة؛ [عقد النموذج](../04-modules/models/user-identity-broadcast.md) |
| `user_trackings` | 16 | نشاط المستخدم وبيانات التتبع؛ الغرض والاحتفاظ والخصوصية جزئية؛ [عقد النموذج](../04-modules/models/user-identity-broadcast.md) |

هذه الجداول11حالتهاPARTIAL؛ الأعمدة125الجديدة PENDING معddl_definition من المصدر، لأن قواعد الأعمال والكتاب والقراء وسياسة الخصوصية والقيود بعد migrations لم تُستكمل لكل عمود. أُلحقت أدلة الجرد بالجداول48القائمة دون استبدال توثيق الأعمدة647أو ادعاءاكتمالها.

### العناصر التي لا يعرّفها ملف التثبيت
`collections` و`language_catalog_overrides` مسجلان من migrations خارج هذاdump، ومعهما8أعمدةمسجلة لا توجد في تعريفاته:6فيcollections و2فيlanguage_catalog_overrides. لم تحذف أو تصنف غير مستخدمة؛ اختلاف مصدر التعريف يحتاج مصالحة ترتيب migrations ومسار الإقلاع. بعد المصالحة يصبح السجل61جدولًا و772عمودًا، وهي مجموعة ما سجل حتى الآن منdump ومراجع سابقة، **وليست مقام مخطط التطبيق النهائي أو الإنتاج**. بقية حقول migrations غير المحصورة قد تزيدها.

### الاعتماد والأثر ومعيار القبول
- أي تعديل PK/FK/unique أو النوع والدقة يؤثر في كتابة النماذج والاستيراد والطلبات والمال والصلاحيات؛ لا تستنتج من عدم قيد مادي فيdump عدم وجود validation أو حارس أو علاقة منطقية.
- قيد roles هو الوحيد الصريح في هذا الملف، لا كل علاقات المنتج. يلزم فحص جهة إنشاء الدور وguard قبل تفسير مدى صحة هذاالربط؛ لا إصلاح أو اختبار حساب فعلي هنا.
- DEFAULT وnullable_clause كما صرحتDDL؛ لا محاكاة ضمنية لقواعد SQL mode أو إصدارالمحرك أو إعداداته. قيمenum والنصوص المحجوبة ليست مفحوصة وظيفيًا.
- اختباراتالفاحص10حالاتاصطناعية:أنواع/null/default،ALTERومنعالتكرار،فهارسprefix وFKمركب،اقتباس/تعليقات،عدمخلطINSERTمعDDL،منعexportالقيمالنصية،والفشللـDDLغيرمدعومأومبتور. كلهاPASS_PARSER؛لاPHP/MySQL أوmigration/seed/queue/HTTP/browser.
- المتبقي:تسلسلmigrations الفعلي،fresh/upgrade/rollback علىقاعدةمعزولة عندتوفرها،كلعمودوقاعدةوقارئوكاتب،مقارنةنماذجالدقةوالخصوصيةوالحذف،اختباراتالتزامنوالمعاملات. D07/D09تبقيانمفتوحتين وA01–A07PARTIAL.

### A07-R02 — تفسير قيد roles يحتاج مصالحة مجال الهوية
بعدجردA01-R02،أثبت[تتبّعالمصدر](../11-security/PERMISSIONS.md#a07-r02--مجال-هوية-مالك-الدور-وقيد-قاعدة-البيانات)أنقيدroles.user_id يشيرusers،بينماكاتبroleCreate يستعملguardadmin. هذهقراءةمنطقيةمشروطةبإنفاذالمخطط،لاقياسإنتاج. سُجلتA07-S39؛COLUMN:roles.user_id انتقلمنPENDING إلىPARTIAL بدليلطبيعتهالمتعارضة،وبقيةالأعمدةومساراتالحذفومراحلA07/A12/A13لمتغلق.

## A01-R03 — مصالحة سجل الترحيلات ومسارات الإقلاع

2026-12-04 UTC. المرجع التحليلي `b405dd9107583929ea280e091a945f0ced4ccba8`؛ المقارنة مع baseline `d166a513988abce8b705de057665f63a3fe04e70` وobserved `55e286591ac09b60129153c364212d4d5f1067aa`. هذه إضافة إلى جرد A01-R02 وعقود A05-N29 القائمة، وليست إعادة تحليل وظائف المهاجرات كلها.

[الجرد القابل للإعادة](../17-indexes/machine/manual/A01-migration-boot-source.json) ناتج [فاحص المصدر](../13-testing/checks/migration_boot_source.py). استُخرجت أسماء الترحيلات فقط من INSERT الخاص بجدول migrations بعد مطابقة الأعمدة صراحة والتحقق من صيغة الاسم؛ لا row IDs أو batch values أو صفوف أخرى في الناتج. فُهرست ملفات PHP كلها تحت database/migrations في كل SHA مع blob وأسطر نداءات Schema/DB ضمن up/down. هذا مسح لغوي محدود، وليس PHP AST أو حساب المخطط النهائي.

| المقام المقاس | baseline | target | observed |
|---|---:|---:|---:|
| ملفات migrations PHP | 59 | 60 | 61 |
| أسماء فريدة في سجل migrations المرفق نفسه | 65 | 65 | 65 |
| أسماء مشتركة بين الملفات والسجل | 57 | 57 | 57 |
| أسماء بالسجل دون ملف مطابق في مجلد التطبيق | 8 | 8 | 8 |
| ملفات غير مسجلة في سجل النسخة المرفقة | 2 | 3 | 4 |
| ملفات مختارة صراحة بأمر migrate في start.sh | 2 | 3 | 4 |

الأسماء الثمانية ليست ملفات متعقبة مطابقة الاسم في أي موضع من الشجرة أيضًا؛ يسجل JSON نتيجة البحث لكل اسم. تتعلق أسماؤها بـkycs/payouts/user_kycs/currencies/games/game_service_maps/banner_settings/payout_methods. **هذه دلالة أسماء تاريخية، لا دليل أن جداولها موجودة أو مستخدمة**. رقم «57 ملفًا» في D09 القديمة لا تصف جرد target: 57 هو التقاطع هنا، و60 مقام الملفات؛ لم يُحذف الدليل التاريخي.

### مسار الإنشاء الطبيعي وحدود النجاح والفشل

[start.sh target L20–75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/railway/start.sh#L20-L75) يستورد ملف التثبيت إن كان عدد الجداول صفرًا، ثم يشترط عددًا لا يقل عن59. شرط العدد لا يطابق أسماء الجداول أو الأعمدة أو القيود. يفحص أسماء الترحيلات المختارة في migrations؛ إن لم يبلغ العدد3، يشترط مجلد النسخة الاحتياطية ونجاح dump غير فارغ قبل أمر migrate ذي ثلاثة --path. فشل المتطلبات/النسخ/الأمر مع set -e يوقف المسار؛ لم نختبره تشغيليًا أو نستدع أي dump.

| ملف target المختار | الأثر المثبت من قراءة up/down | الاعتماد والأثر عند التعديل |
|---|---|---|
| [enable_arabic_locale](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_28_000000_enable_arabic_locale.php#L8-L59) | كتابة languages في transaction؛ up يضيف/يضبط en/ar والافتراضية والاتجاه، down يعيد الافتراضية إلىen ويحفظ الصفوف؛ لا Schema create | جدول languages ومستهلكو اللغة والكاش؛ ليس ضمانًا لاستمرار الترجمة أو العرض المرئي |
| [create_language_catalog_overrides](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_29_000000_create_language_catalog_overrides.php#L9-L21) | إنشاء جدول ذي language_id كمفتاح أساسي وFK إلىlanguages.id مع cascadeOnDelete وentries JSON؛ down يحذفه | نوع مفتاح languages والـFK وخدمة LocalizationService؛ حذف اللغة يؤثر في override وفق إنفاذ القيد |
| [add_arabic_store_content](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2026_11_29_010000_add_arabic_store_content.php#L11-L24) | up يستدعي ثلاثة ArabicDemo seeders داخل transaction؛ down بلا استرجاع؛ لا إنشاء Schema مباشر | تعتمد النتيجة على عقود seeders القائمة في A05؛ لا تدّع محاكاة كل آثارها أو إعادة البيانات عند rollback |

observed يضيف اختيار ترحيل الهوية `2026_12_02_020000_update_store_name_and_logo` ويغير guard إلى4؛ ترحيل الهوية يكتب أصلًا وبيانات وكاشًا، وليس منشئ جدول. تحليل الهوية والنسخ/الملكية السابق في [SOURCE-DELTA](../14-audit/SOURCE-DELTA.md) يبقى المرجع؛ لا تعميم لأثره على target.

[BaseCommand::getMigrationPaths L14–29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vendor/laravel/framework/src/Illuminate/Database/Console/Migrations/BaseCommand.php#L14-L29) يرجع المسارات المعطاة عند وجود --path. [Migrator::pendingMigrations L144–149](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vendor/laravel/framework/src/Illuminate/Database/Migrations/Migrator.php#L144-L149) يستبعد الملفات بأسماء سجل getRan، وليس بمقارنة وجود الجداول. لذلك نجاح guard العددي أو اعتبار migration منفذًا لا يثبت تطابق المخطط. خدمة الترحيل لا تُستدعى في هذه الدفعة.

### توسعة A05-M55 وD07/D09 دون مشكلة مكررة

[ترحيل collections L12–27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2024_09_03_103145_create_collections_table.php#L12-L27) يعرّف id وuser_id المفهرس وmorphs collectable وtimestamps؛ down يحذف الجدول. أثبتت المصالحة: اسم إنشائه موجود في السجل المرفق، ملفه موجود، CREATE الخاص به غير موجود فيdump، وليس من اختياراتboot. **استنتاج مشروط:** مع استيراد هذه النسخة وبقاء سجلها كما هو، لن يعيد migrate الافتراضي إنشاءه من الملف المسجل، ولن ينشئه اختيارboot الحالي. لا يثبت هذا حالة بيئة حية أو اكتمال ميزة collections؛ [عقد واجهتها legacy غير المحسوم](../05-pages/customer-product-collection-ui-map.md) وU89–U91 ما زالا المرجع.

التصحيح المقترح فقط: حسم بقاء الميزة ومستهلكيها أولًا، ثم اعتماد مرجع تثبيت/ترقية واختبار ترحيل مصالحة يحفظ البيانات عند الحاجة. لا حذف آلي للسجل، ولا إعادة تشغيل migrations تاريخية عمياء. الاسم المكرر لإنشاء notification_settings ظهر مجددًا في الفهرس اللغوي، ويظل تحت A05-M53؛ لا مشكلة جديدة.

### التحقق ومعيار الإغلاق

[اختبارات الأداة](../13-testing/checks/test_migration_boot_source.py):10حالات اصطناعية ناجحة تشمل ربط أعمدة السجل، تكرار الاسم، رفض الاسم/الشكل غير المدعوم مع حجب القيمة، تجاهل INSERT الآخر وتعليقات/نصوص PHP، فصل up/down، حجب raw SQL، وقراءة أمرboot الفعلي وحالة المتغير غير المحلول. الفاحص عادexit0 مع صفر عنصر لغوي غير مدعوم في الملفات المفهرسة؛ هذا نجاح استخراج فقط. لا PHP/MySQL متاحان، ولا migration/seed/boot/HTTP/queue/browser نُفذت.

القبول المتبقي: نسخة معزولة مؤقتة وبيانات اصطناعية لاdump الصفوف، مقارنة مخطط معلوم مع journal معلوم لحالات غيابcollections ووجوده، اختبار اختيار المسارات/الأسماء، فشل النسخة الاحتياطية، إعادة المحاولة، ترقية وrollback وFK للكتالوج؛ تنفيذ ذلك يخضع لتفويض قواعد المستودع ولا يجرى في الإنتاج. يبقى TEST:catalog-ddl محجوبًا، وD07/D09/M55 مفتوحة. A01 قبل/بعد PARTIAL؛ لم يحسم هذا المقام النهائي للأعمدة أو المستهلكين أو قبول A00–A07.

## A01-R05 — المعنى والقراء والكتّاب لأعمدة coupons

المتابعة المحلية:2026-12-05؛تاريخ الأدلة UTC:2026-12-04. مصدر التطبيق `b405dd9107583929ea280e091a945f0ced4ccba8`،والمرصود `55e286591ac09b60129153c364212d4d5f1067aa`. هذه أول مجموعة أعمدة PENDING بحسب ترتيب السجل،بعد حفظ A00-R03؛لا إعادة جرد الجداول المكتمل ولا تحليل عشوائي لمرحلة جديدة. [دليل المصدر](../17-indexes/machine/manual/A01-R05-coupon-column-source.json) يربط15عمودًا و11ملفًا مقروءًا ببلوبات مطابقة target/observed،مع22ملفًا مرشحًا لفظيًا ضمن836مسارPHP؛المرشح ليس تغطية دلالية كاملة.

### التعريف الفيزيائي والوظيفة

DDLالمراجع فقط:install.sql L563–579،المفتاحان L1876–1877،وخاصيةAUTO_INCREMENT فيL2265؛لم تُقرأ قيم INSERT أو تُنفذ قاعدة بيانات. الجدولInnoDB/utf8mb4_general_ci،وهو ذو PRIMARY(id) وUNIQUE(code) في التعريف المرفق؛لاFKفعلي منه/إليه في هذا النطاق. علاقة orders.coupon_id من Order::coupon L48–52 منطقية عبر belongsTo،وقوائم المنتجات تخزينJSONفيlongtext وليستpivotأوFK.

| العمود | النوع/الافتراض في DDL | المعنى والكاتب/القارئ المثبتان |
|---|---|---|
| id | bigint unsigned NOT NULL،PK،AUTO_INCREMENT | هوية القسيمة؛تقرأها الإدارة وapply وتُحفظ في orders.coupon_id؛تُنشئها DB/ORM عند الإنشاء،لا يعيد نموذج Coupon ضبطها |
| title | varchar255،DEFAULT NULL | عنوان العرض والإدارة؛couponStore/Edit وتهيئة demo يكتبونه؛list/edit يقرآنه |
| code | varchar255،DEFAULT NULL،UNIQUE | معرف الاستعمال؛الإدارة تتحقق required/min6/unique،وWEB/API يبحثان به؛الطلب يحفظ snapshot في coupon_code |
| discount | float،DEFAULT0 | قيمة خام؛المتحكم الإداري/تهيئة demo يكتبانها؛discountFor يحسب الخصم ويقيده بين0وsubtotal ثم يقرب2 |
| discount_type | enum(percent,flat)،DEFAULTpercent | اختيار الحساب؛ليس spelling percentage المستعمل لخدمات المنتجات؛تقرأه دالة الخصم وقالب الإدارة |
| used_limit | int،NOT NULL،DEFAULT0 | سقف الاستعمال إذا is_unlimited=0؛يُكتب إداريًا،وتقارنه عملية apply مع total_use؛لا حجز لاستعمال عند apply |
| is_unlimited | tinyint1،NOT NULL،DEFAULT1 | تجاوز سقف العدد؛الإدارة تحولyes→1وسواه→0،والقارئ المالي يختار فرع الحد؛defaultDDLلا يعني إعداد كل قسيمة منشأة |
| top_up_list | longtext،DEFAULT NULL،cast array | معرفات منتجات TopUpالأب؛الإدارة تدمج/تحذفIDs،والتهيئة تكتبها؛appliesTo يشترط انتماء كل parent_id للقائمة |
| card_list | longtext،DEFAULT NULL،cast array | معرفات منتجات Cardالأب؛نفس دورة القائمة السابقة،ولا يُعامل service_id كمعرف الأب |
| start_date | datetime،DEFAULT NULL | بداية الفترة؛الإدارة تحولd M Y H:iإلىY-m-d H:i:s؛applyيقارن<=now،بينماcheck_statusيستخدم<و> |
| end_date | datetime،DEFAULT NULL | nullيعني بلا نهاية؛الإدارة تقرره بعلم النموذج؛WEBيرفض عندالمساواة بالنهاية،APIيرفضماقبلnowفقط،وlabelيتطلب>now |
| total_use | int،NOT NULL،DEFAULT0 | عدد آثار الإتمام المرتبطة بقسيمة؛MakeOrder::orderCompleteAction L95–99يزيده1لكل استدعاء بعد حفظحالة الدفع؛لاعدادكميةالبنودأومفتاحidempotency |
| status | tinyint1،DEFAULT1 | تفعيل القسيمة؛الإدارة تقلبه،وapplyيشترط1،والنموذج يعرضIn-Activeعندتعطيله |
| created_at | timestamp NULL،DEFAULT NULL | توقيتإنشاءORM؛latest()يرتببه؛HasTimestampsالمصدرL14/L62–79وModel::performInsertيثبتانالكاتبالمشروط |
| updated_at | timestamp NULL،DEFAULT NULL | توقيتتحديثORMالمشروط؛لا قارئ أعمال صريح خاصبالقسيمة عُثر عليه في هذا النطاق؛لا يُصنف غير مستخدم لأنserializationوالأدوات العامة لم تُحصر |

DEFAULT NULL أعلاه قراءة لتعريفات المصدر؛لا إثبات لمخطط حي أو SQLmodeأوcollationمفعلة. قوائم المعرفات المالية ليست أسرار اعتماد،لكن صلاحية إدارتها وظهورها تحتاج الحراس والحد الأدنى من البيانات؛لم تُستخدم قسيمة أو بيانات عميل حقيقية.

### المسار الوظيفي والاعتماد والأثر

Admin/Module/CouponController L14–190 ينشئ ويعدل ويحذف ويفعل القسيمة ويعدل القائمتين،ضمن permission:All Marketing المسجلة فيadmin-module L161–185؛قرار صلاحية الخادم الكامل A07. النموذج Coupon L10–60 يوفر casts وappliesTo/discountFor/check_status. API/CouponController L18–97 وFrontend/TopUpController L264–319 يقرآن القسيمة لطلب own غير مدفوع،ويحفظان coupon_id/code/discount والمبلغ على orders؛لا كتابة total_use فيهما. MakeOrder L87–109 يزيد العداد عندالإتمام. UpdateCardMarketingSeeder::seedCoupons L118–145 يهيئ حقولًا عبرfirstOrCreateولا يحدث القسيمة القائمة؛قُرئ المصدر ولم يُشغل Seeder. قارئا الإدارة list/editوالـAPIserializationلا يحلان محل اختبار قنوات العرض.

القسيمة **صفة على الطلب،وليست خصمًا مستقلًا على كلخدمة**:تستلزم أهلية كل parent_id،وتعيد subtotal=amount+discount عند الاستبدال،ثم تعيد صافي مبلغ الطلب. توقيت التفعيل والعدد وحالة الطلب حراس متحكمات خارج دوال النموذج الثلاث. حذف القسيمة فعلي،ولاSoftDeletes أوON DELETEمصرح في النطاق؛حفظ snapshotكود/خصم الطلب لا يضمن سلامة إتمام قديم ما زال يقرأ علاقةcoupon. آثار أي تغيير تشملالتاريخوالأهليةوالتسويةوالعداد والعرض؛المستهلكونالديناميكيونوالحذفالمتزامنوسلامةالاحتفاظباقيةPARTIAL.

GET coupons فيAPIيرشح end_dateغيرالمحدد أواللاحق فقطفيجسمcoupons،ولا يطبقفيهذاالجسمstatusأوstart_date؛قائمةالعرضلا تساويقرارcouponApply. العنوانcheck_statusمشتق منوقت/تفعيلولا يفحصحصةused_limit؛قديوصفالعنصرRunningمععدمأهليتهللاستخدام. هذهحدودوظائفمختلفة تحتاجمصفوفةقبولالعرض/الأهلية،لاادعاءخللمرئيأووصولحي.

### فروق تعاقدية تحتاج تحققًا دون ادعاء عطل حي

- D07/D09 وA08-U30:لا literal coupons في60migrationبالهدف خلالالبحث،بينماالجدولمعرففيملفالتثبيت؛هذا لا ينفيDDLديناميكيًا. couponEdit L66يكتب apply_module رغم غيابه عن15عمودًا وعنcastsالنموذج؛يبقىفرقكاتب/DDLمشروطًابالمخططالحي،ولا تنشأهويةCOLUMNمفترضةلعمودغيرمثبت.
- A08-U30:code يسمح حتىvarchar255 فيcoupons،بينماorders.coupon_code فيdump L1081هوvarchar20،ولاmaxمحليفيvalidationالإدارة. الحاجةلعقدطولمتسققبلالقبول؛لا تجربةحفظأوترحيلأوادعاءtruncateحي.
- A08-U30/A06-F02:labelوالـWEB/APIيختلفونفيالمساواةالدقيقةللبداية/النهاية. اختباراتالوحدةتصفlabelالحاليولاتعتمدسياسةمقبولة؛ينبغيتوحيدحدودالوقتوالمنطقةوالدقةواختبارHTTPبساعةمضبوطة.
- A02-P01/A03-CA09:تطبيقالقسيمةلايحجزremaininguses،والإتماميزيدtotal_useبقراءة/كتابةوحفظعلاقةحالية. الحراسوالقفل/الذريةوالإعادةوالحذفالمتزامنتحتاجDBوتكاملبدونأموال؛لا حادثة تجاوز حد أو مضاعفة مثبتة.

### التحقق وحالة القبول

[وحدة النموذج المعزولة](../17-indexes/machine/manual/A01-R05-coupon-model-unit.json):23PASS_UNIT_PHP/0FAIL،باستخدامPHP8.2.32وclassCouponالأصلية دونbootstrap.8حالاتأهلية،8حدودخصمواستبدال،7حالاتlabelبساعةاصطناعية. Model/Order/detailsوالـcastsوالساعةبدائل؛لاSQLأوORMcasting/uniquenessأوCarbon/timezoneحقيقيأوصلاحياتHTTP. لايجمعنجاحها مع23fixtureأداةMarkdownكأنهما46اختبارتطبيق.

انتقلت15هويةCOLUMN:coupons.*منPENDINGإلىPARTIAL،معمعنىوقراء/كتابوأدلةواحتفاظبالـDDLوبنفسIDs؛بقي109من124عمودًاPENDINGفيهذاالمقامالموروث. الزيادة فيمعلوماتالمستهلكينلاتعنيCOMPLETE؛لمترتقأيهويةإلىVERIFIED. حالةDB:couponsوA01PARTIAL؛التاليأولمجموعةPENDINGفيالسجل(kycs)بعدحفظالدفعة،معحفظمؤشرA08.

## A01-R06 — تعريفات KYC وطلبات التحقق وحقول القرار

المتابعة في عدن:2026-12-05؛المصدر المستهدف `b405dd9107583929ea280e091a945f0ced4ccba8`،والمرصود `55e286591ac09b60129153c364212d4d5f1067aa`. استكملت أول مجموعة PENDING التالية،`kycs`،ومعها `user_kycs` لأنها طرف العلاقة المباشر اللازم لفهم تعريف النموذج وتقديمه وقراره. لا تغيير للمرحلة الجارية A08 أو إنشاء مسار تقدم آخر.

[أدلة المصدر](../17-indexes/machine/manual/A01-R06-kyc-column-source.json) تربط17عمودًا و19ملفًا بنطاقات محددة،وكل19blobمطابق بينtarget/observed. مسح836مسارPHPأظهر34مرشحًا لفظيًا؛لا تعني الكلمة وحدها وجود مستهلك،فـDashboardController يتضمنimportUserKyc دون استدعاء صنف مطابق في البحث المقروء. بقيت القراءات الديناميكية وواجهات العرض الكاملة خارج مقام هذه الدفعة.

### الجداول والحقول والعلاقات

DDLفقط من الجرد المنقح السابق:kycs L802–810،PRIMARY L1936 وAUTO_INCREMENT L2319؛user_kycs L1722–1733،PRIMARY/index L2162–2163 وAUTO_INCREMENT L2511. الجدولانInnoDB/utf8mb4_unicode_ci؛لاFK أو UNIQUE(user_id,kyc_id) في تعريفهما المرفق. علاقةKyc::userKyc هيhasMany،وUserKyc::user/kyc هيbelongsToمنطقية. اختلافkycs.id(bigint unsigned) عنuser_kycs.kyc_id(int signed) يحتاج مصالحة مجال الهوية قبل إضافة قيد؛ليس إثباتًا لخلل حي أو مخطط إنتاج.

| العمود | تعريف المصدر | المعنى والكاتب/القارئ المثبت |
|---|---|---|
| kycs.id | bigint unsigned NOT NULL،PK،AI | هوية تعريف النموذج؛الإدارة والمستخدم والحارسان يقرؤونها،ويرتبط بها الطلب منطقيًا عبرkyc_id |
| kycs.name | varchar255،DEFAULT NULL | اسم النوع الذي تكتبه الإدارة ويعرض في الاختيار؛يُنسخ عند التقديم إلىkyc_typeللتاريخ |
| kycs.slug | varchar255،DEFAULT NULL | Slugمشتق منnameفيstore/update؛لا route lookupبالـslugعُثر عليه في النطاق،ولا يُصنف غير مستخدم عالميًا |
| kycs.input_form | text،DEFAULT NULL،cast object | مخطط ديناميكي بمفاتيحclean(field_name) وfield_name/field_label/type/validation؛الإدارة تكتبه وWEB/APIيبنيان القواعد والعرض منه |
| kycs.status | tinyint1،DEFAULT0 | حالة تعريف النوع؛status1يدخل الاختيار والتقديم والحارسين،بينما0غير نشط؛validationالإدارة لا يغلق كلdomainبالدليل الحالي |
| kycs.created_at | timestamp NULL،DEFAULT NULL | توقيتإنشاءORMالمشروط؛لا قارئأعمالخاص بهذاالحقل حُسم في النطاق |
| kycs.updated_at | timestamp NULL،DEFAULT NULL | توقيتتعديلORM،وليسversionثابتًا للنموذج أو للحالة التي اعتمدها المراجع |
| user_kycs.id | bigint unsigned NOT NULL،PK،AI | هوية الطلب المستعملة فيview/actionوالترتيب؛يسمح DDLبسجلات متعددة لنفسالمالك/النوع |
| user_kycs.user_id | bigint unsigned،DEFAULT NULL،INDEX | مالك الطلب؛authidعندالتقديم،وشرطمالكفيالحارسين والتفاصيل والتاريخ؛FKغيرمصَرّحفيdump |
| user_kycs.kyc_id | int signed،DEFAULT NULL | هوية النوع؛first/latestوwhereInللأنواع النشطة؛لاFKماديأوuniqueزوجي مثبت |
| user_kycs.kyc_type | varchar191،DEFAULT NULL | snapshotاسم النوع وقتالتقديم؛إعادة تسمية التعريف لا تعيد كتابة التاريخ صراحة؛الإدارة والتاريخ يعرضانه ويصفيان به |
| user_kycs.kyc_info | text،DEFAULT NULL،cast object | بيانات شخصية وmetadata،وفيحقلالملفpath/driver؛يكتبهاWEB/APIويقرأهاعرضالإدارة. لمتُقرأقيمحقيقيةأووثائق |
| user_kycs.status | tinyint4 NOT NULL،DEFAULT0 |0معلق/1معتمد/2مرفوض حسبالمعالجات؛التقديم ينشئpendingوالإدارة تقرر؛الحارسان يقرآن جميع الطلبات المطابقة لا آخرطلبلكلنوع |
| user_kycs.reason | longtext،DEFAULT NULL | سبب الرفض الذي يكتبهaction؛يعاد لصاحبالطلبالمرفوض ويظهر فيالإدارة؛الإقرارلايمسحهصراحة |
| user_kycs.approved_at | timestamp NULL،DEFAULT NULL | يكتبnowعندالاعتماد بتعيين مباشر،رغمعدموجودهفيfillable؛الرفضلايمسحتوقيتموافقةسابقةفيالجسمالمراجع |
| user_kycs.created_at | timestamp NULL،DEFAULT NULL | توقيتORMيقرأهlatestفيdetailsوالتاريخوفلاترالإدارة؛submitيختارfirstبلاترتيبlatest |
| user_kycs.updated_at | timestamp NULL،DEFAULT NULL | توقيتORMللتعديل؛ليسدفترقراراتمستقلًا،وقراءهالعامونغيرمغلقين |

الـtimestampsلهاwriterعاممثبتمنHasTimestampsالذي روجعفيR05؛لم تُشغّلORMhooks. الخصوصية والاحتفاظ جزء منمعنىkyc_info/reason/user_id،ولا تُصدّرأي قيم فعلية فيالسجل. جردDDLلايثبتتنفيذقيودأوامتلاكحققراءةمستند.

### الوظيفة الطبيعية والعقود والمستهلكون

Admin/KycController::store/update L30–157 يحول الحقول إلىinput_formويحفظname/slug/status. يدعمtext/textarea/file/date/number وrequired/optional؛تفرد المفاتيح وشكل المصفوفات ونسخ النموذج يحتاج قبولًا مستقلًا. User/Home::kycSettings L207–216 يقرأالأنواعالنشطة؛WEBdetails L18–32 يرجع أحدثطلبلنفسالمالك/النوع معreasonعندالرفض. WEBsubmit L34–120 وAPIProfile::kycSubmit L150–227 يقرآن تعريفًا نشطًا ويحددان الحقول المطابقة فقط؛text max191،textarea3–300،number integer،file JPEG/PNG max10240KB. dateبلاdate ruleصريح فيالنطاق. قواعد Laravel نفسها لم تُنفذ فيالوحدة،ولم يُرفعأيملف.

التقديم يستخدمfirstللسجل السابق،والقراءةlatest؛WEBوAPIيختلفان فيفرعالتحديث وبنيةmetadata. يكتب التقديمkyc_typeكاسم تاريخي وkyc_infoكـsnapshotحقول،لكنلاform_versionصريح. cacheuserKYCRecordمؤشراتإداريةعامة؛UserKyc::saved يمسحه مصدريًا. لا يثبت ذلك أن كل حذف أو كتابة مباشرة تطلق الحدث؛أحداثORMوالإحصاءات/النسبعلىقائمةفارغةغيرمختبرة.

Admin::action L286–322 يقررالاعتماد/الرفضويكتبapproved_atأوreason،ثميحفظ؛استدعاءالإشعارفيالجسمقبلsave. الواجهة العامة للأنواع تعرضstatusوتعديلالنموذج،وزرAJAXفيlistيغيّرBasicControl.isKycMandatory **لإلزاميةKYCالعامة**،وليسtoggleحالةكلنوع. الحارسانKYC/apiKYCيقرآنالأنواعstatus1وجميعطلباتهاوالمالك؛لايقرآنهذاالعلم فيالأجسامالمراجعة. aliasالمصدرKernel L79–81،وتقديمالعميلخارجحارسKYCضمنauthحتىيمكنتقديمه؛دقةتفويضالمراجعومساراتكلدورلمتُختبربـHTTP.

### نتائج الوحدة والفجوات القائمة

[نتائج37وحدة](../17-indexes/machine/manual/A01-R06-kyc-unit.json):27PASS_UNIT_PHP/10FAIL_UNIT_PHP/exit1. تعملالأجسامالأصليةالمثبتةعلىبدائلModel/query/Request/Validator/auth/notify؛السجلذاكرةمنفصلةعننماذجالقراءة. لاautoloadأوDBأوإرسال،والـfileUploadمحظورداخلfixture. المصدرلميتغيرولميخففأيexpectedلتصفيرالفشل.

| النطاق | النجاحات | الإخفاقات وحدود التوقع |
|---|---:|---|
| WEBوAPIحارساKYC |18|6؛توقع دفاعي بأنكلنوعنشطمعتمدوأنآخرطلبللنوعيحسمالقرار؛المنفذيمرعندوجودأيموافقةبينالصفوف. سياسةS14النهائيةغيرمحسومة |
| التقديممنnone/pending/rejectedبـWEB/API |5|1؛pendingفيWEBأنتجسجلينبدلتحديثواحد،بينماAPIحدثالموجودفيالوحدة؛S13 |
| اتساقmetadataالنصية |1|2؛WEBيحفظlabelومعرفالحقل،APIيختلففيهما؛S13 |
| قرارالإدارةوالحفظوالإشعار |3|1؛الحفظوالسببوالتوقيتبحدودهاموثقة،والإشعاررأىحالةالذاكرةقبلpersist؛S13/S14 |
| المحصلة |27|10؛توقعاتعقدوليست10ثغراتأوحوادثمستقلة |

حالاتعدمقراءةisKycMandatoryواحتفاظتاريخاعتمادسابقعندالرفضهيcharacterizationللسلوك،لاتصديقلسياسةمطلوبة. فصلتحصصالموافقةالمختلطةوآخرطلبتوقعقبولدفاعي؛لاادعاءتجاوزحيأوعرضوثيقةحقيقية. لااختبارلتوقيعالملفأوحجمحقيقيأوتشفيرالتخزينأوCarbon/الجلسات/SanctumأوترتيبSQLمضمون.

A07-S13/S14/S15/S16تبقىالمراجعالقائمة:مصالحةحالةالطلبوفرعاWEB/API،سياسةآخرطلب/كلنوع/إلزامية،المخططومفاتيحالديناميكيات،وتخزينخاصوتفويضالتنزيلوالاحتفاظ. اقتراحاتالمعالجةدفاعيةفقط؛لميصلحالتطبيق. D07/D09تحتفظانباختلافمصدرالتثبيت/الترحيل؛البحثالمحددلميعثرعلىliteralKYCفي60migration،ولاينفيDDLديناميكيًا. UserAllRecordDeleteJob::handle L35–75لايسميuser_kycsفيالجسمالمقروء؛معغيابFKبالمصدر،يحتاجالاحتفاظوالحذفقرارًاموثقًاواختبارًاخاصًاتحتS15/S20/Q04،لااستنتاجأنكلطلبقديميحذفأويبقىحيًاولا تنفيذحذف.

### قرار القبول

أضيفمعنىوقراء/كتّابوعلاقاتمصدرللـ17هويةالموجودةدونتكرارIDs؛تنتقلPENDING→PARTIALفقط. يبقى92من109عمودًاPENDINGفيالمقامالموروث،ولاVERIFIEDأوإغلاقA01/A07. التاليأولمجموعةPENDINGبعدالحفظمنالسجل(حقولmigrations)؛مؤشرA08مصون. ملفkyc-column-sourceيحفظالأدلةوالحدود،وليسنظامتقدمبديلًا.
## A01-R07 — سجل الترحيلات والأدوار والمشتركين

تاريخ المراجعة UTC: 2026-12-05. مصدر التطبيق المستهدف `b405dd9107583929ea280e091a945f0ced4ccba8`، والمرصود `55e286591ac09b60129153c364212d4d5f1067aa`. هذه متابعة لفجوة الأعمدة الدلالية في A01، وليست إعادة جرد SQL أو قبول A00–A07. [الدليل القابل لإعادة القياس](../17-indexes/machine/manual/A01-R07-admin-column-source.json) و[أداة القراءة فقط](../13-testing/checks/pending_admin_columns_source.py) يحفظان تعريفات 14 عمودًا و20 نطاق ملف ومقارنة blobs. لم تقرأ الأداة صفوف INSERT أو أي بريد عميل؛ أعادت استخدام جرد DDL المنقح. لا مخطط حي أو تشغيل PHP/SQL.

### migrations: السجل التشغيلي وليس حالة صحة المخطط

| الحقل | تعريف المصدر | المعنى والكاتب والقارئ |
|---|---|---|
| id | int(10) unsigned، NOT NULL، PK، AUTO_INCREMENT | هوية صف يولدها DB؛ واجهة المستودع تختار الاسم بدل id عند حذف القيد |
| migration | varchar(255)، NOT NULL، بلا UNIQUE مصرح في dump | اسم الملف دون الامتداد؛ `log` يكتبه، و`getRan` و`getMigrationBatches` يقرآنه؛ حذف سجل الترحيل يطابق الاسم |
| batch | int(11)، NOT NULL | مجموعة التنفيذ؛ `getNextBatchNumber` يشتقها من max+1، ويستهلكها اختيار آخر مجموعة أو مجموعة معينة أو عدد خطوات للتراجع |

دليل DDL: install.sql L916–919، PRIMARY L1966، AUTO_INCREMENT L2349، دون timestamps أو FK في هذا التعريف. `DatabaseMigrationRepository` L43–171/L180–206 يعرّف القراءة والكتابة والتخزين؛ `MigrationServiceProvider` L59–65 يربطه بـ `database.migrations`، وقيمته المصدرية `migrations` في config/database.php L109. لم نضف هوية FILE وهمية لملف vendor غير موجود في السجل؛ بقي مرجع نطاقه في الدليل.

في `Migrator::run` L118–149 تتم مقارنة أسماء الملفات بالأسماء المسجلة، ثم `runUp` L211–229 يسجل الاسم بعد استدعاء التنفيذ. `runPending` يزيد batch لكل ملف عند step. التراجع يختار step ثم batch ثم آخر مجموعة؛ الملف غير الموجود يُتجاوز برسالة في L304–307، وحذف سجل التنفيذ يأتي بعد استدعاء down في L380–398. هذا تتبع لمصدر المكتبة؛ لا تجربة migrate/rollback، ولا ضمان ذرية بين تغييرات المخطط والسجل أو حصر جميع أوامر المكتبة.

Railway يقرأ `COUNT(DISTINCT migration)` لأسماء محددة، وليس دليلاً على كل أعمدة المخطط. الملف الوحيد المتغير بين 20 blob هو start.sh: الهدف L41–66 يختار ثلاثة أسماء، والمرصود L41–68 يضيف ترحيل الهوية ويغير العدد إلى أربعة. الفرق موثق سابقًا في [SOURCE-DELTA](../14-audit/SOURCE-DELTA.md)، فلا ننقل target أو نكرر مراجعة بقية فروقه. مخاطر D07/D09 وA05-M53/M55 تبقى مفتوحة. أي تغيير في أسماء السجل أو مجموعاته يؤثر في اختيار التنفيذ والتراجع وفحص البدء، ويحتاج مختبرًا مصرحًا ونسخًا اصطناعية، لا تعديلًا مباشرًا للسجل.

### roles: الصلاحيات ومالك الدور وحالة التفعيل

| الحقل | تعريف المصدر | المعنى والكاتب والقارئ |
|---|---|---|
| id | bigint(20) unsigned، PK، AUTO_INCREMENT | CRUD الدور، وإسناد Admin.role_id وعلاقة roleUsers |
| user_id | bigint(20) unsigned NOT NULL، index وFK إلى users.id | كاتب الإنشاء يأخذ auth()->id في سياق الإدارة؛ تنظيف حساب العميل يرشح الحقل نفسه؛ A07-S39/Q04 لا تزال مفتوحة |
| name | varchar(255) NOT NULL | اسم الدور الظاهر والبحث؛ الإنشاء والتعديل يلزمان وجوده دون max محلي |
| permission | text NOT NULL | مصفوفة صلاحيات عبر cast؛ الكاتب يستبدلها من access[]، ويقرأها middleware ومساعد عرض الأزرار |
| status | tinyint(1)، DEFAULT 1؛ nullability غير مصرّح بها صراحة | boolean مطلوب في الكاتب؛ قوائم إسناد الأدوار ترشح status=1 |
| created_at | timestamp NULL DEFAULT NULL | الكاتب ORM عند تفعيل timestamps؛ يمكن أن يظهر ضمن JSON النموذج العام |
| updated_at | timestamp NULL DEFAULT NULL | الكاتب ORM عند التحديث؛ لم يثبت قارئ أعمال خاص ضمن النطاق المقروء |

DDL: L1380–1387، PK/index L2059–2060، AUTO_INCREMENT L2421، FK L2533. لا عمود محذوف منطقيًا في هذا التعريف. `Role` L8–21 يحمي id ويحول permission إلى array ويربط roleUsers بـ Admin.role_id؛ `Admin::role` L86–89 هو الطرف العكسي المنطقي، دون افتراض FK إضافي لم يثبت هنا. الحذف الإداري يفحص وجود موظفين مرتبطين قبل delete، لكنه ليس قيدًا ذريًا أو ضمانًا لرفض السباق.

مسارات الإدارة L102–145 ضمن auth:admin/demo ثم permission:Manage Staff. `RolePermissionController` يقرأ القائمة والاسم والحالة، ويعيد النموذج في getRole، ويكتب الاسم والحالة والصلاحيات عند الإنشاء والتعديل، ويكتب user_id عند الإنشاء فقط. StaffStore/Update يسندان role_id، وواجهتا إنشاء/تحرير الموظف تعرضان الأدوار النشطة. نموذج الدور L150–230/L246–320 يرسل name/status/access[] وid المخفي؛ حالة UI لا تثبت تفويض الخادم أو سلامة العرض بالعربية.

قارئا الصلاحيات في `AdminAuthorizeMiddleware` L16–26 وhelpers L1196–1208 لا يفحصان role.status مباشرة، ويسمحان بالمتابعة عند غياب/فراغ permission. لذلك إخفاء دور غير نشط من خيارات الإسناد لا يثبت سحب وصول موظف مرتبط سابقًا. هذا توسيع للأثر تحت A07-S01/S02، وليس ادعاء تجاوز حي أو تكرارًا للمشكلة. config/role.php مسطح، ومشكلة S04 تبقى مرجع اختلاف بعض مستهلكي config. يلزم اختبار رفض/سماح للدور المعطل والمفقود والمصفوفة الفارغة، وتزامن الإسناد مع الحذف، وFK بهويتين اصطناعيتين مختلفتين؛ لم ينفذ أي منها هنا. التغيير في هذه الحقول يمس الحراس والأزرار وإسناد الموظف والتنظيف والاحتفاظ، لا صفحة CRUD وحدها.

### subscribers: اشتراك عام وقائمة إدارية

| الحقل | تعريف المصدر | المعنى والكاتب والقارئ |
|---|---|---|
| id | bigint(20) unsigned، PK، AUTO_INCREMENT | count(id) للإحصاءات وترتيب القائمة تنازليًا |
| email | varchar(255) NOT NULL؛ بلا UNIQUE في dump | FrontendController::subscribe يكتبه بعد required/email/min8/max100/unique؛ الإدارة تعرضه وتبحث بـ LIKE |
| created_at | timestamp NULL DEFAULT NULL | ORM ينشئه؛ إحصاءات اليوم/الأسبوع/الشهر/السنة ومرشح التاريخ وتنسيق تاريخ الاشتراك تستهلكه |
| updated_at | timestamp NULL DEFAULT NULL | ORM؛ لم يثبت قارئ أعمال خاص أو endpoint تحديث في المتحكمين المقروءين؛ serialization العام غير مغلق |

DDL: L1528–1532، PRIMARY L2107 وAUTO_INCREMENT L2463. `Subscriber` يحدد الجدول ويحمي id. POST `/channel/subscribe` في routes/web.php L161 يقع في مجموعة maintenance، ولا يضيف في تعريفه المحلي auth. الكاتب L140–154 يضيف email ثم save ويرجع برسالة نجاح؛ لا إرسال بريد في هذا الجسم، ولا إثبات لخدمة بريد تسويقي أو إلغاء اشتراك من هذا المسار.

الإدارة GET subscribe وsubscribe-search تحت permission:All Marketing، ويعرض SubscribeController الإحصاءات أو JSON DataTables. البحث يقبل email/date/search؛ إحصاءات التاريخ تستعمل وظائف MySQL وساعة DB، وعرض التاريخ يستعمل إعداد تنسيق مستقل. تبقى حالات صفر الإجمالي وحدود نهاية اليوم والتاريخ المعطوب والتوقيت وتشفير URL ضمن الاختبار القائم `TEST:admin-subscriber-filter-empty-boundaries`. وجود unique في validation لا يثبت قيد DB أو حماية التزامن؛ يلزم اختبار طلبين اصطناعيين وسياسة normalization/consent/retention قبل اعتماد السلوك. لم يثبت حدوث تكرار حي أو فقد بيانات.

الأثر يشمل بيانات اتصال شخصية، الإحصاءات، المرشحات والعرض؛ لا تنشر بيانات fixtures بأسماء أو عناوين حقيقية. لم يحصر هذا النطاق كل قارئ عام أو مسار تسويق/تصدير أو احتفاظ ديناميكي، ولا يسمح بتصنيف الحقول غير المقروءة ظاهريًا غير مستخدمة.

### التحقق والقبول

11 مطابقة مصدرية نجحت بأداة Python؛ هي مطابقة عقود نصية محددة، وليست 11 اختبار PHP أو تكامل. PHP CLI غير موجود في البيئة الحالية؛ الأدلة السابقة لتشغيل PHP محفوظة ولا تلغى، ولم تعد هذه الدفعة تنفيذها. لا DB/HTTP/browser/رسائل/worker/seed/migrate، وجميع الجوانب المرئية VISUAL_NOT_TESTED.

استكملت 14 هوية COLUMN، منها 13 انتقلت PENDING→PARTIAL؛ roles.user_id كانت PARTIAL وحفظت أدلتها وموانعها. المقام المسجل ما زال 772 عمودًا: 693 PARTIAL و79 PENDING. أضيفت 26 علاقة سجل فعلية بين المستهلك والحقل أو خطة الاختبار والحقل؛ لا graph كامل ولا اختبارات بعدد العلاقات. [سجل الفرق](../17-indexes/machine/manual/A01-R07-registry-change.json) يحفظ IDs ونقطة A08 المصونة. بقية الأعمدة المعلقة: payout_methods 23، payouts 19، razorpay_contacts 7، sell_post_payments 14، user_trackings 16. A01/A07 وكل قرارات قبول A00–A07 تبقى PARTIAL؛ الاستكمال الدلالي يبدأ payout_methods وربطها بالسحب والأثر المالي، دون تغيير مؤشر التحليل الجاري A08.

## A12-N01 — مطابقة مقامات DDL وعلاقات الدعم والإشعارات

2026-12-09 UTC | المالك ChatGPT | PARTIAL / STATIC_ONLY | baseline `d166a513988abce8b705de057665f63a3fe04e70`، target `b405dd9107583929ea280e091a945f0ced4ccba8`، observed `55e286591ac09b60129153c364212d4d5f1067aa`.

استخرجنا أسماء الجداول من كتل CREATE TABLE وأسماء الأعمدة من سطور تعريفها فقط، دون قراءة صفوف INSERT كبيانات. [install.sql](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql) يحمل blob `66eb43f2eda641e36f9a7a4b6b65b3f000779294` في المراجع الثلاثة. المطابقة الآلية بالهوية أعادت **59/59 جدولًا و764/764 عمودًا** من dump في السجل. إجمالي السجل **61 جدولًا و772 عمودًا**، والفرق ثمانية أعمدة لجدولي collections وlanguage_catalog_overrides خارج dump. عدد ملفات migration المباشرة 59/60/61 للمراجع الثلاثة بالترتيب. هذه مقامات للجرد، وتظل قيود التثبيت والترقية والقراء والكتّاب مقامات مستقلة. [جرد الترحيلات](migration-inventory-a05.md) · [فرق المصدر](../14-audit/SOURCE-DELTA.md)

### سبعة جداول و57 عمودًا في نطاق الدفعة

| الجدول | أعمدة dump | القيود والعلاقات التي يعتمد عليها العقد |
|---|---:|---|
| support_tickets | 8 | فهرس user_id بلا FK ظاهر؛ ticket قابل لـNULL وغير فريد؛ status افتراضي 0 وlast_reply قابل لـNULL. Web/API يكتبان المالك والرقم والحالة، والإدارة تقرأ الجميع تحت الإذن وتحدّث حالة الرد والإغلاق. A11-T03/S30. |
| support_ticket_messages | 6 | مراجع التذكرة والإدارة nullable unsigned bigint ومفهرسة؛ علاقات Eloquent دون FK ظاهر. Web/API يكتبان نص الرسالة ويربطانه بالتذكرة، والإدارة تكتب admin_id لإسناد الرد. |
| support_ticket_attachments | 6 | رابط الرسالة signed int nullable وبلا فهرس في DDL المقروء مقابل PK unsigned bigint للرسالة؛ علاقة hasMany هي مدخل العرض والتسلسل والتنزيل. file/driver يكتبهما Upload والمعالج، ومعناهما مسار تخزين وما يلزم لحله. S31/A11-T01. |
| fire_base_tokens | 6 | هوية المالك id/type متعددة الأشكال وقابلة لـNULL، وtoken نص قابل لـNULL. DDL المقروء يحمل PK فقط. Web والإدارة يضيفان عبر علاقة المالك، وAPI يبحث بالرمز وحده عند firstOrCreate. Notify يقرأ السياق بحسب مسار القناة؛ حالة تبديل الحساب والتكرار تتبع S34/S19. |
| in_app_notifications | 6 | هوية المالك id/type nullable مع description نص مطلوب. DDL المقروء يحمل PK فقط. Notify يحفظ عبر العلاقة، والقوائم والحذف الجماعي يقرآن بالنوع والمعرف، ويظل الحذف المفرد ضمن S33. |
| notification_settings | 9 | id/type nullable وحقول قائمة القنوات الأربع نصوص تقرأ كمصفوفات، بلا قيد فريد معلن لهوية المالك في dump. ترحيل أبريل يطابق الحقول، وترحيل ديسمبر ينشئ الاسم نفسه بثلاثة أعمدة فقط. لا تغيير على A05-M53/Q05. |
| notification_templates | 16 | فهرس language_id دون FK أو تفرّد مركب معلن لهوية لغة/مفتاح/جمهور. المهاجر المنشئ وdump يعرّفان حقول الهوية والنصوص والقنوات؛ Notify يختار بواسطة forRecipient، والكاتب الإداري وseeders يغذيان العقد. A05-M50 وA08-U10. |

حصرنا سبع هويات DB و57 هوية COLUMN موجودة سابقًا. ملفات CREATE/ALTER المقروءة تعطي تعريفًا مصدرّيًا، واستعلامات النماذج تحدد العلاقات التطبيقية، وشكل المخطط الفعلي ووجود سجلات يتيمة أو مكررة UNKNOWN. اختبارات تثبيت dump والترحيل النظيف والترقية والـrollback وتطابق API تبقى NOT_RUN. [دورة التذكرة](../07-scenarios/support-ticket-lifecycle.md) · [الإشعارات](../07-scenarios/A11-HANDOFF.md) · [عقود API](../10-integrations/API-CONTRACTS.md#a12-n01)

## A12-N02 — مطابقة مخطط السوق

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. ثبتت 7 جداول و86 عمودًا من dump في نطاق السوق وربطها بالمستهلكين أدناه. لم يتغير dump أو معالج API المقروء في الفرق المرصود. [أقسام DDL](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1396-L1520)

| الجدول | أعمدة dump | عقد العلاقة والفهرسة |
|---|---:|---|
| sell_posts | 27 | user_id مالك الإعلان وcategory_id مرجع التصنيف المفهرس. القائمة/التفاصيل/الإدارة تقرأ حالة الإعلان، وكتّاب قفل الدفع يخزنون lock_for/lock_at/payment_lock/payment_uuid. lock_for signed int مقابل معرف مستخدم unsigned bigint. لا قيد فرادة مرصود لـpayment_uuid. |
| sell_post_categories | 9 | PK فقط في قسم الفهارس. التصنيف يربط الإعلان بتفاصيله المترجمة، ويحدّد الاختيارات في إنشاء الإعلان واستعراضه. |
| sell_post_category_details | 6 | فهرس sell_post_category_id. قارئ بيانات التصنيف يستهلك المحتوى المترجم؛ الفهرس المسمى foreign في dump لا يثبت FK. |
| sell_post_offers | 12 | user_id صاحب العرض وauthor_id صاحب الإعلان وsell_post_id المرجع؛ فهرس user_id فقط عدا PK. author_id signed int مقابل PK المستهدف unsigned bigint. uuid رابط المحادثة دون تفرد ظاهر. status للعرض منفصل عن payment_status. |
| sell_post_chats | 10 | رابطا sell_post_id وoffer_id يربطان الرسالة بسياق العرض. offer_id signed int مقابل PK العرض unsigned bigint. فهرس sell_post_id ومركب chatable_type/chatable_id، وحقلا القراءة منفصلان للإدارة والعميل. لا قيد مركب يثبت مطابقة العرض للإعلان في DDL المقروء. |
| sell_post_payments | 14 | سجل المبلغ والتوزيع ودورة التسوية. user_id وsell_post_id signed int وقابلان لـNULL، ودليل dump يظهر PK فقط. البحث عن الاسم الحرفي في migrations المتعقبة للهدف أعاد صفرًا؛ مصدر إنشاء الجدول في مسارات التثبيت الأخرى يبقى UNKNOWN. |
| activity_logs | 8 | فهرس sell_post_id، ونوع الفاعل ومعرّفه يربطان الأثر بالإعلان. مستهلكو القوائم الإدارية وصفحات الحالة في سجل النماذج. |

أجسام CREATE في خمسة ملفات السوق وactivity_logs تبدأ بـid/timestamps فقط. ترحيل version4.1 يضيف سبعة أعمدة SEO للإعلان، ولا يستكمل حقول دورة البيع الأساسية في ذلك المسار. أعد ربط A05-M56/M57 بدل تكرار المعرفات، وأضف حالة جدول المدفوعات إلى اختبار التثبيت الصافي. المخطط الفعلي وترحيل البيانات القديمة ونتائج القيود غير متحققة. [SEO migration](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/database/migrations/2025_10_12_104959_version4.1.php#L35-L43) · [النماذج](../04-modules/models/marketplace-support-transactions.md) · [عقود السوق](../10-integrations/API-CONTRACTS.md#a12-n02)

## A12-N03 — طلبات الشراء والدفتر المالي

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. 5 جداول و83 عمودًا من dump موجودة في السجل. ملفات DDL والمعالجات والنماذج المالية المقروءة ثابتة بين المرجعين.

| الجدول | أعمدة dump | العقد والقيود |
|---|---:|---|
| orders | 15 | user_id مفهرس. utr مرجع الطلب، ولا فهرس فريد معلن له في dump. payment_status مستقل عن حالة التنفيذ status، وorder_for مستقل عن order_interface. payment_method_id signed يدعم sentinel للمحفظة. مبلغ الطلب double والخصم float. |
| order_details | 17 | فهارس user_id/order_id وفهرس الزوج polymorphic. parent_id signed int مقابل مفاتيح المنتجات الأكبر. يحفظ MakeOrder اسم وسعر وخصم وصورة وكمية وقت الإنشاء، بينما قارئ الطلب يعتمد أيضًا على علاقات الخدمة الحالية. |
| deposits | 22 | فهارس user_id/payment_method_id. depositable_id signed int مقابل ID الطلب unsigned bigint. trx_id وpayment_id قابلان لـNULL دون قيد فريد ظاهر. مبلغ البوابة والرسوم decimal(18,8). ترحيل يناير يضيف payment_crypto_currency وdown بلا عكس. A06-F01 لاختلاف حقول تمويل WEB/API. |
| transactions | 10 | فهرس user_id، ومرجع transactional_type/id متعدد الأشكال مع id signed int. amount_in_base double وtrx_type اتجاه الحركة، ولا قيد تفرّد معلن لـtrx_id. MakeOrder يولّد قيد شراء لكلا مساري المحفظة والدفع الخارجي؛ رصيد المحفظة يخزن على User. A06-F03. |
| payouts | 19 | PK unsigned int، user_id unsigned int أمام PK المستخدم unsigned bigint، وحقول المالك والطريقة دون فهرس إضافي معلن في dump المقروء. reference/response منفصلان عن status. البحث عن إنشاء/تعديل الجدول باسمه في migrations المتعقبة لم يثبت مسار إنشائه في تثبيت migrations. |

يربط MakeOrder عملية الشراء بمرجع الطلب ويكتب حالة الدفع والعدادات وسجل Transaction ويطلق مهام التسليم. payByWallet يخصم الرصيد ويهيئ كائن Deposit سياقي داخل الدالة ثم يستدعي إتمام الطلب دون حفظ هذا الكائن في المسار المقروء. لذلك يحتاج تقرير المصالحة إلى ربط الطلب بالحركة والرصيد ووسيلة الدفع حسب نوع العملية. تبقى F01/F03 وA04-O01/O03 مرجع الذرّية والتكرار. [MakeOrder L23–109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L23-L109) · [مسار المحفظة L208–256](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Traits/MakeOrder.php#L208-L256) · [عقود API](../10-integrations/API-CONTRACTS.md#a12-n03)

القبول يتطلب مطابقة قيود وفهارس المخطط الفعلي وترحيل البيانات القديمة، ومصالحة الرصيد والمرجع والدقة والعمليات المتزامنة في DB معزولة. NOT_RUN. [الدفتر](../07-scenarios/business/wallet-funding-ledger.md) · [تأكيد الطلب](../07-scenarios/business/order-payment-confirmation.md)

## A12-N05 — مطابقة الكتالوج والمخزون

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. طابقت أسماء 9 جداول و133 عمودًا من dump مع السجل. ملفات المعالجات والنماذج وDDL المقروءة ثابتة بين المرجعين. اختلاف العرض المحمول المرصود محفوظ في SOURCE-DELTA.

| الجدول | أعمدة dump | العلاقة وملكية الكتابة |
|---|---:|---|
| categories | 10 | تصنيف الكتالوج حسب type/status/sort_by، ويقرأه API العام للأنواع ضمن مجمع المسارات الموثق. حقول slug/الهوية ضمن عقود A03. |
| cards / top_ups | 26 / 25 | category_id مفهرس في الجدولين. نماذج الإدارة تكتب الحالة والصور والحقول العامة، والواجهات تقرأ المنتج والخدمات. version4.1 يضيف SEO. اختلاف services وactiveServices في API مسجل ضمن A12-M05. |
| card_services / top_up_services | 17 / 17 | فهرس الأب في كل جدول. حقول السعر والخصم وسياق الحملة وعدادها يقرأها الكتالوج والشراء، ويكتبها مسار الإدارة والحملة وإتمام الطلب. A10 لمصالحة السعر. |
| codes | 7 | فهرس الزوج codeable_type/codeable_id. المستهلك المخوّل للتسليم يقرأ مخزون الخدمة ويغير حالته؛ قائمة الخدمات العامة تحتاج إبقاء محتوى المخزون خارج الإسقاط. A02/A07-S27. |
| campaigns | 7 | ملف التثبيت يعرّف start_date/end_date؛ ترحيل الإنشاء يعرّف date فقط. الـAPI يجلب الحملة والخدمات المعلّمة، والجدولة تكتب القيم، بينما حالة التنفيذ الفعلية تحتاج قبولًا. A03-CA01–CA06. |
| coupons | 15 | code وحقول الحالات والنطاق والحد والعداد. لا تعريف حرفي للجدول في migrations المقروءة، وapply_module خارج dump. عقد العرض منفصل عن أهلية التطبيق على طلب المالك غير المدفوع. A08-U30/A12-M06. |
| reviews | 9 | فهرس الكيان المتعدد الأشكال وفهرس user_id. الكاتب Web/API يربط المنتج والمستخدم، والإدارة تعدّل الحالة، والـjob والأمر يقرآن لتجميع العدد والمتوسط. S03/Q02/A05-M54. |

الكتالوج المقروء يستخدم هويات المنتجات والخدمات المحلية. لا ربط مثبت بين خدمة TopUp ومعرف مزود أو محاولة تنفيذ داخل هذه الجداول والعقود؛ تبقى A05-P01 من الأدلة القائمة. جرد DDL لا يثبت تطابق مخطط التثبيت الفعلي. [العقد](../10-integrations/API-CONTRACTS.md#a12-n05) · [دورة التسويق](../08-business-rules/marketing-price-lifecycle.md) · [دليل المزودين](../10-integrations/topup-provider-readiness.md)

## A12-N08 — الأعمدة المعلقة ومصالحة سجل المخطط

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | `b405dd9107583929ea280e091a945f0ced4ccba8`. تدقيق 79 عمودًا موزعة على آخر خمسة جداول كانت لها صفوف COLUMN بحالة PENDING. أسماء الأعمدة وأنواعها في قائمة الدليل أدناه؛ اكتمال تسجيل الحقول لا يثبت اكتمال جميع المستهلكين ولا المخطط الفعلي.

| الجدول | استخدام مجموعات الحقول ومرجع الكتابة والقراءة |
|---|---|
| payout_methods | الإدارة تكتب هوية الطريقة ولغتها الوصفية والبنوك والمعلمات ونماذج الحقول وقائمة العملات والأيقونة، وتحدّث أسعار الصرف وتفعيل الطريقة. API يقرأ الطرق الفعالة والنماذج والقيم الوجهية؛ اختيار البيئة وإتاحة التحويل الآلي تحتاج تحقق موصل معزول. الحقول التقنية من معلمات الموصل تُراجع عبر A06-F09 وحراس A07. لا قيم اعتماد في الدليل. [معالج الإدارة](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PayoutMethodController.php#L31-L310) |
| payouts | ملكية المستخدم ومرجع الطريقة والمبالغ الستة بعملتي العملية والأساس يكتبها بدء السحب. information وmeta_field تحملان حقولًا ديناميكية؛ يسجل سجل الإدارة feedback وresponse_id، وتكتب بعض الموصلات last_error. قارئ السجل يختار مالك الجلسة. trx_id يولد من Payout، والجدول يعرّف meta_field NOT NULL بينما بعض الكتاب يضعون null، وأجسام الإنشاء الأولية لا تعيّنه. A12-M08. [الكاتب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/PayoutController.php#L72-L518) · [النموذج](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Payout.php#L13) |
| sell_post_payments | user_id/sell_post_id هوية المشتري والإعلان. price/discount وسهم البائع والإدارة وtransaction يكتبها شراء السوق. payment_status يحكم الإتاحة، وpayment_release/released_at يكتبهما أمر التسوية أو إجراء الإدارة للحجز. status وpayment_status مفتاحان مختلفان؛ توقيت انتهاء القفل في الإعلان. [الشراء](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/BuyController.php#L282-L305) · [التحرير](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Console/Commands/SellPostPaymentRelease.php#L40) |
| razorpay_contacts | قارئ الموصل يطابق name/email ويستعمل contact_id. المسار المقروء عند غياب المطابقة يعيد معرف جواب الموصل؛ مسار حفظ contact_id/entity والحقول الأخرى محليًا غير مثبت في هذا النطاق. قابلية الموصل الفعلية وخصوصية حقول جهة الاتصال من A06/A13. [الموصل](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Services/Payout/razorpay/Card.php#L75-L103) |
| user_trackings | UserTrackingJob يكتب user_id وIP وبيانات الموقع والجهاز والملاحظة، وتوقيتات Eloquent تبين زمن الصف. الإدارة تبحث وتعرض النشاط العام ونشاط المستخدم. browser/os ضمن قراءة الإدارة، وكتابتهما غائبة من job المقروء؛ المستهلكون الآخرون وأثر الاحتفاظ غير محسومين. لا قراءة سجل فعلي. [الكاتب](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Jobs/UserTrackingJob.php#L35-L53) · [القارئ](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/UsersController.php#L1597-L1624) |

### دليل الأعمدة الـ79

#### payout_methods

| العمود | النوع والقيد في ملف التثبيت | الدليل |
|---|---|---|
| `id` | `bigint(20) UNSIGNED NOT NULL` | [L1281](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1281) |
| `name` | `varchar(255) DEFAULT NULL` | [L1282](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1282) |
| `code` | `varchar(255) DEFAULT NULL` | [L1283](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1283) |
| `description` | `varchar(255) DEFAULT NULL` | [L1284](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1284) |
| `bank_name` | `text DEFAULT NULL` | [L1285](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1285) |
| `banks` | `text DEFAULT NULL` | [L1286](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1286) |
| `parameters` | `text DEFAULT NULL` | [L1287](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1287) |
| `extra_parameters` | `text DEFAULT NULL` | [L1288](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1288) |
| `inputForm` | `text DEFAULT NULL` | [L1289](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1289) |
| `currency_lists` | `text DEFAULT NULL` | [L1290](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1290) |
| `supported_currency` | `text DEFAULT NULL` | [L1291](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1291) |
| `payout_currencies` | `text DEFAULT NULL` | [L1292](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1292) |
| `is_active` | `tinyint(4) NOT NULL DEFAULT 1` | [L1293](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1293) |
| `is_automatic` | `tinyint(4) NOT NULL DEFAULT 0` | [L1294](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1294) |
| `is_sandbox` | `tinyint(4) NOT NULL DEFAULT 0` | [L1295](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1295) |
| `environment` | `enum('test','live') NOT NULL DEFAULT 'live'` | [L1296](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1296) |
| `confirm_payout` | `tinyint(1) NOT NULL DEFAULT 1` | [L1297](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1297) |
| `is_auto_update` | `tinyint(4) NOT NULL DEFAULT 1` | [L1298](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1298) |
| `currency_type` | `tinyint(1) NOT NULL DEFAULT 1` | [L1299](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1299) |
| `logo` | `varchar(255) DEFAULT NULL` | [L1300](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1300) |
| `driver` | `varchar(20) DEFAULT NULL` | [L1301](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1301) |
| `created_at` | `timestamp NULL DEFAULT NULL` | [L1302](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1302) |
| `updated_at` | `timestamp NULL DEFAULT NULL` | [L1303](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1303) |

#### payouts

| العمود | النوع والقيد في ملف التثبيت | الدليل |
|---|---|---|
| `id` | `int(11) UNSIGNED NOT NULL` | [L1253](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1253) |
| `user_id` | `int(11) UNSIGNED DEFAULT NULL` | [L1254](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1254) |
| `payout_method_id` | `int(11) UNSIGNED DEFAULT NULL` | [L1255](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1255) |
| `payout_currency_code` | `varchar(50) DEFAULT NULL` | [L1256](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1256) |
| `amount` | `decimal(18,8) DEFAULT 0.00000000` | [L1257](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1257) |
| `charge` | `decimal(18,8) DEFAULT 0.00000000` | [L1258](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1258) |
| `net_amount` | `decimal(18,8) DEFAULT 0.00000000` | [L1259](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1259) |
| `amount_in_base_currency` | `decimal(18,8) NOT NULL DEFAULT 0.00000000` | [L1260](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1260) |
| `charge_in_base_currency` | `decimal(18,8) NOT NULL DEFAULT 0.00000000` | [L1261](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1261) |
| `net_amount_in_base_currency` | `decimal(18,8) NOT NULL DEFAULT 0.00000000` | [L1262](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1262) |
| `response_id` | `varchar(255) DEFAULT NULL` | [L1263](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1263) |
| `last_error` | `varchar(255) DEFAULT NULL` | [L1264](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1264) |
| `information` | `text DEFAULT NULL` | [L1265](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1265) |
| `meta_field` | `varchar(255) NOT NULL` | [L1266](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1266) |
| `feedback` | `text DEFAULT NULL` | [L1267](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1267) |
| `trx_id` | `varchar(50) DEFAULT NULL` | [L1268](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1268) |
| `status` | `tinyint(1) DEFAULT NULL` | [L1269](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1269) |
| `created_at` | `timestamp NULL DEFAULT NULL` | [L1270](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1270) |
| `updated_at` | `timestamp NULL DEFAULT NULL` | [L1271](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1271) |

#### sell_post_payments

| العمود | النوع والقيد في ملف التثبيت | الدليل |
|---|---|---|
| `id` | `bigint(20) UNSIGNED NOT NULL` | [L1506](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1506) |
| `user_id` | `int(11) DEFAULT NULL` | [L1507](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1507) |
| `sell_post_id` | `int(11) DEFAULT NULL` | [L1508](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1508) |
| `price` | `decimal(8,2) NOT NULL DEFAULT 0.00` | [L1509](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1509) |
| `discount` | `decimal(8,2) NOT NULL DEFAULT 0.00` | [L1510](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1510) |
| `seller_amount` | `decimal(10,2) NOT NULL DEFAULT 0.00` | [L1511](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1511) |
| `admin_amount` | `decimal(10,2) NOT NULL DEFAULT 0.00` | [L1512](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1512) |
| `status` | `tinyint(4) NOT NULL DEFAULT 0` | [L1513](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1513) |
| `payment_status` | `tinyint(4) NOT NULL DEFAULT 0` | [L1514](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1514) |
| `payment_release` | `tinyint(1) NOT NULL DEFAULT 0` | [L1515](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1515) |
| `released_at` | `timestamp NULL DEFAULT NULL` | [L1516](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1516) |
| `transaction` | `varchar(50) DEFAULT NULL` | [L1517](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1517) |
| `created_at` | `timestamp NULL DEFAULT NULL` | [L1518](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1518) |
| `updated_at` | `timestamp NULL DEFAULT NULL` | [L1519](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1519) |

#### razorpay_contacts

| العمود | النوع والقيد في ملف التثبيت | الدليل |
|---|---|---|
| `id` | `bigint(20) UNSIGNED NOT NULL` | [L1347](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1347) |
| `contact_id` | `varchar(255) DEFAULT NULL` | [L1348](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1348) |
| `entity` | `varchar(255) DEFAULT NULL` | [L1349](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1349) |
| `name` | `varchar(255) DEFAULT NULL` | [L1350](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1350) |
| `email` | `varchar(255) DEFAULT NULL` | [L1351](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1351) |
| `created_at` | `timestamp NULL DEFAULT NULL` | [L1352](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1352) |
| `updated_at` | `timestamp NULL DEFAULT NULL` | [L1353](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1353) |

#### user_trackings

| العمود | النوع والقيد في ملف التثبيت | الدليل |
|---|---|---|
| `id` | `bigint(20) UNSIGNED NOT NULL` | [L1764](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1764) |
| `user_id` | `bigint(20) UNSIGNED NOT NULL` | [L1765](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1765) |
| `ip` | `varchar(255) DEFAULT NULL` | [L1766](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1766) |
| `country_name` | `varchar(255) DEFAULT NULL` | [L1767](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1767) |
| `country_code` | `varchar(255) DEFAULT NULL` | [L1768](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1768) |
| `region_name` | `varchar(255) DEFAULT NULL` | [L1769](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1769) |
| `city_name` | `varchar(255) DEFAULT NULL` | [L1770](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1770) |
| `latitude` | `varchar(255) DEFAULT NULL` | [L1771](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1771) |
| `longitude` | `varchar(255) DEFAULT NULL` | [L1772](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1772) |
| `timezone` | `varchar(255) DEFAULT NULL` | [L1773](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1773) |
| `browser` | `varchar(255) DEFAULT NULL` | [L1774](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1774) |
| `os` | `varchar(255) DEFAULT NULL` | [L1775](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1775) |
| `device` | `varchar(255) DEFAULT NULL` | [L1776](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1776) |
| `remark` | `text DEFAULT NULL` | [L1777](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1777) |
| `created_at` | `timestamp NULL DEFAULT NULL` | [L1778](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1778) |
| `updated_at` | `timestamp NULL DEFAULT NULL` | [L1779](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/SQL/install.sql#L1779) |

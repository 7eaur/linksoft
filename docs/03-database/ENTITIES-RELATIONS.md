# الكيانات والعلاقات الحقيقية والمنطقية وقارئية وكاتبو الحقول

المالك: T1 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PARTIAL — نتائج مصدرية أولية.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `entity_id,relation,cardinality,FK,model,readers,writers,evidence`.

## السجلات الموثقة
## ENTITY-CATALOG-01 — علاقات منطقية مثبتة في الكود (PARTIAL)
T1-20261130T010400Z-manual | d166a513988abce8b705de057665f63a3fe04e70. Category 1:N Card عبر category_id (Card::category)، Card 1:N CardService عبر card_id (services/activeServices؛ active status=1 sorted)، CardService 1:N Code polymorphic (codes/activeCodes؛ status=1)، Card 1:1 Review منطقي مقيّد بالمراجع الحالي (reviewByReviewer؛ morphOne، لا قيد uniqueness مثبت). [app/Models/Card.php:38-76](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/Card.php#L38-L76)؛ [app/Models/CardService.php:32-45](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/CardService.php#L32-L45). Category وCard يستخدمان SoftDeletes؛ CardService لا يعلنها. Campaign ↔ CardService اقتران وظيفي عبر campaign_data وis_offered؛ لا FK مثبت. القراء: frontend/API CardController، الإدارة، UpdateChildCountJob. الكتّاب: Admin Category/Card/CardServiceController وCampaignController؛ job يحدّث active_children. تفاصيل الحذف/الاستيراد/المعاملات/retention والـdump تحتاج T2/فحص لاحق. [نطاق المستهلكين](../15-history/study-evidence/team/CARDS-CATALOG.md).

## ENTITY-CARDS-ORDER-01 — علاقات منطقية (PARTIAL)
T1-20261130T014409Z-manual | d166a513988abce8b705de057665f63a3fe04e70. Order hasMany OrderDetail(order_id)، belongsTo User(user_id)/Gateway(payment_method_id)/Coupon(coupon_id)، own يقيد auth user وpayment يقيد payment_status=1 وtype يقيد order_for؛ [app/Models/Order.php:13-51](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/Order.php#L13-L51). OrderDetail belongsTo Order/User وmorphTo detailable؛ casts code=array (اسم card_codes في migration/handlers، يحتاج مطابقة)؛ [app/Models/OrderDetail.php:12-36](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/OrderDetail.php#L12-L36). Code morphTo codeable وscopeServiceWise(type,id)؛ [app/Models/Code.php:12-22](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/Code.php#L12-L22). CardService مورد مشترك بين الكتالوج والطلب والمخزون. كتّاب: MakeOrder وCodeSendBuyer وCardOrderController؛ قراء: Frontend/CardController وShopController وUser/OrderController وMyOrderController والإدارة. CodeSendBuyer يحذف الأكواد المستهلكة ويحتفظ بنسخة التسليم في order_details؛ لا مدة احتفاظ مثبتة. التبعيات المالية Deposit/Transaction/User/Coupon قيد PAYMENTS؛ لا FK مادي مثبت. [تفاصيل](../15-history/study-evidence/team/CARDS-ORDER.md).

## A07-R02 — فصل FK المادي عن مجال مالك الدور
[تحليلRole](../11-security/PERMISSIONS.md#a07-r02--مجال-هوية-مالك-الدور-وقيد-قاعدة-البيانات): FKالماديالمثبتroles.user_id→users.id،بينماتسجيلroleCreate تحتadmin يكتبمعرفAdmin. Role.roleUsers→Admin عبرrole_id علاقةأخرىلاتصلحهذاالتعارض. لايفسّرتساويالنوعbigintunsignedهويةالمالك؛يلزمقرارومصالحةومخططمعزول. Q04/S20 وA07-S39جزئيةدونتعديلDBأواثباتفشلحي.

## A01-R06 — علاقات KYC المصدرية وحدودها

مصدر `b405dd9107583929ea280e091a945f0ced4ccba8`؛[معاني الحقول والعقود](TABLES.md#a01-r06--تعريفات-kyc-وطلبات-التحقق-وحقول-القرار). لا علاقة مادّية جديدة أو تغيير قاعدة بيانات.

| طرفا العلاقة | التصريح المثبت | Cardinality منطقية | القيد الفعلي في dump |
|---|---|---|---|
| kycs.id ↔ user_kycs.kyc_id | Kyc::userKyc hasMany وUserKyc::kyc belongsTo | تعريف واحد/صفر أو أكثر طلبات؛قديفشلحلأبقديمأوnullعندقراءةسجلغيرمتسق | لاFK؛kyc_idقابللـNULLومننوعint مقابلbigintunsignedلهويةالتعريف |
| users.id ↔ user_kycs.user_id | UserKyc::user belongsTo | مالكواحدللتقديمالطبيعي؛مجموعةطلباتقديمةمنطقية،ولمأثبتmethodhasManyفيUserبهذهالدفعة | INDEXغيرفريدعلىuser_id،بلاFKأوقيدunique(user_id,kyc_id) |

kyc_typeوkyc_infoلقطتانللاسموالبياناتلاكياناأوعلاقةFKجديدان؛input_formمخططمتغير،وليسجدولحقولversionedمستقلًا. الحارسانيجمعانكلالسجلاتالمطابقةبينماdetailsيختارlatest؛هذهتبعياتقراروليستقيودcardinality. حسمآخرطلب/كلنوعوالحذف/الاحتفاظوالوثائقومخططمعزولباقٍPARTIAL،معS13/S14/S15/S20وD07/D09.

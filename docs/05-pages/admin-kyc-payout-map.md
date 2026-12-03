# A08-N05c2b2b — خريطة KYC وطرق وسجل السحب ونهاية admin.php

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `6be9fa5289dbc1267486bb8049cab53e02782319` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

25 تعريفًا صريحًا جديدًا L453–485؛ اثنان L488/L490 موجودان أصلًا في [admin-control-panel-map](admin-control-panel-map.md) وسجل endpoint-06؛ لا تكرار. P بادئة الإدارة الديناميكية. جميعها outer web/auth:admin/demo دون permission محلي إضافي؛ [PERMISSIONS](../11-security/PERMISSIONS.md)، S01/S12/D06؛ لا استنتاج تجاوز حي. [العقود](../04-modules/controllers/admin-kyc-payout-contracts.md) و[الرحلة](../07-scenarios/admin-kyc-payout-management.md).

| L | method / URI محلي | handler | المخرج |
|---|---|---|---|
| [453](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L453) | GET `kyc-setting/list` | KycController::index | HTML / kyc/list |
| [454](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L454) | GET `kyc-setting/create` | KycController::create | HTML / kyc/create |
| [455](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L455) | POST `manage-kyc/store` | KycController::store | BACK_VALIDATION_ACTION |
| [456](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L456) | GET `manage-kyc/edit/{id}` | KycController::edit | HTML_OR_BACK / kyc/edit |
| [457](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L457) | POST `manage-kyc/update/{id}` | KycController::update | BACK_VALIDATION_ACTION |
| [458](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L458) | GET `kyc/{status?}` | KycController::userKycList | HTML / kyc/user_kyc |
| [459](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L459) | GET `kyc/search/{status?}` | KycController::userKycSearch | DATATABLES_JSON |
| [460](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L460) | GET `kyc/view/{id}` | KycController::view | HTML_OR_BACK / kyc/view |
| [461](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L461) | POST `user/kyc/action/{id}` | KycController::action | BACK_VALIDATION_ACTION |
| [462](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L462) | GET `user/kyc-search` | KycController::searchKyc | HANDLER_UNRESOLVED |
| [463](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L463) | POST `kyc/isMandatory` | KycController::kycIsMandatory | JSON |
| [468](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L468) | GET `withdraw-methods/list` | PayoutMethodController::index | HTML / payout_methods/list |
| [469](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L469) | GET `withdraw-methods/create` | PayoutMethodController::create | HTML / payout_methods/manual/create |
| [470](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L470) | POST `withdraw-methods/store` | PayoutMethodController::store | BACK_VALIDATION_ACTION |
| [471](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L471) | GET `withdraw-methods/manual/edit/{id}` | PayoutMethodController::manualEdit | HANDLER_UNRESOLVED |
| [472](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L472) | GET `withdraw-methods/edit/{id}` | PayoutMethodController::edit | HTML / payout_methods/edit |
| [473](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L473) | PUT `withdraw-methods/update/{id}` | PayoutMethodController::update | BACK_VALIDATION_ACTION |
| [474](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L474) | POST `withdraw-methods/auto-update/{id}` | PayoutMethodController::autoUpdate | BACK_ACTION |
| [475](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L475) | POST `withdraw-methods/active-deactivate` | PayoutMethodController::activeDeactivate | BACK_ACTION |
| [476](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L476) | GET `withdraw-methods/days/setting` | PayoutMethodController::withdrawDays | HTML / payout_methods/withdraw_days |
| [477](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L477) | POST `withdraw-methods/days/setting` | PayoutMethodController::withdrawDaysUpdate | BACK_VALIDATION_ACTION |
| [482](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L482) | GET `withdraw/log` | PayoutLogController::index | HTML / payout/logs |
| [483](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L483) | GET `withdraw/search` | PayoutLogController::search | DATATABLES_JSON |
| [484](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L484) | GET `withdraw/pending` | PayoutLogController::pending | HANDLER_UNRESOLVED |
| [485](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L485) | PUT `withdraw/action` | PayoutLogController::action | BACK_VALIDATION_ACTION |
| [488](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L488) | ANY app-control | BasicControlController::appControl | سابق: GET HTML/POST back، other unspecified |
| [490](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L490) | POST basic-control-table-view-update | BasicControlController::basicControlTableViewUpdate | سابق: back/validation |

## VIEW والحقول والتفاعلات
جميع الصفحات العشر تمد admin.layouts.app؛ modal مشترك وليس صفحة مستقلة. قراءة موجهة لحقول Blade/JS/route؛ لا حصر كل CSS أو UI-ELEMENT.
- kyc/list L26–165: قائمة الأنواع وحالتها، Add Form/Edit، empty default/dark، AJAX mandatory مع CSRF. create/edit: name/status، field_name[]/input_type[]/is_required[]، إضافة وإزالة صفوف/TomSelect وold/errors؛ create L55–61 error kyc_status بدل status وedit L52–58 push_notification بدل status؛ تحقق الرسائل وحفظ الصفوف. 
- kyc/user_kyc L106–365: بحث ونوع تحقق/حالة/تاريخ وDataTables؛ initial admin.kyc.search L323، reload admin.user.kyc.search L348 لا يطابق الاسمين في L459/L462 كما هما محليًا؛ S16. kyc/view L129–215: تفاصيل ومستندات وقرار ومودال status/rejected_reason؛ JS يضيف name للسبب عند رفض، وerror rejectedMessage يعيد عرض الحوار؛ S14/S15/S16.
- payout_methods/list L28–277: إضافة/تحرير وlogo/status وconfirm toggle وempty؛ sortable L228–238 يستدعي admin.sort.payment.methods وليس endpoint تحت PayoutMethodController في tail؛ حل المستهلك والاسم الكامل قبل اعتماد الترتيب (UNKNOWN، لا فشل render مثبت). 
- payout_methods/manual/create L30–664 وedit L31–733: اسم/وصف/صورة/status، صفوف حقول ديناميكية، عملة/سعر/حدود/رسوم نسبية وثابتة، وفي edit اختيار عملات/banks ومعاملات ديناميكية وauto rate؛ PUT spoof/CSRF، modal تحديث السعر POST مستقل. L449–450 percentage_charge يعيد old min_limit؛ U26. لا عرض قيم اعتماد.
- payout_methods/withdraw_days L32–279: سبعة switches hidden=0 وcheckbox، حفظ config. payout/logs L96–387: بطاقات summary، بحث وtrx/status/method/date وDataTables search؛ include payout_information_modal. modal L6–161: PUT وid/status/feedback/user_id، يعرض معلومات مرتبطة بالسحب من data bindings؛ الأزرار بحسب الحالة وDOM .html، تحقق تقليل البيانات وencoding وفق A07/A06؛ لا payload أو بيانات فعلية. 

10 صفحات × default/dark إدارة × ar/en ×360/768/1440 =120 تركيبة عرض مخططة VISUAL_NOT_TESTED، modal يختبر ضمن السياق وليس 12 صفحة إضافية. 11 VIEW سجلًا محدثًا بينها modal وlogs السابق. لا جمع هذا المقام مع A07 السابق بوصفه تغطية جديدة فريدة؛ لا browser/focus/RTL أو قبول وظيفي. L438–490 موثقة على دفعتين + المرجع السابق app-control/table-view. إغلاق حصر tail فقط لا إغلاق A08.

# A03-N03 — Web/AJAX وCSV لإدارة TopUp
المصدر b405dd9107583929ea280e091a945f0ced4ccba8 | UTC 2026-12-02 | ChatGPT | PARTIAL / SOURCE_ONLY. [admin-module.php L51-L84](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L51-L84) permission:Direct Top Up للمنتج والخدمة؛ الحارس الخارجي A07. 22 تعريفًا (10+12)؛ ANY ليس عدد methods. GET المغير للحالة يحتاج مراجعة دلالات HTTP والحراس دفاعيًا.
| method/local URI | handler | المدخل/المخرج |
|---|---|---|
| GET top-up/list | topUpList | category_id → view |
| GET top-up/list/search | topUpListSearch | filters/search → JSON |
| ANY top-up/store | topUpStore | GET view/POST fields → flash |
| ANY top-up/edit/{id} | topUpEdit | GET view/POST fields → flash |
| ANY top-up/seo/{id} | seo | GET view/POST SEO → flash |
| POST top-up/sort | topUpSort | sort → no explicit body |
| GET top-up/status-change | topUpStatusChange | id/status → flash |
| DELETE top-up/delete/{id} | topUpDelete | id → flash |
| POST top-up/multiple-delete | multipleDelete | strIds → JSON+flash |
| POST top-up/multiple/status-change | multipleStatusChange | strIds → JSON+flash |
| GET top-up/service/list | serviceList | top_up_id → view |
| GET top-up/service/search | serviceSearch | top_up_id/filters → JSON |
| ANY top-up/service/store | serviceStore | top_up_id/form → flash |
| ANY top-up/service/update/{id} | serviceUpdate | id/form → flash |
| POST top-up/service/sort | serviceSort | sort → no explicit body |
| GET top-up/service/status-change | serviceStatusChange | id/status → flash |
| DELETE top-up/service/delete/{id} | serviceDelete | id → flash |
| POST top-up/service/multiple-delete | multipleDelete | strIds → JSON+flash |
| POST top-up/service/multiple/status-change | multipleStatusChange | strIds → JSON+flash |
| GET top-up/service/export | serviceExport | topUp → services.csv |
| GET top-up/service/sample | serviceSample | → sample CSV |
| POST top-up/service/import | serviceImport | topUp/importFile → flash |
## CSV
[topUp-service-sample.csv L1-L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/assets/topUp-service-sample.csv#L1-L3) عينة عامة name,price,discount,discount_type,status. [TopUpServiceImport.php L13-L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Imports/TopUpServiceImport.php#L13-L44): skip أول صف، firstOrCreate(top_up_id,name)، الأعمدة 1..4 price/discount/type/status، existing لا update، catch Exception continue، true بلا عدد. لا validation صفوف ظاهر؛ A03-S04 نطاق TopUp. [TopUpServiceExport.php L21-L54](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Exports/TopUpServiceExport.php#L21-L54): topUp في query، all services مرتبة sort_by، headings Service Name/Price/Discount/Discount Amount/Status/Created At؛ السعر صافي منسق مع العملة، الخصم %/عملة، الحالة نصية؛ لا round-trip إلى 5 أعمدة raw (A03-S05). Controller::serviceImport L278–289 يتحقق importFile required/file/mimes csv، يجد TopUp ثم Excel::import؛ رسالة نجاح عامة. Sample helper كما البطاقة. لا اختبار CSV أو HTTP. 
## عقد حقول الطلب
تعريف order_information وتحويله إلى info للمستهلك WEB/API في [مرجع المتحكم](../../04-modules/controllers/admin-topup.md). ليس عقد مزود خارجي؛ A05 لاحقًا. [الواجهة](../../05-pages/admin-topup-catalog.md).
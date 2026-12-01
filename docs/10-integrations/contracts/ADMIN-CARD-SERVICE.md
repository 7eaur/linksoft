# A03-N02 — Web/AJAX وCSV لخدمات البطاقات
المصدر b405dd9107583929ea280e091a945f0ced4ccba8 | UTC 2026-12-02 | ChatGPT | PARTIAL / SOURCE_ONLY. [admin-module.php L87-L121](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L87-L121) permission:Card؛ الحراس الخارجيون A07. 12 تعريفًا؛ ANY تعريف واحد، store/update لا فرع GET لعرض نموذج (النموذج modal). لا ادعاء قبول جميع methods.
| method / local URI | handler | المدخل/المخرج |
|---|---|---|
| GET card/service/list | serviceList | card_id → view |
| GET card/service/search | serviceSearch | card_id/name/filterStatus/filterDate/search[value] → DataTables JSON |
| ANY card/service/store | serviceStore | card_id/name/price/discount/discount_type/image → flash |
| ANY card/service/update/{id} | serviceUpdate | id/form fields → flash (catch غير سليم) |
| POST card/service/sort | serviceSort | sort array → no explicit body |
| GET card/service/status-change | serviceStatusChange | id/status → flash |
| DELETE card/service/delete/{id} | serviceDelete | id → flash |
| POST card/service/multiple-delete | multipleDelete | strIds → JSON+flash |
| POST card/service/multiple/status-change | multipleStatusChange | strIds → JSON+flash |
| GET card/service/export | serviceExport | card_id → services.csv |
| GET card/service/sample | serviceSample | → card-service-sample.csv |
| POST card/service/import | serviceImport | card_id/importFile → flash |
## CSV
[card-service-sample.csv L1-L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/assets/card-service-sample.csv#L1-L3) قالب CSV عام؛ header name,price,discount,discount_type,status. Sample::csvSampleDownload L10–16 يقرأ assets/file ويضبط header filename/MIME ثم readfile؛ لا تحقق تشغيل.
[CardServiceImport.php L13-L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Imports/CardServiceImport.php#L13-L44) يتجاوز الصف الأول حسب index، يقرأ أعمدة positions 0..4، firstOrCreate حسب card_id/name، يكتب price/discount/discount_type/status فقط للصف الجديد. لا تطبيق CardServiceRequest أو validation صفوف ظاهر؛ existing لا يُحدّث؛ catch Exception داخل الحلقة continue، return true بلا أعداد. لذلك قد يعلن المتحكم نجاحًا مع تخطي صفوف (A03-S04). لا استنتاج معالجة Throwable أو transaction المكتبة.
[CardServiceExport.php L21-L54](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Exports/CardServiceExport.php#L21-L54) export يقرأ جميع خدمات card_id مرتبة sort_by (لا فلاتر البحث أو الحالة في هذا العقد)، headings: Service Name,Price,Discount,Discount Amount,Status,Created At. Price صافي منسق ملحق بالعملة؛ Discount ملحق % أو العملة؛ Discount Amount منسق؛ Status نص Active/In-active؛ التاريخ date_time_format. لا يصلح round-trip مباشر إلى import الذي ينتظر price خام وdiscount_type وstatus رقمي؛ A03-S05. لا إعادة استيراد إلى إنتاج. 
اقتراح اختبار معزول: ملف header فقط، صف جديد، مكرر، عمود ناقص، خصم خارج الحدود، status غير صالح، currency/Arabic text، export→import؛ قياس النتائج الفعلية وليس flash فقط. كل النتائج NOT_TESTED. 
[الخادم](../../04-modules/controllers/admin-card-service.md) · [الواجهة](../../05-pages/admin-card-service.md).

# A03-N01 — عقد إدارة البطاقة والقسم Web/AJAX
المصدر b405dd9107583929ea280e091a945f0ced4ccba8 | UTC 2026-12-01 | ChatGPT | PARTIAL / SOURCE_ONLY. [admin-module.php L39-L49](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L39-L49) و[admin-module.php L87-L103](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L87-L103). 19 تعريفًا محليًا؛ ANY تعريف واحد لا كل methods. permission:Card مثبت للبطاقات؛ الحارس الخارجي والصلاحيات A07.
| method/local URI | handler | المدخل/المخرج |
|---|---|---|
| GET category/list | categoryList | type → view/flash |
| GET category/list/search | categoryListSearch | type/name/filterStatus/filterDate/search[value] → JSON |
| POST category/create | categoryCreate | type/name/icon → flash |
| POST category/edit/{id} | categoryEdit | id/name/icon → flash |
| POST category/sort | categorySort | sort array → no explicit body |
| GET category/status-change | categoryStatusChange | id/status → flash |
| DELETE category/delete/{id} | categoryDelete | id → flash |
| GET card/list | list | category_id → view |
| GET card/list/search | search | category_id/name/filterStatus/filterDate/search[value] → JSON |
| ANY card/store | store | GET view/POST form → flash |
| ANY card/edit/{id} | edit | GET view/POST form+id → flash |
| ANY card/seo/{id} | seo | GET view/POST meta fields → flash |
| POST card/sort | sort | sort array → no explicit body |
| GET card/status-change | statusChange | id/status → flash |
| DELETE card/delete/{id} | delete | id → flash |
| POST card/multiple-delete | multipleDelete | strIds → JSON success/error + flash |
| GET card/trending/{id} | trending | id → flash |
| POST card/multiple-trending | multipleTrending | strIds → JSON success/error + flash |
| POST card/multiple/status-change | multipleStatusChange | strIds → JSON success/error + flash |
GET المغير للحالة يحتاج مراجعة دلالات HTTP وحراس CSRF دفاعيًا، ANY ينفذ GET/POST فقط في المتحكم. لا تعميم على API المحمول. [الحقول والأثر](../../04-modules/controllers/admin-card-category.md) · [الواجهة](../../05-pages/admin-card-catalog.md). لا اختبار HTTP أو JSON فعلي.

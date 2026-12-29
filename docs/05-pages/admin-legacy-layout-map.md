# A08-N09e1 — قوالب إدارة قديمة وشريط العرض التجريبي
2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | owner A08 | PARTIAL / STATIC_ONLY. النطاق ثلاثة VIEW من N09e. لا إضافة PAGE مستقلة دون إثبات producer. لا تعديل التطبيق.

## تحرير رابط مخصص
- [القالب L1–144](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L1) يرث admin.layouts.app. tabs لكل languages؛ اختيار أول لغة أو errActive، حقلا link_text[id] وlink[id] مع old/اسم PageDetail ورابط Page مشترك، POST/CSRF ثم Save. ليس URL منفصلًا لكل لغة. لا selector label مرئي محلي سوى placeholder/aria-label. form/tab IDs تتكرر لكل لغة، وaria-labelledby للـ pane يختلف عن id الثابت. مكتبات Summernote/Flatpickr/HSFileAttach/DataTables وتهيئتها لا تطابق عناصر محلية؛ أثر runtime غير مثبت.
- [routes/admin.php L306–331](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L306) يحرس Website Management ويعلن GET editCustomLink بلا method محلي في ManageMenuController (U06 قائم)، وPOST updateCustomLink بوسيط pageId فقط. القالب L48 يمرر pageId وlanguage id إلى route، لكن لا يرسل input باسم language_id. [ManageMenuController L114–158](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/ManageMenuController.php#L114) يتطلب language_id، ثم link_text.* وlink.* required/max100، يعيد back/withErrors/old، ويكتب pages.custom_link للثيم الحالي وpage_details.name للغة المحددة. القيمة المفقودة لا يعوضها وجود وسيط زائد في إنشاء الرابط؛ حل query/route عبر اختبار محلي. لا ادعاء فشل حي.
- [manage-menu L65–74/L311–351/L461–469](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-menu.blade.php#L65) يستخدم modal بديلًا مثبتًا وlanguage_id hidden وgetCustomLinkData؛ لا تعميم عيب القالب المستقل على المسار الفعلي. عدم تطابق URL validation في add/update والحفظ المشترك موثقان مسبقًا في [عقود الإدارة](../04-modules/controllers/admin-support-website-contracts.md) و[خريطة الموقع](admin-support-website-map.md). U109 يخص فقط عقد القالب والـDOM، لا إعادة تسجيل مخاطر العقد السابقة.

## إدارة الثيم (قالب غير مثبت الإتاحة)
- [manage-theme L1–106](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L1) يرث layout؛ allThemes بطاقات col-md-3، اسم ucfirst، زر إعداد صفحات admin.page.index(theme)، صورة ثابتة assets/theme.png لكل بطاقة، basicControl.theme يحدد Selected disabled، زر Select As Active يفتح modal ثم POST مع @method('put') وCSRF، JS ينقل data-route إلى form. modal aria-labelledby لا يطابق ID العنوان. المنتج allThemes وroute admin.activate.themeUpdate غير محسومين في routes/admin.php المقروء؛ لا افتراض انعدامهما بكل التسجيل الديناميكي. route page.index مثبت L308 تحت Website Management.
- [TempleteController L12–32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/TempleteController.php#L12) و[admin.php L438–439](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L438) يثبتان المسار المختلف admin.templete.home/template.select الذي يتحقق من config themes ويكتب basic control ويمسح session theme؛ سبق توثيقه [هنا](admin-tail-settings-map.md)، U24 قائم. لا مساواة ثيم المتجر بمظهر لوحة الإدارة session themeMode. U06 توسعة render/route unresolved؛ لا PAGE أو SETTING جديد من قالب قديم فقط.

## شريط الإعلان التجريبي المشترك
- [announcement_bar L1–29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/announcement_bar.blade.php#L1) يختبر config('demo.IS_DEMO')، يعرض صورة خلفية ونصًا ديناميكيًا مع site_title ورابط شراء من requirements.item_url ونافذة جديدة وزر إغلاق أيقونة. JS يزيل dashboard_announcement_bar والخلفية وbody.demo، لا يزيل DOM أو يحفظ حالة الإغلاق صراحة؛ قد يتغير العرض بالـCSS، لا حكم بصري. [layout app L96–104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/app.blade.php#L96) يستخدم env('IS_DEMO') لصف body ويضمّن الشريط قبل header. مصدران محتملان لحالة demo؛ لا قراءة قيم بيئة أو اتصال vendor أو تعديل رابط؛ يلزم A09/A13 لحسم config/cache precedence، ولا يُنسب انتقال بيانات لمجرد وجود href. U110.

## جرد عناصر UI المصدرية

### edit-custom-link.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| heading | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L18) | عنوان تحرير الرابط |
| breadcrumb | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L8) | مسار تنقل؛ روابط void |
| language-tabs | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L25) | tabs لكل لغة مع errActive |
| language-tab-id | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L29) | id ثابت متكرر |
| language-pane | [L43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L43) | pane للغة النشطة |
| form | [L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L48) | POST route pageId مع وسيط لغة زائد |
| csrf | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L51) | CSRF |
| link-text | [L57](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L57) | link_text[id] old أو name |
| link-text-error | [L62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L62) | validation |
| link-url | [L67](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L67) | link[id] old أو page.custom_link |
| link-url-error | [L72](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L72) | validation |
| save | [L78](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L78) | Save changes |
| library-css | [L93](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L93) | Summernote/Flatpickr/TomSelect CSS |
| library-js | [L100](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L100) | Summernote/Flatpickr/HSFileAttach/DataTables |
| file-init | [L112](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L112) | HSFileAttach بلا حقل مطابق محلي |
| date-init | [L113](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L113) | Flatpickr بلا حقل مطابق محلي |
| table-init | [L115](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L115) | DataTables بلا جدول محلي |
| delete-init | [L126](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L126) | deleteBtn/setRoute بلا عناصر محلية |
| editor-init | [L131](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/edit-custom-link.blade.php#L131) | Summernote بلا محرر محلي |

### manage-theme.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| breadcrumb | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L8) | Dashboard/Frontend Management/Manage Theme |
| heading | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L17) | عنوان الثيم |
| theme-grid | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L27) | allThemes col-md-3 |
| theme-name | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L31) | ucfirst(theme) |
| page-settings | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L32) | admin.page.index(theme) |
| theme-preview | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L35) | صورة assets/theme.png مشتركة |
| selected | [L38](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L38) | basicControl.theme؛ زر disabled |
| activate | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L46) | زر تفعيل وdata-route |
| modal | [L67](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L67) | نافذة تأكيد؛ aria-labelledby غير مطابق |
| modal-title | [L71](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L71) | Confirmation |
| modal-dismiss | [L72](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L72) | إغلاق |
| modal-message | [L75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L75) | طلب التأكيد |
| activation-form | [L77](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L77) | POST + PUT spoof + CSRF |
| cancel | [L81](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L81) | Close |
| confirm | [L82](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L82) | Confirm |
| activate-handler | [L100](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/frontend_management/manage-theme.blade.php#L100) | نسخ data-route إلى action |

### announcement_bar.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| demo-guard | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/announcement_bar.blade.php#L1) | config demo.IS_DEMO |
| background | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/announcement_bar.blade.php#L3) | announcement_bar.png |
| notice | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/announcement_bar.blade.php#L8) | ترجمة مفتاح ديناميكي بعنوان الموقع |
| purchase-link | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/announcement_bar.blade.php#L10) | requirements.item_url / target blank |
| close | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/announcement_bar.blade.php#L14) | زر X دون اسم وصول محلي |
| dismiss-handler | [L21](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/announcement_bar.blade.php#L21) | إزالة class والخلفية وbody.demo دون إزالة DOM |

## التغطية والاختبار
41 UI-ELEMENT أولية مرتبطة بالـ VIEW، ثلاثة VIEW PARTIAL؛ القالبان المستقلان BLOCKED_RENDER، الشريط VISUAL_NOT_TESTED. مصفوفة مخططة لكل قالب بعد حسم producer: default/dark × ar/en × 360/768/1440؛ للشريط نفس 12 تركيبة كمكون مشترك لا صفحة جديدة. اختبر language tabs/old/error والـkeyboard/RTL، غياب البيانات/route، تباين/صورة/التمرير، إعداد demo on/off والإغلاق مع config mock فقط. TEST:admin-legacy-layout-render-contract PENDING. لا PHP/DB/HTTP/browser/تغيير إعداد أو فتح رابط شراء. المستهلكون الديناميكيون والإعدادات/DDL غير مكتملة؛ لا إغلاق A08.

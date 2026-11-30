# اعتماديات دورة الأكواد: RTL والأصول والمكونات والإعدادات

ID: T3-CARDS-STOCK-02-DEPS | owner_task: T3 | baseline_sha: d166a513988abce8b705de057665f63a3fe04e70 | run: T3-20261130T014410Z-assets | last_verified_utc: 2026-11-30T01:48:12.249Z | evidence_type: SOURCE | status: PARTIAL | related_ids: T3-CARDS-STOCK-02, T3-C-CODE-BULK, T3-SET-CODE-DATETIME, T3-SET-CODE-PREFIX, T3-F007..013.
تكملة لا تكرار لـ[دورة الأكواد](../../05-pages/admin-card-code-lifecycle.md). النطاق المقروء يثبت عقود CSS/JS والحقول ذات العلاقة، لا كامل محتوى الطرف الثالث أو جميع مستهلكي CSS. NOT TESTED. لا عرض لأي قيم أكواد أو بيانات حية.

## T3-ASSET-CODE-SAMPLE — مطابقة CSV
- [assets/code.csv:1-3](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/assets/code.csv#L1-L3) blob 2460e9f81c2720e901d7cf58e2a052c3990b1774. قياس عبر split للأسطر غير الفارغة والفاصلة لهذا النموذج: عنوان code,status، صفا مثال، عمودان بكل صف، الحالة رقمية من المجال 0/1؛ لا نقل لقيم الأكواد.
- Sample.php:10–17 يقرأ assets/code.csv؛ Controller:174–181 يطلق التنزيل code-sample.csv. CodeImport:23–41 يتخطى العنوان ويقرأ العمودين بموقعيهما؛ CodeExport:25–43 يصدّر ثلاثة أعمدة Code,Status,Created At ويحوّل الحالة إلى Active/In-active. الاختلاف في عدد الأعمدة ونوع الحالة مؤكد. قبول إعادة الاستيراد من ملف مصدّر ليس مثبتًا؛ اختبار DB معزول مطلوب من T2/T4؛ T3-F007 محدث بدليل النموذج وليس مشكلة مكررة. مثال اصطناعي: header code,status وسطر بمعرّف وهمي وحالة 1. لا اتصال فعلي.

## T3-C-ADMIN-FILTER-JS
[assets/admin/js/main.js:1-34](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/assets/admin/js/main.js#L1-L34) blob d3de0b3e8349de9ea36a8afb9449944d7aff7ae0؛ 40 مقطعًا بحسب split newline (يشمل الأسطر الفارغة النهائية). ملف JavaScript محلي يحمل في [resources/views/admin/layouts/app.blade.php:119-137](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/layouts/app.blade.php#L119-L137) بعد theme.min.js.
| الحدث/المدخل | التنفيذ والمخرج | أثر التغيير |
|---|---|---|
| DOMContentLoaded، #filter_close_btn click، L2–12 | يتحقق من وجود الزر؛ أول .dropdown-menu.show يفقد show فقط | لا يستدعي Bootstrap hide ولا يقيّد القائمة بالزر؛ تحقق من aria-expanded وإغلاق القائمة الصحيحة عند أكثر من قائمة |
| DOMContentLoaded، #clear_filter click، L14–22 | يتحقق من الزر ثم #filter_form.reset() دون فحص النموذج | لا يعيد تحميل DataTables ولا يستدعي TomSelect/Flatpickr صراحة؛ لا ضمان توافق الحالة المرئية مع قيم النموذج |
| DOMContentLoaded، #flatpickr_filter_date_range click، L24–34 | يتحقق من الزر والحقل ثم value="" | لا Flatpickr.clear ولا إعادة طلب ظاهرة؛ تحقق من الحالة الداخلية للنطاق |
مستهلك مباشر مثبت: [resources/views/admin/card/code/index.blade.php:176-270](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L176-L270)؛ layout يحمل main.js عالميًا. عقد apply منفصل index:444–452 يعيد تحميل search باستخدام قيم الفلتر. جميع المستهلكين الآخرين يحتاجون مطابقة source-wide؛ لا نفترض أن البحث على default branch يطابق baseline.
- [resources/views/admin/card/code/index.blade.php:274-309](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L274-L309) يثبت أن checkbox الرئيسي id=datatableCheckAll، name=check-all، وليس id=check-all. مع index:455–468، handler .row-tic يحدث #check-all بينما selector العام يغير جميع checkbox بالوثيقة. اختلاف selector مثبت في القالب؛ plugin قد يعالج التحديد بصورة مستقلة، لذا الخلل المرئي غير مثبت.
- index:168–170 يحتوي صفتَي id على زر Filter؛ status filter:209 يحدد target-column-index=4 بينما تعريف الجدول 4 أعمدة (0–3) عند 419–424؛ التطبيق الفعلي يستخدم AJAX filterStatus، لذلك أثر metadata يحتاج تحققًا ولا يفترض فشلًا.
- theme.min.js blob 0fead9cf0d06ba6ce687c1d1fff38a493313d347؛ فحص نص الملف (64972 حرفًا، لا bytes) أثبت HSDatatables، ولم يجد HSFileAttach أو js-file-attach أو textTarget أو allowTypes. عدم التطابق النصي لا يثبت عدم توفر plugin في كل أصول المشروع. انظر layout:119–137، export-import-modal:57–63؛ اسم الملف يظهر بواسطة JS محلي index:371–378 مستقلًا عن plugin. صور browse default/dark مثبتة: assets/admin/img/oc-browse.svg (8f7d3cf69ab4b3a9d21b2a2e51af6d59e02f1759)، oc-browse-light.svg (82c4ce6a89b6d1b2d2ccd01c83ebf45a1485533b)، كل منهما SVG 263×337، اختلاف ألوان stroke. لا فحص بصري. بقية ملفات plugin والتراخيص والإصدارات لا تزال خارج هذه الدفعة.

## T3-C-DELETE-MODAL — خريطة واجهة التأكيد المشتركة
[resources/views/admin/delete-modal.blade.php:1-200](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/delete-modal.blade.php#L1-L200) blob b52171ed061b6a369a8c01cb8e7cbecc7e855fe6 / 9396 bytes حسب resources.csv؛ ثبتت البنية في المصدر (1–170 في الدفعة السابقة، 171–200 الآن). لا props صريحة، نماذج action فارغة تعتمد caller JS أو href. كل نافذة توفر close/cancel/confirm، CSRF، static backdrop؛ تفاصيل:
| ID / أسطر | عنصر التنفيذ | عقد وتبعية |
|---|---|---|
| #delete 1–22 | .deleteModalRoute POST spoof DELETE | العنوان والنص IDs deleteModalHeader/deleteModalBody؛ caller يعين action |
| #MultipleDelete 24–46 | .delete-multiple POST | في index:156–160,470–489 يمنع submit، يجمع strIds، AJAX ثم reload |
| #MultipleStatusChange 50–72 | .change-multiple POST | index:151–155,491–510، strIds وتبديل الحالة ثم reload |
| #MultipleTrendingChange 76–98 | .trending-multiple POST | غير مستدعى ضمن إجراءات الأكواد المثبتة؛ caller آخر مطلوب |
| #MultipleOfferChange 102–124 | .offer-multiple POST | نفس العقد، caller غير محصور |
| #MultipleRateUpdate 128–150 | .rate-multiple POST | body #currencyRate؛ caller غير محصور |
| #trending 153–174 | .trendingModalRoute GET | caller يعين الرابط؛ CSRF موجود بالنموذج |
| #multipleTrendingChange 176–200 | .trending-multiple POST spoof PUT | ID مختلف عن MultipleTrendingChange، selector button مشترك؛ تحقق من المستهلكين قبل تغييرهما |
المكون يحتوي تكرار id=userStatusMultipleModalLabel (56,82,108)، وaria-labelledby لا يشير دومًا إلى عنوان فريد. تأثير الوصولية محتمل؛ اختبار focus وscreen reader. لا حذف أو تعديل للمكونات. المسارات أو صلاحيات الحالات الأخرى ليست مثبتة بمجرد وجود modal.
Forward: index→delete-modal→Bootstrap modal/CSRF→index click handler→CardServiceCodeController. Reverse المثبت index:347; البقية unresolved. تغيير ID أو class أو method يجب أن يسبقه فحص كل caller؛ اختبار synthetic دون إرسال طلب حي. التوثيق للقالب PARTIAL.

## T3-C-LOCALE-CSS — أثر اللغة والمقاسات
[assets/global/css/localization.css:1-242](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/assets/global/css/localization.css#L1-L242) blob ac123095c51edc20a8b302d3e3abfc66c44dca1a؛ 243 مقطعًا عند split newline بما فيه النهائي. يحمل عبر layouts/locale-styles:1؛ admin/layouts/app:2,93؛ قاعدة lang=ar للخط وdir=rtl للاتجاه مستقلتان.
| نطاق | قواعد مؤكدة وأثرها |
|---|---|
| 1–19 | Noto Sans Arabic regular 400–500 / bold 600–900، unicode-range عربي وfont-display swap؛ html:lang(ar) يشمل العناوين والأزرار والحقول. لا فحص ملفات الخط الثنائية. |
| 21–32 | LTR وعزل bidi للبريد/الهاتف/URL/number/password/username/OTP/pre، placeholder RTL. passcode[] وreadonly passcode هما type=text فلا يطابقان عزل الأكواد صراحة؛ اختبر الأكواد المختلطة دون بيانات حقيقية. |
| 34–82 | محاذاة القوائم وpopover وtext-start/end، margins auto وfloat، offcanvas، breadcrumb وdropdown popper، قلب أسهم pagination/carousel؛ تأثير مباشر في فلتر وجدول الأكواد عبر dropdown/table pagination. |
| 84–118 | sidebar للعميل؛ admin-locale navbar يمين/mini mode، select indicator يسار، checkbox يمين، input-group merge، إغلاق modal، overflow-x للجدول؛ أثر مباشر على modals وcheckbox وsearch وfilter. |
| 119–161 | admin sidebar width متغير 16.25/5.75/0rem عند ≥1200px، offsets main/footer/header؛ زر sidebar عند ≤1199.98؛ header compact ≤575.98. |
| 163–221 | dashboard-locale profile/search/header/mobile theme panel؛ ليس جزءًا من شاشة الإدارة؛ مستهلكون فعليون غير محصورين هنا. |
| 223–242 | localized-document wrapping/lists/media/pre؛ لا دليل أن صفحة الأكواد تطبق هذا class. |
اختبارات مصفوفة الأثر: admin RTL/LTR، theme dark/default، 375/768/1200px؛ محاذاة modal close وcheckbox/الجدول والفلتر وتحديد النص المختلط، filename الطويل والأيقونات. NOT TESTED. تغيير CSS العالمي يؤثر المستهلكين خارج الوحدة؛ لا يعتبر جردًا كاملًا.

## إعدادات date_time_format وadmin_prefix — UI/DB/cache
المصدر [resources/views/admin/control_panel/basic_control.blade.php:189-217](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/control_panel/basic_control.blade.php#L189-L217) و[resources/views/admin/control_panel/basic_control.blade.php:59-62](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/control_panel/basic_control.blade.php#L59-L62)، blob 650a9934914172df5dbaeff0195ce35e96474c85. القالب 695 مقطعًا بحسب split، الدراسة هنا لحقلي الوحدة فقط (PARTIAL).
| ID | المدخل / validation / default | handler وتخزين وتبعيات |
|---|---|---|
| T3-SET-CODE-DATETIME | select name=date_format، dateFormatLabel؛ 9 خيارات من config/dateformat.php:16–26؛ value مترجمة __($value)، المعروض date($value,time())؛ old('time_zone',date_time_format) بدل old('date_format')؛ validation required|string، لا حصر config بالقائمة في validator. DB default غير متحقق. | POST admin.basic.control.update CSRF؛ BasicControlController:40,59، basic_controls.date_time_format. helpers:391–397 date($format,strtotime($date)) مع fallback للإعداد؛ consumer CodeExport:23,32 وController search:101 وindex:112. صيغة فلتر flatpickr d/m/Y ثابتة مستقلة. |
| T3-SET-CODE-PREFIX | text admin_prefix، adminPrefixLabel، old/current، required|string|min:3|max:100 (controller:44)، fallback admin في routes/admin.php:75 وmodule/admin-module.php:21. | نفس POST، controller:64 يكتب basic_controls.admin_prefix، يؤثر جميع روابط الإدارة وتسجيل الدخول؛ قد يجعل الروابط القديمة غير صالحة، يختبر route cache وإعادة تسجيل الدخول محليًا دون تغيير حي. |
- [routes/admin.php:102-112](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/admin.php#L102-L112) auth:admin وdemo؛ L148–153 permission:Control Panel، GET basic-control/POST basic-control-update. العرض [app/Http/Controllers/Admin/BasicControlController.php:23-29](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/BasicControlController.php#L23-L29) يمرر basicControl وtimeZones وdateFormat.
- [app/Helpers/helpers.php:152-174](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Helpers/helpers.php#L152-L174) يضع themeMode=auto إذا session فارغة، يقرأ ConfigureSetting من cache، ثم BasicControl::firstOrCreate إذا الجدول موجود وcache miss، Cache::put دون TTL صريح؛ catch صامت. [app/Models/BasicControl.php:22-28](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Models/BasicControl.php#L22-L28) saved event يزيل ConfigureSetting. [app/Http/Controllers/Admin/BasicControlController.php:31-83](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/BasicControlController.php#L31-L83) updateOrCreate بحسب id الحالي؛ يحدّث مجموعة إعدادات في نفس الطلب، يستدعي BasicService::setEnv لأسماء APP_TIMEZONE وAPP_DEBUG، flash success، Artisan optimize:clear ثم back؛ catch back error. لا تشغيل هذه الآثار. لا دليل على transaction أو rollback في هذه الدالة. لا ادعاء معرفة DB default أو ملف .env. لا تعدل الإعدادات الحية.
- T3-SET-CODE-THEME: routes/admin.php:77–80 يستقبل themeType optional default 'true' ويخزنه session themeMode ويرجع القيمة؛ layout يستعمل HSThemeAppearance عند تبديل المظهر. التحقق من حراسة المسار والخيارات/precedence الأخرى مطلوب T4؛ لا اختبار حي.
- T3-SET-CODE-RTL: layout:2 session rtl يعلو locale ar fallback، font يعتمد lang، CSS يعتمد dir. مصدر كتابة session واللغة وإعدادات الترجمة خارج هذه الدفعة.
- اقتراح اختبار date_format بعد خطأ validation في حقل آخر: قيمة old ينبغي أن تكون اختيار المستخدم لا time_zone؛ اختبر حفظ prefix/route generation والكاش على fixture محلي.

## نقطة استئناف
تم التحقق من CSV sample وmain.js وlocalization.css وصور الرفع والحقول ذات العلاقة. تبقى جميع reverse consumers لـdelete-modal وmain.js وlocale CSS، مصدر تهيئة file-attach في بقية الأصول، ربط writer للغة/RTL، الاختبار البصري، وDB defaults. لا تسليم HANDED_OFF بعد. انتقل في الدفعة التالية إلى حصر المستهلكين على baseline، لا تعيد قراءة الأجزاء المثبتة. إذا تعذر حصر شامل، احفظ الفجوة وانتقل لنطاق CARDS-CATALOG المستقل.

## استكمال T3-20261130T034521Z-reverse
عُثر على ملف plugin الأصلي ومراجع تهيئته، وحُصر المستهلكون الحرفيون ووثق كاتب اللغة وDDL الحقول. المرجع [مصفوفة التأثير](card-code-reverse-impact.md). فقرة نقطة الاستئناف السابقة سجل تاريخي؛ نقطة الاستئناف الحية في checkpoint.

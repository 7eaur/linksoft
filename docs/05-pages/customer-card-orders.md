# طلبات البطاقات لدى العميل — Daybreak وNightfall
A02-N02 | المصدر b405dd9107583929ea280e091a945f0ced4ccba8 | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
[Daybreak](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/user/daybreak/order/card/index.blade.php) blob 7ad20ede5742ac48f62749da2c8cbce866675bea؛ [Nightfall](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/user/nightfall/order/card/index.blade.php) blob 326ac23ae665ee165637eaefc8c9ce6fe5662c37. كلاهما extends template().layouts.user. [الرحلة والخادم](../07-scenarios/business/card-stock-delivery.md).
- [User/OrderController::cardOrder L56–94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/OrderController.php#L56-L94): يعرض الطلبات المدفوعة من نوع بطاقة، own scope، type/status/search، pagination من basicControl. حدود البحث والملكية موثقة D06؛ لا تكرر سجل الخطر.
- [template/getTheme/getDash L23–51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L23-L51): المسارات user.* تجبر theme dark ولو كان المتجر Light؛ getDash يقرأ users.active_dashboard أو nightfall. لذلك عدم وجود مجلد light/user ليس نقصًا تلقائيًا. [HomeController::changeDashboard L316–332](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/HomeController.php#L316-L332): يقبل daybreak/nightfall فقط ويحفظ للمستخدم ثم JSON. المصدر يثبت اختيارًا مستقلًا لتخطيط الحساب، لا نجاح الواجهة الحية.
| الوظيفة | البيانات والتفاعل | Daybreak / Nightfall lines |
|---|---|---|
| التنقل والفلاتر | Daybreak تبويبات all/wait-sending/complete/refund؛ Nightfall breadcrumb وبدون نفس التبويبات في هذا القالب، قد توجد في nav المشتركة | 9–37 / 5–24 |
| البحث | GET user.cardOrder، search، hidden type=all؛ يعيد البحث إلى كل الحالات | 31–36 / 18–23 |
| رأس الطلب | utr، dateTime(created_at)، amount بواسطة currencyPosition؛ status=3 انتظار و1 مكتمل و2 مسترد | 41–64 / 28–51 |
| تفاصيل الخدمة | الاسم snapshot detail.name؛ card الحالي والصورة والرابط والتقييم الموجود، سعر الوحدة price-discount وqty؛ زر See Codes | 66–105 / 54–94 |
| الفراغ والتنقل | include empty، pagination preserves query عبر appends | 110–116 / 99–105 |
| نافذة الأكواد | data-codes من snapshot، qty، stock_short؛ modal يعرض حقولًا بعدد qty، الموجود password، الناقص placeholder؛ close | 119–145,166–204 / 107–134,139–177 |
| إظهار ونسخ | visibleBtn يبدل type، copyFunction يستخدم select/execCommand وإشعار Notiflix؛ لا تغيير DB أو تسليم جديد من النافذة | 207–225 / 180–198 |

### التصميم والتخصيص والتبعيات
الأغلفة تستعمل getDash لاختيار style/script/topbar/sidebar بحسب التخطيط؛ ملفات style للتخطيطين لها blob متطابق في النسخة الحالية، scripts مختلفة. المرجع [root views](../06-components/frontend/root-views-batch-01.md). Daybreak يضيف CSS محليًا L147–161 لـpassword-box وvisibleBtn وform-control بقيم اتجاهية ثابتة؛ تقييم override في RTL يحتاج computed styles. localization.css المشترك يطبق Noto Sans Arabic ويضع password/email/number وغيرها في LTR، ويعالج sidebar/محاذاة واتجاه بعض الأسهم؛ الحقل عند إظهاره type=text لا يحمل dir صريحًا في هذا المقطع. لا حكم بصري قبل تشغيل المتصفح.
- القالبان يستخدمان نفس المنطق المكرر لنافذة الأكواد؛ يجب مراجعة كليهما وأيضًا واجهة الإدارة وAPI عند تغيير card_codes/qty/stock_short. لا دمج أو refactor في التحليل.
- A02-UI02: نصوص النقص والانتظار والنسخ في JS حرفية بالإنجليزية، مع أن Wait Sending موجود في ar.json. pagination يحتوي (current) حرفيًا؛ يرتبط بالمكون المشترك. 
- A02-UI05: اعتماد عرض المنتج على detailable الحالي مع وجود snapshot للاسم والسعر؛ إذا غابت الخدمة، لا يظهر fallback متكامل قبل استدعاء imagePath. تحتاج اختبار طلب قديم محذوف الخدمة وعدم إخفاء بيانات تاريخية. 
- A02-UI06: اختلاف وصول فلاتر الحالة بين القالبين يحتاج التحقق من التنقل المشترك؛ لا تصنف Nightfall عاجزًا قبل فحص sidebar. فحص المؤشرات البصرية/تفاعل لوحة المفاتيح/اتجاه الأكواد/النسخ ومودال النقص عبر العربية والإنجليزية و360/768/1440 NOT TESTED.

## A02-N03 — حسم نطاق A02-UI06
[Nightfall sidebar L66–98](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/nightfall/sidebar.blade.php#L66-L98) يوفر روابط all/wait-sending/complete/refund إلى user.cardOrder مع active state. إذن الفلاتر موجودة مصدريًا في التخطيطين لكن في مكان مختلف؛ لا عيب وظيفي مؤكد من غياب التبويبات في index. A02-UI06 يظل اختبار تكافؤ رحلة وتنقل الهاتف، لا فقد وظيفة مثبت.

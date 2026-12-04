# A08-N09e2 — رأس الإدارة ومكونات لوحة المعلومات
2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | owner A08 | PARTIAL / STATIC_ONLY. تكملة [خريطة الإدارة](admin-route-view-map.md) و[القوالب القديمة](admin-legacy-layout-map.md). ستة VIEW مشتركة وليست ست PAGE مستقلة. لا تعديل التطبيق.

## المنتج والبوابات
[dashboard-alternative L58–80/L220](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/dashboard-alternative.blade.php#L58) يستدعي recentTran وrecord وmodule-performance وorder-figure تحت adminAccessRoute('Dashboard')، وbrowserHistory ضمن User Management. [DashboardController L25–30](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/DashboardController.php#L25) يمرر statistics.schedule من dayList، وبيانات أحدث المستخدمين وإعداد Firebase. [routes/admin.php L112–124](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L112) يعلن JSON GET تحت auth:admin/demo؛ التفويض الإضافي المحلي غير ظاهر (S01/D06 قائم، لا إثبات تجاوز). Header يُضمن في admin.layouts.app L104؛ locale-switch مشترك. لا إعادة تحليل التعريفات السابقة.

## رأس الإدارة
[header L1–317](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L1): شعار/mini لكل مظهر يستخدم admin_logo_driver/admin_logo أوليًا حتى dark، وتحديث theme logo في layout app L171–182؛ اختبار init/toggle/refresh. البحث desktop/mobile HSFormSearch مع result container؛ المنتج الفعلي غير محسوم (مسار main.js الذي جُرّب لم يُرجع الملف؛ لا استنتاج غياب JS). locale-switch، رابط المتجر، إعدادات تخفى دون sm، القائمة الشخصية وPOST logout/CSRF. اسم وبريد الإدارة في account panel تحت auth()->check() بينما avatar يستخدم guard admin مباشرة؛ سياق auth:admin من الغلاف، لا إثبات null runtime. زرّ أيقونة يحتاج اختبار اسم الوصول واتجاه RTL واللوحة المفاتيح.
- L123–193: bell تحت basicControl.in_app_notification، نقطة عند items>0؛ Vue list يقرأ description.image/name/text/link وformatted_date، empty images للمظهرين. checkbox id متكرر بلا binding محدد، link مباشر L170، لا استدعاء readAt المحلي L275–288 في صف القائمة. L258–315: Vue mount غير مشروط بعلم الإشعارات في الكود، GET show وPusher subscribe، events add/refresh، readAll GET يمسح items محليًا عند نجاح Axios؛ لا catch محلي. أسماء env فقط. [routes/admin.php L279–282](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L279) showByAdmin/readAllByAdmin/readAt. S34/S37 وقراءة/مسح وتفويض قائمة؛ لا اتصال Pusher أو أسرار أو بيانات حية. U111.

## سجل المتصفحات
[browserHistory](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L1): ثلاث بطاقات col-lg-4، doughnut cutout70% مع palette ثابتة، badge On track ثابتة لا نتيجة تقييم. GET chartLoginHistory؛ [Controller L220–240](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/DashboardController.php#L220) يجمع user_logins خلال 30 يومًا حسب browser/os/get_device ويرجع loginPerformance وkeys/values؛ render لكل رسم. ثلاث بطاقات تشترك id=loginHistory (L2/35/68)، Notiflix block/remove باستهداف واحد، catch فارغ؛ أثر plugin الفعلي غير محسوم. لا بيانات شخصية في التقرير. U112/U113.

## أداء الوحدات
[module-performance](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L1): 3 أعمدة، Today أزرق/Yesterday رمادي، HSChartJS line، topup/card totals عدد طلبات مدفوعة كل الفترات، addFund total مبلغ base مع currencySymbol وتنسيق toFixed(2)؛ series لكل منها hours/counts اليوم/أمس. [Controller L242–268/L304–342](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/DashboardController.php#L242): deposits status1 exclude payment_method_id=-1؛ فواصل ساعتين من updated_at، $end غير مستهلك وفق F15 السابق. الخيارات prefix "$" وpostfix "k" في ticks للرسوم الثلاثة رغم counts، تفسير المكتبة غير مختبر؛ لا إثبات مبلغ خاطئ. catch فارغة وremove عند النجاح. F15 توسعة عرض الوحدات وU113.

## حركة الطلبات
[order-figure](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L1): ApexCharts line ارتفاع350، data labels enabled، zoom/toolbar off، ألوان ثابتة، title/month/count مترجمة، أسماء Top Up/Card literal، الشهر Carbon locale، title/legend بحسب session rtl. [Controller L270–302](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/DashboardController.php#L270) orders payment_status=1 للسنة الحالية، topUp/card 12 شهرًا بما فيها الأصفار. L75–76 محور y ثابت min5 max40، احتمال اقتطاع أو إخفاء قيم صحيحة خارج النطاق، اختبار zero/>40، U114. catch console only ولا remove في الفشل.

## المعاملات الشهرية
[recentTran](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L1): هذا/الشهر السابق keyDataset 0/1، totalTransaction إلى deposit_amount، dailyTransaction إلى الرسم. [Controller L33–58/L74–83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/DashboardController.php#L33) يجمع amount_in_base حسب DATE مع whereMonth دون year، keyDataset غير مطابق لا filter month محلي، dayList للشهر الحالي حتى عند طلب السابق، labels Day NN؛ F15 قائم، لا اعتماد تقارير. الرسم يهيئ مجموعتي بيانات، مصفوفة كل شهر تحوي series واحدة (L156–170/L178–183)؛ dataset الثانية undefined، لا إثبات فشل الرسم. AJAX async:false L152 قد يحجب الواجهة، لا error callback؛ U113/U114. ملاحظة خيارات ticks min/max0/100 لا تعني سلوك المكتبة مثبت.

## بطاقات السجل
[record](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L1): أربعة cards مع sparkline، نسبة followup وقيمة from، روابط users/ticket/transaction وvoid للطلبات. [Controller L108–217](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/DashboardController.php#L108) المستخدمون totalUsers؛ pending tickets في UI مع سلسلة إنشاء tickets ونسبة نشاط مختلفة عن pending؛ orders totalOrder من Order.payment() مع سلسلة هذا الشهر؛ transactions count وmonth/year filter. فصل total vs monthly vs count vs money وفق F15؛ عدم مساواة paid بتنفيذ الطلب. 4 GET، catch فارغة وremove فقط في النجاح. لا إعادة تسجيل F15؛ U113.

### layouts/header.blade.php
| UI | الدليل | العقد |
|---|---|---|
| brand | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L5) | dashboard link |
| logo-default | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L6) | admin logo default |
| logo-dark | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L10) | admin logo dark؛ نفس المصدر أوليًا |
| mini-default | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L14) | mini default |
| mini-dark | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L18) | mini dark |
| sidebar-toggle | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L25) | collapse/expand |
| desktop-search | [L43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L43) | search input HSFormSearch |
| clear-search | [L52](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L52) | clear icon |
| mobile-search-toggle | [L58](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L58) | mobile toggle |
| search-menu | [L72](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L72) | dropdown |
| mobile-search | [L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L83) | mobile input |
| mobile-clear | [L86](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L86) | clear icon |
| result-heading | [L92](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L92) | Result |
| result-container | [L96](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L96) | dynamic content |
| locale-switch | [L110](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L110) | shared component |
| public-site | [L112](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L112) | page route |
| settings | [L117](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L117) | hidden under sm |
| notification-guard | [L123](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L123) | in_app_notification |
| notification-toggle | [L126](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L126) | bell |
| notification-dot | [L130](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L130) | items.length |
| notification-title | [L138](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L138) | Notifications |
| notification-list | [L143](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L143) | Vue v-for |
| notification-checkbox | [L149](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L149) | repeated id |
| notification-avatar | [L156](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L156) | description.image |
| notification-name | [L164](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L164) | description.name |
| notification-text | [L165](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L165) | description.text |
| notification-date | [L166](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L166) | formatted_date |
| notification-link | [L170](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L170) | direct href |
| notification-empty | [L173](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L173) | default/dark illustrations |
| clear-all | [L185](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L185) | readAll |
| account-toggle | [L198](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L198) | admin avatar |
| account-status | [L205](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L205) | green indicator |
| account-details | [L220](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L220) | auth check/name/email |
| profile | [L233](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L233) | profile route |
| logout | [L238](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L238) | POST form via onclick |
| logout-form | [L242](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L242) | CSRF |
| vue-mount | [L258](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L258) | getNotifications/pushNewItem |
| notification-fetch | [L268](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L268) | GET show |
| read-one-method | [L275](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L275) | local method no click binding observed |
| clear-method | [L289](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L289) | GET readAll |
| pusher-subscription | [L299](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/layouts/header.blade.php#L299) | env keys by name only; event updates |

### partials/dashboard/browserHistory.blade.php
| UI | الدليل | العقد |
|---|---|---|
| browser-card | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L2) | loginHistory duplicate ID |
| browser-title | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L6) | Browser History |
| browser-badge | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L11) | static On track |
| browser-chart | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L19) | doughnut |
| browser-period | [L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L26) | last 30 days |
| os-card | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L35) | duplicate ID |
| os-title | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L39) | Operating System |
| os-badge | [L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L44) | static On track |
| os-chart | [L52](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L52) | doughnut |
| os-period | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L61) | last 30 days |
| device-card | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L68) | duplicate ID |
| device-title | [L71](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L71) | Device |
| device-badge | [L76](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L76) | static On track |
| device-chart | [L82](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L82) | doughnut |
| device-period | [L91](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L91) | last 30 days |
| load | [L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L104) | Notiflix block |
| fetch | [L194](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L194) | GET chartLoginHistory |
| browser-series | [L208](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L208) | browserKeys/Value |
| os-series | [L214](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L214) | osKeys/Value |
| device-series | [L220](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/browserHistory.blade.php#L220) | deviceKeys/Value |

### partials/dashboard/module-performance.blade.php
| UI | الدليل | العقد |
|---|---|---|
| topup-card | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L3) | topUpOrderRecord |
| topup-title | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L5) | Total Direct Top Order |
| topup-count | [L9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L9) | totalTopUpOrderCount |
| topup-chart | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L13) | line chart |
| topup-yesterday | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L18) | gray |
| topup-today | [L21](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L21) | primary |
| card-panel | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L27) | cardOrderRecord |
| card-title | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L29) | Total Card Order |
| card-count | [L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L33) | totalCardOrderCount |
| card-chart | [L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L37) | line chart |
| card-yesterday | [L42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L42) | gray |
| card-today | [L45](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L45) | primary |
| fund-panel | [L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L50) | addFundRecord |
| fund-title | [L52](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L52) | Total Add Fund |
| fund-total | [L56](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L56) | totalAddFundCount |
| fund-chart | [L60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L60) | line chart |
| fund-yesterday | [L65](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L65) | gray |
| fund-today | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L68) | primary |
| topup-init | [L79](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L79) | HSChartJS |
| topup-axis | [L125](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L125) | $ / k for counts |
| topup-fetch | [L165](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L165) | today/yesterday hours/counts |
| card-init | [L185](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L185) | HSChartJS |
| card-axis | [L231](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L231) | $ / k for counts |
| card-fetch | [L271](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L271) | today/yesterday hours/counts |
| fund-init | [L292](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L292) | HSChartJS |
| fund-axis | [L337](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L337) | $ / k for counts |
| fund-fetch | [L378](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/module-performance.blade.php#L378) | currencySymbol + amount; series counts |

### partials/dashboard/order-figure.blade.php
| UI | الدليل | العقد |
|---|---|---|
| order-card | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L3) | orderPerformance |
| chart | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L5) | ApexCharts mount |
| loading | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L14) | block |
| topup-series | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L18) | literal Top Up |
| card-series | [L22](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L22) | literal Card |
| chart-size | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L27) | height 350 |
| zoom | [L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L37) | disabled |
| toolbar | [L40](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L40) | hidden |
| data-labels | [L45](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L45) | enabled |
| title | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L51) | translated with RTL align |
| months | [L66](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L66) | Carbon locale months |
| axis-count | [L72](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L72) | translated Count |
| axis-range | [L75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L75) | min 5 max 40 |
| legend | [L78](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L78) | RTL align |
| render | [L87](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L87) | ApexCharts |
| fetch | [L92](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L92) | GET chartOrderMovement |
| error | [L102](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/order-figure.blade.php#L102) | console only |

### partials/dashboard/recentTran.blade.php
| UI | الدليل | العقد |
|---|---|---|
| card | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L2) | RecentTransactionGraph |
| title | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L5) | Recent Transaction |
| month-tabs | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L8) | tablist |
| this-month | [L9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L9) | keyDataset 0 |
| last-month | [L15](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L15) | keyDataset 1 |
| total | [L30](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L30) | deposit_amount |
| legend | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L39) | Transaction |
| chart | [L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L48) | line chart |
| labels | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L51) | statistics.schedule keys |
| second-series | [L63](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L63) | second dataset |
| axis-ticks | [L84](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L84) | min/max 0/100 tick options |
| tooltip | [L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L109) | currency symbol |
| loading | [L135](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L135) | Notiflix |
| fetch | [L137](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L137) | GET keyDataset |
| sync | [L152](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L152) | async false |
| init | [L160](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L160) | HSChartJS |
| update | [L178](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L178) | assign dataset data |
| tab-click | [L188](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L188) | data-datasets |
| initial | [L196](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/recentTran.blade.php#L196) | month 0 |

### partials/dashboard/record.blade.php
| UI | الدليل | العقد |
|---|---|---|
| user-card | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L5) | admin.users |
| user-title | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L10) | Total Users |
| user-chart | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L19) | chartUserRecordsGraph |
| user-badge | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L25) | followup percent |
| user-period | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L28) | comparison label |
| ticket-card | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L35) | admin.ticket |
| ticket-title | [L40](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L40) | Pending Tickets |
| ticket-chart | [L49](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L49) | chartTicketRecordsGraph |
| ticket-badge | [L55](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L55) | followup percent |
| ticket-period | [L58](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L58) | comparison label |
| order-card | [L66](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L66) | void link |
| order-title | [L70](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L70) | This Month Order |
| order-chart | [L78](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L78) | chartorderRecordsGraph |
| order-badge | [L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L83) | followup percent |
| order-period | [L86](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L86) | comparison label |
| transaction-card | [L92](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L92) | admin.transaction |
| transaction-title | [L97](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L97) | This Month Transactions |
| transaction-chart | [L105](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L105) | chartTransactionRecordsGraph |
| transaction-badge | [L110](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L110) | followup percent |
| transaction-period | [L113](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L113) | comparison label |
| user-fetch | [L164](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L164) | totalUsers + monthly series |
| ticket-fetch | [L226](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L226) | pending + monthly series |
| order-fetch | [L288](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L288) | totalOrder + monthly series |
| transaction-fetch | [L351](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/partials/dashboard/record.blade.php#L351) | totalTransaction + monthly series |

## التغطية والاختبارات
6 VIEW، 148 UI-ELEMENT مصدرية؛ لا PAGE جديدة. 6 × default/dark × ar/en × 360/768/1440 =72 تركيبة مكونات مخططة VISUAL_NOT_TESTED (لا تضفها إلى مقام صفحات N05a). TEST:admin-dashboard-chart-failure-units وTEST:admin-header-notification-render-contract معلقة. أدوار admin/staff/denied منفصلة، mock empty/zero/slow/error/malformed/locale/keyboard/resize/contrast؛ لا PHP/DB/HTTP/browser/Pusher/تغيير إعداد. مصادر CSS/JS العامة والمستهلكون الديناميكيون والحقول/DDL باقية في A08/A09/A11/A12/A13. لا إغلاق A08.

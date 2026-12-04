# A08-N09f2 — رسائل النظام والتحميل والملاحة والإشعارات المشتركة
2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | A08 PARTIAL / STATIC_ONLY. تكملة [المكونات](../06-components/IMPACT-MATRIX.md) و[الأمان](../11-security/PERMISSIONS.md). 11 VIEW وليست PAGE جديدة؛ لا تعديل التطبيق.

## الرسائل
أربعة flash-message: dark/light storefront وdaybreak/nightfall؛ نفس الشروط success/error/warning وNotiflix.Notify.success/failure/warning، مع __ وJs::from للترميز، لا raw interpolation في هذه المواضع. [dark app L55–60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/app.blade.php#L55) يحمل Notiflix ثم include؛ [light app L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/layouts/app.blade.php#L34) و[dark user L40](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/user.blade.php#L40) includes (getDash للأخير). تحقق من producers وحالات تعدد الرسائل أو غياب library، زمن القراءة واللغة/RTL وscreen reader، لا ادعاء أن كل خطأ مغطى.

## التحميل
dark/light preloader: صورة game.png عبر template(true) وglobal .hidden display:none!important، listener window.load يضيف class دون حارس لعنصر null. [dark app L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/app.blade.php#L46) include معلق، [light app L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/layouts/app.blade.php#L25) فعال مصدريًا، [dark user L15–17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/user.blade.php#L15) body onload وinclude مشروط بالسياق، JS الخاص بالـdash له preloader إضافي كما في IMPACT-MATRIX. لا ضمان أداء أو إغلاق overlay إذا فشل/تأخر script؛ لا إعادة تعريف مشكلة غياب DOM السابقة. اختبر تحميل بطيء وغياب عنصر وأصل الصورة وتعارض .hidden، accessibility. alt dark generic وlight ellipsis.

## right-topbar البديل
الزائر: زر login/signup، dropdown image/welcome site title، links login/register. العميل: cart.user.fetch وuser.dashboard وcartCount GET، عند body.status يكتب cartCount، catch console. Dark L6 يستخدم themeTrue؛ Light L6 template(true)؛ dark L22 يبدأ 04 حرفيًا مقابل light 0. [dark nav L188–262](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/nav.blade.php#L188) و[light nav L191–258](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/nav.blade.php#L191) ينفذان السلة والإشعار مباشرة؛ لا include ثابت مثبت لـright-topbar في الأغلفة/nav المقروءة ولا حسم مستخدم ديناميكي. لا خلط مع U44 (nav reset). U117: افصل placeholder عن العدد الحقيقي، وحالة failure/unknown؛ تحقق producer themeTrue واسم JS إن تم الجمع، no live cart.

## pagination
Light: hasPages gate، previous/next بحسب paginator، loop elements string/array، currentPage active، disabled links void، current href # و(current) حرفية، arrows ثابتة يسار/يمين دون شرط locale محلي؛ لا دليل أن CSS لا تعكسها. A02-UI02 قائم؛ تحقق consumer الفعلي، aria-current/disabled/labels والكيبورد واستمرار query parameters عبر المنتج لا القالب وحده، no browser.

## إشعارات العميل
[dark nav L262](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/nav.blade.php#L262) و[light nav L258](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/nav.blade.php#L258) و[daybreak topbar L38](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/daybreak/topbar.blade.php#L38) و[nightfall L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/nightfall/topbar.blade.php#L26) تضمّن template().partials.user.pushNotify؛ user template يفرض dark بحسب دليل IMPACT-MATRIX، لا اعتبار light dashboard مثبتًا. flag in_app_notification يحيط markup/script، Vue items length/count والـlist، dark يستخدم getTextColorClass وlight text-dark؛ hover/spacing/border/icons وmin-width 22rem. لا حالة error/empty مستقلة غير count=0، لا plural موحد للنص المجزأ. readAt مرتبط بالصف بخلاف header admin. GET show/readAt/readAll في [web.php L111–114](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L111). [InAppNotificationController L29–40/L43–58/L80–97](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/InAppNotificationController.php#L29) show/readAll حسب morph User والمعرف، readAt يحذف سجلًا ويطلق update؛ نطاق الملكية الفردي يحتاج التحقق كما S33، لا تفاصيل استغلال أو حادث حي. UI يتحقق HTTP res.status لا res.data.status؛ false payload قد يؤدي إلى متابعة navigation، ولا catch محلي؛ U118. Pusher client يشترك ويستقبل add/update، S35/S34/S37 قائمة، لا اتصال أو أسرار. تحقق من narrow viewport: min-width 22rem قد يتجاوز 320 أو المساحة المتاحة، لا إثبات overflow؛ اختبار RTL/focus/keyboard وcontrast والرسائل والتعامل مع link/payload الناقص وbody false.

### themes/dark/partials/flash-message.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| success | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/flash-message.blade.php#L1) | session success → Notify.success with Js::from |
| failure | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/flash-message.blade.php#L7) | session error → Notify.failure |
| warning | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/flash-message.blade.php#L13) | session warning → Notify.warning |

### themes/dark/partials/preloader.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| container | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/preloader.blade.php#L1) | #preloader |
| image | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/preloader.blade.php#L2) | template(true) game.png |
| hidden-style | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/preloader.blade.php#L5) | global .hidden |
| load-listener | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/preloader.blade.php#L10) | window load |
| hide | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/preloader.blade.php#L11) | classList.add hidden |

### themes/dark/partials/right-topbar.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| guest | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L1) | guest branch |
| login-trigger | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L3) | dropdown void link |
| guest-image | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L6) | welcome image |
| welcome | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L8) | site_title |
| login | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L10) | login route |
| register | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L11) | register route |
| auth | [L16](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L16) | auth branch |
| cart-link | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L19) | cart.user.fetch |
| cart-icon | [L20](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L20) | cart icon |
| cart-counter | [L21](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L21) | literal 04 initially |
| dashboard-link | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L28) | user.dashboard |
| user-icon | [L30](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L30) | account icon |
| cart-fetch | [L41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L41) | GET cartCount |
| cart-status | [L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L44) | body status gate |
| cart-update | [L45](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L45) | text(cartCount) |
| error | [L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/right-topbar.blade.php#L48) | console only |

### themes/dark/partials/user/daybreak/flash-message.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| success | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/daybreak/flash-message.blade.php#L2) | session success → Notify.success with Js::from |
| failure | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/daybreak/flash-message.blade.php#L8) | session error → Notify.failure |
| warning | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/daybreak/flash-message.blade.php#L14) | session warning → Notify.warning |

### themes/dark/partials/user/nightfall/flash-message.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| success | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/nightfall/flash-message.blade.php#L2) | session success → Notify.success with Js::from |
| failure | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/nightfall/flash-message.blade.php#L8) | session error → Notify.failure |
| warning | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/nightfall/flash-message.blade.php#L14) | session warning → Notify.warning |

### themes/light/partials/flash-message.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| success | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/flash-message.blade.php#L1) | session success → Notify.success with Js::from |
| failure | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/flash-message.blade.php#L7) | session error → Notify.failure |
| warning | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/flash-message.blade.php#L13) | session warning → Notify.warning |

### themes/light/partials/pagination.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| guard | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L1) | hasPages |
| nav | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L3) | nav |
| prev-disabled | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L6) | onFirstPage / void |
| prev | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L10) | previousPageUrl |
| ellipsis | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L17) | string separator link |
| page-loop | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L25) | page/url |
| current | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L28) | href # and literal (current) |
| page | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L32) | page URL |
| next | [L40](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L40) | hasMorePages |
| next-disabled | [L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/pagination.blade.php#L44) | void / disabled-link |

### themes/light/partials/preloader.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| container | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/preloader.blade.php#L1) | #preloader |
| image | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/preloader.blade.php#L2) | template(true) game.png |
| hidden-style | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/preloader.blade.php#L6) | global .hidden |
| load-listener | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/preloader.blade.php#L11) | window load |
| hide | [L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/preloader.blade.php#L12) | classList.add hidden |

### themes/light/partials/right-topbar.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| guest | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L1) | guest branch |
| login-trigger | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L3) | dropdown void link |
| guest-image | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L6) | welcome image |
| welcome | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L8) | site_title |
| login | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L10) | login route |
| register | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L11) | register route |
| auth | [L16](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L16) | auth branch |
| cart-link | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L19) | cart.user.fetch |
| cart-icon | [L20](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L20) | cart icon |
| cart-counter | [L21](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L21) | literal 0 initially |
| dashboard-link | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L28) | user.dashboard |
| user-icon | [L30](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L30) | account icon |
| cart-fetch | [L41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L41) | GET cartCount |
| cart-status | [L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L44) | body status gate |
| cart-update | [L45](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L45) | text(cartCount) |
| error | [L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/right-topbar.blade.php#L48) | console only |

### themes/dark/partials/user/pushNotify.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| flag | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L1) | in_app_notification |
| dropdown | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L6) | Vue root |
| bell | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L8) | bell icon |
| badge | [L9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L9) | items.length |
| menu | [L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L12) | dropdown menu |
| heading | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L14) | split translated strings/count |
| list | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L17) | v-for items |
| read-item | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L18) | readAt click |
| item-link | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L19) | description.link |
| item-icon | [L20](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L20) | bell-on |
| item-text | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L24) | description.text |
| item-date | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L28) | formatted_date |
| clear-all | [L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L36) | readAll only if items |
| menu-width | [L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L44) | min-width 22rem |
| hover | [L59](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L59) | background hover |
| mount | [L91](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L91) | load and subscribe |
| fetch | [L96](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L96) | GET show |
| read | [L103](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L103) | GET readAt |
| clear | [L117](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L117) | GET readAll |
| pusher | [L130](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/user/pushNotify.blade.php#L130) | subscription and events |

### themes/light/partials/user/pushNotify.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| flag | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L1) | in_app_notification |
| dropdown | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L2) | Vue root |
| bell | [L4](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L4) | bell icon |
| badge | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L5) | items.length |
| menu | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L8) | dropdown menu |
| heading | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L10) | split translated strings/count |
| list | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L13) | v-for items |
| read-item | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L14) | readAt click |
| item-link | [L15](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L15) | description.link |
| item-icon | [L16](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L16) | bell-on |
| item-text | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L18) | description.text |
| item-date | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L19) | formatted_date |
| clear-all | [L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L26) | readAll only if items |
| menu-width | [L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L34) | min-width 22rem |
| hover | [L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L50) | background hover |
| mount | [L78](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L78) | load and subscribe |
| fetch | [L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L83) | GET show |
| read | [L90](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L90) | GET readAt |
| clear | [L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L104) | GET readAll |
| pusher | [L117](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/user/pushNotify.blade.php#L117) | subscription and events |

## القبول
11 VIEW و104 UI-ELEMENT؛ ثلاثة TEST PENDING. لا PAGE أو مقام عرض مستقل جديد. VISUAL_NOT_TESTED: ar/en/RTL/LTR، dark/light storefront وdaybreak/nightfall حسب المستهلك المثبت، 360/768/1440 وأضيق للإشعار؛ الأدوار والـmock بحسب العقد. لا PHP/browser/Pusher/DB/network runtime. A09/A11/A12/A13 لاستكمال الحقول/المستهلكين والـassets والأدوار. لا إغلاق A08؛ 14 VIEW PENDING للـdocx API.

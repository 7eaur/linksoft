# A08-N09f1 — قوالب البريد والكوكيز وخلفية المصادقة
2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | A08 PARTIAL / STATIC_ONLY. تكملة [المكونات المشتركة](../06-components/IMPACT-MATRIX.md). لا PAGE جديدة ولا تغيير تطبيق.
## البريد
[test_email L1–3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/email/test_email.blade.php#L1) h1 وmsg escaped؛ [sendTestMail L52–54](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Mail/sendTestMail.php#L52) يمرر message، [EmailConfigController L125](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/EmailConfigController.php#L125) مسار إرسال الاختبار؛ [TestMail L38–41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Mail/TestMail.php#L38) يختار نفس القالب دون msg صريح، لا إثبات استخدامه الفعلي أو فشل حي. [layouts.mail L1–5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/layouts/mail.blade.php#L1) utf-8 وlang من locale أو app locale، يستبدل underscore، dir RTL فقط إذا ar حرفيًا؛ raw msg. [SendMail L42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Mail/SendMail.php#L42) from_email/site_title وmessage. توسعة M17/M18 و[mail-localization-loader](../04-modules/controllers/mail-localization-loader.md)، لا إعادة معرف. اختبار fake transport ومصدر HTML وحدود sanitization واللغة وregion، لا إرسال حقيقي.
## خلفية مصادقة Light
[background L1–9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/background.blade.php#L1) شرط isset(authentication) ثم [0]، عمود lg6 مخفي دون lg، getFile لdriver/path من content.media.image مع @ suppress، alt ellipsis. لا include محلي في [login](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/login.blade.php#L1) أو [register](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/register.blade.php#L1) المقروءين؛ كلاهما يستهلك authentication لعناوين الصفحة، لا إثبات أن background مستخدم أو ميت. تحقق المستهلك الديناميكي وempty collection/asset/alt/RTL؛ لا حذف.
## الكوكيز
[Dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L1) و[Light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L1) متطابقان نصيًا في القراءة: flag cookie_status، heading/description/button مترجمة، وصف محدود 180، عبارة استمرار الاستخدام، رابط ثابت /cookie-policy، Accept/Close. [dark layouts.app L62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/app.blade.php#L62) و[light layouts.app L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/layouts/app.blade.php#L37) و[dark layouts.user L42](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/user.blade.php#L42) includes عبر template()؛ لا تعميم على كل غلاف. [CookiePolicyController L17–37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/CookiePolicyController.php#L17) يحفظ status/heading/description/button/button_link/image/driver؛ [admin form L34–84](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/control_panel/cookie_policy_settings.blade.php#L34) يعرض الحقول ومنها الرابط. المستهلكان لا يقرآن button_link أو image؛ الرابط الثابت يحل عبر [web.php L200](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L200) و[FrontendController L33–62](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/FrontendController.php#L33) ووجود slug/الثيم في DB غير متحقق. توسعة U25، U115 جديد لعدم تطابق writer/consumer.
Accept يحفظ localStorage cookie_policy_accepted=true، Close يخفي دون حفظ؛ DOMContentLoaded يظهر عند غياب truthy value؛ لا try/catch أو expiry/version أو reset محلي. لا استنتاج أن التحكم يمنع tracking أو يحقق امتثالًا قانونيًا؛ راجع باقي المستهلكين والسياسة. U116: storage unavailable وkeyboard/accessible controls/reload؛ لا اختبار متصفح.

### email/test_email.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| heading | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/email/test_email.blade.php#L1) | h1 |
| message | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/email/test_email.blade.php#L2) | escaped msg |

### layouts/mail.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| document | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/layouts/mail.blade.php#L1) | doctype |
| language | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/layouts/mail.blade.php#L2) | locale/app locale, underscore to hyphen |
| direction | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/layouts/mail.blade.php#L2) | exact ar only |
| charset | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/layouts/mail.blade.php#L3) | utf-8 |
| message | [L4](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/layouts/mail.blade.php#L4) | raw HTML msg |

### themes/light/auth/background.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| auth-condition | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/background.blade.php#L1) | authentication[0] |
| desktop-column | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/background.blade.php#L2) | lg only |
| image-box | [L3](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/background.blade.php#L3) | wrapper |
| image | [L4](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/background.blade.php#L4) | getFile media image driver/path; alt ellipsis |

### themes/dark/partials/cookie.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| enabled | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L1) | cookie_status == 1 |
| banner | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L2) | initial display none |
| icon | [L4](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L4) | cookie icon |
| heading | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L5) | cookie_heading translated |
| description | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L8) | translated description limited 180 |
| agreement-text | [L9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L9) | continuing statement |
| policy-link | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L10) | fixed /cookie-policy, cookie_button |
| accept | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L13) | persist true |
| close | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L14) | hide only |
| accept-handler | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L19) | localStorage set |
| close-handler | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L24) | no persistence |
| hide-handler | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L28) | DOM lookup |
| initial-check | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L35) | DOMContentLoaded localStorage |
| show | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/cookie.blade.php#L39) | show when no stored truthy value |

### themes/light/partials/cookie.blade.php
| العنصر | الدليل | العقد |
|---|---|---|
| enabled | [L1](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L1) | cookie_status == 1 |
| banner | [L2](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L2) | initial display none |
| icon | [L4](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L4) | cookie icon |
| heading | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L5) | cookie_heading translated |
| description | [L8](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L8) | translated description limited 180 |
| agreement-text | [L9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L9) | continuing statement |
| policy-link | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L10) | fixed /cookie-policy, cookie_button |
| accept | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L13) | persist true |
| close | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L14) | hide only |
| accept-handler | [L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L19) | localStorage set |
| close-handler | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L24) | no persistence |
| hide-handler | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L28) | DOM lookup |
| initial-check | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L35) | DOMContentLoaded localStorage |
| show | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/cookie.blade.php#L39) | show when no stored truthy value |

## القبول
5 VIEW و39 UI-ELEMENT؛ TEST:shared-cookie-render-storage وTEST:shared-mail-auth-render معلقتان. لا PAGE أو مقام عرض جديد؛ اختبارات ar/en/RTL/LTR وdark/light والهواتف/الأجهزة وmail client غير منفذة. VISUAL_NOT_TESTED لجميعها؛ لا PHP/browser/storage/SMTP/DB. A09/A11/A12 للحقول والكتّاب/المستهلكين وسياسة الإشعار، ولا إغلاق A08.

# A08-N08a — واجهات المصادقة العامة: PAGE/UI-ELEMENT

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `6e2745a6c460ce8921f8e65955c884febc200505` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

[التسجيل الديناميكي والحراس](web-route-view-map.md)؛ [الأمن](../11-security/PERMISSIONS.md) S05/S06/S07/S10. لا إعادة تحليل الحراس أو broker. 5 هويات PAGE (4 رحلات عرض مصدرية + confirm مرشحة غير محسومة) و57 عنصرًا دلاليًا مثبتًا أوليًا عبر ثيمين، لا مقام شامل للمشروع ولا تكرار لكل لغة. 10 VIEW PENDING→PARTIAL. كل سطر عنصر يشير إلى dark؛ light range الكامل مثبت بالسجل.

## التصميم والمكونات المشتركة
[dark layout](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/app.blade.php#L2) و[light layout](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/layouts/app.blade.php#L2) يحددان lang/dir من locale وsession rtl، ويضمان locale-styles/nav/footer/flash/cookie/plugins. القوالب تمتد template().layouts.app. login/recovery/reset/confirm: login-register-section/container/row centered وcol-xxl-5/xl-6/lg-7/md-9 (تحقق النسخ المختلفة من grid لاحقًا)؛ register col-xl-6/lg-8/md-10، أسماء وبيانات وحقل password في col-md-6، phone full width؛ row g-4 وform-control/cmn-btn؛ OAuth صف col-sm-4 وdivider. الأيقونات FontAwesome، CSS bootstrap/style وassets template؛ لا قياس contrast/color/font أو screenshot. حقل password يستخدم i.password-icon بلا button/aria مثبتة؛ placeholders بدل labels لمعظم الحقول؛ اختبار keyboard/focus/label/zoom وRTL/LTR، U36. لا إثبات خلل مرئي.

dark layout L30 وregister L4 يحمّلان CSS intlTelInput؛ [dark script](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/script.blade.php#L1) L3/L14 يحمّل JS المكرر عبر register stack L160. [light script](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/script.blade.php#L1) يضم stack بلا intlTelInput مستقل. كلا login/register يضيفان Google reCAPTCHA script دون شرط على التحميل رغم شروط widget. dark layout L53/script L1 يكرر jQuery؛ light style L18/script L1 كذلك. آثار الشبكة/التهيئة غير مختبرة، اربط A08-U03/A13 وU36. لا اتصال بخدمة.

## عقود الصفحات والعناصر
### PAGE:storefront-auth-login — تسجيل الدخول
GET login؛ [dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L1) / [light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/login.blade.php#L1)؛ [LoginController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/LoginController.php#L1). التعريف المصدري موجود، لا render.

| العنصر الدلالي | العقد والدليل dark |
|---|---|
| heading | [L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L12) عنوان ووصف authentication من ContentDetails |
| google | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L25) OAuth مشروط config socialite.google_status |
| facebook | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L32) OAuth مشروط config socialite.facebook_status |
| github | [L40](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L40) OAuth مشروط config socialite.github_status |
| username | [L50](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L50) username أو email؛ old input؛ required خادم |
| password | [L60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L60) password required؛ old/demo binding؛ S07 |
| password-visibility | [L63](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L63) أيقونة eye؛ يعتمد JS مشترك، keyboard غير مختبر |
| google-captcha | [L69](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L69) widget مشروط flag/login؛ error g-recaptcha-response |
| manual-captcha | [L81](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L81) captcha وerror، مشروط flag/login |
| captcha-image | [L97](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L97) صورة captcha |
| captcha-refresh | [L99](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L99) refreshCaptcha2 يغير مصدر الصورة |
| remember | [L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L109) checkbox remember؛ لا استعمال صريح في Auth::attempt الحالي، S05 |
| forgot-link | [L115](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L115) password.request |
| submit | [L120](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L120) POST route(login) مع CSRF |
| register-link | [L125](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/login.blade.php#L125) register |

### PAGE:storefront-auth-register — إنشاء حساب
GET register؛ [dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L1) / [light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/register.blade.php#L1)؛ [RegisterController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/RegisterController.php#L1). التعريف المصدري موجود، لا render.

| العنصر الدلالي | العقد والدليل dark |
|---|---|
| heading | [L15](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L15) عنوان ووصف authentication |
| google | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L27) OAuth flag |
| facebook | [L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L33) OAuth flag |
| github | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L39) OAuth flag |
| first-name | [L48](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L48) first_name required string max255 |
| last-name | [L56](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L56) last_name required string max255؛ id مكرر |
| username | [L64](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L64) username required string max50 unique |
| email | [L72](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L72) email required email max255 unique |
| phone | [L80](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L80) phone required string unique + PhoneLength |
| phone-code | [L81](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L81) hidden phone_code required max15 |
| country | [L82](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L82) hidden country required max80 |
| country-code | [L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L83) hidden country_code required max80 |
| country-selector | [L167](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L167) intlTelInput initialCountry bd؛ countrychange يملأ hidden |
| password | [L90](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L90) password required string min6 confirmed؛ old input |
| password-visibility | [L93](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L93) أيقونة eye |
| password-confirmation | [L101](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L101) password_confirmation؛ old input |
| confirmation-visibility | [L105](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L105) أيقونة eye للتأكيد |
| google-captcha | [L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L109) widget مشروط flags التسجيل |
| manual-captcha | [L121](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L121) حقل captcha مشروط |
| captcha-image | [L137](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L137) صورة captcha |
| captcha-refresh | [L139](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L139) refreshCaptcha2 |
| submit | [L147](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L147) POST register CSRF |
| login-link | [L150](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/register.blade.php#L150) رابط login؛ النص المحيط يحتاج تصحيح دلالي |

### PAGE:storefront-auth-password-recovery — طلب استعادة كلمة المرور
GET password/reset؛ [dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/email.blade.php#L1) / [light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/passwords/email.blade.php#L1)؛ [ForgotPasswordController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/ForgotPasswordController.php#L1). التعريف المصدري موجود، لا render.

| العنصر الدلالي | العقد والدليل dark |
|---|---|
| heading | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/email.blade.php#L13) عنوان ووصف مترجمان |
| email | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/email.blade.php#L18) email required/email/exists:users؛ old input |
| submit | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/email.blade.php#L25) POST user.password.email CSRF |
| error-feedback | [L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/email.blade.php#L36) inline error وNotiflix عند errors |

### PAGE:storefront-auth-password-reset — تعيين كلمة مرور جديدة
GET password/reset/{token}؛ [dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L1) / [light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/passwords/reset.blade.php#L1)؛ [ResetPasswordController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/ResetPasswordController.php#L1). التعريف المصدري موجود، لا render.

| العنصر الدلالي | العقد والدليل dark |
|---|---|
| heading | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L14) عنوان ووصف |
| token | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L17) hidden token من controller |
| email | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L18) hidden email من الطلب/old |
| password | [L22](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L22) password old؛ قاعدة broker |
| password-visibility | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L25) أيقونة eye |
| password-confirmation | [L34](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L34) password_confirmation |
| confirmation-visibility | [L37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L37) أيقونة eye |
| submit | [L44](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L44) POST password.reset.update CSRF |
| error-feedback | [L54](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/reset.blade.php#L54) inline وNotiflix errors |

### PAGE:storefront-auth-password-confirm — تأكيد كلمة المرور
GET password/confirm؛ [dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/confirm.blade.php#L1) / [light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/auth/passwords/confirm.blade.php#L1)؛ [ConfirmPasswordController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Auth/ConfirmPasswordController.php#L1). القالبان موجودان لكن اسم view المجرد غير مطابق، لا إثبات إتاحة.

| العنصر الدلالي | العقد والدليل dark |
|---|---|
| heading | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/confirm.blade.php#L14) عنوان ووصف |
| password | [L20](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/confirm.blade.php#L20) password old؛ عقد confirm غير متصل بالقالب |
| password-visibility | [L23](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/confirm.blade.php#L23) أيقونة eye |
| submit | [L30](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/confirm.blade.php#L30) POST password.email بدل confirm؛ U35 |
| forgot-link | [L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/confirm.blade.php#L33) مشروط Route::has(password.request) |
| error-feedback | [L47](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/auth/passwords/confirm.blade.php#L47) inline وNotiflix errors |

## بيانات، تحقق، حالات وتأثير
- LoginController L52–57 يقرأ ContentDetails authentication؛ L94–134 يقرر validation/captcha ثم rate limit وstatus وredirect/رفض؛ L137–180 session regeneration وUser last_login/last_seen/two_fa_verify وUserLogin (IP/device/location). remember في UI L109 لا يمرر صراحة إلى Auth::attempt؛ S05. خطأ username/email والـbanned وJSON 204 branches ثابتة المصدر لا تجربة. login/register يعرضان errors inline وflash مشترك.
- RegisterController L66–75 يعطل GET حسب registration؛ L84–115 قواعد first_name/last_name/email/username/password/phone_code/phone/country/country_code؛ L124–164 يحول الاسم إلى firstname/lastname، phone_code مع + وcountry_code uppercase وhash، يهيئ language_id/dashboard/verification، ثم login وredirect/JSON201؛ L166–192 UserLogin/event/job. لا حارس registration محلي في register؛ S05 موجودة. initialCountry bd ثابت ليس اختيار لغة؛ لا تحقق من phone metadata عند غياب JS، ولا restore phone في القالب. ترتيب وتطابق حقول الهاتف وPhoneLength والحالة الفارغة تحتاج fixture، لا تسجيل حي.
- ForgotPasswordController L43–71 يقرأ email ويكتب password_resets ثم Notify مع locale؛ reset L33–41 يمرر token/email إلى القالب وResetsPasswords trait؛ المساران المخصصان في N07b، S06. confirm L10 في القالبين يرسل password.email (إرسال رابط بالبريد) بدل password/confirm؛ U35، حتى عند حل view namespace يلزم مطابقة form action. لا أسرار أو رسائل حية.
- LoginController L114 يرجع withInput بلا except محلي عند فشل Validator؛ Handler L15–19 dontFlash متعلق validation exceptions، لا يفترض أنه يغطي هذا الفرع. قوالب login/register/reset/confirm تربط old password وبعضها confirmation؛ demo prefill مشروط. توسعة S07، لا ادعاء كشف حي، اختبار عدم إعادة تعبئة/حفظ البيانات السرية محليًا.
- register كلا الثيمين L49/L57 id exampleInputEmail0 مكرر؛ input/eye/refresh icon وcaptcha focus، phone control، labels وvalidation feedback؛ U36. ترجمة @lang للثابت وheading/subheading من DB، النصوص الديناميكية/Notiflix/اسم البلد ليست إثبات تكافؤ الترجمة؛ A09. التسجيل يعرض سؤال حساب غير موجود بجوار رابط login، مراجعة النص في اللغتين.

## مصفوفة القبول
4 صفحات مرشحة للعرض ×2 theme ×2 locale ×3 viewport =48 تركيبة VISUAL_NOT_TESTED؛ confirm ×2×2×3=12 إضافية BLOCKED_RENDER حتى حسم view/action. الأدوار: guest/intended auth، confirm authenticated. اختبارات keyboard/focus/label/overflow والصور والـempty/error/loading/disabled/نجاح/فشل/CSRF والرجوع، captcha disabled/enabled وJS/network fake؛ لا اختبار PHP/DB/browser/HTTP أو بريد أو OAuth. عناصر nav/footer/cookie/locale shared لا تُكرر هنا؛ assets selectors/palette/consumers كاملة لاحقًا. [TEST-MATRIX](../13-testing/TEST-MATRIX.md).

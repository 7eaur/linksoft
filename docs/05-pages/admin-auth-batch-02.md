# T3 — واجهات مصادقة الإدارة، دفعة 02
المالك T3 | d166a513988abce8b705de057665f63a3fe04e70 | T3-20261129T022642Z | 2026-11-29T02:26:42Z | PARTIAL / VERIFIED-SOURCE للأدلة المحددة، NOT TESTED للتشغيل.
مسارات القوالب نسبة إلى project/project/resources/views؛ مسارات controllers وroutes نسبة إلى project/project. أعداد الأسطر من تقسيم النص المسترجع على LF دون عنصر النهاية الفارغ؛ لا قياس bytes مستقل في هذه الدفعة. لا بيانات حقيقية. كل ID من manifest.

## T3-VIEW:admin/auth/login.blade.php — تسجيل الدخول (131 سطرًا)
L1–19 غلاف admin.layouts.login وtitle/content، flash error قابل للإغلاق، POST admin.login.submit وCSRF، novalidate. L21–34 username نص مطلوب، email أو username، old input، default فارغ خارج demo، autocomplete off، أخطاء username/email. L38–67 password مخفي، old input وتهيئة demo، لا required HTML، toggle عبر HSTogglePassword وtarget/icon، رابط admin.password.request. L69–77 Google captcha بشرط علمين من basicControl، site key من ENV بالاسم فقط، g-recaptcha-response وخطؤه. L79–100 captcha نص مطلوب عند تفعيل العلمين اليدويين، صورة route captcha وزر تحديث. L102–108 remember_me checkbox غير محدد افتراضيًا إلا old('remember')، قيمة فارغة عند التحديد؛ الخادم يعتمد وجود الحقل. L110–117 submit. L119–130 refreshCaptcha يعيد src مع query عشوائي، طلب صورة لا AJAX JSON. لا modal. RTL والثيم من الغلاف.
routes/admin.php:75–99: prefix من basicControl أو admin؛ GET الجذر guest:admin، GET login redirect، POST login. LoginController:33–47 يمرر basicControl ويحمي guest:admin؛ 49–89 يتحقق required ويختار email/username، captcha مشروط، فشل validation back/errors/input، فشل المصادقة redirect/flash error، نجاح session regenerate وintended redirect أو JSON 204 (106–119). 129–149 يمنع الحساب المحظور ويحدث last_login؛ demo له آثار بيانات إضافية لا تشغّل. لا ادعاء اختبار أو تحديد كل middleware الخارجي. لا تكرر بيانات demo في التوثيق.

## T3-VIEW:admin/auth/passwords/change.blade.php — تغيير كلمة المرور (65 سطرًا)
L1–23 admin.layouts.master، عنوان وبreadcrumb admin.home؛ بطاقة col-lg-6. L25–55 POST admin.change.password + CSRF؛ current_password L30–33 وpassword L38–41 وpassword_confirmation L46–48، جميعها password مع old input، لا required HTML، أخطاء الأول والثاني، submit L52. لا JS محلي أو AJAX. في routes/admin.php:102–109 المسار المثبت حاليًا PUT admin.password.update عبر AdminProfileSettingController؛ لم يثبت أن القالب القديم مستهلك أو أن اسمي route القديمين مسجلان في مكان آخر. لا تصنفه معطلاً نهائيًا قبل جرد routes والمستهلكين. عقد التخزين والصلاحية غير محسوم لهذا القالب.

## T3-VIEW:admin/auth/passwords/confirm.blade.php — تأكيد كلمة المرور (41 سطرًا)
L1–9 extends layouts.app (ليس غلاف الإدارة)، بطاقة وتعليمات. L10–22 POST password.confirm وCSRF؛ password مطلوب، autocomplete current-password، خطأ مترجم. L23–35 submit ورابط password.request إذا Route::has. Bootstrap grid وtext-md-right؛ لا JS محلي. ConfirmPasswordController:22,29,36–39 يستخدم ConfirmsPasswords وauth العام؛ لم يثبت الربط بهذا القالب أو guard الإدارة. لا افتراض أنه صفحة حية.

## T3-VIEW:admin/auth/passwords/email.blade.php — طلب استعادة (43 سطرًا)
L1–11 غلاف login وflash status يعرض نصًا ثابتًا وزر إغلاق. L13–31 POST admin.password.email وCSRF؛ email type=email required autocomplete off، لا default، feedback وخطأ email. L32–40 submit ورابط admin.login. routes/admin.php:93–95 GET password/reset guest:admin وPOST password/email. ForgotPasswordController:34–37 يعرض القالب، 45–59 validateEmail وbroker admins (97–100) ثم success/failure؛ 70–88 يقرأ سجل الاستعادة ويرسل بريدًا إضافيًا ويرجع flash success/error، بينما القالب يفحص status فقط؛ عرض flash في الغلاف غير موجود صراحة. لا إرسال بريد. تفاصيل صلاحية الرمز وbroker إلى T4.

## T3-VIEW:admin/auth/passwords/reset.blade.php — إعادة تعيين (78 سطرًا)
L1–16 غلاف login، POST admin.password.reset.update وCSRF وnovalidate، عنوان مترجم وفقرة إنجليزية ثابتة. L18 hidden token من الخادم، L20–28 email مطلوب من email أو null، feedback إنجليزي وخطأ email. L30–48 password مخفي بلا required HTML مع toggle وerror؛ L50–65 password_confirmation مخفي بلا required HTML، toggle مستقل، ID مكرر signupSrPassword، placeholder إنجليزي، class error(password). L67–75 submit ورابط admin.login بنص إنجليزي ثابت. routes/admin.php:96–99 يعرض token عبر guest:admin ثم POST reset. ResetPasswordController:43–49 يمرر token/email؛ 51–70 validation email required/email، password required/confirmed/min:5، token required؛ فشل token يعيد email error، نجاح يحدث Admin.password ويرجع login مع flash success. لا اختبار؛ مخاطر دورة حياة الرمز تحال إلى T4 دون تفاصيل استغلالية.

## T3-VIEW:admin/layouts/login.blade.php — غلاف المصادقة (142 سطرًا)
L1–14 locale وdir من session rtl مع fallback ar، admin-locale، title وfavicon من basicControl/getFile. L16–34 Inter خارجي، bootstrap-icons/custom.css، preload theme.min/theme-dark، opacity 0 حتى تهيئة المظهر. L36–90 window.hs_config: themeAppearance, layoutBuilder, languageDirection من locale، إعدادات بناء القالب. L91 include layouts.locale-styles. L96 hs.theme-appearance.js. L99–117 main/shape SVG/container وyield content وcomponents.locale-switch. L121–127 jQuery/migrate/bootstrap.bundle/hs-toggle-password/theme.min وGoogle reCAPTCHA الخارجي غير مشروط. L130–139 stack script ثم document.ready يعيّن window.onload لإنشاء HSTogglePassword لكل .js-toggle-password. المدخلات page_title/content/script وlocale/session/basicControl؛ المخرجات HTML/CSS/JS، لا DB write مباشر. المستهلكون المثبتون في هذه الدفعة login/email/reset؛ المستهلكون الآخرون غير محصورين. تغيير الغلاف يؤثر على RTL والثيم والـcaptcha والـtoggle في الثلاثة؛ اختبر حالات الشبكة البطيئة واللغة والتبديل والـvalidation. لا اختبار بصري.

## روابط الاعتماد والاختبار
login/email/reset → admin.layouts.login → layouts.locale-styles + components.locale-switch + HSTogglePassword؛ change → admin.layouts.master؛ confirm → layouts.app. السيناريوهات T3-S-AUTH-01/02/03 في سجل UI. إعدادات T3-SET-AUTH-* في سجل الإعدادات. تحقق لاحقًا من جميع reverse consumers، route provider وcaptcha endpoint، قواعد broker والـmiddleware، قالب profile الفعلي، JS/CSS. لا تغلق T5-G003 أو T5-G007.

## A08-N10m1 — مصالحة الجرد النشط لواجهات المصادقة
2026-12-04 UTC | parent `04af41ddea2695ae31764e4a19817a90f451bd70` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
3 PAGE و46 UI-ELEMENT جديدة بعد فحص جميع 31 شظية UI وPAGE و5 VIEW و4 FILE و11 endpoint؛ لا مطابقات UI أو PAGE للمسارات الثلاثة. 3 VIEW و3 FILE controllers موجودة؛ 6 route dependencies مثبتة في endpoint-05. مقارنة 6 blobs (القوالب والمعالجات الثلاثة) target/observed متطابقة. لا تعديل للmanifest التاريخي.

### PAGE:admin-auth-login — 22 عناصر
| العنصر | الدليل | العقد |
|---|---|---|
| flash-error | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L6) | رسالة خطأ session error |
| flash-close | [L9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L9) | إغلاق التنبيه |
| login-form | [L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L12) | POST CSRF novalidate |
| heading | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L17) | Sign in مترجم |
| username-input | [L23](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L23) | email أو username مطلوب وold |
| username-error | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L28) | خطأ username |
| email-error | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L31) | خطأ email |
| password-input | [L43](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L43) | password وold/demo؛ S07 |
| password-toggle | [L55](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L55) | HSTogglePassword |
| password-error | [L60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L60) | خطأ password |
| forgot-link | [L64](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L64) | استعادة كلمة المرور |
| google-captcha-condition | [L69](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L69) | علمَا CAPTCHA؛ U11 |
| google-captcha-widget | [L71](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L71) | site key env name فقط |
| google-captcha-error | [L73](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L73) | خطأ التحقق |
| manual-captcha-condition | [L79](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L79) | مقارنة strict |
| manual-captcha-input | [L82](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L82) | captcha required |
| manual-captcha-error | [L86](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L86) | خطأ captcha |
| captcha-image | [L93](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L93) | صورة route captcha |
| captcha-refresh | [L94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L94) | إعادة تحميل الصورة |
| remember-checkbox | [L103](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L103) | remember_me بينما old remember |
| submit | [L111](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L111) | دخول |
| refresh-handler | [L123](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/login.blade.php#L123) | تغيير src query للصورة |

### PAGE:admin-auth-password-recovery — 10 عناصر
| العنصر | الدليل | العقد |
|---|---|---|
| status-alert | [L6](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L6) | يتحقق status فقط |
| status-close | [L9](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L9) | إغلاق التنبيه |
| recovery-form | [L13](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L13) | POST CSRF |
| heading | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L17) | عنوان مترجم |
| instructions | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L18) | إرشادات مترجمة |
| email-input | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L24) | email required دون old |
| email-client-feedback | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L27) | رسالة تحقق مترجمة |
| email-server-error | [L28](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L28) | خطأ الخادم |
| submit | [L33](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L33) | طلب الاستعادة |
| login-link | [L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/email.blade.php#L35) | رجوع للدخول |

### PAGE:admin-auth-password-reset — 14 عناصر
| العنصر | الدليل | العقد |
|---|---|---|
| reset-form | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L7) | POST CSRF novalidate |
| heading | [L11](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L11) | عنوان مترجم |
| instructions | [L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L12) | نص إنجليزي ثابت |
| token-hidden | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L18) | token من الخادم دون تسجيل قيمة |
| email-input | [L21](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L21) | email required من email أو null |
| email-client-feedback | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L24) | نص إنجليزي ثابت |
| email-error | [L25](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L25) | خطأ الخادم |
| password-input | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L31) | كلمة مرور جديدة |
| password-toggle | [L41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L41) | مبدل إظهار |
| password-error | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L46) | خطأ password |
| confirmation-input | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L51) | تأكيد كلمة المرور وid مكرر |
| confirmation-toggle | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L61) | مبدل مستقل |
| submit | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L68) | حفظ |
| login-link | [L70](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/admin/auth/passwords/reset.blade.php#L70) | رجوع ونص إنجليزي ثابت |

### الرحلة والأمان والحدود
الدخول email/username → captcha عند العلمين → validation/server session؛ نجاح regenerate/intended redirect أو JSON204، رفض الحساب/الدخول والجلسة تحت A07-S03/S07/U11. لا إعادة بيانات demo أو قيم أسرار. recovery GET form ثم POST broker admins؛ reset ANY token ثم POST تحقق وحفظ password؛ سياسة إصدار/انتهاء/استخدام واحد وإبطال الرمز تبقى A07-S06 ولا اختبار فعلي. U148 mismatch بين flash success/error وstatus/login؛ U149 نصوص إنجليزية ثابتة وid مكرر في reset. غلاف admin.layouts.login: locale/dir، locale-styles وlocale-switch L91/L114، theme scripts وHSTogglePassword L124/L136؛ runtime/keyboard/slow assets غير مثبتة. لا إضافة PAGE لـ change/confirm القديمين بلا render contract مثبت. 36 تركيبة عرض ضمن 108 السابقة (لا زيادة مقام)، لا متصفح أو بريد أو جلسة أو DB.

# A08-N09c — storefront error and maintenance PAGE/UI

2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت | parent `842bcf5da89d1692e27a6eb2c0b9d40f3b48737c` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

[المسارات](web-route-view-map.md) · [إعدادات الصيانة](../09-settings/control-panel-writers.md) · [المصادقة](storefront-verification-ui-map.md). لا استدعاء أخطاء أو تغيير وضع الصيانة أو تشغيل callback حي.

## عقد الخطأ والـfallback
- [App Exceptions Handler L15–29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Exceptions/Handler.php#L15) يرث Laravel؛ لا override render محلي؛ dontFlash لكلمات المرور القياسية، reportable فارغ. [Laravel Handler L483–492](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php#L483) يحول TokenMismatchException إلى 419، L627 يقرر JSON، L717–771 يبحث errors::status ثم xx، يمرر ViewErrorBag وexception ويحافظ على status/headers، وعند إخفاق العرض يبلّغ الخطأ ويستخدم fallback غير المخصص (debug قد يعيد الرمي). لا افتراض أن API يعرض HTML ولا أن كل 419 سبب واحد. اختبارات Accept JSON وHTML منفصلة؛ لا route وهمي لكل status.
- خمسة root wrappers errors/403,404,405,419,500 L1 تشمل template().errors.N؛ ليست PAGE إضافية. [helpers L23–45](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L23) يحل الثيم من session ثم basicControl، ويجبر dark لمسار user. أو param user؛ لا ثيم مستقل لكل error، لا ضمان للثيم في غياب route/session. [basicControl L153–173](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L153) يعتمد DB/cache/schema وقد يعيد null عند الفشل؛ [AppServiceProvider L36–39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Providers/AppServiceProvider.php#L36) يشارك basicControl بعد DB اتصال. كلا error layout L8–16 يقرأ favicon وsite_title وCSRF ويحمّل أصولًا متعددة. تعطل DB/settings قد يسبب فشل عرض الصفحة المخصصة نفسها، لكن Laravel يملك fallback؛ لا إثبات شاشة فارغة أو كشف stack trace؛ U100. اقترح minimal error view مستقل واختبار isolated failure/APP_DEBUG off.
- [dark error layout](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/layouts/error.blade.php#L1) L26 يحتوي > زائد بعد select2 CSS؛ light يستورد partial style. كلاهما lang/dir L2، locale-styles، viewport، عنوان هوية/صفحة، csrf meta، yield content وpartial script؛ لا preloader فعلي. تحميل مكتبات متعددة دون تفاعل محلي يحتاج مراجعة performance. كل صورة error alt="..."، 403 title غير مترجم، نص 403 يذكر / لا المسار الفعلي؛ لا تفاصيل exception مطبوعة محليًا. U101؛ تحقق accessibility/RTL/keyboard ووضوح 419 واستعادة الرحلة دون إعادة POST تلقائيًا. root errors/error.blade L1–5 يكرر errors.all في div text-danger عبر escaping؛ ليس PAGE؛ consumer الدقيق غير محسوم في هذه الدفعة، لا تصنيف unused. لا claim اكتمال reverse graph.

## الصيانة والإتاحة
- [web L56–60](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L56) GET maintenance-mode خارج maintenanceMode، route maintenance؛ يقرأ MaintenanceMode::first() ويعيد theme maintenance، بلا شرط status أو HTTP 503 صريح. [Middleware L16–22](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Middleware/MaintenanceMode.php#L16) يقرأ basicControl()->is_maintenance_mode، redirect إلى maintenance عند التفعيل وإلا next؛ [Kernel L22/L34/L48/L75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Kernel.php#L22) يميز Laravel global PreventRequestsDuringMaintenance عن alias الخاص. لا تشغيل/تغيير إعداد. المسار المباشر متاح مصدرًا حتى عند تعطيل العلم؛ تحقق سياسة الإتاحة/503 وRetry-After وSEO، U102. [web L176–177](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L176) callbacks payment/payout داخل المجموعة L74؛ API route file لا maintenanceMode محلي، لكن middleware global وغيرها تحتاج تحقق. سياسة توقف العميل مقابل استمرار التسويات والإشعارات الموثقة، لا تعطيل حراس ولا ادعاء فقد مدفوعات. U103 / A06/A13.
- [MaintenanceMode model L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/MaintenanceMode.php#L12) fillable heading/description/image/image_driver؛ DB:maintenance_modes، SETTING:basic-controls.is_maintenance_mode، وbasic_controls favicon/driver؛ لا قيم فعلية. Admin maintenance-mode وupdate L165–167، الكاتب سبق تحليله في control-panel-writers وM01 (firstOrFail/firstOrCreate/عدم ذرية/driver). public first() قد يعيد null والقالب يقرأ مباشرة L123/126/129؛ توسعة M01 لا مشكلة مكررة. تحقق default content وmissing asset/storage fallback. القالبان SHA مطابق f4a7ac21768b47f1b20519b3babddf3ddee67b37، HTML مستقل، lang/dir، favicon، background نسبي ./assets/admin/img/maintenance-bg.jpg، CSS 100vh/flex/max-width، نص أسود 20/40/18px وpadding 15%، صورة ديناميكية وعنوان ووصف @lang، لا رابط متابعة أو countdown أو موعد عودة ظاهر. لا ادعاء contrast/خط فعلي؛ U104؛ اختبر العربية والإنجليزية وصورة طويلة ونص طويل وشاشة ضيقة، وثبات المظهر عند فشل asset. لا JS محلي.

## PAGE:storefront-error-403
رفض الصلاحية؛ [root](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/errors/403.blade.php#L1) و[dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/errors/403.blade.php#L1) و[light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/errors/403.blade.php#L1). لا endpoint مستقل.
| UI | dark/light line | العقد |
|---|---:|---|
| page-title | 2 | title section |
| grid | 6 | row g-5 align-items-center / col-sm-6 |
| illustration | 9 | theme-specific SVG / alt ... |
| error-title | 14 | عنوان الحالة |
| error-info | 15 | رسالة مترجمة ثابتة |
| home-button | 17 | url('/') / Back To Home |

## PAGE:storefront-error-404
الصفحة غير موجودة؛ [root](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/errors/404.blade.php#L1) و[dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/errors/404.blade.php#L1) و[light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/errors/404.blade.php#L1). لا endpoint مستقل.
| UI | dark/light line | العقد |
|---|---:|---|
| page-title | 2 | title section |
| grid | 6 | row g-5 align-items-center / col-sm-6 |
| illustration | 9 | theme-specific SVG / alt ... |
| error-title | 14 | عنوان الحالة |
| error-info | 15 | رسالة مترجمة ثابتة |
| home-button | 17 | url('/') / Back To Home |

## PAGE:storefront-error-405
طريقة HTTP غير مسموحة؛ [root](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/errors/405.blade.php#L1) و[dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/errors/405.blade.php#L1) و[light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/errors/405.blade.php#L1). لا endpoint مستقل.
| UI | dark/light line | العقد |
|---|---:|---|
| page-title | 2 | title section |
| grid | 6 | row g-5 align-items-center / col-sm-6 |
| illustration | 9 | theme-specific SVG / alt ... |
| error-title | 14 | عنوان الحالة |
| error-info | 15 | رسالة مترجمة ثابتة |
| home-button | 17 | url('/') / Back To Home |

## PAGE:storefront-error-419
انتهاء الجلسة / CSRF؛ [root](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/errors/419.blade.php#L1) و[dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/errors/419.blade.php#L1) و[light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/errors/419.blade.php#L1). لا endpoint مستقل.
| UI | dark/light line | العقد |
|---|---:|---|
| page-title | 2 | title section |
| grid | 6 | row g-5 align-items-center / col-sm-6 |
| illustration | 9 | theme-specific SVG / alt ... |
| error-title | 14 | عنوان الحالة |
| error-info | 15 | رسالة مترجمة ثابتة |
| home-button | 17 | url('/') / Back To Home |

## PAGE:storefront-error-500
خطأ الخادم؛ [root](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/errors/500.blade.php#L1) و[dark](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/errors/500.blade.php#L1) و[light](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/errors/500.blade.php#L1). لا endpoint مستقل.
| UI | dark/light line | العقد |
|---|---:|---|
| page-title | 2 | title section |
| grid | 6 | row g-5 align-items-center / col-sm-6 |
| illustration | 9 | theme-specific SVG / alt ... |
| error-title | 14 | عنوان الحالة |
| error-info | 15 | رسالة مترجمة ثابتة |
| home-button | 17 | url('/') / Back To Home |

## PAGE:storefront-maintenance
| UI | dark/light line | العقد |
|---|---:|---|
| document-locale | 2 | lang/dir/session rtl |
| viewport | 6 | responsive viewport |
| title | 7 | Maintenance |
| favicon | 8 | basicControl favicon/driver |
| locale-style | 10 | locale-styles |
| background | 25 | relative background image/cover |
| container | 33 | full viewport flex |
| illustration | 123 | image_driver/image |
| prefix | 124 | WE ARE COMING SOON |
| heading | 126 | heading @lang |
| description | 129 | description @lang |

## القبول
6 PAGE / 41 UI-ELEMENT / 20 VIEW (10 theme error +5 root wrapper +1 shared error +2 error layout +2 maintenance). 72 VISUAL_NOT_TESTED (6×2×2×3)؛ 2 TEST PENDING / NOT_RUN؛ مكونات مشتركة ليست صفحات إضافية. لا PHP/DB/HTTP/browser أو تعديل إعداد أو callback حي. A08 PARTIAL.

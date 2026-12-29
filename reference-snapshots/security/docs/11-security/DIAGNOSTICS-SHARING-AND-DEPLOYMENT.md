# SEC-AUDIT-B10 — مشاركة التشخيص وحدود تنفيذ الحلول والنشر

مرجع التطبيق `55e286591ac09b60129153c364212d4d5f1067aa`، فرع المصدر `railway-deployment`. المراجع Codex، 2026-12-03T02:45:05Z، تحليل وتوثيق فقط. المسارات نسبة إلى `project/project` ما لم يُذكر جذر المستودع. الحالة PARTIAL / SOURCE_ONLY. لم تُرسل أخطاء أو بيانات مشروع إلى Flare أو OpenAI، ولم يُفتح مسار تشخيص حي أو يُنفذ حل أو نشر.

## المكونات والمصدر

| الحزمة | الإصدار | مرجع القفل |
|---|---|---|
| spatie/laravel-ignition | 2.9.1 | 1baee07216d6748ebd3a65ba97381b051838707a |
| spatie/ignition | 1.15.1 | 31f314153020aee5af3537e507fef892ffbf8c85 |
| spatie/flare-client-php | 1.10.1 | bf1716eb98bd689451b071548ae9e70738dce62f |
| spatie/error-solutions | 1.1.3 | e495d7178ca524f2dd0fe6a1d99a1e608e1c9936 |

كانت هذه الحزم ضمن [مطابقة مصدر الحزم](COMPOSER-PROVENANCE.tsv). المطابقة لا تمنع خطرًا ناتجًا من إعداد أو استخدام المشروع، ولا تثبت أن ناشر المكتبة هو ناشر المتجر أو صاحب حساب التشخيص.

## SEC-AUDIT-29 — تقرير تشخيص قابل للمشاركة دون مفتاح Flare

**HIGH مشروط بإتاحة صفحة الخطأ وقرار المشاركة، وليس إرسالًا مثبتًا من الإنتاج.** المرجع في `vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php:675–695` يستعمل renderer المخصص عند تفعيل app.debug. `vendor/spatie/laravel-ignition/src/Renderers/ErrorPageRenderer.php:17–44` يربطه بـIgnition وFlare ومزوّد سياق Laravel. لا تظهر مصادقة إدارة إضافية على الصفحة في هذه السلسلة؛ الوصول الفعلي يعتمد على مسار الخطأ وشروط عرضه.

1. `vendor/spatie/ignition/src/Ignition.php:305–322` ينشئ التقرير والعرض ويجمع الحلول. `ErrorPage/ErrorPageViewModel.php:91–113` يحول التقرير إلى array ويختصر حجم نسخة المشاركة بواسطة ReportTrimmer.
2. `resources/views/errorPage.php:43–57` يضع report وshareableReport وconfig والحلول في window.data. وصول الصفحة نفسها قد يكشف سياقها لمن يستقبل الرد، قبل أي مشاركة خارجية. إخفاء زر المشاركة وحده لا يحجب التقرير الموجود في HTML.
3. `vendor/spatie/laravel-ignition/config/ignition.php:72` يجعل الزر مفعّلًا افتراضيًا ما لم يغيره إعداد المالك. `vendor/spatie/ignition/src/Config/IgnitionConfig.php:110–118,129–150` يحدد `https://flareapp.io/api/public-reports` وجهة افتراضية مستقلة عن FLARE_KEY.
4. JavaScript المشحون `vendor/spatie/ignition/resources/compiled/ignition.js`، السطر 6، يحوي اختيار Stack وContext وDebug مفعّلة افتراضيًا، ثم POST JSON من المتصفح عند النقر. يتضمن الجسم report وtabs وlineSelection. لا يُضاف مفتاح Flare في طلب المشاركة المقروء. ينتظر الرد owner_url وpublic_url ويفتح رابط الإدارة المعاد؛ لم يُختبر وصول الروابط أو سياسة احتفاظ الخدمة.

### تحديد المقطع المجمّع دون تنفيذ

طول الملف 875,674 بايت. نقاط UTF-8 ذات ترقيم صفري في النسخة المثبتة هي `Hh` عند 838,068 لتعيين التبويبات و`Vh` عند 838,267 لاختيار الحقول و`Wh` عند 838,734 لواجهة المشاركة و`fetch(e.config.shareEndpoint` عند 841,014. توجد رموز بالاسم نفسه في أجزاء React أخرى؛ لا يكفي أول تطابق اسم لشرح تدفق المشاركة. قرئت المقاطع المعنية فقط، ولم تُفحص كل وظائف JS المجمّع دلاليًا أو يُشغّل.

إلغاء Context في الواجهة يمسح request_data وheaders وcookies وsession وroute وlaravel_context وuser وبعض السياقات الإضافية. إلغاء Debug يمسح dumps وqueries وlogs وglows. إلغاء Stack يختصره لإطار واحد. هذا انتقاء يدوي للفئات، وليس تعقيمًا عامًا لكل سر في message أو source أو السياق.

### البيانات والحجب والأثر

`vendor/spatie/flare-client-php/src/Context/RequestContextProvider.php:86–175` يجمع بيانات الجلسة والكوكيز والترويسات ومدخل الطلب وquery وmetadata الملفات، و`vendor/spatie/laravel-ignition/src/ContextProviders/LaravelRequestContextProvider.php:22–121` قد يضيف user->toArray وبيانات التوجيه. `app/Models/User.php:31–35` يخفي password وremember_token؛ لا يُعامل ذلك كتنقيح شامل للبيانات الشخصية أو المالية. ويضيف إعداد flare الموروث الاستعلامات مع bindings وبعض السجلات والمهام بحسب وقوعها.

تُطبق middleware قبل تحويل التقرير إلى array، فلا يصح وصف النسخة بأنها خام بلا أي حجب. يحجب `CensorRequestBodyFields.php:16–31` مفاتيح body المسمّاة فقط، والافتراضي password وpassword_confirmation. يحجب CensorRequestHeaders ترويسات محددة، وRemoveRequestIp يزيل حقل IP داخل التقرير؛ هذا لا يخفي عنوان اتصال المتصفح عن مستلم الشبكة. الكوكيز والجلسة أو القيم الحساسة في query والاستعلامات والرسائل لا تُحجب بهذه القائمتين تلقائيًا. يجب فحص التقرير النهائي بعلامات وهمية لتحديد ما بقي، دون استخدام بيانات حقيقية.

المستلم Flare أو endpoint آخر إذا غُير الإعداد. الخدمة اختيارية، ولا دليل على ملكية البائع لحسابها أو على مشاركة فعلية. الثقة عالية في تركيب المصدر، واحتمال الضرر مشروط بتفعيل debug/إتاحة الصفحة والنقر؛ القيم الحية UNKNOWN. قد يشمل الأثر بيانات عميل أو رموز جلسة أو سياق معاملة إذا تواجدت في التقرير. لا يوجد مسار لتعديل أرصدة عبر جواب المشاركة في المقاطع المقروءة. التوصية منع عرض التشخيص العام، وتعطيل المشاركة غير المطلوبة، ومراجعة الحساب ومخطط التنقيح قبل الإرسال. الاختبار SEC-DIAG-TEST-01 لم ينفذ.

## فصل المشاركة عن الإرسال الآلي

`vendor/spatie/laravel-ignition/src/Support/FlareLogHandler.php:77–83` يرفض الإرسال الآلي دون flare.key. وفي مسار مفعّل يصل التقرير إلى `vendor/spatie/flare-client-php/src/Api.php:70–75` ثم `Http/Client.php:135–260`. يرسل العميل مفتاح API في query وترويسة، ويستعمل مهلة ويتحقق من TLS ويسمح بتحويل واحد. قاعدة Laravel الافتراضية `https://flareapp.io/api` في `IgnitionServiceProvider.php:110–122`، بينما قيمة Client المستقل الافتراضية `https://reporting.flareapp.io/api`. لا تخلطهما بالمشاركة من المتصفح.

وجود أسماء خصائص Flare لا يثبت اعتمادًا فعالًا. أسماء متغيرات خدمة Railway المفحوصة لم تتضمن FLARE_KEY، لكن قيم config runtime والـcache وأي إعداد آخر لم تُقرأ، لذلك لا يُحكم بغياب التقارير الفعلية من الأسماء وحدها.

## SEC-AUDIT-30 — فحص المصدر المحلي في تنفيذ الحلول لا يغطي كل صيغ IP

**HIGH مشروط بتفعيل الحلول التشخيصية وإتاحة الشبكة، ولم يُثبت تنفيذ خارجي حي.** هذه أدوات تطوير أصلية، ولا دليل يخصصها للبائع.

| المرحلة | الدليل | حد الحماية |
|---|---|---|
| تسجيل المسارات | `vendor/spatie/laravel-ignition/src/IgnitionServiceProvider.php:54–67,216–219` و`ignition-routes.php:9–20` | مسارات الحزمة تحت middleware خاص بها، دون auth:admin أو Web/CSRF معلن في المجموعة المقروءة. لا تحمل افتراض حراس مسارات المتجر إلى هذه المجموعة. |
| السماح بالحلول | `Support/RunnableSolutionsGuard.php:16–39` و`Http/Middleware/RunnableSolutionsEnabled.php:10–19` | debug=false يرفض. عند debug=true يعمل override إن ضبط، وإلا يشترط local/development. لا يثبت اسم production وحده الحجب مع override. |
| فحص عنوان الطلب | `Http/Controllers/ExecuteSolutionController.php:19–49` | يستبعد عنوانًا يجتاز اختبار public IPv4، ثم يسمح إن أعاد الفلتر false. عدم قبول صيغة عنوان في هذا الفلتر لا يثبت أنها محلية. |
| اختيار الحل | `Http/Requests/ExecuteSolutionRequest.php:13–39` و`vendor/spatie/error-solutions/src/SolutionProviderRepository.php:71–88` | يتطلب صنفًا موجودًا يحقق Solution ثم RunnableSolution. لا يفرض هذا المسار قائمة الحلول التي عُرضت لهذا الخطأ نفسه. لا يعني ذلك قبول PHP أو shell خام من الطلب. |
| التغيير | `vendor/spatie/error-solutions/src/Solutions/Laravel/{GenerateAppKeySolution,RunMigrationsSolution}.php`، run | حلول موجودة تستدعي أوامر Laravel للمفتاح أو الترحيلات. يتوقف الأثر على صلاحيات الملفات وDB وحراس أوامر Artisan والبيئة والتأكيدات. لم تُشغّل. |

يتضمن فحص IP علم FILTER_FLAG_IPV4، مع اعتبار فشل التحقق إذنًا بالمتابعة. وفق [مرجع PHP](https://www.php.net/manual/en/filter.constants.validation.php) لا يصح استعمال هذا الاختبار لإثبات خصوصية كل عنوان، بما فيها IPv6. هذا استنتاج مصدر ودلالة flags، وليس نتيجة اختبار PHP أو HTTP. لا تُدرج أمثلة طلب استغلال في التقرير العام.

`app/Http/Middleware/TrustProxies.php:15–29` يثق بكل proxy ويقبل forwarded headers. ذلك يتطلب أن يمنع مدخل الشبكة تجاوز الطرف الموثوق وينقح بيانات العميل. لا توجد مشاهدة هنا تثبت إمكان تزوير IP في Railway. علم ipv6EgressEnabled=false يتعلق بخروج الخدمة ولا يثبت صيغة IP العميل الذي يراه الطلب.

احتمال الاستغلال مشروط بإعداد غير مناسب وإمكان الوصول ومرور بقية الحراس؛ تفعيله في النشر UNKNOWN. الثقة عالية في حدود الشرط المصدرية ومتوسطة في الأثر العملي. قد يؤثر التغيير المحلي في توافر النظام وDB والمفاتيح إذا نُفذ أمر صالح وتوافرت صلاحياته. التوصية إبقاء debug والحلول معطلة في الإنتاج، عزل أدوات التطوير شبكيًا، رفض العناوين غير الصالحة افتراضيًا مع سياسة صريحة، واعتماد إصدار مدعوم بعد مراجعة نطاق النشرات. SEC-DIAG-TEST-02 مخطط، بلا استدعاء أوامر في الإنتاج أو الاختبار الحالي.

مسار update-config منفصل يكتب theme/editor/hide_solutions إلى ملف إعداد JSON ثابت الاسم بواسطة `IgnitionConfig` و`FileConfigManager` في مسار إعداد قابل للكتابة أو HOME. لا يثبت كتابة ملف اختاره الخادم الخارجي، ولا تعديل `.env` أو DB بهذا المعالج. يعتمد على حارس الحلول نفسه؛ لا يوجد فحص IP إضافي في UpdateConfigController المقروء.

## حل AI اختياري موجود بالمصدر، غير مثبت التفعيل

صنف OpenAiSolutionProvider في spatie/error-solutions يشترط class_exists لـOpenAI\Client ومفتاح config `error-solutions.open_ai_key`. alias الموروث تحت namespace laravel-ignition يمدد هذا الصنف، ولذلك لا يكفي حقل `ignition.open_ai_key` وحده لإثبات الإرسال. لم توجد حزمة openai-php/client في القفل أو تعيين OpenAI\Client في خرائط Composer المقروءة. حقن SDK أو إعداد في runtime غير مفحوص.

إذا استوفت الاعتماديات شروطها، يُنشئ OpenAiSolution نصًا من رسالة الخطأ وصنفه ومسار الملف ورقم السطر ومقطع المصدر، ويستدعي chat()->create عند إنشاء الحل إذا لم توجد نسخة cache. النتيجة وصف وروابط مقترحة؛ الصنف يحقق Solution لا RunnableSolution، فلا تنفيذ تلقائي للكود الناتج في المسار المقروء. لا يوجد SDK نقل لهذه الخدمة في الشجرة الحالية يسمح بتثبيت وجهة HTTP فعلية منها. هذه قدرة اختيارية غير متحققة، وليست تقريرًا مثبتًا للبائع أو اتصال ترخيص. لم يُستخدم أي مفتاح أو يُرسل مقطع مصدر.

## صلاحيات المنصات والتحديث

تثبت بيانات GitHub الوصفية أن المستودع عام تحت الحساب 7eaur، وأن الحساب 7eaur له admin. الاستعلام المحدد لحساب uncannyMBM أعاد read، ولم يثبت حق كتابة له من هذه الاستجابة. read في مستودع عام لا يثبت أنه متعاون مضاف أو أنه قرأ المشروع فعلًا، ولا ينفي وجود هوية أخرى. لا توجد قائمة كاملة مفحوصة للمتعاونين والمفاتيح وGitHub Apps وwebhooks وحماية الفروع.

بيانات Railway الوصفية لخدمة linksoft-web في production أظهرت ربط `7eaur/linksoft` بفرع railway-deployment وبناء Dockerfile وcheckSuites=false، دون تغييرات staged، مع /data volume. أحدث نشر SUCCESS يحمل SHA المصدر أعلاه. tracingEnabled=false، وقائمة webhooks للمشروع أعادت صفرًا وقت القراءة. هذه ليست مراقبة شبكة التطبيق ولا حصر حسابات الفريق أو رموز النشر. قيم APP_DEBUG وAPP_ENV غير مقروءة؛ أسماء المتغيرات لا تثبت إعداداتها.

الـWorkflow الوحيد المتعقب `.github/workflows/import-release.yml:1–75` ينزل GitHub Release ذي بصمة ثابتة ويرفض الكتابة فوق project الموجود، ثم يكتب main عند النجاح. هذه قناة استيراد تحت صلاحيات GitHub؛ لا تُسجّل كجلب تحديث تلقائي من البائع. يبدأ النشر من المصدر المرتبط في Railway، لذا من يملك الكتابة إلى فرع النشر أو تعديل مصدر الخدمة أو صورتها يستطيع إدخال كود ضمن حدود صلاحياته. تشغيل startup قد يطبق ترحيلات معتمدة في الكود ويغير DB. لم يثبت في نقاط الإقلاع المقروءة جلب تحديث تطبيق من خادم البائع، ولا يُعمم هذا النفي على كل ملف غير مقروء أو أدوات خارج Git.

قناة التحديث الموصى بها تبقى مراجعة diff ومصدر الحزم وتوقيع أو بصمة artifact واختبار معزول وموافقة مالك قبل ترقية المصدر المنشور. يجب التحقق من branch protection وrequired checks وحقوق إدارة المصدر والرموز؛ checkSuites=false إشارة أن ربط المصدر الحالي لا ينتظر checks بهذه الخاصية، ولا يثبت وحده غياب كل سياسات المراجعة.

## التغطية وحدود الاستقلال

قرئت معالجات التشخيص وطلباتها وحارسها، وخرائط إعداد المشاركة وسياق HTTP ومرشحات الحجب وعميل النقل وأصناف الحلول المشار إليها. روجعت مقاطع التسجيل والعرض ومقاطع JS المبينة؛ لم تُقرأ كل الحزمة أو كامل JS دلاليًا بهذه الدفعة. جرى توسيع فحص تدفق معروف من B08 بسبب فجوة المشاركة، لا إعادة تدقيق كامل لما سبق.

استعلامات GitHub/Railway مقيدة بالبيانات الوصفية، دون env values أو سجلات طلبات أو اتصال DB. لم يتوفر PHP/Composer/Docker للاختبار المحلي وقت الفحص، فلا ادعاء نجاح تشغيل. ينقص حصر أفراد الوصول والرموز ومراجعة runtime وإثبات الحسابات وتغطية ملفات أخرى. يبقى الاستقلال PARTIAL وتبقى نتائج الترخيص في مرجعها الرسمي دون تعطيل أو تعديل.

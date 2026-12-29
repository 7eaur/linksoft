# المهام المجدولة — T4 / PARTIAL
المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29 UTC. جرد ثابت من app/Console/Kernel.php:29–49؛ لا دليل على تشغيل scheduler في الإنتاج.

| Command | Schedule | Handler / input | حالة |
|---|---|---|---|
| app:sell-post-payment-release | hourly | handler قيد الفحص | PARTIAL |
| app:campaign-check | everyMinute | CampaignCheck (استيراد وتسجيل؛ signature يحتاج تحقق) | PARTIAL |
| app:review-count | hourly | ReviewCount (signature يحتاج تحقق) | PARTIAL |
| app:gateway-currency-update | ديناميكي | basicControl()->currency_layer_auto_update_at | PARTIAL |
| payout-currency:update | ديناميكي | نفس الإعداد | PARTIAL |
| model:prune | daily | --model Deposit, Order | PARTIAL |

commands() يحمل Commands ويستدعي routes/console.php؛ الأخير يعرّف inspire فقط (17–19). لا تشغيل أو تعديل. التالي: signatures وhandlers وعمليات DB وretry/locking/timezone وإعدادات العامل.

## A13-N02 — الجدولة والطوابير وحالة التشغيل

2026-12-09 UTC | ChatGPT | PARTIAL / STATIC_ONLY | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. ملفات Kernel والمهام المباشرة والكتّاب والإعدادات المقروءة ثابتة في مجالات Console/Jobs/config/routes، وبدء التشغيل المرصود يضيف خطوات الترحيل والهوية السابقة. [عقد الإقلاع](../foundation/RUNTIME.md)

| الجدولة | المصدر والأثر | الحد الباقي |
|---|---|---|
| تحرير دفعات السوق، كل ساعة | SellPostPaymentRelease يفك القفل المنتهي، ثم يحرر الدفعة المؤهلة ويحدّث رصيد البائع والدفتر. يقرأ مدد basicControl. | S01/A06-F05 لاختبار الاستئناف والذرّية ومنع التكرار. |
| الحملة، كل دقيقة | CampaignCheck يعدّل بيانات الحملة والخدمات ويستعيد الحالة حسب التاريخ/الحد ويبطل مفاتيح سعر محددة. عامل Railway الاختياري يستدعي الأمر نفسه وينتظر 60 ثانية بعد انتهاء كل محاولة. | عند تشغيل العامل وLaravel Scheduler معًا قد يحدث تنفيذ متداخل؛ التوقيت ليس جدولة ثابتة كل دقيقة عبر العامل. A03-CA05/S02. |
| التقييمات، كل ساعة | ReviewCount يعيد تجميع العد والمتوسط لتقييمات نشطة حديثة. مسار مهمة التقييم المباشرة له أثر مختلف. | S03/Q02 لقبول الحالات مثل تعطيل آخر تقييم وإعادة التنفيذ. |
| أسعار بوابات الإيداع والسحب | أمران منفصلان يستمدان الدورية من currency_layer_auto_update_at، وتتحقق أجسامهما من علم التفعيل قبل قراءة أسعار الصرف وتحديث إعدادات البوابات. | تحقق من قيمة دورية مسموحة قبل تسجيل الأمر، وسعر صالح وإيقاف آمن عند تعطل الموصل. S04/S05. |
| تنظيف السجلات، يوميًا | Kernel يمرر Deposit وOrder. Deposit يستخدم Prunable ويقيد المرشحين بالحالة 0 ومرور يومين حسب ساعة التطبيق. Order لا يظهر فيه Prunable أو prunable في مصدره المقروء. | S06. لا تنسب إلى Order حذفًا فعليًا، واختبر توافق التسجيل وعقد الاحتفاظ مع إشعار دفع متأخر. |

تحققت أسماء خمسة أوامر مخصصة من signatures، ووجود ستة قيود في Kernel؛ مسار routes/console يحمل أمر inspire. لا يظهر في Kernel للمجموعة حارس overlap أو قيد نسخة واحدة. بحثنا عن تشغيل Laravel scheduler أو queue worker في Dockerfile وrailway وملفات workflows وroutes؛ لم نجد تشغيلًا دائمًا لهما في مسار البناء والإقلاع المقروء. وجدنا استدعاءات إدارة عبر HTTP في المصدر، وتحتاج مقارنتها بالضوابط الفعلية وفصلها عن آلية تشغيل العامل. لا دليل على تكوين خدمات Railway منفصلة أو عدد النسخ. [Kernel](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Console/Kernel.php#L19-L49) · [campaign-worker](https://github.com/7eaur/linksoft/blob/55e286591ac09b60129153c364212d4d5f1067aa/railway/campaign-worker.sh#L1-L11) · [Deposit](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Models/Deposit.php#L103-L105)

### الطابور والتخزين

- ست مهام مباشرة تطبق ShouldQueue، وهي تحديث عداد الفئات، تجميع التقييم، تسليم الأكواد، حذف الحساب، تهيئة التفضيلات، وتتبع النشاط. هذه حزمة app/Jobs فقط؛ بريد Laravel وأعمال الحزم خارج هذا المقام. Q01–Q06 لعقود الأثر وإعادة المحاولة. لم تظهر خصائص timeout/tries/backoff أو retryUntil في ملفات المهام الست، وتظل سياسة الأمر المشغّل والموصل الفعلي مجهولة.
- QUEUE_CONNECTION افتراضيًا sync. database وredis وbeanstalkd تعرّف retry_after=90، وdatabase/redis/beanstalkd/SQS تعرّف after_commit=false في إعداد المصدر. بعد اختيار async، يلزم إثبات عامل يتابع الاتصال والطابور المختارين، ومواءمة timeout مع retry ووقت قبول أثر commit. سجل jobs وfailed_jobs له DDL وmigrations؛ job_batches معرف في config، ولم يظهر له DDL أو منشئ صريح في المسارات المقروءة. [queue config](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/queue.php#L16-L106)
- CACHE_DRIVER وSESSION_DRIVER افتراضيًا file. cache وsessions وملفات التطبيقات توجد تحت storage، وlocal uploads تحت assets/upload. على مسار /data ترتبط هذه الأدلة بتخزين دائم لكل تركيب حسب الإقلاع، أما مشاركتها بين النسخ فتحتاج إثباتًا. جلسة الملف الخاصة بالمتصفح ليست سجل رمز Sanctum. مؤقت الجلسة الافتراضي 120 دقيقة، وAPP_TIMEZONE المصدرية UTC.
- تعريفات cache وsessions وjob_batches تذكر أسماء الجداول، ولا تظهر الأسماء الثلاثة في مقاطع CREATE من dump أو كمنشئات حرفية في migrations المتعقبة. الأثر مشروط باختيار driver قاعدة البيانات للكاش/الجلسة أو استعمال batching. A13-R03. [cache](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/cache.php#L18-L55) · [session](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/config/session.php#L21-L88) · [الإعدادات](../../09-settings/infrastructure-config-contracts.md)

نتيجة هذه الدفعة مصالحة مصدرية لاختيارات الجدولة والـqueue والجداول والأسماء. PHP غير متاح في البيئة التي استُخدمت هنا؛ bootstrap وschedule:list وqueue execution وDB/cache/session/Storage والاختبار الخارجي NOT_RUN.

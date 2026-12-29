# A08-N05c2a — عقود المستخدمين والسجلات المالية والمشتركين

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `883bb3dc0d1d736caacdb66554510b1c6f5cac2c` | PARTIAL / STATIC_ONLY.

النطاق admin.php L347–424. مسح signatures/returns ومواضع البيانات في UsersController ، وقراءة فروع L220–637 و L1018–1188 ؛ عقود الاستعلامات والمال السابقة في [PERMISSIONS](../../11-security/PERMISSIONS.md) و[A06](../../07-scenarios/business/wallet-funding-ledger.md) تبقى المرجع. قرئ TransactionLogController و SubscribeController ، وراجعت فلاتر وردود PaymentLog وإجراء الموافقة والرفض. لا ادعاء تدقيق جديد لكل سطر في UsersController أو جميع تبعياته.

[الواجهات والمسارات](../../05-pages/admin-customer-ledger-map.md) و[الرحلات](../../07-scenarios/admin-customer-ledger-review.md). ROLE:admin و ROLE:admin-staff تحت auth:admin/demo وصلاحيات User Management أو All Transactions أو All Marketing. الحماية الدقيقة في A07. لا حسابات أو أرصدة أو بيانات عملاء قرئت.

## عقد المستخدم وحقول التحكم

[UsersController](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/UsersController.php#L43).

| الإجراء | المدخل والتخزين | المخرج وحدود القبول |
|---|---|---|
| index/search/countData | status إلى reqVal ، cache userRecord ؛ search[value] و filterName/filterStatus/filterEmailVerification/filterSMSVerification/filterTwoFaVerification/reqVal | HTML ثم DataTables ،ومؤشرات JSON مستقلة؛ بحث الصفوف يستخدم profilePicture و raw HTML. فلاتر 0/1 وتجميع OR والكاش تحتاج اختبارًا |
| userEdit/userUpdate | user ولغات ودول وآخر 5 UserLogin ؛ firstName/lastName2–100 ، phone unique ، country/city/state/addressOne/zipCode ، addressTwo اختياري، image/status/language_id | User.update و Upload ثم back ؛ الحماية وإعادة تحقق الاتصال S17/S18. قائمة اللغة من Language::all وليست المفعلة فقط |
| password/Email/username updates | newPassword min5 ومطابقة confirmNewPassword ؛ new_email rfc,dns و unique ؛ username unique | تخزين User و back ؛ لا إثبات إبطال الجلسات أو سياسة قوة موحدة |
| preferences/twoFA | language_id بالقائمة، time_zone string1–100 ، email/sms_verification0/1 ؛ two_fa_security يحوّل two_fa_verify | حفظ تفضيلات وحالة تحقق؛ لا إنشاء secret جديد أو قبول 2FA كامل |
| blockProfile/loginAsUser | id ،تبديل status أو loginUsingId لحارس web | POST للتعليق و GET لتبديل الهوية ثم dashboard ؛ فصل الصلاحيات والتدقيق والجلسة S18 ،لا تنفيذ |
| userAdd/userStore/success | firstName/lastName/username/password/email/phone/phone_code/country/country_code/city/state/zip/address/image/status ؛ password min2 و language_id يكتب دونقاعدة صريحة في store | User.create و Hash و Upload ثم redirect ؛ input password فيواجهة الإضافة type=text ، S07/S17 ؛ لم ينشأ حساب |
| deleteMultiple/userDelete | strIds أو id ، dispatch لـ UserAllRecordDeleteJob ثم forceDelete | JSON أو redirect ؛ رسالة نجاح لا تثبت إتمام job أو تنظيف العلاقات، S20/Q04 |
| updateBalanceUpdate | amount numeric min1 و balance_operation ؛ حفظ User ثم Deposit/Transaction والإشعارات بحسب الفرع | back أو redirect ؛ F04 مرجع الذرية والقيم المقبولة. userBalanceUpdate اسم آخر غير محلول محليًا |
| userViewProfile | User وآخر 5 Transaction/Deposit/Payout | HTML ،ليس كشفًا كاملًا أو pagination لتلك الخمس |
| transaction/payment/orders/activity/KYC | id ومرشحات AJAX بحسب المورد؛ بعض الطرق تجلب get قبل DataTables | HTML ثم JSON ؛ F07/S18/S36 للتقسيم والدقة والملكية. payout يستدعي قالبًا غير مطابق |

userActivity/userActivitySearch موجودان في controller لكن خارج مجموعة routes الحالية؛ لا يصنفان orphan ،ويترك ربطهما لملف module/admin-module.php. لا تسجل imports وحدها على أنها اعتماد منفذ.

## نطاق البريد والمعالجات غير المحسومة

sendEmail يعرض form لمستخدم موجود،و mailAllUser يعرض form عامًا. sendMailUser L1139–1168 يفرض subject min5 و description min10 ،ثم يبحث عن id الاختياري: عند وجود User يرسل Mail::send ،وإلا يستخدم queue للمستخدمين ذوي status1/email_verification1.

**A08-U17:** لا يميز الفرع الجماعي بين غياب id المقصود للإرسال العام و id غير موجود في طلب فردي. اقترح فصل نوع الجمهور والتحقق من الهدف قبل الإرسال،واختبار fake يثبت عدم اتساع الجمهور عند فشل الهدف. لا بريد أو job نفذ،ولا عدد مستلمين حقيقي قرئ.

userBalanceUpdate و emailToUsers و sendEmailToUsers أسماء handlers في route دون methods محلية؛ بحث function declarations في app المثبت لم يجدها. يبقى الحل الديناميكي/traits/runtime غير متحقق،والتصنيف HANDLER_UNRESOLVED ضمن U06. نماذج البريد المقروءة تستعمل sendMailUser الفعلي؛ لا يصح وصف كل البريد بأنه غير منفذ.

قالب admin.user_management.payout_log غير موجود عند target ؛ لم يجد جرد مجلد user_management قالبًا رئيسيًا بديلًا للسحب،ووجد payout_information_modal فقط. لا إنشاء VIEW متخيل أو نفي كل البدائل الديناميكية. هذه توسعة U06 وتحتاج render/route اختبارًا معزولًا.

## فرق قائمة المستخدمين والفلاتر

list فيه 443 سطرًا عند target و 455 عند observed. blob الهدف `354403840b6fc976f702ad1c15ecdc1731a8946e` و blob المنشور `4a6710721557192b8ce4bb6bc0a6a4cb5bee860f`. observed يضيف usersTableError و error.dt/xhr.dt ويغير errMode إلى none ؛ User::profilePicture لهفرق UTF-8 و escaping موثق في[SOURCE-DELTA](../../14-audit/SOURCE-DELTA.md). لا اختبار جديد لسرعة التحميل أو نجاح كل DataTables ،ولا نقل target إلى observed.

**A08-U19:** route search لا يحتوي reqVal كـ path parameter. تمريره إلى route helper قد يضيف query عند وجوده،ثم كود filter يضيف `?filterStatus=` ثانية. الشكل باقٍ في observed L395. تجربة Python على رابط مصطنع: `reqVal=activeUser?filterStatus=1&filterName=Sample` تقرأ reqVal كقيمة مركبة ولا تعرف filterStatus منفصلًا؛ مع& بينهما يصل الحقلان. هذه تجربة parsing فقط،لا PHP أو Laravel أو browser. اقترح بناء query مرة واحدة مع encoding واختبار reqVal فارغ/موجود واسم عربي. filterLocation مرسل من UI ولا يقرأه search محليًا؛ فعاليته غير مثبتة.

**A08-U18:** صفحة النجاح تربط نص Back to users بـ users.add ونص Add new user بـ users. القالب في components لكنه return مباشر من route ويمد layout ؛ لذلك يدخل فيمقام أهداف العرض الرئيسية هنا. لا زر ضغط أو معاينة حية.

## المعاملات والمدفوعات والمشتركون

[TransactionLogController L16–100](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/TransactionLogController.php#L16): صفحة HTML ثم DataTables من Transaction.query مع user و whereHas(user)،وفلاتر search/value/transaction/date. أنواع Deposit/Order/Payout أو“-” لا تجعل التقرير دفترمحفظة قابلًا للمصالحة. F03/F07 للتصنيف والدقة،والأيتام والتاريخ والفشل ضمن الاختبارات.

[PaymentLogController L19–400](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/PaymentLogController.php#L19): index/cache paymentRecord و activeGateways ثم payment.logs ؛ pending ثم payment.request. search يستبعد status0 ويشترط user/gateway ؛ paymentRequest يقيد status2 وبوابة manual ثم get قبل DataTables. المرشحات: المرجع والحالة والبوابة والتاريخ والبحث؛ العام يقرأ transaction مقابل trx_id فيفلترالمرجع،ويحتاج مصالحة DDL/F07 دون ادعاء SQL حي فاشل.

المراجعة action L350–400 تتطلب id/status1 أو 3/feedback3–300 وسجل status2. الموافقة تحفظ note ثمتفوض BasicService::preparePaymentUpgradation ؛ الرفض يحفظ status3/note ثمالإشعارات والبريد/SMS. A04/A06/S18 مرجع الذرية ومنع التكرار. توسعة F10: استدعاء Firebase فيالرفض لا يطابق توقيع Notify للمالك؛ اختبارفشل القناة بعدحفظالحالة مطلوب،لا رفضمالي أوإرسال نفذ. هوية action قديمة واحدة فيالسجل،فقط تتحدث أدلتها.

[SubscribeController L12–74](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SubscribeController.php#L12): HTML بإحصاءات اليوم/الأسبوع/الشهر/السنة،ثم AJAX للاسم/email/date/search ؛ JSON no/email/subscribe_at وتاريخ منالإعداد. المجموعة قراءة فقط،ولا تثبت Campaign أو unsubscribe أو إرسال. empty aggregate والتاريخ و rawColumns ضمن الاختبار،ولا بيانات فعلية.

## الإعدادات وحدود التحقق

SETTING:users.language_id و SETTING:users.time_zone خياران لكل User ،يكتبهما preferencesUpdate ؛ مصدر قائمةاللغة Language::all ،والمنطقةالزمنية string لا membership محليًا. defaults DDL وكل المستهلكين غيرمحسومة هنا. لا يتغير بهما default الموقع.

روابط تنفيذ وعرض وبيانات مثبتة جزئيًا فيالسجل،والـ observed overlay منفصل عن target. لا PHP/DB/HTTP/browser/queue/mail أوعمليةمالية. جميعحالات العرض VISUAL_NOT_TESTED ،والاختبارات المخططة PENDING ؛ تجربة URL النحوية لا ترقيها إلى VERIFIED_TEST.

# فحوص التوثيق
من جذر فرع التوثيق: `python3 docs/13-testing/checks/validate_docs.py`؛ لفهرس مرشحي الأثر: `python3 docs/13-testing/checks/validate_docs.py --impact 'ID'`. يعمل دون تطبيق أو DB أو شبكة. يفحص الحقول والمعرفات والـaliases والهوية المكررة والمراجع والسجل والحالة والحداثة المعلنة. المراجع غير المحلولة تحذيرات موثقة وليست نجاح اكتمال. لا يثبت صحة المعنى أو كل روابط Markdown أو الاعتماديات الديناميكية أو التغطية الفعلية؛ تحتاج مراجعة المصدر. لا CI إلزامي أو جدولة. التحقق عند كل دفعة وفق RESUME.


لاختبار معالجات التحديد فقط: `node docs/13-testing/checks/card_stock_selection_unit.cjs SHA OUTPUT_JSON`. يعمل دون شبكة أو PHP، ويستخدم jQuery/DOM/DataTable contract doubles مع أجسام معالجات المصدر الأصلية. يعيد exit1 عند إخفاق توقعات الوحدة؛ لا يحوّل الإخفاق المتوقع إلىPASS. المصدر الحالي يعطي7نجاحًا و4إخفاقات لكلSHA. هذا ليس اختبار DOM أوDataTables حقيقيًا أو قبولًا للصفحة، ولا فحصًا بصريًا. النتائج وحدود التغطية في TEST-MATRIX وadmin-card-code-list.md.


لمطابقة هويات دفعات المخزون واعتمادات محددة: `python3 docs/13-testing/checks/stock_dependency_source.py`. يقرأ Git والسجل فقط؛17توقعًا للمصدر/الهوية،لا اختبارتشغيل. المطلوب edge مستهلك→اعتماد،ولا تتحولإحالةنطاقتاريخي إلىاعتمادمنتج. تفسيرالنتائج فيcard-code-csv-dependencies.md؛نجاحالفاحص لايغلقالمستهلكينالديناميكيين أوCSV/DB.


لجردDDL دونDB: `python3 docs/13-testing/checks/ddl_source_census.py`؛ للفاحص: `python3 docs/13-testing/checks/test_ddl_source_census.py`. لا SQL execution أوmigration/seed. الأداة تستبعدصفوفINSERTوالقيمالنصيةغيرالفارغةوالـenum/CHECK/comments/sequence؛النتيجةمقامDDLالمحددلاالمخططالحي. أيDDLغيرمدعوم فيالملف يمنعنجاحالقياس.


لعقدمالكالدور: `python3 docs/13-testing/checks/role_owner_source_contract.py`؛يستخرجFKمنDDLالمثبتويطابقسلسلةguard/provider/writer/cleanupمنالمصدر. exit1 الحالييعنيFAIL_SOURCE_CONTRACT،لا نجاحناتجعنإعادةإنتاجتعارضمتوقع. لا حساباتأوDBأوqueueأوHTTP؛محدودبالمصدروافتراضعدموجودruntimeoverride،وشروطهفيPERMISSIONS.

## PHP معزول دون تشغيل التطبيق

- `python3 docs/13-testing/checks/review_packages_symbols.py --php /path/to/php --extension-dir /path/to/php/extensions` يقيس صياغة كل ملفات app والتصريحات المسماة، ويصالح بيانات Composer. يحتاج tokenizer مطابقًا لإصدار PHP؛ لا يحتاج Composer أو DB. لا يشغل محتوى التطبيق.
- `python3 docs/13-testing/checks/run_isolated_php_units.py A02 --php /path/to/php`؛ استبدل A02 بواحدة من A03 إلى A07. يحتاج PHP CLI 8.2 المتوافق، وتُمرر مكتباته المشتركة عند الحاجة من إعداد البيئة. لا تتصل الأداة بخدمات فعلية ولا تقرأ `.env` أو autoload.
- المصدر مثبت في allowlist على SHA الهدف، ويحمّل تعريفات class/trait مراجعة إلى عملية مستقلة. helper getAmount وحده يُستخرج في A06. بدائل قاعدة البيانات/HTTP/الإشعارات ليست التطبيق؛ كل نتيجة تحمل هذه الحدود. **exit1 الحالي مقصود للحفاظ على الاختبارات الفاشلة، ولا يعني نجاحها.** لا تغيّر المتوقع أو التطبيق لتصفير الفشل.
- `PYTHONDONTWRITEBYTECODE=1 python3 docs/13-testing/checks/review_warning_inventory.py` يسرد تحذيرات السجل كلها. `PYTHONDONTWRITEBYTECODE=1 python3 docs/13-testing/checks/security_evidence_bridge.py` يربط أدلة تدقيق SEC القائم ببلوبات Git ومواضع محددة؛ لا يشغل الترخيص/المثبت/الحذف أو ملفات الحالة.

هذه الأوامر لا تفوض migrations أو seeders أو queue أو cron، ولا تحل محل مختبر Laravel/DB/المتصفح أو قبول المنصة.

## فحص روابط Markdown والأقسام — A00-R03

شغّل `node docs/13-testing/checks/review_markdown_links.cjs` من جذر المستودع. يعتمد على marked **17.0.5** المتاح في بيئة Node، ويرفض إصدارًا آخر إلى حين مراجعة فرق المحلل. يستخدم نسخة github-slugger **2.0.0** مثبتة ومضمنة في مجلد checks/vendor، مع رخصتها وملف UPSTREAM.json وبصمات المصدر المطابقة؛لا تتغير تبعيات التطبيق. يتحقق من Markdown تحت docs وAGENTS، ويحل الروابط المرجعية والعناوين المكررة والعربية ويستثني الروابط داخل الكود،دون طلب أي URL أو تشغيل HTML/JS للتطبيق.

يعني `PASS_HEADING_FRAGMENT_MODEL` مطابقة العنوان في نموذج ساكن، وليس معاينة GitHub. أي `MISSING_FRAGMENT_CANDIDATE` أو رابط ناقص أو إحالة مرجعية غير محلولة يعيد exit1 ويحتاج مراجعة بشرية قبل التعديل. القيم الحرفية ذات الأقواس تُكتب ككود، ولا يُنشأ لها رابط مفترض. الروابط الخارجية ودلالات fragment في الملفات غير Markdown وخصائص HTML المعقدة واختبار القارئ المستقل ليست مقبولة تلقائيًا.

اختبارات الأداة الاصطناعية: `node --test docs/13-testing/checks/test_review_markdown_links.cjs`؛لا تختبر سلوك المتجر أو APIs أو الأموال. المصدر المثبت لخوارزمية العناوين: [github-slugger](https://github.com/Flet/github-slugger/tree/3461c4350868329c8530904d170358bca1d31448).

## مصالحة أعمدة القسائم — A01-R05

`PYTHONDONTWRITEBYTECODE=1 python3 docs/13-testing/checks/coupon_column_source.py` يستخرج أدلة المصدر ومرشحي المستهلكين لمجموعة coupons من الجرد المنقح السابق،ولا يقرأ صفوفSQLأو يشغل التطبيق. معاني الحقول في الناتج مواصفات مراجعة،والبحث اللفظي ليس graphكاملًا.

`python3 docs/13-testing/checks/run_coupon_model_unit.py --php /path/to/php` يشغلclassCouponالأصلية وحدها مع بدائلModel/Order/clock؛يحتاجPHPCLI8.2المتوافق ومكتباته. اختبار23حالةيثبتعقودًا محددة ولا يختبرDB أوLaravel أوseederأوHTTP. لا يغير أداة الوحدات السابقة ولا يحولPARTIALإلىقبولمرحلة.

## أعمدة وحراس KYC — A01-R06

`PYTHONDONTWRITEBYTECODE=1 python3 docs/13-testing/checks/kyc_column_source.py` يجمعDDLالمنقحومعاني17عمودًا ومرشحيالمستهلكينالمفصولينعنالأدلةالمقروءة،دونقيمSQLأوهويةعميل.

`python3 docs/13-testing/checks/run_kyc_contract_unit.py --php /path/to/php` يشغلعقودالحراسوالتقديموالقراربمصدرمثبتفقط،وبدائلذاكرةللطلباتوالنماذجوالتحققوالإشعار. مخرجاتexit1الفاشلةيجبأنتبقىمحفوظة؛لايُغيرالتطبيقأوالمتوقعلتجاوزها. fileUploadمحظور،لامستنداتأوAPI/DB/شبكةأوseed/queue/cron.6حالاترفضفاشلةمشروطةبسياسةكلنوعوآخرطلب؛ليستشهادةاستغلالحي.

## أعمدة الإدارة والسجل التشغيلي

`python3 docs/13-testing/checks/pending_admin_columns_source.py` يعيد دليل A01-R07 من Git وDDL المنقح: 14 عمودًا، 20 نطاق ملف، 11 مطابقة مصدرية. لا يقرأ INSERT أو ينفذ PHP/SQL/HTTP أو shell بدء التشغيل. النتيجة SOURCE_EVIDENCE فقط؛ توافر PHP السابق لا يفترض استمراره في بيئة أخرى. لا يغلق السجل الديناميكي أو القبول الوظيفي.

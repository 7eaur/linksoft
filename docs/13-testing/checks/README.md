# فحوص التوثيق
من جذر فرع التوثيق: `python3 docs/13-testing/checks/validate_docs.py`؛ لفهرس مرشحي الأثر: `python3 docs/13-testing/checks/validate_docs.py --impact 'ID'`. يعمل دون تطبيق أو DB أو شبكة. يفحص الحقول والمعرفات والـaliases والهوية المكررة والمراجع والسجل والحالة والحداثة المعلنة. المراجع غير المحلولة تحذيرات موثقة وليست نجاح اكتمال. لا يثبت صحة المعنى أو كل روابط Markdown أو الاعتماديات الديناميكية أو التغطية الفعلية؛ تحتاج مراجعة المصدر. لا CI إلزامي أو جدولة. التحقق عند كل دفعة وفق RESUME.


لاختبار معالجات التحديد فقط: `node docs/13-testing/checks/card_stock_selection_unit.cjs SHA OUTPUT_JSON`. يعمل دون شبكة أو PHP، ويستخدم jQuery/DOM/DataTable contract doubles مع أجسام معالجات المصدر الأصلية. يعيد exit1 عند إخفاق توقعات الوحدة؛ لا يحوّل الإخفاق المتوقع إلىPASS. المصدر الحالي يعطي7نجاحًا و4إخفاقات لكلSHA. هذا ليس اختبار DOM أوDataTables حقيقيًا أو قبولًا للصفحة، ولا فحصًا بصريًا. النتائج وحدود التغطية في TEST-MATRIX وadmin-card-code-list.md.


لمطابقة هويات دفعات المخزون واعتمادات محددة: `python3 docs/13-testing/checks/stock_dependency_source.py`. يقرأ Git والسجل فقط؛17توقعًا للمصدر/الهوية،لا اختبارتشغيل. المطلوب edge مستهلك→اعتماد،ولا تتحولإحالةنطاقتاريخي إلىاعتمادمنتج. تفسيرالنتائج فيcard-code-csv-dependencies.md؛نجاحالفاحص لايغلقالمستهلكينالديناميكيين أوCSV/DB.


لجردDDL دونDB: `python3 docs/13-testing/checks/ddl_source_census.py`؛ للفاحص: `python3 docs/13-testing/checks/test_ddl_source_census.py`. لا SQL execution أوmigration/seed. الأداة تستبعدصفوفINSERTوالقيمالنصيةغيرالفارغةوالـenum/CHECK/comments/sequence؛النتيجةمقامDDLالمحددلاالمخططالحي. أيDDLغيرمدعوم فيالملف يمنعنجاحالقياس.


لعقدمالكالدور: `python3 docs/13-testing/checks/role_owner_source_contract.py`؛يستخرجFKمنDDLالمثبتويطابقسلسلةguard/provider/writer/cleanupمنالمصدر. exit1 الحالييعنيFAIL_SOURCE_CONTRACT،لا نجاحناتجعنإعادةإنتاجتعارضمتوقع. لا حساباتأوDBأوqueueأوHTTP؛محدودبالمصدروافتراضعدموجودruntimeoverride،وشروطهفيPERMISSIONS.

# فحوص التوثيق
من جذر فرع التوثيق: `python3 docs/13-testing/checks/validate_docs.py`؛ لفهرس مرشحي الأثر: `python3 docs/13-testing/checks/validate_docs.py --impact 'ID'`. يعمل دون تطبيق أو DB أو شبكة. يفحص الحقول والمعرفات والـaliases والهوية المكررة والمراجع والسجل والحالة والحداثة المعلنة. المراجع غير المحلولة تحذيرات موثقة وليست نجاح اكتمال. لا يثبت صحة المعنى أو كل روابط Markdown أو الاعتماديات الديناميكية أو التغطية الفعلية؛ تحتاج مراجعة المصدر. لا CI إلزامي أو جدولة. التحقق عند كل دفعة وفق RESUME.


لاختبار معالجات التحديد فقط: `node docs/13-testing/checks/card_stock_selection_unit.cjs SHA OUTPUT_JSON`. يعمل دون شبكة أو PHP، ويستخدم jQuery/DOM/DataTable contract doubles مع أجسام معالجات المصدر الأصلية. يعيد exit1 عند إخفاق توقعات الوحدة؛ لا يحوّل الإخفاق المتوقع إلىPASS. المصدر الحالي يعطي7نجاحًا و4إخفاقات لكلSHA. هذا ليس اختبار DOM أوDataTables حقيقيًا أو قبولًا للصفحة، ولا فحصًا بصريًا. النتائج وحدود التغطية في TEST-MATRIX وadmin-card-code-list.md.

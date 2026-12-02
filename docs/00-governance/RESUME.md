# استئناف التحليل بين المحادثات
1. افتح فرع docs/security-operational-independence في 7eaur/linksoft لهذا التدقيق الأمني المستقل المفوض من المالك. اقرأ AGENTS.md ثم ANALYSIS-STATE.json وANALYSIS-PLAN.md وBASELINE.md وPROTOCOL.md وREGISTRY.md وCOMPREHENSIVE-AUDIT.md. لا تعتمد على ذاكرة المحادثة.
2. ثبت HEAD التوثيق وSHA النشر، قارن إن تغير الهدف، سجل diff والأثر في SOURCE-DELTA وعلّم المتأثر STALE، ولا تمح دليل نسخة أقدم.
3. اقرأ الوثائق المحددة في next_action والسجل ثم المصدر. نفذ دفعة مترابطة صغيرة مع تطبيق معايير الوظائف والتصميم والرحلات واللغة والإعدادات وDB ذات الصلة؛ لا تعد ما سبق. لا تعد تحليل نطاق مثبت إلا لفرق المصدر أو فجوة مبررة. عند نقص الدليل سجل UNKNOWN.
4. اكتب في المرجع الرسمي فقط، حدث السجل والاعتماديات وKNOWN-ISSUES والفهرس عند اللزوم. اربط IDs ولا تكرر المعلومات.
5. حدث ANALYSIS-STATE.json في نفس commit: last_batch/current_unit/next_action بمسارات ودوال/blocked/remaining_units. سجل CHANGELOG مختصرًا، ولا تكرر بيانات الحالة أو نتائج التغطية في ملفات أخرى. لا حجز أو جدولة أو طابور.
6. تحقق من IDs والحقول وحل المراجع وحدود النطاق؛ شغّل من جذر المستودع python3 docs/13-testing/checks/validate_docs.py؛ عند تعذر البيئة نفذ تحققًا مكافئًا وأعلن حدوده. لا تغير مسارات خارج docs وAGENTS. حفظ ذري مع expected HEAD وforce=false؛ إن تغير الرأس اقرأ الفرق وأعد الدمج دون overwrite.
7. أبلغ عن commit وما تحقق وما لم يتحقق وما التالي. لا تعديل التطبيق أو DB أو Railway ولا نشر أو أسرار أو بيانات عملاء. لا تبدأ من الصفر.

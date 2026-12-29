# Linksoft — تحليل فقط
ابدأ من docs/00-governance/RESUME.md وANALYSIS-STATE.json وANALYSIS-PLAN.md وREGISTRY.md وBASELINE.md وPROTOCOL.md. فرع الكتابة لهذا التدقيق docs/security-operational-independence وفق طلب المالك. فرع docs/change-history مرجع حوكمة موروث، والاستئناف الأمني من الحالة في هذا الفرع. السجل النشط docs/17-indexes/registry/*.jsonl؛ manifests القديمة تاريخية لا تحديث لها. وثق المصدر والمشاكل والأثر والإصلاح المقترح فقط. لا تعديل التطبيق أو DB أو Railway أو نشر. استأنف next_action ولا تكرر ما سبق إلا لفجوة أو فرق مصدر. حدّث السجل والحالة والوثائق وCHANGELOG في commit واحد مشروط بـHEAD، دون force. لا جدولة أو lease أو طابور أو أدوار. هذه القواعد تقدم على تعليمات تاريخية. لا أسرار أو بيانات عملاء في Git العام.

بوابة الجودة قبل الحفظ: python3 docs/13-testing/checks/validate_docs.py من جذر فرع التوثيق؛ عند تعذرها وثق تحققًا مكافئًا ولا تدع نجاح اختبار لم ينفذ.

معيار قبول شامل إلزامي لكل وحدة: docs/00-governance/COMPREHENSIVE-AUDIT.md؛ كل خاصية ودور ورحلة وتصميم وثيم ولغة وعنصر وإعداد وجدول وحقل ومستهلك؛ لا تكتفِ بتحليل backend ولا تدّع نجاحًا بصريًا أو وظيفيًا بلا اختبار.

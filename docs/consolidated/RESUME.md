# نقطة الاستكمال — فرع التطوير الموحّد

**ابدأ من هنا في كل جلسة.** اقرأ [AGENTS](../../AGENTS.md) و[STATE](STATE.json) و[سجل المشاكل](ISSUE-REGISTER.md) و[خريطة الطريق](ROADMAP.md). ثبت رأس الفرع فعليًا قبل أي عمل.

## آخر الدفعات
- التحليل: A14-L10N-10 عند `64c937040b1a5369318c2dda4f96a3357daab2a8`، next_action: A14-RUNTIME-ACCEPTANCE، هدفه التاريخي `b405dd9107583929ea280e091a945f0ced4ccba8`.
- الأمن: SEC-AUDIT-B11 عند `119e6463c94efeaa2a00d4c31263640cf47fde68`، next_action: SEC-AUDIT-B12 (مصالحة الموجه ومحولات الدفع والأدلة الباقية)، اقرأ [حالة الأمن الكاملة](../../reference-snapshots/security/docs/00-governance/ANALYSIS-STATE.json).
- Dot: `480730bc174006b72a2cb9e69cd0d343ff932a3b`، BIL-01 إلى BIL-29 مثبتة في نطاق المختبر؛ آخر دفعة BIL-30 فشلت عند admin-upload (22 ديسمبر).
- التجميع: C00 — لم تُعدل ملفات التطبيق أو workflow أو Docker أو Railway؛ هذه نقطة التسليم وليست قبولًا هندسيًا.

## المهمة التالية C01
1. اقرأ [BIL-30](../localization/bilingual-evidence/BIL-30.md)، [سجل التشغيل](https://github.com/7eaur/linksoft/actions/runs/51112344057) و[شروط القبول](../localization/BILINGUAL-RELEASE-CHECKLIST.md).
2. راجع `railway/tests/staging-image.sh` و`railway/tests/staging-image-upload.cjs` و`railway/tests/staging-image-fixture.php` والمشغل. الفشل أوسع من مجرد HTTP؛ حدد سببًا قابلاً لإعادة الإنتاج ولا ترقيع.
3. اطلب/استخدم مختبر Docker معزولًا ببيانات اصطناعية ومجلد وDB مؤقتين. لا تشغيل على إنتاج. المشغل التاريخي مقيد بفرع Dot؛ لا تحرّكه أو تغيّر الأصل. عند تفويض التنفيذ جهّز اختبارًا مستقلاً لهذا الفرع دون أسرار أو نشر.
4. أثبت مراحل البناء، الترحيل والاستعادة، رفض غياب قرص، AR/EN، upload، hash/WebP/DB، replacement وحالة الصورة الغائبة. وثّق كل مرحلة PASS/FAIL/NOT_RUN، والأثر والحدود.
5. تابع C02 بمصالحة [فرق المصدر](SOURCE-DELTA.md)، ثم الخطة. واصل مسار SEC-AUDIT-B12 في مهمة دفاعية منفصلة. لا تعد إلى البداية.

## قاعدة نهاية كل دفعة
ثبّت SHA، حدث هذه النقطة وSTATE وISSUE-REGISTER وCHANGELOG في commit واحد، واربط دليل الاختبار ومواضع المصدر. لا تعديل سجلات اللقطات. لا دمج أو نشر أو ترحيل إنتاج إلا بطلب صريح.

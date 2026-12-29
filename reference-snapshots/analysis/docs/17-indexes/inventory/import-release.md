# FILE:.github/workflows/import-release.yml
T1 | VERIFIED-SOURCE | d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T07:00:00Z
[المصدر](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/.github/workflows/import-release.yml)؛ blob 8e0ee73117a6b6a2f1a3b90325bdf54a7d6171f1، 3424 bytes، 75 سطرًا حسب النص المقروء؛ YAML مملوك للمشروع. الشجرة .github كاملة (truncated=false)، ملف واحد داخل workflows.
- 1–12: تعريف workflow يدوي أو push إلى main عند تعديل الملف، صلاحية contents:write، Ubuntu، مهلة 20 دقيقة، checkout v4. المستهلك GitHub Actions وليس تطبيق Laravel.
- 13–20: تنزيل أصل الإصدار v1.0.0 عبر gh باستخدام رمز GitHub المؤقت (اسم فقط)، تحقق SHA256؛ فشل الأمر يوقف shell.
- 21–40: Python extract(archive,root)، المدخل مسار ZIP ومجلد الهدف، المخرج ملفات محلية؛ رفض وجود project مسبقًا، والمسارات المطلقة أو traversal أو .git أو backslash أو symlink؛ إنشاء المجلدات ونسخ البيانات. الاستثناء يوقف المهمة.
- 41–60: توسعة الأرشيفات المتداخلة حتى ثلاث دورات، ضمن عمق مسار محدد، تجاوز الوجهة الموجودة، حذف ZIP الكبير بعد استخراج ناجح؛ عد الملفات.
- 61–67: فحص ملفات كبيرة وإيقاف قبل commit عند تجاوز الحد المحدد.
- 68–75: ضبط هوية bot، git add -f project، commit ثم push إلى main. أثر خارجي على Git فقط عند تشغيل workflow؛ لا DB أو API تطبيق أو cache. لا تشغيل في هذه الدراسة.
الاعتماديات: GitHub release asset، gh، sha256sum، Python stdlib، git، صلاحية كتابة الفرع. التغيير يمس استيراد المصدر لا تشغيل المتجر؛ تحقق مع T5 من عدم إدخال أسرار أو بيانات حقيقية عند الاستيراد. اختبارات: NOT TESTED؛ مراجعة مصدر فقط. لا ضمان نجاح الاستيراد أو سلامة الأرشيفات الحية.

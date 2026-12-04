# جرد الملفات — T1
d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T07:00:00Z | PARTIAL
[جرد الجذر](../17-indexes/inventory/batch-001.csv): 3 ملفات مباشرة. [جرد .github](../17-indexes/inventory/import-release.md): ملف واحد موثق، الشجرة غير مبتورة. [الأشجار المتبقية](../17-indexes/inventory/pending-trees.csv): docs وproject وrailway. الإجمالي غير معلوم؛ لا قراءة للأسرار.


## A01-R01 — المقام الكامل للملفات وفروق المصدر، 2026-12-04 UTC
تصحيح وصفي للتقرير التاريخي أعلاه: لم يعد إجمالي الملفات مجهولًا. [قياسات قابلة للإعادة](../17-indexes/inventory/A01-measurements.json) و[الفاحص](../13-testing/checks/source_inventory.py) يقرآن Git فقط دون التطبيق أو SQL أو بيانات إنتاج. أب الدفعة `019e553a352feaee76a8d50f7d5a960cd20a130d`.

| النسخة | ملفات متعقبة كاملة | app PHP | ملفات مرتبطة بوثيقة FILE/VIEW قائمة | ملفات قيس عدد أسطرها | مرشحو الرموز (ليست AST) |
|---|---:|---:|---:|---:|---:|
| baseline d166a513 | 54283 | 305 | 854 | 890 | 1668 |
| target b405dd91 | 54320 | 305 | 858 | 901 | 1674 |
| observed 55e28659 | 54324 | 305 | 862 | 903 | 1674 |

[جرد baseline CSV مضغوط](../17-indexes/inventory/A01-baseline-files.csv.gz): صف واحد لكل مسار، Git mode/type/bytes/blob SHA، classification من المسار، line result، وروابط الوثائق المسجلة حيث توجد. ملفات SQL والمسارات الحساسة metadata فقط، دون نسخ محتوى أو قيمة. 332 مسارًا metadata-only؛ بقية الملفات خارج مجموعة المصدر المقيسة تحمل NOT_MEASURED صراحة، لا EXCLUDED. إسناد وثيقة لا يثبت توثيق جميع الدوال.

[فرق baseline→target](../17-indexes/inventory/A01-baseline-target.csv):48 ملفًا (37A/11M)؛ [فرق target→observed](../17-indexes/inventory/A01-target-observed.csv):12 (4A/8M). لإعادة بناء جرد target طبّق فرق48 على baseline، ثم فرق12 للمرصود. كل صف فرق يحمل metadata كاملة للنسخة الجديدة وprevious_blob_sha؛ لا ملفات محذوفة في هذين الفرقين. تحقق التطابق الحرفي لكل مدخل ومود وحجم وhash مع الشجرة النهائية في الحالتين؛ لا نقل target ولا ادعاء نشر حي. تكمل [SOURCE-DELTA](../14-audit/SOURCE-DELTA.md) ولا تستبدل تحليله.

[مرشحو رموز PHP](../17-indexes/inventory/A01-php-symbol-candidates.csv.gz) لكل305 app PHP في النسخ الثلاث: اسم/نوع/سطر/hash. القياس lexical للنمط class/interface/trait/enum/function المسمى؛ قد يطابق تعليقًا أو نصًا، ولا يشمل closures أو الرموز خارج app؛ **المقام الحقيقي للرموز غير محسوم**. لا تسجل المرشحات كرموز VERIFIED، ولا تساوِ1668/1674 عدد الدوال الفعلي.

على target:51271 مسار vendor/node_modules،1900 assets،193 runtime/cache،305 application_logic،26 docs،625 أخرى غير محسومة الأصل. التصنيف من المسار لا يثبت التأليف/الرخصة أو سلامة المحتوى. فهرس composer السابق236 صفًا يطابق عدد lock (198 إنتاج/38 تطوير)، وكل حزمة في lock تحمل license metadata؛ لا تدقيق التزامات قانونية أو vulnerabilities أو كل third-party assets.

A01 قبل/بعد PARTIAL: جرد مسارات وmetadata مكتمل في المقام المحدد؛ بقيت أسطر الملفات الأخرى وتصنيف الأصل والرموز AST وجميع تفاصيل الوظائف والمستهلكين والرخص والأرشيفات/مصدر الهاتف. 854/858/862 روابط وثائق فقط لا VERIFIED_SOURCE. لا إغلاق ولا نسبة تغطية مشروع.

## A01-R02 — استكمال مقام ملف SQL من تعريفاته
جرد [install.sql](../03-database/TABLES.md#a01-r02--المقام-الكامل-لتعريفات-installsql-ومصالحة-السجل) منDDL فقط:59جدولًا/764عمودًا و117ALTER؛لاصفوفبياناتمصدرّة. blobمتطابقبينالنسخالثلاث،ولميفسّرالفاحصمسارmigrationsأوالإنتاج. بقيتA01PARTIAL؛استكملالسجل11DB/125COLUMN دوناعتبارجردmetadataاكتمالًاوظيفيًا.

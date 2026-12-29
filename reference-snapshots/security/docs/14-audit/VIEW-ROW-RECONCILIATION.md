# مطابقة فهرس Blade — T5

baseline d166a513988abce8b705de057665f63a3fe04e70 | HEAD 91313617dde5ece54ba182f53cea8668633022fe | run T5-20261130T034413Z-views | UTC 2026-11-30T03:45:09.091Z | VERIFIED للمطابقة السجلية فقط.

433 قالب Blade في الجرد الثابت؛ 433 صف view في T3؛ 433 مطابقًا في المسار/ID/SHA baseline/المالك؛ 0 مفقود؛ 0 مخالف؛ 0 مكرر؛ 428 دليل blob مطابق حرفيًا؛ 428 دون dependency_ids؛ الحالات {"PARTIAL":25,"PENDING":408}.

المصدر: [جرد resources](https://github.com/7eaur/linksoft/blob/91313617dde5ece54ba182f53cea8668633022fe/docs/17-indexes/machine/resources.csv) المبني على شجرة Git غير مبتورة 9e219f7a8ffaa8c1accafecbd7ff0bee726822f2؛ [manifest T3](https://github.com/7eaur/linksoft/blob/91313617dde5ece54ba182f53cea8668633022fe/docs/17-indexes/manifest-T3.csv). تحليل CSV مع الاقتباسات، مقارنة مجموعة المسارات وID والمالك وbaseline، ومقارنة حقل الدليل بالـblob عند التطابق الحرفي. عدم التطابق الحرفي قد يكون إحالة URL أو دليلًا مركبًا، وليس فسادًا مثبتًا. لم نعد قراءة كل blob؛ هذا ليس تحققًا دلاليًا أو اختبار عرض.

## التوزيع
| المجلد | العدد | الحالات |
|---|---:|---|
| admin | 181 | {"PARTIAL":12,"PENDING":169} |
| banned.blade.php | 1 | {"PARTIAL":1} |
| components | 2 | {"PARTIAL":2} |
| email | 1 | {"PENDING":1} |
| empty.blade.php | 1 | {"PARTIAL":1} |
| errors | 6 | {"PENDING":6} |
| failed.blade.php | 1 | {"PARTIAL":1} |
| instruction-page.blade.php | 1 | {"PARTIAL":1} |
| layouts | 2 | {"PARTIAL":1,"PENDING":1} |
| mobile-payment | 7 | {"PENDING":7} |
| payment | 17 | {"PENDING":17} |
| plugins.blade.php | 1 | {"PARTIAL":1} |
| seo.blade.php | 1 | {"PARTIAL":1} |
| success.blade.php | 1 | {"PARTIAL":1} |
| themes | 210 | {"PENDING":207,"PARTIAL":3} |

## الفجوات
- missing: []
- mismatches: []
- duplicates: []
- 428 صف بلا dependency_ids؛ مطلوب ربط المكونات المشتركة والمستهلكين وعقود المدخلات/المخرجات والحراس. لا يعني أن التبعيات غير موجودة في الكود.
- 0 صفوف غير view خارج مقام هذه المطابقة. لا قبول عام ولا اختبارات تشغيلية.

التالي: تدقيق المستهلكين ومصفوفة الأثر، مع إبقاء T5-G003/G008 مفتوحة.

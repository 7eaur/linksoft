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

## A08-N01 — مصالحة الشجرة الحالية مع السجل النشط
2026-12-03 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8 | parent 26e011083e4dcc06dbe69e7ce539f7ea86b8601f | PARTIAL، تحقق هوية مسار/blob فقط.
شجرة resources `a870617b1b627222021cf63b85d27f5399c79186` (585 entries شاملة directories، غير مبتورة)، views `95ce0b34e8cd282c16847532b700f4ca8f690fd8` (433 blob)، [مرجع الشجرة](https://github.com/7eaur/linksoft/tree/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views). طابقت جميع الأجزاء الخمسة view-01..05: 433 ID/path فريدة؛ missing=0، extra=0. 351 evidence_ref عبارة عن blob SHA حرفي، 351/351 مطابق للهدف؛ 82 دليل مركب/غير hash حرفي لم تُقارن بهذه الطريقة. لا ترقي freshness أو status لمجرد تطابق الهوية. 
| الحالة | العدد |
|---|---:|
| PARTIAL | 129 |
| PENDING | 304 |
| CURRENT | 94 |
| UNRECONCILED | 334 |
| STALE | 5 |
STALE: admin/user_management/list، themes/dark/layouts/app، themes/light/partials/style، themes/light/sections/light_exclusive_card وlight_top_up؛ احتفظ بها وفق SOURCE-DELTA، لا نقل target أو اعتبارها مطابقة للـobserved. [فرق المصدر](SOURCE-DELTA.md).
97 قالبًا مرشحًا لـpartials/layouts/components/email وفق المجلد فقط؛ يحتاج التحقق من @extends/@include/route/dynamic composition. المقامات PAGE/UI-ELEMENT/consumers لا تزال UNKNOWN؛ لا نسب اكتمال تخمينية. لا تعديل صفوف VIEW في هذه الدفعة.

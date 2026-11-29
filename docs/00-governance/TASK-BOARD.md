# سجل المهام الخمس — جدولة متكررة
الطلب: كل مهمة مرة في الساعة، بتوقيت اليمن Asia/Aden، على الدقائق 00/12/24/36/48. بدء الدورة من 29 نوفمبر 2026 الساعة 04:00. تحقق من جدولة الخدمة الفعلية؛ هذا الجدول يصف الخطة وليس دليل تنفيذ. مواعيد البدء ليست ضمانًا لانتهاء السابق؛ اتبع RESUME-PROTOCOL وSTATE-SCHEMA. خط الأساس d166a513988abce8b705de057665f63a3fe04e70 ثابت. دراسة وتوثيق فقط. لا توقف أو تعيد ضبط مهمة أخرى. حالة كل مهمة في checkpoint الخاص بها لا في صف يدوي يتقادم.
| ID | التكليف | الدقيقة كل ساعة | حالة/نقطة الاستئناف |
|---|---|---:|---|
| T1 | [البنية والملفات وقاعدة البيانات](tasks/01-foundation.md) | :00 | [checkpoint](state/T1/checkpoint.json) / [تقرير](results/T1.md) |
| T2 | [الباكند والمنطق التجاري](tasks/02-backend.md) | :12 | [checkpoint](state/T2/checkpoint.json) / [تقرير](results/T2.md) |
| T3 | [الواجهات والمكونات والإعدادات](tasks/03-frontend.md) | :24 | [checkpoint](state/T3/checkpoint.json) / [تقرير](results/T3.md) |
| T4 | [API والتكاملات والأمان](tasks/04-contracts.md) | :36 | [checkpoint](state/T4/checkpoint.json) / [تقرير](results/T4.md) |
| T5 | [المراجعة والتغطية والربط](tasks/05-acceptance.md) | :48 | [checkpoint](state/T5/checkpoint.json) / [تقرير](results/T5.md) |

تنسيق الدفعات حسب [تشغيل الوحدات](TEAM-WORKFLOW.md) و[سجل التسليم](team/queue.json). أوقات المهام فرص تشغيل، وتحدد التسليمات المحفوظة الوحدة الجاهزة لكل دور.

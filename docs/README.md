# قاعدة المعرفة الهندسية — Linksoft
مرجع قابل للتنقل حسب مهمة المطور، لا كتيب عام. الحالة الحالية: هيكلية وقوالب وخمس تكليفات جاهزة؛ الدراسة التفصيلية لم تنفذ بعد. المصدر المثبت في BASELINE.md. ابدأ من [AGENTS](../AGENTS.md)، [البروتوكول](00-governance/PROTOCOL.md)، [الجدول](00-governance/TASK-BOARD.md)، [قوالب التوثيق](00-governance/TEMPLATES.md).
السجلات الأصلية المعتمدة لا تُنسخ ولا تُستبدل: [CHANGELOG](CHANGELOG.md)، [KNOWN-ISSUES](KNOWN-ISSUES.md)، [LOCALIZATION-SYSTEM](LOCALIZATION-SYSTEM.md)، [PROJECT-ROADMAP](PROJECT-ROADMAP.md). مقترحات وقرارات وديون تقنية في 15-history و16-roadmap. فهارس 17-indexes هي مدخل الوصول حسب الملف والدالة والصفحة والجدول والمسار والسيناريو والمكون.
- [01-project-overview](./01-project-overview/README.md) — المشروع والمميزات والأدوار والحدود والرحلة العامة (T1)
- [02-architecture](./02-architecture/README.md) — المعمارية والتقنيات والاعتماديات وطبقات التنفيذ (T1)
- [03-database](./03-database/README.md) — المخطط، ERD، كيان وجدول وحقل وعلاقة وقواعد تخزين (T1)
- [04-modules](./04-modules/README.md) — الوحدات والملفات والدوال ومنطق الأعمال وCRUD (T2)
- [05-pages](./05-pages/README.md) — جميع الصفحات حسب الدور والثيم ومدخلاتها ومخرجاتها (T3)
- [06-components](./06-components/README.md) — المكونات المشتركة الأمامية والخلفية وreverse dependency/impact (T3 (واجهة)، T2 (خلفية))
- [07-scenarios](./07-scenarios/README.md) — سيناريوهات الاستخدام والتدفقات والحالات والتسلسل (T2 (أعمال)، T3 (واجهة)، T4 (تكامل))
- [08-business-rules](./08-business-rules/README.md) — الأسعار والخصومات والحالات والمخزون والرصيد والمنطق التجاري (T2)
- [09-settings](./09-settings/README.md) — سجل الإعدادات القابلة وغير القابلة للتعديل من الإدارة (T3)
- [10-integrations](./10-integrations/README.md) — API التطبيق وAJAX/webhooks والمزودون وعقود البيانات (T4)
- [11-security](./11-security/README.md) — الأدوار والصلاحيات والملكية والمخاطر الدفاعية (T4)
- [12-infrastructure](./12-infrastructure/README.md) — Railway وDocker وMySQL والتخزين والروابط والبيئة والتشغيل (T1 (بنية)، T4 (jobs))
- [13-testing](./13-testing/README.md) — الاختبارات والمصفوفات والأدلة وRegression (T5)
- [14-audit](./14-audit/README.md) — تغطية ومراجعة وتحقق متقاطع والمشكلات غير المحلولة (T5)
- [15-history](./15-history/README.md) — التغييرات والقرارات والديون التقنية؛ السجلات الأصلية أعلى docs (T5)
- [16-roadmap](./16-roadmap/README.md) — اقتراحات التطوير وترتيبها دون تنفيذ (T5)
- [17-indexes](./17-indexes/README.md) — فهارس المسارات والملفات والدوال والصفحات والجداول والعلاقات (T1–T5 (ملفات منفصلة))

## الذاكرة والمتابعة المتكررة
[خريطة ملفات المعرفة وملاكها](00-governance/REGISTRY-MAP.md) | [بروتوكول الاستئناف](00-governance/RESUME-PROTOCOL.md) | [عقد الحالة](00-governance/STATE-SCHEMA.md) | [حالات المهام الخمس](00-governance/TASK-BOARD.md). الملفات مهيأة للتعبئة، وليست نتائج مكتملة. اقرأ سجل الحالة والـmanifest بدل إعادة جرد المصدر في كل مرة.

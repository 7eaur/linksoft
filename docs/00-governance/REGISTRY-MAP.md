# خريطة الملفات الثابتة وملاكها
هذه الملفات نقاط دخول حقيقية، تُملأ بالبيانات الموثقة تدريجيًا. لكل ملف مالك؛ لا تتكرر الحقائق بين الملفات. يمكن إضافة ملفات تفصيلية تحت مجلد الملف وتربط بالفهرس. لا يحسب الهيكل أو الصفوف الفارغة توثيقًا. سجلات المشروع الأصلية CHANGELOG.md وKNOWN-ISSUES.md وLOCALIZATION-SYSTEM.md وPROJECT-ROADMAP.md لا تُنسخ؛ سجلات 15-history/DECISIONS.md وTECHNICAL-DEBT.md و16-roadmap/PROPOSALS.md تدمج بإشراف T5. كل مهمة تكتب state/Tn وmanifest-Tn وresults/Tn.

| الملف | المالك | الغرض |
|---|---|---|
| [01-project-overview/FEATURES.md](../01-project-overview/FEATURES.md) | T1 | المميزات الفعلية والأدوار والحدود ومدخلات كل ميزة |
| [01-project-overview/ROLES.md](../01-project-overview/ROLES.md) | T1 | الأدوار المعلنة والمثبتة؛ الصلاحيات الدقيقة في T4 |
| [02-architecture/TECH-STACK.md](../02-architecture/TECH-STACK.md) | T1 | التقنيات والإصدارات والاعتماديات والتراخيص |
| [02-architecture/FILE-CATALOG.md](../02-architecture/FILE-CATALOG.md) | T1 | فهرس ملفات المصدر ومقاييسها وتصنيفها؛ التفاصيل الرمزية T2/T3/T4 |
| [02-architecture/REQUEST-LIFECYCLE.md](../02-architecture/REQUEST-LIFECYCLE.md) | T1 | مخططات المعمارية والطلب والاستجابة والتدفقات العامة |
| [03-database/TABLES.md](../03-database/TABLES.md) | T1 | جميع الجداول والحقول والمفاتيح والفهارس والقيود وقيم الحالات |
| [03-database/ENTITIES-RELATIONS.md](../03-database/ENTITIES-RELATIONS.md) | T1 | الكيانات والعلاقات الحقيقية والمنطقية وقارئية وكاتبو الحقول |
| [03-database/ERD.md](../03-database/ERD.md) | T1 | مخطط ERD شامل ومخططات فرعية موثقة |
| [04-modules/MODULE-CATALOG.md](../04-modules/MODULE-CATALOG.md) | T2 | كل وحدة ومكون خلفي ودواله ومسؤولياته وسيناريوهاته |
| [04-modules/FILE-DETAILS.md](../04-modules/FILE-DETAILS.md) | T2 | فهرس وثائق كل ملف خلفي ودالة وكتلة كود |
| [05-pages/PAGE-CATALOG.md](../05-pages/PAGE-CATALOG.md) | T3 | كل صفحة وإجراء وحقل ودور وثيم وعقد الإدخال والإخراج |
| [06-components/backend/COMPONENTS.md](../06-components/backend/COMPONENTS.md) | T2 | المكونات الخلفية المشتركة وجميع مستهلكيها |
| [06-components/frontend/COMPONENTS.md](../06-components/frontend/COMPONENTS.md) | T3 | المكونات الأمامية المشتركة والـlayouts والـCSS/JS وأماكن الاستخدام |
| [06-components/IMPACT-MATRIX.md](../06-components/IMPACT-MATRIX.md) | T5 | مصفوفة مجمعة لأثر تعديل أي مكون على الصفحات والسيناريوهات والعقود |
| [07-scenarios/business/SCENARIOS.md](../07-scenarios/business/SCENARIOS.md) | T2 | سيناريوهات الأعمال والمنتجات والطلبات والمخزون والمحفظة وكل حالات الفشل |
| [07-scenarios/ui/SCENARIOS.md](../07-scenarios/ui/SCENARIOS.md) | T3 | سيناريوهات التصفح والإدارة والنماذج والأزرار والتفاعل |
| [07-scenarios/integrations/SCENARIOS.md](../07-scenarios/integrations/SCENARIOS.md) | T4 | سيناريوهات API والمزودين والإشعارات والتكاملات |
| [08-business-rules/RULES.md](../08-business-rules/RULES.md) | T2 | الشروط التجارية والمعادلات والأسعار والحدود وانتقالات الحالة |
| [09-settings/SETTINGS-REGISTRY.md](../09-settings/SETTINGS-REGISTRY.md) | T3 | كل إعداد وموضع تعديله ومصدره وتأثيره وما لا يمكن تغييره من اللوحة |
| [10-integrations/API-CONTRACTS.md](../10-integrations/API-CONTRACTS.md) | T4 | عقود بيانات التطبيق وWeb AJAX والطلبات والاستجابات |
| [10-integrations/PROVIDERS.md](../10-integrations/PROVIDERS.md) | T4 | المزودون والتكاملات الخارجية الفعلية أو غير المكتملة |
| [11-security/PERMISSIONS.md](../11-security/PERMISSIONS.md) | T4 | مصفوفة أدوار وصلاحيات وملكية وحماية المدخلات |
| [12-infrastructure/foundation/RUNTIME.md](../12-infrastructure/foundation/RUNTIME.md) | T1 | البنية التحتية والخدمات والنطاقات والروابط والتخزين والنشر |
| [12-infrastructure/jobs/JOBS-SCHEDULER.md](../12-infrastructure/jobs/JOBS-SCHEDULER.md) | T4 | كل job/cron وتوقيته ومدخلاته ومخرجاته وتبعياته وآثاره |
| [13-testing/TEST-MATRIX.md](../13-testing/TEST-MATRIX.md) | T5 | مصفوفة حالات الاختبار والأدلة والتغطية |
| [14-audit/COVERAGE.md](../14-audit/COVERAGE.md) | T5 | مراجعة التغطية الكاملة والمقامات والفجوات |
| [14-audit/GAPS.md](../14-audit/GAPS.md) | T5 | طلبات التغطية المتقاطعة الموجهة للمهام المالكة |
| [17-indexes/MASTER-INDEX.md](../17-indexes/MASTER-INDEX.md) | T5 | فهرس واحد للانتقال من أي ملف أو صفحة أو جدول أو عقد إلى التوثيق |

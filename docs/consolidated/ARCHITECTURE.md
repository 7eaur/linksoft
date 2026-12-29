# خريطة المعمارية والمراجع — Linksoft

## المصدر الجاري
- التطبيق Laravel/PHP: `project/project/`، ومجلدات `app/Http` و`app/Models` و`app/Services` و`app/Traits` و`routes/`.
- الواجهات Blade والثيمات والأصول والقاموس: `resources/views/` و`resources/lang/` و`assets/` داخل التطبيق.
- قاعدة التثبيت: `project/SQL/install.sql`، وترحيلات التطبيق في `project/project/database/migrations/`. لا تستورد dump على قاعدة موجودة.
- Dockerfile و`railway/` مسؤولان عن صورة التشغيل والتخزين وإعداد المختبر. لا يفترض أن نجاح صورة Docker يثبت التشغيل الإنتاجي.
- مصدر التطوير المثبت: `480730bc174006b72a2cb9e69cd0d343ff932a3b`؛ لا تنسب ملفات قديمة إلى المصدر الجاري دون مقارنة.

## المراجع حسب المجال

| المجال | المرجع |
|---|---|
| الوظائف والأدوار | [خصائص النظام](../01-project-overview/FEATURES.md) · [الأدوار](../01-project-overview/ROLES.md) |
| المعمارية وحركة الطلب | [المعمارية](../02-architecture/README.md) · [حركة الطلب](../02-architecture/REQUEST-LIFECYCLE.md) · [فهرس الملفات](../02-architecture/FILE-CATALOG.md) |
| البيانات والعلاقات | [الجداول](../03-database/TABLES.md) · [ERD](../03-database/ERD.md) · [العلاقات](../03-database/ENTITIES-RELATIONS.md) |
| الوحدات والصفحات والمكونات والسيناريوهات | [الوحدات](../04-modules/) · [صفحات](../05-pages/) · [مكونات](../06-components/) · [سيناريوهات](../07-scenarios/) · [قواعد العمل](../08-business-rules/) |
| الإعدادات والتكاملات | [الإعدادات](../09-settings/) · [عقود API](../10-integrations/API-CONTRACTS.md) · [مقترح تعدد المزودين](../16-proposals/multi-provider-topup-architecture.md) |
| اللغتان | [نظام اللغة](../LOCALIZATION-SYSTEM.md) · [تسليم Dot](../16-proposals/DOT-LINKSOFT-BILINGUAL-HANDOFF-AR.md) · [BIL-01–30](../localization/BILINGUAL-RESUME.md) |
| أمن النظام | [التحليل العام](../11-security/) · [الاستقلال التشغيلي](../../reference-snapshots/security/docs/11-security/OPERATIONAL-INDEPENDENCE.md) · [الاتصالات](../../reference-snapshots/security/docs/10-integrations/SECURITY-EXTERNAL-CONNECTIONS.md) |
| التشغيل والاختبارات | [البنية التحتية](../12-infrastructure/) · [مصفوفة الاختبار](../13-testing/TEST-MATRIX.md) · [القبول](../14-audit/FINAL-ACCEPTANCE.md) |
| الفهارس | [الفهرس الرئيسي](../17-indexes/MASTER-INDEX.md) · [السجل العام](../17-indexes/registry/) · [السجل الأمني المحفوظ](../../reference-snapshots/security/docs/17-indexes/registry/security-01.jsonl) |

## القاعدة
كل ملاحظة مع SHA ومسار ورمز/سطر ودليل وحالة. قد تكون الأدلة من مصدر قديم؛ اقرأ [فرق المصدر](SOURCE-DELTA.md) قبل الاعتماد، ولا تنقل CURRENT التاريخية إلى المصدر الجاري. معيار التغطية الشاملة: [COMPREHENSIVE-AUDIT](../00-governance/COMPREHENSIVE-AUDIT.md).

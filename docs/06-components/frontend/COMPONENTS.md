# المكونات الأمامية المشتركة والـlayouts والـCSS/JS وأماكن الاستخدام

المالك: T3 | المصدر: d166a513988abce8b705de057665f63a3fe04e70 | الحالة: PREPARED — لا نتائج فحص حتى الآن.

حقول السجل الإلزامية (بالإضافة لترويسة TEMPLATES): `component_id,path,props,events,consumers,overrides,impact,tests`.

## السجلات الموثقة
لا توجد سجلات بعد. أضف سجلات ثابتة المعرف مرتبطة بالمصدر وأرقام الأسطر والأدلة؛ استخدم ملفات تفصيلية عند طول السجل واربطها هنا. لا تستبدل معلومات أخرى أو تعتبر هذا القالب نتيجة.

## دفعة 01 — PARTIAL
[القوالب المشتركة والأغلفة](root-views-batch-01.md): seo/plugins/locale-styles ومستهلكوها المثبتون جزئيًا.

## دفعة 02 — PARTIAL
[غلاف مصادقة الإدارة](../../05-pages/admin-auth-batch-02.md): login/email/reset مستهلكون مثبتون؛ locale وtoggle وtheme.

## CARDS-STOCK-02 — PARTIAL
[T3-C-CODE-CREATE / EXPORT / IMPORT / BULK](../../05-pages/admin-card-code-lifecycle.md): IDs، selectors، أحداث، تبعيات page-header وdelete-modal وlayout ومصفوفة أثر محلية. بقية مستهلكي delete-modal والأصول معلقة.

## CARDS-STOCK-02 — تكملة
[T3-C-ADMIN-FILTER-JS / T3-C-DELETE-MODAL / T3-C-LOCALE-CSS / T3-ASSET-CODE-SAMPLE](card-code-dependencies.md): العقود والأثر والأصول المثبتة، reverse consumers غير مكتملة.

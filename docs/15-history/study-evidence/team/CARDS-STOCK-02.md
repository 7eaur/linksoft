> سجل تاريخي محفوظ من الدراسة السابقة؛ تعليمات تشغيل المهام الواردة فيه ملغاة منذ 2026-12-01. المرجع الحالي: [تقدم التحليل](../../../00-governance/ANALYSIS-PROGRESS.md).

# نطاق دفعة دورة أكواد البطاقات

المعرف CARDS-STOCK-02، المالك T1، التشغيل T1-20261129T213927Z-pilot، مرجع المصدر `d166a513988abce8b705de057665f63a3fe04e70`. جرد مصدري محدد لـ6 تعريفات مسار ضمن [مجموعة الإدارة](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/routes/module/admin-module.php#L123-L135).

| المسار ضمن مجموعة `cardServiceCode` | نقطة الدخول |
| --- | --- |
| `store` | [إنشاء الأكواد](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L107-L124) |
| `multiple/status-change` | [تغيير الحالة الجماعي](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L141-L159) |
| `multiple-delete` | [الحذف الجماعي](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L126-L139) |
| `export` | [تصدير CSV](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L161-L172) |
| `sample` | [تنزيل النموذج](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L174-L181) |
| `import` | [استيراد CSV](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Controllers/Admin/Module/CardServiceCodeController.php#L183-L201) |

تتعقب T2 علاقة `CardService` بالأكواد واعتماديات الاستيراد والتصدير، وتحدد مدخلات الإنشاء ومسار تغيّر الحالة. تتعقب T3 نوافذ القالب `admin.card.code.create-modal` و`admin.card.code.export-import-modal` وأحداث الواجهة الجماعية في [قالب القائمة](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/resources/views/admin/card/code/index.blade.php#L347-L511). بعدها توثق T4 العقود وحدود التحقق والصلاحية، وتطابق T5 المراجع والأثر. لا يشمل التسليم شراء البطاقة أو تسليم الكود للعميل أو فحص بيانات فعلية. يبدأ العمل بالتوثيق من المصدر.

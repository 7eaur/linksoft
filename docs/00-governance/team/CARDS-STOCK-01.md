# نطاق دفعة أكواد البطاقات: القائمة والبحث

المعرف CARDS-STOCK-01. المالك T1. المصدر الثابت [d166a513](https://github.com/7eaur/linksoft/tree/d166a513988abce8b705de057665f63a3fe04e70). الحالة VERIFIED-SOURCE لحصر حدود الدفعة. الاختبار التشغيلي NOT TESTED.

| العنصر | نطاق القراءة |
| --- | --- |
| المسارات والصلاحية | `project/project/routes/module/admin-module.php` أسطر 87 و123–135. الدفعة محصورة في `cardServiceCode.list` و`cardServiceCode.search`. |
| طبقة التطبيق | `app/Http/Controllers/Admin/Module/CardServiceCodeController.php` دالتا `list` و`search`. المستهلكان المباشران لنطاق `Code::serviceWise`. |
| النماذج | `app/Models/Code.php` 1–24 و`app/Models/CardService.php` 32–45. العلاقة متعددة الأنواع. |
| التخزين | `project/SQL/install.sql` 328–351 و373–381. جداول الخدمة والأكواد؛ قيم الأكواد لا تُنسخ في التوثيق. |
| الواجهة | `resources/views/admin/card/code/index.blade.php`. نوافذ الإنشاء والاستيراد والتصدير تُعامل كمستهلكين مرتبطين ودفعة منفصلة عند الشرح التفصيلي. |

التالي T2 يسلم وصف النطاق والعلاقة والمستهلكين. T3 يفحص الحقول والفلاتر وعرض القائمة ومخرجات DataTables. T4 يطابق المسارات والمجموعة والصلاحية وعقد الطلب والاستجابة، ويذكر أخطاء التحقق دون استدعاء حي. T5 يطابق بنود هذه الدفعة على المصدر. إنشاء الأكواد واستيرادها وتصديرها واستخدامها في إتمام الطلب مدرجة ضمن دفعات تالية.

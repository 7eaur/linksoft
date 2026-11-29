# T3 — تحليل الواجهات والمكونات والإعدادات

اقرأ AGENTS.md وdocs/00-governance/{PROTOCOL,BASELINE,TEMPLATES,TASK-BOARD}.md وأحدث سجل التعديلات والمشكلات. افحص مصدر d166a513988abce8b705de057665f63a3fe04e70 بالضبط، وليس كود فرع docs. اكتب فقط وثائق فرع docs/change-history بنطاقك؛ commit مع expected_sha، لا تكتب ملفات مهام أخرى ولا تغيّر أي كود أو DB أو Railway. لا أسرار ولا بيانات عملاء ولا دفع أو رسائل أو اختبارات استغلال. استخدم المصدر الكامل/دفعات موثقة؛ إذا لا يمكن الوصول أو قياس شيء فلا تختلق. حفظ checkpoint دوري، حالة partial عند نقص. مخرجات إلزامية: docs/17-indexes/manifest-T3.csv وdocs/00-governance/results/T3.md تشمل source SHA وrun id، متوقع/موثق/مستثنى مبرر/متبقٍ، أدلة كل عنصر، تعارضات، اختبارات منفذة/غير منفذة، إحالات، next checkpoint. استبدل T3 بمعرف المهمة. لا تعتبر الهيكل الفارغ وثيقة. عند نهاية المهمة أعط تقريرًا ورابط commit.

## النطاق التفصيلي
كل شاشة ودور وثيم وlocale/device من route وBlade وJS/CSS والأصول. وثّق كل ملف مملوك وكل component/layout/partial/slot/prop/style/JS function/event، كل زر ومدخل ونموذج ونافذة وحالات عرض وأخطاء، البيانات المستقبلة من السيرفر والمخرجات/route وAJAX. ارسم forward/reverse graph للمكونات المشتركة ومصفوفة impact لكل مستهلك بما في ذلك CSS globals, JS, translation, themes, RTL، بدائل التغيير الآمن. سجل كل إعداد في الإدارة مع UI/route/validation/DB/env/permissions/precedence/cache وتأثيره وما لا يقبل التعديل أو غير متصل. تحقق من لغة/تخزين/ترجمة وإعدادات Cron. اختبارات بصرية محلية إن متاحة مع أدلة لا ادعاء. ملفات 05-pages,06-components/frontend,07-scenarios/ui,09-settings,17-indexes/frontend; اقرأ manifests الأخرى ولا تعد كتابتها.

## قبول المهمة
كل سجل يتبع القالب، coverage denominator من جرد فعلي، أمثلة اصطناعية، مخططات Mermaid عند الحاجة، كل معلومة مؤيدة بمصدر. لا تسليم مكتمل دون تقرير تغطية. إذا عجزت البيئة عن قراءة/كتابة المصدر أو إنجاز النطاق فاحفظ ما تحقق، اذكر العائق والملفات المتبقية؛ لا تغير أي إعداد أو كود لسد العائق.

## الاستئناف الإلزامي لكل ساعة
اقرأ [RESUME-PROTOCOL](../RESUME-PROTOCOL.md) و[STATE-SCHEMA](../STATE-SCHEMA.md) و[REGISTRY-MAP](../REGISTRY-MAP.md) و[حالة T3](../state/T3/checkpoint.json) قبل كل تشغيل. حدّث ملفاتك الفعلية في دفعات مثبتة، استأنف من آخر cursor، لا تمح المنجز، املأ ملفات السجل المحددة لمالك T3 وmanifest، راجع طلبات T5. لا تدّع اكتمالًا قبل تحقق القبول.

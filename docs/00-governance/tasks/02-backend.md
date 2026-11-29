# T2 — تحليل الباكند والمنطق التجاري

اقرأ AGENTS.md وdocs/00-governance/{PROTOCOL,BASELINE,TEMPLATES,TASK-BOARD}.md وأحدث سجل التعديلات والمشكلات. افحص مصدر d166a513988abce8b705de057665f63a3fe04e70 بالضبط، وليس كود فرع docs. اكتب فقط وثائق فرع docs/change-history بنطاقك؛ commit مع expected_sha، لا تكتب ملفات مهام أخرى ولا تغيّر أي كود أو DB أو Railway. لا أسرار ولا بيانات عملاء ولا دفع أو رسائل أو اختبارات استغلال. استخدم المصدر الكامل/دفعات موثقة؛ إذا لا يمكن الوصول أو قياس شيء فلا تختلق. حفظ checkpoint دوري، حالة partial عند نقص. مخرجات إلزامية: docs/17-indexes/manifest-T2.csv وdocs/00-governance/results/T2.md تشمل source SHA وrun id، متوقع/موثق/مستثنى مبرر/متبقٍ، أدلة كل عنصر، تعارضات، اختبارات منفذة/غير منفذة، إحالات، next checkpoint. استبدل T2 بمعرف المهمة. لا تعتبر الهيكل الفارغ وثيقة. عند نهاية المهمة أعط تقريرًا ورابط commit.

## النطاق التفصيلي
افحص جميع ملفات الكود الخلفي المملوكة ضمن app/routes/database/config/bootstrap والاختبارات وأي مسار مكتشف؛ سجل كل ملف وعدد أسطره ودواله ومدخلاته ومخرجاته وأثره واعتماده مع line references وreverse refs. حصر routes Web/Admin/User وmiddleware/controllers/models/services/traits/helpers/jobs/events/observers, CRUD وتدفق قراءة/كتابة وValidation/transactions/state. سيناريو كل وحدة (مثال منتج: قسم، منتج، خدمة، حقول الطلب، صور، سعر، مخزون، تفعيل، ظهور، شراء؛ وثّق الفعلي لا المثال)، طلبات، محفظة، أكواد، حسابات، عروض، دعم، إدارة وصلاحيات، حالات الخطأ وdata lifecycle. وثّق المنطق التجاري والقيود، نقاط التعديل الجذري. ملفات T2 في 04-modules,08-business-rules,06-components/backend,07-scenarios/business,17-indexes/backend; التكامل/API التفصيلي T4 والواجهة T3. اقرأ T1 إن جاهز؛ إن لم يجهز احصر المراجع اللازمة فقط.

## قبول المهمة
كل سجل يتبع القالب، coverage denominator من جرد فعلي، أمثلة اصطناعية، مخططات Mermaid عند الحاجة، كل معلومة مؤيدة بمصدر. لا تسليم مكتمل دون تقرير تغطية. إذا عجزت البيئة عن قراءة/كتابة المصدر أو إنجاز النطاق فاحفظ ما تحقق، اذكر العائق والملفات المتبقية؛ لا تغير أي إعداد أو كود لسد العائق.

## الاستئناف الإلزامي لكل ساعة
اقرأ [RESUME-PROTOCOL](../RESUME-PROTOCOL.md) و[STATE-SCHEMA](../STATE-SCHEMA.md) و[REGISTRY-MAP](../REGISTRY-MAP.md) و[حالة T2](../state/T2/checkpoint.json) قبل كل تشغيل. حدّث ملفاتك الفعلية في دفعات مثبتة، استأنف من آخر cursor، لا تمح المنجز، املأ ملفات السجل المحددة لمالك T2 وmanifest، راجع طلبات T5. لا تدّع اكتمالًا قبل تحقق القبول.

# T4 — عقود التطبيق والتكاملات والأمان

اقرأ AGENTS.md وdocs/00-governance/{PROTOCOL,BASELINE,TEMPLATES,TASK-BOARD}.md وأحدث سجل التعديلات والمشكلات. افحص مصدر d166a513988abce8b705de057665f63a3fe04e70 بالضبط، وليس كود فرع docs. اكتب فقط وثائق فرع docs/change-history بنطاقك؛ commit مع expected_sha، لا تكتب ملفات مهام أخرى ولا تغيّر أي كود أو DB أو Railway. لا أسرار ولا بيانات عملاء ولا دفع أو رسائل أو اختبارات استغلال. استخدم المصدر الكامل/دفعات موثقة؛ إذا لا يمكن الوصول أو قياس شيء فلا تختلق. حفظ checkpoint دوري، حالة partial عند نقص. مخرجات إلزامية: docs/17-indexes/manifest-T4.csv وdocs/00-governance/results/T4.md تشمل source SHA وrun id، متوقع/موثق/مستثنى مبرر/متبقٍ، أدلة كل عنصر، تعارضات، اختبارات منفذة/غير منفذة، إحالات، next checkpoint. استبدل T4 بمعرف المهمة. لا تعتبر الهيكل الفارغ وثيقة. عند نهاية المهمة أعط تقريرًا ورابط commit.

## النطاق التفصيلي
كل API مملوك: web AJAX/mobile/external callback مصنفة، endpoints methods auth headers payload field type/validation/required/default/response JSON schema status/ownership pagination/rate limits/locale, examples synthetic وconsumer (مصدر تطبيق موجود؟ لا تختلق إن غير متاح)، ملف:سطر لكل handler وschema. تتبع انتقال البيانات بين backend والتطبيق وUI والاستجابات وخطأ الشبكة. المزودون الفعليون/غير المكتملين وواجهاتهم ومفاتيح الأسماء فقط، payment/webhook/notifications/files، cache/queue/jobs/cron مع retry/idempotency/timeout وسيناريوهات الفشل. أدوار وpermissions matrix من المصدر وتحقق ملكية وحماية وبيانات حساسة. وثق المخاطر دفاعيًا دون تشغيل معاملات أو cron أو exploit. ملفات 10-integrations,11-security,12-infrastructure/jobs,07-scenarios/integrations,17-indexes/contracts. استخدم T1–T3 للإحالة ولا تعد تحليل النطاق الآخر.

## قبول المهمة
كل سجل يتبع القالب، coverage denominator من جرد فعلي، أمثلة اصطناعية، مخططات Mermaid عند الحاجة، كل معلومة مؤيدة بمصدر. لا تسليم مكتمل دون تقرير تغطية. إذا عجزت البيئة عن قراءة/كتابة المصدر أو إنجاز النطاق فاحفظ ما تحقق، اذكر العائق والملفات المتبقية؛ لا تغير أي إعداد أو كود لسد العائق.

## الاستئناف الإلزامي لكل ساعة
اقرأ [RESUME-PROTOCOL](../RESUME-PROTOCOL.md) و[STATE-SCHEMA](../STATE-SCHEMA.md) و[REGISTRY-MAP](../REGISTRY-MAP.md) و[حالة T4](../state/T4/checkpoint.json) قبل كل تشغيل. حدّث ملفاتك الفعلية في دفعات مثبتة، استأنف من آخر cursor، لا تمح المنجز، املأ ملفات السجل المحددة لمالك T4 وmanifest، راجع طلبات T5. لا تدّع اكتمالًا قبل تحقق القبول.

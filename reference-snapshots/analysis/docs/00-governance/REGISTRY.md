# السجل الموحد — GOV-01
السجل النشط الوحيد لعناصر التغطية: docs/17-indexes/registry/*.jsonl، أجزاء بحسب النوع والحجم. ملفات manifest-T1..T5 الأصلية لقطات تاريخية مجمدة لا تُحدث؛ الأدلة السابقة محفوظة. الفهارس والعروض مشتقة من هذا السجل. لا تحسب التغطية من عدد الصفوف المختلطة.
- المعرف ثابت: FILE:path، VIEW:path، DB:table، ROUTE:source-file:method:local-uri:handler (تعريف مصدري لا URI نهائي). غيرها معرف دلالي ثابت، لا رقم سطر. aliases تربط التاريخ؛ لا تغير المعرف عند انتقال الملف، سجل مسارًا جديدًا مع إثبات. لكل عنصر سجل واحد. نطاقات القراءة في additional_evidence، لا سجل مكرر.
- status: PENDING/PARTIAL/BLOCKED/VERIFIED_SOURCE/VERIFIED_TEST/EXCLUDED. حالة VERIFIED القديمة تحولت تحفظيًا PARTIAL مع legacy_status؛ لا ادعاء اكتمال غير مثبت. source_freshness: UNRECONCILED/CHANGED/CURRENT/STALE مستقل عن التحقق. CURRENT يحتاج مراجعة SHA الهدف، ولا يمحو دليل النسخة القديمة.
- dependency_state: UNKNOWN/PARTIAL/COMPLETE/NONE_CONFIRMED. dependencies معرفات موجودة فقط؛ unresolved_dependencies مراجع قديمة غير محلولة، لا اختلاق. العلاقات المستوردة إشارات تاريخية، لا تفترض اتجاهها؛ بعد التحقق سجل consumer -> dependency واستخرج العكسي منها. لا حالة COMPLETE مع مراجع غير محلولة.
- الكود هو الحقيقة الفنية. التعريف الرسمي: DB في 03، backend في 04، pages في 05، shared في 06، flows في 07، rules في 08، settings في 09، API/provider في 10، security في 11، runtime في 12، tests في 13، gaps في 14، decisions في 15، proposals في 16. المشكلة في KNOWN-ISSUES.md، التغيير في CHANGELOG.md، التقدم في ANALYSIS-STATE.json. اربط المعرفات بدل تكرار النص.
- التحقق الآلي لا يثبت صحة كل معنى أو اعتماد ديناميكي؛ تحقق من الكود قبل الحكم. لا جدولة أو lease.
## سجل التأسيس
استوردت 578 صفًا من اللقطات الخمس و5 أدلة M02 إلى 583 عناصر فريدة. تم التحقق من تفرد IDs، صحة CSV، مطابقة 95 تعريف API وثمانية تعريفات إدارية، وحفظ المراجع غير المحلولة. ليس جردًا كاملاً. مصدر النشر أحدث؛ راجع SOURCE-DELTA.

## معايير الهوية الإضافية
FEATURE:stable-key، ROLE:stable-key، JOURNEY:stable-key، COLUMN:table.field، SETTING:stable-key، UI-ELEMENT:page-or-component-id:stable-key، TEST:stable-key. لا تنشئ عناصر من افتراضات؛ تحقق أولًا من وجودها وادمج aliases للأدلة السابقة. لا تجعل كل ثيم/لغة/جهاز تعريفًا مكررًا للميزة؛ الاختلافات سجلات اختبار مرتبطة. الحصر والاستعراض الأولي في الوثائق أدلة لا يُضاف إلى عدد التغطية قبل مطابقته مع السجل الموحد.

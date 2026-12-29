> سجل تاريخي محفوظ من الدراسة السابقة؛ تعليمات تشغيل المهام الواردة فيه ملغاة منذ 2026-12-01. المرجع الحالي: [تقدم التحليل](../../../../00-governance/ANALYSIS-PROGRESS.md).

# T2 — طلبات الربط والاستكمال والتعارضات
- T2-HO-001 → T4: تحقق من مستهلكي appends/casts في TopUp.php L14–20 وL59–71 وعقود التطبيق الفعلية.
- T2-HO-002 → T1: اربط قيود category_id وtop_up_id وحقول status بالمخطط الفعلي.
- T2-HO-003 → T5: راجع اكتمال المستهلكين لاحقًا؛ لا تقبل السجلين كتحليل كامل للوحدة.
- T2-HO-004 → T4: اربط TopUpService image_path وold_data/campaign_data بعقود API الفعلية؛ saved hook مع UpdateChildCountJob. لا تفترض تسلسلًا حيًا.
- T5-G002: تقدم جزئي بأربعة ملفات، لا إغلاق. T5-G005: مؤجل إلى دفعة handlers المعنية؛ لا يمنع دراسة النماذج.
- T2-HO-005 → T4/T3: تحقق من مستهلكي Card preview_image/card_detail_route وactiveCodeCount، ومن سياسة عرض نفاد المخزون. T1: قيود category_id وcard_id وsoft deletes.
- T2-HO-006 → T1/T4: تحقق من card_services/card_id وcodeable/status والقيود، ومن serialization image_path/old_data/campaign_data ومستهلكي API. T5: اختبار اتساق التقريب بعد حصر checkout.
T2-HO-007 → T4/T5/T1: تحقق من صلاحيات bulk وdemo وCSRF وunique والمخطط النهائي وتوافق CSV؛ [الدليل](../../../../04-modules/controllers/card-service-code-lifecycle.md). مفتوح.

- تحديث T2-HO-007 (T2-20261130T033935Z-manual): T4/T5 راجعوا عقد CSV وتقرير الأخطاء والمعاملات بمراعاة [إعدادات vendor ومستهلكي Sample](../../../../06-components/backend/card-code-csv-dependencies.md)، اختبار round-trip والعدد بعد تغيير الحالة. يبقى T2 مسؤولًا عن استكمال reverse refs؛ لا إغلاق للفجوات أو اعتماد runtime.

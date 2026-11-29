# T2 — طلبات الربط والاستكمال والتعارضات
- T2-HO-001 → T4: تحقق من مستهلكي appends/casts في TopUp.php L14–20 وL59–71 وعقود التطبيق الفعلية.
- T2-HO-002 → T1: اربط قيود category_id وtop_up_id وحقول status بالمخطط الفعلي.
- T2-HO-003 → T5: راجع اكتمال المستهلكين لاحقًا؛ لا تقبل السجلين كتحليل كامل للوحدة.
- T2-HO-004 → T4: اربط TopUpService image_path وold_data/campaign_data بعقود API الفعلية؛ saved hook مع UpdateChildCountJob. لا تفترض تسلسلًا حيًا.
- T5-G002: تقدم جزئي بثلاثة ملفات، لا إغلاق. T5-G005: مؤجل إلى دفعة handlers المعنية؛ لا يمنع دراسة النماذج.

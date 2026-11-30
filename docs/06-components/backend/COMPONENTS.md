# المكونات الخلفية المشتركة
المالك T2 | المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T05:11:35Z | PARTIAL

T2-COMP-ACTIVE-SERVICES — TopUp::activeServices L49–52؛ المستهلكان المثبتان Category::withLiveCounts L35–36 وTopUp::serviceWithLowestPrice L74. [العقد والأثر](../../04-modules/models/catalog-category-topup.md). بقية المستهلكين قيد الحصر.
T2-COMP-TOPUP-SERVICE — getDiscount L59–70، imagePath/getImagePathAttribute L37–46، saved L21–30. [العقود والآثار والاختبارات](../../04-modules/models/topup-service.md). المستهلكون الخارجيون قيد الحصر؛ لا تغيير لعقد السعر أو الصور أو العد قبل ذلك.
T2-COMP-CARD-ACTIVE — Card::activeServices L48–51؛ المستهلكون Card::activeCodeCount L56، serviceWithLowestPrice L68، UpdateChildCountJob L39–40. تغيير status filter يؤثر على المخزون المعروض والحد الأدنى للسعر وعد القسم. [العقود](../../04-modules/models/card.md). المستهلكون الخارجيون قيد الحصر.

T2-COMP-CARD-SERVICE — CardService::activeCodes L42–45، getDiscount L68–79، image accessor L58–66، saved L21–30؛ [العقد والأثر](../../04-modules/models/card-service.md). المستهلكون الخارجيون قيد الحصر.
T2-COMP-CODE-IO — CodeImport L21–42 وCodeExport L21–44 وSample L10–17؛ المستهلك controller L161–201؛ [العقود](../../04-modules/controllers/card-service-code-lifecycle.md).

T2-COMP-CODE-CSV-DEPS — [التكوين والعينة ومصفوفة المستهلكين](card-code-csv-dependencies.md): Sample يُستهلك في CardServiceCodeController وCardServiceController وTopUpServiceController؛ وCardServiceController::serviceSearch يعتمد count(codes status=1). إعدادات Excel الافتراضية تؤثر على استيراد وتصدير الأكواد والخدمات؛ الحصر الكامل غير مثبت.

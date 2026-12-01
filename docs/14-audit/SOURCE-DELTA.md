# فرق المصدر — GOV-01
المرجع d166a513988abce8b705de057665f63a3fe04e70؛ الهدف b405dd9107583929ea280e091a945f0ced4ccba8؛ 5 commits و48 ملفًا. [المقارنة](https://github.com/7eaur/linksoft/compare/d166a513988abce8b705de057665f63a3fe04e70...b405dd9107583929ea280e091a945f0ced4ccba8). لا اتصال بالإنتاج. PARTIAL. تصنيف أثر كل ملف متبقٍ.

| Path | Git status |
|---|---|
| `Dockerfile` | modified |
| `docs/localization/database-content.md` | added |
| `docs/localization/demo-catalog.md` | added |
| `docs/localization/demo-marketing.md` | added |
| `docs/localization/demo-stock-release.md` | added |
| `project/project/app/Console/Commands/CampaignCheck.php` | modified |
| `project/project/app/Http/Controllers/Api/CouponController.php` | modified |
| `project/project/app/Http/Controllers/Frontend/TopUpController.php` | modified |
| `project/project/app/Jobs/CodeSendBuyer.php` | modified |
| `project/project/app/Models/Coupon.php` | modified |
| `project/project/app/Models/NotificationTemplate.php` | modified |
| `project/project/app/Traits/Notify.php` | modified |
| `project/project/assets/upload/card/update-card-demo/amazon.avif` | added |
| `project/project/assets/upload/card/update-card-demo/apple-itunes.avif` | added |
| `project/project/assets/upload/card/update-card-demo/google-play.avif` | added |
| `project/project/assets/upload/card/update-card-demo/microsoft-office.avif` | added |
| `project/project/assets/upload/card/update-card-demo/playstation.avif` | added |
| `project/project/assets/upload/card/update-card-demo/windows-11.avif` | added |
| `project/project/assets/upload/card/update-card-demo/xbox.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/bigo-live.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/call-of-duty.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/efootball.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/fc-mobile.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/free-fire.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/jawaker.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/netflix.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/pubg-mobile.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/shahid-vip.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/tiktok.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/toptop.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/weplay.avif` | added |
| `project/project/assets/upload/top-up/update-card-demo/youtube-premium.avif` | added |
| `project/project/database/migrations/2026_11_29_010000_add_arabic_store_content.php` | added |
| `project/project/database/seeders/ArabicDemoContentSeeder.php` | modified |
| `project/project/database/seeders/UpdateCardDemoAdminSeeder.php` | added |
| `project/project/database/seeders/UpdateCardDemoSeeder.php` | added |
| `project/project/database/seeders/UpdateCardDemoStockSeeder.php` | added |
| `project/project/database/seeders/UpdateCardMarketingSeeder.php` | added |
| `project/project/database/seeders/data/update-card-demo.json` | added |
| `project/project/resources/lang/ar/demo-content.php` | modified |
| `project/project/resources/lang/ar/store-rich-content.php` | added |
| `project/project/tests/Feature/ArabicStoreContentTest.php` | added |
| `project/project/tests/Feature/UpdateCardDemoSeederTest.php` | added |
| `project/project/tests/Feature/UpdateCardDemoStockTest.php` | added |
| `project/project/tests/Feature/UpdateCardMarketingSeederTest.php` | added |
| `railway/campaign-worker.sh` | added |
| `railway/demo-setup.sh` | added |
| `railway/start.sh` | modified |

مراجعة أولية: تغيير CodeSendBuyer أضاف category_id إلى الأعمدة المقروءة، ولا يثبت إصلاح حراسة التكرار والتزامن والخدمة المفقودة. بذرة demo تفحص الأكواد المسلمة سابقًا ضمن بياناتها التجريبية؛ لا تعميم على CodeImport. اختبارات Feature موجودة للشراء المحلي والنقص وإعادة البذر، ولم تُشغل هنا. [تعديل النشر](https://github.com/7eaur/linksoft/commit/b405dd9107583929ea280e091a945f0ced4ccba8). [التحليل السابق](../07-scenarios/business/card-stock-delivery.md).

## A02-N01 — إغلاق قراءة الفرق المحدد (لا إغلاق A01/A02)
الهدف ما زال b405dd9107583929ea280e091a945f0ced4ccba8. تم توثيق تغير CodeSendBuyer وأثر حفظ Card على job العد؛ قرئت بذرة المخزون واختباراتها الجديدة ومستهلكو الإتمام المحددون، وCodeImport مطابق لخط الأساس. [التفاصيل](../07-scenarios/business/card-stock-delivery.md). لا تعميم على بقية 48 ملفًا ولا تشغيل إنتاج.

# المهام المجدولة — T4 / PARTIAL
المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29 UTC. جرد ثابت من app/Console/Kernel.php:29–49؛ لا دليل على تشغيل scheduler في الإنتاج.

| Command | Schedule | Handler / input | حالة |
|---|---|---|---|
| app:sell-post-payment-release | hourly | handler قيد الفحص | PARTIAL |
| app:campaign-check | everyMinute | CampaignCheck (استيراد وتسجيل؛ signature يحتاج تحقق) | PARTIAL |
| app:review-count | hourly | ReviewCount (signature يحتاج تحقق) | PARTIAL |
| app:gateway-currency-update | ديناميكي | basicControl()->currency_layer_auto_update_at | PARTIAL |
| payout-currency:update | ديناميكي | نفس الإعداد | PARTIAL |
| model:prune | daily | --model Deposit, Order | PARTIAL |

commands() يحمل Commands ويستدعي routes/console.php؛ الأخير يعرّف inspire فقط (17–19). لا تشغيل أو تعديل. التالي: signatures وhandlers وعمليات DB وretry/locking/timezone وإعدادات العامل.

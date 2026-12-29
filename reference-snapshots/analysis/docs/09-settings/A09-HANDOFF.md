# A09 — تسليم التحليل الجزئي إلى A10
2026-12-09 UTC | target b405dd9107583929ea280e091a945f0ced4ccba8 | parent 44fa39c1d69be6a0ebca94407b82d4891c99437d | PARTIAL / STATIC_ONLY. observed Git head 55e286591ac09b60129153c364212d4d5f1067aa آخر تحقق في N01c-N02؛ لا نشر حي. هذا handoff لمصفوفة الفجوات وليس تقرير قبول نهائي، الحالة المركزية في ANALYSIS-STATE.json.
## نتائج الحزم
- N01a الثيم/اللغة؛ N01b1 الهوية/SEO/menu/page؛ N01b2 26 section/33 schema groups/141 fields؛ N01c-N02 translation/catalog/currency/maintenance/plugins/channels. [سجل الإعدادات](SETTINGS-REGISTRY.md).
- EXIT يضيف 4 preferences و11 notification template schema IDs، ويستعيد 28 FILE edges التي أجلت في الدفعة السابقة، ويربط manual SMS maps بـDB:manual_sms_configs. لا تعميم أن كل خيار ديناميكي/مستهلك محصور.
## خيارات الجلسة والعميل
- [User HomeController L316–332](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/User/HomeController.php#L316): dashboard required daybreak/nightfall، User.active_dashboard save، getDash fallback nightfall (helpers L47–50)، مستقل عن global store theme. UI customSidebar من A08.
- [admin.php L77–80](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L77) GET themeMode/{themeType?} default true string، session put؛ لا allowlist صريح في closure؛ [helpers L153–157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Helpers/helpers.php#L153) initializes auto فقط عند null. لا DB، ولا إثبات visual output. اربط U24/D06 دفاعيًا.
- [FrontendController L384–405](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/FrontendController.php#L384) locale required string مع canSelect، currency sometimes exists؛ setPreference مستقل عن user language_id، currency active query ثم session code/symbol/rate؛ غياب/تعطيل currency يحتفظ بالجلسة القديمة؛ A09-S02. لا قيم حية أو browser.
## تسليم الفجوات (غير مغلقة)
| المجال | الدليل الحالي | المتبقي والمالك |
|---|---|---|
| CMS/هوية/SEO/الثيم/اللغة | content-presentation-config-contracts + control-panel-writers | كل exact field consumer (box_type/app_page/auth/social/footer وغيرها)، RTL/LTR/browser وroundtrip/cache؛ A08/A12/A13/A14؛ M31/U159/S01/W04 |
| Catalog translation | notification-language-plugin-writers + mail-localization-loader | DDL/loader lifecycle/worker cache/placeholder and concurrency fixtures؛ A12/A13/A14 |
| Currency/financial settings | currency-catalog-contracts + admin-currency-contracts + A06 | gateway/payout per-method config/options/constraints/consumer reconciliation؛ A12؛ FX schedule/cache/session A13؛ U28/S02/F02 |
| Notifications | notification-language-plugin-writers + control-panel-writers | dynamic template_key/lang/channel lifecycle/recipient/privacy/delivery; A11؛ DDL A12؛ env/worker A13 |
| Plugins/storage/env | infrastructure-config-contracts + notification-localization-config-contracts | individual storage driver fields, provider config-only defaults/consumers/secret isolation/persistence/egress; A13، وليس اعتمادًا للبيئة |
| Acceptance | SETTING records PARTIAL | full validator + DB/PHP/browser/HTTP tests and comprehensive consumer coverage؛ A14؛ لا نسبة اكتمال نهائي |
المراجع السابقة تحفظ؛ لا حذف A09 من remaining_units. ينتقل المسار التحليلي إلى A10 وفق ANALYSIS-PLAN، لا إغلاق قبول A09. لا اتصال بقاعدة أو مزود، لا تعديلات تطبيق.

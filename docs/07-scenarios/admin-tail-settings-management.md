# A08-N05c2b2a — رحلات إعداد الثيم وOAuth والكوكيز

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `69754180f25a690b3e67e700c95060c922829f7c` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

ROLE:admin/admin-staff؛ التفويض التفصيلي غير محسوم A07-S01/S12. [العرض](../05-pages/admin-tail-settings-map.md) و[العقود](../04-modules/controllers/admin-tail-settings-contracts.md).

| المسار الطبيعي | حالات القبول غير المنفذة |
|---|---|
| Theme Settings → preview/radio → AJAX → رسالة | allowlist/رفض، فشل شبكة، استعادة العرض، cache/session بين جلستين، وسيلة الكتابة والتفويض |
| Socialite → مزود → اعتماد/status → حفظ/نسخ callback | حقل غائب، سر وهمي فقط وعدم إعادة كشفه، فشل كتابة واستمرار، رفض غير المخول، disable |
| Cookie Policy → النص والرابط والصورة/status → حفظ | empty/invalid URL/type/size، فشل رفع أو حفظ، تفعيل/تعطيل وترجمة وعرض consent |

TEST:admin-theme-selection-roundtrip وTEST:admin-oauth-settings-persistence وTEST:admin-cookie-settings-roundtrip PENDING/NOT_RUN. لا ادعاء اكتمال JOURNEY registry أو اختبار مرئي.

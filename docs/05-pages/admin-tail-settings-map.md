# A08-N05c2b2a — واجهات الثيم وOAuth وسياسة ملفات الارتباط

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `69754180f25a690b3e67e700c95060c922829f7c` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

جزء من next_action: admin.php L438–449 فقط، 8 تعريفات صريحة (MATCH=GET/POST؛ ANY ليس route:list). L453–490 للتالي. P بادئة الإدارة؛ outer web/auth:admin/demo دون permission إضافي محلي؛ [PERMISSIONS](../11-security/PERMISSIONS.md) وA07-S01/S12. لا ادعاء تجاوز حي. [العقود](../04-modules/controllers/admin-tail-settings-contracts.md) و[الرحلة](../07-scenarios/admin-tail-settings-management.md).

| L | method / URI محلي | handler | المخرج |
|---|---|---|---|
| [438](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L438) | GET `template` | TempleteController::index | HTML / templete/home |
| [439](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L439) | ANY `template/select` | TempleteController::selectTemplete | JSON |
| [442](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L442) | GET `socialite` | SocialiteController::index | HTML / control_panel/socialiteConfig |
| [443](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L443) | MATCH `google-config` | SocialiteController::googleConfig | HTML_OR_BACK / control_panel/googleControl |
| [444](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L444) | MATCH `facebook-config` | SocialiteController::facebookConfig | HTML_OR_BACK / control_panel/facebookControl |
| [445](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L445) | MATCH `github-config` | SocialiteController::githubConfig | HTML_OR_BACK / control_panel/githubControl |
| [448](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L448) | GET `cookie-policy-setting` | CookiePolicyController::cookiePolicySetting | HTML / control_panel/cookie_policy_settings |
| [449](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/admin.php#L449) | POST `cookie-policy-update` | CookiePolicyController::cookiePolicyUpdate | BACK_VALIDATION_ACTION |

كل القوالب تمد admin.layouts.app؛ خمسة control_panel تستعمل sidebar المشترك. قراءة موجهة للحقول والـJS، لا حصر كل selectors/UI-ELEMENT.
- templete/home L21–35: radio theme لكل config themes وpreview/name وchecked من BasicControl.theme؛ config/themes.php يعرض dark/light. L53–71 AJAX GET، نجاح Notiflix، فشل console فقط؛ لا استعادة radio ظاهرة. A03-W04/U24.
- socialiteConfig L48/73/98: بطاقات وروابط Google/Facebook/GitHub. googleControl/facebookControl/githubControl L33–103: POST/CSRF وclient_id/client_secret وreadonly callback/copy وhidden 0/checkbox status، Save/errors. Google L56–61 حقل نص يعاد تعبئته من env/old؛ لا قيمة اعتماد قرئت. A07-S12/S37/M29.
- cookie_policy_settings L34–137: multipart POST/CSRF، heading/description/button/link، preview default/dark، file attach، status hidden/checkbox، Save/errors. placeholder link يذكر Button Name. U25.

6 VIEW ×2 مظهر إدارة ×ar/en ×360/768/1440 =72 تركيبة عرض مخططة VISUAL_NOT_TESTED. لا اختبار focus/overflow/contrast أو clipboard أو اللغة. @lang في labels؛ رسائل المعالجات ومستهلكو consent العامون وUI inventory الكامل في A09/A12/A08.

# A08-N05c2b2a — عقود الثيم والهوية الاجتماعية والكوكيز

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `69754180f25a690b3e67e700c95060c922829f7c` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

[العرض](../../05-pages/admin-tail-settings-map.md) | [الرحلة](../../07-scenarios/admin-tail-settings-management.md). قراءة المعالجات الثلاثة كاملة، لا إعادة تدقيق OAuth client A07.

| الدليل | المدخل والكتابة | المخرج والأثر |
|---|---|---|
| [TempleteController L12–32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/TempleteController.php#L12) | index HTML؛ selectTemplete يتحقق من theme ضمن config themes؛ BasicControl::firstOrCreate ثم theme/save؛ session forget theme؛ theme_name من الطلب للرسالة | JSON 422/200؛ تغيير اختيار عام، A03-W04 لقوائم الثيم والكاش |
| [SocialiteController L13–141](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/SocialiteController.php#L13) | Google/Facebook/GitHub GET/POST، Purify وclient_id/secret required min3 وstatus nullable 0/1؛ config/socialite.php ثم أسماء env الموجودة وcallback ثم optimize:clear | back/errors أو success؛ setter L130–140 يستبدل الموجود فقط؛ لا إضافة مفتاح غائب أو تحقق صريح من fwrite أو معاملة ذرية بين الملفين. M29/S12/S37، لا فتح env |
| [CookiePolicyController L13–37](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/CookiePolicyController.php#L13) | عرض الإعداد؛ صورة Upload webp ثم save path/driver؛ بعدها status/heading/description/button/link ثم save | back/success؛ لا validation محلية للحقول أو الملف، وحفظان منفصلان. لا نفي تحقق مشترك. U25 |

BasicControl: theme وcookie_image/driver وcookie_status/heading/description/button/button_link؛ DDL الحي A12. الإعدادات الاجتماعية file/config؛ مستهلكو theme: template()/menu كما في A03-W04؛ OAuth redirect/callback في A07-N02b؛ consent العام غير محصور. لا DB أو خدمة أو كتابة ملف. dependencies PARTIAL.

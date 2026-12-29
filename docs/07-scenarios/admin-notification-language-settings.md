# A08-N05b2 — رحلات القالب واللغة وتهيئة SMS

2026-12-03 UTC | المالك: محلل التوثيق | target b405dd9107583929ea280e091a945f0ced4ccba8 | parent 26c43a2ccb8ca60a041aa49aeeaced6ccf390f6f | PARTIAL / SOURCE_ONLY / NOT_RUN.

[المصدر والعقود](../09-settings/notification-language-plugin-writers.md) · [الواجهات والمسارات](../05-pages/admin-notification-language-map.md) · [الأدوار](../01-project-overview/ROLES.md) · [الصلاحيات](../11-security/PERMISSIONS.md). ROLE:admin و ROLE:admin-staff مع auth:admin/demo/permission:Control Panel. رفض الموظف الممنوع والزائر يحكمه الخادم؛ لم يجرب حساب أو إجراء فعلي. صلاحية فتح الصفحة لا تثبت سلامة هوية القالب أو الحفظ.

| JOURNEY | البداية والهدف والانتقالات | الفشل والرجوع والأثر |
|---|---|---|
| JOURNEY:admin-notification-template-localization | قائمة قناة ثم Edit ، اختيار tab لغة، تعديل name/message/status و subject/from للبريد، PUT ثم back مع flash/input وإعادة قراءة | missing id/language أو validation يعود برسالة؛ U10 قد يخالف هوية الهدف؛ اختبار short_keys وبقية القنوات مطلوب. forRecipient يقرأ القالب لاحقًا؛ لا إرسال في هذه الرحلة ولا rollback مفترض |
| JOURNEY:admin-language-catalog-edit | Languages ثم create/edit للاسم/code/RTL/status/default/flag ، حفظ، Keywords ، إضافة/تعديل AJAX ثم reload ؛ اختياري preview ثم Save أو import من لغة أخرى أو translate all | core/default محميان؛ duplicate/code/placeholder/missing keyword يرفض؛ اللغة ذات البيانات المرتبطة لا تحذف؛ تعويض flag عند فشل DB في المسارات المقروءة؛ حذف bundled override يعيد الأصل؛ bulk يرفض snapshot متغير. استمرار DB/cache بعد restart غير مختبر |
| JOURNEY:admin-sms-provider-settings | SMS configuration ثم method ، تحرير manual أو SDK و flags ، POST ثم Set Default confirm و POST | invalid method/missing fields/اختلاف أطوال الأزواج أو فشل env/DB ؛ إعداد النقل واختيار default خطوتان. لا fallback تشغيلي معتمد أو test send في الواجهة المقروءة، والحفظ لا يرسل manual SMS مباشرة |

الاختبارات البصرية والوظيفية حسب الدور والمظهر واللغة والجهاز في TEST-MATRIX. هذه الرحلات الثلاث لا تمثل مقام جميع رحلات الإدارة، ووجود الكود أو flash success لا يثبت نجاح الرحلة. لا اختبار PHP/DB/HTTP/browser أو موارد خارجية، ولا بيانات حقيقية.

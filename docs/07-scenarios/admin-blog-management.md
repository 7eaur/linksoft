# A08-N05c2b1 — رحلة إدارة المدونة

2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `619abcf68891743802456f7127c893ee42350e37` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.


JOURNEY:admin-blog-management؛ ROLE:admin/admin-staff مع Website Management. [العقد](../04-modules/controllers/admin-blog-contracts.md) و[الواجهات](../05-pages/admin-blog-map.md).

| البداية/الانتقال | الهدف الطبيعي | حالات القبول غير المختبرة |
|---|---|---|
| Blog categories → Add/Edit → name → Save | تصنيف قابل للاختيار في مقال | اسم فارغ/عربي/مكرر/slug فارغ، missing id، حفظ/رجوع/رسالة |
| Blogs → Create → لغة افتراضية/تصنيف/title/slug/description/صور → Publish أو Draft | مقال وتفصيل لغة وصور | U20: الزران لا يحفظان status صراحة؛ لغة/تصنيف مفقود، duplicate slug، MIME/حجم، فشل رفع أو details بعد إنشاء Blog |
| Blogs → علم لغة/Edit → تحرير → Save، أو تعديل slug بـOK/Cancel | ترجمة مرتبطة بنفس المقال ووسائط مشتركة | لغة مجهولة/معطلة، title bounds، تغيير slug العادي مقابل AJAX ورفض/فشل الشبكة، U21؛ الرجوع لا يثبت rollback |
| Blogs → SEO → كلمات وصورة → Save | بيانات بحث مشتركة | U22 لاختلاف اسم ملف التحقق؛ driver العام/معاينة المظهرين، unknown/empty fields |
| القائمة → status أو delete → confirm/cancel | تحكم دورة الحياة | U23: أثر status في public query غير مقيد محليًا؛ طريقة HTTP المسموحة، الصلاحية، حذف التصنيف المستخدم/تفاصيل/وسائط، جزئية الفشل |

TEST:admin-blog-resource-resolution وadmin-blog-publish-localization وadmin-blog-slug-roundtrip وadmin-blog-media-seo وadmin-blog-public-visibility كلها PENDING/NOT_RUN؛ 84 تركيبة عرض مخططة VISUAL_NOT_TESTED، ليست جميع حالات الرحلة. لا تغيير DB أو زيارة إنتاج.

# A08-N09g1 — واجهات توثيق API: المصادقة والفئات والحملات والملاحة
2026-12-04 UTC | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL / STATIC_ONLY. ثمانية VIEW (أربعة أزواج متطابقة نصيًا في target بالقراءة المباشرة للثيمين). لا PAGE جديدة. [CMS](storefront-cms-ui-map.md)، [المكونات](../06-components/IMPACT-MATRIX.md). تقسيم N09g بسبب حجم card/top_up/order-list.
## المستهلك
[dark_docx](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/sections/dark_docx.blade.php#L1-L71) و[light_docx](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/sections/light_docx.blade.php#L2-L72) يحددان siteTitle وbaseUrl=url('/')+'/api/' ويضمنان sidebar/bearer/category/top_up/card/order-list/campaign عبر template(). light L79–81 لون nav-link. ليست طلبات منفذة. وصف عام يقول كل endpoints تحتاج مفاتيح، بينما [api.php L38–73](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L38-L73) يميز auth/public عن auth:sanctum ثم status/KYC. لا تعميم.
## Bearer
[AuthController L246–263](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/AuthController.php#L246-L263) POST generate/authorization-token يقرأ PublicKey/SecretKey headers ويعيد status/message/bearer_token أو HTTP401 مع message فقط. bearer L19–70 يعرض method/url وحقول نص placeholder ورابط API Key؛ خمس لغات وأزرار نسخ. لا binding أو إرسال محلي مثبت. L285/L322–325 يعرض 400/status/errors خلاف المعالج. L303 literal يشبه token؛ لم يُنقل أو يُختبر، يلزم تأكيد fixture غير فعّال، لا إثبات تسريب. U119.
## الفئات
[api.php L199](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L199) و[HomeController L478–486](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/HomeController.php#L478-L486): active/sort، إخفاء status/sort_by/deleted_at/created_at/updated_at، withSuccess أو withErrors دون HTTP status صريح في catch. doc id/name/icon/type/active_children. L125 مثال Dart تحت Node.js دون header، L159 cURL تحت Python بلا auth، L205–207 PublicKey/SecretKey بدل Authorization. L182/L230 placeholder غير واضح بخصوص Bearer. L300 ellipsis غير JSON صالح. A03-W03 قائم. U120.
## الحملات
[api.php L200](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L200)، [HomeController L489–500](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Api/HomeController.php#L489-L500) Campaign::firstOrNew وTopUpService/CardService status=1/is_offered=1، إخفاء image/image_driver/is_offered/sort_by؛ withSuccess. مثال id/name/start_date/end_date/topups/cards. لا إثبات صلاحية حملة وقتيًا من هذه الاستجابة؛ A10/A12. خمس أمثلة GET Authorization، prefix غير واضح؛ A03-CA12 قائم للaria والصور. لا تكرار.
## sidebar
6 مجموعات collapsible وروابط anchors وmobile toggleSideMenu (تعريف غير محسوم). L168 jQuery خارجي مع احتمال إعادة تحميل؛ L172–185 delegated copy باستخدام execCommand ثم نجاح Notiflix بلا تحقق؛ inline copyTextFunc لم يحسم تعريفه. L187–215 IntersectionObserver threshold .5 يبدل highlight. لا رابط مستقل لـgetBearer في sidebar. تكرر pills-tab/pills-tabContent وactive cURL مع aria-selected false وNode.js true. U121: اختبار clipboard denial/RTL/mobile/keyboard/anchors/tabs. لا اتصال CDN أو API.

### dark/bearer
| UI | دليل | وصف |
|---|---|---|
| section | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L7) | section |
| title | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L10) | heading |
| base | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L14) | baseUrl |
| method | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L18) | HTTP method |
| endpoint | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L24) | API URL |
| auth | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L27) | authentication |
| format | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L32) | JSON |
| public-key | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L51) | text input placeholder |
| secret-key | [L70](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L70) | text input placeholder; no real keys |
| api-key-link | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L29) | user.apiKey |
| success | [L300](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L300) | static success example |
| failure | [L322](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L322) | static error example |
| tab-cUrl-tab78 | [L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L83) | tab cUrl-tab78 |
| tab-PHP-tab78 | [L91](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L91) | tab PHP-tab78 |
| tab-Ruby-tab78 | [L97](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L97) | tab Ruby-tab78 |
| tab-Node-js-tab78 | [L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L104) | tab Node-js-tab78 |
| tab-Python-tab78 | [L111](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L111) | tab Python-tab78 |
| copy-panel-1 | [L154](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L154) | copy button |
| copy-panel-2 | [L185](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L185) | copy button |
| copy-panel-3 | [L213](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L213) | copy button |
| copy-panel-4 | [L231](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L231) | copy button |
| copy-panel-5 | [L260](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L260) | copy button |
| tab-OK-tab78 | [L274](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L274) | tab OK-tab78 |
| tab-Bad-Request-tab78 | [L282](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L282) | tab Bad-Request-tab78 |
| copy-panel-6 | [L311](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L311) | copy button |
| copy-panel-7 | [L332](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/bearer.blade.php#L332) | copy button |

### dark/category
| UI | دليل | وصف |
|---|---|---|
| section | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L7) | section |
| title | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L10) | heading |
| base | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L14) | baseUrl |
| method | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L17) | HTTP method |
| endpoint | [L23](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L23) | API URL |
| auth | [L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L26) | authentication |
| format | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L31) | JSON |
| id | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L39) | id |
| name | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L46) | name |
| icon | [L53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L53) | icon |
| type | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L61) | type |
| count | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L68) | active_children |
| success | [L282](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L282) | sample categories |
| failure | [L321](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L321) | sample error |
| tab-cUrl-tab7 | [L80](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L80) | tab cUrl-tab7 |
| tab-PHP-tab7 | [L88](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L88) | tab PHP-tab7 |
| tab-Ruby-tab7 | [L94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L94) | tab Ruby-tab7 |
| tab-Node-js-tab7 | [L101](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L101) | tab Node-js-tab7 |
| tab-Python-tab7 | [L108](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L108) | tab Python-tab7 |
| copy-panel-1 | [L149](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L149) | copy button |
| copy-panel-2 | [L168](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L168) | copy button |
| copy-panel-3 | [L195](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L195) | copy button |
| copy-panel-4 | [L213](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L213) | copy button |
| copy-panel-5 | [L242](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L242) | copy button |
| tab-OK-tab7 | [L256](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L256) | tab OK-tab7 |
| tab-Bad-Request-tab7 | [L264](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L264) | tab Bad-Request-tab7 |
| copy-panel-6 | [L310](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L310) | copy button |
| copy-panel-7 | [L331](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/category.blade.php#L331) | copy button |

### dark/campaign
| UI | دليل | وصف |
|---|---|---|
| section | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L7) | section |
| title | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L10) | heading |
| base | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L14) | baseUrl |
| method | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L17) | HTTP method |
| endpoint | [L23](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L23) | API URL |
| auth | [L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L26) | authentication |
| format | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L31) | JSON |
| id | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L39) | id |
| name | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L46) | name |
| start | [L53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L53) | start_date |
| end | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L61) | end_date |
| topups | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L68) | topups |
| cards | [L75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L75) | cards |
| success | [L302](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L302) | sample campaign |
| failure | [L381](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L381) | sample error |
| tab-cUrl-tab71 | [L87](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L87) | tab cUrl-tab71 |
| tab-PHP-tab71 | [L95](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L95) | tab PHP-tab71 |
| tab-Ruby-tab71 | [L101](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L101) | tab Ruby-tab71 |
| tab-Node-js-tab71 | [L108](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L108) | tab Node-js-tab71 |
| tab-Python-tab71 | [L115](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L115) | tab Python-tab71 |
| copy-panel-1 | [L157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L157) | copy button |
| copy-panel-2 | [L188](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L188) | copy button |
| copy-panel-3 | [L215](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L215) | copy button |
| copy-panel-4 | [L233](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L233) | copy button |
| copy-panel-5 | [L262](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L262) | copy button |
| tab-OK-tab71 | [L276](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L276) | tab OK-tab71 |
| tab-Bad-Request-tab71 | [L284](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L284) | tab Bad-Request-tab71 |
| copy-panel-6 | [L370](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L370) | copy button |
| copy-panel-7 | [L391](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/campaign.blade.php#L391) | copy button |

### dark/sidebar
| UI | دليل | وصف |
|---|---|---|
| group-getting-started | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L5) | collapse getting-started |
| anchor-introduction | [L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L12) | anchor introduction |
| anchor-authentication | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L17) | anchor authentication |
| group-forms-nav | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L24) | collapse forms-nav |
| anchor-getCategory | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L29) | anchor getCategory |
| group-New-Marketing-Campaigns | [L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L36) | collapse New-Marketing-Campaigns |
| anchor-getTopUps | [L41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L41) | anchor getTopUps |
| anchor-getTopUpsByCat | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L46) | anchor getTopUpsByCat |
| anchor-topUpDetail | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L51) | anchor topUpDetail |
| anchor-getTopUpServices | [L56](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L56) | anchor getTopUpServices |
| anchor-getServicesByTopUp | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L61) | anchor getServicesByTopUp |
| anchor-orderTopUp | [L66](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L66) | anchor orderTopUp |
| anchor-getTopUpReview | [L71](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L71) | anchor getTopUpReview |
| anchor-addTopUpReview | [L76](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L76) | anchor addTopUpReview |
| group-New-Card | [L84](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L84) | collapse New-Card |
| anchor-getCards | [L89](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L89) | anchor getCards |
| anchor-getCardByCat | [L94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L94) | anchor getCardByCat |
| anchor-cardDetail | [L99](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L99) | anchor cardDetail |
| anchor-getCardServices | [L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L104) | anchor getCardServices |
| anchor-getServicesByCard | [L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L109) | anchor getServicesByCard |
| anchor-orderCard | [L114](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L114) | anchor orderCard |
| anchor-getCardReview | [L119](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L119) | anchor getCardReview |
| anchor-addCardReview | [L124](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L124) | anchor addCardReview |
| group-order-list | [L132](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L132) | collapse order-list |
| anchor-topUpOrderList | [L139](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L139) | anchor topUpOrderList |
| anchor-cardOrderList | [L144](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L144) | anchor cardOrderList |
| group-campaign-nav | [L152](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L152) | collapse campaign-nav |
| anchor-getCampaign | [L157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L157) | anchor getCampaign |
| anchor-${sectionId} | [L197](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L197) | anchor ${sectionId} |
| mobile-toggle | [L165](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L165) | toggleSideMenu |
| jquery | [L168](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L168) | external script |
| copy | [L172](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L172) | delegated copy |
| copy-success | [L184](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L184) | unconditional success |
| observer | [L194](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php#L194) | IntersectionObserver |

### light/bearer
| UI | دليل | وصف |
|---|---|---|
| section | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L7) | section |
| title | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L10) | heading |
| base | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L14) | baseUrl |
| method | [L18](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L18) | HTTP method |
| endpoint | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L24) | API URL |
| auth | [L27](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L27) | authentication |
| format | [L32](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L32) | JSON |
| public-key | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L51) | text input placeholder |
| secret-key | [L70](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L70) | text input placeholder; no real keys |
| api-key-link | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L29) | user.apiKey |
| success | [L300](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L300) | static success example |
| failure | [L322](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L322) | static error example |
| tab-cUrl-tab78 | [L83](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L83) | tab cUrl-tab78 |
| tab-PHP-tab78 | [L91](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L91) | tab PHP-tab78 |
| tab-Ruby-tab78 | [L97](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L97) | tab Ruby-tab78 |
| tab-Node-js-tab78 | [L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L104) | tab Node-js-tab78 |
| tab-Python-tab78 | [L111](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L111) | tab Python-tab78 |
| copy-panel-1 | [L154](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L154) | copy button |
| copy-panel-2 | [L185](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L185) | copy button |
| copy-panel-3 | [L213](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L213) | copy button |
| copy-panel-4 | [L231](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L231) | copy button |
| copy-panel-5 | [L260](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L260) | copy button |
| tab-OK-tab78 | [L274](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L274) | tab OK-tab78 |
| tab-Bad-Request-tab78 | [L282](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L282) | tab Bad-Request-tab78 |
| copy-panel-6 | [L311](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L311) | copy button |
| copy-panel-7 | [L332](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/bearer.blade.php#L332) | copy button |

### light/category
| UI | دليل | وصف |
|---|---|---|
| section | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L7) | section |
| title | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L10) | heading |
| base | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L14) | baseUrl |
| method | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L17) | HTTP method |
| endpoint | [L23](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L23) | API URL |
| auth | [L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L26) | authentication |
| format | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L31) | JSON |
| id | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L39) | id |
| name | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L46) | name |
| icon | [L53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L53) | icon |
| type | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L61) | type |
| count | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L68) | active_children |
| success | [L282](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L282) | sample categories |
| failure | [L321](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L321) | sample error |
| tab-cUrl-tab7 | [L80](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L80) | tab cUrl-tab7 |
| tab-PHP-tab7 | [L88](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L88) | tab PHP-tab7 |
| tab-Ruby-tab7 | [L94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L94) | tab Ruby-tab7 |
| tab-Node-js-tab7 | [L101](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L101) | tab Node-js-tab7 |
| tab-Python-tab7 | [L108](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L108) | tab Python-tab7 |
| copy-panel-1 | [L149](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L149) | copy button |
| copy-panel-2 | [L168](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L168) | copy button |
| copy-panel-3 | [L195](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L195) | copy button |
| copy-panel-4 | [L213](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L213) | copy button |
| copy-panel-5 | [L242](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L242) | copy button |
| tab-OK-tab7 | [L256](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L256) | tab OK-tab7 |
| tab-Bad-Request-tab7 | [L264](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L264) | tab Bad-Request-tab7 |
| copy-panel-6 | [L310](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L310) | copy button |
| copy-panel-7 | [L331](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/category.blade.php#L331) | copy button |

### light/campaign
| UI | دليل | وصف |
|---|---|---|
| section | [L7](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L7) | section |
| title | [L10](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L10) | heading |
| base | [L14](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L14) | baseUrl |
| method | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L17) | HTTP method |
| endpoint | [L23](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L23) | API URL |
| auth | [L26](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L26) | authentication |
| format | [L31](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L31) | JSON |
| id | [L39](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L39) | id |
| name | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L46) | name |
| start | [L53](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L53) | start_date |
| end | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L61) | end_date |
| topups | [L68](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L68) | topups |
| cards | [L75](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L75) | cards |
| success | [L302](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L302) | sample campaign |
| failure | [L381](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L381) | sample error |
| tab-cUrl-tab71 | [L87](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L87) | tab cUrl-tab71 |
| tab-PHP-tab71 | [L95](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L95) | tab PHP-tab71 |
| tab-Ruby-tab71 | [L101](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L101) | tab Ruby-tab71 |
| tab-Node-js-tab71 | [L108](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L108) | tab Node-js-tab71 |
| tab-Python-tab71 | [L115](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L115) | tab Python-tab71 |
| copy-panel-1 | [L157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L157) | copy button |
| copy-panel-2 | [L188](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L188) | copy button |
| copy-panel-3 | [L215](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L215) | copy button |
| copy-panel-4 | [L233](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L233) | copy button |
| copy-panel-5 | [L262](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L262) | copy button |
| tab-OK-tab71 | [L276](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L276) | tab OK-tab71 |
| tab-Bad-Request-tab71 | [L284](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L284) | tab Bad-Request-tab71 |
| copy-panel-6 | [L370](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L370) | copy button |
| copy-panel-7 | [L391](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/campaign.blade.php#L391) | copy button |

### light/sidebar
| UI | دليل | وصف |
|---|---|---|
| group-getting-started | [L5](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L5) | collapse getting-started |
| anchor-introduction | [L12](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L12) | anchor introduction |
| anchor-authentication | [L17](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L17) | anchor authentication |
| group-forms-nav | [L24](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L24) | collapse forms-nav |
| anchor-getCategory | [L29](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L29) | anchor getCategory |
| group-New-Marketing-Campaigns | [L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L36) | collapse New-Marketing-Campaigns |
| anchor-getTopUps | [L41](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L41) | anchor getTopUps |
| anchor-getTopUpsByCat | [L46](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L46) | anchor getTopUpsByCat |
| anchor-topUpDetail | [L51](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L51) | anchor topUpDetail |
| anchor-getTopUpServices | [L56](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L56) | anchor getTopUpServices |
| anchor-getServicesByTopUp | [L61](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L61) | anchor getServicesByTopUp |
| anchor-orderTopUp | [L66](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L66) | anchor orderTopUp |
| anchor-getTopUpReview | [L71](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L71) | anchor getTopUpReview |
| anchor-addTopUpReview | [L76](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L76) | anchor addTopUpReview |
| group-New-Card | [L84](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L84) | collapse New-Card |
| anchor-getCards | [L89](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L89) | anchor getCards |
| anchor-getCardByCat | [L94](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L94) | anchor getCardByCat |
| anchor-cardDetail | [L99](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L99) | anchor cardDetail |
| anchor-getCardServices | [L104](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L104) | anchor getCardServices |
| anchor-getServicesByCard | [L109](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L109) | anchor getServicesByCard |
| anchor-orderCard | [L114](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L114) | anchor orderCard |
| anchor-getCardReview | [L119](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L119) | anchor getCardReview |
| anchor-addCardReview | [L124](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L124) | anchor addCardReview |
| group-order-list | [L132](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L132) | collapse order-list |
| anchor-topUpOrderList | [L139](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L139) | anchor topUpOrderList |
| anchor-cardOrderList | [L144](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L144) | anchor cardOrderList |
| group-campaign-nav | [L152](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L152) | collapse campaign-nav |
| anchor-getCampaign | [L157](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L157) | anchor getCampaign |
| anchor-${sectionId} | [L197](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L197) | anchor ${sectionId} |
| mobile-toggle | [L165](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L165) | toggleSideMenu |
| jquery | [L168](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L168) | external script |
| copy | [L172](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L172) | delegated copy |
| copy-success | [L184](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L184) | unconditional success |
| observer | [L194](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/resources/views/themes/light/partials/docx/sidebar.blade.php#L194) | IntersectionObserver |

## القبول
8 VIEW و234 UI-ELEMENT؛ 2 TEST PENDING؛ لا تشغيل أو tokens أو browser أو CDN. VISUAL_NOT_TESTED/NOT_RUN. 6 VIEW متبقية؛ لا إغلاق A08.
# ARCH-HTTP-001 — دورة الطلب
d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29T00:59:00Z | VERIFIED-SOURCE جزئي
[Apache](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/railway/apache.conf#L1-L25) يخدم الملفات العامة ويحول الباقي إلى index.php. [index](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/index.php#L34-L55) autoload ثم bootstrap ثم capture/handle/send/terminate. [bootstrap](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/bootstrap/app.php#L14-L55) يربط HTTP/Console Kernel وExceptionHandler. [Kernel](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Http/Kernel.php#L18-L54): middleware عام؛ web cookies/session/language/CSRF/bindings/validation/activity/preview؛ API throttle/bindings/validation. [RouteServiceProvider](https://github.com/7eaur/linksoft/blob/d166a513988abce8b705de057665f63a3fe04e70/project/project/app/Providers/RouteServiceProvider.php#L29-L54): api prefix و60/min حسب المستخدم أو IP؛ خمس مجموعات web: admin, web, admin-module, user-module, frontend-module؛ fallback 404 للويب. T2/T4 يحددان العقود والحماية الفعلية.
```mermaid
flowchart TD
 A[HTTP] --> B[Apache]
 B --> C[Static assets]
 B --> D[index.php]
 D --> E[Laravel bootstrap]
 E --> F[HTTP Kernel]
 F --> G[web middleware]
 F --> H[api middleware]
 G --> I[Web routes]
 H --> J[API routes]
 I --> K[Response]
 J --> K
```
NOT TESTED تشغيلًا.
# A03-N04 — عقود قراءة الكتالوج
المصدر b405dd9107583929ea280e091a945f0ced4ccba8 | PARTIAL / STATIC_ONLY. تعريفات محلية؛ الحراس/prefix النهائي A07. لا HTTP حي.
| Web GET | handler |
|---|---|
| cards | CardController::cardList ([web.php L180](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L180)) |
| top-ups | TopUpController::topupList ([web.php L181](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L181)) |
| axios/nav-search | FrontendController::navSearch ([web.php L190](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/web.php#L190)) |
| direct-topup/list/{catId?} | TopUpController::getDirectTopUp ([frontend-module.php L19](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L19)) |
| direct-topup/details/{slug?} | TopUpController::directTopUpDetails ([frontend-module.php L20](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L20)) |
| card/list/{catId?} | CardController::getCard ([frontend-module.php L35](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L35)) |
| card/details/{slug?} | CardController::cardDetails ([frontend-module.php L36](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/frontend-module.php#L36)) |
Web list: category/filter، TopUp search/my_range (range لا يرشح)، view+paginator. AJAX catId/offset/limit (Card6/TopUp16 افتراضيًا) → JSON categories عند غياب catId، cards/topUps. details slug → view أو 404؛ nav query → merged JSON.
| API GET | handler | المدخل/المخرج |
|---|---|---|
| get-card | CardController::getCard ([api.php L183](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L183)) | category_id/sort_by → cards |
| card/categories | CardController::cardCategories ([api.php L184](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L184)) | → categories |
| card/details | CardController::cardDetails ([api.php L185](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L185)) | card_id → details/reviewStatic/gateways |
| card/services | CardController::cardServices ([api.php L186](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L186)) | card_id اختياري → services |
| top-up/list | ShopController::topUpList ([api.php L152](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L152)) | search/category_id/sortByCategory/sort_by/offered/page → paginator items |
| top-up/details | ShopController::topUpDetails ([api.php L153](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L153)) | slug → topUp/reviewStatic/gateways |
| top-up/categories | ShopController::topUpCategories ([api.php L154](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L154)) | → categories |
| topup/services | TopUpController::topUpServices ([api.php L176](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L176)) | top_up_id اختياري → services |
| get-category | HomeController::getCategory ([api.php L199](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L199)) | → categories |
| get-campaign | HomeController::getCampaign ([api.php L200](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/api.php#L200)) | → campaign.topups/cards |
TopUpController::getTopUp/topUpDetails (id-based) موجودان مصدرًا لكن لا route مثبت لهما في routes/api.php المذكور، فلا يخلطان مع ShopController. لا تغيير لعقد API السابق؛ [API-CONTRACTS](../API-CONTRACTS.md). اختلاف visibility/price/campaign وpagination في [الخادم](../../04-modules/controllers/storefront-catalog.md).

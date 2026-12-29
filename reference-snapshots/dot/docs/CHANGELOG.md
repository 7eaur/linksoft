# Change history (railway-deployment)

Entries are appended newest last. The e20c272 (419 login) entry is recorded separately by the project owner and is intentionally not duplicated here. Exact patch for each entry: `git show <commit>`.

## 6d094a62 - Purge vendor demo cache/sessions/logs from storage
- Actor: Railway agent. Reason: the header menu showed "Live Streaming (4)", "China Direct (4)" etc. while every list page and `/direct-topup/list`, `/card/list` returned empty data. The repository ships a file cache (`storage/framework/cache/data/34/78/3478...`, expiry 9999999999) containing a serialized `cat_data` Category collection; `start.sh` copied it into the `/data` volume and `getHeaderMenuData` read it instead of the database (live categories table has none of these rows).
- Patch ranges: `Dockerfile` line 9 (purge cache/sessions/views/logs and the Firebase JSON from the image); `railway/start.sh` lines 28-33 (one-time purge of the same files inside `/data/storage`, guarded by `/data/.demo-cache-purged`). No database change.
- Tests: image builds; start.sh passes `sh -n`; live verification below.

## 7774d51e - Live visible-product counts; consistent top-up predicate; cache invalidation
- Actor: Railway agent. Reason: `categories.active_children` is maintained by a queued job (`QUEUE_CONNECTION=database`, no worker) so it can be stale.
- Patch ranges: `app/Models/Category.php` 16-43 (`booted()` forgets `cat_data`; `withLiveCounts()`); `app/Helpers/helpers.php` 858; `CardController.php` 31-32 and 65-66; `TopUpController.php` 35, 46 (`whereHas('activeServices')`, same predicate as `getDirectTopUp`), 76, 79.
- Tests: `tests/Feature/CategoryLiveCountTest.php` (4 tests, local MySQL with install.sql, stale count 4 vs live 0/1).

## 67e8c251 - 404 instead of 500 on two public routes
- Actor: Railway agent. Reason: route sweep returned 500 for `GET /blog-details` (no slug) and `GET /supported-currency?gateway=<unknown>`.
- Patch ranges: `Frontend/BlogController.php` 51-53; `User/DepositController.php` 22.
- Tests: `tests/Feature/PublicEdgeStatusTest.php`; full `tests/Feature` 8 tests / 17 assertions OK.

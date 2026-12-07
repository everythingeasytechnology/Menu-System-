# Project Code Audit & Performance Report

Date: 2 December 2026. Repository baseline: `bf5d029d984e6df510495d8b000ab7c857de8a36`. Scope: Laravel backend, Blade/Alpine frontend, API, schema definitions, configuration and deployment surfaces.

## A. Executive Summary

The application has useful foundations: parameterized Eloquent queries, business-scoped queries, eager loading, hashed passwords and bearer tokens, transactions, validation requests, and several appropriate composite indexes. However, it is not ready for an unrestricted production rollout. Immediate priorities are API authorization, OTP confidentiality, public maintenance endpoints, customer order access, and payment integrity.

Performance is unmeasured. Source review establishes repeated per-item queries, per-recipient notification writes, synchronous external mail, repeated bootstrap database access, broad polling responses and unbounded page sizes. These are scaling risks; this report claims no measured latency, throughput or improvement percentage.

**Evidence limits:** This is a static audit. No application requests, tests, benchmarks, database connections, migrations, package installations or configuration changes were performed. Database observations describe migrations and code, not the deployed schema or query plans. The repository was inventoried broadly, but not every source file received a complete line-by-line review. Parallel specialist reviews failed to return results; they are not counted as completed coverage. Third-party dependency vulnerability status and deployment configuration remain unverified. This report must not be represented as exhaustive security certification.

Confidence: **Verified** means directly established from source; **Likely** means the code supports a risk whose manifestation depends on runtime conditions; **Needs Testing** means execution or deployment evidence is required. Severity: CRITICAL = immediate security/data integrity/stability risk; HIGH = significant issue; MEDIUM = noticeable inefficiency/maintainability issue; LOW = minor improvement; INFO = observation.

## B. Critical Issues

### S1 — Staff can manage privileged staff accounts through the API

**CRITICAL · Verified · Priority 1.** `routes/api.php:65`, `routes/api.php:81`, `app/Http/Requests/Api/V1/ApiFormRequest.php:11`, `app/Http/Controllers/Api/V1/StaffController.php:38`, `app/Http/Controllers/Api/V1/StaffController.php:149`, `app/Http/Requests/Api/V1/Staff/StaffRequest.php:24`.

The API group requires a usable token but no role authorization. Request authorization always returns true. Staff access checks require only the same business and a target role other than owner. Staff creation and updates permit the admin role and password changes. A low-privilege employee can therefore create an admin or reset an existing admin's password within the same business. This is a privilege escalation path, even though cross-business access is checked. Introduce action-specific policies, require owner/admin authority for staff management, prevent unauthorized role promotion and protect equal/higher privilege accounts. Add negative tests for every employee role.

### S2 — Email OTP is disclosed to the requesting client

**CRITICAL · Verified · Priority 1.** `app/Http/Controllers/Api/V1/AuthController.php:176`, `app/Http/Controllers/Api/V1/AuthController.php:207`, `app/Http/Controllers/Auth/BusinessOwnerRegistrationController.php:95`, `app/Http/Controllers/Auth/BusinessOwnerRegistrationController.php:144`.

The unauthenticated API OTP endpoint returns the generated OTP in its JSON response. API and web registration use the same email-derived cache key, so an API-issued OTP can satisfy the web registration check without proving mailbox ownership. Remove the OTP from responses and logs, separate purpose-specific challenges, bind successful verification to registration, and consume challenges atomically. No actual OTP or secret is reproduced here.

## C. Performance Issues

| ID / priority | Evidence and current implementation | Why problematic / expected impact | Recommended optimization | Severity / confidence |
|---|---|---|---|---|
| P1 / 2 | `app/Services/OrderService.php:449`: queries a menu item and eager-loads variants inside each item loop; `:69` inserts items individually | Approximately two menu reads per submitted line plus individual inserts; repeated IDs repeat work. Longer transactions and more DB round trips | Fetch unique menu IDs with variants once, validate from a keyed collection, batch inserts where event semantics permit | HIGH / Verified |
| P2 / 2 | `app/Services/NotificationService.php:29`: loads every active employee, creates one notification and dispatches one push per person | Write and network fan-out grows with staff and order status changes; occurs inside order transactions | Batch inserts, transactional outbox, queue after commit, bounded batches and recipient filtering | HIGH / Verified |
| P3 / 2 | `config/services.php:41`, `app/Services/NotificationService.php:41`, `app/Services/ExpoPushService.php:38`: default after-response push, 10-second HTTP timeout per send | Sending after response can still occupy the PHP worker. Multiple recipients multiply occupied time; sync mode also holds transaction locks | Dedicated queue workers, after-commit dispatch, bounded HTTP concurrency and retry monitoring | HIGH / Likely |
| P4 / 2 | `app/Services/CustomerOrderExperienceService.php:74`, `app/Http/Controllers/Api/V1/AuthController.php:192`, `app/Http/Controllers/Auth/BusinessOwnerRegistrationController.php:59`: synchronous email | External latency occupies request workers; `config/mail.php:44` permits a 30-second API timeout | Queue receipt/welcome mail; apply strict timeouts and abuse controls to OTP mail | HIGH / Verified |
| P5 / 2 | `app/Providers/AppServiceProvider.php:37`, `app/Services/MailSettingsService.php:13`, `app/Services/MailBrandingService.php:54`, `:71`: settings/schema lookups during boot and branding | Ordinary requests depend on metadata/data queries; repeated logo rendering may repeat them | Request memoization and versioned shared cache with explicit invalidation; avoid schema inspection during normal traffic | MEDIUM / Verified |
| P6 / 2 | `app/Http/Middleware/AuthenticateApiToken.php:27`, `:38`, `:46`: token/user/business reads and token timestamp write every API call | Read polling generates writes and hot token rows; business relation may be fetched again by controllers | Reuse loaded relations; update last-used timestamps at a bounded interval | MEDIUM / Verified |
| P7 / 2 | `app/Http/Controllers/Api/V1/StaffController.php:33`, `PaymentController.php:25`, `KitchenController.php:23`: raw client `per_page` cast | Huge page sizes can hydrate large result sets and exhaust worker memory; invalid values have inconsistent behavior | Central integer validation and upper bound, e.g. 100; cursor pagination for streams | HIGH / Verified |
| P8 / 2 | `resources/views/kitchen-display.blade.php:191`, `:354`; `resources/views/orders.blade.php:515`, `:1010`; `resources/views/components/header.blade.php:181`; `app/Services/OwnerDashboardService.php:141` | Repeated polling reloads orders and several relations even when unchanged; synchronized clients amplify DB and payload cost | Incremental feeds, conditional responses, jitter/backoff, visibility suspension; consider tenant-authorized events | HIGH / Verified |
| P9 / 3 | `app/Services/OwnerDashboardService.php:53`, `:64`, `:225`; `app/Http/Controllers/Api/V1/DashboardController.php:45` | Multiple aggregate scans and date functions on indexed timestamps limit efficient range access | Half-open timestamp ranges, conditional aggregates and short-lived cached summaries; confirm plans first | MEDIUM / Likely |
| P10 / 3 | `app/Services/OwnerDashboardService.php:100`, `:113`: full menu with variants loaded into order pages | Payload and hydration grow with catalogue; kitchen uses the same page data service | Searchable paginated item picker; separate kitchen payload and project required columns | MEDIUM / Verified |
| P11 / 3 | `app/Services/MenuImageService.php:55`, `:64`, `:72`: full-resolution image decode without pixel limits/resizing | Compressed upload size does not bound decoded memory; large dimensions consume CPU/RAM | Pixel/dimension limits, resize derivatives and isolated image processing; test actual GD limits | HIGH / Likely |
| P12 / 3 | `app/Services/OrderService.php:273`, `:279`, `:519`: count, fetch and separate status fetch during recalculation | Extra round trips and repeated hydration on each status mutation | Consolidate aggregates/status calculation under consistent locking; benchmark realistic item counts | MEDIUM / Verified |

## D. Database Issues

### D1 — Race-prone order number generation

**HIGH · Likely · Priority 1.** `app/Services/OrderService.php:561`; unique constraint: `database/migrations/2026_08_08_000200_create_operations_tables.php:47`. `MAX(id)+1001` followed by an existence check is not an atomic allocator. Concurrent transactions can select the same number. The unique constraint prevents duplicates but one request can fail. Use a database sequence/atomic counter, or derive a display number after insertion; handle retryable collisions and deadlocks. Concurrency reproduction remains required.

### D2 — Coupon limits are checked separately from consumption

**HIGH · Likely · Priority 1.** `app/Services/CouponService.php:17`, `:37`, `:41`; `app/Services/OrderService.php:84`. Concurrent check-then-increment operations can exceed global/per-user limits. Anonymous orders bypass the per-user check. Lock the coupon row inside the transaction or use a conditional atomic update, and define an authenticated customer identity or explicitly disallow per-user coupons for guests. Define cancellation/reversal semantics.

### D3 — Inconsistent serialization of order mutations

**HIGH · Likely · Priority 1.** `app/Services/OrderService.php:153` locks in add-items, but status (`:107`), item status (`:233`) and payment (`:309`) paths do not acquire the same order lock. Concurrent recalculation, completion and item additions can overwrite totals or state. Use one locking protocol for all mutations, re-read state under lock and add concurrent integration tests. Transactions alone do not prevent lost updates.

### D4 — Indexes exist; production effectiveness requires plans

**INFO · Verified definitions / Needs Testing runtime.** `database/migrations/2026_08_08_000200_create_operations_tables.php:60` defines business/status/date, business/payment/date and business/date order indexes, plus location/status indexes at `:63`. Order-item and payment indexes exist at `:83`, `:100`. Coupon uniqueness and notification read indexes exist in `database/migrations/2026_08_08_000300_create_promotions_notifications_and_audits.php:46`, `:82`. Do not add duplicates blindly.

For feeds, compare the existing `(business_id, order_status, created_at)` with a plan using `(business_id, created_at, id)`; multi-status filtering and sorting may choose different plans. For coupon per-user counts consider `(coupon_id, user_id)` only after measuring. For payment latest lookups compare `(order_id, created_at, id)` with existing order/status indexing. These are candidates, not verified missing indexes. Inspect deployed indexes, cardinality and EXPLAIN ANALYZE on a safe staging replica before changes.

### D5 — Non-sargable date and substring searches

**MEDIUM · Likely.** `app/Http/Controllers/OrderOperationsController.php:51`, `:59`; `app/Http/Controllers/Api/V1/DashboardController.php:45`. Representative shapes are `DATE(created_at) BETWEEN ...` and `customer_name LIKE '%term%'`. Date wrapping and leading wildcards reduce normal B-tree effectiveness. Use timestamp ranges, bounded search, and evaluate full-text/prefix search for supported fields. GROUP BY date/item name and ORDER BY aggregate require work proportional to matching rows; consider daily rollups for long histories. No full scan was verified through an execution plan.

### D6 — GET page resolution can create business records

**HIGH · Verified.** `app/Services/OwnerDashboardService.php:22` updates the user or creates a business if the relation is absent. Read requests can silently repair/create data, and simultaneous requests can create multiple businesses. Provision explicitly in a transaction with enforceable ownership rules; fail clearly when required business context is absent.

The audit did not connect to MySQL or inspect the local SQLite database. Actual primary/foreign key state, orphan records, duplication, table sizes, pool limits and connection saturation remain unknown. Separate foreign keys do not inherently enforce matching tenant IDs across related rows; retain application checks and evaluate database constraints where practical.

## E. Security Issues

S1 and S2 above require immediate remediation. Additional findings follow.

| ID | Severity / confidence | Evidence, risk and recommendation |
|---|---|---|
| S3 | HIGH / Verified | `public/clear-cache.php:12`, `:33`: public script uses a hardcoded default-style query-string key to clear view/config/cache/routes. It bypasses route authentication and rate limits; query-string keys enter logs. Remove deployment scripts from the web root and use authenticated operational tooling. Live reachability was not tested. |
| S4 | HIGH / Verified | `public/setup-storage-link.php:12`, `:29`, `:40`: unauthenticated filesystem creation/link/copy operation with path output. Keep setup in CLI/deployment automation. Existing-directory guard reduces overwrite risk but does not supply authorization. |
| S5 | HIGH / Verified | `routes/api.php:62`, `app/Http/Controllers/Api/V1/Customers/CustomerOrderController.php:58`, `app/Services/OrderService.php:563`: public customer order lookup uses a sequential order number as its access selector. Require a high-entropy customer capability or signed access token and minimize returned order data. Related public status endpoint at `PublicMenuController.php:95` exposes status, total and timestamp by number. |
| S6 | HIGH / Verified | `routes/api.php:71`, `:123`, `:139`; `app/Http/Requests/Api/V1/ApiFormRequest.php:11`: business mutation, payment and reports share token-only access. Tenant checks do not grant role permissions. Define policies for business settings, catalogue, financial operations, reports and kitchen/waiter actions. |
| S7 | HIGH / Verified | `app/Http/Controllers/Api/V1/PaymentController.php:39`, `:51`; `app/Http/Requests/Api/V1/Payments/StorePaymentRequest.php:16`: caller chooses amount/status and any paid payment marks the order paid, including zero or insufficient amount. No gateway signature verification is present in this path. Separate authorized cash recording from verified gateway events, reconcile outstanding balance, enforce idempotency and reject inappropriate client-supplied paid status. |
| S8 | HIGH / Verified | `app/Services/OrderService.php:122`, `:395`: completing an order creates/overwrites a paid payment for the total without payment evidence. Combined with broad API access, operational completion can falsify settlement. Separate fulfilment and payment states; restrict settlement and verify the tender. |
| S9 | HIGH / Verified local configuration | `.env:2`, `.env:4`, `config/app.php:42`: supplied environment uses local mode and debug enabled. If deployed this way, web errors may reveal sensitive diagnostics. Disable production debug, protect environment files, verify actual server configuration. This is not proof of live disclosure. |
| S10 | HIGH / Verified | `app/Models/User.php:51`, `app/Http/Controllers/Api/V1/AuthController.php:111`, `:305`, `:335`: login tokens have no supplied expiry; password reset/change does not revoke existing API tokens. A stolen token can survive credential recovery. Use expiry, rotation and revocation on recovery/security changes. |
| S11 | HIGH / Verified | `routes/web.php:26`, `:29`, `app/Http/Controllers/Auth/BusinessOwnerRegistrationController.php:98`: login and registration OTP checking lack dedicated attempt limits. API endpoints have a broad 120/minute limiter (`AppServiceProvider.php:40`), not account/challenge-specific limits. Four-digit OTPs need strict per-challenge attempts, resend limits and expiry. Use account+IP controls and generic recovery responses. |
| S12 | MEDIUM / Verified | `app/Http/Controllers/Api/V1/AuthController.php:38`, `:216`: API registration requires no verified-email proof; OTP verification returns a boolean without establishing durable registration authorization. Enforce a purpose-bound verification record if mailbox verification is a product requirement. |
| S13 | MEDIUM / Verified | `app/Http/Controllers/Api/V1/AuthController.php:144`, `:160`, `:261`: public account existence responses enable enumeration. Minimize disclosure and apply endpoint-specific throttles. |
| S14 | HIGH / Likely | `app/Services/MenuImageService.php:45`: storage filename retains client extension. MIME/image validation and original extension can disagree; a malicious extension matters if the server executes uploads. Generate extension from validated/re-encoded content and prohibit script execution in storage. Deployment exploitability requires testing. |
| S15 | MEDIUM / Verified | `app/Services/ExpoPushService.php:25`, `:46`, `:55`, `:78`: raw device tokens/provider bodies enter logs. Redact identifiers, restrict logs and retention; avoid provider payloads containing personal data. |

Security positives and boundaries: passwords use the hashed cast (`app/Models/User.php:69`); API tokens are stored as SHA-256 hashes (`:55`); token middleware checks user/business status (`AuthenticateApiToken.php:31`); web login regenerates sessions (`BusinessOwnerLoginController.php:48`); customer web routes are signed (`routes/web.php:132`). Reviewed query values use bindings; no confirmed SQL injection was established. Blade escaping and static icon raw output do not establish XSS. Although several image rules list SVG, the installed validator excludes SVG unless explicitly allowed (`vendor/laravel/framework/src/Illuminate/Validation/Concerns/ValidatesAttributes.php:1512`); this report does not claim SVG upload XSS. CSRF is not disabled in inspected bootstrap code. Secure cookie enforcement depends on deployment (`config/session.php:172`) and should be verified. No package CVE is asserted without an advisory check.

## F. Code Quality Issues

| Finding | Severity / confidence | Evidence and recommendation |
|---|---|---|
| Large coupled order service | MEDIUM / Verified | `app/Services/OrderService.php:18` spans creation, pricing, state aggregation, payments, occupancy, audit and notifications across 602 lines. Extract tested domain operations with one transaction/locking strategy and explicit state transitions. |
| Broad request authorization default | HIGH / Verified | `app/Http/Requests/Api/V1/ApiFormRequest.php:11` returns true globally; explicit policies are required rather than assuming validated input is authorized. |
| Duplicate web/API business rules | MEDIUM / Verified | `app/Http/Controllers/Auth/BusinessOwnerRegistrationController.php:74` and `app/Http/Controllers/Api/V1/AuthController.php:38` differ on OTP, phone and business type validation. Share registration use cases and keep transport-specific responses separate. Menu and settings also have separate web/API controllers requiring parity tests. |
| Large inline frontend components | MEDIUM / Verified | `resources/views/orders.blade.php:515`, `resources/views/menu.blade.php:609`, `resources/views/settings.blade.php:774`: substantial client logic resides inside large templates. Extract modules for polling, API handling, printing and forms with focused tests. |
| Public demo masquerades as operations UI | MEDIUM / Verified | `resources/views/public-kds.blade.php:24`, `:32`, `:57`; `routes/web.php:128`: localStorage login and demo PIN operate only mock orders. This is not evidence of access to real orders, but can mislead operators. Clearly label or remove demo routes from production. |
| Image failures suppressed | MEDIUM / Verified | `app/Services/MenuImageService.php:55`, `:66`, `:92`: suppressed GD errors and unchecked copies may return a path without a valid output; Exception handling does not catch every Error. Validate successful writes, clean resources and report failures. |
| Mutable settings updated without atomic boundary | MEDIUM / Likely | `app/Http/Controllers/Api/V1/BusinessController.php:91`, `:99`, `:111`, `:168`: file deletion and multiple model updates can partially succeed. Stage files, transact database updates, delete replaced assets after commit and handle cleanup. |

No confirmed long-running memory leak was established. GD resources are destroyed in successful branches (`MenuImageService.php:67`), and QR resources are destroyed (`QrCodeService.php:67`). Peak decoded-image memory and worker occupancy are the supported concerns. No scheduled application cleanup is defined in `routes/console.php:6`; retention for notifications, audits, tokens and queue failures needs an explicit operational policy. Tests exist across authentication, tenant isolation, orders and dashboards, but were not executed; test file presence is not evidence of passing behavior or full coverage.

## G. Scalability Recommendations

| Target | Assessment |
|---|---|
| 1,000 concurrent users | **Needs Testing.** No supported capacity claim. At one poll every 20 seconds, 1,000 active clients create about 50 feed requests/second before notifications, browsing or writes. This is workload arithmetic, not measured server throughput. |
| 5,000 concurrent users | **Needs Testing.** Same assumption gives about 250 feed requests/second. Token writes, relation hydration and notification fan-out need measurement and reduction. |
| 10,000 concurrent users | **Needs Testing.** Same assumption gives about 500 feed requests/second; a 10-second kitchen interval doubles the corresponding polling rate. Infrastructure and dataset size are unknown. |
| Large tables | Use bounded date ranges, cursor feeds, validated pagination, measured indexes and daily aggregates; establish retention/archival policies. |
| High-volume background work | Dedicated queues with after-commit/outbox dispatch, idempotency, bounded retries/timeouts, dead-letter handling and queue-age alerts. |

Before scaling: fix authorization/payment consistency; capture p50/p95/p99 latency, error rate, query count/time, rows examined, lock waits/deadlocks, memory/CPU, PHP worker saturation and queue lag. Benchmark realistic tenant sizes and mixed customer/menu/order/kitchen/report workloads on isolated staging. Include simultaneous mutations, retries, long provider timeouts, soak tests and cache outages. Define acceptance criteria and test at 1,000/5,000/10,000 simulated sessions with documented arrival rates. Concurrent sessions are not equivalent to concurrent requests.

Database cache/session/queue defaults (`config/cache.php:18`, `config/session.php:21`, `config/queue.php:16`) and supplied local configuration consolidate operational traffic on MySQL. Evaluate Redis for shared cache/session/rate limits and queues after measurement; add worker supervision, health checks, backups and restore drills. Do not prescribe worker counts, connection pool sizes, replicas or sharding without hardware and workload data. Shared storage/CDN or object storage is needed before stateless horizontal scaling; local uploads require an explicit replication design.

## H. Optimization Roadmap

### Priority 1: Critical fixes

1. Enforce role/action policies, especially staff promotion/password changes, payments and business settings (S1/S6).
2. Stop OTP disclosure and require purpose-bound verification (S2/S11/S12).
3. Remove public maintenance/setup scripts from deployment (S3/S4), verify production debug settings (S9).
4. Protect customer order access with high-entropy capabilities (S5).
5. Separate payment verification from fulfilment, enforce balance/idempotency and serialize order mutations (S7/S8/D3).
6. Replace race-prone order numbering and coupon consumption; revoke tokens during account recovery (D1/D2/S10).

### Priority 2: High-impact optimizations

Batch menu reads and item writes; queue notification/mail work after commit; cap pagination; reduce polling response work; memoize/cache settings; measure query plans before index changes. Establish regression tests and a staging benchmark baseline before claiming gains.

### Priority 3: Medium-impact improvements

Use timestamp ranges, aggregate dashboard queries, introduce incremental feeds and searchable item selection, limit image dimensions and generate resized derivatives, centralize web/API rules and improve file-update consistency.

### Priority 4: Long-term improvements

Introduce explicit order/payment state machines and an outbox; modularize large templates/controllers/services; add operational telemetry, retention and archival workflows, performance budgets, dependency advisory checks and repeatable capacity/restore testing.

## I. File-wise Audit Summary

The following is a coverage ledger of important inspected files, not a claim that every inventoried file was fully audited.

| Files / location | Findings or scope |
|---|---|
| `composer.json:8`, `:35`; `package.json:5` | Laravel 13/PHP 8.3 declaration, QR dependency, Alpine/Vite/Tailwind stack and build/test scripts. Setup/test scripts may mutate state and were not run. Lockfiles inventoried; current advisories unverified. |
| `bootstrap/app.php:17`; `bootstrap/providers.php:5` | Routing, middleware aliases, API throttle and exception rendering inspected. |
| `routes/web.php:22`; `routes/api.php:30`; `routes/console.php:6` | Web/API/public/authenticated boundary and scheduler definition inspected; role authorization gaps and public endpoints identified. |
| `app/Providers/AppServiceProvider.php:28` | Mail/bootstrap DB work and generic API limiter. |
| `app/Http/Middleware/AuthenticateApiToken.php:16`; `EnsureBusinessOwner.php:15`; `EnsureSuperAdmin.php:12` | API status checks/token writes; web owner/admin and superadmin checks. |
| `app/Models/User.php:18`; `PersonalAccessToken.php:10`; `MailSetting.php:9` | Fillable/hidden fields, password/token hashing, expiry/revocation, encrypted SMTP password. Other models inventoried/query references scanned; complete relationship review not established. |
| `app/Http/Controllers/Api/V1/AuthController.php:38`; `Auth/BusinessOwnerRegistrationController.php:45`; `Auth/BusinessOwnerLoginController.php:28`; `Auth/PasswordResetController.php:26` | Registration/login/OTP/password recovery reviewed; S2/S10/S11/S12/S13. |
| `app/Http/Requests/Api/V1/Auth/RegisterRequest.php:9`; other Auth requests `:9`; `ApiFormRequest.php:11` | Validation and authorization rules inspected. |
| `app/Http/Controllers/Api/V1/StaffController.php:18`; staff requests `StaffRequest.php:10`, `StaffStatusRequest.php:10` | Same-business checks, privileged role updates and pagination. |
| `app/Http/Controllers/Api/V1/BusinessController.php:22` | Settings/profile response/update, role-specific owner method versus unrestricted settings; file consistency. |
| `app/Http/Controllers/Api/V1/ApiController.php:14` | Response resolution and business helpers; verify pagination metadata contract in future tests. |
| `app/Http/Controllers/Api/V1/KitchenController.php:17`; `WaiterController.php:19`; `PaymentController.php:20`; `Payments/StorePaymentRequest.php:9` | Tenant checks, unrestricted role access, paging and settlement integrity. |
| `app/Http/Controllers/Api/V1/PublicMenuController.php:70`; `Customers/CustomerOrderController.php:35` | Public order creation/status/show and merge flow inspected; predictable lookup and bounded-input concerns. |
| `app/Http/Controllers/OrderOperationsController.php:34`; `DashboardController.php:13` | History filters, tenant checks, operations validation and service delegation. |
| `app/Services/OrderService.php:27` | Creation, pricing, status/item/payment mutations, locking, occupancy release and numbering reviewed in full. |
| `app/Services/CouponService.php:11`; `NotificationService.php:13`; `ExpoPushService.php:22`; `app/Jobs/SendExpoPushNotification.php:23` | Coupon concurrency, fan-out, dispatch modes, retry/error behavior and logging. |
| `app/Services/OwnerDashboardService.php:22` | Business creation on reads, eager-loading, aggregates, full menu/order formatting and feed cost. |
| `app/Services/CustomerOrderExperienceService.php:20` | Payload/signed links/mail and receipt calculations inspected. Reconcile receipt totals/tax presentation against settlement in regression tests. |
| `app/Services/MailSettingsService.php:11`; `MailBrandingService.php:14`; `app/Mail/Transport/ZeptoMailTransport.php:24` | DB settings/branding access, external HTTP timeout, attachment materialization and provider errors. |
| `app/Services/MenuImageService.php:15`; `QrCodeService.php:23`; `ScanUrlService.php:7`; `BusinessOwnerPdfService.php:24` | Image/GD storage, QR generation/fallback, URL construction and handwritten PDF. QR fallback embeds third-party image URL (`QrCodeService.php:139`); review privacy and availability before relying on it. |
| Operations migration `2026_08_08_000200_create_operations_tables.php:14`; promotions migration `2026_08_08_000300_create_promotions_notifications_and_audits.php:14` | FK/index/uniqueness evidence checked. Remaining migration files inventoried and query/schema patterns searched; deployed state not checked. |
| `config/app.php:29`, `auth.php:98`, `cache.php:18`, `database.php:20`, `filesystems.php:16`, `logging.php:21`, `mail.php:38`, `queue.php:16`, `services.php:38`, `session.php:21` | Environment/defaults, storage, mail, queues, sessions and logging inspected. `.env` safety flags read with secret values redacted. |
| `public/clear-cache.php:12`; `setup-storage-link.php:7`; `.htaccess:21`; `index.php:14` | Public maintenance scripts, front-controller rewrite and entry point. |
| `resources/views/public-kds.blade.php:21`; orders/dashboard/kitchen/customer-track/header polling locations in section C | Demo state, polling and rendering patterns inspected; not all template lines reviewed. |
| `resources/js/app.js:222`; `resources/views/service-points.blade.php:630`; `menu.blade.php:609`; `settings.blade.php:774` | Printing/DOM/network entry points scanned. No confirmed XSS finding from search alone. |
| `tests/Feature`, `tests/Unit`, seeders, API resources and remaining controllers/requests | Inventoried and broad pattern searches performed; execution and complete per-file review remain outstanding. Existing audit/readiness Markdown files were inventoried but not adopted as verified evidence. |
| `public/build`, fonts, images, sounds, ignored storage and local SQLite file | Inventory/size observations only. Binary correctness and production serving/cache behavior unverified. Vendor/node_modules implementation audit excluded except targeted Laravel image-validator check. |

## J. Follow-up analysis of order ownership, settlement and reporting

### S16 — A location QR is treated as authority over the current customer's order

**HIGH · Verified from source · Priority 1.** The public scanner routes expose occupancy and order submission (`routes/api.php:51–60`). The scanner controller resolves a location, finds its oldest live order and appends items, then separately updates customer name, phone, email and notes. It sends confirmation using the resulting customer email and returns signed tracking and bill links. Occupancy also returns customer contact details and item instructions. A location identifier is shared across service sessions and cannot distinguish one party from the next. This creates independent privacy, order integrity and receipt delivery risks even if S5's public order lookup is removed. The repeat-order behavior is explicitly covered in `tests/Feature/CustomerScannerApiTest.php:403`, so a fix must preserve an intentional same-party reorder flow. Separate public location discovery, staff occupancy, and customer order ownership. Use a per-party session or order capability for existing-order mutations and do not change contact identity as a side effect of adding lines. References: `app/Http/Controllers/Api/V1/Customers/CustomerOrderController.php:26–55,71–118,144–170`, `app/Services/CustomerOrderExperienceService.php:50–74`.

### S5 clarification — Public order lookup includes personal and payment metadata

**HIGH · Verified from source · Priority 1.** The customer order details action loads payments and returns the staff-facing order resource. That resource exposes customer name, email, phone, notes and order items, and the nested payment resource exposes gateway transaction references and amounts. Introduce a customer-specific response contract, enforce order-level authorization before loading details, and review caching and log handling for these fields. References: `app/Http/Controllers/Api/V1/Customers/CustomerOrderController.php:58–68`, `app/Http/Resources/Api/V1/OrderResource.php:21–33`, `app/Http/Resources/Api/V1/PaymentResource.php:12–20`.

### D7 — Scanner merge selection is outside the mutation transaction

**HIGH · Likely under concurrent requests · Priority 1.** The controller checks occupancy before calling either create or append. The append path locks an existing order row, which cannot protect the initial decision when no row exists. Simultaneous first submissions can choose creation independently. Contact updates run after the append transaction and can fail or overwrite each other independently. Serialize selection and mutation on a stable service-session or location record, enforce the intended cardinality where supported, and use request idempotency to distinguish retries from separate orders. Validate new party turnover, simultaneous first orders and retry behavior in staging. References: `app/Http/Controllers/Api/V1/Customers/CustomerOrderController.php:35–44,84–98,144–170`, `app/Services/OrderService.php:27–36,150–158`.

### D8 — Service point settlement can partially complete and bypass payment reconciliation

**HIGH · Verified transaction boundaries, likely runtime inconsistency · Priority 1.** Settlement enumerates active orders and commits separately through the order service. A failure midway can leave a partly settled service point. Completion already marks the latest payment paid and fills it with the order total, so the subsequent cash branch is normally skipped after completion. A pending gateway record can therefore be recorded as paid without a gateway confirmation. Define whether settlement is atomic for the entire point. If it is, serialize against additions and close the active service session only after all payment checks succeed. If settlement is intentionally per order, return explicit partial results and make retries idempotent. References: `app/Http/Controllers/ServicePointController.php:133–173`, `app/Services/OrderService.php:105–124,395–417`.

### P13 — Web service point listing performs queries for each point

**HIGH · Verified query structure · Priority 2.** The list fetches all eligible points and then refreshes each model and loads live orders with items and payments inside its mapping loop. The extra reads scale with point count, plus relationship reads for nonempty order sets. The list also invokes point normalization, which can persist legacy fields during a GET. Load summaries in a bounded bulk query, fetch line details on demand, and migrate legacy normalization out of ordinary reads. Measure query count and payload bytes by point count before and after. References: `app/Http/Controllers/ServicePointController.php:31–45,208–213,226–254`.

### D9 — Reporting metrics differ across screens and do not consistently represent collections

**HIGH · Verified query semantics · Priority 2.** Daily/monthly API sales sum order totals without excluding cancelled orders or requiring payment. The web revenue summary excludes cancelled orders but includes unpaid totals, and its channel revenue includes cancelled orders. The web payment breakdown filters paid records by creation date, which can attribute a payment to an earlier period if it was recorded pending and settled later. The item-sales API groups by display name, so distinct products with the same name can merge and a renamed product can split across history. The category-sales route delegates to the same item grouping. Define booked sales, net sales and cash collections separately, choose the correct event date and tenant timezone for each, exclude cancelled lines as required, and group by stable product/category identity while retaining historical labels. References: `app/Http/Controllers/Api/V1/ReportController.php:16–36,49–61,91–95`, `routes/api.php:143–144`, `app/Http/Controllers/ReportController.php:24–47,96–105,124–134`.

### P14 — Reports can aggregate arbitrary history and discard pagination metadata

**MEDIUM · Verified source behavior · Priority 2.** Missing API report date filters allow tenant lifetime aggregation. Item sales executes a length-aware grouped pagination query and returns only the page items. The general API response helper resolves resource collections directly, bypassing their normal paginated response wrapper. Bound period and page size, return navigation metadata explicitly, and use a summary table for long periods after validating the metric definitions above. Estimate index benefit with staging plans and compare offset/cursor strategies on representative report volumes. References: `app/Http/Controllers/Api/V1/ReportController.php:49–61,91–95`, `app/Http/Controllers/Api/V1/ApiController.php:14–27`.

## Final Verification

The initial Git worktree was clean. The only intentional write was creation of this report with the patch tool. No application, migration, package manager, test runner or database command was executed. No database changes or package installs/updates were made by this audit. No existing source/configuration file was edited. Final Git verification is performed after report creation; Git does not prove unchanged ignored files, and a pre-audit cryptographic manifest of all ignored files was not captured. Therefore the report does not claim an independent byte-for-byte verification of every ignored/vendor/runtime file.

Remaining work for an exhaustive production audit: complete line-by-line coverage of unreviewed files, inspect actual schema/plans read-only, run isolated regression/concurrency/load tests with separate authorization, verify deployment controls, and check lockfile versions against current authoritative advisories. All recommendations above are proposals; none were applied.

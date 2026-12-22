# Smart Menu — SEO Audit & Codex Implementation Specification

**Website:** https://smartmenu.everythingeasy.in/  
**Product:** Smart Menu, powered by EverythingEasy Technology  
**Audit date:** 22 December 2026 (IST)  
**Market:** India; restaurant owners, cafés, bakeries, hotels and other food businesses  
**Status:** Public-site audit completed; repository, production configuration, Google Search Console (GSC), analytics and authenticated flows not available for inspection. Recommendations are implementation proposals, not completed changes.

## 1. Mission and non-negotiable instructions for Codex

Act as a senior Laravel/PHP engineer and technical SEO specialist. Improve organic discovery and qualified restaurant registrations without disrupting the live product. Use existing code architecture and public marketing design. Treat Laravel as likely based on observed session-cookie names and PHP response headers, not a verified framework version; inspect the repository before choosing files, commands or package APIs.

- Start with a **read-only repository audit**. Locate AGENTS.md, route definitions, middleware, public layouts, Blade/templates, existing styles, auth flows, storage, deployment rules and tests. Inspect git status; preserve user changes. Report actual file paths, conflicts and route names before editing.
- Preserve registration, login, logout, CSRF/session handling, authorization, tenant isolation, menus, orders, table/room QR tokens, waiter workflows, kitchen display, order states, billing, cash payment, feedback, reports and existing links. Confirm which features are implemented; never advertise a planned feature as live.
- No changes to database schema, existing models, API contracts, payment setup, order business logic, tenant identifiers or QR URL format just for SEO. New marketing pages/tools must not require changes to core operational tables. Do not add Razorpay/UPI integrations or claim payment support without verification.
- Do not blindly overwrite .htaccess, server rules, robots.txt, sitemap.xml, root routes or working templates. Do not disable WAF, security middleware or authentication; do not bypass security by trusting a User-Agent string. No scraping competitor assets or copying text.
- Keep changes incremental. Separate audit/fixes, marketing pages, content and optional tools into independent commits. Backups, staging, owner approval for DNS/TLS/WAF/live deployment, rollback instructions and regression tests are required.
- Never deploy, touch production data, add paid subscriptions, add analytics credentials, or submit pages to GSC without authorization/access. Use existing settings and env conventions; never expose secret keys, tokens, customer information or session cookies.
- Keep current visual identity and responsive UI; no full redesign. Use existing components/navigation and accessible markup. Prefer native HTML/server-rendered public pages to a SPA rewrite.
- Ask only for blockers: repository access, hosting/WAF access, confirmed pricing/feature list, approved screenshots, and GSC access/export if unavailable.

### Evidence labels

**VERIFIED** = directly observed in the audit's public HTTP responses, HTML or search retrieval.  
**INFERRED** = plausible explanation, to verify in repository/hosting.  
**UNKNOWN** = not tested or no authoritative data.  
**PROPOSED** = recommended new implementation or content.  
Competitor pricing/features are their advertised claims at audit time, not independently tested.

## 2. Executive summary and priority findings

The site has a real SEO foundation: direct HTTPS homepage HTML is server-readable, redirects are not needed to discover it, metadata exists, the canonical points to the product hostname, robots allows crawling, sitemap exists, a missing path returns a real 404, and the homepage has signup calls to action. The main opportunity is a reliable crawl path, correcting technical defects and expanding beyond one public marketing URL.

| ID | Severity | Evidence / observed result | Action |
|---|---|---|---|
| A01 | P0 | **VERIFIED:** search retrieval saw a verification interstitial titled “One moment, please...” rather than homepage. Direct GET returned 200 and full homepage HTML. | Investigate crawler-specific challenge and hosting logs; test GSC live. Do not conclude real Googlebot is blocked. |
| A02 | P0 | **VERIFIED:** JSON-LD key intended as `@context` contained escaped PHP/Blade-generated code; JSON can parse yet is semantically invalid for Schema.org. | Fix Blade serialization and add rendered-output schema tests. |
| A03 | P0 | **VERIFIED:** HTTP root GET returned 200 without a redirect; HTTPS returned 200. HTTP may expose session traffic and duplicate content. | Verify from multiple independent networks and configure safe HTTPS redirects; preserve QR paths, query strings and operational methods. |
| A04 | P1 | **VERIFIED:** robots.txt returned 200, allowed all, declared sitemap. XML sitemap returned 200 with only homepage. | Keep public pages crawlable, expand curated sitemap as pages publish; review private URL exposure. |
| A05 | P1 | **VERIFIED:** /login and /register returned 200; no robots meta or canonical was found in fetched HTML; sampled HTTPS HEAD responses showed no X-Robots-Tag. | Add noindex to auth routes without blocking crawl or impairing conversions. Verify from source. |
| A06 | P1 | **VERIFIED:** homepage navigation links mostly internal anchors, auth, YouTube and parent site; no separate commercial landing pages, blog or tools linked in sampled HTML. | Build intent-based public marketing routes and crawlable navigation. |
| A07 | P1 | **VERIFIED:** homepage title mentions EverythingEasy but not Smart Menu; H1 focuses free digital menus; promotional headings are mostly generic; no explicit FAQ section seen. | Refine text and metadata, retain current page design and working CTA. |
| A08 | P2 | **VERIFIED:** canonical is HTTPS host without trailing slash; sitemap uses root slash. Tracking-query variant returns 200 but points to same canonical. | Use one consistent serialized URL; normalize tracking URLs via canonical, not forced redirects. |
| A09 | P2 | **VERIFIED:** social title/description exist, no og:image/twitter:image in sampled head. favicon.ico responded 200 with zero bytes; declared PNG icon points to a storage profile image. | Provide stable product favicon and real social preview image. |
| A10 | P2 | **VERIFIED:** two embedded YouTube guides use lazy loading and privacy-enhanced URLs; multiple CSS breakpoints exist; homepage is 26,164 bytes in sampled GET. | Preserve lazy loading; measure actual mobile rendering, interactions and CWV; optimize only proven bottlenecks. |
| A11 | P0 | **UNKNOWN:** index coverage, backlinks, organic rankings, crawl stats, manual actions, query volume, CWV field metrics. Site-specific search did not surface matching pages. | Verify in GSC; search operator is not a complete index count. |

### 2.1 Public request evidence (22 Dec 2026)

| Request | Observed result |
|---|---|
| HTTPS / | Direct GET 200; text/html; 26,164 downloaded bytes; complete marketing markup |
| Search service opening / | Verification interstitial; legitimate Googlebot behavior not determined |
| HTTPS /robots.txt | GET 200 text/plain; 82 bytes; search service could not open |
| HTTPS /sitemap.xml | GET 200 application/xml; 260 bytes; search service could not open |
| HTTP / | GET 200, no redirect observed; confirm outside audit network |
| HTTPS /?utm_source=seo_audit | 200; homepage canonical unchanged |
| HTTPS /login | 200; title “Business Owner Login - EverythingEasy ServiceOS” |
| HTTPS /register | 200; title “Create Admin Account - EverythingEasy ServiceOS” |
| HTTPS /seo-audit-nonexistent-20261222 | 404, not soft 404 in this sample |
| HTTPS /favicon.ico | 200 image/x-icon; zero downloaded bytes |

Homepage title: `Free Digital Menu for Restaurants | EverythingEasy`. Description: `Create a free digital menu for your restaurant, café, bakery or hotel. Manage QR menus, online orders, menu items and daily operations with EverythingEasy.` Robots: `index, follow, max-image-preview:large`. Canonical: `https://smartmenu.everythingeasy.in`. One H1, “Free digital menu for restaurants.” Other visible sections include menu management, QR ordering, order operations, signup process, video guides and dashboard. Footer links to EverythingEasy Technology. Observed PHP 8.3.38 and Laravel-style cookie names; do not treat that as proof of the installed framework version. No authenticated tests performed. No actual Google rank, performance score or conversion data measured.

Current robots:
```txt
User-agent: *
Disallow:

Sitemap: https://smartmenu.everythingeasy.in/sitemap.xml
```
Current sitemap: one URL (`https://smartmenu.everythingeasy.in/`), with weekly change frequency and priority 1.0. This is not evidence that only one route exists.

## 3. Competitive SEO snapshot and opportunity

Sampled search results for restaurant QR menu and free digital menu in India. No ranking order, traffic estimates, keyword difficulty scores or volume claimed.

| Competitor | Public positioning (advertised) | Smart Menu response |
|---|---|---|
| [TableAdda](https://www.tableadda.com/) | Free QR menus, food courts, menu editing, analytics; advertising model. | Explain standalone restaurant workflow and actual pricing/limits; illustrate table-to-kitchen flow. |
| [GoOrderly](https://goorderly.in/solutions/free-qr-code-menu-for-restaurants) | Dedicated free QR menu page; free menu display, paid live ordering/payment tier. | Transparent pricing plus separate demo and table ordering page, if free ordering verified. |
| [Restroxa](https://www.restroxa.com/features/qr-ordering) | Advertises free QR ordering, POS, KDS and reporting; feature-specific pages and free maker. | Closest positioning overlap. Differentiate with actual UI, ease of setup, local support and restaurant case studies, not unverified superiority claims. |
| [Menuify](https://www.menuify.in/qr-menu-for-restaurants) | AI menu digitization, guest QR ordering, free and paid tiers. | Provide clear time-to-setup tutorial and menu editor screenshots; do not claim AI scanning if absent. |
| [Peppar](https://www.peppar.in/) | Free menu/listing; upgrades for ordering/POS and kitchen; AI import. | Show actual ownership and control of menu and orders; clarify free versus optional functionality. |
| [QRBanao](https://www.qrbanao.in/) | QR menu generator, campaigns, menu analytics and paid tiers. | Focus on usable free tools and real product onboarding. |
| [Ankdya](https://ankdya.in/qr-code-menu) | A no-signup tool with menu builder and printable table cards. | Launch genuinely functional browser-side QR and print tools, not just signup walls. |
| [RestoMenu](https://restomenu.in/) | India-focused QR menus, limited free table codes and paid plans. | Verify and explain Smart Menu table limits and supported language/options. |

Competitive takeaways: focused solution pages, pricing clarity, self-service demos, onboarding steps, screenshots, authentic FAQs and practical tools are visible opportunities. Free alone is not unique. Do not use competitor names in titles or claim superiority without current first-hand comparisons. Do not publish fake review stars, fabricated customer counts, revenue uplift or speed claims.

## 4. Keyword mapping and information architecture

Primary audience is restaurant decision-makers in India. Secondary audiences are café owners, bakery managers, hotel food-service managers and staff. These are proposed research seeds based on observed search intent, not measured volume/difficulty. Validate using Google Keyword Planner and GSC query/page export (India, Web, device, 28/90 days, brand vs nonbrand), then map one canonical target per intent. Avoid cannibalization between free digital menu, QR menu and menu maker.

| Priority | Proposed canonical route | Primary query cluster | Secondary queries | Intent / content |
|---|---|---|---|---|
| P1 | / | free QR code menu for restaurants; free digital menu for restaurants | restaurant QR menu India, Smart Menu EverythingEasy, digital restaurant menu | Commercial, overall product and signup |
| P1 | /qr-table-ordering | QR code table ordering system | scan to order restaurant, contactless table ordering, restaurant QR ordering | Commercial, guest-to-kitchen workflow |
| P1 | /restaurant-management-software | free restaurant management software | restaurant operations software, restaurant order management system | Commercial, broad platform overview |
| P1* | /kitchen-display-system | kitchen display system for restaurants | KDS software, kitchen order display, live kitchen orders | Commercial, verified KDS capabilities |
| P2* | /restaurant-billing-software | restaurant billing software | restaurant bill management, bill generation | Commercial, only if adequate real billing support |
| P2 | /digital-menu-for-cafes | QR menu for cafes | café digital menu, coffee shop menu QR | Vertical, cafe-specific example and workflow |
| P2* | /digital-menu-for-hotels | QR menu for hotels | hotel restaurant digital menu, room service QR menu | Vertical; room workflow only if implemented |
| P2 | /pricing | Smart Menu pricing | is Smart Menu free, free plan limits | Branded commercial; actual terms |
| P2 | /demo | Smart Menu demo | restaurant QR menu demo, digital menu sample | Product evaluation, isolated safe demo |
| P2 | /how-it-works | how Smart Menu works | how to set up Smart Menu | Branded task guide |
| P2 | /tools | free restaurant tools | restaurant QR and pricing tools | Useful hub |
| P2 | /tools/restaurant-qr-code-generator | restaurant QR code generator | menu QR generator from URL, QR code for restaurant menu | Functional tool; distinct from product homepage |
| P2 | /tools/table-qr-card-generator | printable QR table card generator | restaurant table tent QR template | Functional print tool |
| P3 | /tools/food-cost-calculator | food cost calculator | food cost percentage calculator | Functional financial arithmetic |
| P3 | /tools/menu-price-calculator | menu pricing calculator | food selling price calculator | Functional calculator |
| P3 | /tools/menu-maker | restaurant menu maker | free menu card maker, printable menu | Distinct from hosted digital menu; functional templates |
| P2 | /blog | Smart Menu blog | restaurant digital menu guides | Editorial hub |
| P2 | /contact | Smart Menu contact | Smart Menu support | Trust/support |
| P2 | /privacy-policy, /terms | brand legal queries | privacy, terms | Owner-approved content, not fabricated |

*Feature gate: only publish if distinct, supported and verified. P0 fixes precede publication. These slugs are proposed, not verified existing endpoints. Inventory existing routes first; reuse good existing ones (and map redirects for actual replacements). Homepage owns both broad QR-menu and digital-menu terms, so **do not add another near-identical /free-qr-code-menu or /digital-menu-for-restaurants page** without GSC/intent evidence of a distinct purpose. Merge similar content rather than duplicating keywords. Do not target POS, GST compliance, inventory, UPI, online payments or AI unless verified. Avoid nationally repeated city pages.

### Page metadata examples — draft, subject to feature/price review

| Route | Title | H1 | Description |
|---|---|---|---|
| / | Free QR Code & Digital Menu for Restaurants \| Smart Menu | Free QR code menu for restaurants | Create a free digital menu for your restaurant, café or hotel. Share your menu by QR code and manage menu items and orders with Smart Menu. |
| /qr-table-ordering | QR Table Ordering System for Restaurants \| Smart Menu | QR table ordering for restaurants | Let guests browse your digital menu and send table orders. See how staff manage orders with Smart Menu. |
| /restaurant-management-software | Restaurant Management Software \| Smart Menu | Manage restaurant operations with Smart Menu | Bring menus, live orders and day-to-day restaurant operations together in one platform. Explore the available Smart Menu features. |
| /kitchen-display-system | Kitchen Display System for Restaurants \| Smart Menu | Organize kitchen orders with Smart Menu | See how kitchen teams receive and manage restaurant orders using the Smart Menu kitchen display. |
| /pricing | Smart Menu Pricing & Free Plan \| Smart Menu | Smart Menu pricing | See which Smart Menu features are free, any limits, and how to create your restaurant account. |
| /demo | Restaurant Digital Menu Demo \| Smart Menu | Try a sample Smart Menu | Explore a sample digital restaurant menu and see the guest and owner experience before registering. |
| /tools/restaurant-qr-code-generator | Free Restaurant Menu QR Code Generator \| Smart Menu | Generate a QR code for your restaurant menu | Enter your existing menu link to generate a printable QR code. Download it and test it before placing it on tables. |

Each page must have a unique title and description, clear H1 and headings, accurate product information, canonical, internal links, working CTA and original screenshots/examples. Titles need not fit a rigid character count; concise and descriptive is preferred. Do not keyword-stuff or hide text.

## 5. Crawl accessibility and indexing implementation

### 5.1 Preflight commands (run in authorized repository / staging)

```bash
git status --short
git branch --show-current
# If Laravel and dependencies are installed:
php artisan --version
php artisan route:list
php artisan route:list --path=login
php artisan route:list --path=register
# Public read-only HTTP diagnostics; never print/store raw cookies or credentials.
BASE=https://smartmenu.everythingeasy.in
curl -sS -o /dev/null -w '%{http_code} %{url_effective} %{redirect_url}\n' "$BASE/"
curl -sS -o /dev/null -w '%{http_code} %{redirect_url}\n' "http://smartmenu.everythingeasy.in/"
curl -fsS "$BASE/robots.txt"
curl -fsS "$BASE/sitemap.xml"
curl -sS -D - -o /dev/null "$BASE/login" | grep -Ei '^HTTP/|^x-robots-tag:|^location:|^content-type:'
```

Capture dates, final URLs, status, content types, robots, canonicals, title/H1, visible copy, JSON-LD validation and sitemap URLs. Compare anonymous desktop/mobile requests to GSC live URL check. User-agent spoofing only diagnoses inconsistent responses; not proof of verified Googlebot behavior. Test with owner's access from hosting logs and reverse/forward DNS or Google's published crawler IP ranges. Never grant trust solely based on UA. Ask hosting support to ensure verified search crawlers can retrieve public HTML, assets, robots and sitemap without an interstitial; keep rate limits/bot protections on sensitive surfaces. Same publicly available content for users/crawlers. Inspect WAF and 5xx/403/429 patterns; distinguish genuine origin/backend errors from proxy challenges. No blanket allowlisting.

### 5.2 HTTPS and canonicalization

- Verify certificate and all public entrypoints, DNS host aliases, forwarded-proto handling, proxy/CDN and APP_URL configuration. HTTP may deliberately accept existing QR scans; redirect safely to HTTPS without changing token/path/query. Test printed QR codes before and after. Never use arbitrary host headers in canonical generation.
- Configure permanent 301/308 redirect for public GET/HEAD from HTTP if confirmed; review non-GET behavior separately so order/payment requests never lose their method/body. Use the actual hosting stack, e.g. Apache/cPanel or Nginx if verified; avoid loops behind proxies. Add HSTS only after secure connectivity and entire host scope are confirmed; do not apply parent-domain includeSubDomains blindly.
- Standard canonical for root: `https://smartmenu.everythingeasy.in/`. Choose existing route slash policy; sitemap, canonical and internal links must match. Canonicals are absolute, HTTPS, final 200, indexable; no fragments. Query trackers such as utm_* do not change canonical. Never strip functional QR/table/session parameters. Do not redirect parameterized app routes just for SEO.
- Use a single explicit canonical per public page, not every page pointing to homepage. Genuine duplicate legacy marketing URLs redirect 301 to the closest equivalent after review. Unknown URLs return actual 404/410 as appropriate. No catch-all redirect to homepage.

### 5.3 Indexability policy by route class

| Route type | Index policy | Sitemap | Access |
|---|---|---|---|
| Approved public landing pages, blog, tools | index, follow | Yes | Public GET |
| Published pricing, about/help/contact if useful | index, follow | Yes if canonical | Public |
| Login/register/password reset | noindex, follow | No | Existing auth workflow preserved |
| Dashboards/admin/waiter/kitchen/reports | authentication; noindex defense-in-depth where HTML is served | No | Existing role/tenant protection |
| Cart/checkout/order IDs/invoice/status/payment callback/API | not indexed; private/auth where applicable; X-Robots-Tag noindex where safe | No | Existing security and QR guest rules |
| Room/table-specific token and QR transactional menu URL | noindex; preserve exact URL and existing public/guest access requirements | No | Never expose tokens/crawl links |
| Restaurant public menu (owner opted into public discovery, distinct stable safe URL) | separate future decision, default noindex until approved | No until approved | No customer/order data or table token |
| Temporary demo/test/staging | noindex; protect staging with auth | No | Demo isolated from production orders |
| Search/filter/pagination | policy based on unique value; noindex low-value permutations | Curated only | No global parameter rewrite |
| Removed marketing page | 301 if equivalent, else 404/410 | No | No soft-404 catch-all |

Robots exclusion is not access control and cannot reliably deindex blocked URLs. If a public page must be removed from search, allow crawling to see noindex until processed, or protect it with proper auth. Do not remove existing protections to expose sensitive data for deindexing. Scope any header middleware to known route groups; never apply noindex to all Laravel pages accidentally. For PDFs or non-HTML endpoints, X-Robots-Tag may be appropriate. Verify headers after deployment.

### 5.4 robots.txt and sitemap

Current robots file is acceptable for initial public crawl. Keep it simple initially:
```txt
User-agent: *
Disallow:

Sitemap: https://smartmenu.everythingeasy.in/sitemap.xml
```
Before introducing disallows, confirm real route prefixes and crawling behavior. Do not block CSS/JS/images required for rendering. Do not list tenant tokens or secrets. Add disallows only for confirmed crawl traps or nonindexable technical endpoints where noindex visibility is not needed; private resources require authorization regardless.

Use static XML if publishing only a few pages, otherwise generate from a curated allowlist/marketing content registry, not all application routes or business rows. Avoid duplicate static and dynamic /sitemap.xml handlers. No DB migration required for static marketing pages. Only output approved canonical public 200 pages; exclude redirects/dead drafts/noindex/parameter URLs/auth/tenant paths. Accurate lastmod based on meaningful publication/update; omit if unavailable. Frequency/priority may be omitted. Use XML escaping and UTF-8; serve proper XML content type. Example after publishing and testing pages:
```xml
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc>https://smartmenu.everythingeasy.in/</loc></url>
  <url><loc>https://smartmenu.everythingeasy.in/qr-table-ordering</loc></url>
  <url><loc>https://smartmenu.everythingeasy.in/restaurant-management-software</loc></url>
</urlset>
```
Split into sitemap index only if scale warrants (50,000 URLs or 50 MB uncompressed per file max). Validate XML and compare every URL against actual page metadata/response. Submit sitemap in GSC after publication, request indexing for representative key pages (not repeated mass submission).

## 6. Structured data — observed defect and corrected approach

Raw live JSON-LD showed a key starting with PHP-generated context code instead of literal `@context`. Likely Blade interprets a directive with that name (inferred); inspect template and installed Blade packages. Build a PHP array outside Blade using literal keys; serialize safely. Never concatenate unescaped user content in script tags. Prefer a centralized SEO component shared only by public pages.

Example PHP payload (adapt actual Laravel code; do not copy blindly):
```php
$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => 'https://everythingeasy.in/#organization',
            'name' => 'EverythingEasy Technology',
            'url' => 'https://everythingeasy.in/',
        ],
        [
            '@type' => 'WebSite',
            '@id' => 'https://smartmenu.everythingeasy.in/#website',
            'name' => 'Smart Menu',
            'url' => 'https://smartmenu.everythingeasy.in/',
            'publisher' => ['@id' => 'https://everythingeasy.in/#organization'],
            'inLanguage' => 'en-IN',
        ],
        [
            '@type' => 'WebApplication',
            '@id' => 'https://smartmenu.everythingeasy.in/#app',
            'name' => 'Smart Menu',
            'url' => 'https://smartmenu.everythingeasy.in/',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web browser',
            'description' => 'Create digital restaurant menus and manage QR menu orders.',
            'provider' => ['@id' => 'https://everythingeasy.in/#organization'],
            // Conditionally add offers only after confirming actual visible free plan.
        ],
    ],
];
$schemaJson = json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP |
    JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
```
Use Blade `<script type="application/ld+json">{!! $schemaJson !!}</script>` only with server-controlled JSON encoded as above. Do not use a JS expression that outputs JSON.parse(...) in an ld+json block. Confirm literal @context exists, no PHP source substrings, valid JSON and stable IDs. Reuse actual parent organization ID if it differs. If real free plan confirmed and displayed, add:
```json
"offers": {"@type":"Offer","price":"0","priceCurrency":"INR"}
```
Google software-app rich result eligibility requires additional supported properties (including a legitimate review or aggregateRating as applicable). Without genuine qualifying reviews, do not invent them; Schema.org markup may be valid without rich-result eligibility. Do not claim Android/iOS native apps; browser support is not an installed app.

Other markup:
- BreadcrumbList on actual navigable subpages with visible breadcrumb hierarchy, absolute URLs, ordered positions.
- BlogPosting/Article on genuine posts with real author, publish/updated date, representative image and headline.
- FAQ content is primarily for users; Google FAQ rich results are restricted, so do not promise FAQ snippets or add FAQ schema solely for rankings.
- VideoObject only where genuine video metadata (thumbnail, upload date, URL/duration) can be verified and aligned with visible embedded guides; use dedicated video pages only when warranted.
- Do not mark Smart Menu as a Restaurant or fake LocalBusiness location. Parent company Organization details must be accurate. Validate with Schema Markup Validator and Google Rich Results Test; no fabricated ratings.

## 7. Marketing page implementation

### Architecture (adapt to repository reality)

Use a separate public marketing route group and layout. If Laravel Blade:
- Reuse current welcome/marketing view and components; create e.g. `resources/views/marketing/`, shared `layouts/marketing.blade.php`, `components/seo-head.blade.php` only if consistent with project conventions.
- A marketing metadata registry/config or controller view model supplies title, description, canonical, robots, optional image and schema per route. Auth layout should set scoped noindex, not inherit indexable marketing metadata.
- Define static routes with named route helpers using existing web middleware; verify any generic tenant slug or fallback route precedence. Audit wildcard interactions both before and after.
- Generate canonical from configured trusted public origin and known route, not untrusted Host or request query values.
- Existing site header/footer CTA should use actual named register/login routes or verified existing URL. Avoid fake forms or separate registration systems.
- If using static/shared hosting without SSH, accept deployment via existing approved cPanel workflow. Do not force a new build system.

### Homepage improvements without redesign

1. Hero: replace copy with descriptive H1 and succinct product proposition; keep visuals, working signup and video link. Add demo link after demo works.
2. Three visible blocks: digital menus, QR table ordering, live order/kitchen operations. Link each actual feature to its distinct landing page.
3. How it works: register business → create categories/items → generate and test QR → receive/manage order (only if live).
4. Show real screenshots of menu editor, guest menu, live orders, kitchen display and bills when verified. Do not leak live restaurant data; use synthetic sample business.
5. Pricing/limits (verified by owner), FAQ with actual answers, support contact and parent company branding.
6. Keep existing video guides, label sample UI honestly. Add captions/transcripts of substantive owner-approved content.
7. Footer: public features, tools/blog, how-it-works, pricing, demo, contact, privacy and terms, owner login; retain EverythingEasy Technology link.

FAQ draft questions: Is Smart Menu free? Do guests need an app? How do I update prices? Can I keep the same QR after updates? Does each table have its own QR? How does a kitchen receive an order? Can I use a phone/tablet? Which payment methods are available? What support and account limits apply? Answer only from confirmed functionality/policy. Do not claim “free forever”, unlimited use, zero commission or no credit card unless confirmed.

### Subpage content briefs and conversion flow

Every commercial page: descriptive hero + one working primary signup CTA; actual user problem; verified capability steps; product screenshot with accessible alt; interactive or linked demo; practical use case; constraints; FAQ; relevant links. No arbitrary word count requirement.

- QR ordering: guest scans existing table QR, browses, submits order, staff receives and updates status. Cover table identification, no app if confirmed, fallback for connectivity, waiter assistance. Link menu homepage, kitchen display, demo.
- Restaurant management: show owner workflow (menu, orders, staff, billing/reports only confirmed). Avoid representing Smart Menu as a full POS unless true. Link actual module pages.
- KDS: order queue, statuses and staff workflow on test data; latency/printing only if tested. Link QR ordering and dashboard demo.
- Billing: actual bill generation and cash settlement; do not claim GST invoicing, accounting integrations or payment gateway. If insufficient feature depth, omit page and cover as a section.
- Café: café-specific sample drinks, snacks, price updates and QR table use. Hotel: room/menu-specific workflow if verified; don't repeat café template with synonyms.
- Demo: use sanitized fixture-only guest/menu views. Disable real order submission or label simulated orders; never access a live tenant. If no safe demo exists, provide screenshots and existing guides.
- Pricing: state actual plan, limits, support and optional fees. Confirm with owner before publishing. Pricing transparency is more valuable than vague promotional copy.
- Contact/about: EverythingEasy Technology, Balawala, Dehradun, Uttarakhand, India; +91 86308 40577, info@everythingeasy.in (owner-provided marketing contact; reconfirm Smart Menu support). Link https://everythingeasy.in/. No fabricated company address details or customer claims.

## 8. Internal links and content governance

Homepage links direct to feature pages, tools hub, blog, demo and pricing. All indexable content reachable through actual HTML anchors, not JS-only click handlers. Each commercial page links to 2–4 truly related supporting pages; articles link to the relevant main commercial page and functional tools; tools link to use-case guide and signup. Use descriptive anchors and breadcrumbs; maintain 2–3 clicks from root where practical. Avoid sitewide keyword-heavy links and irrelevant exact-match repetition.

Add one Smart Menu product section/portfolio page or link on EverythingEasy Technology website (separate owner approval), using natural branded anchor and product screenshot. Keep the subdomain for now; no SEO-only domain migration. Track parent referral vs organic acquisition.

For competing URLs: compare GSC query-page matrix, impressions/clicks over 28/90 days, content intent, backlinks and conversions before action. Distinguish normal multi-page visibility from genuine cannibalization. Consolidate redundant pages with reviewed redirects; update sitemap and internal links. Do not noindex productive pages simply because query overlap exists.

## 9. Blog / editorial strategy

Publish 1–2 high-value guides per week when verified screenshots and editorial review are available. Each post has original steps/examples, a truthful author, date, references if claims require them, relevant feature/tool links and clear CTA. No automated mass articles. Drafts noindex or inaccessible until approved.

| Week | Suggested article slug under /blog | Target question | Main internal destination |
|---|---|---|---|
| 1 | /how-to-create-qr-code-menu | How do I make a free QR menu for my restaurant? | / and QR generator |
| 1 | /digital-menu-vs-paper-menu | Digital menu vs paper menu | / |
| 2 | /qr-table-ordering-guide | How does restaurant QR ordering work? | /qr-table-ordering |
| 2 | /print-qr-codes-for-restaurant-tables | How to print and test a table QR | Table card tool |
| 3 | /restaurant-menu-update-guide | How to update items/prices without reprinting | /, how-it-works |
| 3 | /kitchen-display-system-guide | What is a KDS and how do staff use it? | /kitchen-display-system (only if published) |
| 4 | /food-cost-percentage | Calculate food cost percentage | Food cost calculator |
| 4 | /restaurant-menu-pricing | How to calculate selling price from food cost | Menu price calculator |
| 5 | /cafe-digital-menu-guide | Set up a digital café menu | /digital-menu-for-cafes |
| 5 | /restaurant-order-management-guide | Organize dine-in orders | Restaurant management |
| 6 | /digital-menu-setup-checklist | Owner onboarding checklist | /how-it-works |
| 6 | /qr-menu-troubleshooting | Why won't a QR code scan? | QR generator |
| 7–8 | /case-studies/[approved-slug] | Real restaurant setup experience | Relevant features/demo |

Avoid thin “best 10” affiliate-style posts and copied competitor material. Use first-hand tests, consented customer testimonials and attributed metrics only. For India / Hindi localization, consider original translated pages after demand validation; correct hreflang reciprocal pairs only with genuinely translated content, not English duplicates.

## 10. Free SEO tools — separate optional workstream

Goal: deliver usable utilities without sign-in for basic operation; convert interested owners to existing registration. Browser-first and no data storage by default. Index tool shell/instructions; do not index generated outputs, query permutations or uploaded content. Never create arbitrary redirect services or unsafe public file hosting. No new dependencies until license/security review. Scope UI to existing marketing style and preserve app functionality.

| Tool | Inputs and outputs | Acceptance / safeguards |
|---|---|---|
| Restaurant QR code generator (P2) | HTTP(S) menu link → local QR preview, PNG/SVG/print download | Validate URL scheme/length; no server fetching, redirect, token generation or analytics capturing URL. Generate QR locally with audited library. Warn users never to enter sensitive links; test phone scan and high contrast/quiet zone. |
| Table QR card generator (P2) | Menu link, restaurant name, optional table display label, style → printable card PDF via print CSS or PNG | General menu URL only unless owner intentionally uses an existing approved table link; table label does not create a valid Smart Menu table ID. Scan after printing. Sanitize text; no embedded tracking. |
| Food cost calculator (P3) | Ingredient quantities/unit costs and selling price → total cost, margin and food cost % | Use same units; positive inputs; handle zero price, rounding; cost % = cost / selling price × 100. Clarify excludes overhead/tax unless entered. |
| Menu price calculator (P3) | Food cost and desired food-cost % (0 < percent ≤100) → suggested price | price = food cost / (target percentage / 100). Example ₹60 / 0.30 = ₹200. This is arithmetic, not a promise of profit. |
| Menu maker (P3) | Local entry of sections/items/prices → editable preview, printable menu | Accessible HTML, mobile/print styles, local-only data, optional export; no public hosting or login unless explicitly opted into existing product. |
| Profit calculator (later) | Revenue, COGS, operating costs → estimated operating profit/margin | Explain period/unit assumptions, handle negative result and zero revenue. |
| Bill template generator (later) | Generic item quantities, prices, user-entered discount → sample printable estimate | Keep distinct from production billing, label template not legal tax invoice; no GST compliance claim; no stored customer PII. |

Test valid/invalid/empty inputs, Unicode, huge values, QR readability on mobile, XSS prevention, keyboard controls, print overflow and download MIME. Do not publish empty “coming soon” tool routes or perform health/legal/financial advisory claims. Signup CTA should be optional and point to existing register route, not interrupt tool completion.

## 11. Performance and mobile technical SEO

No lighthouse/CrUX score was collected; direct response size/timing is not CWV. Run Lighthouse mobile on representative production/staging pages and PageSpeed Insights; record lab results and field data if available. Official good field thresholds at 75th percentile: LCP ≤2.5 s, INP ≤200 ms, CLS ≤0.1. If field data unavailable, record that explicitly. Compare before/after. Investigate TTFB, render-blocking styles/scripts, font loading, unoptimized screenshots and layout stability.

- Preserve existing responsive CSS, lazy YouTube embeds and titles; optionally replace iframe with consent-aware click-to-play thumbnail if better measured performance. Do not autoplay.
- Add responsive image sizes, dimensions, proper alt, WebP/AVIF when supported; do not lazy-load LCP hero image. Avoid huge screenshots, excessive animation and third-party trackers.
- Use stable branded favicon, real Open Graph 1200×630 preview image, Twitter large image card if asset available. Check 200 image content type and correct branding.
- Use public caching only for safe static assets/marketing HTML with no personalized content, CSRF tokens or Set-Cookie leakage. Current cache-control private/no-cache is not itself a defect. Never cache authenticated dashboards/tenant carts/orders/shared session responses. Audit actual session use before changing marketing cache behavior.
- Accessible semantic HTML, keyboard focus, mobile menu, meaningful labels, readable contrast, reduced motion, no horizontal overflow, responsive images/forms. Test 360/390/768/desktop widths and Android/iOS browser QR scan workflow. Avoid adding libraries for simple marketing layout.
- Minimize exposed server version headers if hosting permits after testing; security hardening is secondary and not a ranking promise.

## 12. GSC, analytics, KPI and off-site strategy

Owner tasks (not performed during audit):
1. Verify a URL-prefix GSC property `https://smartmenu.everythingeasy.in/`; parent domain property can also encompass subdomains if owner controls DNS. Keep product-level reporting separate. Use Live URL Inspection for homepage, robots/sitemap and each published template; compare indexed vs live HTML, selected canonical, crawl allowed, indexability and last crawl.
2. Review Pages report, sitemap status, Crawl Stats, Manual Actions, Security Issues and CWV. Export Performance query/page/day/device/country data for 28 and 90 days, search type Web, India segment plus full market. Search operator absence is not evidence of zero indexed URLs.
3. Capture baseline before deployment. Submit validated sitemap, inspect representative URL(s), monitor indexing and server logs weekly. Do not use indexing API for generic marketing pages.
4. Add analytics only if owner approves tags and privacy/consent handling. Reuse an existing GA4 property or create an approved product data stream. Use domain-safe cross-domain referral setup if necessary; do not capture customer names, emails, order IDs, QR tokens, menu URLs submitted into tools, payment details or sensitive parameters.

Proposed events (only once per real success; avoid duplicate page-view tagging): `marketing_cta_click`, `demo_open`, `tool_complete`, `registration_start`, `sign_up` (confirmed success, not button click), `first_menu_published`, `first_qr_generated`, `first_order_received` (aggregate analytics, no tenant/customer PII). Use safe route category, CTA location, and marketing source values; no query/token leakage. Existing backend logic unchanged unless a safe analytics event hook is specifically approved.

| Weekly KPI | Baseline | Monitoring |
|---|---|---|
| Valid approved marketing URLs indexed | Unknown | GSC Pages / inspections |
| Nonbrand impressions & clicks | Unknown | GSC query export |
| Query-to-page overlap and CTR | Unknown | GSC segmented reports |
| Organic owner registrations | Unknown | Consent-aware analytics and aggregate approved counts |
| Registration → first published menu conversion | Unknown | Verified anonymized events |
| Crawl errors, 5xx, verification challenges | Unknown | Hosting/GSC |
| CWV | Unknown | GSC/PSI |

Set measurable goals after baseline, e.g. all approved pages technically indexable with zero critical schema errors, and month-over-month nonbrand impressions/qualified signups trending upward. No guaranteed ranking, traffic or exact indexing timeline.

Authority: publish genuine restaurant case studies in and around Dehradun, share useful QR templates/guides with hospitality communities, add parent portfolio link and relevant software directories when eligible (Product Hunt, AlternativeTo, G2/Capterra per their criteria), earn partner references and customer-approved links. Do not buy backlinks or require keyword-heavy sitewide footer links on customer sites. Optional brand attribution must not be a manipulation scheme; qualify sponsored links. Do not create a fake Smart Menu Google Business Profile for online-only software. Use existing EverythingEasy Technology profile if genuinely eligible; city-specific case study pages only if unique evidence/local service coverage. No bulk city slug generation.

## 13. Implementation order and acceptance criteria

| Phase | Tasks | Required output / gate |
|---|---|---|
| P0: first 1–3 working days | Repo + route inventory; record baseline; reproduce schema issue; fix serialization; coordinate verified crawler accessibility and HTTPS | Existing features unchanged; HTML contains literal @context; no source code inside JSON-LD; GSC/hosting verification remains owner task |
| P1: days 4–10 | Route-specific index controls, canonical & sitemap policy, homepage SEO text, social preview/favicons, public nav and CTA mapping | Anonymous public GET 200, indexable and self canonical; auth noindex; 404 remains real; robots and sitemap valid |
| P1: days 11–20 | Implement only verified feature landing pages, price/how-it-works/demo/contact as content ready; internal links | Distinct intent, no route collisions, accurate copy, no broken CTA, no dummy pages |
| P2: weeks 4–6 | Blog hub + first guides; QR generator and table card tools | Editorial approval; functioning outputs and scans; accessibility and security test |
| P3: weeks 7–12 | Calculators/menu maker, customer case studies, selective links, GSC review and UX optimization | Data-driven iteration, maintain baseline comparison; no traffic promises |

Timeline is proposed engineering/content sequencing, not an estimate of guaranteed rankings. Tools are optional scoped additions, not prerequisites for crawler fixes.

### Verification matrix (Codex must execute feasible staging tests)

- [ ] Git diff only affects agreed files; no unrelated formatting or core model/controller changes.
- [ ] Public GET/HEAD / and every published route returns 200, correct content type, unique title/description, one H1, one correct canonical, indexable robots.
- [ ] HTML present without JavaScript; links use actual href; mobile rendered copy visible; every CTA resolves correctly.
- [ ] JSON-LD parsed by JSON parser; literal @context and expected graph/IDs; no Blade/PHP leakage; no fake review or unconfirmed feature claims.
- [ ] Tracking-query homepage canonical matches clean root. HTTPS redirect tested independently; no loop and preserved QR query/path. Sensitive non-GET semantics unchanged.
- [ ] /robots.txt and /sitemap.xml 200; sitemap validated and contains only indexable canonical public URLs. Every listed URL checked.
- [ ] Login/register noindex, follow (or equivalent header), no sitemap entry; authentication functionality unchanged.
- [ ] Test protected dashboard/role routes return expected redirect/401/403 without disclosure; tenant A cannot access tenant B; no newly leaked QR tokens or order data.
- [ ] Use synthetic staging account; registration, login/logout, forgot password (if supported), menu create/edit, category/item update, existing QR scan, cart/order, waiter and kitchen flow, status, bill/cash payment, feedback/reports as applicable. Do not create real orders in production.
- [ ] Existing printed QR and room/table token URLs continue to work; no global URL sanitation touching them.
- [ ] Unknown path 404; no soft-404; existing public redirects verified. Footer/mobile navigation usable and all links crawlable.
- [ ] Test optional tools for input validation and QR scanning/printing; no user-generated output indexed or logged.
- [ ] Accessibility, responsive and performance check; compare measured baseline and after. No random Lighthouse score presented.
- [ ] Existing automated tests run; document failures preexisting vs introduced. Add feature tests (Laravel if confirmed) for status, robots, canonical, schema, sitemap membership and no route collision.
- [ ] GSC live inspection, external verification of bot access, sitemap submission and field data review performed by authorized owner; otherwise record pending.
- [ ] Staging/production deployment and rollback approved; check release logs and live smoke tests.

### Suggested test automation (adapt to actual framework)

Use framework HTTP tests (e.g. Laravel feature tests if available), assertStatus / assertHeader where applicable, parse HTML with approved parser, parse JSON-LD blocks using JSON_THROW_ON_ERROR, parse XML using non-network parser. Validate uniqueness of links/title/canonical and assertions for each registry route. Verify serialization of unsafe HTML in schema strings. Do not use production credentials in test fixtures. Run existing test command (e.g. php artisan test or project's documented equivalent) only in isolated environment, not against production DB. Include manual test list where automation unavailable.

### Release & rollback

Before deployment: record commit/backup, export current public route inventory and sitemap, save original host rules, verify safe migration-free changes. Deploy independent marketing code first in staging. Use project’s documented cache/rebuild steps; never clear live sessions/data indiscriminately. Confirm live TLS, bot access and redirects with owner/host. Monitor auth error rates, order workflow errors, 5xx/403/429, sitemap and canonical drift. If regressions, revert SEO commits or host rule changes independently; restore prior sitemap/robots if necessary. Re-test printed QR codes and auth. Do not roll back user data. Keep all operational endpoints intact.

## 14. Codex expected deliverables/report

1. Repository audit: actual routes, file paths, framework/version, baseline, detected route conflicts and exact effect of planned changes.
2. Change summary by priority and changed file list, including reason and test coverage; show proposed vs implemented items separately.
3. Keyword-to-canonical route mapping and published/draft/feature-gated status.
4. SEO component and tests, validated sitemap/robots and rendered schema output where applicable.
5. Before/after evidence, commands executed and actual results; don't fabricate data or mark unperformed checks complete.
6. Staging release and rollback instructions, exact manual hosting/GSC tasks still needed.
7. Open questions: approved feature list and limits, pricing model/commission, native app/payment availability, public tenant menu indexing policy, production WAF/HTTPS settings, support contact and screenshot rights.

**Start Codex execution with P0 audit and source verification only.** Present findings and proposed diff scope before making changes to security/auth/hosting. Then implement safe repository SEO fixes and tests incrementally; do not automatically build all later features or overwrite existing product routes.

## 15. Sources and limitations

Public observations: direct read-only GET/HEAD and HTML parsing of https://smartmenu.everythingeasy.in/, /robots.txt, /sitemap.xml, /login, /register, one tracking-query variant, /favicon.ico, HTTP root and one nonexistent path. Search retrieval of root returned a verification page; site-specific search did not surface target pages. Direct fetch evidence differs by request context; no assertion about actual Googlebot or search index count is justified. No credentials, GSC, source repository, production logs, backlink tools, keyword volume provider, visual mobile render, PageSpeed/CrUX or actual account/order workflows were available. Competitor pages linked in section 3 are publicly advertised positions, accessed 22 December 2026; not audited functionality or traffic.

Official reference reading used for the plan (accessed 22 December 2026):
- Google crawler overview: https://developers.google.com/crawling/docs/crawlers-fetchers/overview-google-crawlers
- Verify Googlebot: https://developers.google.com/search/docs/crawling-indexing/verifying-googlebot
- robots: https://developers.google.com/search/docs/crawling-indexing/robots/intro
- Canonicals: https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls
- Sitemaps: https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap
- SoftwareApplication structured data: https://developers.google.com/search/docs/appearance/structured-data/software-app
- Spam policies: https://developers.google.com/search/docs/essentials/spam-policies
- Web Vitals: https://web.dev/articles/vitals
- Google Search Console: https://search.google.com/search-console/
- Rich Results Test: https://search.google.com/test/rich-results
- Schema Markup Validator: https://validator.schema.org/
- PageSpeed Insights: https://pagespeed.web.dev/


# SVI traffic, SEO and competition — Astra revalidation

Date: September 4, 2026 PT. Model: live session status confirmed `openai/gpt-6-astra`.
Supersedes the conclusions in `traffic-seo-competition-analysis-2026-09-04.md`.
Research only: no website, WordPress, advertising, or deployment mutations.

## Executive finding

The headline totals were correct; the causal conclusion was not established. The revenue decline is concentrated in GA4-attributed Cross-network traffic, while organic revenue and purchases increased substantially. Worldwide traffic growth masks a decline in US sessions. Website work should first resolve contradictory purchase information and incomplete localization, not assume support visitors are failed shoppers.

## Fresh GA4 evidence

Source: Google Analytics Data API, property `508254982`, fetched September 4 PT. Equal completed windows: August 5–September 3 versus July 6–August 4, inclusive. API metadata: America/Los_Angeles, USD. No sampling or threshold warning fields appeared in returned report metadata. Recent processed data can still change.

- All sessions: 7,257 → 8,983 (+23.8%).
- Purchases: 39 → 28 (-28.2%).
- Purchase revenue: $10,721.91 → $7,442.50 (-30.6%).
- Organic Search sessions: 4,254 → 5,832 (+37.1%); purchases 8 → 16; revenue $2,023.98 → $4,443.52 (+119.5%).
- Cross-network sessions: 1,159 → 226 (-80.5%); purchases 25 → 4; revenue $6,878.94 → $1,076 (-84.4%).
- Direct purchases: 6 → 4; revenue $1,818.99 → $1,049.99.
- Cross-network lost $5,802.94 of attributed revenue, more than the overall $3,279.41 decline; organic gained $2,419.54, partly offsetting it. This is a decomposition of attribution, not proof of ad delivery failure or incremental revenue.
- US sessions: 2,570 → 2,340 (-8.9%). Every recorded purchase in these windows is attributed to the US.
- Taiwan sessions: 1,708 → 2,654; Malaysia 972 → 1,351; Singapore 910 → 1,346. These countries recorded no purchases.
- US Organic Search: 853 → 997 sessions; 8 → 16 purchases. Purchase/session ratio improves from 0.94% to 1.60%; this ratio is not necessarily a unique purchasing-session conversion rate.

The identifiable `google / cpc` campaign is `Campaign 2025-12-30 03:30:18`: 1,138 → 222 sessions and 25 → 4 purchases. Investigate this exact campaign's Google Ads delivery, spend, change history, product eligibility, geography, bidding, landing URLs, and tagging. GA4 cannot tell whether it was intentionally paused, budget-limited, disapproved, or reattributed. Do not increase spending from this evidence alone; check cost, margins and refunded/net orders.

### Relevance to website priorities

The two high-traffic Chinese support pages had 2,538 worldwide entrances in the recent window, but only **52 US entrances** (35 apps + 17 troubleshooting, about 2%). Zero purchase attribution here is weak justification for prioritizing aggressive sales modules.

A more commercially relevant diagnostic candidate is `/zh/product/svicloud-10p-plus`: **346 US entrances and zero attributed purchases**, compared with the English PDP's 174 US entrances / 3 purchases. Compare matched source/device cohorts, language/cart continuity, stock and checkout behavior before declaring a UX bug. Browser reproduction and successful commerce-event measurement are prerequisites for any UI fix.

15P recorded its first purchase within the 90-day pull on August 18; it had no prior-30-day PDP entrances. Its eight purchased items should not be compared to 90 days of established 10P+ sales as if exposure were equal. First recorded sale is not a verified launch date. Recent entrances are EN 83, ZH 40, ZH-CN 21, with one attributed purchase each: far too little evidence to say “15P converts well whenever reached.”

90-day channel figures independently reproduce the original numbers: Organic 13,513 sessions / 31 purchases; Cross-network 2,413 / 47. These long-window ratios obscure the recent paid traffic reduction.

### Measurement limitations

- Hostname report confirms svicloudtvbox.us carries the reported purchases/revenue and essentially all sessions. Analytics Admin property/stream metadata returned 403, so administrative display name could not be independently read. Property-to-domain mapping is supported by existing report configuration and the live hostname report.
- Existing configured GA4 service account identity/project were checked before access; no credential values are in the evidence artifacts.
- Standard `view_item`, `add_to_cart`, and `begin_checkout` were not present in the returned event report. Custom `svic_cta_add_to_cart` rose 143 → 261; `svic_begin_checkout` was 58 → 56. Source code fires them on form submission and checkout-link click respectively: not confirmed cart success or actual checkout load, and not a validated ordered funnel. Audit deduplication and standard ecommerce events; do not infer an abandonment rate from these totals.
- No WooCommerce order/refund reconciliation or Google Ads cost/delivery readback was performed. GA4 revenue is not independently verified net business revenue.
- No fresh Search Console query/index inspection was available in this pass; the repo's expected GSC credential setting was not configured. Do not substitute the GA4 identity for an unverified GSC/Ads account. No Google ranking, search-volume or indexing-failure claim is made.

## Live SEO validation

Detailed citations and reproducible checks: [independent SEO validation](seo-validation-2026-09-04.md).

1. **Keep and elevate: repair contradictory facts.** Comparison article says preorder / 1–2 weeks, but live 15P PDP/shop schema says InStock at $288. PDP also says dedicated warranty/return terms are unpublished while other store content gives policy details. Resolve against actual inventory and approved policy, then align EN/ZH/ZH-CN copy. Preserve the approved 14-day return window and applicable restocking/defect distinctions.
2. **Keep: finish localization.** Full rerun reproduced 32 flagged URLs out of 218, combining mostly- and partly-English heuristics. These are not 32 unique posts or 32 proven indexed failures. Manually verified Chinese 15P buying/comparison articles have English bodies and link to English PDPs. Fact-check unsupported warehouse, delivery and testimonial assertions before translating. No blanket noindex.
3. **Revise: update existing guide CTAs.** Each Chinese support guide already has four main-content product anchors for 10P+/10S. Add a relevant localized 15P option to an existing module; preserve the support answer first. Test US guide-to-product clicks, not global traffic volume.
4. **Revise: 15P discovery.** English PDP is in product sitemap; Chinese PDP has self-canonical/hreflang and is linked by the buyer guide. Improve relevant internal links but verify Search Console before claiming orphaning or index trouble. Localized sitemap entries are not required when valid equivalent alternate-language methods are used.
5. **Downgrade: schema duplication.** Repeated shop Product node is an identical remote-control node, not conflicting 15P offers. Maintenance cleanup, not evidenced revenue/ranking cause.
6. **Withdraw: FAQ schema for Google rich results.** Google's current documentation says FAQ rich results ceased appearing starting May 7, 2026. Keep useful visible FAQs; new markup is not a Google rich-result opportunity. Source: https://developers.google.com/search/updates#removing-faq-rich-result

## Competition — primary seller pages, not verified authority or performance

Fresh Brave US-country search for `小雲電視盒 15p 美國` returned our homepage and competing seller pages. This confirms search-result presence, not Google rank or a market-share advantage. Competitor pages were fetched directly:

- https://us.svicloudnet.com/products/svicloud-15p — advertises **$288**, in-stock availability, bilingual description, tracked 3–6 day delivery and one-year no-return hardware replacement. These are the seller's claims, not our verified obligations or proof it is the official manufacturer. Their strong model-specific explanation and concrete service terms are useful patterns. Same advertised price gives no basis for a price cut.
- https://www.svicloudusa.com/ — advertises US inventory and shipping but contains inconsistent California/Nevada warehouse language and broad hardware claims. Do not copy claims merely because a competing seller publishes them. Our opportunity is verifiable location, actual dispatch estimates, transparent policy and credible support proof.
- https://www.evpadpro.com/blog/evpad-12p-vs-svicloud-15p-which-tv-box-is-better-b0326.html — August 26 comparison targets this exact decision. It proves content competition exists, not which device is superior. Search also surfaced https://www.unblocktechtvbox.com/blog/ubox-12-pro-vs-evpad-12p-vs-svicloud-10p-which-is-the-best-chinese-tv-box-in-2026-b0380.html (search-result evidence only for this URL).

**Recommendation:** improve the existing 15P-vs-10P+ comparison first. Then build or refresh one genuinely useful 15P/EVPAD/UBOX decision page if query evidence supports demand. Include sourced model specifications, current dated prices, support/returns, setup suitability and explicit unknowns. Reliability rankings, channel guarantees, forced-upgrade claims and hands-on testing need actual evidence. Avoid near-duplicate locale/keyword pages and unsupported “official” claims. Original hardware photos/setup demonstrations and documented support experience are stronger differentiators than generic comparison prose.

## Prioritized plan and measurement

1. **Revenue diagnostic:** investigate the named paid campaign in authoritative Google Ads, with change history/spend and Woo net-order reconciliation. Acceptance: distinguish intentional spend reduction, delivery/eligibility issue and attribution change. No automatic budget increase.
2. **First website batch:** correct stale preorder/policy/pricing statements; fact-check and translate the existing four Chinese 15P buying/comparison variants; point their product links to matching languages. Acceptance: live EN/ZH/ZH-CN facts agree with approved terms and actual inventory, and no English-body fallback remains in these pages.
3. **Buyer journey/measurement:** investigate US Chinese 10P+ PDP traffic and implement validated standard ecommerce events if absent. Acceptance: one controlled journey records each stage once, with correct items/currency/value and no real charge required for diagnostic tests; compare matched US channel/device cohorts before choosing UX changes.
4. **Small content/link experiment:** update one existing guide module with relevant 15P choice and improve current comparison page. Measure US guide-to-PDP clicks and downstream purchasing sessions; preserve support success. Prioritize owned buyer-page evidence over non-US support volume.
5. **Later:** GSC-backed query expansion, one evidence-rich competitor comparison, minor schema deduplication. Track US organic product entrances, Search Console commercial-query clicks, net organic orders/revenue and attributed paid ROAS with margin constraints. Use rolling 28-day cohorts; current purchase samples are small, so do not promise statistically certain uplift or a fixed revenue gain.

## Evidence files

Local aggregate-only API snapshots: `astra-validation-evidence/ga4.json`, `ga4-extra.json`, `competitors.json`. These contain private business analytics, no auth material, and are not deployed. Live SEO assertions and official Google references are in the companion note. Search snapshots were observed in this session, not exported as Google rankings.

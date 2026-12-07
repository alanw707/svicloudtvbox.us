# Independent live SEO validation — 2026-09-04 PT

Read-only production audit; no deployment or site changes. Sources fetched September 4 PT (September 5 UTC). Requests/BeautifulSoup inspected live server HTML, anchors, JSON-LD, canonicals and hreflang. Full existing translation audit rerun against sitemap-derived URLs. No Search Console URL Inspection or browser visibility measurement was performed.

## Verdict and corrected priority

1. **First fix conflicting commercial facts and genuinely untranslated purchase content.** Existing 15P-vs-10P+ content still tells buyers to preorder 15P with a 1–2 week release window, while the PDP and shop show InStock at $288. This is a concrete buyer confusion issue, not a speculative ranking factor.
2. **Update existing support-page purchase modules, not invent missing CTAs.** Both high-traffic Chinese guides already contain product links; they point to 10P+/10S, not 15P. Test a relevant 15P upgrade option after resolving the support task. Support visitors may already own a box and may be outside the US; zero attributed purchases alone does not show a broken page.
3. **Improve localization and localized destinations.** Priority Chinese 15P articles contain English bodies and send buyers to English product URLs. Correct useful existing articles before adding near-duplicate comparisons.
4. **Schema cleanup is secondary.** Shop repeats an identical remote-control Product node. Current inspected 15P Product offers are InStock, not PreOrder.
5. **Remove the FAQ-rich-result recommendation.** Google discontinued FAQ rich results starting May 7, 2026. Useful visible FAQs still help customers, but new FAQ markup is not an eligible Google rich-result opportunity.

## Claims checked

### “32 Chinese URLs are mostly English” — underlying defect verified; wording needs precision

Ran `python3 scripts/audit_live_translation_coverage.py --sleep 0`. Result: **218 localized URLs checked; 32 flagged**, all flagged pages HTTP 200. Script categories include mostly-English and partial-English; do not call all 32 mostly-English, unique posts, or indexed Google URLs. The tool generates localized URLs from base sitemap entries; it is not an index report. Its ratio compares Latin word counts with CJK character counts and is a heuristic, not a language-confidence score or Google penalty signal.

Manual body inspection verifies the highest-value examples:

- [Traditional 15P buying guide](https://svicloudtvbox.us/zh/where-to-buy-svicloud-15p-usa/): largely English body and title; audit 37 CJK characters / 275 filtered Latin words. Main 15P article links target `/product/svicloud-15p/`, not `/zh/product/svicloud-15p/`.
- [Traditional 15P comparison](https://svicloudtvbox.us/zh/svicloud-15p-vs-10p-comparison/): largely English; 50 CJK characters / 587 filtered Latin words. Says “Pre-order; release window is 1 to 2 weeks” and lists old 10P+ pricing. This is actively inconsistent with current PDP/shop.
- Their `/zh-cn/` variants returned the same audit language counts and were also flagged.

Do not blindly translate every passage: the full report surfaces assertions of Texas warehouses, next-day delivery, customer case studies, market statistics, and “field-tested” comparisons. These require evidence before retention; translating unsupported claims does not fix content quality. Audit source: `scripts/audit_live_translation_coverage.py`.

Google specifically says language variants are considered duplicates when their main content remains untranslated, and that it determines language from content rather than hreflang: [localized versions documentation](https://developers.google.com/search/docs/specialty/international/localized-versions). This supports proper localization, not an inference of an existing penalty. Blanket noindex is premature without Search Console query/traffic/backlink value and a consolidation plan.

### “No product CTA path on top Chinese guides” — false as stated

Both [apps guide](https://svicloudtvbox.us/zh/guides-apps/) and [troubleshooting guide](https://svicloudtvbox.us/zh/guides-troubleshooting/) return 200 and each has **four anchors inside main**: two occurrences each of “選購小雲電視盒 10P+” and “選購小雲電視盒 10S”, linking to the corresponding localized PDPs. No 15P main-content link was found. Absence of an add-to-cart marker or Product schema is not evidence that a support guide lacks purchase links. A guide also does not need Product schema to be useful.

This is HTML evidence, not a claim about their viewport visibility. Browser inspection would be required before prescribing exact placement or alleging visual concealment. Recommended experiment: update one existing module with a qualified current-model choice, measure guide-to-PDP clicks and downstream purchase sessions in US visitor cohorts, and preserve troubleshooting completion/support access.

### “15P schema is PreOrder” — not reproduced on checked live URLs

[ZH PDP](https://svicloudtvbox.us/zh/product/svicloud-15p/) has a Product node with price 288.00 USD and `https://schema.org/InStock`; [shop](https://svicloudtvbox.us/shop/) also has its 15P offer InStock at 288.00 USD. A prior report or script expectation cannot override current output. Inventory here is public schema, not an authenticated stock audit.

The actual remaining preorder claim is in the comparison article. The ZH PDP additionally says “尚未公布：15P 專屬保固與退換貨條款” (15P-specific warranty/returns not yet published), while the [refreshed Chinese buyer guide](https://svicloudtvbox.us/zh/svicloud-tv-box-us-guide/) emphasizes warranty and the PDP schema declares 14-day returns. Clarify store coverage versus supplier-specific coverage with the authoritative policies before rewriting; do not imply unsupported product-specific benefits.

### “Duplicate Product IDs” — reproduced, low-priority scope

`/shop/` has five parsed Product occurrences but four distinct IDs. The repeated ID is `https://svicloudtvbox.us/product/svicloud-bluetooth-remote-10p-plus#product`; both occurrences show the same name, 27.99 USD price and InStock offer. The 15P node occurs once. Repeated identification of the same entity is not itself evidence of conflicting offers or ranking suppression. Deduplicate for maintainability after higher-impact content corrections; validate merchant/PDP markup separately.

### “15P discovery requires localized sitemap entries” — narrower opportunity, not established failure

[Product sitemap](https://svicloudtvbox.us/product-sitemap.xml) includes the English 15P PDP, but not the two Chinese PDP URLs. The live ZH PDP is self-canonical and has en-US, zh-Hant-US, zh-Hans-US and x-default HTML hreflang links. The [updated ZH US guide](https://svicloudtvbox.us/zh/svicloud-tv-box-us-guide/) already links twice to the ZH 15P PDP. It is not an orphan based on these checks.

Google explicitly treats HTML, HTTP-header and sitemap alternate-language implementations as equivalent; adding all three confers no extra Search benefit: [official docs](https://developers.google.com/search/docs/specialty/international/localized-versions). Adding localized sitemap URLs can aid operational coverage, but do not claim their absence explains weak entrances. Verify indexing and impressions in Search Console, reciprocal tags on all variants, and launch-age-adjusted traffic before claiming an indexing problem. Repair the wrong-language article links and missing 15P links on support modules first.

### “Add FAQ schema to Chinese guide” — withdraw as Google SEO priority

The refreshed ZH buyer guide has no FAQPage schema in inspected HTML. However, Google's former FAQ documentation now redirects to [Search updates: removing FAQ rich result](https://developers.google.com/search/updates#removing-faq-rich-result), which says the feature is no longer shown in Google Search. The May 8, 2026 changelog says: **“This feature will no longer appear in Google Search starting May 7, 2026.”** Its subsequent documentation removal confirms this is broader than the older health/government restriction. Retain useful visible answers, but do not promise FAQ rich results or prioritize adding markup for that purpose.

## Scope limitations

No causal SEO impact, rank position, conversions attributable to module placement, or actual inventory was established here. Search Console, authenticated order/inventory data, country/device/cohort analytics and browser UX evidence would be needed for those claims. Repeated scraping is unnecessary unless production changes. Only this research note was written.

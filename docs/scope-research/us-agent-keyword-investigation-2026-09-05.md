# Investigation: 小雲盒子 美國代理

Date: 2026-09-05 Pacific. Read-only investigation; no website or advertising changes.

## Bottom line
A definitive explanation for the reported Google ranking is not yet established. Live Google search with `gl=us&hl=zh-TW&pws=0` encountered a human-verification screen; this is not proof of site absence. Search Console now requires sign-in. No current exact-query rank, loss, penalty, competitor ordering or homepage exclusion is verified.

Confirmed actionable issues: dealer-targeted articles contain unsupported/contradictory business and product claims. The Traditional Chinese homepage primarily leads with model shopping rather than explicitly answering a US dealer-verification question. This is a content alignment hypothesis, not an exact-match keyword rule or established cause.

## Live homepage evidence
Source: https://svicloudtvbox.us/zh/
- Title: 小雲盒子 15P 與 10P+｜SVICLOUD 美國授權經銷
- H1: 小雲 15P 開放訂購。亞洲娛樂，重新想像。
- Description emphasizes in-stock 15P price and model comparison.
- Visible body already says 美國授權經銷, Nevada fulfillment and has SVI.STUDIO authorization evidence. It does not lack dealer identity altogether.
- Self-canonical: /zh/. Reciprocal alternates: en-US /, zh-Hant-US /zh/, zh-Hans-US /zh-cn/, x-default /. All three homepages returned public HTML successfully.
- Exact 美國代理 is absent from the extracted homepage main text, but synonyms are understood by Google. This alone is not a ranking defect.
- Certificate shown on the site names 168 Media Group LLC and shows validity September 26, 2025–September 26, 2026. Preserve verifiable authorization evidence and renew before expiry; do not claim exclusive or sole official status without proof.

## Confirmed legacy-content problems
Public render was checked, not only raw WordPress content. Raw and rendered evidence saved locally under workspace state/svi-dealer-keyword-20260905/.

- Post 778, title 小雲10P+、10S電視盒美國官方代理｜全美倉儲快速配送, modified June 20 according to REST metadata. Traditional Chinese public URL and English route both still show 24/7 support, warehouses in California/New York/New Jersey/Texas/Illinois, and 10P+ claims including Wi-Fi 6E/8K/LPDDR5 plus 10S 3GB memory. These conflict with the current storefront's Nevada service identity and product specifications. It also presents named customer anecdotes as real without supporting evidence in the inspected record.
- Post 667, Bay Area SVICLOUD TV Box Agent: public English render still advertises 24/7 Chinese customer service; underlying article contains California warehouse/night-shift claims and anecdotes. No verification found for those claims.
- Post 706, SVICLOUD TV Box US Agent ⭐⭐⭐ User Guide: another long dealer-targeted page exists. Its existence alone does not prove cannibalization; inspect its exact-query landing-page data before consolidation.

These pages were not covered by the earlier 27-post localization remediation. A zero-flag localization audit never established an all-site accuracy audit. Do not tell Alan the entire content corpus was cleaned.

References for exact URLs: authenticated-free WordPress records https://svicloudtvbox.us/wp-json/wp/v2/posts/778 , /706 , /667; each supplies its public `link`. Local evidence includes full public URLs. No customer/private data included in these article captures.

## Competitor observations
See companion `us-agent-keyword-primary-sources-2026-09-05.md`.
https://www.svicloudusa.com/ prominently says 美国官方授权代理 / AUTHORIZED U.S. OFFICIAL DEALER. These are live seller claims, not independent authorization verification and not proof it outranks us. No backlink/authority comparison was available.

## Search Console limits
Earlier same-day US Web URL-prefix report for Aug 7–Sep 3: 732 clicks / approximately 13.1K impressions. Stored query extract contains 500 of 592 visible rows. Exact target phrase does not appear in that extract; this does NOT mean zero impressions. Low-volume/anonymized omissions and filtering matter. Exact `svicloud 15p` had 21 clicks /77 impressions /27.3% CTR /1.9 average position, which cannot be substituted for this different dealer phrase.
Earlier URL Inspection established only the Traditional Chinese 15P product URL was indexed with a matching canonical. It does not establish homepage indexing for this keyword.

## Ranked next steps
1. Correct inaccurate legacy dealer articles before amplifying them. Preserve URLs initially and replace unverified warehouses/support/specs/testimonials with documented facts. Do not blanket-delete, noindex or redirect without query/backlink/landing-page evidence.
2. Use /zh/ as a candidate primary US dealer landing page, subject to exact-query mapping. A concise proposed title is 小雲盒子美國代理｜SVICLOUD 授權經銷・美國出貨. Proposed H1: 小雲盒子美國授權經銷商. Retain 15P/10P+/10S discovery in subordinate copy. Place dealer certificate, business identity, actual support hours, fulfillment origin and clear return terms near the buying path. Avoid keyword repetition and do not remove current useful model content.
3. Once sign-in is restored, filter Web/US and inspect exact query plus variants 小雲盒子美國代理, 小雲電視盒 美國代理, 小云盒子 美国代理 over equal completed 28-day windows and a longer view. Check query-to-page distribution, device, position, clicks and impressions. Inspect /zh/ index/canonical/crawl date. Compare Google results with the user's language/location and distinguish ads, organic, maps, video and shopping.
4. After correcting relevant pages, request recrawl once and measure after Google processes the changes. No guaranteed top-three ranking or fixed uplift.

## Primary guidance
- https://www.google.com/search/howsearchworks/how-search-works/ranking-results/ — query meaning, synonyms, relevance and context.
- https://developers.google.com/search/docs/appearance/title-link — concise descriptive titles; avoid stuffing.
- https://developers.google.com/search/docs/specialty/international/managing-multi-regional-sites — visible language and geographic context.
- https://developers.google.com/search/docs/specialty/international/localized-versions — supported language/script/region alternates.
- https://developers.google.com/search/docs/crawling-indexing/ask-google-to-recrawl — recrawl days to weeks; no inclusion/rank guarantee.
- https://support.google.com/webmasters/answer/7042828?hl=en — performance report interpretation.

# 小雲盒子 美國代理 — primary-source and competitor evidence

Checked 2026-09-05 Pacific. Read-only research. This note supplements the parent Google SERP/Search Console investigation; it does not establish our current Google rank or prove a ranking cause.

## Verified Google guidance

1. **Query intent, content relevance, location and settings all matter.** Google's explanation of ranking says it considers query words, page relevance/usability, source expertise, location and settings. It can match synonyms even without exact words. Therefore a seller/agent query deserves a clear relevant seller page, but exact-match repetition is not a guaranteed ranking fix. Source: https://www.google.com/search/howsearchworks/how-search-works/ranking-results/ (HTTP 200).
2. **Language comes from visible content, not the URL or HTML lang attribute.** Google recommends a clear single language for page content/navigation, separate URLs for language versions, and explicit language links rather than automatic redirects. Country-code domains are strong geographic signals; other signals include local addresses, currency and local links. Source: https://developers.google.com/search/docs/specialty/international/managing-multi-regional-sites (HTTP 200). Implication: a `/zh/` URL is not inherently wrong for Traditional Chinese, nor does English content become Chinese merely because the URL says `/zh/`.
3. **Hreflang supports script and regional targeting.** Google explicitly documents `zh-Hant` for Traditional Chinese and optional region combinations; reciprocal links are required or annotations may be ignored. This is version-selection evidence, not proof that adding a tag raises rank for a competitive query. Source: https://developers.google.com/search/docs/specialty/international/localized-versions (HTTP 200).
4. **Title links should be descriptive, concise, distinct, and match the page language/script.** Google discourages keyword stuffing and may build the displayed title from several page/link sources. A proposed title is a preference, not a command. Source: https://developers.google.com/search/docs/appearance/title-link (HTTP 200).
5. **Recrawl and reprocessing can take days to weeks.** Requesting indexing does not guarantee instant inclusion, or inclusion at all. Repeated requests do not make the URL crawled faster. Same-day copy fixes are not enough time to measure ranking response. Source: https://developers.google.com/search/docs/crawling-indexing/ask-google-to-recrawl (HTTP 200); title-link documentation also states days–weeks to notice title-source updates.
6. **Search Console position is an average over impressions, not a universal fixed rank.** Google notes a user's particular search may differ because of search history, location and other variables. Compare exact query, country, device and date filters, and preserve the observed SERP locale/time. Source: https://support.google.com/webmasters/answer/7042828?hl=en (HTTP 200).

## Competitor page observations (not exact-query rank proof)

These URLs were identified in the existing September 4 validated competitor report and refetched publicly. The search tool was unavailable; do not label this a fresh Brave or Google ranking list.

### https://www.svicloudusa.com/ — HTTP 200

- Current title: `2026 Official SVICLOUD TV BOX US USA美国小云中文电视盒 SVICLOUD 15P 10P+ 10S Free Shipping`.
- Prominent page copy: `AUTHORIZED U.S. OFFICIAL DEALER` and `美国官方授权代理`.
- Copy directly addresses US delivery, US after-sales service, authenticity and one-year warranty.
- **Interpretation:** its text is explicitly aligned with the US-agent/dealer intent. That is an observable content distinction, not proof it is officially authorized or the cause of a better rank. Do not copy official/authorized claims without our own evidence.

### https://us.svicloudnet.com/ — HTTP 200

- Current title: `SVICLOUD TV Box 小雲盒子官網 | 小云电视盒 15P・10P+・10S`.
- Homepage presents bilingual product merchandising and customer-service / one-year warranty text.
- **Interpretation:** brand/store presentation and Traditional Chinese product naming are visible. The word 官網 is this seller's claim, not independently verified manufacturer status.

## Limits and recommendations for the main investigation

- Dynamic `web_search` returned “OpenClaw did not register a handler for this app-server tool call.” No successful Brave search occurred.
- A direct HTTP Google query returned a JavaScript interstitial, not usable search results. No rankings should be inferred from it. Parent browser lane owns live SERP evidence.
- Do not diagnose a penalty, backlink deficit, keyword cannibalization or indexing failure without separate evidence.
- Prioritize testing seller-intent coverage on an existing suitable Chinese page: who operates it, actual US fulfillment/support, verified terms, and honest retailer/agent status. Treat this as a relevance hypothesis pending main page/GSC findings.
- Avoid creating a near-duplicate exact-match page solely for the phrase; first identify the current URL Google selects for the exact query and related variants.

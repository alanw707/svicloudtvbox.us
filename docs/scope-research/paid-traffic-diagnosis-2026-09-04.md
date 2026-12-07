# SVI paid-traffic diagnosis — September 4, 2026

## Scope and verdict

Read-only follow-up to the Astra validation. **The paid decline corresponds to substantially lower reported advertising delivery/spend, not merely a lower website purchase rate.** The exact campaign has no GA4-imported delivery rows July 31–August 6, then resumes August 7 at much lower spend. The underlying reason (intentional pause/budget reduction, eligibility, billing, or another setting) still requires Google Ads change history. No campaign, budget, or external account was changed.

## Matched identity and sources

- Website: https://svicloudtvbox.us; GA4 property `508254982`. Prior hostname report supports the domain mapping. Analytics Admin property/stream metadata returned 403, so no claim of administrative access.
- The existing GA4-only credential identity was checked: `moltbot-ga4@aiprofessionalproflephoto.iam.gserviceaccount.com`, project `aiprofessionalproflephoto`; authentication used the existing GoogleAuth library and analytics.readonly scope. This was **not** assumed to authorize Ads/GSC/Merchant APIs.
- GA4 linked Ads dimensions identify customer `8488975309` (**SvicloudTVbox.us Google Ads account**), campaign `23405072796` (**Campaign 2025-12-30 03:30:18**), type **Performance Max**.
- All GA4 dates use reported property timezone `America/Los_Angeles`; USD. Windows are July 6–August 4 versus August 5–September 3 (30 completed dates each).
- Delivery source: GA4 Data API `runReport`, dimensions `date`, `googleAdsCustomerId`, `googleAdsCampaignId`, metrics `advertiserAdCost`, `advertiserAdClicks`, `advertiserAdImpressions`, filtered to customer `8488975309`. These are historical **GA4-linked Ads metrics**, not a current Google Ads configuration or status readback.
- Session source: dimensions `date`, `sessionSourceMedium`, `sessionCampaignName`, filter `google / cpc`; metrics sessions, ecommercePurchases, purchaseRevenue. Session attribution and linked ad-cost dimensions have different scopes; their ratios are directional, not Google Ads conversion-accounting truth.

## Equal-window results

| Metric | July 6–Aug 4 | Aug 5–Sep 3 | Change |
|---|---:|---:|---:|
| Imported campaign advertising cost | $2,195.73 | $224.90 | -89.8% |
| Imported ad clicks | 1,221 | 246 | -79.9% |
| Imported impressions | 143,468 | 15,854 | -88.9% |
| Named google/cpc campaign sessions | 1,138 | 222 | -80.5% |
| Session-attributed purchases | 25 | 4 | -84.0% |
| Session-attributed purchase revenue | $6,878.94 | $1,076.00 | -84.4% |

Do not respond by automatically increasing spending. The recent cohort has only four attributed purchases, and lower attributed revenue alone does not establish worse profitability. Spend decreased by approximately $1,971; product costs, margins, shipping, refunds and attribution still matter.

## Daily change point

- July 30: $55.45 imported spend, 41 clicks, 33 named-campaign sessions.
- July 31–August 6: **no imported delivery rows**. This is not proof of a specific paused setting; an import gap is possible until Ads verifies it. Named-campaign sessions fall to 1–5 per day.
- August 7: $2.59, 5 clicks, 4 named-campaign sessions.
- August 8: $36.44, 34 clicks, 27 sessions, 2 purchases.
- August 9–September 3: imported daily spend remains approximately $2.91–$24.78, far below much of July.
- Last named-campaign attributed purchase in the completed window: August 13.

The timing predates September website deployments. Investigate **July 30–August 8 change history first**; do not assign this drop to the September 15P SEO deploy.

## Authoritative WooCommerce aggregate reconciliation

Read-only GET to verified host `https://svicloudtvbox.us/wp-json/wc/v3/orders` using the existing project WordPress REST auth. Requested only status, total, currency, refunds, date_created and date_paid; customer data was neither requested nor saved. All pages were read.

Definition: site-local created-date cohorts, statuses completed/processing/refunded, original totals less currently recorded refund totals. This is current net value of each created cohort, **not refund-date cash flow, accounting profit, or transaction-level GA4 reconciliation**. Failed orders excluded.

| Woo metric | July 6–Aug 4 | Aug 5–Sep 3 |
|---|---:|---:|
| Paid-status order count | 56 | 46 |
| Original order total | $15,230.90 | $12,192.13 |
| Recorded refunds against these orders | $473.99 | $0.00 |
| Net cohort order value | $14,756.91 | $12,192.13 |

Net cohort order value declined **17.4%**, less than the earlier GA4 attributed revenue decline. The September 4 order 1266 refund is outside both created-date cohorts. Attribution/coverage and order/date definitions differ, so do not force GA4 totals to match these aggregates or claim all missing GA4 events are implementation defects.

## Access boundary and exact next check

- No Google Ads developer-token/OAuth configuration or GSC credential setting was present among this project's configured .env key names. No generic GA4 service account was reused for those services.
- The project Merchant promotion script documents Merchant account `5317978135`, but its default `secrets/google-merchant-service-account.json` is absent. Merchant identity is not Google Ads identity; no Merchant API was called.
- No browser was used in this side investigation. Parent may complete authenticated Ads UI inspection independently.
- Required authoritative check: open **SvicloudTVbox.us Google Ads account (848-897-5309)**, campaign **23405072796**, compare July 30–August 8 change history, budget/bidding history, campaign/ad/product eligibility, billing and suspension notices, and actual daily cost/clicks. Verify whether GA4-imported zero-delivery interval matches Ads reporting.
- If intentional reduced spend is confirmed, mark the traffic change explained and leave budget as authorized. If an actual eligibility/tracking issue is found, repair that specific issue; no speculative budget raise.
- No WooCommerce GLA mirror was used as evidence of Google Ads status, pause, or budget.

## Reproducibility artifacts

Temporary local source artifacts (not committed, no credentials/customer data):

- `/tmp/svi-paid-daily.json` and `/tmp/svi-paid-daily.cjs`
- `/tmp/svi-ga4-ads-identity.json` and `/tmp/svi-ga4-ads-identity.cjs`
- `/tmp/svi-linked-ads-delivery.json` and `/tmp/svi-linked-ads-delivery.cjs`
- `/tmp/svi-order-aggregate.json` and `/tmp/svi-order-aggregate.py`

Retrieved September 4, 2026 PDT (September 5 UTC). This report changes no application files or live business settings.

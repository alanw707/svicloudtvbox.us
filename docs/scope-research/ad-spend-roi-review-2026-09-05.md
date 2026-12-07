# SVI advertising investment review — September 5, 2026

## Decision
Do not broadly increase advertising spend yet. Historical revenue return is marginal at plausible contribution margins, and current verified per-SKU costs are missing. Keep budgets unchanged while measuring the freshly repaired checkout; do not assume the repair creates profitable incremental demand.

## Sources and definitions
Fresh read-only GA4 Data API pull: property508254982, Google Ads linked customer8488975309, January1–September3,2026, America/Los_Angeles, USD. Spend/clicks/impressions are imported Ads metrics, NOT direct Google Ads configuration or conversion-accounting readback. Purchase/revenue are session-source google/cpc attribution. Mostly campaign23405072796 (Campaign2025-12-30 03:30:18); named main campaign78 purchases/$20,869.97, SviCloud10P campaign1/$282.45. Scopes differ, so ROAS/CPA below are directional reconciled indicators, not incremental causal estimates or official Ads reporting.

WooCommerce REST GET orders, January1–September3, paginated250 orders, restricted fields without customer data. All79 nonzero Google/CPC transaction rows matched Woo order IDs; original totals match exactly at$21,152.42. Statuses78 completed,1 refunded. Current recorded refunds on those matched orders total$413.94. Refund-adjusted order value$20,738.48. Includes original order charges; not revenue excluding any shipping/tax or refund-date cash flow. No transaction mismatch identified in this paid sample; this does not prove attribution or all-site tracking is complete.

September1–3: $17.95 spend, zero attributed purchases. Excluded from January–August headline to compare completed months; September4 omitted for reporting latency. No post-fix performance claims (cart fix shipped September5).

## Monthly history (gross revenue, before refund adjustment)

| Month2026 | Imported spend | Attributed purchases | Attributed sales | Directional ROAS | Cost/purchase |
|---|---:|---:|---:|---:|---:|
| 202601 | $266.36 | 3 | $847.35 | 3.18x | $88.79 |
| 202602 | $258.29 | 2 | $564.90 | 2.19x | $129.14 |
| 202603 | $83.57 | 0 | $0.00 | 0.00x | — |
| 202604 | $924.17 | 11 | $3,183.25 | 3.44x | $84.02 |
| 202605 | $1,595.02 | 14 | $3,570.00 | 2.24x | $113.93 |
| 202606 | $1,869.90 | 19 | $4,762.98 | 2.55x | $98.42 |
| 202607 | $2,445.56 | 26 | $7,147.94 | 2.92x | $94.06 |
| 202608 | $206.95 | 4 | $1,076.00 | 5.20x | $51.74 |

January–August total: spend$7,649.82,79 purchases, gross sales$21,152.42, gross ROAS2.765x, CPA$96.83. After matched refunds, ROAS2.711x. Break-even contribution margin36.89% of refund-adjusted order value, before fixed overhead.

May–July higher-spend period: spend$5,910.48,59 purchases,$15,480.92 gross attributed sales, ROAS2.62x, CPA$100.18. This is the more relevant historical scale test than August's four-purchase sample. August ROAS5.20x on$206.95 spend is too small to assume it will hold after a budget increase.

Whole-store context: July58 paid-status created orders/current net cohort value$15,281.46; August48/$12,609.12, down17.5%, while imported spend fell91.5%. Descriptive only; attribution, seasonality, lag and product mix prevent interpreting this as a controlled ad-lift test.

## Profit sensitivity, NOT claimed actual profit
Pre-ad contribution means sales after product/landed cost, outbound shipping, payment fees, expected return/warranty costs and other variable costs, before advertising/fixed overhead. Applying an assumed contribution margin to$20,738.48 refund-adjusted sales:
-20% contribution: $3,502.12 LOSS after ads.
-30%: $1,428.27 LOSS after ads.
-40%: $645.58 remaining after ads across eight months, before fixed overhead.

Historical November2025 pricing doc assumes$122 unit cost,$13 shipping,3% fees for10P+/10S; not current invoice-verified and no15P cost. See ad-margin-history-2026-09-05.md. Do not use these as actual current profit. Break-even ROAS=1/contribution margin; desired profit requires a higher target. At30% margin, break-even3.33x; at40%,2.5x. These are mathematical thresholds, not recommended scale targets by themselves.

## Recommended next actions
1. Do not return to July-scale spend or increase broadly now. No budget changes made.
2. Verify current landed SKU costs, actual shipping/payment/return costs and desired profit/order. Set max CPA=pre-ad contribution/order minus desired profit/order; segment by product rather than assuming one account-wide target.
3. Treat existing low spend, if still active, as a capped post-fix validation phase. Reconcile purchases/refunds weekly for2–4weeks and allow conversion lag. Four purchases or14 days alone cannot establish scale readiness.
4. Verify Ads account848-897-5309 campaign23405072796 directly: actual current delivery/budget, July30–August8 change history, purchase conversion values/deduplication, product/search-term performance, brand vs incremental new-customer demand. GA4 purchase samples do not show net profit or incrementality. Ads administrative access was not available in this review.
5. Only propose a small staged increase after contribution-after-ads is positive with a profit buffer and enough recent orders; stop/review when CPA exceeds the margin-derived target. No automatic budget or campaign changes authorized/performed.

## Local reproducibility artifacts (private, uncommitted)
state/svi-ad-roi-20260905/ga4.json, monthly.json, woo-orders.json, reconciliation.json; pull scripts /tmp/svi-roi-history.cjs and /tmp/svi-roi-orders.py. Official endpoints: https://analyticsdata.googleapis.com/v1beta/properties/508254982:runReport and https://svicloudtvbox.us/wp-json/wc/v3/orders. Background margin history references repo docs/archive/marketing/pricing-strategy-black-friday-2025.md. No customer contact data or credentials in report.

# SVI advertising margin-history review — 2026-09-05

## Scope and confidence

Read-only review of prior project research, named SVI Second Brain documents, and relevant July/August memory notes. No fresh analytics/order API pulls (parent investigation handles those), no advertising changes. Memory search was attempted but the tool returned “OpenClaw did not register a handler for this app-server tool call”; filesystem evidence was used instead. No current supplier invoices or verified current landed-cost ledger were found in this scope.

## Historical economics are assumptions, not today's verified margins

`docs/archive/marketing/pricing-strategy-black-friday-2025.md` (prepared November 2025, archived by commit `b5b2b79`, December 8, 2025), lines 26–48, records:

- 10P+: retail $248.99; product cost $122; processing 3%; shipping $13; contribution $106.52.
- 10S: retail $183.99; same product cost $122; processing 3%; shipping $13; contribution $43.47.
- No invoice/source citation establishes whether $122 includes freight, duty, inbound handling or current replenishment cost. No 15P unit cost found. Do not transfer 10P+ cost to 15P.
- The document labels these figures “Net Profit” / “Gross Margin”; they are actually simplified pre-ad contribution estimates, excluding overhead, support labor, refund losses, warranty costs, and possibly other fees.
- Some later scenario arithmetic is inconsistent. Example line 168: $219.11 sale price with the stated costs yields $77.54, not the claimed $90.26. Recalculate; do not reuse all scenario outputs.

At those old assumptions, baseline break-even ROAS would be 2.34 for 10P+ and 4.23 for 10S, before omitted expenses. At the recommended discounted prices ($204.17 / $165.59), it becomes 3.24 / 6.46. This demonstrates why one blended ROAS threshold can lose money on lower-margin products.

`docs/svicloudtvbox-prd.md:108` and `docs/svicloudtvbox-launch-plan.md:269` propose starter ROAS >=2.5; that requires at least 40% pre-ad contribution margin just to break even. Those targets are planning goals, not verified profitability results. Archived Black Friday briefs propose ROAS >=4.5 and CPA <=$40; also targets, not realized results or current instructions.

`memory/2026-08-19.md` and `memory/2026-08-21.md` verify the then-current 10P+ price $269 and 5% GOOGLE5 discount ($13.45, net product price $255.55). Promotions change contribution; old full-price economics cannot be applied blindly. These are historical observations, not a current coupon readback.

## Directional profitability from the prior matched-window report

Source: `docs/scope-research/paid-traffic-diagnosis-2026-09-04.md`, matched GA4-linked cost with named google/cpc session-attributed revenue. Windows: July 6–August 4 and August 5–September 3, 2026, property-local time.

| Metric | Earlier 30 days | Later 30 days |
|---|---:|---:|
| Imported ad spend | $2,195.73 | $224.90 |
| Session-attributed revenue | $6,878.94 | $1,076.00 |
| Attributed purchases | 25 | 4 |
| Directional ROAS | 3.13 | 4.78 |
| Cost per attributed purchase | $87.83 | $56.23 |
| Revenue per attributed purchase | $275.16 | $269.00 |
| Required pre-ad contribution margin to cover ads | 31.92% | 20.90% |

Different attribution scopes mean these are directional ratios, not Google Ads conversion-accounting truth, acquisition-only CAC, or incremental ROI. Four later purchases are too few to conclude sustainable improvement.

Illustrative campaign contribution AFTER ad cost (not accounting profit), assuming the stated contribution margin already includes all non-ad variable costs and applies to the attributed revenue:

| Assumed pre-ad contribution margin | Earlier 30 days | Later 30 days |
|---|---:|---:|
| 20% | -$819.94 | -$9.70 |
| 30% | -$132.05 | +$97.90 |
| 40% | +$555.85 | +$205.50 |

The user's poor-ROI impression is plausible even with ROAS above 3. Revenue return is not profit return. A $87.83 CPA consumes most of an $100 contribution order; marginal campaign expansion may perform worse than historical average.

## Refund evidence and missing inputs

The September 4 report records $473.99 refunds against the earlier Woo created-order cohort and $0 against the later cohort at that snapshot. These are store-wide, not linked to paid transactions; do not subtract all of them from paid revenue. Order #1266's $288 duplicate-unit refund is outside those date cohorts. Fresh refund reporting may have changed since that snapshot.

Needed for actual profit/ROI: current per-SKU landed cost (especially 15P), actual paid SKU/order mix and quantities, discounted revenue excluding tax, shipping income/cost, processor fee schedule including fixed fees and retained refund fees, transaction-matched refunds/chargebacks and recovered inventory, warranty/support allowance, and agreed desired profit per order. Google Ads authoritative costs/conversions/change history and incrementality remain separate checks. Customer-acquisition cost needs new-customer identification; purchases alone are not new customers.

Formulas: break-even CPA = net order revenue minus all non-ad variable costs; break-even ROAS = 1 / pre-ad contribution margin. To retain a target per-order profit, maximum CPA = contribution minus target profit. Do not equate break-even with an acceptable scale target.

## Recommendation

Do not raise spending broadly from existing history alone. Resolve true SKU margins and transaction-matched paid returns first; evaluate the newly repaired cart with fresh, lag-aware paid-order data. If a later controlled test is approved, set its CPA/ROAS thresholds from contribution and desired profit, not a generic 2.5x goal. This report authorizes no budget change.

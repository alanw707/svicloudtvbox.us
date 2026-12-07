# SVI findings resolution — September 4, 2026 PT

## Implemented

- 27 existing articles rewritten in English, Traditional Chinese and Simplified Chinese (81 source variants), with URLs, categories, authors and publication state preserved. The 32 flagged routes represented these 27 posts. Replaced unsupported case studies, warehouse/delivery claims and speculative competitor assertions with topic-specific guidance and source links. Corrected 15P current-stock information and contextual comparisons.
- Authenticated WordPress preflight matched all post IDs/slugs and original modification timestamps. Live readback verified every localized/English override, including already-applied post after a transient readback failure. Full original content backup retained privately under workspace state/svi-findings-2026-09-04.
- Full live localization audit after publishing: **218 checked, 0 flagged**, versus 32 before.
- Chinese article links target the matching language. Existing guide module includes localized 15P option; mobile 390px screenshot and bounding-box check show no overflow.
- 15P policy wording now points to published 14-day store return eligibility and support for model-specific warranty questions. No new shipping-speed or model-specific warranty-duration promise.
- Identical accessory Product schema deduplicated by entity ID.
- Standard GA4 view_item, confirmed WooCommerce add_to_cart, view_cart and begin_checkout events added. Custom click events remain distinct. No purchase/payment logic change. Pending AJAX adds are emitted on next full page, not on fragment response; queue drains once. Cart/checkout values use discounted line totals excluding shipping/tax. Page reloads legitimately create new view/checkout entries; this is not a unique-user funnel.
- Cache pipeline now purges all configured storefront-zone routes after theme updates; former fixed list omitted 10P+/10S HTML and served old tracking code after a green deploy.

## Diagnosis and limitations

- EN and ZH mobile-width journeys reached checkout with locale and cart continuity; no order/payment submitted. No checkout failure reproduced. This does not prove every payment method or completed payment works, nor explain all of the Chinese PDP conversion cohort.
- Analytics collection and Ads requests were blocked for browser regression tests. Emission can be verified without polluting production reports; server-side reporting receipt requires real consenting traffic and processing time.
- Woo GLA emits a separately targeted view_item with send_to=GLA. Regression tests distinguish that Ads event from the standard GA4 event; no Ads conversion settings changed.
- Historical GA4-linked Ads spend fell $2,195.73 → $224.90. Exact account/campaign and change-history date window are in paid-traffic-diagnosis-2026-09-04.md. Reduced paid delivery is established; why it changed still requires live Ads account change history or owner's confirmation. Budgets were not changed.
- Current-net created-order cohort value fell ~17.4% in Woo, versus ~30.6% GA4 attributed purchase revenue. These are different measures, not accounting profit or transaction-level reconciliation.
- GSC indexing/query access is unavailable in the configured project. Existing self-canonicals/hreflang/internal links were preserved. No blanket noindex, false indexing claim, or unsupported new comparison landing-page expansion.
- FAQ markup expansion intentionally omitted: current Google docs show FAQ rich results retired. Existing visible answers remain.

## Verification

- PHP syntax and git whitespace checks passed.
- scripts/test_ga4_commerce_events.php passed hook/queue/value/checkout exclusion checks.
- Production regression originally failed on missing standard events, then exposed stale cached PDP HTML. Uncached browser captured product and confirmed-add events; normal-URL all-locale regression is the final deploy gate.
- Deployment d9a5f87 and CodeQL green; cache follow-ups 03d4484 (zone purge) and d1c2021 (version-keyed LiteSpeed purge + origin request) followed. Final run outcomes appended below.

Research and raw business analytics remain local and uncommitted because the GitHub repository is public. Application and article source changes are committed/pushed to main. No customer emails, real checkout orders, advertising changes or GSC submissions were made.

Server-cache diagnosis: deployment logs explicitly skipped the unset LiteSpeed purge URL. Normal HTML had x-litespeed-cache=hit and lacked the new code; cache-busted HTML contained it. d1c2021 replaces the static theme purge mark with a .deploy-version-specific mark and forces an uncached post-upload origin request before Cloudflare purge.

## Final verification updates

- Normal (non-cache-busted) 10P+ URL now includes the standard commerce events; origin headers changed from stale hit to fresh content.
- Six normal shop/15P routes across EN/ZH/ZH-CN pass unique Product-ID and corrected-policy assertions.
- d1c2021 successfully uploaded theme and root files but its new runner-origin probe got HTTP 403 before CDN purge. The final follow-up preserves the warning and continues CDN purge; origin is verified independently from the local read path, not falsely claimed verified by the runner.
- Browser test synchronization now waits for DOMContentLoaded/footer before reading checkout events. All three Chromium locale journeys passed; mobile WebKit completion recorded separately below.

- **All six browser regressions passed**: Chromium desktop and WebKit mobile, each EN/ZH/ZH-CN, using normal URLs. No live collection/payment requests sent. Final cache/CI follow-up commit: 1933d3b.

- **Final deployment SUCCESS:** https://github.com/alanw707/svicloudtvbox.us/actions/runs/33948632102 on main commit 1933d3b.
- **Final CodeQL SUCCESS:** https://github.com/alanw707/svicloudtvbox.us/actions/runs/33948632077.
- Local origin refresh returned 200 and all three normal 10P+ locale URLs include new commerce markup after the final deploy. Main matches origin/main; tracked worktree clean, private research notes intentionally untracked.

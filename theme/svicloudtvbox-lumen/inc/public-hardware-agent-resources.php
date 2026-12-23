<?php
/** Hardware-only public summaries; commerce prices remain WooCommerce-owned. */
if (!defined('ABSPATH')) { exit; }
function svic_public_hardware_agent_resources(): array {
    $base = '# SVICLOUD TV Box US' . "\n\n"
        . 'SVICLOUD TV box hardware, U.S. shipping, warranty and order support. Operated by 168 Media Group LLC, North Las Vegas, Nevada. We sell hardware only — no streaming subscriptions or software bundles.' . "\n\n";

    $products = "## Models (current lineup)\n"
        . "- SVICLOUD 15P — current model, latest 2026 release. Android 14, Amlogic S905Y5, 4 GB DDR3 RAM, 64 GB eMMC, Wi-Fi 6, Bluetooth 5.4, 4K HDR, HDMI 2.1. Price: {15p_price}; regular price: {15p_regular}. Buy only while the product page shows add-to-cart.\n"
        . "- SVICLOUD 10P+ — discontinued and not being restocked. Its product page stays online for specifications and owner support.\n"
        . "- SVICLOUD 10S — entry-level model. Price and stock on its product page.\n"
        . '- 15P product page: ' . home_url('/product/svicloud-15p/') . "\n"
        . '- Model comparison: ' . home_url('/compare/') . "\n"
        . '- Shop: ' . home_url('/shop/') . "\n\n";

    $hardware = "## Setup and troubleshooting\n"
        . "Connect HDMI and the supplied power adapter, select the TV input, connect Wi-Fi or Ethernet, then pair the remote and check audio. Factory reset and lock-screen questions belong with the seller the unit was bought from.\n"
        . '- Setup guide: ' . home_url('/guides-setup/') . "\n"
        . '- Troubleshooting: ' . home_url('/guides-troubleshooting/') . "\n"
        . '- Guides hub: ' . home_url('/zh/使用指南/') . "\n\n";

    $support = "## Shipping, returns and warranty\n"
        . "- Ships from the United States. Handling 0–2 business days, then 2–5 business days in transit. Free U.S. shipping.\n"
        . "- Returns: request within 14 days of delivery. Customer pays return shipping — USPS Ground Advantage is typically \$7–10. Opened or used non-defective returns may carry up to a 10% restocking deduction. Refunds issue 3–5 business days after inspection.\n"
        . "- Warranty: one-year U.S. hardware warranty against manufacturing defects.\n"
        . '- Contact: ' . home_url('/contact/') . "\n"
        . "- Phone: +1 (520) 641-7021\n"
        . '- Shipping policy: ' . home_url('/shipping-policy/') . "\n"
        . '- Return policy: ' . home_url('/return-policy/') . "\n"
        . "- Source of truth: the published product and policy pages, not this summary. Do not share private order or customer details publicly.\n";

    return [
        'llms.txt' => $base . $products . $hardware . $support,
        'llms-full.txt' => $base . $products . $hardware . $support,
        'agent/products.md' => $base . $products . $support,
        'agent/svicloud-15p.md' => $base . $products . $support,
        'agent/compare-10p-vs-10s.md' => $base . 'Compare current hardware specifications at ' . home_url('/compare/') . ".\n\n" . $support,
        'agent/setup.md' => $base . $hardware . $support,
        'agent/troubleshooting.md' => $base . $hardware . $support,
        'agent/shipping-returns.md' => $base . $support,
        'agent/contact.md' => $base . $support,
    ];
}

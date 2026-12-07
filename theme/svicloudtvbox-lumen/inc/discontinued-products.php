<?php
/**
 * Discontinued product handling.
 *
 * A model that will never be restocked must not read as "out of stock" forever:
 * shoppers keep waiting for it and Google keeps re-crawling a page that promises
 * availability. Keeping the URL live preserves the ranking and the spec content;
 * this file changes what the page says and how it is described to search.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('svic_discontinued_product_slugs')) {
    /**
     * Slugs treated as permanently discontinued. Filterable so a restock needs
     * one line changed rather than a template edit.
     */
    function svic_discontinued_product_slugs(): array {
        return (array) apply_filters('svic_discontinued_product_slugs', ['svicloud-10p-plus']);
    }
}

if (!function_exists('svic_product_is_discontinued')) {
    function svic_product_is_discontinued($product): bool {
        if (!$product instanceof WC_Product) {
            return false;
        }

        $slug = method_exists($product, 'get_slug') ? (string) $product->get_slug() : '';

        return $slug !== '' && in_array($slug, svic_discontinued_product_slugs(), true);
    }
}

if (!function_exists('svic_discontinued_locale_is_chinese')) {
    function svic_discontinued_locale_is_chinese(): bool {
        $locale = function_exists('svic_current_locale') ? svic_current_locale() : get_locale();

        return stripos((string) $locale, 'zh') === 0;
    }
}

if (!function_exists('svic_discontinued_successor_url')) {
    function svic_discontinued_successor_url(): string {
        $url = home_url('/product/svicloud-15p/');

        return function_exists('svic_url_with_lang') ? svic_url_with_lang($url) : $url;
    }
}

/**
 * Replacement notice at the top of the discontinued product summary.
 */
add_action('woocommerce_single_product_summary', function (): void {
    global $product;

    if (!svic_product_is_discontinued($product)) {
        return;
    }

    $is_zh  = svic_discontinued_locale_is_chinese();
    $badge  = $is_zh ? '已停產' : 'Discontinued';
    $title  = $is_zh ? '此機型已停產，由 SVICLOUD 15P 取代' : 'This model is discontinued — replaced by the SVICLOUD 15P';
    $copy   = $is_zh
        ? '本頁保留規格與常見問題供參考。15P 為現行機型，享有相同的美國出貨與一年保固。'
        : 'These specs and FAQs stay online for reference. The 15P is the current model, with the same U.S. shipping and one-year warranty.';
    $cta    = $is_zh ? '查看 SVICLOUD 15P' : 'See the SVICLOUD 15P';
    ?>
    <aside class="svic-discontinued-notice" role="note">
        <span class="svic-discontinued-notice__badge"><?php echo esc_html($badge); ?></span>
        <strong class="svic-discontinued-notice__title"><?php echo esc_html($title); ?></strong>
        <p class="svic-discontinued-notice__copy"><?php echo esc_html($copy); ?></p>
        <a class="lumen-pill lumen-pill--primary svic-discontinued-notice__cta" href="<?php echo esc_url(svic_discontinued_successor_url()); ?>" rel="nofollow"><?php echo esc_html($cta); ?></a>
    </aside>
    <?php
}, 4);

/**
 * Browser/search title: keep the model name but stop advertising it as in stock.
 */
add_filter('rank_math/frontend/title', function ($title) {
    if (!function_exists('is_product') || !is_product()) {
        return $title;
    }

    $product = function_exists('wc_get_product') ? wc_get_product(get_queried_object_id()) : null;
    if (!svic_product_is_discontinued($product)) {
        return $title;
    }

    $suffix = svic_discontinued_locale_is_chinese() ? '已停產' : 'Discontinued';

    if (stripos((string) $title, $suffix) !== false) {
        return $title;
    }

    return trim((string) $title) . ' | ' . $suffix;
}, 20);

add_filter('document_title_parts', function ($parts) {
    if (!function_exists('is_product') || !is_product()) {
        return $parts;
    }

    $product = function_exists('wc_get_product') ? wc_get_product(get_queried_object_id()) : null;
    if (!svic_product_is_discontinued($product)) {
        return $parts;
    }

    $suffix = svic_discontinued_locale_is_chinese() ? '已停產' : 'Discontinued';
    if (isset($parts['title']) && stripos((string) $parts['title'], $suffix) === false) {
        $parts['title'] = trim((string) $parts['title']) . ' (' . $suffix . ')';
    }

    return $parts;
}, 20);

add_filter('rank_math/frontend/description', function ($description) {
    if (!function_exists('is_product') || !is_product()) {
        return $description;
    }

    $product = function_exists('wc_get_product') ? wc_get_product(get_queried_object_id()) : null;
    if (!svic_product_is_discontinued($product)) {
        return $description;
    }

    return svic_discontinued_locale_is_chinese()
        ? 'SVICLOUD 10P+ 已停產。保留完整規格與常見問題，現行機型為 SVICLOUD 15P，美國現貨出貨並享一年保固。'
        : 'The SVICLOUD 10P+ is discontinued. Full specs and FAQs remain for reference; the current model is the SVICLOUD 15P, shipped from the U.S. with a one-year warranty.';
}, 20);

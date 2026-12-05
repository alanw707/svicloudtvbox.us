<?php
/**
 * Template Name: SviCloud Guides Hub
 */

global $post;

get_header();

$guides_hero_product_10p = class_exists('WooCommerce') ? svic_get_product_by_slug('svicloud-10p-plus') : null;

$contact_url  = svic_url_with_lang(home_url('/contact'));
$faq_url      = svic_url_with_lang(home_url('/faq'));
$guides_url   = svic_url_with_lang(home_url('/guides'));

$setup_detail_url = svic_guides_get_section_link('setup');
if ($setup_detail_url) {
    $setup_detail_url = svic_url_with_lang($setup_detail_url);
} else {
    $setup_detail_url = $guides_url;
}

$guides_content  = svic_guides_get_content();
$hero_callouts   = svic_guides_get_content_item('hero_callouts');
$highlight_cards = svic_guides_get_content_item('highlight_cards');
$anchor_items    = svic_guides_get_anchor_items();
$guides_hero_10p_image = function_exists('svic_get_product_image_meta')
    ? svic_get_product_image_meta($guides_hero_product_10p, 0, 'large')
    : svic_get_theme_image_meta('/assets/images/svicloud-hero-product.webp');
?>
<main id="main-content" class="guides-page surface--dark" tabindex="-1">
  <section class="guides-hero" id="guides-hero">
    <div class="guides-hero__inner">
      <div class="guides-hero__copy">
        <span class="guides-badge guides-badge--on-dark"><?php echo svic_translate_html('guides.hero.badge'); ?></span>
        <h1 class="guides-hero__title"><?php echo svic_translate_html('guides.hero.title'); ?></h1>
        <p class="guides-hero__lead"><?php echo svic_translate_html('guides.hero.lead'); ?></p>
        <ul class="guides-hero__highlights">
          <?php foreach ($hero_callouts as $callout_key) : ?>
            <li><?php echo svic_translate_html($callout_key); ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="guides-hero__actions lumen-action-group">
          <a class="lumen-pill lumen-pill--primary" href="<?php echo esc_url($setup_detail_url); ?>">
            <?php echo svic_translate_html('guides.hero.primary_label'); ?>
          </a>
          <a class="lumen-pill lumen-pill--outline guides-hero__secondary" href="<?php echo esc_url($contact_url); ?>">
            <?php echo svic_translate_html('guides.hero.secondary_label'); ?>
          </a>
        </div>
      </div>
      <figure class="guides-hero__media" aria-hidden="true">
        <span class="guides-hero__frame">
          <img src="<?php echo esc_url($guides_hero_10p_image['url'] ?? svic_theme_image_uri('/assets/images/svicloud-hero-product.webp')); ?>" alt="" loading="eager" decoding="async" fetchpriority="high" width="<?php echo esc_attr((string) ($guides_hero_10p_image['width'] ?? 1024)); ?>" height="<?php echo esc_attr((string) ($guides_hero_10p_image['height'] ?? 1024)); ?>" />
        </span>
      </figure>
    </div>
  </section>

  <section class="guides-section guides-highlights" id="guides-highlights">
    <div class="guides-container">
      <header class="guides-section__header">
        <span class="guides-badge"><?php echo svic_translate_html('guides.highlights.badge'); ?></span>
        <h2 class="guides-section__title"><?php echo svic_translate_html('guides.highlights.title'); ?></h2>
      </header>
      <div class="guides-grid guides-grid--highlights">
        <?php foreach ($highlight_cards as $card) : ?>
          <article class="lumen-feature-card">
            <h3 class="lumen-feature-card__title"><?php echo svic_translate_html($card['title_key']); ?></h3>
            <p class="lumen-feature-card__copy"><?php echo svic_translate_html($card['copy_key']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="guides-directory" id="guides-directory">
    <div class="guides-container">
      <header class="guides-section__header guides-directory__header">
        <span class="guides-badge"><?php echo svic_translate_html('guides.meta.anchor_nav_badge'); ?></span>
        <h2 class="guides-section__title"><?php echo svic_translate_html('guides.meta.anchor_nav_title'); ?></h2>
        <p class="guides-section__lead"><?php echo svic_translate_html('guides.meta.anchor_nav_description'); ?></p>
      </header>
      <div class="guides-directory__grid">
        <?php
        $directory_items = array_values(array_filter($anchor_items, static function ($item) {
            return isset($item['key']) && $item['key'] && $item['key'] !== 'overview';
        }));
        foreach ($directory_items as $index => $item) :
            $label_key   = $item['label_key'] ?? '';
            $summary_key = $item['summary_key'] ?? '';
            $section_key = $item['key'] ?? '';

            if (!$section_key) {
                continue;
            }

            $detail_link = svic_guides_get_section_link($section_key);
            if ($detail_link) {
                $detail_link = svic_url_with_lang($detail_link);
            } elseif (!empty($item['slug'])) {
                $detail_link = svic_url_with_lang(home_url('/' . trim($item['slug'], '/') . '/'));
            } else {
                $detail_link = $guides_url;
            }

            $step_number = sprintf('%02d', $index + 1);
        ?>
          <article class="guides-directory__card guides-directory__card--<?php echo esc_attr($section_key); ?>">
            <a class="guides-directory__card-link" href="<?php echo esc_url($detail_link); ?>">
              <span class="guides-directory__step"><?php echo esc_html($step_number); ?></span>
              <h3 class="guides-directory__title"><?php echo svic_translate_html($label_key); ?></h3>
              <?php if (!empty($summary_key)) : ?>
                <p class="guides-directory__summary"><?php echo svic_translate_html($summary_key); ?></p>
              <?php endif; ?>
              <span class="guides-directory__cta">
                <span class="guides-directory__cta-label"><?php echo svic_translate_html('guides.detail.open_section'); ?></span>
                <span class="guides-directory__cta-icon" aria-hidden="true"></span>
              </span>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>



  <section class="guides-section guides-shop" id="guides-shop">
    <div class="guides-container">
      <header class="guides-section__header">
        <span class="guides-badge"><?php echo svic_translate_html('guides.shop.badge'); ?></span>
        <h2 class="guides-section__title"><?php echo svic_translate_html('guides.shop.title'); ?></h2>
        <p class="guides-section__lead"><?php echo svic_translate_html('guides.shop.copy'); ?></p>
      </header>
      <div class="guides-grid guides-grid--highlights">
        <?php
        $shop_slugs = ['svicloud-15p', 'svicloud-10p-plus', 'svicloud-10s'];
        foreach ($shop_slugs as $shop_slug) :
            $shop_product = class_exists('WooCommerce') && function_exists('svic_get_product_by_slug')
                ? svic_get_product_by_slug($shop_slug)
                : null;
            if (!$shop_product) {
                continue;
            }

            $shop_link = get_permalink($shop_product->get_id());
            if (function_exists('svic_url_with_lang')) {
                $shop_link = svic_url_with_lang($shop_link);
            }

            $shop_image = function_exists('svic_get_product_image_meta')
                ? svic_get_product_image_meta($shop_product, 0, 'medium')
                : [];
        ?>
          <article class="lumen-feature-card guides-shop__card">
            <?php if (!empty($shop_image['url'])) : ?>
              <img
                class="guides-shop__image"
                src="<?php echo esc_url($shop_image['url']); ?>"
                alt=""
                loading="lazy"
                decoding="async"
                width="<?php echo esc_attr((string) ($shop_image['width'] ?? 300)); ?>"
                height="<?php echo esc_attr((string) ($shop_image['height'] ?? 300)); ?>"
              />
            <?php endif; ?>
            <h3 class="lumen-feature-card__title"><?php echo esc_html($shop_product->get_name()); ?></h3>
            <p class="lumen-feature-card__copy"><?php echo wp_kses_post($shop_product->get_price_html()); ?></p>
            <a class="lumen-pill lumen-pill--primary" href="<?php echo esc_url($shop_link); ?>">
              <?php echo svic_translate_html('guides.shop.cta'); ?>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="guides-support" id="guides-support">
    <div class="guides-support__inner">
      <span class="guides-badge guides-badge--on-dark"><?php echo svic_translate_html('guides.support.badge'); ?></span>
      <h2 class="guides-support__title"><?php echo svic_translate_html('guides.support.title'); ?></h2>
      <p class="guides-support__copy"><?php echo svic_translate_html('guides.support.copy'); ?></p>
      <div class="guides-support__actions lumen-action-group">
        <a class="lumen-pill lumen-pill--primary" href="<?php echo esc_url($contact_url); ?>">
          <?php echo svic_translate_html('guides.support.primary_label'); ?>
        </a>
        <a class="lumen-pill lumen-pill--outline" href="<?php echo esc_url($faq_url); ?>">
          <?php echo svic_translate_html('guides.support.secondary_label'); ?>
        </a>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>

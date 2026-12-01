<?php
/**
 * Device serial numbers on orders.
 *
 * Warranty claims arrive quoting a serial (or asking us to find one). Without a
 * recorded serial we cannot tell a unit we sold from one bought elsewhere, so the
 * number is captured on the order at fulfilment and kept with it.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('SVIC_Order_Serials')) {
    final class SVIC_Order_Serials
    {
        public const META_KEY = '_svic_serial_number';

        public static function bootstrap(): void
        {
            // Display works for both the legacy post screen and HPOS order screen.
            add_action('woocommerce_admin_order_data_after_order_details', [self::class, 'render_field']);
            // Legacy storage and HPOS save through different hooks.
            add_action('woocommerce_process_shop_order_meta', [self::class, 'save_field'], 10, 1);
            add_action('woocommerce_admin_process_order', [self::class, 'save_field'], 10, 1);
        }

        /**
         * @param WC_Order $order
         */
        public static function render_field($order): void
        {
            if (!$order instanceof WC_Order) {
                return;
            }

            $value = (string) $order->get_meta(self::META_KEY, true);

            wp_nonce_field('svic_save_serial_' . $order->get_id(), 'svic_serial_nonce');
            ?>
            <p class="form-field form-field-wide svic-serial-field">
                <label for="svic_serial_number"><?php esc_html_e('Device serial number', 'svicloudtvbox-lumen'); ?></label>
                <input
                    type="text"
                    id="svic_serial_number"
                    name="svic_serial_number"
                    value="<?php echo esc_attr($value); ?>"
                    placeholder="e.g. 90511243209836"
                    style="width:100%;"
                />
                <span class="description">
                    <?php esc_html_e('Printed on the box label. Recorded at fulfilment for warranty lookup.', 'svicloudtvbox-lumen'); ?>
                </span>
            </p>
            <?php
        }

        /**
         * @param int $order_id
         */
        public static function save_field($order_id): void
        {
            $order_id = (int) $order_id;
            if ($order_id <= 0 || !current_user_can('edit_shop_orders')) {
                return;
            }

            if (!isset($_POST['svic_serial_nonce'])) {
                return;
            }

            $nonce = sanitize_text_field(wp_unslash($_POST['svic_serial_nonce']));
            if (!wp_verify_nonce($nonce, 'svic_save_serial_' . $order_id)) {
                return;
            }

            if (!isset($_POST['svic_serial_number'])) {
                return;
            }

            $serial = strtoupper(sanitize_text_field(wp_unslash($_POST['svic_serial_number'])));
            $serial = preg_replace('/[^A-Z0-9\-]/', '', $serial) ?? '';

            $order = wc_get_order($order_id);
            if (!$order instanceof WC_Order) {
                return;
            }

            if ($serial === '') {
                $order->delete_meta_data(self::META_KEY);
                $order->save();
                return;
            }

            $existing = (string) $order->get_meta(self::META_KEY, true);
            if ($existing === $serial) {
                return;
            }

            $order->update_meta_data(self::META_KEY, $serial);
            $order->save();
            $order->add_order_note(sprintf('Device serial number recorded: %s', $serial));
        }
    }
}

SVIC_Order_Serials::bootstrap();

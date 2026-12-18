<?php

if (!defined('ABSPATH')) {
    exit;
}

class Ronas_Free_Delivery
{
    public function __construct()
    {
        add_action(
            'woocommerce_single_product_summary',
            [
                $this,
                'render_message'
            ],
            26
        );
    }

    private function print_message()
    {
        echo '<p class="free-delivery-message">';
        echo esc_html__('Free delivery for orders over 2,000,000 Toman', 'ronas-shop-core');
        echo '</p>';
    }

    public function render_message()
    {
        $product_id = get_the_ID();
        $product = wc_get_product($product_id);

        if (!$product) {
            return;
        }

        if ($product->is_type('variable')) {

            foreach ($product->get_children() as $variation_id) {

                $variation = wc_get_product($variation_id);

                if (!$variation) {
                    continue;
                }

                $regular_price = $variation->get_regular_price();

                if ($regular_price && $regular_price > 2000000) {

                    $this->print_message();
                    break;
                }
            }

        } else {

            if ($product->get_regular_price() > 2000000) {
                $this->print_message();
            }
        }
    }
}


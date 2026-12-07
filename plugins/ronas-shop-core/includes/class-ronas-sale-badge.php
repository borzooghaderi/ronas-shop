<?php

if (!defined('ABSPATH')) {
    exit;
}

class Ronas_Sale_Badge
{

    public function __construct()
    {
        add_filter(
            'woocommerce_sale_flash',
            [
                $this,
                'filter_sale_flash'
            ],
            10,
            3
        );
    }

    public function filter_sale_flash($html, $post, $product)
    {

        if (!$product) {
            return $html;
        }

        $max_percent = 0;

        if ($product->is_type('variable')) {

            foreach ($product->get_children() as $variation_id) {
                $variation = wc_get_product($variation_id);

                if (!$variation) {
                    continue;
                }

                $sale_pr = $variation->get_sale_price();
                $regular_pr = $variation->get_regular_price();

                $percent = $this->calculate_percent($regular_pr, $sale_pr);

                $max_percent = max($max_percent, $percent);

            }
        }

        if ($product->is_type('simple')) {
            $regular_pr = $product->get_regular_price();
            $sale_pr = $product->get_sale_price();

            $percent = $this->calculate_percent($regular_pr, $sale_pr);

            $max_percent = max($max_percent, $percent);

        }

        if ($max_percent <= 0) {
            return $html;
        }

        return '<span class="onsale">-' . $max_percent . '%</span>';
    }

    private function calculate_percent($regular_pr, $sale_pr): float
    {
        if ($sale_pr && $regular_pr > 0) {
            return round((($regular_pr - $sale_pr) / $regular_pr) * 100);
        }

        return 0;
    }

}



<?php

if (!defined('ABSPATH')) {
    exit;
}

function ronas_shop_load_more_products()
{
    check_ajax_referer('ronas_load_more', 'nonce');

    $page_number = absint($_POST['page'] ?? 1);

    $more_products = wc_get_products(array(
        'limit' => 4,
        'page' => $page_number,
        'order' => 'DESC',
        'orderby' => 'date',
        'status' => 'publish'
    ));

    $has_more = count($more_products) === 4;

    ob_start();

    foreach ($more_products as $product) {
        echo '<div class="custom-card">';
        echo wp_kses_post($product->get_image());
        echo '<h3>' . esc_html($product->get_name()) . '</h3>';
        echo wp_kses_post($product->get_price_html());
        echo '<a href="' . esc_url($product->get_permalink()) . '">See  Product</a>';
        echo '</div>';
    }

    $html = ob_get_clean();

    wp_send_json_success(array(
        'html' => $html,
        'has_more' => $has_more
    ));

}

add_action('wp_ajax_ronas_load_more', 'ronas_shop_load_more_products');

add_action('wp_ajax_nopriv_ronas_load_more', 'ronas_shop_load_more_products');
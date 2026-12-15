<?php

if (!defined('ABSPATH')) {
    exit;
}

function ronas_shop_setup()
{
    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo');

    register_nav_menus([
        'primary' => 'Primary Menu'
    ]);

    add_theme_support('widgets');

    add_theme_support('woocommerce');
}

add_action('after_setup_theme', 'ronas_shop_setup');

function ronas_shop_assets()
{
    wp_enqueue_style(
        'ronas-shop-style',
        get_stylesheet_uri(),
        [],
        '1.0.0'
    );

    if (is_front_page()) {

        wp_enqueue_script(
            'ronas-load-more',
            get_template_directory_uri() . '/assets/js/load-more.js',
            [],
            '1.0.0',
            true
        );

        wp_localize_script(
            'ronas-load-more',
            'ronasLoadMore',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('ronas_load_more'),
            )
        );
    }
}



add_action('wp_enqueue_scripts', 'ronas_shop_assets');

function ronas_shop_widgets_init()
{

    register_sidebar([
        'name' => 'Main Sidebar',
        'id' => 'main-sidebar',
        'description' => 'Main sidebar widget area',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ]);

}

add_action('widgets_init', 'ronas_shop_widgets_init');

remove_action(
    'woocommerce_single_product_summary',
    'woocommerce_template_single_price',
    10
);

add_action(
    'woocommerce_single_product_summary',
    'woocommerce_template_single_price',
    25
);

add_action(
    'woocommerce_single_product_summary',
    'free_delivery',
    26
);

function free_delivery()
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
                echo '<p class="free-delivery-message">';
                echo esc_html('ارسال رایگان برای خریدهای بالای ۲ میلیون تومان');
                echo '</p>';

                break;
            }
        }

    } else {

        if ($product && $product->get_regular_price() > 2000000) {
            echo '<p class="free-delivery-message">';
            echo esc_html('ارسال رایگان برای خریدهای بالای ۲ میلیون تومان');
            echo "</p>";
        }
    }
}

function ronas_shop_customize_register($wp_customize)
{
    $wp_customize->add_section('ronas_promo', [
        'title' => 'Homepage Promo',
        'priority' => 30,
    ]);

    $wp_customize->add_setting('ronas_promo_title', [
        'default' => 'Winter Sale – 20% Off',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('ronas_promo_title', [
        'label' => 'Promo Title',
        'section' => 'ronas_promo',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('ronas_promo_text', [
        'default' => 'Buy winter clothes earlier to give more benefit',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);

    $wp_customize->add_control('ronas_promo_text', [
        'label' => 'Promo Text',
        'section' => 'ronas_promo',
        'type' => 'textarea',
    ]);

    $wp_customize->add_setting('ronas_promo_button_text', [
        'default' => 'Buy featured items',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('ronas_promo_button_text', [
        'label' => 'Promo Button',
        'section' => 'ronas_promo',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('ronas_promo_button_url', [
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);

    $wp_customize->add_control('ronas_promo_button_url', [
        'label' => 'Button URL',
        'section' => 'ronas_promo',
        'type' => 'url',
    ]);
}

add_action('customize_register', 'ronas_shop_customize_register');

function ronas_shop_new_products_per_page()
{
    return 12;
}

add_filter('loop_shop_per_page', 'ronas_shop_new_products_per_page');

require_once get_template_directory() . '/inc/ajax-load-more.php';

function ronas_shop_product_card($product)
{
    echo '<div class="custom-card">';
    echo wp_kses_post($product->get_image());
    echo '<h3>' . esc_html($product->get_name()) . '</h3>';
    echo wp_kses_post($product->get_price_html());
    echo '<a href="' . esc_url($product->get_permalink()) . '">See  Product</a>';
    echo '</div>';
}



<?php
/**
 * Plugin Name: Ronas Shop Core
 * Description: Business logic for Ronas Shop (orders, checkout, sale badge)
 * Version: 1.0.0
 * Author: Borzoo
 * Requires Plugins: woocommerce
 * Text Domain: ronas-shop-core
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('RONAS_SHOP_CORE_PATH', plugin_dir_path(__FILE__));

require_once RONAS_SHOP_CORE_PATH . 'includes/class-ronas-order-emails.php';
require_once RONAS_SHOP_CORE_PATH . 'includes/class-ronas-checkout-fields.php';
require_once RONAS_SHOP_CORE_PATH . 'includes/class-ronas-sale-badge.php';
require_once RONAS_SHOP_CORE_PATH . 'includes/class-ronas-rest-api.php';
require_once RONAS_SHOP_CORE_PATH . 'includes/class-ronas-admin-orders.php';
require_once RONAS_SHOP_CORE_PATH . 'includes/class-ronas-free-delivery.php';

new Ronas_Order_Emails();
new Ronas_Checkout_Fields();
new Ronas_Sale_Badge();
new Ronas_Rest_Api();
new Ronas_Admin_Orders();
new Ronas_Free_Delivery();


function ronas_shop_core_load_plugin_textdomain()
{
    load_plugin_textdomain(
        'ronas-shop-core',
        false,
        dirname(plugin_basename(__FILE__)) . '/languages'
    );
}

add_action('init', 'ronas_shop_core_load_plugin_textdomain');


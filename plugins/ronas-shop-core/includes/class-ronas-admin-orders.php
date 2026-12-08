<?php

if (!defined('ABSPATH')) {
    exit;
}

class Ronas_Admin_Orders
{
    public function __construct()
    {
        add_filter('manage_woocommerce_page_wc-orders_columns', [
            $this,
            'add_column'
        ]);

        add_action(
            'manage_woocommerce_page_wc-orders_custom_column',
            [
                $this,
                'render_column'
            ],
            10,
            2
        );
    }

    public function add_column($columns)
    {
        $columns['ronas_delivery_time'] = __('Delivery time', 'ronas-shop-core');

        $columns['ronas_gift_message'] = __('Gift message', 'ronas-shop-core');

        return $columns;
    }

    public function render_column($column, $order)
    {

        if ($column === 'ronas_delivery_time') {

            $this->render_delivery_time($order);

        } elseif ($column === 'ronas_gift_message') {

            $this->render_gift_message($order);

        }

    }

    private function render_delivery_time($order)
    {
        $value = $order->get_meta('_wc_other/ronas/delivery-time');

        if (!$value) {
            echo '-';
            return;
        }

        $label = Ronas_Checkout_Fields::get_delivery_times()[$value] ?? $value;

        echo esc_html($label);

    }

    private function render_gift_message($order)
    {
        $value = $order->get_meta('_wc_other/ronas/gift-message');

        if (!$value) {
            echo '-';
            return;
        }

        if (mb_strlen($value) > 30) {
            $value = mb_substr($value, 0, 30) . '...';
        }

        echo esc_html($value);
    }
}
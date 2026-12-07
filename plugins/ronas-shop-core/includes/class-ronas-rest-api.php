<?php

if (!defined('ABSPATH')) {
    exit;
}

class Ronas_Rest_Api
{
    public function __construct()
    {
        add_action('rest_api_init', [
            $this,
            'register_routes'
        ]);
    }

    public function register_routes()
    {
        register_rest_route('ronas/v1', '/orders', [
            'methods' => 'GET',
            'callback' => [$this, 'get_orders'],
            'permission_callback' => [$this, 'can_view_orders'],
        ]);
    }

    public function can_view_orders()
    {
        return current_user_can('manage_woocommerce');
    }

    public function get_orders($request)
    {
        $orders = wc_get_orders([
            'order' => 'DESC',
            'orderby' => 'date',
            'limit' => 10,
        ]);

        $data = [];

        foreach ($orders as $order) {
            $data[] = [
                'id' => $order->get_id(),
                'customer' => $order->get_formatted_billing_full_name(),
                'total' => (float) $order->get_total(),
                'status' => $order->get_status(),
                'delivery_time' => $order->get_meta('_wc_other/ronas/delivery-time') ?: null,
            ];
        }

        return rest_ensure_response($data);
    }
}
<?php

if (!defined('ABSPATH')) {
    exit;
}

class Ronas_Checkout_Fields
{
    public static function get_delivery_times()
    {
        return [
            'morning' => __('Morning (9-12)', 'ronas-shop-core'),
            'afternoon' => __('Afternoon (12-17)', 'ronas-shop-core'),
            'evening' => __('Evening (17-21)', 'ronas-shop-core'),
        ];
    }

    public function __construct()
    {
        add_action('woocommerce_init', [
            $this,
            'register_fields'
        ]);
    }

    public function register_fields()
    {

        if (!function_exists('woocommerce_register_additional_checkout_field')) {
            return;
        }

        $delivery_options = [];

        foreach (self::get_delivery_times() as $value => $label) {
            $delivery_options[] = [
                'value' => $value,
                'label' => $label
            ];
        }

        woocommerce_register_additional_checkout_field([
            'id' => 'ronas/delivery-time',
            'label' => __('Preferred delivery time', 'ronas-shop-core'),
            'location' => 'order',
            'type' => 'select',
            'required' => true,
            'options' => $delivery_options
        ]);

        woocommerce_register_additional_checkout_field([
            'id' => 'ronas/gift-message',
            'label' => __('Gift message', 'ronas-shop-core'),
            'location' => 'order',
            'type' => 'text',
            'required' => false,
            'validate_callback' => [
                $this,
                'validate_gift_message'
            ],
        ]);

    }

    public function validate_gift_message($value, $field)
    {
        if (mb_strlen($value) > 100) {
            return new WP_Error('ronas_gift_message_too_long', __('Gift message must be 100 characters or fewer.', 'ronas-shop-core'));
        }

        return true;
    }
}


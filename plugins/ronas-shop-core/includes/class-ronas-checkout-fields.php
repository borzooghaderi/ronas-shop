<?php

if (!defined('ABSPATH')) {
    exit;
}

class Ronas_Checkout_Fields
{
    public const DELIVERY_TIMES = [
        'morning' => 'صبح (۹ تا ۱۲)',
        'afternoon' => 'بعدازظهر (۱۲ تا ۱۷)',
        'evening' => 'عصر (۱۷ تا ۲۱)',
    ];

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

        foreach (self::DELIVERY_TIMES as $value => $label) {
            $delivery_options[] = [
                'value' => $value,
                'label' => $label
            ];
        }

        woocommerce_register_additional_checkout_field([
            'id' => 'ronas/delivery-time',
            'label' => 'زمان ترجیحی تحویل',
            'location' => 'order',
            'type' => 'select',
            'required' => true,
            'options' => $delivery_options
        ]);

        woocommerce_register_additional_checkout_field([
            'id' => 'ronas/gift-message',
            'label' => 'پیام هدیه',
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
            return new WP_Error('ronas_gift_message_too_long', 'پیام هدیه نباید بیشتر از ۱۰۰ کاراکتر باشد.');
        }

        return true;
    }
}


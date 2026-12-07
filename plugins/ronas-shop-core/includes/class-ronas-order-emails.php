<?php

if (!defined('ABSPATH')) {
    exit;
}

class Ronas_Order_Emails
{
    public function __construct()
    {
        add_action('woocommerce_order_status_completed', [
            $this,
            'send_completed_email'
        ]);
    }

    public function send_completed_email($order_id)
    {
        $order = wc_get_order($order_id);

        if (!$order) {
            return;
        }

        $customer_name = $order->get_formatted_billing_full_name();
        $total = $order->get_total();
        $admin_email = get_option('admin_email');

        $subject = 'New Completed Order #' . $order_id;

        $message = "Order ID: $order_id\n";
        $message .= "Customer: $customer_name\n";
        $message .= "Total: $total\n";

        $mail_sent = wp_mail($admin_email, $subject, $message);

        if ($mail_sent) {
            error_log('Ronas: Email request accepted for Order #' . $order_id);
        } else {
            error_log('Ronas: Email request failed for Order #' . $order_id);
        }

        error_log(
            'Ronas: Order #' . $order_id .
            ' | Customer: ' . $customer_name .
            ' | Total: ' . $total
        );
    }
}
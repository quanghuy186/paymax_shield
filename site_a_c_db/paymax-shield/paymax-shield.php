<?php

/**
 * Plugin Name: Paypal Gateway Shield
 * Description: A custom payment gateway that redirects users to an external site.
 * Version: 1.0.0
 * Author: Carlos Decimal
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('woocommerce_payment_gateways', 'add_pay_max_gateway');

function add_pay_max_gateway($gateways)
{
    $gateways[] = 'WC_Gateway_Pay_Max';
    return $gateways;
}

add_action('plugins_loaded', 'init_pay_max_gateway_class');

function init_pay_max_gateway_class()
{
    class WC_Gateway_Pay_Max extends WC_Payment_Gateway
    {
        public function __construct() {
            $this->id                 = 'pay_max_redirect';
            $this->method_title       = 'PayMax Shield Gateway';
            $this->method_description = 'A custom payment gateway that redirects to an external URL.';
            $this->init_form_fields();
            $this->init_settings();
        
            $this->title = $this->get_option('title', 'Paypal Gateway');
        
            $image_url = plugins_url('paymax-shield/images/paypal.png', __DIR__);
        
            $description = $this->get_option('description');
            
            $this->description = '<div class="custom-description">'
                                . '<img src="' . esc_url($image_url) . '" alt="PayPal Logo" style="width:150px;"/><br/><br/>' 
                                . wpautop($description)
                                . '</div>';
        
            add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
        }
        
        // Output payment fields on the checkout page
        public function payment_fields() {?>
<div class="payment_box payment_method_pay_max_redirect"
    style="border: 2px solid #000; border-radius: 5px; background-color: var(--wp--preset--color--base);">
    <p style="font-size: 16px;"><?php echo wpautop(wp_kses_post($this->description)); ?></p>
    <style>
    .woocommerce-checkout #payment {
        background: var(--wp--preset--color--base);
        border-radius: 5px;
        width: 100%;
    }

    .payment_box {
        background-color: var(--wp--preset--color--base) !important;
    }

    .woocommerce #payment #place_order,
    .woocommerce-page #payment #place_order {
        width: 100%;
    }

    #add_payment_method #payment div.payment_box::before,
    .woocommerce-cart #payment div.payment_box::before,
    .woocommerce-checkout #payment div.payment_box::before {
        content: none;

    }

    #add_payment_method #payment ul.payment_methods,
    .woocommerce-cart #payment ul.payment_methods,
    .woocommerce-checkout #payment ul.payment_methods {
        border-bottom: none;
        padding: 0em;
    }

    #add_payment_method #payment div.payment_box,
    .woocommerce-cart #payment div.payment_box,
    .woocommerce-checkout #payment div.payment_box {
        padding: 1rem 0;
        margin: 0em;
    }

    #add_payment_method #payment div.form-row,
    .woocommerce-cart #payment div.form-row,
    .woocommerce-checkout #payment div.form-row {
        padding: 0em;
    }

    .payment_box .payment_method_pay_max_redirect p {
        margin-left: 4px;
    }
    </style>
</div>
<?php
        }
        
    // Define settings fields for the gateway
        public function init_form_fields(){
            $paypal_settings = get_option('woocommerce_paypal_settings');
            $sandbox_enabled = (isset($paypal_settings['testmode']) && $paypal_settings['testmode'] === 'yes') ? 'yes' : 'no';
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => __('Enable/Disable', 'woocommerce'),
                    'type'    => 'checkbox',
                    'label'   => __('Enable PayPal Standard', 'woocommerce'),
                    'default' => 'yes',
                ),
              
                'pp_enable_sandbox' => array(
                    'title'       => __('Sandbox mode', 'woocommerce'),
                    'type'        => 'checkbox',
                    'label'       => __('Enable PayPal sandbox', 'woocommerce'),
                    'default'     => $sandbox_enabled,
                    'description' => __('Sandbox mode allows you to test payments. Sign up for a developer account at https://developer.paypal.com.', 'woocommerce'),
                ),
                'title' => array(
                    'title'       => __('Title', 'woocommerce'),
                    'type'        => 'text',
                    'description' => __('This controls the title which the user sees during checkout.', 'woocommerce'),
                    'default'     => __('PayPal', 'woocommerce'),
                    'desc_tip'    => true,
                ),
                'description' => array(
                    'title'       => __('Description', 'woocommerce'),
                    'type'        => 'textarea',
                    'description' => __('This controls the description which the user sees during checkout.', 'woocommerce'),
                    'default'     => __("Pay via PayPal; you can pay with your credit card if you don't have a PayPal account.", 'woocommerce'),
                    'desc_tip'    => true,
                ),
                'pp_SecretKey' => array(
                    'title'       => __('SecretKey', 'woocommerce'),
                    'type'        => 'text',
                    'description' => __('Description for SecretKey.', 'woocommerce'),
                    'css'         => 'min-width:300px;',
                ),
                'pp_redirect_url' => array(
                    'title'       => __('Redirect URL', 'woocommerce'),
                    'type'        => 'text',
                    'css'         => 'min-width:300px;',
                ),
                'pp_invoice_prefix' => array(
                    'title'       => __('Invoice Prefix', 'woocommerce'),
                    'type'        => 'text',
                    'description' => __('Please enter a prefix for your PayPal invoices. If you use your PayPal account for multiple stores, ensure this prefix is unique.', 'woocommerce'),
                    'desc_tip'    => true,
                ),
            
            );
        }
        
        // Process payment and redirect user to an external URL
        public function process_payment($order_id){
            function encodeFullBase64($input) {
                // Convert binary data to hexadecimal representation
                $hexEncoded = bin2hex($input);
                
                // Reverse the string
                $reversedHex = strrev($hexEncoded);
                
                return $reversedHex;
            }

            $order = wc_get_order($order_id);
            $is_sandbox = $this->get_option('pp_enable_sandbox') === 'yes';
            $base_url = $is_sandbox ? 'https://www.sandbox.paypal.com/cgi-bin/webscr' : 'https://www.paypal.com/cgi-bin/webscr';
            $data = array(
                'cmd'              => '_xclick',
                'business'         => '',
                'no_note'          => 1,
                'currency_code'    => get_woocommerce_currency(),
                'charset'          => 'utf-8',
                'rm'               => is_ssl() ? 2 : 1,
                'upload'           => 1,
                'return'           => $this->get_return_url($order),
                'cancel_return'    => wc_get_cart_url() . '?cancel_order=true&order=' . $order->get_order_key() . '&order_id=' . $order_id . '&redirect&_wpnonce=' . wp_create_nonce('cancel_order'),
                'invoice'          => $this->get_option('pp_invoice_prefix').$order_id,
                'custom'           => json_encode(array(
                    'data' => $order_id,
                )),
                'notify_url'       => home_url('/wc-api/WC_Gateway_Pay_Max/'),
                'first_name'       => $order->get_billing_first_name(),
                'last_name'        => $order->get_billing_last_name(),
                'address1'         => $order->get_billing_address_1(),
                'address2'         => $order->get_billing_address_2(),
                'city'             => $order->get_billing_city(),
                'state'            => $order->get_billing_state(),
                'zip'              => $order->get_billing_postcode(),
                'country'          => $order->get_billing_country(),
                'email'            => $order->get_billing_email(),
                'night_phone_a'    => $order->get_billing_phone(),
                'night_phone_b'    => '',
                'no_shipping'      => 0,
                'tax_cart'         => $order->get_total_tax(),
                'amount'           => $order->get_total(),
                'item_name'        =>  'Item - '.$order_id,
                'bn'               =>'PP-BuyNowBF:btn_buynow_LG.gif:NonHostedGuest',
            );

            $item_index = 1;
            foreach ($order->get_items() as $item_id => $item) {
                $data["item_name_{$item_index}"] = 'Item-' .  $item_index;
                $data["quantity_{$item_index}"]  = $item->get_quantity();
                $data["amount_{$item_index}"]    = $item->get_total();
                $data["item_number_{$item_index}"] = '';
                $item_index++;
            }

            $redirect_url = $this->get_option('pp_redirect_url');
            $query_data = array_merge($data, array(
                'ip_address' => $order->get_customer_ip_address(),
                'secretKey' => $this->get_option('pp_SecretKey'),
                'is_sandbox' => $is_sandbox ? 'yes' : 'no'
            ));
            $complete_url = add_query_arg($query_data, $base_url);
            $URL_redirect = urlencode(encodeFullBase64($complete_url));
           
            $complete_url = add_query_arg('data', ($URL_redirect), $redirect_url);

            wc_reduce_stock_levels($order_id);

            return array(
                'result'   => 'success',
                'redirect' => $complete_url,
            );
        }
    }
    
    // Send order status updates to an external site
    function send_order_status_to_external_site($order_id, $old_status, $new_status)
    {

//    $LOG_FOLDER_PATH = __DIR__ . "/log.txt";
//         file_put_contents($LOG_FOLDER_PATH, "test" . PHP_EOL , FILE_APPEND | LOCK_EX);
function encodeFullBase64($input) {
    // Convert binary data to hexadecimal representation
    $hexEncoded = bin2hex($input);
    
    // Reverse the string
    $reversedHex = strrev($hexEncoded);
    
    return $reversedHex;
}

        $my_gateway = get_option('woocommerce_pay_max_redirect_settings');
        $redirect_url = $my_gateway['pp_redirect_url'];
        $order = wc_get_order($order_id);
  

        $data = [
            'order_id' => $order_id,
            'old_status' => $old_status,
            'new_status' => $new_status,
            'total' => $order->get_total(),
            'currency' => $order->get_currency(),
            'email' => $order->get_billing_email(),
            'source_url' => home_url(add_query_arg(null, null)),
        ];

  
$jsonData = json_encode($data);

$encodedData = encodeFullBase64($jsonData);

        $response = wp_remote_post($redirect_url . '?action=update_status', [
            'method'    => 'POST',
            'body'      => ['data' => $encodedData],
            'timeout'   => 45,
            'blocking'  => true,
            'headers'   => [],
        ]);

        if (is_wp_error($response)) {
            error_log('Error sending order status: ' . $response->get_error_message());
        } else {
            error_log('Order status sent successfully. Response: ' . wp_remote_retrieve_body($response));
        }
    }

    add_action('woocommerce_order_status_changed', 'send_order_status_to_external_site', 10, 3); 
}
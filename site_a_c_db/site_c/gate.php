<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
require(__DIR__ . '/helper.php');

error_reporting(E_ALL);

$SITE_PP = 'https://pp.premiumdodo.com/redirect.php';

$newNotify = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'];

define('ENABLE_LOG_FILE', true); 
global $LOG_FOLDER_PATH;
$LOG_FOLDER_PATH = __DIR__ . "/logs/"; 

// setting log file 
function getWeeklyLogFileName($folder_path) {

   $currentDate = new DateTime();
   $startOfWeek = clone $currentDate;
   $startOfWeek->modify('monday this week');
   
   $endOfWeek = clone $startOfWeek;
   $endOfWeek->modify('+6 days');
   $logFileName = sprintf(
       "log_%s_%s_%s.txt", 
       $startOfWeek->format('d'), 
       $endOfWeek->format('d'),   
       $endOfWeek->format('m_Y')  
   );

   return $folder_path . $logFileName;
}

function writeLog($message) {
  global $LOG_FOLDER_PATH;
   
   if (!ENABLE_LOG_FILE) {
       return;
   }

   $logFilePath = getWeeklyLogFileName($LOG_FOLDER_PATH);

   if (!file_exists($LOG_FOLDER_PATH)) {
       mkdir($LOG_FOLDER_PATH, 0777, true);
   }

   $logMessage = "\n[" . date('Y-m-d H:i:s') . "] " . $message . PHP_EOL;
   file_put_contents($logFilePath, $logMessage, FILE_APPEND | LOCK_EX);
}

/**
 * Extract a specific parameter from a PayPal URL.
 *
 * @param string $url Url used to get parameters
 * @param string $parameter The name of the parameter to get.
 * @return string|null The value of the specified parameter, or null if not found.
 */
function get_pp_parameter($url, $parameter)
{
   $url = parse_url($url);
   parse_str($url["query"], $parameters);
   return $parameters[$parameter];
}

/**
 * Modify a specific parameter in a URL.
 *
 * @param string $url The URL in which the parameter will be modified.
 * @param string $parameter The name of the parameter to change.
 * @param string $parameterValue The new value to set for the parameter.
 * @return string The updated URL with the modified parameter.
 */
function change_url_parameter($url, $parameter, $parameterValue)
{
   $url = parse_url($url);
   parse_str($url["query"], $parameters);
   unset($parameters[$parameter]);
   $parameters[$parameter] = $parameterValue;
   return  $url["path"] . "?" . http_build_query($parameters);
}


// send post implicit to pp
function sendPostRequestToRedirect($postData, $url, $logFile)
{
   try {
      $ch = curl_init($url);
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSLVERSION, 6);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
      $response = curl_exec($ch);
      curl_close($ch);

      if ($response === false) {
         throw new Exception('CURL request failed');
      }
   } catch (Exception $e) {
      writeLog("FAIL!!! " );
   }
}


//------------------start get data from pp-----------
writeLog("======================================================================================");
try {
   
   if (isset($_GET['data'])) {
      
      $paypalUrl = urldecode(decodeFullBase64($_GET['data']));
   
      $cancelReturnUrl = get_pp_parameter($paypalUrl, 'cancel_return');
      $is_sandbox = get_pp_parameter($paypalUrl, 'is_sandbox');
      //get custom data 
      $custom_data = json_decode(get_pp_parameter($paypalUrl, 'custom'), true);
      
      $data = explode('|', $custom_data['data']);
      $order_id = $data[0];
      $store_id = $data[1];
      // change url : return , cancel , notify
      $origin_return = get_pp_parameter($paypalUrl, 'return');
      $parse_origin_return = parse_url($origin_return);
      $path_and_query = $parse_origin_return['path'] . '?' . $parse_origin_return['query'] . '&store_id=' . $store_id;
      $key_path_and_query = encodeFullBase64($path_and_query);
      $newReturn = $newNotify . '?' . 'page=thankyou&ret=' . $key_path_and_query;
      $newCancelReturn =  $newNotify . '?page=cancel&store_id=' . $store_id;
      $paypalBaseUrl = ($is_sandbox == 'yes') ? 'https://www.sandbox.paypal.com' : 'https://www.paypal.com';
      $newUrl = change_url_parameter($paypalUrl, 'return', $newReturn);
      if ($cancelReturnUrl !== null) {
         $newUrl = change_url_parameter($newUrl, 'cancel_return', $newCancelReturn);
      }
      $newUrl = change_url_parameter($newUrl, 'notify_url', $newNotify);
      $redirectUrl = $paypalBaseUrl . $newUrl;
      writeLog( "url after change send to paypal to payment: " . $redirectUrl );
      // redirect to paypal to payment

      // goi sendPostRequestToRedirect truyen data sang 

      $postData = [
         'order_id' => $order_id,
         'store_id' => $store_id,
         'raw_data' => $redirectUrl,
         'PARAM_C_TO_PP' => 3
      ];
      sendPostRequestToRedirect($postData, $SITE_PP, $logFile);
      header("Location: " . $redirectUrl, TRUE, 301);
   }
} catch (Exception $e) {
   writeLog( "Error: " . $e->getMessage() );
}


//Process postdata Forward IPN
if (! empty($_POST)  && isset($_POST['transaction_subject']) && (!in_array($_POST['txn_type'], ['adjustment', 'new_case', 'dispute']) &&  $_POST['reason_code'] != 'refund')) {
   try {
      $raw_post_data = file_get_contents('php://input');
      $raw_post_array = explode('&', $raw_post_data);

      $myPost = array();
      // Split each key-value pair
      foreach ($raw_post_array as $keyval) {
         $keyval = explode('=', $keyval);
         if (count($keyval) == 2) {

            if ($keyval[0] === 'payment_date') {
               if (substr_count($keyval[1], '+') === 1) {
                  $keyval[1] = str_replace('+', '%2B', $keyval[1]);
               }
            }
            $myPost[$keyval[0]] = urldecode($keyval[1]);
         }
      }

      $req = 'cmd=_notify-validate';
      $get_magic_quotes_exists = false;
      if (function_exists('get_magic_quotes_gpc')) {
         $get_magic_quotes_exists = true;
      }
      foreach ($myPost as $key => $value) {
         if ($get_magic_quotes_exists == true && get_magic_quotes_gpc() == 1) {
            $value = urlencode(stripslashes($value));
         } else {
            $value = urlencode($value);
         }
         $req .= "&$key=$value";
      }

      writeLog( " data send to IPN check:           " . $req );
      $custom_data = json_decode(($_POST['custom']), true);
      $is_sandbox = $custom_data['is_sandbox'];
      if ($is_sandbox == 'yes') {

         $paypal_url = "https://www.sandbox.paypal.com/cgi-bin/webscr";
      } else {

         $paypal_url = "https://www.paypal.com/cgi-bin/webscr";
      }


      // Send a request to PayPal IPN with params
      $ch = curl_init($paypal_url);
      curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
      curl_setopt($ch, CURLOPT_SSLVERSION, 6);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
      curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
      curl_setopt($ch, CURLOPT_HTTPHEADER, ['Connection: Close']);
      $res = curl_exec($ch);
      $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

      if (curl_errno($ch)) {
         $error_msg = curl_error($ch);
         writeLog( "cURL Error: " . $error_msg );
      }
      curl_close($ch);
      parse_str($req, $params);
      // Extract the 'custom' parameter and decode the JSON
      $custom_data = json_decode(($_POST['custom']), true);

      $data = explode('|', $custom_data['data']);
      $order_id = $data[0];
      $store_id = $data[1];

      $site_pp = $SITE_PP;

      $txn_type = $params['txn_type'];
      $paypal_email = $params['business'];
      $amount = $params['mc_gross'];
      $txn_id = $params['txn_id'];

      // Check if PayPal verified the IPN
      if (strcmp($res, "VERIFIED") == 0) {
         if (! empty($_POST)) {
            writeLog( "post receive from IPN after check :     " . print_r($_POST, true) );
         }
         // send to B update order complete
         writeLog( "IPN Verified: " . date("Y-m-d H:i:s") );
         $postC_to_B = http_build_query($_POST);
         $postData = [
            'status' => 'verified',
            'order_id' => $order_id,
            'store_id' => $store_id,
            'txn_type' => $txn_type,
            'txn_id' => $txn_id,
            'paypal_email' => $paypal_email,
            'postC_to_B' => $postC_to_B,
            'amount' => $amount
         ];

         $url = $site_pp;

         sendPostRequestToRedirect($postData, $url, $logFile);
      } else if (strcmp($res, "INVALID") == 0) {
         writeLog( "IPN Invalid: " . date("Y-m-d H:i:s") );
      }
   } catch (Exception $e) {
      writeLog( "Error" . json_encode($e->getMessage()) );
   }
}


// Update status to on hold when dispute is requested
if (isset($_POST['txn_type']) && in_array($_POST['txn_type'], ['adjustment', 'new_case', 'dispute'])) {

   try {
      writeLog( "post_dispute_from_IPN:            " . print_r($_POST, true) );
      // Extract the 'custom' parameter and decode the JSON
      $custom_data = json_decode(($_POST['custom']), true);

      $data = explode('|', $custom_data['data']);
      $order_id = $data[0];
      $store_id = $data[1];
      
      $post_dispute = http_build_query($_POST);
      writeLog( "order id: " .  $order_id . "| store id: " .  $store_id );
      $url = $SITE_PP;
      $postData = [
         'txn_type' => $_POST['txn_type'],
         'order_id' => $order_id,
         'store_id' => $store_id,
         'raw_data' => $post_dispute
      ];
      sendPostRequestToRedirect($postData, $url, $logFile);
   } catch (Exception $e) {
      writeLog("Error" . json_encode($e->getMessage()));
   }
}

// Update status to refund
if (isset($_POST['reason_code']) && $_POST['reason_code'] == 'refund') {
   $reason_code = $_POST['reason_code'];
   try {
      writeLog( "post_refund_from_IPN: " . print_r($_POST, true) );
      $custom_data = json_decode($_POST['custom'], true);
         $data = explode('|', $custom_data['data']);
         $order_id = $data[0];
         $store_id = $data[1];
         $post_refund = http_build_query($_POST);
         writeLog( "refund for " . "order_id: " . $order_id . "| store_id: " . $store_id );

         $url = $SITE_PP;

         $postData = [
            'reason_code' => $reason_code,
            'order_id' => $order_id,
            'store_id' => $store_id,
            'raw_data' => $post_refund
         ];

         sendPostRequestToRedirect($postData, $url, $logFile);
     
   } catch (Exception $e) {

      writeLog("Error: " . $e->getMessage() );
   }
}


// redirect to pp to process redirect : cancel or thankyou page after click cancel or return button
if (isset($_GET['page'])) {
   $current_url = $_SERVER['REQUEST_URI'];

   $current_host = $_SERVER['HTTP_HOST'];

   $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';

   $current_full_url = $scheme . '://' . $current_host . $current_url;

   $updated_url = str_replace($scheme . '://' . $current_host, $SITE_PP, $current_full_url);
   header('Location: ' .  $updated_url);
}

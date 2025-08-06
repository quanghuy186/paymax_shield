<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('config/DB.php');
include('config/config.php');
include('helper.php');

$current_site = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'];
const PARAM_A_TO_B = 1;
const PARAM_B_TO_C = 2;
const PARAM_C_TO_PP = 3;
const PARAM_C_TO_B = 4;
const PARAM_ON_HOLD = 5;
const PARAM_REFUND = 6;
// const PARAM_SITE_1_UPDATE_STATUS = 7;


define('ENABLE_LOG_FILE', true);
global $LOG_FOLDER_PATH;
$LOG_FOLDER_PATH = __DIR__ . "/logs/";


$db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);
global $conn;
$conn = $db->connect();

// setting log file 
function getWeeklyLogFileName($folder_path)
{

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

function writeLog($message)
{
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

// Send to Telegram by Telegram API 
function sendTelegramMessage($message, $conn)
{
	$sql = "SELECT api_token, chat_id, is_active FROM telegram_settings";
	$stmt = $conn->prepare($sql);
	$stmt->execute();

	while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
		$apiToken = $result['api_token'];
		$chatId = $result['chat_id'];
		$isActive = $result['is_active'];
		if ($isActive == 1) {
			$url = "https://api.telegram.org/bot" . $apiToken . "/sendMessage?chat_id=" . $chatId . "&text=" . urlencode($message) . "&parse_mode=Markdown&disable_web_page_preview=true";
			file_get_contents($url);
		}
	}
}


/**
 * Update the status of an order using a REST API and log the process.
 *
 * @param string $status The new order status to be updated 
 * @param string $update_url The API endpoint URL where the order status will be updated.
 * @param string $consumer_key The API consumer key for authentication.
 * @param string $consumer_secret The API consumer secret for authentication.
 * @param string $logFile The path to the file where logs will be written.
 * @return void
 */
function HandleUpdateOrderStatus($status, $update_url, $consumer_key, $consumer_secret)
{
	$data = array(
		'status' => $status
	);
	$ch = curl_init($update_url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
	curl_setopt($ch, CURLOPT_HTTPHEADER, [
		'Content-Type: application/json',
		'Authorization: Basic ' . base64_encode($consumer_key . ':' . $consumer_secret)
	]);
	writeLog("data status :  " . $status);
	writeLog("STATUS:  " . $status);
	writeLog('URL UPDATE:  ' .  $update_url);

	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

	$response = curl_exec($ch);
	$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

	if (curl_errno($ch)) {
		$error_msg = curl_error($ch);
	}

	if ($http_code == 200) {
		writeLog("Order status updated successfully: " . $status . " " . date("Y-m-d H:i:s"));
	} else {
		writeLog("Failed to update order status: " . $status . "    " . $response);
	}
	curl_close($ch);
}

function insertTransactionLogDetail($conn, $store_id, $raw_data, $site_way, $order_id)
{
	$stmt = $conn->prepare("
        INSERT INTO transaction_log_detail (
            store_id, raw_data, site_way, order_id
        ) VALUES (
            :store_id, :rawdata, :siteway, :order_id
        )
    ");
	$params = [
		':store_id' => $store_id,
		':rawdata' => $raw_data ?? '',
		':siteway' => $site_way,
		':order_id' => $order_id ?? 0
	];
	$stmt->execute($params);
}


function updatePaymentLogStatus($conn, $new_status, $order_id, $store_id)
{
	$updateStmt = $conn->prepare("
        UPDATE payment_log 
        SET status = :new_status 
        WHERE order_id = :order_id AND store_id = :store_id
    ");

	$updateParams = [
		':new_status' => $new_status,
		':order_id' => $order_id,
		':store_id' => $store_id
	];

	$updateStmt->execute($updateParams);
}



/**
 * Extract a specific parameter from a PayPal URL.
 *
 * @param string $url Url used to get parameters
 * @param string $parameter The name of the parameter to get.
 * @return string The value of the specified parameter, or null if not found.
 */
function get_pp_parameter($url, $parameter)
{
	$url = parse_url($url);
	parse_str($url["query"], $parameters);
	return $parameters[$parameter];
}

//Execute a query to retrieve general settings from the database.
try {
	$sql = "SELECT * FROM `general_settings`";
	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$result = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {

	writeLog("Error executing query: " . $e->getMessage() . "    " . date("Y-m-d H:i:s"));
}
// If there is a valid result, extract the 'hide_cancel_url' value
if ($result) {
	$hide_cancel_url = $result['hide_cancel_url'];
}


// Get data from GET (site A)
if (isset($_GET['data'])) {
	writeLog("==================================================================================================================  ");

	$data = urldecode(decodeFullBase64(($_GET['data'])));

	writeLog("Data from A :          " . json_encode($data));
	$parsed_url = parse_url($data);
	$query_str = parse_url($data, PHP_URL_QUERY);
	parse_str($query_str, $query_params);

	// Extract IP address, order ID, secretKey, and amount,...
	$custom_data = json_decode($query_params['custom'], true);
	$order_id = (int) $custom_data['data'] ?? 0;

	$ip_address = $query_params['ip_address'];

	$amount = (int) $query_params['amount'];
	$secret_Key_db = $query_params['secretKey'];
	//Get total item
	$total_quantity = 0;
	foreach ($query_params as $key => $value) {

		if (strpos($key, 'quantity_') === 0) {
			$total_quantity += (int)$value;
		}
	}
	$currentDateTime = date('c');
	$name = $query_params['first_name'] . ' ' . $query_params['last_name'];
	$email = $query_params['email'];
	$payment_method = "PayMax";
	$region = 'N/A';
	$country = 'N/A';
	//get country/region from api IP
	$url_ip = "https://ipinfo.io/{$ip_address}/json";
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url_ip);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	$response = curl_exec($ch);

	if (curl_errno($ch)) {
		echo 'Error:' . curl_error($ch);
	} else {
		$data_ip = json_decode($response, true);
		$region = isset($data_ip['region']) ? $data_ip['region'] : 'N/A';
		$country = isset($data_ip['country']) ? $data_ip['country'] : 'N/A';
	}
	curl_close($ch);
	//end get country/region from api 

	writeLog("Checking secret key: " . $secret_Key_db);

	// Check the secret key from query parameters against the database
	try {

		$sql = "SELECT * FROM `stores` WHERE secret_key = :secret_key";
		$stmt = $conn->prepare($sql);
		$stmt->bindParam(':secret_key', $secret_Key_db);

		$stmt->execute();

		$result = $stmt->fetch(PDO::FETCH_ASSOC);

		if ($result) {
			writeLog("Secret key found: " . $result['secret_key']);
		} else {
			writeLog("No result found for secret_key: $secret_Key_db");
		}
	} catch (PDOException $e) {

		writeLog("Error in query: " . $e->getMessage());
	}


	if (!$result) {

		writeLog("No matching store found for secret key: " . $secret_Key_db);


		writeLog("Redirecting to: " . $_SERVER['HTTP_REFERER']);

		header("Location: " . $_SERVER['HTTP_REFERER']);
	} else {
		$origin_store_url = $result['domain_name'];

		// change mesage send tele
		$host = parse_url($origin_store_url, PHP_URL_HOST);

		$parts = explode('.', $host);
		$site_alias_url = isset($parts[1]) ? implode('.', array_slice($parts, 0, -1)) : $parts[0];
		$site_alias = !empty($result['alias_name']) ? $result['alias_name'] : $site_alias_url;
		//send message to telegram infor : oder 
		$message = "*New Order {$site_alias}*\n\n";
		$message .= "Order number: " . "*{$order_id}*" . "\n";
		$message .= "Status: " . "Pending payment" . "\n";
		$message .= "Date: " . $currentDateTime . "\n";
		$message .= "Name: " . $name . "\n";
		$message .= "Email: " . $email . "\n";
		$message .= "IP: https://www.ip2location.com/" . $ip_address . "\n";
		$message .= "Total price: " . $amount . "$" . "\n";
		$message .= "Total Item: " . $total_quantity . " item" . "\n";
		$message .= "Payment method: " . $payment_method . "\n";
		$message .= "Region, Country: " . $region.", ".$country . "\n\n";


		try {
			$query = "SELECT use_telegram FROM general_settings";
			$stmt = $conn->prepare($query);
			$stmt->execute();

			$result_tele = $stmt->fetch(PDO::FETCH_ASSOC);

			if ($result_tele && $result_tele['use_telegram'] == 1) {
				sendTelegramMessage($message, $conn);
			}
		} catch (PDOException $e) {
			writeLog("Error on telegram: " . $e->getMessage());
		}
		global $store_id;
		$store_id = $result['id'];

		// Get a list of emails that satisfy the condition that have not exceeded the limit 
		$sql = "SELECT DISTINCT(pa.id) as 'id', pa.paypal_email as 'email'
		FROM paypal_accounts AS pa
		LEFT JOIN balance_changes AS bc ON bc.paypal_account_id = pa.id 
		JOIN accounts_ruler AS ar ON ar.paypal_account_id = pa.id
		WHERE 
		pa.is_active = 1 AND  ar.store_id = $store_id 
		AND (
			-- If the email has no transaction, its total amount will be set to 0 (null -> 0)
			(SELECT COALESCE(SUM(bc1.amount), 0)
			 FROM balance_changes AS bc1 
			 WHERE bc1.paypal_account_id = pa.id AND DATE(bc1.date) = CURDATE()) + $amount
			< pa.max_amount_receive_per_day
		);";

		$stmt = $conn->prepare($sql);
		$stmt->execute();
		$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
		$countEmail = count($results);
		// If all emails exceed the limit, get the live and active emails of the store.
		if ($countEmail == 0) {
			try {
				$sql = "SELECT pa.id as 'id', pa.paypal_email as 'email'
				FROM paypal_accounts AS pa 
				JOIN accounts_ruler AS ar ON ar.paypal_account_id = pa.id
				WHERE pa.is_active = 1  AND ar.store_id = $store_id
				";
				$stmt = $conn->prepare($sql);
				$stmt->execute();
				$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
				$countEmail = count($results);
			} catch (PDOException $e) {
				writeLog("Error executing query: " . $e->getMessage() . "    " . date("Y-m-d H:i:s"));
			}
		}
		if ($countEmail == 1) {
			$new_paypal_email = $results[0]['email'];
			$paypal_ID = $results[0]['id'];
		} else if ($countEmail > 1) {
			$index = $order_id % $countEmail;
			$new_paypal_email = $results[$index]['email'];
			$paypal_ID = $results[$index]['id'];
		}


		//Get domain C from db
		try {
			$sql = "SELECT sr.*, srd.* FROM site_ruler sr JOIN stores_redirect srd ON sr.store_redirect_id = srd.id WHERE sr.store_id  = :store_id ";
			$stmt = $conn->prepare($sql);
			$stmt->bindParam(':store_id', $store_id);
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
			$total_sites = count($result);
			if ($total_sites > 0) {
				$site_offset = $order_id % $total_sites;
				$selected_site = $result[$site_offset];
				$new_store_url = $selected_site['domain_name'];
				$new_store_id = $selected_site['id'];
				writeLog("Url to site C: " . $new_store_url);
			} else {
				writeLog("No results  for site : $store_id");
			}
		} catch (PDOException $e) {
			writeLog("Error in query: " . $e->getMessage());
		}

		$redirect_param = "{$order_id} | {$origin_store_url} | $new_store_url";
		// Log data A to B in the table log_Details
		insertTransactionLogDetail($conn, $store_id, $data, PARAM_A_TO_B, $order_id);
		//end log data A to B in the table log_Details

		//save to db payment_log
		try {
			$stmt = $conn->prepare("INSERT INTO payment_log (
				store_id, 
				store_redirect_id, 
				paypal_accout_id, 
				total_amount, 
				customer_email, 
				total_item, 
				order_id, 
				status,
				ip_address,
				redirect_param
			) VALUES (
				:store_id, 
				:store_redirect_id, 
				:paypal_accout_id, 
				:total_amount, 
				:customer_email, 
				:total_item, 
				:order_id, 
				:status,
				:ip_address,
				:redirect_param
			)
		");

			$params = [
				':store_id' => $store_id,
				':store_redirect_id' => $new_store_id,
				':paypal_accout_id' => $paypal_ID,
				':total_amount' => $query_params['amount'],
				':customer_email' => $query_params['email'],
				':total_item' => $total_quantity,
				':order_id' => $query_params['order_id'],
				':status' => 3,
				':ip_address' => $ip_address,
				':redirect_param' => $redirect_param,
			];
			$stmt->execute($params);
		} catch (PDOException $e) {
			writeLog("Error in query: " . $e->getMessage());
		}
		$check_email_back = $query_params['business'];
		$query_params['check_email_back'] = $check_email_back;
		$query_params['business'] = $new_paypal_email;

		if ($hide_cancel_url == 1) {
			unset($query_params['cancel_return']);
		}
		unset($query_params['secretKey']);
		unset($query_params['ip_address']);

		// add store_id to custom
		$is_sandbox = $query_params['is_sandbox'];

		$custom_data['data'] = $custom_data['data'] . '|' . $store_id;
		$custom_data['is_sandbox'] = $is_sandbox;
		$query_params['custom'] = json_encode($custom_data);
		$new_query = http_build_query($query_params);

		$new_url = $parsed_url['scheme'] . '://' . $parsed_url['host'] . $parsed_url['path'] . '?' . $new_query;

		writeLog("URL from B to C          " . json_encode($new_url));
		parse_str($parsed_url['query'], $params);

		// Log data B to C in the table log_Details
		try {
			$stmt2 = $conn->prepare(" INSERT INTO transaction_log_detail (
			store_id, raw_data, site_way, order_id, date_time
			) VALUES (
				:store_id, :rawdata , :siteway, :order_id, CURRENT_TIMESTAMP + INTERVAL 1 SECOND
			)
		   ");
			$params2 = [
				':store_id' => $store_id,
				':rawdata' => $new_url ?? '',
				':siteway' => PARAM_B_TO_C,
				':order_id' => $query_params['order_id'] ?? 0
			];
			$stmt2->execute($params2);
		} catch (PDOException $e) {
			writeLog("Error executing insert query: " . $e->getMessage() . " for store_id: $store_id, order_id: " . ($query_params['order_id'] ?? 'N/A') . "    " . date("Y-m-d H:i:s"));
		}
		$new_data_send =  $new_store_url . '?data=' . urlencode(encodeFullBase64($new_url));
		header("Location: " . $new_data_send, TRUE, 301);
	}
}
// Check site A send request change status 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data']) && isset($_GET['action']) && $_GET['action'] === 'update_status') {

	$encodedData = $_POST['data'];
   
  
    $decodedJson = decodeFullBase64($encodedData);
    
  
    $data = json_decode($decodedJson, true);
	
	$order_id = $data['order_id'];
	$old_status = $data['old_status'];
	$new_status = $data['new_status'];
	$total = $data['total'];
	$currency = $data['currency'];
	$email = $data['email'];
	$source_url = $data['source_url'];

	$parsed_url = parse_url($source_url);

	if (isset($parsed_url['scheme']) && isset($parsed_url['host'])) {
		$domain = $parsed_url['scheme'] . '://' . $parsed_url['host'];

		$sql = "SELECT * FROM stores WHERE domain_name = :domain_name";
		$stmt = $conn->prepare($sql);
		$stmt->bindParam(':domain_name', $domain, PDO::PARAM_STR);
		$stmt->execute();

		$result = $stmt->fetch(PDO::FETCH_ASSOC);
		$store_id = $result['id'];
		$alias_name = $result['alias_name'];
		$host = parse_url($result['domain_name'], PHP_URL_HOST);
		$parts = explode('.', $host);
		$site_alias_url = isset($parts[1]) ? implode('.', array_slice($parts, 0, -1)) : $parts[0];
	}

	update_order_status_on_site_b($order_id, $new_status, $old_status, $store_id, $alias_name, $site_alias_url);

	echo json_encode(['status' => 'success']);
} else {

	echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}

function update_order_status_on_site_b($order_id, $new_status, $old_status, $store_id, $alias_name, $site_alias_url)
{
	global $conn;
	writeLog("STARTING UPDATE ORDER STATUS FROM SITE A REQUEST: order_id = $order_id, new_status=$new_status, old_status=$old_status, store_id = $store_id");
	//message send telegram notification

	$site_alias = !empty($alias_name) ? $alias_name : $site_alias_url;

	$message = "{$site_alias}  Order: " . "*{$order_id}*" . " Status Change\n";
	$message .= "From: " . $old_status . "\n";
	$message .= "To: " . $new_status . "\n";
	// add 
	$status_map = [
		'canceled' => 5,
		'refunded' => 4,
		'pending' => 3,
		'on-hold' => 2,
		'completed' => 1,
		'processing' => 6,
	];

	if (array_key_exists($new_status, $status_map)) {
		$new_status_value = $status_map[$new_status];
	} else {
		$new_status_value = 5;
	}

	writeLog("Mapped new_status_value: $new_status_value");

	try {
		updatePaymentLogStatus($conn, $new_status_value, $order_id, $store_id);
		writeLog("Order status updated successfully for order_id = $order_id");


		//check on telegram 
		try {
			$query = "SELECT use_telegram FROM general_settings";
			$stmt = $conn->prepare($query);
			$stmt->execute();

			$result = $stmt->fetch(PDO::FETCH_ASSOC);

			if ($result && $result['use_telegram'] == 1) {
				sendTelegramMessage($message, $conn);
			}
			writeLog("END UPDATE ORDER STATUS FROM SITE A REQUEST");
		} catch (PDOException $e) {
			writeLog("Error on telegram: " . $e->getMessage());
		}
	} catch (PDOException $e) {

		writeLog("Error updating order status: " . $e->getMessage());
	}
}
// redirect to thankyou page
if (isset($_GET['ret'])) {
	$ret = decodeFullBase64($_GET['ret']);
	$parsed_url = parse_url($ret);
	parse_str($parsed_url['query'], $query_params);
	$store_id = $query_params['store_id'];
	$sql = "SELECT * FROM stores WHERE id = :store_id";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
	$stmt->execute();

	$result = $stmt->fetch(PDO::FETCH_ASSOC);
	$origin_store_url = $result['domain_name'];

	$return_url = $origin_store_url . $ret;


	if (filter_var($return_url, FILTER_VALIDATE_URL)) {
		header('Location: ' . $return_url);
		exit;
	} else
		header('Location: ' . $origin_store_url . '/thank-you');
}

if (isset($_GET['page']) && $_GET['page'] == 'cancel') {
	$store_id = intval($_GET['store_id']);
	$sql = "SELECT * FROM stores WHERE id = :store_id";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
	$stmt->execute();

	$result = $stmt->fetch(PDO::FETCH_ASSOC);
	$origin_store_url = $result['domain_name'];
	$return_url = $origin_store_url;


	if (filter_var($return_url, FILTER_VALIDATE_URL)) {
		header('Location: ' . $return_url);
		exit;
	}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['PARAM_C_TO_PP']) &&  $_POST['PARAM_C_TO_PP'] == 3) {
	writeLog("START WRITE LOG C URL TO PP   ");

	$order_id = $_POST['order_id'];
	$store_id = $_POST['store_id'];
	$raw_data = $_POST['raw_data'];


	// insert data from C to PP
	$stmt2 = $conn->prepare("INSERT INTO transaction_log_detail (
		store_id, raw_data, site_way, order_id, date_time
	   ) VALUES (
			:store_id, :rawdata , :siteway, :order_id, CURRENT_TIMESTAMP + INTERVAL 2 SECOND
	   )
   ");
	$params2 = [
		':store_id' => $store_id,
		':rawdata' => $raw_data ?? '',
		':siteway' => PARAM_C_TO_PP,
		':order_id' => $order_id ?? 0
	];
	$stmt2->execute($params2);
	writeLog("END WRITE LOG C URL TO PP   ");
}

// Update order completed
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status']) && $_POST['status'] === 'verified' && isset($_POST['txn_type']) &&  !in_array($_POST['txn_type'], ['adjustment', 'new_case', 'dispute'])) {

	writeLog(" START UPDATE COMPLETED");

	$order_id = $_POST['order_id'];
	$store_id = $_POST['store_id'];
	$amount = (int) $_POST['amount'];
	$paypal_email = $_POST['paypal_email'];
	$txn_id = $_POST['txn_id'];

	$paymentStoreStmt = $conn->prepare("
    SELECT pl.order_id, s.*
    FROM payment_log pl
    JOIN stores s ON pl.store_id = s.id
    WHERE pl.order_id = :order_id AND pl.store_id = :store_id
	");
	$paymentStoreParams = [
		':order_id' => $order_id,
		':store_id' => $store_id
	];
	$paymentStoreStmt->execute($paymentStoreParams);
	$result = $paymentStoreStmt->fetch(PDO::FETCH_ASSOC);
	$update_url = $result['domain_name'] . '/wp-json/wc/v3/orders/' . $result['order_id'];
	$consumer_key = $result['consumer_key'];
	$consumer_secret = $result['consumer_secret'];

	// Get list paypal account 
	$stmtPaypalAccount = $conn->prepare("SELECT paypal_email FROM `paypal_accounts`");
	$stmtPaypalAccount->execute();
	$payPalEmails = $stmtPaypalAccount->fetchAll(PDO::FETCH_ASSOC);

	// If business email is not in paypal_accounts, change status to on hold
	$paypalEmailsList = array_column($payPalEmails, 'paypal_email');
	if (!in_array($paypal_email, $paypalEmailsList)) {
		// Update order status to on hold
		HandleUpdateOrderStatus('on-hold', $update_url, $consumer_key, $consumer_secret);

		updatePaymentLogStatus($conn, 2, $order_id, $store_id);
	} else {
		$query = "SELECT is_physical FROM stores WHERE id = :store_id";
		$stmt = $conn->prepare($query);
		$stmt->execute(['store_id' => $store_id]);
		$store = $stmt->fetch(PDO::FETCH_ASSOC);
		$status = ($store['is_physical'] == 1) ? 'processing' : 'completed';

		// $status = "completed";
		// Update order status to complete
		insertTransactionLogDetail($conn, $store_id, $_POST['postC_to_B'], PARAM_C_TO_B, $order_id);
		HandleUpdateOrderStatus($status, $update_url, $consumer_key, $consumer_secret);

		// Update transaction ID with Woocommerce REST API
		$data = [
			'meta_data' => [
				[
					'key' => '_transaction_id',
					'value' => $txn_id
				]
			]
		];
		$ch = curl_init($update_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Authorization: Basic ' . base64_encode($consumer_key . ':' . $consumer_secret)
		]);
		$response = curl_exec($ch);
		if (curl_errno($ch)) {
			echo 'cURL Error: ' . curl_error($ch);
		} else {
			echo 'Response: ' . $response;
		}
		curl_close($ch);

		$updateStmt = $conn->prepare("UPDATE payment_log SET status = :new_status, transaction_id = :transaction_id WHERE order_id = :order_id and store_id = :store_id");

		if ($status == 'completed') {
			$updateParams = [
				':new_status' => 1,
				':order_id' => $order_id,
				':store_id' => $store_id,
				':transaction_id' => $txn_id
			];
		} else {
			$updateParams = [
				':new_status' => 6,
				':order_id' => $order_id,
				':store_id' => $store_id,
				':transaction_id' => $txn_id
			];
		}


		$updateStmt->execute($updateParams);
		$query = "SELECT id FROM paypal_accounts WHERE paypal_email = :paypal_email LIMIT 1";
		$stmt = $conn->prepare($query);
		$stmt->bindParam(':paypal_email', $paypal_email);
		$stmt->execute();
		$paypal_account_id = $stmt->fetchColumn();
		try {
			$queryBalance = "INSERT INTO balance_changes( paypal_account_id, amount) VALUES (:paypal_account_id,:amount)";
			$stmtBalance = $conn->prepare($queryBalance);
			$stmtBalance->bindParam(':paypal_account_id', $paypal_account_id);
			$stmtBalance->bindParam(':amount', $amount);
			$stmtBalance->execute();
		} catch (PDOException $e) {

			writeLog("Error in query: " . $e->getMessage());
		}
	}
	//insert C to B transaction table

	writeLog(" END UPDATE COMPLETED");
}

// Process dispute and update order to on-hold
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txn_type']) &&  in_array($_POST['txn_type'], ['adjustment', 'new_case', 'dispute'])) {
	writeLog("START UPDATE ON HOLD   ");

	$order_id = $_POST['order_id'];
	$store_id = $_POST['store_id'];
	$raw_data = $_POST['raw_data'];
	$paymentStoreStmt = $conn->prepare("
    SELECT pl.order_id, s.*
    FROM payment_log pl
    JOIN stores s ON pl.store_id = s.id
    WHERE pl.order_id = :order_id AND pl.store_id = :store_id
	");
	$paymentStoreParams = [
		':order_id' => $order_id,
		':store_id' => $store_id
	];
	$paymentStoreStmt->execute($paymentStoreParams);
	$result = $paymentStoreStmt->fetch(PDO::FETCH_ASSOC);

	$update_url = $result['domain_name'] . '/wp-json/wc/v3/orders/' . $result['order_id'];
	$status = "on-hold";
	$consumer_key = $result['consumer_key'];
	$consumer_secret = $result['consumer_secret'];
	// // Update order status to on hold
	HandleUpdateOrderStatus($status, $update_url, $consumer_key, $consumer_secret);
	//  Update the payment log status for a specific order and store.
	updatePaymentLogStatus($conn, 2, $order_id, $store_id);
	// insert data after update on hold
	insertTransactionLogDetail($conn, $store_id, $raw_data, PARAM_ON_HOLD, $order_id);
	writeLog("END UPDATE ON HOLD   ");
}

// Process refund and update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reason_code']) &&  $_POST['reason_code'] == 'refund') {

	writeLog("START UPDATE REFUND   ");

	$order_id = $_POST['order_id'];
	$store_id = $_POST['store_id'];
	$raw_data = $_POST['raw_data'];
	$paymentStoreStmt = $conn->prepare("
    SELECT pl.order_id, s.*
    FROM payment_log pl
    JOIN stores s ON pl.store_id = s.id
    WHERE pl.order_id = :order_id AND pl.store_id = :store_id
	");
	$paymentStoreParams = [
		':order_id' => $order_id,
		':store_id' => $store_id
	];
	$paymentStoreStmt->execute($paymentStoreParams);
	$result = $paymentStoreStmt->fetch(PDO::FETCH_ASSOC);

	$update_url = $result['domain_name'] . '/wp-json/wc/v3/orders/' . $result['order_id'];
	$status = "refunded";
	$consumer_key = $result['consumer_key'];
	$consumer_secret = $result['consumer_secret'];
	// Update order status to refund
	HandleUpdateOrderStatus($status, $update_url, $consumer_key, $consumer_secret);
	//  Update the payment log status for a specific order and store.
	updatePaymentLogStatus($conn, 4, $order_id, $store_id);
	// insert data after update refund
	insertTransactionLogDetail($conn, $store_id, $raw_data, PARAM_REFUND, $order_id);
	writeLog("END UPDATE REFUND   ");
}

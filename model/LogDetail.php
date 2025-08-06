<?php
class LogDetail
{
    public $conn;
    public function __construct()
    {
        $db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);

        $this->conn = $db->connect();
        if (!$this->conn) {
            throw new Exception("Failed to connect to the database.");
        }
    }

    public function all($offset = 0, $records_per_page = 20)
    {
        $sql = "SELECT tld.*, sr.domain_name AS store_redirect_name, s.domain_name AS store_name 
        FROM `transaction_log_detail` AS tld
        JOIN stores AS s ON tld.store_id = s.id
        JOIN payment_log AS pl ON tld.store_id = pl.store_id AND tld.order_id = pl.order_id
        JOIN stores_redirect AS sr ON sr.id = pl.store_redirect_id
        WHERE pl.status = 1 ORDER BY date_time DESC LIMIT :offset, :records_per_page ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':records_per_page', $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function store()
    {
        $sql = "SELECT * FROM stores";
        $stm = $this->conn->prepare($sql);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }


    public function search($store_id, $order_id, $offset, $status, $records_per_page = 20)
    {
        $sql = "SELECT tld.*, sr.domain_name AS store_redirect_name, s.domain_name AS store_name 
        FROM transaction_log_detail AS tld
        JOIN stores AS s ON tld.store_id = s.id
        JOIN payment_log AS pl ON tld.store_id = pl.store_id AND tld.order_id = pl.order_id
        JOIN stores_redirect AS sr ON sr.id = pl.store_redirect_id";

        $params = [];
        $conditions = [];
        if ($store_id !== null) {
            $conditions[] = "tld.store_id = :store_id";
            $params[':store_id'] = $store_id;
        }
        if ($order_id !== null) {
            $conditions[] = "tld.order_id = :order_id";
            $params[':order_id'] = $order_id;
        }
        $conditions[] = "pl.status = :status";
        $params[':status'] = $status;
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= ' ORDER BY date_time DESC LIMIT :offset, :records_per_page';
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $param => &$value) {
            $stmt->bindParam($param, $value, PDO::PARAM_INT);
        }
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':records_per_page', $records_per_page, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_count_by_query($store_id, $order_id, $status)
    {
        $sql = "SELECT COUNT(*) AS total
        FROM `transaction_log_detail` AS tld
        JOIN stores AS s ON tld.store_id = s.id
        JOIN payment_log AS pl ON tld.store_id = pl.store_id AND tld.order_id = pl.order_id
        JOIN stores_redirect AS sr ON sr.id = pl.store_redirect_id";

        $params = [];
        $conditions = [];
        if ($store_id !== null) {
            $conditions[] = "tld.store_id = :store_id";
            $params[':store_id'] = $store_id;
        }
        if ($order_id !== null) {
            $conditions[] = "tld.order_id = :order_id";
            $params[':order_id'] = $order_id;
        }
        $conditions[] = "pl.status = :status";
        $params[':status'] = $status;
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $param => &$value) {
            $stmt->bindParam($param, $value);
        }
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function updateOrderStatus($order_id,$store_id, $status, $old_status)
    {
        $sql = " UPDATE payment_log 
        SET status = :status 
        WHERE order_id = :order_id AND store_id = :store_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_INT);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
        $stmt->execute();

    
        $status = (int) $status; 

switch($status) {
    case 1:
        $status_text = "completed";
        break;
    case 2:
        $status_text = "on-hold";
        break;
    case 3:
        $status_text = "pending";
        break;
    case 4:
        $status_text = "refunded";
        break;
    case 5:
        $status_text = "cancelled";
        break;
    case 6:
        $status_text = "processing";
        break;
    default:
        $status_text = "Unknown"; 
}


  $old_status = (int) $old_status;

switch($old_status) {
    case 1:
        $old_status_text = "completed";
        break;
    case 2:
        $old_status_text = "on-hold";
        break;
    case 3:
        $old_status_text = "pending";
        break;
    case 4:
        $old_status_text = "refunded";
        break;
    case 5:
        $old_status_text = "cancelled";
        break;
    case 6:
        $old_status_text = "processing";
        break;
    default:
        $old_status_text = "Unknown"; 
        break;
}


        $paymentStoreStmt =$this->conn->prepare("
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
        // die($update_url.' 11 ' . $consumer_key . ' ' . $consumer_secret);

        $data = array(
            'status' => $status_text
        );
        $ch = curl_init($update_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($consumer_key . ':' . $consumer_secret)
        ]);
    
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
        $response = curl_exec($ch);
        
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
        }
        curl_close($ch);

        $stmt = $this->conn->prepare("
        INSERT INTO transaction_log_detail (
            store_id, raw_data, site_way, order_id
        ) VALUES (
            :store_id, :rawdata, :siteway, :order_id
        )
    ");
    $params = [
        ':store_id' => $store_id,
        ':rawdata' => "manual update status from site pp : {$old_status_text} -> {$status_text}" ?? '',
        ':siteway' => 7,
        ':order_id' => $order_id ?? 0
    ];
    $stmt->execute($params);
    
 
    }

   


}
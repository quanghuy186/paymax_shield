<?php
class LogPayment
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

    public function all()
    {
        try {
            $stm = $this->conn->query('SELECT * FROM stores');
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        };
    }

    public function getAllRedirect()
    {
        try {
            $stm = $this->conn->query('SELECT * FROM stores_redirect');
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        };
    }

    public function search_log($store_id, $store_redirect_id, $from_date, $to_date, $search_status, $search_order_id, $search_transaction_id, $search_customer_email, $search_paypal_account, $offset = 0, $records_per_page = 20)
    {
        try {
            $query = "SELECT s1.domain_name AS store_domain_name, 
                         s2.domain_name AS store_redirect_domain_name, 
                         pa.paypal_email AS paypal_email, 
                         p.* 
                  FROM payment_log p 
                  LEFT JOIN stores s1 ON p.store_id = s1.id 
                  LEFT JOIN stores_redirect s2 ON p.store_redirect_id = s2.id 
                  LEFT JOIN paypal_accounts pa ON p.paypal_accout_id = pa.id 
                  WHERE 1=1";

            $conditions = [];
            $params = [];

            if (!empty($store_id)) {
                $conditions[] = "p.store_id = :store_id";
                $params[':store_id'] = $store_id;
            }
            if (!empty($store_redirect_id)) {
                $conditions[] = "p.store_redirect_id = :store_redirect_id";
                $params[':store_redirect_id'] = $store_redirect_id;
            }
            if (!empty($from_date)) {
                $conditions[] = "p.timestamp >= :from_date";
                $params[':from_date'] = $from_date;
            }
            if (!empty($to_date)) {
                $conditions[] = "p.timestamp <= :to_date";
                $params[':to_date'] = $to_date;
            }
            if (!empty($search_status)) {
                $conditions[] = "p.status = :search_status";
                $params[':search_status'] = $search_status;
            }
            if (!empty($search_order_id)) {
                $conditions[] = "p.order_id = :search_order_id";
                $params[':search_order_id'] = $search_order_id;
            }
            if (!empty($search_transaction_id)) {
                $conditions[] = "p.transaction_id = :search_transaction_id";
                $params[':search_transaction_id'] = $search_transaction_id;
            }
            if (!empty($search_customer_email)) {
                $conditions[] = "p.customer_email LIKE :search_customer_email";
                $params[':search_customer_email'] = '%' . $search_customer_email . '%';
            }
            if (!empty($search_paypal_account)) {
                $conditions[] = "pa.paypal_email LIKE :search_paypal_account";
                $params[':search_paypal_account'] = '%' . $search_paypal_account . '%';
            }

            if (!empty($conditions)) {
                $query .= ' AND ' . implode(' AND ', $conditions);
            }

            $query .= ' ORDER BY p.timestamp DESC';
            $query .= ' LIMIT :offset, :records_per_page';

            $stmt = $this->conn->prepare($query);

            foreach ($params as $key => &$value) {
                $stmt->bindParam($key, $value);
            }

            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->bindParam(':records_per_page', $records_per_page, PDO::PARAM_INT);

            $stmt->execute();

            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // if (empty($results)) {
            //     error_log("No results found for customer_email: $search_customer_email and paypal_account: $search_paypal_account");
            // }

            return $results;
        } catch (Exception $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    public function count_search_log($store_id, $store_redirect_id, $from_date, $to_date, $search_status, $search_order_id, $search_transaction_id, $search_customer_email, $search_paypal_account)
    {
        $query = "SELECT COUNT(*) as total FROM payment_log p 
              LEFT JOIN stores s1 ON p.store_id = s1.id 
              LEFT JOIN stores_redirect s2 ON p.store_redirect_id = s2.id 
              LEFT JOIN paypal_accounts pa ON p.paypal_accout_id = pa.id 
              WHERE 1=1";

        $conditions = [];
        $params = [];

        if (!empty($store_id)) {
            $conditions[] = "p.store_id = :store_id";
            $params[':store_id'] = $store_id;
        }
        if (!empty($store_redirect_id)) {
            $conditions[] = "p.store_redirect_id = :store_redirect_id";
            $params[':store_redirect_id'] = $store_redirect_id;
        }
        if (!empty($from_date)) {
            $conditions[] = "p.timestamp >= :from_date";
            $params[':from_date'] = $from_date;
        }
        if (!empty($to_date)) {
            $conditions[] = "p.timestamp <= :to_date";
            $params[':to_date'] = $to_date;
        }
        if (!empty($search_status)) {
            $conditions[] = "p.status = :search_status";
            $params[':search_status'] = $search_status;
        }
        if (!empty($search_order_id)) {
            $conditions[] = "p.order_id = :search_order_id";
            $params[':search_order_id'] = $search_order_id;
        }
        if (!empty($search_transaction_id)) {
            $conditions[] = "p.transaction_id = :search_transaction_id";
            $params[':search_transaction_id'] = $search_transaction_id;
        }
        if (!empty($search_customer_email)) {
            $conditions[] = "p.customer_email LIKE :search_customer_email";
            $params[':search_customer_email'] = '%' . $search_customer_email . '%';
        }

        if (!empty($search_paypal_account)) {
            $conditions[] = "pa.paypal_email LIKE :search_paypal_account";
            $params[':search_paypal_account'] = '%' . $search_paypal_account . '%';
        }


        if (!empty($conditions)) {
            $query .= ' AND ' . implode(' AND ', $conditions);
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => &$value) {
            $stmt->bindParam($key, $value);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'];
    }
}
<?php
class BalanceChange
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
        $today = date('Y-m-d');
        
        $sql = "SELECT pa.id, pa.paypal_email, SUM(amount) AS total, DATE(bc.date) as receive_day
                FROM balance_changes AS bc
                JOIN paypal_accounts AS pa ON bc.paypal_account_id = pa.id
                WHERE DATE(bc.date) = :today
                GROUP BY DATE(bc.date), pa.paypal_email, pa.id
                ORDER BY DATE(bc.date) DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':today', $today);
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function search_balance_changes($from_date = null, $to_date = null, $balance_search_paypal_email = null)
    {
        $today = date('Y-m-d');
        
        if (!$from_date) {
            $from_date = $today;
        }
        
        if (!$to_date) {
            $to_date = $today;
        }

        // Build the query
        $query = "SELECT pa.paypal_email, SUM(bc.amount) AS total, DATE(bc.date) AS receive_day
                FROM balance_changes AS bc
                JOIN paypal_accounts AS pa ON bc.paypal_account_id = pa.id";
        $conditions = [];
        
        if ($from_date && $to_date) {
            $conditions[] = "bc.date BETWEEN :from_date AND DATE_ADD(:to_date, INTERVAL 1 DAY)";
        }

        if ($balance_search_paypal_email) {
            $conditions[] = "pa.paypal_email LIKE :paypal_email";
        }
        
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $query .= " GROUP BY pa.paypal_email, DATE(bc.date)
                    ORDER BY DATE(bc.date) DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':from_date', $from_date);
        $stmt->bindParam(':to_date', $to_date);
        if ($balance_search_paypal_email) {
            $like_email = "%$balance_search_paypal_email%";
            $stmt->bindParam(':paypal_email', $like_email);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
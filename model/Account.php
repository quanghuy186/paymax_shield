<?php
class Account {
    public $conn;

    public function __construct() {
        $db = new DB(SERVER_NAME, USERNAME, PASSWORD,DB_NAME);

        $this->conn = $db->connect();
        if (!$this->conn) {
            throw new Exception("Failed to connect to the database.");
        }
    }

    public function all() {
        try {
            $stm = $this->conn->prepare("SELECT status, COUNT(*) as count FROM payment_log GROUP BY status");
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    public function listAccounts(){
        $currentUserId = $_SESSION['user_id'];
        try {
            $stm = $this->conn->prepare("SELECT * FROM accounts WHERE id != :current_user_id");
            $stm->bindParam(':current_user_id', $currentUserId, PDO::PARAM_INT);
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    public function destroy($id)
    {
        try {
            $this->conn->beginTransaction();
            $deleteStmt = $this->conn->prepare("DELETE FROM accounts WHERE id = :id");
            $deleteStmt->bindParam(':id', $id, PDO::PARAM_INT);
            $deleteStmt->execute();
            if ($deleteStmt->rowCount() > 0) {
                $this->conn->commit();
                return true;
            } else {
                $this->conn->rollBack();
                return false;
            }
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log("Query failed: " . $e->getMessage());
            die($e->getMessage());
            return false;
        }
    }
    

    public function report() {
        $today = date('Y-m-d');
        
        $sql = "
            SELECT status, 
                   COUNT(*) AS total_count, 
                   SUM(total_amount) AS total_amount, 
                   COUNT(DISTINCT order_id) AS total_order
            FROM payment_log
            WHERE status IN (1, 2, 3, 4, 6) 
            AND DATE(timestamp) = :today
            GROUP BY status
        ";
        
        $params = [
            ':today' => $today
        ];
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
        
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return [];
        }
    }


    public function chart() {
        $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : null;
        $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : null;
        $store_id = isset($_GET['store_id']) ? $_GET['store_id'] : null;
    
        if ($start_date && $end_date) {
            $start_date_obj = new DateTime($start_date);
            $end_date_obj = new DateTime($end_date);
            $interval = $start_date_obj->diff($end_date_obj);
    
            if ($interval->days > 31) {
                echo "<script>alert('Max time is one month. Please select a shorter date range.'); window.history.back();</script>";
                exit();
            }
    
            $sql = "
                WITH RECURSIVE DateRange AS (
                    SELECT :start_date AS date
                    UNION ALL
                    SELECT date + INTERVAL 1 DAY
                    FROM DateRange
                    WHERE date < :end_date
                )
                SELECT 
                    DateRange.date AS date,
                    COALESCE(SUM(payment_log.total_amount), 0) AS total_amount,
                    COALESCE(COUNT(payment_log.id), 0) AS transaction_count,
                    COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN 1 ELSE 0 END), 0) AS transaction_count_complete,
                    COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN 1 ELSE 0 END), 0) AS transaction_count_on_hold,
                    COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN 1 ELSE 0 END), 0) AS transaction_count_pending,
                    COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN 1 ELSE 0 END), 0) AS transaction_count_refund,
                    COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN 1 ELSE 0 END), 0) AS transaction_count_processing,
                    COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_complete,
                    COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_on_hold,
                    COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_pending,
                    COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_refunded,
                    COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_processing
                FROM 
                    DateRange
                LEFT JOIN 
                    payment_log 
                    ON DATE(payment_log.timestamp) = DateRange.date
                WHERE 
                    (:store_id IS NULL OR payment_log.store_id = :store_id)
                GROUP BY 
                    DateRange.date
                ORDER BY 
                    DateRange.date;
            ";
    
            $stm = $this->conn->prepare($sql);
            $stm->bindParam(':start_date', $start_date);
            $stm->bindParam(':end_date', $end_date);
            
            if ($store_id === '') {
                $store_id = null;
            }
            $stm->bindValue(':store_id', $store_id, $store_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
    
        } else {
            $current_date = new DateTime();
            $start_date = $current_date->modify('-6 days')->format('Y-m-d');
            $end_date = (new DateTime())->format('Y-m-d');
    
            $sql = "
                WITH RECURSIVE DateRange AS (
                    SELECT :start_date AS date
                    UNION ALL
                    SELECT date + INTERVAL 1 DAY
                    FROM DateRange
                    WHERE date < :end_date
                )
                SELECT 
                    DateRange.date AS date,
                    COALESCE(SUM(payment_log.total_amount), 0) AS total_amount,
                    COALESCE(COUNT(payment_log.id), 0) AS transaction_count,
                    COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN 1 ELSE 0 END), 0) AS transaction_count_complete,
                    COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN 1 ELSE 0 END), 0) AS transaction_count_on_hold,
                    COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN 1 ELSE 0 END), 0) AS transaction_count_pending,
                    COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN 1 ELSE 0 END), 0) AS transaction_count_refund,
                    COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN 1 ELSE 0 END), 0) AS transaction_count_processing,
                    COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_complete,
                    COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_on_hold,
                    COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_pending,
                    COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_refunded,
                    COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_processing
                FROM 
                    DateRange
                LEFT JOIN 
                    payment_log 
                    ON DATE(payment_log.timestamp) = DateRange.date
                WHERE 
                    (:store_id IS NULL OR payment_log.store_id = :store_id)
                GROUP BY 
                    DateRange.date
                ORDER BY 
                    DateRange.date;
            ";
    
            $stm = $this->conn->prepare($sql);
            $stm->bindParam(':start_date', $start_date);
            $stm->bindParam(':end_date', $end_date);
            
            if ($store_id === '') {
                $store_id = null;
            }
            $stm->bindValue(':store_id', $store_id, $store_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    
    public function reportThisMonth() {
        $startOfMonth = date('Y-m-01'); 
        $today = date('Y-m-d'); 
    
        $sql = "SELECT 
                    status, 
                    COUNT(*) AS total_count_this_month, 
                    SUM(total_amount) AS total_amount_this_month, 
                    COUNT(DISTINCT order_id) AS total_order_this_month
                FROM 
                    payment_log 
                WHERE 
                    status IN (1, 2, 3) 
                    AND DATE(timestamp) BETWEEN :startOfMonth AND :today
                GROUP BY 
                    status";
    
        $params = [
            ':startOfMonth' => $startOfMonth,
            ':today' => $today
        ];
    
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
    
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage()); 
            return [];
        }
    }

    public function chartThisMonth() {
        $startOfMonth = date('Y-m-01'); // First day of the current month
        $today = date('Y-m-d'); // Current date
    
        $sql = "
            WITH RECURSIVE DateRange AS (
                SELECT :startOfMonth AS date
                UNION ALL
                SELECT date + INTERVAL 1 DAY
                FROM DateRange
                WHERE date < :today
            )
            SELECT 
                DateRange.date AS date,
                COALESCE(SUM(payment_log.total_amount), 0) AS total_amount,
                COALESCE(COUNT(payment_log.id), 0) AS transaction_count,
                COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN 1 ELSE 0 END), 0) AS transaction_count_complete,
                COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN 1 ELSE 0 END), 0) AS transaction_count_on_hold,
                COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN 1 ELSE 0 END), 0) AS transaction_count_pending,
                COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN 1 ELSE 0 END), 0) AS transaction_count_refunded, 
                COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN 1 ELSE 0 END), 0) AS transaction_count_processing,
                COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_complete,
                COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_on_hold,
                COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_pending,
                COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_refunded,
                COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_processing
            FROM 
                DateRange
            LEFT JOIN 
                payment_log 
                ON DATE(payment_log.timestamp) = DateRange.date
            WHERE 
                (:store_id IS NULL OR payment_log.store_id = :store_id)
            GROUP BY 
                DateRange.date
            ORDER BY 
                DateRange.date;
        ";
    
        $stm = $this->conn->prepare($sql);
        $stm->bindParam(':startOfMonth', $startOfMonth);
        $stm->bindParam(':today', $today);
    
        if (isset($_GET['store_id']) && $_GET['store_id'] !== '') {
            $store_id = $_GET['store_id'];
            $stm->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        } else {
            $stm->bindValue(':store_id', null, PDO::PARAM_NULL);
        }
    
        try {
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage()); 
            return [];
        }
    }
    
    public function chartLastMonth() {
        $startOfLastMonth = date('Y-m-01', strtotime('first day of last month')); // First day of last month
        $endOfLastMonth = date('Y-m-t', strtotime('last day of last month')); // Last day of last month
    
        $sql = "
            WITH RECURSIVE DateRange AS (
                SELECT :startOfLastMonth AS date
                UNION ALL
                SELECT date + INTERVAL 1 DAY
                FROM DateRange
                WHERE date < :endOfLastMonth
            )
            SELECT 
                DateRange.date AS date,
                COALESCE(SUM(payment_log.total_amount), 0) AS total_amount,
                COALESCE(COUNT(payment_log.id), 0) AS transaction_count,
                COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN 1 ELSE 0 END), 0) AS transaction_count_complete,
                COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN 1 ELSE 0 END), 0) AS transaction_count_on_hold,
                COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN 1 ELSE 0 END), 0) AS transaction_count_pending,
                COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN 1 ELSE 0 END), 0) AS transaction_count_refunded,
                COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN 1 ELSE 0 END), 0) AS transaction_count_processing,
                COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_complete,
                COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_on_hold,
                COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_pending,
                COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_refunded,
                COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_processing 
            FROM 
                DateRange
            LEFT JOIN 
                payment_log 
                ON DATE(payment_log.timestamp) = DateRange.date
            WHERE 
                (:store_id IS NULL OR payment_log.store_id = :store_id)
            GROUP BY 
                DateRange.date
            ORDER BY 
                DateRange.date;
        ";
    
        $stm = $this->conn->prepare($sql);
        $stm->bindParam(':startOfLastMonth', $startOfLastMonth);
        $stm->bindParam(':endOfLastMonth', $endOfLastMonth);
    
        if (isset($_GET['store_id']) && $_GET['store_id'] !== '') {
            $store_id = $_GET['store_id'];
            $stm->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        } else {
            $stm->bindValue(':store_id', null, PDO::PARAM_NULL);
        }
    
        try {
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage()); 
            return [];
        }
    }
    
    public function chartYear() {
        $startOfYear = date('Y-01-01');
        $endOfCurrentMonth = date('Y-m-t'); 
    
        $sql = "
            WITH RECURSIVE MonthRange AS (
                SELECT DATE_FORMAT(:startOfYear, '%Y-%m-01') AS date
                UNION ALL
                SELECT DATE_ADD(date, INTERVAL 1 MONTH)
                FROM MonthRange
                WHERE date < DATE_FORMAT(:endOfCurrentMonth, '%Y-%m-01')
            )
            SELECT 
                DATE_FORMAT(MonthRange.date, '%Y-%m') AS month,
                COALESCE(SUM(payment_log.total_amount), 0) AS total_amount,
                COALESCE(COUNT(payment_log.id), 0) AS transaction_count,
                COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN 1 ELSE 0 END), 0) AS transaction_count_complete,
                COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN 1 ELSE 0 END), 0) AS transaction_count_on_hold,
                COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN 1 ELSE 0 END), 0) AS transaction_count_pending,
                COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN 1 ELSE 0 END), 0) AS transaction_count_refunded,
                COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN 1 ELSE 0 END), 0) AS transaction_count_processing,
                COALESCE(SUM(CASE WHEN payment_log.status = 1 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_complete,
                COALESCE(SUM(CASE WHEN payment_log.status = 2 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_on_hold,
                COALESCE(SUM(CASE WHEN payment_log.status = 3 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_pending,
                COALESCE(SUM(CASE WHEN payment_log.status = 4 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_refunded,
                COALESCE(SUM(CASE WHEN payment_log.status = 6 THEN payment_log.total_amount ELSE 0 END), 0) AS total_amount_processing
            FROM 
                MonthRange
            LEFT JOIN 
                payment_log 
                ON DATE_FORMAT(payment_log.timestamp, '%Y-%m') = DATE_FORMAT(MonthRange.date, '%Y-%m')
            WHERE 
                (:store_id IS NULL OR payment_log.store_id = :store_id)
            GROUP BY 
                month
            ORDER BY 
                month;
        ";
    
        $stm = $this->conn->prepare($sql);
        $stm->bindParam(':startOfYear', $startOfYear);
        $stm->bindParam(':endOfCurrentMonth', $endOfCurrentMonth);
    
        if (isset($_GET['store_id']) && $_GET['store_id'] !== '') {
            $store_id = $_GET['store_id'];
            $stm->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        } else {
            $stm->bindValue(':store_id', null, PDO::PARAM_NULL);
        }
    
        try {
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage()); 
            return [];
        }
    }
    
    public function changePassword(){
        $oldPassword = $_POST['old_password'];
        $newPassword = $_POST['new_password'];
        $cpassword = $_POST['cpassword'];

        if (empty($oldPassword) || empty($newPassword) || empty($cpassword)) {
            header("Location: ?c=account&a=changePass&error=emptyFields");
            exit();
        }

        if($newPassword == $cpassword){
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $oldPassword = $_POST['old_password'];
                $newPassword = $_POST['new_password'];
                
                $stmt = $this->conn->prepare("SELECT * FROM accounts WHERE id = :user_id");
                $stmt->bindParam(':user_id', $_SESSION['user_id']);
                $stmt->execute();
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($oldPassword, $user['password'])) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $this->conn->prepare("UPDATE accounts SET password = :password WHERE id = :user_id");
                    $stmt->bindParam(':password', $hashedPassword);
                    $stmt->bindParam(':user_id', $_SESSION['user_id']);
                    $stmt->execute();
                    header("Location: ?c=home");
                } else { 
                    header("Location: ?c=account&a=changePass&error=wrongOldPassword");
                }
            }
        }else{
            header("Location: ?c=account&a=changePass&error=passwordMismatch");
        }
    }

}
?>
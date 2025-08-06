<?php
    class AccountRuler{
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
            $sql = "
            SELECT ar.store_id, s.domain_name AS store_name, 
                   p.id AS paypal_account_id, p.paypal_email AS paypal_account_email
            FROM accounts_ruler ar
            LEFT JOIN stores s ON ar.store_id = s.id
            LEFT JOIN paypal_accounts p ON ar.paypal_account_id = p.id 
                  AND p.is_died = 1
                  AND p.paypal_group_id != 99999
            ORDER BY ar.store_id, p.id;
            ";
            
            $stm = $this->conn->prepare($sql);
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return false; 
        }
    }


    public function getAccountsByGroup($groupId) {
        $stmt = $this->conn->prepare("SELECT id AS paypal_account_id, paypal_email FROM paypal_accounts WHERE paypal_group_id = :group_id AND is_died = 1");
        $stmt->bindValue(':group_id', $groupId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deletePaypalAccount($store_id, $paypal_account_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM accounts_ruler WHERE store_id = :store_id AND paypal_account_id = :paypal_account_id");
            $stmt->execute([
                'store_id' => $store_id,
                'paypal_account_id' => $paypal_account_id
            ]);
        } catch (PDOException $e) {
            error_log("Delete failed: " . $e->getMessage());
        }
    }
            

        public function getAccount(){
            try{
                $stm = $this->conn->query('SELECT * FROM paypal_accounts WHERE is_died = 1 AND paypal_group_id != 99999');
                $stm->execute();
                return $stm->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                error_log("Query failed: " . $e->getMessage());
                return false; 
            };
        }

         function getAllPayPalAccounts() {
            $stmt = $this->conn->query("SELECT id as paypal_account_id, paypal_email FROM paypal_accounts WHERE is_died = 1");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function save(){
            $account_store_id = $_POST['account_store_id'];
            $account_paypal_account_id = $_POST['account_paypal_account_id'];
        
            try {
                $checkSql = "SELECT COUNT(*) FROM accounts_ruler WHERE store_id = :account_store_id AND paypal_account_id = :account_paypal_account_id";
                $checkStmt = $this->conn->prepare($checkSql);
                $checkStmt->bindParam(':account_store_id', $account_store_id);
                $checkStmt->bindParam(':account_paypal_account_id', $account_paypal_account_id);
                $checkStmt->execute();
                $exists = $checkStmt->fetchColumn();
        
                if ($exists) {
                } else {
                    $insertSql = "INSERT INTO accounts_ruler (store_id, paypal_account_id) VALUES (:account_store_id, :account_paypal_account_id)";
                    $insertStmt = $this->conn->prepare($insertSql);
                    $insertStmt->bindParam(':account_store_id', $account_store_id);
                    $insertStmt->bindParam(':account_paypal_account_id', $account_paypal_account_id);
                    $insertStmt->execute();
                }
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        }
        

       public function destroy($id){
        try {
            $stmt = $this->conn->prepare("DELETE FROM accounts_ruler WHERE id = :id");
            $stmt->execute(['id' => $id]);
            return $stmt->rowCount() > 0; 
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }
    }
?>
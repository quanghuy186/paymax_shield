<?php
class Paypal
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
        $sql = "SELECT paypal_accounts.*, paypal_group.group_name FROM paypal_accounts LEFT JOIN paypal_group ON paypal_accounts.paypal_group_id = paypal_group.id;";

        $stm = $this->conn->prepare($sql);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save()
    {
        try {
            $paypal_group_id = $_POST['paypal_group_id'];
            $paypal_email = $_POST['paypal_email'];
            $max_amount_receive_per_day = $_POST['max_amount_receive_per_day'];
            $isActive = isset($_POST['is_active']) ? 1 : 2;
            $isDied = isset($_POST['is_died']) ? 1 : 2;
            $limit_from = !empty($_POST['limit_from']) ? $_POST['limit_from'] : NULL;
            $limit_to = !empty($_POST['limit_to']) ? $_POST['limit_to'] : NULL;
            $limit_data_register = !empty($_POST['data_register']) ? $_POST['data_register'] : NULL;
            $limit_amount = isset($_POST['limit_amount']) ? floatval($_POST['limit_amount']) : 0.0;
            $note = $_POST['note'];
            $checkSql = "SELECT COUNT(*) FROM paypal_accounts WHERE paypal_email = :paypal_email";
            $checkStmt = $this->conn->prepare($checkSql);
            $checkStmt->bindParam(':paypal_email', $paypal_email);
            $checkStmt->execute();
            
            if ($checkStmt->fetchColumn() > 0) {
                header('Location: index.php?c=paypal&a=add&error=email_exists');
                exit();
            }
    
            $sql = "INSERT INTO paypal_accounts 
                    (paypal_group_id, paypal_email, is_active, is_died, max_amount_receive_per_day, note, limit_from, limit_to, data_register, limit_amount) 
                    VALUES (:paypal_group_id, :paypal_email, :is_active, :is_died, :max_amount_receive_per_day, :note, :limit_from, :limit_to, :data_register, :limit_amount)";
    
            $stm = $this->conn->prepare($sql);
            $stm->bindParam(':paypal_group_id', $paypal_group_id);
            $stm->bindParam(':paypal_email', $paypal_email);
            $stm->bindParam(':is_active', $isActive);
            $stm->bindParam(':is_died', $isDied);
            $stm->bindParam(':note', $note);
            $stm->bindParam(':max_amount_receive_per_day', $max_amount_receive_per_day);
            $stm->bindParam(':limit_from', $limit_from);
            $stm->bindParam(':limit_to', $limit_to);
            $stm->bindParam(':data_register', $limit_data_register);
            $stm->bindParam(':limit_amount', $limit_amount);
    
            if ($stm->execute()) {
                header("Location: index.php?c=paypal");
                exit();
            } else {
                throw new Exception("Failed to execute SQL statement.");
            }
        } catch (Exception $e) {
            error_log("Failed to save record: " . $e->getMessage());
            echo "Error: " . $e->getMessage();
        }
    }
    
    public function upgrade($id){
            $paypal_email = $_POST['paypal_email'];
            $paypal_group_id = $_POST['paypal_group_id'];
            $isActive = isset($_POST['is_active']) ? 1 : 2;
            $is_died = isset($_POST['is_died']) ? 1 : 2;
            $max_amount_receive_per_day = $_POST['max_amount_receive_per_day'] ?? 0;
            $limit_from = !empty($_POST['limit_from']) ? $_POST['limit_from'] : NULL;
            $limit_to  = !empty($_POST['limit_to']) ? $_POST['limit_to'] : NULL;
            $limit_data_register = !empty($_POST['data_register']) ? $_POST['data_register'] : NULL;
            $limit_amount = isset($_POST['limit_amount']) ? floatval($_POST['limit_amount']) : 0.0;
            $note = $_POST['note'];
             
            try {
                $this->conn->beginTransaction();
                $checkEmailSql = "SELECT COUNT(*) FROM paypal_accounts WHERE paypal_email = :paypal_email AND id != :id";
                $checkEmailStm = $this->conn->prepare($checkEmailSql);
                $checkEmailStm->bindParam(':paypal_email', $paypal_email, PDO::PARAM_STR);
                $checkEmailStm->bindParam(':id', $id, PDO::PARAM_INT);
                $checkEmailStm->execute();
        
                if ($checkEmailStm->fetchColumn() > 0) {
                    $this->conn->rollBack();
                    header('Location: index.php?c=paypal&a=edit&id=' . $id . '&error=email_exists');
                    exit(); // Ensure no further code is executed after the redirection
                }
                
                $sql = "UPDATE paypal_accounts SET 
                            paypal_email = :paypal_email, 
                            paypal_group_id = :paypal_group_id, 
                            is_active = :is_active, 
                            is_died = :is_died, 
                            max_amount_receive_per_day = :max_amount_receive_per_day, 
                            limit_from = :limit_from, 
                            limit_to = :limit_to, 
                            data_register = :data_register, 
                            limit_amount = :limit_amount, 
                            note = :note 
                        WHERE id = :id";
                
                $stm = $this->conn->prepare($sql);

                $stm->bindParam(':id', $id, PDO::PARAM_INT);
                $stm->bindParam(':paypal_group_id', $paypal_group_id, PDO::PARAM_INT);
                $stm->bindParam(':paypal_email', $paypal_email, PDO::PARAM_STR);
                $stm->bindParam(':is_active', $isActive, PDO::PARAM_INT);
                $stm->bindParam(':is_died', $is_died, PDO::PARAM_INT);
                $stm->bindParam(':max_amount_receive_per_day', $max_amount_receive_per_day, PDO::PARAM_INT);
                $stm->bindParam(':limit_from', $limit_from, PDO::PARAM_STR);
                $stm->bindParam(':limit_to', $limit_to, PDO::PARAM_STR);
                $stm->bindParam(':data_register', $limit_data_register, PDO::PARAM_STR);
                $stm->bindParam(':limit_amount', $limit_amount, PDO::PARAM_STR);
                $stm->bindParam(':note', $note, PDO::PARAM_STR);

                if ($stm->execute()) {
                    $this->conn->commit();
                    header("Location: index.php?c=paypal");
                    exit();
                } else {
                    $this->conn->rollBack();
                    echo "Failed to update domain information";
                }
            } catch (PDOException $e) {
                $this->conn->rollBack();
                error_log("Query failed: " . $e->getMessage());
                echo "An error occurred while updating the information.";
            }
    }   


    public function find($id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM paypal_accounts WHERE id = :id");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    public function getId($id)
    {
        try {
            $stmt = $this->conn->prepare("
                    SELECT paypal_group.id 
                    FROM paypal_group 
                    JOIN paypal_accounts 
                    ON paypal_group.id = paypal_accounts.paypal_group_id
                    WHERE paypal_accounts.id = :id;
                ");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    public function destroy($id)
    {
        try {
            $this->conn->beginTransaction();

            $updateStmt1 = $this->conn->prepare("UPDATE accounts_ruler SET paypal_account_id = NULL WHERE paypal_account_id = :id");
            $updateStmt1->execute(['id' => $id]);
    
            $deleteStmt = $this->conn->prepare("DELETE FROM paypal_accounts WHERE id = :id");
            $deleteStmt->execute(['id' => $id]);
    
            $this->conn->commit();
    
            return $deleteStmt->rowCount() > 0;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }
    
    public function search() {
        $activeStatus = isset($_GET['active_status']) ? $_GET['active_status'] : null;
        $liveStatus = isset($_GET['live_status']) ? $_GET['live_status'] : null;
        $search_from_limit_to = isset($_GET['search_from_limit_to']) ? $_GET['search_from_limit_to'] : null;
        $search_to_limit_to = isset($_GET['search_to_limit_to']) ? $_GET['search_to_limit_to'] : null;
        $paypalEmail = isset($_GET['search_paypal_email']) ? $_GET['search_paypal_email'] : null;
    
        $sql = "SELECT pa.*, pg.group_name 
                FROM paypal_accounts pa
                LEFT JOIN paypal_group pg ON pa.paypal_group_id = pg.id";
        $params = [];
        $conditions = [];
    
        if (!empty($paypalEmail)) {
            $conditions[] = "pa.paypal_email LIKE :paypal_email";
            $params[':paypal_email'] = '%' . $paypalEmail . '%';
        } else {
            if ($activeStatus !== null && $activeStatus !== '') {
                $conditions[] = "pa.is_active = :active_status";
                $params[':active_status'] = (int)$activeStatus;
            }
    
            if ($liveStatus !== null && $liveStatus !== '') {
                $conditions[] = "pa.is_died = :live_status";
                $params[':live_status'] = (int)$liveStatus;
            }
    
            if (!empty($search_from_limit_to) && !empty($search_to_limit_to)) {
                $conditions[] = "pa.limit_to BETWEEN :search_from_limit_to AND :search_to_limit_to";
                $params[':search_from_limit_to'] = $search_from_limit_to;
                $params[':search_to_limit_to'] = $search_to_limit_to;
            } elseif (!empty($search_from_limit_to)) {
                $conditions[] = "pa.limit_to >= :search_from_limit_to";
                $params[':search_from_limit_to'] = $search_from_limit_to;
            } elseif (!empty($search_to_limit_to)) {
                $conditions[] = "pa.limit_to <= :search_to_limit_to";
                $params[':search_to_limit_to'] = $search_to_limit_to;
            }
        }
    
        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
    
        $stmt = $this->conn->prepare($sql);
    
        foreach ($params as $key => $value) {
            $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $value, $paramType);
        }
    
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    
    
}
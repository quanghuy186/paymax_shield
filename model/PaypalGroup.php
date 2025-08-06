<?php
    class PaypalGroup{
        public $conn;

        public function __construct() {
            try {
                $db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);
        
                $this->conn = $db->connect();
                if (!$this->conn) {
                    throw new Exception("Failed to connect to the database.");
                }
            } catch (Exception $e) {
                error_log("Database connection error: " . $e->getMessage());
                echo "Database connection error: " . $e->getMessage();
            }
        }
        
        public function all(){
            try{
                $stm = $this->conn->query('SELECT * FROM paypal_group WHERE id != 99999');
                $stm->execute();
                return $stm->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                error_log("Query failed: " . $e->getMessage());
                return false; 
            };
        }

        public function all_group(){
            try{
                $stm = $this->conn->query('SELECT * FROM paypal_group');
                $stm->execute();
                return $stm->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                error_log("Query failed: " . $e->getMessage());
                return false; 
            };
        }
    
        public function save() {
            $group_name = isset($_POST['group_name']) ? $_POST['group_name'] : null;
            if ($group_name === null) {
                return;
            }
        
            try {
                $checkSql = "SELECT COUNT(*) FROM paypal_group WHERE group_name = :group_name";
                $checkStm = $this->conn->prepare($checkSql);
                $checkStm->bindParam(':group_name', $group_name);
                $checkStm->execute();
                $count = $checkStm->fetchColumn();
        
                if ($count > 0) {
                    header('Location: index.php?c=paypalGroup&a=add&error=paypal_group_exists');
                    exit();
                }

                $sql = "INSERT INTO paypal_group (group_name) VALUES (:group_name)";
                $stm = $this->conn->prepare($sql);
                $stm->bindParam(':group_name', $group_name);
        
                if ($stm->execute()) {
                    header("Location: index.php?c=paypalGroup");
                    exit(); // Ensure no further code is executed after redirect
                } else {
                    throw new Exception("Failed to execute SQL query.");
                }
            } catch (PDOException $e) {
                error_log("Database error: " . $e->getMessage());
                echo "Database error: " . $e->getMessage();
            } catch (Exception $e) {
                error_log("Error: " . $e->getMessage());
                echo "Error: " . $e->getMessage();
            }
        }
    
        public function upgrade($id) {
            $group_name = isset($_POST['group_name']) ? $_POST['group_name'] : null;
        
            try {
                $sql = "UPDATE paypal_group SET group_name = :group_name WHERE id = :id";
                $stm = $this->conn->prepare($sql);
                $stm->bindParam(':group_name', $group_name);
                $stm->bindParam(':id', $id);
                if ($stm->execute()) {
                    header("Location: index.php?c=paypalGroup");
                    exit(); 
                } else {
                    throw new Exception("Failed to execute SQL query.");
                }
            } catch (PDOException $e) {
                error_log("Database error: " . $e->getMessage());
                echo "Database error: " . $e->getMessage();
            } catch (Exception $e) {
                error_log("Error: " . $e->getMessage());
                echo "Error: " . $e->getMessage();
            }
        }
    
        public function find($id) {
            try {
                $stmt = $this->conn->prepare("SELECT * FROM paypal_group WHERE id = :id");
                $stmt->execute(['id' => $id]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Query failed: " . $e->getMessage());
                return false;
            }
        }
    
        public function destroy($id){
            try {
                $this->conn->beginTransaction();
        
                $updateSql = "UPDATE paypal_accounts SET paypal_group_id = 99999 WHERE paypal_group_id = :id";
                $updateStmt = $this->conn->prepare($updateSql);
                $updateStmt->execute(['id' => $id]);
                $deleteSql = "DELETE FROM paypal_group WHERE id = :id";
                $deleteStmt = $this->conn->prepare($deleteSql);
                $deleteStmt->execute(['id' => $id]);
                $this->conn->commit();
                return $deleteStmt->rowCount() > 0; 
            } catch (PDOException $e) {
                $this->conn->rollBack();
                error_log("Query failed: " . $e->getMessage());
                return false;
            }
        }
    }
?>
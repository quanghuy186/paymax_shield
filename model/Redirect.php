<?php
    class Redirect{
        public $conn;

        public function __construct()
        {
            try {
                $db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);
                
                $this->conn = $db->connect();
                if (!$this->conn) {
                    throw new Exception("Failed to connect to the database.");
                }
            } catch (Exception $e) {
                error_log("Database connection error: " . $e->getMessage());
                echo "An error occurred while connecting to the database. Please try again later.";
                exit(); 
            }
        }

    
        public function all(){
            try{
                $stm = $this->conn->query('SELECT * FROM stores_redirect');
                $stm->execute();
                return $stm->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                error_log("Query failed: " . $e->getMessage());
                return false; 
            };
        }
    
        public function save() {
            try {
                $domain_name = $_POST['domain_name'];
                $isActive = isset($_POST['is_active']) ? 1 : 0;
        
                if (filter_var($domain_name, FILTER_VALIDATE_URL) === false) {
                    header('Location: index.php?c=redirect&a=add&error=invalid_domain');
                    exit();
                }
            
                $parsed_url = parse_url($domain_name);
            
                if (empty($parsed_url['host'])) {
                    header('Location: index.php?c=redirect&a=add&error=invalid_domain');
                    exit();
                }
            
                if (!filter_var('http://' . $parsed_url['host'], FILTER_VALIDATE_URL)) {
                    header('Location: index.php?c=redirect&a=add&error=invalid_domain');
                    exit();
                }
            
                $domain_name = rtrim($domain_name, '/');

                $checkStm = $this->conn->prepare("SELECT COUNT(*) FROM stores_redirect WHERE domain_name = :domain_name");
                $checkStm->bindParam(':domain_name', $domain_name);
                $checkStm->execute();
                $count = $checkStm->fetchColumn();
        
                if ($count > 0) {
                    header('Location: index.php?c=redirect&a=add&error=domain_exists');
                    exit();
                }
        
                $stm = $this->conn->prepare("INSERT INTO stores_redirect (domain_name, is_active) VALUES (:domain_name, :is_active)");
                $stm->bindParam(':domain_name', $domain_name);
                $stm->bindParam(':is_active', $isActive);
        
                if ($stm->execute()) {
                    header('Location: index.php?c=redirect&a=index');
                    exit();
                } else {
                    header('Location: index.php?c=redirect&a=add&error=save_failed');
                    exit();
                }
        
            } catch (Exception $e) {
                error_log("Error saving data: " . $e->getMessage());
                header('Location: index.php?c=redirect&a=add&error=unexpected_error');
                exit();
            }
        }
        
        private function isDomainReachable($host) {
            $timeout = 5; // Timeout in seconds
            $url = 'http://' . $host;
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
        
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
            curl_close($ch);
        
            return $http_code >= 200 && $http_code < 400;
        }
    
        public function upgrade($id){
                $domain_name = $_POST['domain_name'];
                $isActive = isset($_POST['is_active']) ? 1 : 0;
                if (filter_var($domain_name, FILTER_VALIDATE_URL) === false) {
                    echo "Domain name is not valid";
                    return;
                }
        
                $domain_name = rtrim($domain_name, '/');
            
                $stm = $this->conn->prepare("UPDATE stores_redirect SET domain_name = :domain_name, is_active = :is_active WHERE id = :id");
                
                $stm->bindParam(':id', $id);
                $stm->bindParam(':domain_name', $domain_name);
                $stm->bindParam(':is_active', $isActive);
                
                if ($stm->execute()) {
                    header("Location: index.php?c=redirect");
                } else {
                    echo "Failed to update domain information";
                }
            
        }
    
        public function find($id) {
            try {
                $stmt = $this->conn->prepare("SELECT * FROM stores_redirect WHERE id = :id");
                $stmt->execute(['id' => $id]);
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
        
                $updateStmt = $this->conn->prepare("UPDATE site_ruler SET store_redirect_id = NULL WHERE store_redirect_id = :id");
                $updateStmt->execute(['id' => $id]);
        
                $deleteStmt = $this->conn->prepare("DELETE FROM stores_redirect WHERE id = :id");
                $deleteStmt->execute(['id' => $id]);
        
                if ($updateStmt->rowCount() >= 0 && $deleteStmt->rowCount() > 0) {
                    $this->conn->commit();
                    return true;
                } else {
                    $this->conn->rollBack();
                    return false;
                }
            } catch (PDOException $e) {
                $this->conn->rollBack();
                error_log("Query failed: " . $e->getMessage());
                return false;
            }
        }
    }
?>
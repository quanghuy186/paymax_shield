<?php
    class SiteRuler{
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
                    SELECT s.id AS store_id, s.domain_name AS store_name, 
                           r.id AS store_redirect_id, r.domain_name AS redirect_name
                    FROM stores s
                    LEFT JOIN site_ruler sr ON s.id = sr.store_id
                    LEFT JOIN stores_redirect r ON sr.store_redirect_id = r.id
                    ORDER BY s.id, r.id
                ";
        
                $stm = $this->conn->prepare($sql);
                $stm->execute();
                return $stm->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Query failed: " . $e->getMessage());
                return false; 
            }
        }
        
        public function deleteRedirect($store_id, $store_redirect_id) {
            try {
                $stmt = $this->conn->prepare("DELETE FROM site_ruler WHERE store_id = :store_id AND store_redirect_id = :store_redirect_id");
                $stmt->execute([
                    'store_id' => $store_id,
                    'store_redirect_id' => $store_redirect_id
                ]);
            } catch (PDOException $e) {
                error_log("Delete failed: " . $e->getMessage());
            }
        }
        
        public function getId($id) {
            try {
                $stmt = $this->conn->prepare("
                    SELECT site_ruler.id 
                    FROM site_ruler 
                    JOIN stores 
                    ON site_ruler.store_id = stores.id
                    WHERE stores.id = :id;
                ");
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Query failed: " . $e->getMessage());
                return false;
            }
        }

        public function getStores(){
            try{
                $stm = $this->conn->query('SELECT * FROM stores');
                $stm->execute();
                return $stm->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                error_log("Query failed: " . $e->getMessage());
                return false; 
            };
        }

        public function save(){
            $storeId = $_POST['site_store_id'];
            $site_redirect_id = $_POST['site_redirect_id'];
            
            try {
                $checkSql = "SELECT COUNT(*) FROM site_ruler WHERE store_id = :store_id AND store_redirect_id = :redirect_id";
                $checkStmt = $this->conn->prepare($checkSql);
                $checkStmt->bindParam(':store_id', $storeId, PDO::PARAM_INT);
                $checkStmt->bindParam(':redirect_id', $site_redirect_id, PDO::PARAM_INT);
                $checkStmt->execute();
                
                $exists = $checkStmt->fetchColumn();
                
                if ($exists > 0) {
                } else {
                    $sql = "INSERT INTO site_ruler (store_id, store_redirect_id) VALUES (:site_store_id, :site_redirect_id)";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bindParam(':site_store_id', $storeId, PDO::PARAM_INT);
                    $stmt->bindParam(':site_redirect_id', $site_redirect_id, PDO::PARAM_INT);
                    $stmt->execute();
                }
                
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        }

        public function find($id) {
            try {
                $stmt = $this->conn->prepare("SELECT * FROM stores WHERE id = :id");
                $stmt->execute(['id' => $id]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Query failed: " . $e->getMessage());
                return false;
            }
        }

        public function upgrade($id){
            $site_store_id = $_POST['site_store_id'];
            $site_redirect_id = $_POST['site_redirect_id'];
            $stm = $this->conn->prepare("UPDATE site_ruler SET store_id = :site_store_id, store_redirect_id = :site_redirect_id WHERE id = :id");
            $stm->bindParam(':id', $id);
            $stm->bindParam(':site_store_id', $site_store_id);
            $stm->bindParam(':site_redirect_id', $site_redirect_id);
            if ($stm->execute()) {
                header("Location: index.php?c=siteRuler&a=index");
            } else {
                echo "Failed to update domain information";
            }
        }

        public function destroy($id){
            try {
                $stmt = $this->conn->prepare("DELETE FROM site_ruler WHERE id = :id");
                $stmt->execute(['id' => $id]);
                return $stmt->rowCount() > 0; 
            } catch (PDOException $e) {
                error_log("Query failed: " . $e->getMessage());
                return false;
            }
        }
    }
?>
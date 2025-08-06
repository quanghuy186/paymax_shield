<?php
class Domain
{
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

    private function generateRandomKey($length = 16)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function save(){
        try {
            $domain_name = $_POST['domain_name'];
            $consumer_key = $_POST['consumer_key'];
            $consumer_secret = $_POST['consumer_secret'];
            $alias_name = $_POST['alias_name'];
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            $isPhysical = isset($_POST['is_physical']) ? 1 : 0;
            $serverKeyPEM = $this->generateRandomKey(16);
            $domain_name = rtrim($domain_name, '/');
            if (filter_var($domain_name, FILTER_VALIDATE_URL) === false) {
                header('Location: index.php?c=domain&a=add&error=error_domain');
                exit();
            }

            $checkStm = $this->conn->prepare("SELECT COUNT(*) FROM stores WHERE domain_name = :domain_name");
            $checkStm->bindParam(':domain_name', $domain_name);
            $checkStm->execute();
            $count = $checkStm->fetchColumn();
            if ($count > 0) {
                header('Location: index.php?c=domain&a=add&error=domain_exists');
                exit();
            }

            $stm = $this->conn->prepare("INSERT INTO stores (domain_name, consumer_key, consumer_secret, alias_name, secret_key, is_active, is_physical) VALUES (:domain_name, :consumer_key, :consumer_secret, :alias_name, :secret_key, :is_active, :is_physical)");
            $stm->bindParam(':domain_name', $domain_name);
            $stm->bindParam(':consumer_key', $consumer_key);
            $stm->bindParam(':consumer_secret', $consumer_secret);
            $stm->bindParam(':alias_name', $alias_name);
            $stm->bindParam(':secret_key', $serverKeyPEM);
            $stm->bindParam(':is_active', $isActive);
            $stm->bindParam(':is_physical', $isPhysical);

            if ($stm->execute()) {
                header("Location: index.php?c=domain");
                exit();
            } else {
                throw new Exception("Failed to add the domain.");
            }
        } catch (Exception $e) {
            error_log("Error adding domain: " . $e->getMessage());
            echo "Error: " . $e->getMessage();
            header("Location: index.php?c=domain&a=add&error=" . urlencode($e->getMessage()));
            exit();
        }
    }

    public function upgrade($id)
    {
        try {
            $domain_name = $_POST['domain_name'];
            $consumer_key = $_POST['consumer_key'];
            $consumer_secret = $_POST['consumer_secret'];
            $alias_name = $_POST['alias_name'];
            $secret_key = $_POST['secret_key'];
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            $isPhysical = isset($_POST['is_physical']) ? 1 : 0;
    
            if (filter_var($domain_name, FILTER_VALIDATE_URL) === false) {
                throw new Exception("Invalid domain name.");
            }
    
            $domain_name = rtrim($domain_name, '/');
            $stm = $this->conn->prepare("UPDATE stores SET domain_name = :domain_name, consumer_key = :consumer_key, consumer_secret = :consumer_secret, alias_name = :alias_name, secret_key = :secret_key, is_active = :is_active, is_physical = :is_physical WHERE id = :id");
            $stm->bindParam(':id', $id);
            $stm->bindParam(':domain_name', $domain_name);
            $stm->bindParam(':consumer_key', $consumer_key);
            $stm->bindParam(':consumer_secret', $consumer_secret);
            $stm->bindParam(':alias_name', $alias_name);
            $stm->bindParam(':secret_key', $secret_key);
            $stm->bindParam(':is_active', $isActive);
            $stm->bindParam(':is_physical', $isPhysical);
    
            if ($stm->execute()) {
                header("Location: index.php?c=domain");
                exit();
            } else {
                throw new Exception("Failed to update domain information.");
            }
        } catch (Exception $e) {
            error_log("Error updating domain: " . $e->getMessage());
            echo "Error: " . $e->getMessage();
            header("Location: index.php?c=domain&a=edit&id=$id&error=" . urlencode($e->getMessage()));
            exit();
        }
    }

    public function find($id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM stores WHERE id = :id");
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
            $deleteStmt = $this->conn->prepare("DELETE FROM stores WHERE id = :id");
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
}
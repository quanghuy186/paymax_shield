<?php
class TelegramGroup {
    public $conn;

    public function __construct() {
        $db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);
        $this->conn = $db->connect();
        if (!$this->conn) {
            throw new Exception("Failed to connect to the database.");
        }
    }

    public function all() {
        try {
            $stm = $this->conn->query('SELECT * FROM telegram_settings');
            return $stm->fetchAll(PDO::FETCH_ASSOC); // Fetch all rows as an associative array
        } catch (Exception $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }
    
    public function updateTelegram() {
        $id = $_GET['id']; 
        $apiToken = $_POST['api_token'];
        $chatId = $_POST['chat_id'];
        $telegramActive = isset($_POST['telegram_active']) ? 1 : 0;
        try {
            $stm = $this->conn->prepare("UPDATE telegram_settings SET api_token = :api_token, chat_id = :chat_id, is_active = :is_active WHERE id = :id");
            $stm->bindParam(':api_token', $apiToken);
            $stm->bindParam(':chat_id', $chatId);
            $stm->bindParam(':is_active', $telegramActive, PDO::PARAM_INT);
            $stm->bindParam(':id', $id, PDO::PARAM_INT);
            if ($stm->execute()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            error_log("Error: " . $e->getMessage());
            return false;
        }
    }
    
    
    public function getSettings() {
        try {
            $stm = $this->conn->query('SELECT * FROM general_settings LIMIT 1');
            $stm->execute();
            return $stm->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    public function findById($id) {
        try {
            $stm = $this->conn->prepare("SELECT * FROM telegram_settings WHERE id = :id");
            $stm->bindParam(':id', $id, PDO::PARAM_INT);
            $stm->execute();
            
            // Fetch a single record
            return $stm->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    public function updateSettings() {
        $hideCancelUrl = isset($_POST['hide_cancel_url']) ? 1 : 0;
        $use_telegram = isset($_POST['use_telegram']) ? 1 : 0;
        $stm = $this->conn->prepare("UPDATE general_settings SET hide_cancel_url = :hide_cancel_url, use_telegram = :use_telegram WHERE id = :id");
        $stm->bindParam(':hide_cancel_url', $hideCancelUrl);
        $stm->bindParam(':use_telegram', $use_telegram);
        $stm->bindParam(':id', $_POST['id']);

        if ($stm->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function save() {
        // Retrieve form data
        $apiToken = $_POST['api_token'];
        $chatId = $_POST['chat_id'];
        $telegramActive = isset($_POST['telegram_active']) ? 1 : 0;  // Handle checkbox value
        $sql = "INSERT INTO telegram_settings (api_token, chat_id, is_active) 
                VALUES (:api_token, :chat_id, :telegram_active)";
        $stm = $this->conn->prepare($sql);
    
        $stm->bindParam(':api_token', $apiToken);
        $stm->bindParam(':chat_id', $chatId);
        $stm->bindParam(':telegram_active', $telegramActive, PDO::PARAM_INT);
    
        if ($stm->execute()) {
            header('Location: index.php?c=TelegramGroup');  
        } else {
            return false;
        }
    }

    public function deleteTelegram($id) {
        try {
            $stm = $this->conn->prepare("DELETE FROM telegram_settings WHERE id = :id");
            $stm->bindParam(':id', $id, PDO::PARAM_INT);
            return $stm->execute();
        } catch (Exception $e) {
            error_log("Delete failed: " . $e->getMessage());
            return false;
        }
    }
    
}
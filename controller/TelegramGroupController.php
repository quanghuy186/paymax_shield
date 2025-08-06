<?php
class TelegramGroupController {
    protected $model;

    public function __construct() {
        $this->model = new TelegramGroup();
    }

    public function index() {
        $telegram_settings = $this->model->all();
        $settings = $this->model->getSettings();
        include('views/admin/telegram_group/index.php');
    }

    
    public function update() {
            if ($this->model->updateSettings()) {
                header('Location: index.php?c=TelegramGroup');
                exit();
            } 
       
    }
    
    //telegram settings
    public function upgrade() {
        if ($this->model->updateTelegram()) {
            header('Location: index.php?c=TelegramGroup');
            exit();
        } 
    }
    

    public function add() {
        include('views/admin/telegram_group/add.php');  
    }
    
    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0; // Ensure the ID is an integer
        $telegram  = $this->model->findById($id); // Assuming you have a method to get a record by ID
        if ($telegram ) {
            include('views/admin/telegram_group/edit.php');
        } else {
            echo 'Record not found';
        }
    }
    

    public function store() {
            if ($this->model->save()) {
                echo json_encode(['status' => 'success', 'message' => 'Data saved successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to save data.']);
            }
    }

    public function delete() {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id = $_GET['id'];
    
            try {
                if ($this->model->deleteTelegram($id)) {
                    header("Location: index.php?c=TelegramGroup");
                    exit();
                } else {
                    echo "Error: Unable to delete the item.";
                }
            } catch (Exception $e) {
                error_log("Delete failed: " . $e->getMessage());
                echo "An error occurred. Please try again.";
            }
        } else {
            echo "Invalid request.";
        }
    }
    
    
}
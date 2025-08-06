<?php
class PaypalGroupController{
    protected $model;

    public function __construct()
    {
        try {
            $this->model = new PaypalGroup();
        } catch (Exception $e) {
            error_log("Failed to initialize PaypalGroup model: " . $e->getMessage());
            echo "Error initializing model: " . $e->getMessage();
            exit();
        }
    }

    public function index()
    {
        try {
            $paypalGroups = $this->model->all();
            include('views/admin/paypalGroup/index.php');
        } catch (Exception $e) {
            error_log("Failed to retrieve records: " . $e->getMessage());
            echo "Error retrieving records: " . $e->getMessage();
        }
    }

    public function add()
    {
        try {
            include('views/admin/paypalGroup/add.php');
        } catch (Exception $e) {
            error_log("Failed to include add view: " . $e->getMessage());
            echo "Error including view: " . $e->getMessage();
        }
    }

    public function store()
    {
        try {
            if (!empty($_POST['group_name'])) {
                $rs = $this->model->save();
            } else {
                include('views/admin/paypalGroup/add.php');
            }
        } catch (Exception $e) {
            error_log("Failed to save record: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Failed to save record.']);
        }
    }

    public function update()
    {
        try {
            $id = $_GET['id'];
            if (!isset($id) || empty($id)) {
                throw new Exception("Invalid ID provided.");
            }
            $rs = $this->model->upgrade($id);
        } catch (Exception $e) {
            error_log("Failed to update record: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Failed to update record.']);
        }
    }

    public function edit()
    {
        try {
            $id = $_GET['id'];
            if (!isset($id) || empty($id)) {
                throw new Exception("Invalid ID provided.");
            }
            $paypalGroup = $this->model->find($id);
            if ($paypalGroup === false) {
                throw new Exception("Record not found.");
            }
            include('views/admin/paypalGroup/edit.php');
        } catch (Exception $e) {
            error_log("Error editing record: " . $e->getMessage());
            echo "Error: " . $e->getMessage();
        }
    }

    public function delete()
    {
        try {
            $id = $_GET['id'];
            if ($this->model->destroy($id)) {
                header("Location: index.php?c=paypalGroup");
            } else {
                throw new Exception("Failed to delete record.");
            }
        } catch (Exception $e) {
            error_log("Failed to delete record: " . $e->getMessage());
            echo "Error: " . $e->getMessage();
        }
    }

}
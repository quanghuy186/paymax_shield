<?php
class PaypalController{
    protected $model;
    protected $paypalGroup;

    public function __construct()
    {
        $this->model = new Paypal();
        $this->paypalGroup = new PaypalGroup();
    }

    public function index(){
        $paypals = $this->model->all();
        include('views/admin/paypal/index.php');
    }

    public function add() {
        $paypalGroups = $this->paypalGroup->all();
        include('views/admin/paypal/add.php');
    }
    
    public function store()
    {
        try {
            $paypalGroups = $this->paypalGroup->all();

            if (!empty($_POST['paypal_email']) && !empty($_POST['max_amount_receive_per_day'])) {
                $rs = $this->model->save();
            } else {
                include('views/admin/paypal/add.php');
            }

        } catch (Exception $e) {
            error_log("Error in storing PayPal account: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    
    public function update(){
        $id = $_GET['id'];
        $rs = $this->model->upgrade($id);
    }

    public function edit(){
        $id = $_GET['id'];
        if (!isset($id) || empty($id)) {
            die("Invalid ID provided.");
        }
        $paypalGroups = $this->paypalGroup->all_group();
        $currentPaypalGroupId = $this->model->getId($id);
        $paypal = $this->model->find($id);
        include('views/admin/paypal/edit.php');
    }

    public function delete() {
        $id = $_GET['id'];
        if($this->model->destroy($id)){
            header("Location: index.php?c=paypal"); 
        }
    }

    public function search_status(){
        $paypals = $this->model->search();
        
        include('views/admin/paypal/index.php');
    }
}
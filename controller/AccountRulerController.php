<?php
    class AccountRulerController{
            protected $domain;
            protected $paypal_account;
            protected $model;
            protected $paypalGroup;

            public function __construct()
            {
                $this->domain = new Domain();
                $this->paypal_account = new Paypal();
                $this->model = new AccountRuler();
                $this->paypalGroup = new PaypalGroup();
            }

            public function index(){
                $domains = $this->domain->all();
                $paypalAccounts  = $this->model->getAccount();
                $links = $this->model->all();
                $paypalGroups = $this->paypalGroup->all();
                
                include('views/admin/accountRuler/index.php');
            }

            public function store(){
                    $rs = $this->model->save();
                    if($rs){
                        echo json_encode(['status' => 'success', 'message' => 'Success.']);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Failed to save record.']);
                    }
                    header('Location: index.php?c=accountRuler');
            }

            public function delete() {
                $store_id = $_GET['store_id'] ?? null;
                $paypal_account_id = $_GET['paypal_account_id'] ?? null;
                if ($store_id && $paypal_account_id) {
                    $this->model->deletePaypalAccount($store_id, $paypal_account_id);
                    header('Location: index.php?c=accountRuler&a=index');
                }
            }


            public function fetchAllAccounts() {
                $accounts = $this->model->getAllPayPalAccounts(); 
                header('Content-Type: application/json'); 
                echo json_encode($accounts);
            }
            

            public function fetchAccountsByGroup() {
                $groupId = $_GET['group_id'] ?? '';
                if ($groupId) {
                    $accounts = $this->model->getAccountsByGroup($groupId); // Replace with your method to fetch accounts
                    header('Content-Type: application/json');
                    echo json_encode($accounts);
                } else {
                    echo json_encode([]);
                }
            }
            
            
    }
?>
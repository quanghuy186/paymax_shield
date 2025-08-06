<?php
class LogPaymentController
{
    protected $model;
    public function __construct()
    {
        $this->model = new LogPayment();
    }

    function index()
    {
        $stores = $this->model->all();
        $stores_redirects = $this->model->getAllRedirect();
        include('views/admin/log_payment.php');
    }

    public function search()
    {
        $store_id = $_GET['store_id'] ?? '';
        $store_redirect_id = $_GET['store_redirect_id'] ?? '';
        $from_date = $_GET['from_date'] ?? '';
        $to_date = $_GET['to_date'] ?? '';
        $search_status = $_GET['search_status'] ?? '';
        $search_order_id = $_GET['search_order_id'] ?? '';
        $search_transaction_id = $_GET['search_transaction_id'] ?? '';
        $search_customer_email = $_GET['search_customer_email'] ?? '';
        $search_paypal_account = $_GET['search_paypal_account'] ?? '';
        $stores = $this->model->all();
        $stores_redirects = $this->model->getAllRedirect();
        $total_records = $this->model->count_search_log($store_id, $store_redirect_id, $from_date, $to_date, $search_status, $search_order_id, $search_transaction_id, $search_customer_email, $search_paypal_account);
        $records_per_page = isset($_GET['records_per_page']) ? intval($_GET['records_per_page']) : 20;
        $total_pages = ceil($total_records / $records_per_page);
        $current_page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $offset = ($current_page - 1) * $records_per_page;
        $logs = $this->model->search_log($store_id, $store_redirect_id, $from_date, $to_date, $search_status, $search_order_id, $search_transaction_id, $search_customer_email, $search_paypal_account, $offset, $records_per_page);
        include('views/admin/log_payment.php');
    }
}
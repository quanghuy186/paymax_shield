<?php
class LogDetailController
{
    protected $model;

    public function __construct()
    {
        $this->model = new LogDetail();
    }

    public function index()
    {
        $stores = $this->model->store();
        $store_id = isset($_GET['store_id']) && $_GET['store_id'] !== '' ? $_GET['store_id'] : null;
        $order_id = isset($_GET['order_id']) && $_GET['order_id'] !== '' ? $_GET['order_id'] : null;
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : 1;
        $records_per_page = isset($_GET['records_per_page']) ? $_GET['records_per_page'] : 20;
        $total_records = $this->model->get_count_by_query($store_id, $order_id, $status);
        $total_pages = ceil($total_records / $records_per_page);

        $current_page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $offset = ($current_page - 1) * $records_per_page;
        $logdetails = $this->model->all($offset, $records_per_page);
        include('views/admin/log_detail.php');
    }

    public function search()
    {
        $store_id = isset($_GET['store_id']) && $_GET['store_id'] !== '' ? $_GET['store_id'] : null;
        $order_id = isset($_GET['order_id']) && $_GET['order_id'] !== '' ? $_GET['order_id'] : null;
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : 1;
        $records_per_page = isset($_GET['records_per_page']) ? $_GET['records_per_page'] : 20;

        $total_records = $this->model->get_count_by_query($store_id, $order_id, $status);
        $total_pages = ceil($total_records / $records_per_page);

        $current_page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $offset = ($current_page - 1) * $records_per_page;
        $logdetails = $this->model->search($store_id, $order_id, $offset, $status, $records_per_page);

        $stores = $this->model->store();
        include('views/admin/log_detail.php');
    }
    public function updateStatus()
    {
        if (isset($_GET['order_id']) && isset($_GET['update_status']) && isset($_GET['old_status'])) {
            $order_id = $_GET['order_id'];
            $status = $_GET['update_status'];
            $store_id = $_GET['store_id'];
            $old_status = $_GET['old_status'];
          
            $this->model->updateOrderStatus($order_id, $store_id, $status , $old_status);
            header("Location: index.php?c=logDetail&a=search&order_id= $order_id&store_id=$store_id&status=$status");
            exit(); 
        }
    }
    
}
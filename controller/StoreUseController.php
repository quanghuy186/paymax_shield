<?php
class StoreUseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new StoreUse();
    }

    public function index()
    {
        $stores = $this->model->store();
        $finalData = $this->model->paypal_email();
        include('views/admin/StoreUse/index.php');
    }

    public function search()
    {
        $finalData = $this->model->search();
        $stores = $this->model->store();
        include('views/admin/StoreUse/index.php');
    }
}
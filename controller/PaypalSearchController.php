<?php
class PaypalSearchController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PaypalSearch();
    }

    public function index()
    {
        include('views/admin/paypal_search.php');
    }

    public function search()
    {
        $finalData = $this->model->search();
        include('views/admin/paypal_search.php');
    }
}

<?php
class StoreRedirectSearchController
{
    protected $model;

    public function __construct()
    {
        $this->model = new StoreRedirectSearch();
    }

    public function index()
    {
        include('views/admin/store_redirect_search.php');
    }

    public function search()
    {
        $finalData = $this->model->search();
        include('views/admin/store_redirect_search.php');
    }
}

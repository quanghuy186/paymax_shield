<?php
class BalanceChangeController
{
    protected $model;

    public function __construct()
    {
        $this->model = new BalanceChange();
    }

    public function index()
    {
        $balanceChanges = $this->model->all();
        include('views/admin/balance_change.php');
    }

    public function search()
    {
        if (isset($_GET['from_date_balance']) && isset($_GET['to_date_balance'])) {
            $from_date = isset($_GET['from_date_balance']) ? $_GET['from_date_balance'] : null;
            $to_date = isset($_GET['to_date_balance']) ? $_GET['to_date_balance'] : null;
            $balance_search_paypal_email = isset($_GET['balance_search_paypal_email']) ? $_GET['balance_search_paypal_email'] : null;

            $balanceChanges = $this->model->search_balance_changes($from_date, $to_date, $balance_search_paypal_email);
            include('views/admin/balance_change.php');
        }
    }
}
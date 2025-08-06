<?php
 class HomeController{
    protected $model;
    protected $redirect;
    protected $store;

    public function __construct()
    {
        $this->model = new Account();
        $this->redirect = new Redirect();
        $this->store = new Domain();
    }

    // public function index() {
    //     $status = $this->model->all();
    //     $stores = $this->store->all();
    //     $results = $this->model->report();
        
    //     $completed = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $onHold = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $pending = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $refunded = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0]; // Handle refunded status
    
    //     foreach ($results as $result) {
    //         switch ($result['status']) {
    //             case 1: // Complete
    //                 $completed['total_count'] = $result['total_count'];
    //                 $completed['total_amount'] = $result['total_amount'];
    //                 $completed['total_order'] = $result['total_order'];
    //                 break;
    //             case 2: // On Hold
    //                 $onHold['total_count'] = $result['total_count'];
    //                 $onHold['total_amount'] = $result['total_amount'];
    //                 $onHold['total_order'] = $result['total_order'];
    //                 break;
    //             case 3: // Pending
    //                 $pending['total_count'] = $result['total_count'];
    //                 $pending['total_amount'] = $result['total_amount'];
    //                 $pending['total_order'] = $result['total_order'];
    //                 break;
    //             case 4: // Refunded
    //                 $refunded['total_count'] = $result['total_count'];
    //                 $refunded['total_amount'] = $result['total_amount'];
    //                 $refunded['total_order'] = $result['total_order'];
    //                 break;
    //         }
    //     }
        
    //     $total_amount_all_statuses = $completed['total_amount'] + $onHold['total_amount'] + $pending['total_amount'] + $refunded['total_amount'];
    //     $total_order_id = $completed['total_order'];
    
    //     $last7Days = [];
    //     $currentDate = new DateTime();
    //     for ($i = 0; $i < 7; $i++) {
    //         $date = clone $currentDate;
    //         $date->modify("-$i day");
    //         $last7Days[] = $date->format('Y-m-d');
    //     }
    
    //     $data = $this->model->chart();
        
    //     // Prepare chart data
    //     $chartData = [
    //         'labels' => [],
    //         'total_amount' => [],
    //         'transaction_count' => [],
    //         'transaction_count_complete' => [],
    //         'transaction_count_on_hold' => [],
    //         'transaction_count_pending' => [],
    //         'transaction_count_refunded' => [],
    //         'total_amount_complete' => [],
    //         'total_amount_on_hold' => [],
    //         'total_amount_pending' => [],
    //         'total_amount_refunded' => [] // Add data for refunded status
    //     ];
    
    //     foreach ($data as $entry) {
    //         $chartData['labels'][] = $entry['date'];
    //         $chartData['total_amount'][] = $entry['total_amount'];
    //         $chartData['transaction_count'][] = $entry['transaction_count'];
    //         $chartData['transaction_count_complete'][] = $entry['transaction_count_complete'] ?? 0;
    //         $chartData['transaction_count_on_hold'][] = $entry['transaction_count_on_hold'] ?? 0;
    //         $chartData['transaction_count_pending'][] = $entry['transaction_count_pending'] ?? 0;
    //         $chartData['transaction_count_refunded'][] = $entry['transaction_count_refunded'] ?? 0;
    //         $chartData['total_amount_complete'][] = $entry['total_amount_complete'] ?? 0;
    //         $chartData['total_amount_on_hold'][] = $entry['total_amount_on_hold'] ?? 0;
    //         $chartData['total_amount_pending'][] = $entry['total_amount_pending'] ?? 0;
    //         $chartData['total_amount_refunded'][] = $entry['total_amount_refunded'] ?? 0;
    //     }

        
        
    //     include('views/home.php');
    // }

    public function index() {
        $status = $this->model->all();
        $stores = $this->store->all();
        $results = $this->model->report();
        
        $completed = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $onHold = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $pending = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $refunded = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $processing = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0]; // Thêm trạng thái Processing
    
        foreach ($results as $result) {
            switch ($result['status']) {
                case 1: // Complete
                    $completed['total_count'] = $result['total_count'];
                    $completed['total_amount'] = $result['total_amount'];
                    $completed['total_order'] = $result['total_order'];
                    break;
                case 2: // On Hold
                    $onHold['total_count'] = $result['total_count'];
                    $onHold['total_amount'] = $result['total_amount'];
                    $onHold['total_order'] = $result['total_order'];
                    break;
                case 3: // Pending
                    $pending['total_count'] = $result['total_count'];
                    $pending['total_amount'] = $result['total_amount'];
                    $pending['total_order'] = $result['total_order'];
                    break;
                case 4: // Refunded
                    $refunded['total_count'] = $result['total_count'];
                    $refunded['total_amount'] = $result['total_amount'];
                    $refunded['total_order'] = $result['total_order'];
                    break;
                case 6: 
                    $processing['total_count'] = $result['total_count'];
                    $processing['total_amount'] = $result['total_amount'];
                    $processing['total_order'] = $result['total_order'];
                    break;
            }
        }
    
        $total_amount_all_statuses = $completed['total_amount'] + $onHold['total_amount'] + $pending['total_amount'] + $refunded['total_amount'] + $processing['total_amount'];
        $total_order_id = $completed['total_order'];
        
        $last7Days = [];
        $currentDate = new DateTime();
        for ($i = 0; $i < 7; $i++) {
            $date = clone $currentDate;
            $date->modify("-$i day");
            $last7Days[] = $date->format('Y-m-d');
        }
    
        $data = $this->model->chart();
        
        $chartData = [
            'labels' => [],
            'total_amount' => [],
            'transaction_count' => [],
            'transaction_count_complete' => [],
            'transaction_count_on_hold' => [],
            'transaction_count_pending' => [],
            'transaction_count_refunded' => [],
            'transaction_count_processing' => [], 
            'total_amount_complete' => [],
            'total_amount_on_hold' => [],
            'total_amount_pending' => [],
            'total_amount_refunded' => [],
            'total_amount_processing' => [] 
        ];
    
        foreach ($data as $entry) {
            $chartData['labels'][] = $entry['date'];
            $chartData['total_amount'][] = $entry['total_amount'];
            $chartData['transaction_count'][] = $entry['transaction_count'];
            $chartData['transaction_count_complete'][] = $entry['transaction_count_complete'] ?? 0;
            $chartData['transaction_count_on_hold'][] = $entry['transaction_count_on_hold'] ?? 0;
            $chartData['transaction_count_pending'][] = $entry['transaction_count_pending'] ?? 0;
            $chartData['transaction_count_refunded'][] = $entry['transaction_count_refunded'] ?? 0;
            $chartData['transaction_count_processing'][] = $entry['transaction_count_processing'] ?? 0; 
            $chartData['total_amount_complete'][] = $entry['total_amount_complete'] ?? 0;
            $chartData['total_amount_on_hold'][] = $entry['total_amount_on_hold'] ?? 0;
            $chartData['total_amount_pending'][] = $entry['total_amount_pending'] ?? 0;
            $chartData['total_amount_refunded'][] = $entry['total_amount_refunded'] ?? 0;
            $chartData['total_amount_processing'][] = $entry['total_amount_processing'] ?? 0; 
        }
        
        include('views/home.php');
    }
    
    public function this_month() {
        $status = $this->model->all();
        $stores = $this->store->all();
        $results = $this->model->report();
        
        $completed = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $onHold = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $pending = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $refunded = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $processing = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0]; // Processing status
        
        foreach ($results as $result) {
            switch ($result['status']) {
                case 1: // Complete
                    $completed['total_count'] = $result['total_count'];
                    $completed['total_amount'] = $result['total_amount'];
                    $completed['total_order'] = $result['total_order'];
                    break;
                case 2: // On Hold
                    $onHold['total_count'] = $result['total_count'];
                    $onHold['total_amount'] = $result['total_amount'];
                    $onHold['total_order'] = $result['total_order'];
                    break;
                case 3: // Pending
                    $pending['total_count'] = $result['total_count'];
                    $pending['total_amount'] = $result['total_amount'];
                    $pending['total_order'] = $result['total_order'];
                    break;
                case 4: // Refunded
                    $refunded['total_count'] = $result['total_count'];
                    $refunded['total_amount'] = $result['total_amount'];
                    $refunded['total_order'] = $result['total_order'];
                    break;
                case 6: // Processing
                    $processing['total_count'] = $result['total_count'];
                    $processing['total_amount'] = $result['total_amount'];
                    $processing['total_order'] = $result['total_order'];
                    break;
            }
        }
        
        $total_amount_all_statuses = $completed['total_amount'] + $onHold['total_amount'] + $pending['total_amount'] + $refunded['total_amount'] + $processing['total_amount']; // Include processing amount
        $total_order_id = $completed['total_order'];
        
        // Add processing status to this month's data
        $processing_this_month = [
            'total_count_this_month' => 0,
            'total_amount_this_month' => 0,
            'total_order_this_month' => 0
        ];
        
        $completed_this_month = [
            'total_count_this_month' => 0,
            'total_amount_this_month' => 0,
            'total_order_this_month' => 0
        ];
        $onHold_this_month = [
            'total_count_this_month' => 0,
            'total_amount_this_month' => 0,
            'total_order_this_month' => 0
        ];
        $pending_this_month = [
            'total_count_this_month' => 0,
            'total_amount_this_month' => 0,
            'total_order_this_month' => 0
        ];
        $refunded_this_month = [
            'total_count_this_month' => 0,
            'total_amount_this_month' => 0,
            'total_order_this_month' => 0
        ];
        
        $data_this_month = $this->model->chartThisMonth();
        
        $chartData_this_month = [
            'labels_this_month' => [],
            'total_amount_this_month' => [],
            'transaction_count_this_month' => [],
            'transaction_count_refunded_this_month' => [],
            'total_amount_refunded_this_month' => [],
            'total_amount_processing_this_month' => [], // Added for processing
            'transaction_count_processing_this_month' => [] // Added for processing
        ];
        
        foreach ($data_this_month as $entry) {
            $chartData_this_month['labels_this_month'][] = $entry['date'];
            $chartData_this_month['total_amount_this_month'][] = $entry['total_amount'] ?? 0;
            $chartData_this_month['transaction_count_this_month'][] = $entry['transaction_count'] ?? 0;
            $chartData_this_month['transaction_count_refunded_this_month'][] = $entry['transaction_count_refunded'] ?? 0;
            $chartData_this_month['total_amount_refunded_this_month'][] = $entry['total_amount_refunded'] ?? 0;
            $chartData_this_month['total_amount_processing_this_month'][] = $entry['total_amount_processing'] ?? 0; // Added for processing
            $chartData_this_month['transaction_count_processing_this_month'][] = $entry['transaction_count_processing'] ?? 0; // Added for processing
        }
        
        include('views/home.php');
    }

    // public function last_month(){
    //     $status = $this->model->all();
    //     $stores = $this->store->all();
    //     $results = $this->model->report();
        
    //     $completed = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $onHold = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $pending = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $refunded = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $processing = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0]; 
    
    //     foreach ($results as $result) {
    //         switch ($result['status']) {
    //             case 1: // Complete
    //                 $completed['total_count'] = $result['total_count'];
    //                 $completed['total_amount'] = $result['total_amount'];
    //                 $completed['total_order'] = $result['total_order'];
    //                 break;
    //             case 2: // On Hold
    //                 $onHold['total_count'] = $result['total_count'];
    //                 $onHold['total_amount'] = $result['total_amount'];
    //                 $onHold['total_order'] = $result['total_order'];
    //                 break;
    //             case 3: // Pending
    //                 $pending['total_count'] = $result['total_count'];
    //                 $pending['total_amount'] = $result['total_amount'];
    //                 $pending['total_order'] = $result['total_order'];
    //                 break;
    //             case 4: // Refunded
    //                 $refunded['total_count'] = $result['total_count'];
    //                 $refunded['total_amount'] = $result['total_amount'];
    //                 $refunded['total_order'] = $result['total_order'];
    //                 break;
    //             case 6: 
    //                 $processing['total_count'] = $result['total_count'];
    //                 $processing['total_amount'] = $result['total_amount'];
    //                 $processing['total_order'] = $result['total_order'];
    //                 break;
    //         }
    //     }
    
    //     $total_amount_all_statuses = $completed['total_amount'] + $onHold['total_amount'] + $pending['total_amount'] + $refunded['total_amount'] + $processing['total_amount'];
    //     $total_order_id = $completed['total_order'];
    
    //     // Initialize variables for last month
    //     $completed_last_month = [
    //         'total_count_last_month' => 0,
    //         'total_amount_last_month' => 0,
    //         'total_order_last_month' => 0
    //     ];
    //     $onHold_last_month = [
    //         'total_count_last_month' => 0,
    //         'total_amount_last_month' => 0,
    //         'total_order_last_month' => 0
    //     ];
    //     $pending_last_month = [
    //         'total_count_last_month' => 0,
    //         'total_amount_last_month' => 0,
    //         'total_order_last_month' => 0
    //     ];
    //     $refunded_last_month = [ // Added for refunded transactions
    //         'total_count_last_month' => 0,
    //         'total_amount_last_month' => 0,
    //         'total_order_last_month' => 0
    //     ];
    
    //     $data_last_month = $this->model->chartLastMonth();
    
    //     $chartData_last_month = [
    //         'labels_last_month' => [],
    //         'total_amount_last_month' => [],
    //         'transaction_count_last_month' => [],
    //         'transaction_count_refunded_last_month' => [], // Added
    //         'total_amount_refunded_last_month' => [] // Added
    //     ];
    
    //     foreach ($data_last_month as $entry) {
    //         $chartData_last_month['labels_last_month'][] = $entry['date'];
    //         $chartData_last_month['total_amount_last_month'][] = $entry['total_amount'] ?? 0;
    //         $chartData_last_month['transaction_count_last_month'][] = $entry['transaction_count'] ?? 0;
    //         $chartData_last_month['transaction_count_refunded_last_month'][] = $entry['transaction_count_refunded'] ?? 0; // Added for refunded count
    //         $chartData_last_month['total_amount_refunded_last_month'][] = $entry['total_amount_refunded'] ?? 0; // Added for refunded amount
    //     }
    
    //     include('views/home.php');
    // }

    public function last_month() {
        $status = $this->model->all();
        $stores = $this->store->all();
        $results = $this->model->report();
        
        $completed = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $onHold = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $pending = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $refunded = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $processing = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0]; // Processing added
        
        foreach ($results as $result) {
            switch ($result['status']) {
                case 1: // Complete
                    $completed['total_count'] = $result['total_count'];
                    $completed['total_amount'] = $result['total_amount'];
                    $completed['total_order'] = $result['total_order'];
                    break;
                case 2: // On Hold
                    $onHold['total_count'] = $result['total_count'];
                    $onHold['total_amount'] = $result['total_amount'];
                    $onHold['total_order'] = $result['total_order'];
                    break;
                case 3: // Pending
                    $pending['total_count'] = $result['total_count'];
                    $pending['total_amount'] = $result['total_amount'];
                    $pending['total_order'] = $result['total_order'];
                    break;
                case 4: // Refunded
                    $refunded['total_count'] = $result['total_count'];
                    $refunded['total_amount'] = $result['total_amount'];
                    $refunded['total_order'] = $result['total_order'];
                    break;
                case 6: // Processing added
                    $processing['total_count'] = $result['total_count'];
                    $processing['total_amount'] = $result['total_amount'];
                    $processing['total_order'] = $result['total_order'];
                    break;
            }
        }
    
        $total_amount_all_statuses = $completed['total_amount'] + $onHold['total_amount'] + $pending['total_amount'] + $refunded['total_amount'] + $processing['total_amount'];
        $total_order_id = $completed['total_order'];
    
        // Initialize variables for last month
        $completed_last_month = [
            'total_count_last_month' => 0,
            'total_amount_last_month' => 0,
            'total_order_last_month' => 0
        ];
        $onHold_last_month = [
            'total_count_last_month' => 0,
            'total_amount_last_month' => 0,
            'total_order_last_month' => 0
        ];
        $pending_last_month = [
            'total_count_last_month' => 0,
            'total_amount_last_month' => 0,
            'total_order_last_month' => 0
        ];
        $refunded_last_month = [
            'total_count_last_month' => 0,
            'total_amount_last_month' => 0,
            'total_order_last_month' => 0
        ];
        $processing_last_month = [ // Added for processing transactions
            'total_count_last_month' => 0,
            'total_amount_last_month' => 0,
            'total_order_last_month' => 0
        ];
    
        $data_last_month = $this->model->chartLastMonth();
    
        $chartData_last_month = [
            'labels_last_month' => [],
            'total_amount_last_month' => [],
            'transaction_count_last_month' => [],
            'transaction_count_refunded_last_month' => [], // Added for refunded count
            'total_amount_refunded_last_month' => [], // Added for refunded amount
            'transaction_count_processing_last_month' => [], // Added for processing count
            'total_amount_processing_last_month' => [] // Added for processing amount
        ];
    
        foreach ($data_last_month as $entry) {
            $chartData_last_month['labels_last_month'][] = $entry['date'];
            $chartData_last_month['total_amount_last_month'][] = $entry['total_amount'] ?? 0;
            $chartData_last_month['transaction_count_last_month'][] = $entry['transaction_count'] ?? 0;
            $chartData_last_month['transaction_count_refunded_last_month'][] = $entry['transaction_count_refunded'] ?? 0;
            $chartData_last_month['total_amount_refunded_last_month'][] = $entry['total_amount_refunded'] ?? 0;
            $chartData_last_month['transaction_count_processing_last_month'][] = $entry['transaction_count_processing'] ?? 0; // Added for processing
            $chartData_last_month['total_amount_processing_last_month'][] = $entry['total_amount_processing'] ?? 0; // Added for processing
        }
    
        include('views/home.php');
    }
    
    
    
    // public function year() {
    //     $status = $this->model->all();
    //     $stores = $this->store->all();
    //     $results = $this->model->report();
        
    //     $completed = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $onHold = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $pending = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $refunded = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
    //     $processing = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0]; // Thêm trạng thái Processing
    
    //     foreach ($results as $result) {
    //         switch ($result['status']) {
    //             case 1: // Complete
    //                 $completed['total_count'] = $result['total_count'];
    //                 $completed['total_amount'] = $result['total_amount'];
    //                 $completed['total_order'] = $result['total_order'];
    //                 break;
    //             case 2: // On Hold
    //                 $onHold['total_count'] = $result['total_count'];
    //                 $onHold['total_amount'] = $result['total_amount'];
    //                 $onHold['total_order'] = $result['total_order'];
    //                 break;
    //             case 3: // Pending
    //                 $pending['total_count'] = $result['total_count'];
    //                 $pending['total_amount'] = $result['total_amount'];
    //                 $pending['total_order'] = $result['total_order'];
    //                 break;
    //             case 4: // Refunded
    //                 $refunded['total_count'] = $result['total_count'];
    //                 $refunded['total_amount'] = $result['total_amount'];
    //                 $refunded['total_order'] = $result['total_order'];
    //                 break;
    //             case 6: 
    //                 $processing['total_count'] = $result['total_count'];
    //                 $processing['total_amount'] = $result['total_amount'];
    //                 $processing['total_order'] = $result['total_order'];
    //                 break;
    //         }
    //     }
    
    //     $total_amount_all_statuses = $completed['total_amount'] + $onHold['total_amount'] + $pending['total_amount'] + $refunded['total_amount'] + $processing['total_amount'];
    //     $total_order_id = $completed['total_order'];
    
    //     // Initialize variables for this year
    //     $completed_this_year = [
    //         'total_count_this_year' => 0,
    //         'total_amount_this_year' => 0,
    //         'total_order_this_year' => 0
    //     ];
    //     $onHold_this_year = [
    //         'total_count_this_year' => 0,
    //         'total_amount_this_year' => 0,
    //         'total_order_this_year' => 0
    //     ];
    //     $pending_this_year = [
    //         'total_count_this_year' => 0,
    //         'total_amount_this_year' => 0,
    //         'total_order_this_year' => 0
    //     ];
    //     $refunded_this_year = [ // Added for refunded transactions
    //         'total_count_this_year' => 0,
    //         'total_amount_this_year' => 0,
    //         'total_order_this_year' => 0
    //     ];
    
    //     $data_this_year = $this->model->chartYear();
    
    //     $chartData_this_year = [
    //         'labels_this_year' => [],
    //         'total_amount_this_year' => [],
    //         'total_amount_complete_this_year' => [],
    //         'total_amount_refunded_this_year' => [], // Added for refunded
    //         'transaction_count_this_year' => [],
    //         'transaction_count_refunded_this_year' => [] // Added for refunded
    //     ];
    
    //     foreach ($data_this_year as $entry) {
    //         $chartData_this_year['labels_this_year'][] = $entry['month'];
    //         $chartData_this_year['total_amount_this_year'][] = $entry['total_amount'] ?? 0;
    //         $chartData_this_year['total_amount_complete_this_year'][] = $entry['total_amount_complete'] ?? 0;
    //         $chartData_this_year['total_amount_refunded_this_year'][] = $entry['total_amount_refunded'] ?? 0; // Added for refunded amount
    //         $chartData_this_year['transaction_count_this_year'][] = $entry['transaction_count'] ?? 0;
    //         $chartData_this_year['transaction_count_refunded_this_year'][] = $entry['transaction_count_refunded'] ?? 0; // Added for refunded count
    //     }
    
    //     include('views/home.php');
    // }

    public function year() {
        $status = $this->model->all();
        $stores = $this->store->all();
        $results = $this->model->report();
        
        $completed = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $onHold = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $pending = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $refunded = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0];
        $processing = ['total_count' => 0, 'total_amount' => 0, 'total_order' => 0]; // Added Processing status
    
        foreach ($results as $result) {
            switch ($result['status']) {
                case 1: // Complete
                    $completed['total_count'] = $result['total_count'];
                    $completed['total_amount'] = $result['total_amount'];
                    $completed['total_order'] = $result['total_order'];
                    break;
                case 2: // On Hold
                    $onHold['total_count'] = $result['total_count'];
                    $onHold['total_amount'] = $result['total_amount'];
                    $onHold['total_order'] = $result['total_order'];
                    break;
                case 3: // Pending
                    $pending['total_count'] = $result['total_count'];
                    $pending['total_amount'] = $result['total_amount'];
                    $pending['total_order'] = $result['total_order'];
                    break;
                case 4: // Refunded
                    $refunded['total_count'] = $result['total_count'];
                    $refunded['total_amount'] = $result['total_amount'];
                    $refunded['total_order'] = $result['total_order'];
                    break;
                case 6: // Processing
                    $processing['total_count'] = $result['total_count'];
                    $processing['total_amount'] = $result['total_amount'];
                    $processing['total_order'] = $result['total_order'];
                    break;
            }
        }
    
        $total_amount_all_statuses = $completed['total_amount'] + $onHold['total_amount'] + $pending['total_amount'] + $refunded['total_amount'] + $processing['total_amount'];
        $total_order_id = $completed['total_order'];
    
        // Initialize variables for this year
        $completed_this_year = [
            'total_count_this_year' => 0,
            'total_amount_this_year' => 0,
            'total_order_this_year' => 0
        ];
        $onHold_this_year = [
            'total_count_this_year' => 0,
            'total_amount_this_year' => 0,
            'total_order_this_year' => 0
        ];
        $pending_this_year = [
            'total_count_this_year' => 0,
            'total_amount_this_year' => 0,
            'total_order_this_year' => 0
        ];
        $refunded_this_year = [
            'total_count_this_year' => 0,
            'total_amount_this_year' => 0,
            'total_order_this_year' => 0
        ];
        $processing_this_year = [ // Added Processing for this year
            'total_count_this_year' => 0,
            'total_amount_this_year' => 0,
            'total_order_this_year' => 0
        ];
    
        $data_this_year = $this->model->chartYear();
    
        $chartData_this_year = [
            'labels_this_year' => [],
            'total_amount_this_year' => [],
            'total_amount_complete_this_year' => [],
            'total_amount_refunded_this_year' => [],
            'total_amount_processing_this_year' => [], // Added for processing amount
            'transaction_count_this_year' => [],
            'transaction_count_refunded_this_year' => [],
            'transaction_count_processing_this_year' => [] // Added for processing count
        ];
    
        foreach ($data_this_year as $entry) {
            $chartData_this_year['labels_this_year'][] = $entry['month'];
            $chartData_this_year['total_amount_this_year'][] = $entry['total_amount'] ?? 0;
            $chartData_this_year['total_amount_complete_this_year'][] = $entry['total_amount_complete'] ?? 0;
            $chartData_this_year['total_amount_refunded_this_year'][] = $entry['total_amount_refunded'] ?? 0;
            $chartData_this_year['total_amount_processing_this_year'][] = $entry['total_amount_processing'] ?? 0; // Added for processing amount
            $chartData_this_year['transaction_count_this_year'][] = $entry['transaction_count'] ?? 0;
            $chartData_this_year['transaction_count_refunded_this_year'][] = $entry['transaction_count_refunded'] ?? 0;
            $chartData_this_year['transaction_count_processing_this_year'][] = $entry['transaction_count_processing'] ?? 0; // Added for processing count
        }
    
        include('views/home.php');
    }
    
 }
<?php
include('views/layouts/head.php');
?>

<style>
.number_stats {
    font-size: 18px;
}

.txt_stats {
    float: right;
    font-size: 14px;
    line-height: 25px;
    height: 25px;
}

.amout_stats {
    font-size: 20px;
}

.tem_pro .card-header {
    padding: 10px !important;
}
</style>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php
            include('views/layouts/nav.php');
      ?>
        <?php
            include('views/layouts/sidebar.php');
            $currentDate = date('d/m/Y');
           
        ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0 text-success">Today - <?php  echo $currentDate; ?></h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Dashboard
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- report -->
                <div class="container-fluid">
                    <div class="tem_pro">
                        <div class="row fw-bold">
                            <div class="col-md-4">
                                <div class="card text-white bg-success mb-4">
                                    <div class="card-header">
                                        <span class="number_stats amount_stats">
                                            $<?php 
                                                $total_amount_completed = isset($completed['total_amount']) ? $completed['total_amount'] : 0;
                                                $total_amount_processing = isset($processing['total_amount']) ? $processing['total_amount'] : 0;
                                                $total_amount = $total_amount_completed + $total_amount_processing;
                                                echo ($total_amount); 
                                            ?>

                                            <span class="txt_stats" style="height: 30px; line-height: 30px;"> money
                                                in</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card text-white bg-primary mb-2">
                                    <div class="card-header">
                                        <span class="number_stats ">
                                            $<?php echo isset($completed['total_amount']) ? number_format($completed['total_amount']) : '0'; ?>
                                        </span>

                                        <span class="txt_stats">
                                            <?php echo isset($completed['total_count']) ? number_format($completed['total_count']) : '0'; ?>
                                            orders</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div style="background-color: #C6E1C6;" class="card text-white mb-2">
                                    <div class="card-header">
                                        <span style="color: #5b841b" class="number_stats">
                                            $<?php echo isset($processing['total_amount']) ? number_format($processing['total_amount']) : '0'; ?>
                                        </span>

                                        <span style="color: #5b841b;" class="txt_stats">
                                            <?php echo isset($processing['total_count']) ? number_format($processing['total_count']) : '0'; ?>
                                            orders</span>
                                    </div>
                                </div>
                            </div>


                            <!-- total amount -->
                            <div class="col-md-4">
                                <div class="card text-white bg-warning mb-2">
                                    <div class="card-header">
                                        <span
                                            class="number_stats">$<?php echo isset($onHold['total_amount']) ? $onHold['total_amount'] : '0'; ?></span>
                                        <span class="txt_stats">
                                            <?php echo isset($onHold['total_count']) ? $onHold['total_count'] : '0'; ?>
                                            orders
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card text-white bg-secondary mb-2">
                                    <div class="card-header">
                                        <span
                                            class="number_stats">$<?php echo isset($pending['total_amount']) ? $pending['total_amount'] : '0'; ?></span>
                                        <span class="txt_stats">
                                            <?php echo isset($pending['total_count']) ? $pending['total_count'] : '0'; ?>
                                            orders
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card text-white bg-danger mb-2">
                                    <div class="card-header">
                                        <span
                                            class="number_stats">$<?php echo isset($refunded['total_amount']) ? $refunded['total_amount'] : '0'; ?>
                                        </span>

                                        <span class="txt_stats">
                                            <?php echo isset($refunded['total_count']) ? $refunded['total_count'] : '0'; ?>
                                            orders
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2>Search by date</h2>
                    <form action="index.php?c=home&a=index" method="GET">
                        <?php
                            $endOfPeriod = date('Y-m-d');
                            $startOfPeriod = date('Y-m-d', strtotime('-6 days', strtotime($endOfPeriod)));
                        ?>
                        <input type="hidden" name="c" value="home">
                        <input type="hidden" name="a" value="index">

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="fromDateSelect" class="form-label">From Date</label>
                                    <input name="start_date" type="date" class="form-control" id="fromDateSelect"
                                        value="<?php echo htmlspecialchars(isset($_GET['start_date']) ? $_GET['start_date'] : $startOfPeriod); ?>" />
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="toDateSelect" class="form-label">To Date</label>
                                    <input name="end_date" type="date" class="form-control" id="toDateSelect"
                                        value="<?php echo htmlspecialchars(isset($_GET['end_date']) ? $_GET['end_date'] : $endOfPeriod); ?>" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="row mb-3">
                                    <div class="col-12 mb-3">
                                        <label for="citySelect" class="form-label">Select site</label>
                                        <select class="form-select form-select" name="store_id" id="citySelect">
                                            <option value="">Select All Site</option>
                                            <?php
                                            $selected_store_id = isset($_GET['store_id']) ? $_GET['store_id'] : '';
                                                foreach($stores as $item) {
                                                    $selected = ($selected_store_id == $item['id']) ? 'selected' : '';
                                            ?>
                                            <option value="<?php echo htmlspecialchars($item['id']); ?>"
                                                <?php echo $selected; ?>>
                                                <?php echo htmlspecialchars($item['domain_name']); ?>
                                            </option>
                                            <?php
                                            }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary w-100">Submit</button>
                            </div>
                        </div>

                    </form>

                    <!-- data last 7 day -->

                    <?php
                                $dates = array();
                                $total_amount = array(); 
                                $transaction_count_on_hold = array(); 
                                $transaction_count_complete = array(); 
                                $transaction_count = array(); 
                                $transaction_count_pending = array(); 
                                $transaction_count_processing = array(); 

                                $total_amount_complete = array(); 
                                $total_amount_on_hold = array(); 
                                $transaction_count_refunded = array(); 
                                $total_amount_refunded = array(); 
                                $total_amount_pending = array(); 
                                $total_amount_completed = array(); 
                                $total_amount_processing = array(); 

                                $total_amount_processing_complete = array(); 
                                $transaction_count_processing_complete = array(); 

                                if (isset($data) && is_array($data)) {
                                    foreach ($data as $item) {
                                        $total_amount_processing_complete[] = 
                                        (isset($item['total_amount_processing']) ? $item['total_amount_processing'] : 0) +
                                        (isset($item['total_amount_complete']) ? $item['total_amount_complete'] : 0);

                                        $transaction_count_processing_complete[] = 
                                        (isset($item['transaction_count_processing']) ? $item['transaction_count_processing'] : 0) +
                                        (isset($item['transaction_count_complete']) ? $item['transaction_count_complete'] : 0);


                                        $dates[] = isset($item['date']) ? $item['date'] : '';
                                        $total_amount[] = isset($item['total_amount']) ? $item['total_amount'] : 0;
                                        $transaction_count_on_hold[] = isset($item['transaction_count_on_hold']) ? $item['transaction_count_on_hold'] : 0;
                                        $transaction_count_complete[] = isset($item['transaction_count_complete']) ? $item['transaction_count_complete'] : 0;
                                        $transaction_count_pending[] = isset($item['transaction_count_pending']) ? $item['transaction_count_pending'] : 0;
                                        $total_amount_complete[] = isset($item['total_amount_complete']) ? $item['total_amount_complete'] : 0;
                                        $transaction_count_processing[] = isset($item['transaction_count_processing']) ? $item['transaction_count_processing'] : 0;

                                        $transaction_count_refunded[] = isset($item['transaction_count_refund']) ? $item['transaction_count_refund'] : 0;
                                        $total_amount_on_hold[] = isset($item['total_amount_on_hold']) ? $item['total_amount_on_hold'] : 0;
                                        $total_amount_refunded[] = isset($item['total_amount_refunded']) ? $item['total_amount_refunded'] : 0;
                                        $total_amount_pending[] = isset($item['total_amount_pending']) ? $item['total_amount_pending'] : 0; // Total amount for pending
                                        $total_amount_completed[] = isset($item['total_amount_complete']) ? $item['total_amount_complete'] : 0;
                                        $total_amount_processing[] = isset($item['total_amount_processing']) ? $item['total_amount_processing'] : 0;
                                        $transaction_count[] = isset($item['transaction_count_complete']) ? $item['transaction_count_complete'] : 0;
                                    }

                                    $total_transaction_count_on_hold = array_sum($transaction_count_on_hold);
                                    $transaction_count_complete = array_sum($transaction_count_complete);
                                    $transaction_count_pending = array_sum($transaction_count_pending);
                                    $total_amount_complete = array_sum($total_amount_complete);
                                    $transaction_count_refunded = array_sum($transaction_count_refunded); 
                                    $transaction_count_processing = array_sum($transaction_count_processing);
                                    
                                    $total_amount_processing_complete_sum = array_sum($total_amount_processing_complete);
                                    $total_amount_processing_complete_json = json_encode($total_amount_processing_complete);
                                    $transaction_count_processing_complete_json = json_encode($transaction_count_processing_complete);
                                    
                                    $total_amount_on_hold = array_sum($total_amount_on_hold); // Total amount on hold
                                    $total_amount_refunded = array_sum($total_amount_refunded); // Total refunded amount
                                    $total_amount_pending = array_sum($total_amount_pending); // Total pending amount
                                    $total_amount_processing = array_sum($total_amount_processing); // Total pending amount

                                    $dates_json = json_encode($dates);
                                    $total_amount_json = json_encode($total_amount_completed);
                                    $transaction_count_on_hold_json = json_encode($transaction_count_on_hold);
                                    $transaction_count_json = json_encode($transaction_count);
                                    $transaction_count_refunded_json = json_encode($transaction_count_refunded); // Refunded count JSON
                                    $total_amount_refunded_json = json_encode($total_amount_refunded); // Refunded amount JSON
                                    $total_amount_on_hold_json = json_encode($total_amount_on_hold); // On hold amount JSON
                                    $total_amount_pending_json = json_encode($total_amount_pending); // Pending amount JSON
                                } else {
                                    $dates_json = json_encode([]);
                                    $total_amount_json = json_encode([]);
                                    $transaction_count_on_hold_json = json_encode([]);
                                    $transaction_count_json = json_encode([]);
                                    $transaction_count_refunded_json = json_encode([]); // Refunded count JSON
                                    $total_amount_refunded_json = json_encode([]); // Refunded amount JSON
                                    $total_amount_on_hold_json = json_encode([]); // On hold amount JSON
                                    $total_amount_pending_json = json_encode([]); // Pending amount JSON
                                    $transaction_count_processing_complete_json = json_encode([]); 
                                    $total_amount_processing_complete_json = json_encode([]);

                                    $transaction_count_processing = 0;
                                    $total_transaction_count_on_hold = 0;
                                    $transaction_count_complete = 0;
                                    $transaction_count_pending = 0;
                                    $total_amount_complete = 0;
                                    $transaction_count_refunded = 0; // Default for refunded count
                                    $total_amount_refunded = 0; // Default for refunded amount
                                    $total_amount_on_hold = 0; // Default for on hold amount
                                    $total_amount_pending = 0; // Default for pending amount
                                }
                    ?>
                    <!-- end ------------------- -->

                    <!--data this month -->

                    <?php
                        $dates_this_month = array();
                        $transaction_count_on_hold_this_month = array(); 
                        $transaction_count_complete_this_month = array(); 
                        $transaction_count_pending_this_month = array(); 
                        $transaction_count_refunded_this_month = array();
                        $transaction_count_processing_this_month = array();
                        $transaction_processing_complete_this_month = array(); 
                        
                        $total_amount_processing_complete_this_month = array(); 
                        $total_amount_this_month = array(); 
                        $total_amount_complete_this_month = array();
                        $total_amount_refunded_this_month = array();
                        $total_amount_on_hold_this_month = array(); 
                        $total_amount_pending_this_month = array();
                        $total_amount_processing_this_month = array(); 
                        if (isset($data_this_month) && is_array($data_this_month)) {
                            foreach ($data_this_month as $item) {
                                $total_amount_processing_complete_this_month[] = 
                                        (isset($item['total_amount_processing']) ? $item['total_amount_processing'] : 0) +
                                        (isset($item['total_amount_complete']) ? $item['total_amount_complete'] : 0);

                                $transaction_processing_complete_this_month[] = 
                                        (isset($item['transaction_count_processing']) ? $item['transaction_count_processing'] : 0) +
                                        (isset($item['transaction_count_complete']) ? $item['transaction_count_complete'] : 0);

                                $dates_this_month[] = isset($item['date']) ? $item['date'] : '';
                                $transaction_count_on_hold_this_month[] = isset($item['transaction_count_on_hold']) ? (int)$item['transaction_count_on_hold'] : 0;
                                $transaction_count_complete_this_month[] = isset($item['transaction_count_complete']) ? (int)$item['transaction_count_complete'] : 0;
                                $transaction_count_pending_this_month[] = isset($item['transaction_count_pending']) ? (int)$item['transaction_count_pending'] : 0;
                                $transaction_count_refunded_this_month[] = isset($item['transaction_count_refunded']) ? (int)$item['transaction_count_refunded'] : 0; 
                                $transaction_count_this_month[] = isset($item['transaction_count']) ? (int)$item['transaction_count'] : 0;
                                $transaction_count_processing_this_month[] = isset($item['transaction_count_processing']) ? (int)$item['transaction_count_processing'] : 0; 
                                
                                
                                $total_amount_this_month[] = isset($item['total_amount_complete']) ? (float)$item['total_amount_complete'] : 0;
                                $total_amount_complete_this_month[] = isset($item['total_amount_complete']) ? (float)$item['total_amount_complete'] : 0;
                                $total_amount_pending_this_month[] = isset($item['total_amount_pending']) ? (float)$item['total_amount_pending'] : 0;
                                $total_amount_refunded_this_month[] = isset($item['total_amount_refunded']) ? (float)$item['total_amount_refunded'] : 0; 
                                $total_amount_on_hold_this_month[] = isset($item['total_amount_on_hold']) ? (float)$item['total_amount_on_hold'] : 0; 
                                $total_amount_processing_this_month[] = isset($item['total_amount_processing']) ? (float)$item['total_amount_processing'] : 0; 
                            }
                            
                            $total_transaction_count_on_hold_this_month = array_sum($transaction_count_on_hold_this_month);
                            $total_transaction_count_complete_this_month = array_sum($transaction_count_complete_this_month);
                            $total_transaction_count_pending_this_month = array_sum($transaction_count_pending_this_month);
                            $total_amount_complete_this_month = array_sum($total_amount_complete_this_month);
                            $total_transaction_count_refunded_this_month = array_sum($transaction_count_refunded_this_month); 
                            $total_transaction_count_processing_this_month = array_sum($transaction_count_processing_this_month); 
                            
                            $total_amount_refunded_this_month = array_sum($total_amount_refunded_this_month); 
                            $total_amount_on_hold_this_month = array_sum($total_amount_on_hold_this_month); 
                            $total_amount_processing_this_month = array_sum($total_amount_processing_this_month); 
                            $total_amount_pending_this_month = array_sum($total_amount_pending_this_month); 
                            
                            $transaction_count_processing_complete_this_month_json = json_encode($transaction_processing_complete_this_month);
                            $total_amount_processing_complete_this_month_json = json_encode($total_amount_processing_complete_this_month);
                            $dates_json_this_month = json_encode($dates_this_month);
                            $total_amount_json_this_month = json_encode($total_amount_this_month);
                            $transaction_count_on_hold_json_this_month = json_encode($transaction_count_on_hold_this_month);
                            $transaction_count_json_this_month = json_encode($transaction_count_complete_this_month);
                            $transaction_count_refunded_json_this_month = json_encode($transaction_count_refunded_this_month); 
                            $total_amount_refunded_json_this_month = json_encode($total_amount_refunded_this_month); 
                        } else {
                            $dates_json_this_month = json_encode([]);
                            $total_amount_json_this_month = json_encode([]);
                            $transaction_count_on_hold_json_this_month = json_encode([]);
                            $transaction_count_json_this_month = json_encode([]);
                            $transaction_count_refunded_json_this_month = json_encode([]); 
                            $total_amount_refunded_json_this_month = json_encode([]); // Refunded amount JSON
                            $transaction_count_processing_complete_this_month_json = json_encode([]);
                            $total_amount_processing_complete_this_month_json = json_encode([]);

                            $total_transaction_count_on_hold_this_month = 0;
                            $total_transaction_count_complete_this_month = 0;
                            $total_transaction_count_pending_this_month = 0;
                            $total_amount_complete_this_month = 0;
                            $total_transaction_count_refunded_this_month = 0; // Default for refunded count
                            $total_amount_refunded_this_month = 0; // Default for refunded amount
                        }
                    ?>

                    <!-- last month -->
                    <?php
                        $dates_last_month = array();
                        $total_amount_complete_last_month = array(); 
                        $transaction_count_on_hold_last_month = array(); 
                        $transaction_count_complete_last_month = array(); 
                        $transaction_count_last_month = array(); 
                        $transaction_count_pending_last_month = array(); 
                        $transaction_count_refunded_last_month = array();
                        $transaction_count_processing_last_month = array();
                        $transaction_processing_complete_last_month = array(); 
                        
                        $total_amount_processing_complete_last_month = array(); 
                        $total_amount_processing_last_month =array();
                        $total_amount_completed_last_month = array();
                        $total_order_completed_last_month = array();
                        $total_transaction_count_pending_last_month = array();
                        $total_transaction_count_on_hold_last_month = array();  
                        $total_amount_refunded_last_month = array();
                        $total_amount_pending_last_month =array();
                        $total_amount_on_hold_last_month =array();
                        $total_amount_refunded_last_month =array();

                        if (isset($data_last_month) && is_array($data_last_month)) {
                            foreach ($data_last_month as $item) {
                                $dates_last_month[] = isset($item['date']) ? $item['date'] : '';
                                $transaction_count_on_hold_last_month[] = isset($item['transaction_count_on_hold']) ? (int)$item['transaction_count_on_hold'] : 0;
                                $transaction_count_complete_last_month[] = isset($item['transaction_count_complete']) ? (int)$item['transaction_count_complete'] : 0;
                                $transaction_count_pending_last_month[] = isset($item['transaction_count_pending']) ? (int)$item['transaction_count_pending'] : 0;
                                $transaction_count_last_month[] = isset($item['transaction_count_complete']) ? (int)$item['transaction_count_complete'] : 0;
                                $transaction_count_processing_last_month[] = isset($item['transaction_count_processing']) ? (float)$item['transaction_count_processing'] : 0;
                                $total_amount_processing_complete_last_month[] = 
                                (isset($item['total_amount_processing']) ? $item['total_amount_processing'] : 0) +
                                (isset($item['total_amount_complete']) ? $item['total_amount_complete'] : 0);

                                $transaction_processing_complete_last_month[] = 
                                (isset($item['transaction_count_processing']) ? $item['transaction_count_processing'] : 0) +
                                (isset($item['transaction_count_complete']) ? $item['transaction_count_complete'] : 0);
                                $total_amount_processing_last_month[] = isset($item['total_amount_processing']) ? (float)$item['total_amount_processing'] : 0;
                                $total_amount_complete_last_month[] = isset($item['total_amount_complete']) ? (float)$item['total_amount_complete'] : 0;
                                $total_amount_pending_last_month[] = isset($item['total_amount_pending']) ? (float)$item['total_amount_pending'] : 0;
                                $total_amount_on_hold_last_month[] = isset($item['total_amount_on_hold']) ? (float)$item['total_amount_on_hold'] : 0;
                                $transaction_count_refunded_last_month[] = isset($item['transaction_count_refunded']) ? (int)$item['transaction_count_refunded'] : 0;
                                $total_amount_refunded_last_month[] = isset($item['total_amount_refunded']) ? (float)$item['total_amount_refunded'] : 0;
                            }

                            $total_amount_completed_last_month = array_sum($total_amount_complete_last_month);
                            $total_amount_refunded_last_month = array_sum($total_amount_refunded_last_month);
                            $total_amount_pending_last_month = array_sum($total_amount_pending_last_month);
                            $total_amount_on_hold_last_month = array_sum($total_amount_on_hold_last_month);
                            $total_amount_processing_last_month = array_sum($total_amount_processing_last_month);
                            
                            $total_order_completed_last_month = array_sum($transaction_count_complete_last_month);
                            $total_transaction_count_on_hold_last_month = array_sum($transaction_count_on_hold_last_month);
                            $total_transaction_count_pending_last_month = array_sum($transaction_count_pending_last_month);
                            $total_transaction_count_refunded_last_month = array_sum($transaction_count_refunded_last_month);
                            $total_transaction_count_processing_last_month = array_sum($transaction_count_processing_last_month);

                            $transaction_count_processing_complete_last_month_json = json_encode($transaction_processing_complete_last_month);
                            $total_amount_processing_complete_last_month_json = json_encode($total_amount_processing_complete_last_month);
                            $dates_json_last_month = json_encode($dates_last_month);
                            $total_amount_json_last_month = json_encode($total_amount_complete_last_month);
                            $transaction_count_on_hold_json_last_month = json_encode($transaction_count_on_hold_last_month);
                            $transaction_count_json_last_month = json_encode($transaction_count_last_month);
                            $transaction_count_refunded_json_last_month = json_encode($transaction_count_refunded_last_month);
                            $total_amount_refunded_json_last_month = json_encode($total_amount_refunded_last_month);
                        }else {
                            // Set default values when $data_last_month is not available
                            $total_amount_completed_last_month = 0;
                            $total_order_completed_last_month = 0;
                            $total_transaction_count_on_hold_last_month = 0;
                            $total_transaction_count_pending_last_month = 0;
                            $total_transaction_count_refunded_last_month = 0;
                            $total_amount_refunded_last_month = 0;
                            $total_amount_pending_last_month = 0;
                            $total_amount_on_hold_last_month = 0;
                        
                            $total_amount_processing_complete_last_month_json = json_encode([]);
                            $dates_json_last_month = json_encode([]);
                            $total_amount_json_last_month = json_encode([]);
                            $transaction_count_on_hold_json_last_month = json_encode([]);
                            $transaction_count_json_last_month = json_encode([]);
                            $transaction_count_refunded_json_last_month = json_encode([]);
                            $total_amount_refunded_json_last_month = json_encode([]);
                            $transaction_count_processing_complete_last_month_json = json_encode([]);
                        }
                    ?>

                    <!-- chart year -->
                    <?php
                        $dates_this_year = array();
                        $transaction_count_on_hold_this_year = array(); 
                        $transaction_count_complete_this_year = array(); 
                        $transaction_count_this_year = array(); 
                        $transaction_count_pending_this_year = array(); 
                        $transaction_count_refunded_this_year = array(); 
                        $transaction_count_processing_this_year = array();
                        $transaction_processing_complete_this_year = array(); 
                        
                        $total_amount_processing_complete_this_year = array(); 
                        $total_amount_processing_this_year =array();
                        $total_amount_this_year = array(); 
                        $total_amount_complete_this_year = array();
                        $total_amount_refunded_this_year = array();
                        $total_amount_pending_this_year = array();
                        $total_amount_on_hold_this_year = array();
                        
                        if (isset($data_this_year) && is_array($data_this_year)) {
                            foreach ($data_this_year as $item) {
                                $dates_this_year[] = isset($item['month']) ? $item['month'] : '';
                                $transaction_count_on_hold_this_year[] = isset($item['transaction_count_on_hold']) ? (int)$item['transaction_count_on_hold'] : 0;
                                $transaction_count_complete_this_year[] = isset($item['transaction_count_complete']) ? (int)$item['transaction_count_complete'] : 0;
                                $transaction_count_pending_this_year[] = isset($item['transaction_count_pending']) ? (int)$item['transaction_count_pending'] : 0;
                                $transaction_count_this_year[] = isset($item['transaction_count']) ? (int)$item['transaction_count'] : 0;
                                $transaction_count_processing_this_year[] = isset($item['transaction_count_processing']) ? (int)$item['transaction_count_processing'] : 0;
                                $total_amount_processing_complete_this_year[] = 
                                (isset($item['total_amount_processing']) ? $item['total_amount_processing'] : 0) +
                                (isset($item['total_amount_complete']) ? $item['total_amount_complete'] : 0);

                                $transaction_processing_complete_this_year[] = 
                                (isset($item['transaction_count_processing']) ? $item['transaction_count_processing'] : 0) +
                                (isset($item['transaction_count_complete']) ? $item['transaction_count_complete'] : 0);

                                $total_amount_processing_this_year[] = isset($item['total_amount_processing']) ? (float)$item['total_amount_processing'] : 0;
                                $total_amount_this_year[] = isset($item['total_amount_complete']) ? (float)$item['total_amount_complete'] : 0;
                                $total_amount_complete_this_year[] = isset($item['total_amount_complete']) ? (float)$item['total_amount_complete'] : 0;
                                $total_amount_on_hold_this_year[] = isset($item['total_amount_on_hold']) ? (float)$item['total_amount_on_hold'] : 0;
                                $total_amount_pending_this_year[] = isset($item['total_amount_pending']) ? (float)$item['total_amount_pending'] : 0;
                                $transaction_count_refunded_this_year[] = isset($item['transaction_count_refunded']) ? (int)$item['transaction_count_refunded'] : 0;
                                $total_amount_refunded_this_year[] = isset($item['total_amount_refunded']) ? (float)$item['total_amount_refunded'] : 0;
                            }
                            $total_amount_this_year = array_sum($total_amount_this_year);
                            $total_transaction_count_on_hold_this_year = array_sum($transaction_count_on_hold_this_year);
                            $total_transaction_count_complete_this_year = array_sum($transaction_count_complete_this_year);
                            $total_transaction_count_pending_this_year = array_sum($transaction_count_pending_this_year);
                            $total_transaction_count_refunded_this_year = array_sum($transaction_count_refunded_this_year);
                            $total_transaction_count_processing_this_year = array_sum($transaction_count_processing_this_year);
                            
                            $total_amount_processing_this_year = array_sum($total_amount_processing_this_year);
                            $total_amount_complete_sum = array_sum($total_amount_complete_this_year);
                            $total_amount_complete_this_year = array_sum($total_amount_complete_this_year);
                            $total_amount_refunded_this_year = array_sum($total_amount_refunded_this_year);
                            $total_amount_on_hold_this_year = array_sum($total_amount_on_hold_this_year);
                            $total_amount_pending_this_year = array_sum($total_amount_pending_this_year);

                            $transaction_count_processing_complete_this_year_json = json_encode($transaction_processing_complete_this_year);
                            $total_amount_processing_complete_this_year_json = json_encode($total_amount_processing_complete_this_year);
                            $dates_json_this_year = json_encode($dates_this_year);
                            $total_amount_json_this_year = json_encode($total_amount_this_year);
                            $transaction_count_on_hold_json_this_year = json_encode($transaction_count_on_hold_this_year);
                            $transaction_count_json_this_year = json_encode($transaction_count_complete_this_year);
                            $transaction_count_refunded_json_this_year = json_encode($transaction_count_refunded_this_year);
                            $total_amount_refunded_json_this_year = json_encode($total_amount_refunded_this_year);
                        }else {
                            $total_amount_complete_sum = 0;
                            $total_transaction_count_on_hold_this_year = 0;
                            $total_transaction_count_complete_this_year = 0;
                            $total_transaction_count_pending_this_year = 0;
                            $total_amount_complete_this_year = 0;
                            $total_transaction_count_refunded_this_year = 0;
                            $total_amount_refunded_this_year = 0;
                            $total_amount_on_hold_this_year = 0;
                            $total_amount_pending_this_year = 0;
                        
                            $dates_json_this_year = json_encode([]);
                            $total_amount_json_this_year = json_encode([]);
                            $transaction_count_on_hold_json_this_year = json_encode([]);
                            $transaction_count_json_this_year = json_encode([]);
                            $total_amount_processing_complete_this_year_json = json_encode([]);
                            $transaction_count_processing_complete_this_year_json = json_encode([]);
                        }
                    ?>

                    <div class="row">
                        <!-- nav toggle chart -->
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <a href="index.php?c=home" style="text-decoration: none" style="color: #2271b7;" ;>
                                    <button
                                        class="nav-link <?php if ((isset($_GET['a']) && $_GET['a'] == 'index') || empty($_GET['a'])) { echo 'active'; } ?>"
                                        id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button"
                                        role="tab" aria-controls="nav-home" aria-selected="true">Last 7 day</button>
                                </a>

                                <a href="index.php?c=home&a=this_month" style="text-decoration: none"
                                    style="color: #2271b7;" ;>
                                    <button
                                        class="nav-link <?php if ((isset($_GET['a']) && $_GET['a'] == 'this_month')) { echo 'active'; } ?>"
                                        id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                                        type="button" role="tab" aria-controls="nav-profile" aria-selected="false">This
                                        Month</button>
                                </a>

                                <a href="index.php?c=home&a=last_month" style="text-decoration: none"
                                    style="color: #2271b7;" ;>
                                    <button
                                        class="nav-link  <?php if ((isset($_GET['a']) && $_GET['a'] == 'last_month')) { echo 'active'; } ?>"
                                        id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact"
                                        type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Last
                                        Month</button>
                                </a>

                                <a href="index.php?c=home&a=year" style="text-decoration: none" style="color: #2271b7;"
                                    ;>
                                    <button
                                        class="nav-link <?php if ((isset($_GET['a']) && $_GET['a'] == 'year')) { echo 'active'; } ?>"
                                        id="nav-disabled-tab" data-bs-toggle="tab" data-bs-target="#nav-disabled"
                                        type="button" role="tab" aria-controls="nav-disabled"
                                        aria-selected="false">Year</button>
                                </a>
                            </div>
                        </nav>

                        <!-- this month -->
                        <?php
                            if(isset($_GET['a']) && $_GET['a'] == 'this_month'){
                                ?>
                        <div class="row gx-0">
                            <div class="col-md-2 flex-column justify-content-center align-items-center bg-light"
                                style="margin-top:65px;">
                                <div class="chart-sidebar w-100">
                                    <ul class="list-group mb-5 mx-1">
                                        <li class="list-group-item fw-bold text-center">
                                            <h4 class="text-success">
                                                <?php
                                                    $total_amount_complete_this_month = isset($total_amount_complete_this_month) && is_numeric($total_amount_complete_this_month) ? $total_amount_complete_this_month : 0;
                                                    $total_amount_processing_this_month = isset($total_amount_processing_this_month) && is_numeric($total_amount_processing_this_month) ? $total_amount_processing_this_month : 0;
                                                    $total_amount_this_month = $total_amount_complete_this_month + $total_amount_processing_this_month;
                                                ?>
                                                $<?php echo $total_amount_this_month; ?>
                                            </h4>
                                            Total Amount
                                        </li>
                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-primary">
                                                $<?php echo isset($total_amount_complete_this_month) ? $total_amount_complete_this_month : '0'; ?>
                                            </h5>

                                            <h5 class="text-primary text-end">
                                                <?php echo isset($total_transaction_count_complete_this_month) ? $total_transaction_count_complete_this_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 style="color: #5b841b">
                                                $<?php echo isset($total_amount_processing_this_month) ? $total_amount_processing_this_month : '0'; ?>
                                            </h5>

                                            <h5 style="color: #5b841b" class="text-end">
                                                <?php echo isset($total_transaction_count_processing_this_month) ? $total_transaction_count_processing_this_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-warning">
                                                $<?php echo isset($total_amount_on_hold_this_month) ? ($total_amount_on_hold_this_month) : '0'; ?>
                                            </h5>

                                            <h5 class="text-warning text-end">
                                                <?php echo isset($total_transaction_count_on_hold_this_month) ? $total_transaction_count_on_hold_this_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-secondary">
                                                $<?php echo isset($total_amount_pending_this_month) ? $total_amount_pending_this_month : '0'; ?>
                                            </h5>

                                            <h5 class="text-secondary text-end">
                                                <?php echo isset($total_transaction_count_pending_this_month) ? $total_transaction_count_pending_this_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-danger">
                                                $<?php echo isset($total_amount_refunded_this_month) ? $total_amount_refunded_this_month : '0'; ?>
                                            </h5>

                                            <h5 class="text-danger text-end">
                                                <?php echo isset($total_transaction_count_refunded_this_month) ? $total_transaction_count_refunded_this_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-10 d-flex justify-content-center align-items-center">
                                <canvas id="myChartThisMonth" class="chart-canvas"></canvas>
                            </div>
                        </div>

                        <!-- last month -->
                        <?php
                         } elseif (isset($_GET['a']) && $_GET['a'] == 'last_month') {
                            ?>

                        <div class="row gx-0">
                            <div class="col-md-2 flex-column justify-content-center align-items-center bg-light"
                                style="margin-top:65px;">
                                <div class="chart-sidebar w-100">

                                    <ul class="list-group mb-5 mx-1">

                                        <li class="list-group-item fw-bold text-center">
                                            <h4 class="text-success">
                                                <?php
                                                    $total_amount_completed_last_month = isset($total_amount_completed_last_month) && is_numeric($total_amount_completed_last_month) ? $total_amount_completed_last_month : 0;
                                                    $total_amount_processing_last_month = isset($total_amount_processing_last_month) && is_numeric($total_amount_processing_last_month) ? $total_amount_processing_last_month : 0;
                                                    $total_amount_last_month = $total_amount_completed_last_month + $total_amount_processing_last_month;
                                                ?>
                                                $<?php echo $total_amount_last_month; ?>
                                            </h4>
                                            Total Amount
                                        </li>
                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-primary">
                                                $<?php echo isset($total_amount_completed_last_month) ? $total_amount_completed_last_month : '0'; ?>
                                            </h5>
                                            <h5 class="text-primary text-end">
                                                <?php echo isset($total_order_completed_last_month) ? $total_order_completed_last_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 style="color: #5b841b">
                                                $<?php echo isset($total_amount_processing_last_month) ? $total_amount_processing_last_month : '0'; ?>
                                            </h5>

                                            <h5 style="color: #5b841b" class="text-end">
                                                <?php echo isset($total_transaction_count_processing_last_month) ? $total_transaction_count_processing_last_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-warning">
                                                $<?php echo isset($total_amount_on_hold_last_month) ? $total_amount_on_hold_last_month : '0'; ?>
                                            </h5>
                                            <h5 class="text-warning text-end">
                                                <?php echo isset($total_transaction_count_on_hold_last_month) ? $total_transaction_count_on_hold_last_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-secondary">
                                                $<?php echo isset($total_amount_pending_last_month) ? $total_amount_pending_last_month : '0'; ?>
                                            </h5>
                                            <h5 class="text-secondary text-end">
                                                <?php echo isset($total_transaction_count_pending_last_month) ? $total_transaction_count_pending_last_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>


                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-danger">
                                                $<?php echo isset($total_amount_refunded_last_month) ? $total_amount_refunded_last_month : '0'; ?>
                                            </h5>

                                            <h5 class="text-danger text-end">
                                                <?php echo isset($total_transaction_count_refunded_last_month) ? $total_transaction_count_refunded_last_month : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-10 d-flex justify-content-center align-items-center">
                                <canvas id="myChartLastMonth" class="chart-canvas"></canvas>
                            </div>
                        </div>
                        <!-- year -->
                        <?php
                         } elseif (isset($_GET['a']) && $_GET['a'] == 'year') {
                            ?>
                        <div class="row gx-0">
                            <div class="col-md-2 flex-column justify-content-center align-items-center bg-light"
                                style="margin-top:65px;">
                                <div class="chart-sidebar w-100">
                                    <ul class="list-group mb-5 mx-1">
                                        <li class="list-group-item fw-bold text-center">
                                            <h4 class="text-success">
                                                <?php
                                                    $total_amount_complete_this_year = isset($total_amount_complete_this_year) && is_numeric($total_amount_complete_this_year) ? $total_amount_complete_this_year : 0;
                                                    $total_amount_processing_this_year = isset($total_amount_processing_this_year) && is_numeric($total_amount_processing_this_year) ? $total_amount_processing_this_year : 0;
                                                    $total_amount_this_year = $total_amount_complete_this_year + $total_amount_processing_this_year;
                                                ?>
                                                $<?php echo $total_amount_this_year; ?>
                                            </h4>
                                            Total Amount
                                        </li>
                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-primary">
                                                $<?php echo isset($total_amount_complete_this_year) ? $total_amount_complete_this_year : '0'; ?>
                                            </h5>
                                            <h5 class="text-primary text-end">
                                                <?php echo isset($total_transaction_count_complete_this_year) ? $total_transaction_count_complete_this_year : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 style="color: #5b841b">
                                                $<?php echo isset($total_amount_processing_this_year) ? $total_amount_processing_this_year : '0'; ?>
                                            </h5>

                                            <h5 style="color: #5b841b" class="text-end">
                                                <?php echo isset($total_transaction_count_processing_this_year) ? $total_transaction_count_processing_this_year : '0'; ?>
                                                orders
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-warning">
                                                $<?php echo isset($total_amount_on_hold_this_year) ? $total_amount_on_hold_this_year : '0'; ?>
                                            </h5>
                                            <h5 class="text-warning text-end">
                                                <?php echo isset($total_transaction_count_on_hold_this_year) ? $total_transaction_count_on_hold_this_year : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-secondary">
                                                $<?php echo isset($total_amount_pending_this_year) ? $total_amount_pending_this_year : '0'; ?>
                                            </h5>
                                            <h5 class="text-secondary text-end">
                                                <?php echo isset($total_transaction_count_pending_this_year) ? $total_transaction_count_pending_this_year : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-danger">
                                                $<?php echo isset($total_amount_refunded_this_year) ? $total_amount_refunded_this_year : '0'; ?>
                                            </h5>
                                            <h5 class="text-danger text-end">
                                                <?php echo isset($total_transaction_count_refunded_this_year) ? $total_transaction_count_refunded_this_year : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-10 d-flex justify-content-center align-items-center">
                                <canvas id="myChartThisYear" class="chart-canvas"></canvas>
                            </div>
                        </div>

                        <?php
                        }else{
                        ?>
                        <div class="row gx-0">
                            <div class="col-md-2 flex-column justify-content-center align-items-center bg-light"
                                style="margin-top:65px;">
                                <div class="chart-sidebar w-100">
                                    <ul class="list-group mb-5 mx-1">
                                        <li class="list-group-item fw-bold text-center">
                                            <h3 class="text-success">
                                                <?php
                                                    $total_amount_complete = isset($total_amount_complete) && is_numeric($total_amount_complete) ? $total_amount_complete : 0;
                                                    $total_amount_processing = isset($total_amount_processing) && is_numeric($total_amount_processing) ? $total_amount_processing : 0;
                                                    $total_amount = $total_amount_complete + $total_amount_processing;
                                                ?>
                                                $<?php echo $total_amount; ?>
                                            </h3>
                                            Total Amount
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-primary">
                                                $<?php echo isset($total_amount_complete) ? $total_amount_complete : '0'; ?>
                                            </h5>

                                            <h5 class="text-primary text-end">
                                                <?php echo isset($transaction_count_complete) ? $transaction_count_complete : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 style="color: #5b841b">
                                                $<?php echo isset($total_amount_processing) ? $total_amount_processing : '0'; ?>
                                            </h5>

                                            <h5 style="color: #5b841b" class="text-end">
                                                <?php echo isset($transaction_count_processing) ? $transaction_count_processing : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-warning">
                                                $<?php echo isset($total_amount_on_hold) ? $total_amount_on_hold : '0'; ?>
                                            </h5>

                                            <h5 class="text-warning text-end">
                                                <?php echo isset($total_transaction_count_on_hold) ? $total_transaction_count_on_hold : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-secondary">
                                                $<?php echo isset($total_amount_pending) ? $total_amount_pending : '0'; ?>
                                            </h5>

                                            <h5 class="text-secondary text-end">
                                                <?php echo isset($transaction_count_pending) ? $transaction_count_pending : '0'; ?>
                                                orders
                                            </h5>
                                        </li>

                                        <li class="list-group-item fw-bold">
                                            <h5 class="text-danger">
                                                $<?php echo isset($total_amount_refunded) ? $total_amount_refunded : '0'; ?>
                                            </h5>

                                            <h5 class="text-danger text-end">
                                                <?php echo isset($transaction_count_refunded) ? $transaction_count_refunded : '0'; ?>
                                                orders
                                            </h5>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-10 d-flex justify-content-center align-items-center">
                                <canvas id="myChart" class="chart-canvas"></canvas>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <!-- chart last 7day  -->
        <script>
        const dates = <?php echo $dates_json; ?>;
        const total_amount = <?php echo $total_amount_processing_complete_json; ?>.map(amount => parseFloat(amount));
        const transaction_count_on_hold = <?php echo $transaction_count_on_hold_json; ?>;
        const transaction_count = <?php echo $transaction_count_processing_complete_json; ?>;

        const data = {
            labels: dates,
            datasets: [{
                    label: 'Total Order',
                    data: transaction_count,
                    borderColor: 'rgb(52 146 208)',
                    backgroundColor: 'rgb(52 146 208)',
                    yAxisID: 'y',
                },
                {
                    label: 'Total On Hold',
                    data: transaction_count_on_hold,
                    borderColor: 'rgb(237 215 104)',
                    backgroundColor: 'rgb(237 215 104)',
                    yAxisID: 'y',
                }, {
                    label: 'Total Amount $',
                    data: total_amount,
                    type: 'bar',
                    borderColor: '#dbe1e3',
                    backgroundColor: '#dbe1e3',
                    yAxisID: 'y1',
                },
            ]
        };

        const config = {
            type: 'line',
            data: data,
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                stacked: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Statistics for the last 7 days.'
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '$';
                            }
                        }
                    },
                },

            },
        };

        const myChart = new Chart(
            document.getElementById('myChart'),
            config
        );
        </script>

        <!-- chart this month -->
        <script>
        const datesThisMonth = <?php echo $dates_json_this_month; ?>;
        const totalAmountThisMonth = <?php echo $total_amount_processing_complete_this_month_json; ?>;
        const transactionCountThisMonth = <?php echo $transaction_count_processing_complete_this_month_json; ?>;
        const transactionOnHoldThisMonth = <?php echo $transaction_count_on_hold_json_this_month; ?>;
        const sampleData = {
            labels: datesThisMonth,
            datasets: [{
                    label: 'Total Order',
                    data: transactionCountThisMonth,
                    borderColor: 'rgb(52, 146, 208)',
                    backgroundColor: 'rgba(52, 146, 208, 0.2)',
                    yAxisID: 'y',
                    fill: false,
                },
                {
                    label: 'Total On Hold',
                    data: transactionOnHoldThisMonth,
                    borderColor: 'rgb(237 215 104)',
                    backgroundColor: 'rgb(237 215 104)',
                    yAxisID: 'y',
                    fill: false,
                },
                {
                    label: 'Total Amount $',
                    data: totalAmountThisMonth,
                    type: 'bar',
                    borderColor: '#dbe1e3',
                    backgroundColor: '#dbe1e3',
                    yAxisID: 'y1',
                }
            ]
        };

        const configThisMonth = {
            type: 'line',
            data: sampleData,
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                stacked: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Statistics for this month.'
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '$';
                            }
                        }
                    },
                },
            },
        };

        const myChartThisMonth = new Chart(
            document.getElementById('myChartThisMonth'),
            configThisMonth
        );
        </script>

        <!-- chart last month -->
        <script>
        const datesLastMonth = <?php echo $dates_json_last_month; ?>;
        const totalAmountLastMonth = <?php echo $total_amount_processing_complete_last_month_json; ?>;
        const transactionCountLastMonth = <?php echo $transaction_count_processing_complete_last_month_json; ?>;
        const transactionOnHoldLastMonth = <?php echo $transaction_count_on_hold_json_last_month; ?>;
        const sampleDataLastMonth = {
            labels: datesLastMonth,
            datasets: [{
                    label: 'Total Order',
                    data: transactionCountLastMonth,
                    borderColor: 'rgb(52, 146, 208)',
                    backgroundColor: 'rgba(52, 146, 208, 0.2)',
                    yAxisID: 'y',
                    fill: false,
                },
                {
                    label: 'Total On Hold',
                    data: transactionOnHoldLastMonth,
                    borderColor: 'rgb(237 215 104)',
                    backgroundColor: 'rgb(237 215 104)',
                    yAxisID: 'y',
                    fill: false,
                },
                {
                    label: 'Total Amount $',
                    data: totalAmountLastMonth,
                    type: 'bar',
                    borderColor: '#dbe1e3',
                    backgroundColor: '#dbe1e3',
                    yAxisID: 'y1',
                }
            ]
        };
        const configLastMonth = {
            type: 'line',
            data: sampleDataLastMonth,
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                stacked: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Statistics for last month.'
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '$';
                            }
                        }
                    },
                },
            },
        };
        const myChartLastMonth = new Chart(
            document.getElementById('myChartLastMonth'),
            configLastMonth
        );
        </script>

        <script>
        // chartData_this_year
        const datesThisYear = <?php echo $dates_json_this_year; ?>;
        const totalAmountThisYear = <?php echo $total_amount_processing_complete_this_year_json; ?>;
        const transactionCountThisYear = <?php echo $transaction_count_processing_complete_this_year_json; ?>;
        const transactionOnHoldThisYear = <?php echo $transaction_count_on_hold_json_this_year; ?>;
        const sampleDataThisYear = {
            labels: datesThisYear,
            datasets: [{
                    label: 'Total Order',
                    data: transactionCountThisYear,
                    borderColor: 'rgb(52, 146, 208)',
                    backgroundColor: 'rgba(52, 146, 208, 0.2)',
                    yAxisID: 'y',
                    fill: false,
                },
                {
                    label: 'Total On Hold',
                    data: transactionOnHoldThisYear,
                    borderColor: 'rgb(237, 215, 104)',
                    backgroundColor: 'rgba(237, 215, 104, 0.2)',
                    yAxisID: 'y',
                    fill: false,
                },
                {
                    label: 'Total Amount $',
                    data: totalAmountThisYear,
                    type: 'bar',
                    borderColor: '#dbe1e3',
                    backgroundColor: '#dbe1e3',
                    yAxisID: 'y1',
                }
            ]
        };

        const configThisYear = {
            type: 'line',
            data: sampleDataThisYear,
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                stacked: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Statistics for this year.'
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '$';
                            }
                        }
                    },
                },
            },
        };

        const myChartThisYear = new Chart(
            document.getElementById('myChartThisYear'),
            configThisYear
        );
        </script>
        <?php
            include('views/layouts/footer.php');
        ?>
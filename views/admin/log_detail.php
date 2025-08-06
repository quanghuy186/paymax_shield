<?php
include('views/layouts/head.php');
if (isset($results)) {
    var_dump($results);
}

$current_site = "https://" . $_SERVER['HTTP_HOST'] ;
?>

<style>
.text-red {
    color: red;
}

.table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
</style>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php include('views/layouts/nav.php'); ?>
        <?php include('views/layouts/sidebar.php'); ?>
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0"></h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Log detail</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Log Detail</h3>
                        </div>
                        <!-- filter  -->
                        <form action="index.php?" method="GET">
                            <input type="hidden" name="c" value="logDetail">
                            <input type="hidden" name="a" value="search">

                            <div class="row container mt-3">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="storeSelect" class="form-label">Store</label>
                                        <select class="form-select form-select-lg" style="height: 50px;" name="store_id"
                                            id="storeSelect">
                                            <option value="">Select All</option>
                                            <?php foreach ($stores as $item): ?>
                                            <option value="<?php echo htmlspecialchars($item['id']); ?>"
                                                <?php echo (isset($_GET['store_id']) && $_GET['store_id'] == $item['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($item['domain_name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="orderIdInput" class="form-label">Order ID</label>
                                        <input name="order_id" style="height: 50px;" type="text" class="form-control"
                                            id="orderIdInput" placeholder="Enter Order ID"
                                            value="<?php echo isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : ''; ?>" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="statusSelect" class="form-label">Status</label>
                                        <select name="status" class="form-select form-select-lg" id="statusSelect">
                                            <option value="1"
                                                <?php echo (isset($_GET['status']) && $_GET['status'] == '1') ? 'selected' : ''; ?>>
                                                Completed</option>
                                            <option value="2"
                                                <?php echo (isset($_GET['status']) && $_GET['status'] == '2') ? 'selected' : ''; ?>>
                                                On hold</option>
                                            <option value="3"
                                                <?php echo (isset($_GET['status']) && $_GET['status'] == '3') ? 'selected' : ''; ?>>
                                                Pending</option>
                                            <option value="4"
                                                <?php echo (isset($_GET['status']) && $_GET['status'] == '4') ? 'selected' : ''; ?>>
                                                Refunded</option>
                                            <option value="5"
                                                <?php echo (isset($_GET['status']) && $_GET['status'] == '5') ? 'selected' : ''; ?>>
                                                Cancelled</option>
                                            <option value="6"
                                                <?php echo (isset($_GET['status']) && $_GET['status'] == '6') ? 'selected' : ''; ?>>
                                                Processing</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 d-flex align-items-end">
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary px-5"
                                            style="height: 50px;">Search</button>
                                    </div>
                                </div>
                            </div>


                            <?php
                        $records_per_page = isset($_GET['records_per_page']) ? intval($_GET['records_per_page']) : 20;

                        $allowed_values = [20, 40, 60, 80, 100, 200];
                        if (!in_array($records_per_page, $allowed_values)) {
                            $records_per_page = 20;
                        }
                        ?>

                            <div style="margin-left: 12px;" class="mb-3 w-25 ">
                                <select id="recordsPerPage" class="form-select form-select-lg col-3"
                                    name="records_per_page" onchange="updateRecordsPerPage()">
                                    <option value="20" <?php echo $records_per_page == 20 ? 'selected' : ''; ?>>20
                                    </option>
                                    <option value="40" <?php echo $records_per_page == 40 ? 'selected' : ''; ?>>40
                                    </option>
                                    <option value="60" <?php echo $records_per_page == 60 ? 'selected' : ''; ?>>60
                                    </option>
                                    <option value="80" <?php echo $records_per_page == 80 ? 'selected' : ''; ?>>80
                                    </option>
                                    <option value="100" <?php echo $records_per_page == 100 ? 'selected' : ''; ?>>100
                                    </option>
                                    <option value="200" <?php echo $records_per_page == 200 ? 'selected' : ''; ?>>200
                                    </option>
                                </select>
                            </div>


                        </form>

                        <?php if (isset($_GET['order_id']) && isset($_GET['store_id']) && !empty($_GET['order_id']) && !empty($_GET['store_id']) ): 
    $current_status = $_GET['status'];
    
    $current_status_color = isset($status_colors[$current_status]) ? $status_colors[$current_status] : 'default';
    $current_status_label = isset($status_labels[$current_status]) ? $status_labels[$current_status] : 'Unknown';
    ?>
                        <form action="index.php" method="GET">
                            <input type="hidden" name="c" value="logDetail">
                            <input type="hidden" name="a" value="updateStatus">

                            <div class="col-md-12"
                                style="display: flex; align-items: center; gap: 20px; margin-left: 12px;">
                                <!-- Current Status -->
                                <div style="display: flex; align-items: center;">
                                    Current Status:
                                    <?php
                                        switch ($current_status) {
                                                                                        case '1':
                                                                                            echo "<span class='btn mx-1' style='background-color: #C8D7E1; color: #2e4453;'>Completed</span>";
                                                                                            break;
                                                                                        case '2':
                                                                                            echo "<span class='btn mx-1' style='background-color: #F8DDA7; color: #94660C;'>On hold</span>";
                                                                                            break;
                                                                                        case '3':
                                                                                            echo "<span class='btn mx-1' style='background-color: #E5E5E5; color: #777777;'>Pending payment</span>";
                                                                                            break;
                                                                                        case '4':
                                                                                            echo "<span class='btn mx-1' style='background-color: #dc3545 ; color: #fff;'>Refunded</span>";
                                                                                            break;
                                                                                            case '5':
                                                                                                echo "<span class='btn mx-1' style='background-color: #e5e5e5 ; color: #777;'>Cancelled</span>";
                                                                                                break;
                                                                                        case '6':
                                                                                            echo "<span class='btn mx-1' style='background-color: #C6E1C6 ; color: ##5b841b;'>Processing</span>";
                                                                                            break;
                                                                                        default:
                                                                                           
                                                                                            break;
                                                                                    }
                                                                                    ?>
                                </div>

                                <!-- Update Status Form -->
                                <div style="display: flex; align-items: center;">

                                    <div class="input-group" style="display: flex; align-items: center;">
                                        New Status :
                                        <select id="updateStatusSelect" name="update_status"
                                            class="form-select form-select mx-1">
                                            <option value="1">Completed</option>
                                            <option value="2">On hold</option>
                                            <option value="3">Pending</option>
                                            <option value="4">Refunded</option>
                                            <option value="5">Cancelled</option>
                                            <option value="6">Processing</option>
                                        </select>
                                        <input type="hidden" name="order_id"
                                            value="<?php echo htmlspecialchars($_GET['order_id']); ?>">
                                        <input type="hidden" name="store_id"
                                            value="<?php echo htmlspecialchars($_GET['store_id']); ?>">
                                        <input type="hidden" name="old_status"
                                            value="<?php echo htmlspecialchars($current_status); ?>">
                                        <button type="submit" class="btn btn-success"
                                            style="margin-left: 10px;">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <?php endif; ?>


                        <div style="padding: 0 12px;" class="table-responsive">


                            <table id="" class="table table-hover align-middle mt-3">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order Id</th>
                                        <th>Date time</th>
                                        <th>Store Name</th>
                                        <th>Params</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php if (!empty($logdetails)): ?>
                                    <!-- <?php $stt = 1; ?> -->
                                    <?php foreach ($logdetails as $item): ?>
                                    <tr class="align-middle">
                                        <td class="text-center"><?php echo $item['order_id'] ?></td>
                                        <td style="min-width: 150px;"><?php echo $item['date_time'] ?></td>
                                        <td>
                                            <?php
                                                    if ($item['site_way'] == 1) {
                                                        echo "<b style='color: blue;'>{$item['store_name']}</b> to <b style='color: green;'>{$current_site}</b>";
                                                    } else if ($item['site_way'] == 2) {
                                                        echo "<b style='color: blue;'>{$current_site}</b> to <b style='color: green;'>{$item['store_redirect_name']}</b>";
                                                    } else if ($item['site_way'] == 3) {
                                                        echo "<b style='color: green;'>{$item['store_redirect_name']}</b> to <b style='color: orange;'>paypal.com</b>";
                                                    } else if ($item['site_way'] == 4) {
                                                        echo "<b style='color: orange;'>paypal.com</b> to
                                                        <b style='color: green;'>{$item['store_redirect_name']}</b> to <b style='color: blue;'>{$current_site}</b>";
                                                    } else if ($item['site_way'] == 5) {
                                                        echo "<b style='color: orange;'>paypal.com</b> to 
                                                <b style='color: green;'>{$item['store_redirect_name']}</b>
                                                 to <b style='color: blue;'>{$current_site}</b>
                                                 <div style='background-color: #F8DDA7; color: #94660C; padding: 8px 12px; 
                                                 display: flex; justify-content: center; align-items: center; max-width: 90px; border-radius: 8px;'>On hold</div> ";
                                                    } else if ($item['site_way'] == 6) {
                                                        echo "<b style='color: orange;'>paypal.com</b> to 
                                                <b style='color: green;'>{$item['store_redirect_name']}</b>
                                                 to <b style='color: blue;'>{$current_site}</b>
                                                 <div style='background-color: red; color: white; padding: 8px 12px; 
                                                 display: flex; justify-content: center; align-items: center; max-width: 90px; border-radius: 8px;'>Refund</div>";
                                                    }else if ($item['site_way'] == 7) {
                                                        echo "<b style='color: red;'>URL site PP update status</b> ";
                                                    }

                                                    ?>
                                        </td>
                                        <td><?php echo urldecode($item['raw_data']); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No records found.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if ($total_pages >= 2): ?>
                        <nav class="mt-3" style="display: flex; justify-content: center;" aria-label="Pagination">
                            <ul class="pagination">
                                <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?<?= http_build_query(array_merge(array_diff_key($_GET, ['page' => '']), ['page' => max(1, $current_page - 1)])) ?>">Previous</a>
                                </li>

                                <?php
                                    $range = 2;
                                    $start_page = max(1, $current_page - $range);
                                    $end_page = min($total_pages, $current_page + $range);

                                    if ($start_page > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="?' . http_build_query(array_merge(array_diff_key($_GET, ['page' => '']), ['page' => 1])) . '">1</a></li>';
                                        if ($start_page > 2) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                    }

                                    for ($page = $start_page; $page <= $end_page; $page++) {
                                        $active = ($page == $current_page) ? 'active' : '';
                                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="?' . http_build_query(array_merge(array_diff_key($_GET, ['page' => '']), ['page' => $page])) . '">' . $page . '</a></li>';
                                    }

                                    if ($end_page < $total_pages) {
                                        if ($end_page < $total_pages - 1) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item"><a class="page-link" href="?' . http_build_query(array_merge(array_diff_key($_GET, ['page' => '']), ['page' => $total_pages])) . '">' . $total_pages . '</a></li>';
                                    }
                                    ?>

                                <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?<?= http_build_query(array_merge(array_diff_key($_GET, ['page' => '']), ['page' => min($total_pages, $current_page + 1)])) ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </main>
        <script>
        function updateRecordsPerPage() {
            var recordsPerPage = document.getElementById('recordsPerPage').value;
            var url = new URL(window.location.href);
            url.searchParams.set('records_per_page', recordsPerPage);
            window.location.href = url.toString();
        }
        </script>
        <?php include('views/layouts/footer.php'); ?>
    </div>
</body>
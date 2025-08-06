<?php
    include('views/layouts/head.php');
?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php
            include('views/layouts/nav.php');
        ?>
        <?php
            include('views/layouts/sidebar.php');
        ?>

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
                                <li class="breadcrumb-item active" aria-current="page">
                                    Payment Log
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <style>
                .form-select,
                .form-control {
                    height: 3.5rem;
                }

                .btn-primary {
                    margin-top: 1.5rem;
                }

                .table {
                    margin-top: 2rem;
                }

                .table caption {
                    caption-side: top;
                    font-size: 1.5rem;
                    font-weight: bold;
                }
                </style>

                <div class="container-fluid">
                    <form action="<?php echo 'index.php?c=logPayment&a=search' ?>" method="GET">
                        <input type="hidden" name="c" value="logPayment">
                        <input type="hidden" name="a" value="search">
                        <div class="row mt-3">
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="statusSelect" class="form-label">Status</label>
                                    <select name="search_status" class="form-select form-select-lg" id="statusSelect">
                                        <option value="">Select All</option>
                                        <option value="1"
                                            <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == '1') ? 'selected' : ''; ?>>
                                            Completed</option>
                                        <option value="2"
                                            <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == '2') ? 'selected' : ''; ?>>
                                            On hold</option>
                                        <option value="3"
                                            <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == '3') ? 'selected' : ''; ?>>
                                            Pending</option>
                                        <option value="4"
                                            <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == '4') ? 'selected' : ''; ?>>
                                            Refunded</option>
                                        <option value="5"
                                            <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == '5') ? 'selected' : ''; ?>>
                                            Cancelled</option>
                                        <option value="6"
                                            <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == '6') ? 'selected' : ''; ?>>
                                            Processing</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="orderIdInput" class="form-label">Order ID</label>
                                    <input name="search_order_id" type="text" class="form-control" id="orderIdInput"
                                        placeholder="Enter Order ID"
                                        value="<?php echo isset($_GET['search_order_id']) ? htmlspecialchars($_GET['search_order_id']) : ''; ?>" />
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="search_transaction_id" class="form-label">Transaction ID</label>
                                    <input name="search_transaction_id" type="text" class="form-control"
                                        id="search_transaction_id" placeholder="Enter Transaction ID"
                                        value="<?php echo isset($_GET['search_transaction_id']) ? htmlspecialchars($_GET['search_transaction_id']) : ''; ?>" />
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="storeSelect" class="form-label">Store</label>
                                    <select class="form-select form-select-lg" name="store_id" id="storeSelect">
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

                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="redirectSelect" class="form-label">Redirect Store</label>
                                    <select name="store_redirect_id" class="form-select form-select-lg"
                                        id="redirectSelect">
                                        <option value="">Select All</option>
                                        <?php foreach ($stores_redirects as $item): ?>
                                        <option value="<?php echo htmlspecialchars($item['id']); ?>"
                                            <?php echo (isset($_GET['store_redirect_id']) && $_GET['store_redirect_id'] == $item['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($item['domain_name']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="search_paypal_account" class="form-label">Paypal Account</label>
                                    <input name="search_paypal_account" type="text" class="form-control"
                                        id="search_paypal_account" placeholder="Enter Paypal Account"
                                        value="<?php echo isset($_GET['search_paypal_account']) ? htmlspecialchars($_GET['search_paypal_account']) : ''; ?>" />
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="search_customer_email" class="form-label">Customer Email</label>
                                    <input name="search_customer_email" type="text" class="form-control"
                                        id="search_customer_email" placeholder="Enter Customer Email"
                                        value="<?php echo isset($_GET['search_customer_email']) ? ($_GET['search_customer_email']) : ''; ?>" />
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="fromDateSelect" class="form-label">From Date</label>
                                    <input name="from_date" type="date" class="form-control" id="fromDateSelect"
                                        value="<?php echo isset($_GET['from_date']) ? htmlspecialchars($_GET['from_date']) : ''; ?>" />
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="toDateSelect" class="form-label">To Date</label>
                                    <input name="to_date" type="date" class="form-control" id="toDateSelect"
                                        value="<?php echo isset($_GET['to_date']) ? htmlspecialchars($_GET['to_date']) : ''; ?>" />
                                </div>
                            </div>

                        </div>

                        <div class="mb-3" style="display: flex; justify-content: space-between; align-items: center;">
                            <button class="btn btn-success" type="submit"
                                style="height: 40px;padding-left: 50px;padding-right: 50px;">Search</button>

                            <a class="btn btn-secondary" href="#" data-bs-toggle="modal"
                                data-bs-target="#confirmResetModal">
                                Reset search
                            </a>

                            <div class="modal fade" id="confirmResetModal" tabindex="-1"
                                aria-labelledby="confirmResetModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="confirmResetModalLabel">Confirm Reset</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to reset the search?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <a class="btn btn-primary ms-auto mb-3" href="index.php?c=logPayment">Reset
                                                search</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <?php
                        $records_per_page = isset($_GET['records_per_page']) ? intval($_GET['records_per_page']) : 20;

                        $allowed_values = [20, 40, 60, 80, 100, 200];
                        if (!in_array($records_per_page, $allowed_values)) {
                            $records_per_page = 20;
                        }
                        ?>

                        <div class="mb-3 w-25">
                            <select id="recordsPerPage" class="form-select form-select-lg col-3" name="records_per_page"
                                onchange="updateRecordsPerPage()">
                                <option value="20" <?php echo $records_per_page == 20 ? 'selected' : ''; ?>>20</option>
                                <option value="40" <?php echo $records_per_page == 40 ? 'selected' : ''; ?>>40</option>
                                <option value="60" <?php echo $records_per_page == 60 ? 'selected' : ''; ?>>60</option>
                                <option value="80" <?php echo $records_per_page == 80 ? 'selected' : ''; ?>>80</option>
                                <option value="100" <?php echo $records_per_page == 100 ? 'selected' : ''; ?>>100
                                </option>
                                <option value="200" <?php echo $records_per_page == 200 ? 'selected' : ''; ?>>200
                                </option>
                            </select>
                        </div>

                        <table id="" class="table table-hover table-borderless align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Order ID</th>
                                    <th scope="col">Transaction ID</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Store -> Redirect</th>
                                    <th scope="col">Total Amount / Item</th>
                                    <th scope="col">Paypal Account</th>
                                    <th scope="col">Customer Email</th>
                                    <th scope="col">Redirect Param </th>
                                    <th scope="col">Date time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($logs) && !empty($logs)): ?> <?php foreach ($logs as $log): ?> <tr
                                    style="border-bottom: 1px solid #ececec;">
                                    <td>
                                        <a class="text-decoration-none" href="index.php?c=logDetail&a=search&store_id=<?php echo $log['store_id'] ?>&order_id=<?php echo $log['order_id'] ?>&status=<?php switch ($log['status']) {
                                                                                                                                                                                    case '1':
                                                                                                                                                                                        echo 1;
                                                                                                                                                                                        break;
                                                                                                                                                                                    case '2':
                                                                                                                                                                                        echo 2;
                                                                                                                                                                                        break;
                                                                                                                                                                                    case '3':
                                                                                                                                                                                        echo 3;
                                                                                                                                                                                        break;
                                                                                                                                                                                    case '4':
                                                                                                                                                                                        echo 4;
                                                                                                                                                                                        break;
                                                                                                                                                                                        case '5':
                                                                                                                                                                                            echo 5;
                                                                                                                                                                                            break;
                                                                                                                                                                                    case '6':
                                                                                                                                                                                        echo 6;
                                                                                                                                                                                        break;
                                                                                                                                                                                    default:
                                                                                                                                                                                        break;
                                                                                                                                                                                } ?>      
                                    ">
                                            #<?php echo isset($log['order_id']) ? htmlspecialchars($log['order_id']) : ''; ?>
                                    </td>

                                    <td>
                                        <span
                                            style="font-weight: bold; font-size: 14px; color: #555;"><?php echo isset($log['transaction_id']) ? htmlspecialchars($log['transaction_id']) : ''; ?></span>
                                    </td>


                                    <td>
                                        <?php
                                                                                    switch ($log['status']) {
                                                                                        case '1':
                                                                                            echo "<span class='btn' style='background-color: #C8D7E1; color: #2e4453;'>Completed</span>";
                                                                                            break;
                                                                                        case '2':
                                                                                            echo "<span class='btn' style='background-color: #F8DDA7; color: #94660C;'>On hold</span>";
                                                                                            break;
                                                                                        case '3':
                                                                                            echo "<span class='btn' style='background-color: #E5E5E5; color: #777777;'>Pending payment</span>";
                                                                                            break;
                                                                                        case '4':
                                                                                            echo "<span class='btn' style='background-color: #dc3545 ; color: #fff;'>Refunded</span>";
                                                                                            break;
                                                                                        case '6':
                                                                                            echo "<span class='btn' style='background-color: #C6E1C6 ; color: ##5b841b;'>Processing</span>";
                                                                                            break;
                                                                                        default:
                                                                                            echo "<span class='btn' style='background-color: #e5e5e5 ; color: #777;'>Cancelled</span>";
                                                                                            break;
                                                                                    }
                                                ?>
                                    </td>
                                    <td>
                                        <p style="font-weight: 600;">
                                            <?php echo htmlspecialchars($log['store_domain_name'] ?? ''); ?>
                                        </p>
                                        <i class="bi bi-arrow-right-square-fill"></i>
                                        <span style="color:#198754; font-weight: bold;">
                                            <?php echo htmlspecialchars($log['store_redirect_domain_name'] ?? ''); ?>
                                        </span>

                                    </td>
                                    <td><span class="text-success" style="font-weight: bold; font-size: 20px;">$
                                            <?php echo htmlspecialchars($log['total_amount']); ?></span>
                                        <span style="font-size: 15px; font-style: italic;">
                                            (<?php echo htmlspecialchars($log['total_item']); ?> items)</span>
                                    </td>
                                    <td><?php echo htmlspecialchars($log['paypal_email'] ?? ''); ?></td>
                                    <td>
                                        <p><?php echo ($log['customer_email']); ?></p>
                                        <p><a style="font-size: 15px; text-decoration: none;"
                                                href="https://www.ip2location.com/<?php echo ($log['ip_address']); ?>"
                                                target="_blank"><?php echo ($log['ip_address']); ?></a>
                                        </p>
                                    </td>
                                    <td><?php echo htmlspecialchars($log['redirect_param'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($log['timestamp'] ?? ''); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="9">No records found.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php
                if (!isset($_GET['a'])) {
                } else {
                ?>
                <nav class="mt-3" aria-label="Pagination">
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

                <?php
                }
                ?>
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
        <?php
        include('views/layouts/footer.php');
        ?>
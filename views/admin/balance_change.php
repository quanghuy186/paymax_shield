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
                                    Balance Change
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="app-content">


                    <div class="col-md container-fluid">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between">
                                <h3 class="card-title">Manager Balance Change</h3>
                            </div>

                            <div class="card-body">
                                <form action="index.php?c=BalanceChange&a=search" class="my-3" method="GET">
                                    <input type="hidden" name="c" value="BalanceChange">
                                    <input type="hidden" name="a" value="search">
                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="balance_search_paypal_email" class="form-label">Paypal
                                                    Email</label>
                                                <input type="text" class="form-control"
                                                    name="balance_search_paypal_email" id="" aria-describedby="helpId"
                                                    placeholder="Enter paypal email" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label for="from_date_balance" class="form-label">From Date</label>
                                                <input name="from_date_balance" type="date" class="form-control"
                                                    id="from_date_balance"
                                                    value="<?php echo isset($_GET['from_date_balance']) ? htmlspecialchars($_GET['from_date_balance']) : date('Y-m-d'); ?>" />
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label for="to_date_balance" class="form-label">To Date</label>
                                                <input name="to_date_balance" type="date" class="form-control"
                                                    id="to_date_balance"
                                                    value="<?php echo isset($_GET['to_date_balance']) ? htmlspecialchars($_GET['to_date_balance']) : date('Y-m-d'); ?>" />
                                            </div>
                                        </div>


                                        <div class="col-md-2 mb-3 d-flex align-items-end">
                                            <button class="btn btn-success w-100" type="submit">Search</button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-bordered" id="myTable">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 10px">STT</th>
                                                <th>Paypal Email</th>
                                                <th>Total</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            ?>
                                            <?php if (!empty($balanceChanges)): ?>
                                            <?php $stt = 1; ?>

                                            <?php foreach ($balanceChanges as $balanceChange): ?>
                                            <tr class="align-middle">
                                                <td class="text-center"><?php echo $stt++; ?>.</td>
                                                <td><?php echo htmlspecialchars($balanceChange['paypal_email']); ?></td>
                                                <td><?php echo htmlspecialchars($balanceChange['total']); ?></td>
                                                <td><?php echo htmlspecialchars($balanceChange['receive_day']); ?></td>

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

                            </div>
                        </div>

                    </div>

                </div>
        </main>
        <?php
        include('views/layouts/footer.php');
        ?>
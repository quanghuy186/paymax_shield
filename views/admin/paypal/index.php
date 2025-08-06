<?php
include('views/layouts/head.php');
?>

<style>
#fromLimitToGroup,
#toLimitToGroup {
    display: none;
}
</style>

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
                                    Paypal Account
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Paypal Account</h3>
                        </div>

                        <form action="index.php?c=paypal&a=search_status" method="GET">
                            <input type="hidden" name="c" value="paypal">
                            <input type="hidden" name="a" value="search_status">

                            <div class="row mt-3 px-3">
                                <div class="mb-3 col-md-2">
                                    <label for="statusActive" class="form-label">Active Status</label>
                                    <select class="form-select" name="active_status" id="statusActive">
                                        <option value="">Select All</option>
                                        <option value="1"
                                            <?php echo (isset($_GET['active_status']) && $_GET['active_status'] === '1') ? 'selected' : ''; ?>>
                                            Yes</option>
                                        <option value="0"
                                            <?php echo (isset($_GET['active_status']) && $_GET['active_status'] === '0') ? 'selected' : ''; ?>>
                                            No</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-md-2">
                                    <label for="statusLive" class="form-label">Live Status</label>
                                    <select class="form-select" name="live_status" id="statusLive">
                                        <option value="">Select All</option>
                                        <option value="1"
                                            <?php echo (isset($_GET['live_status']) && $_GET['live_status'] === '1') ? 'selected' : ''; ?>>
                                            Yes</option>
                                        <option value="0"
                                            <?php echo (isset($_GET['live_status']) && $_GET['live_status'] === '0') ? 'selected' : ''; ?>>
                                            No</option>
                                    </select>
                                </div>

                                <div class="col-md-4" id="search_paypal_email">
                                    <div class="mb-3">
                                        <label for="search_paypal_email" class="form-label">Paypal email</label>
                                        <input name="search_paypal_email" type="text" class="form-control"
                                            id="search_paypal_email" placeholder="Paypal email"
                                            value="<?php echo isset($_GET['search_paypal_email']) ? htmlspecialchars($_GET['search_paypal_email']) : ''; ?>" />
                                    </div>
                                </div>

                                <div class="col-md-2" id="fromLimitToGroup">
                                    <div class="mb-3">
                                        <label for="search_from_limit_to" class="form-label">From limit to</label>
                                        <input name="search_from_limit_to" type="date" class="form-control"
                                            id="search_from_limit_to"
                                            value="<?php echo isset($_GET['search_from_limit_to']) ? htmlspecialchars($_GET['search_from_limit_to']) : ''; ?>" />
                                    </div>
                                </div>

                                <div class="col-md-2" id="toLimitToGroup">
                                    <div class="mb-3">
                                        <label for="search_to_limit_to" class="form-label">To limit to</label>
                                        <input name="search_to_limit_to" type="date" class="form-control"
                                            id="search_to_limit_to"
                                            value="<?php echo isset($_GET['search_to_limit_to']) ? htmlspecialchars($_GET['search_to_limit_to']) : ''; ?>" />
                                    </div>
                                </div>

                            </div>

                            <div class="container-fluid d-flex align-items-center my-3 justify-content-between">
                                <div class="col-auto">
                                    <a href="index.php?c=paypal&a=add">
                                        <div class="btn btn-success">
                                            <span class="">Add Paypal Account</span>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-auto text-end">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                </div>
                            </div>
                        </form>

                        <div class="card-body">
                            <?php
                                $liveStatus = isset($_GET['live_status']) ? $_GET['live_status'] : null;
                                if ($liveStatus === '0') {
                            ?>
                            <table class="table table-bordered" id="myTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 10px">STT</th>
                                        <th>Paypal email</th>
                                        <th>Group Name</th>
                                        <th>Active</th>
                                        <th>Live</th>
                                        <th>Max Amount Receive Per Day</th>
                                        <th>Data Register</th>
                                        <th>Limit From</th>
                                        <th>Limit To</th>
                                        <th>Limit Amount</th>
                                        <th style="width: 300px;">Note</th>
                                        <th style="width: 20px;" class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (!empty($paypals)): ?>
                                    <?php $stt = 1; ?>
                                    <?php foreach ($paypals as $item): ?>
                                    <tr class="align-middle">
                                        <td
                                            class="text-center <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo $stt++; ?>


                                        </td>

                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['paypal_email']); ?></td>

                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php 
                                                                $groupName = isset($item['group_name']) ? $item['group_name'] : '';
                                                                echo htmlspecialchars($groupName);
                                                                ?></td>

                                        <td
                                            class="text-center  <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo $item['is_active'] ? 'Yes' : 'No'; ?>
                                        </td>

                                        <td
                                            class="text-center  <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo $item['is_died'] ? 'Yes' : 'No'; ?>
                                        </td>

                                        <td class="<?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['max_amount_receive_per_day']) ?? ''; ?>
                                        </td>


                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo ($item['data_register']) ?? ''; ?></td>

                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo ($item['limit_from']); ?></td>

                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo ($item['limit_to']) ?? ''; ?></td>

                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo ($item['limit_amount']) ?? ''; ?></td>

                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['note']); ?></td>
                                        <td class="text-center">
                                            <a href="index.php?c=paypal&a=edit&id=<?php echo $item['id']; ?>"
                                                class="btn btn-primary">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal<?php echo $item['id']; ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                            <div class="modal fade" id="deleteModal<?php echo $item['id']; ?>"
                                                tabindex="-1"
                                                aria-labelledby="deleteModalLabel<?php echo $item['id']; ?>"
                                                aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteModalLabel<?php echo $item['id']; ?>">
                                                                Confirm delete
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete this item?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <a href="index.php?c=paypal&a=delete&id=<?php echo $item['id']; ?>"
                                                                class="btn btn-danger">Delete</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No records found.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <?php
                            } else {
                            ?>
                            <table class="table table-bordered" id="myTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 10px">STT</th>
                                        <th>Paypal email</th>
                                        <th>Group Name</th>
                                        <th>Active</th>
                                        <th>Live</th>
                                        <th>Max Amount Receive Per Day</th>
                                        <th>Data register</th>
                                        <th>Limit From</th>
                                        <th>Limit To</th>
                                        <th>Limit Amount</th>
                                        <th style="width: 300px;">Note</th>
                                        <th style="width: 20px;" class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (!empty($paypals)): ?>
                                    <?php $stt = 1; ?>
                                    <?php foreach ($paypals as $item): ?>
                                    <tr class="align-middle">
                                        <td
                                            class="text-center <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo $stt++; ?>.</td>
                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['paypal_email']); ?></td>

                                        <td class=" <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php
                                                            $groupName = isset($item['group_name']) ? $item['group_name'] : '';
                                                            echo htmlspecialchars($groupName);
                                                            ?></td>

                                        <td
                                            class="text-center  <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo $item['is_active'] ? 'Yes' : 'No'; ?>
                                        </td>

                                        <td
                                            class="text-center  <?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo $item['is_died'] ? 'Yes' : 'No'; ?>
                                        </td>

                                        <td class="<?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['max_amount_receive_per_day']) ?? ''; ?>
                                        </td>

                                        <td class="<?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['data_register'] ?? ''); ?></td>

                                        <td class="<?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo ($item['limit_from']) ?? ''; ?></td>

                                        <td class="<?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo ($item['limit_to']) ?? ''; ?></td>

                                        <td class="<?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['limit_amount']) ?? ''; ?></td>

                                        <td class="<?php echo $item['is_died'] == 0 ? 'text-danger' : ''; ?>">
                                            <?php echo htmlspecialchars($item['note']); ?></td>

                                        <td class="text-center">
                                            <a href="index.php?c=paypal&a=edit&id=<?php echo $item['id']; ?>"
                                                class="btn btn-primary">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal<?php echo $item['id']; ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                            <div class="modal fade" id="deleteModal<?php echo $item['id']; ?>"
                                                tabindex="-1"
                                                aria-labelledby="deleteModalLabel<?php echo $item['id']; ?>"
                                                aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteModalLabel<?php echo $item['id']; ?>">
                                                                Confirm delete
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Đóng"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete this item?
                                                        </div>
                                                        <div class="modal-footer flex justify-content-between">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <a href="index.php?c=paypal&a=delete&id=<?php echo $item['id']; ?>"
                                                                class="btn btn-danger">Delete</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No records found.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <?php
                                }
                            ?>





                        </div>
                    </div> <!-- /.card -->

                </div>
            </div>
        </main>
        <script>
        function toggleLimitToFields() {
            var liveStatus = document.getElementById("statusLive").value;
            var fromLimitToGroup = document.getElementById("fromLimitToGroup");
            var toLimitToGroup = document.getElementById("toLimitToGroup");

            if (liveStatus === "0") {
                fromLimitToGroup.style.display = "block";
                toLimitToGroup.style.display = "block";
            } else {
                fromLimitToGroup.style.display = "none";
                toLimitToGroup.style.display = "none";
            }
        }

        document.getElementById("statusLive").addEventListener("change", toggleLimitToFields);

        window.onload = function() {
            toggleLimitToFields();
        };
        </script>

        <?php
        include('views/layouts/footer.php');
        ?>
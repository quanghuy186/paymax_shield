<?php
include('views/layouts/head.php');
?>
<style>
.store-list .card-header {
    background: green;
    color: white;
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
                                    Account Ruler
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Account Ruler </h3>
                        </div>

                        <form class="mt-3" action="index.php?c=accountRuler&a=store" method="POST">
                            <div class="row container-fluid">
                                <div class="mb-3 col-4">
                                    <label for="account_store_id" class="form-label">Select Store</label>
                                    <select class="form-select form-select-lg" name="account_store_id"
                                        id="account_store_id">
                                        <option value="">Select Store</option>
                                        <?php
                                        foreach ($domains as $domain) {
                                            $selected_store_id = $selected_store_id ?? null;
                                            $selected = ($domain['id'] == $selected_store_id) ? 'selected' : '';
                                        ?>
                                        <option value="<?php echo htmlspecialchars($domain['id']); ?>"
                                            <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($domain['domain_name']); ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                    </select>
                                </div>

                                <div class="mb-3 col-4">
                                    <label for="paypalGroup" class="form-label">Select Account Group</label>

                                    <select id="paypalGroup" class="form-select form-select-lg">
                                        <option value="">Select PayPal Group</option>
                                        <?php foreach ($paypalGroups as $group): ?>
                                        <option value="<?php echo $group['id']; ?>">
                                            <?php echo htmlspecialchars($group['group_name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3 col-4">
                                    <label for="account_paypal_account_id" class="form-label">Paypal Email</label>
                                    <select id="paypalAccount" name="account_paypal_account_id"
                                        class="form-select form-select-lg">
                                        <option value="">Select PayPal Account</option>

                                        <?php
                                        foreach ($paypalAccounts as $paypal) {
                                            $selected_paypal_id = $selected_paypal_id ?? NULL;
                                            $selected = ($paypal['id'] == $selected_paypal_id) ? 'selected' : '';
                                        ?>
                                        <option value="<?php echo htmlspecialchars($paypal['id']); ?>"
                                            <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($paypal['paypal_email']); ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                    </select>
                                </div>


                            </div>
                            <div class="container-fluid">
                                <button type="submit" class="btn btn-success">Add New</button>
                            </div>
                        </form>

                        <?php
                    $groupedData = [];

                    if (!empty($links)) {
                        foreach ($links as $row) {
                            $storeId = $row['store_id'];
                            if (!isset($groupedData[$storeId])) {
                                $groupedData[$storeId] = [
                                    'store_name' => $row['store_name'],
                                    'paypal_accounts' => []
                                ];
                            }
                            $groupedData[$storeId]['paypal_accounts'][] = [
                                'paypal_account_id' => $row['paypal_account_id'] ?? null,  
                                'paypal_account_email' => $row['paypal_account_email'] ?? ''
                            ];
                        }
                    }
                    ?>

                        <div class="mt-4 container-fluid">
                            <div class="store-list">
                                <?php foreach ($groupedData as $storeId => $storeData): ?>
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="h5 mb-0"><?php echo htmlspecialchars($storeData['store_name']); ?>
                                        </h3>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach ($storeData['paypal_accounts'] as $account): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <?php echo htmlspecialchars($account['paypal_account_email']); ?>
                                            <?php if ($account['paypal_account_id'] !== null): ?>

                                            <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal-<?php echo $account['paypal_account_id']; ?>">
                                                Delete
                                            </a>

                                            <div class="modal fade"
                                                id="deleteModal-<?php echo $account['paypal_account_id']; ?>"
                                                tabindex="-1"
                                                aria-labelledby="deleteModalLabel-<?php echo $account['paypal_account_id']; ?>"
                                                aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteModalLabel-<?php echo $account['paypal_account_id']; ?>">
                                                                Confirm Delete</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete this PayPal account?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <a href="index.php?c=accountRuler&a=delete&store_id=<?php echo $storeId; ?>&paypal_account_id=<?php echo $account['paypal_account_id']; ?>"
                                                                class="btn btn-danger">Delete</a>
                                                        </div>
                                                    </div>
                                                    <?php endif; ?>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <script>
        document.getElementById('paypalGroup').addEventListener('change', function() {
            var groupId = this.value;
            var accountSelect = document.getElementById('paypalAccount');

            accountSelect.innerHTML = '<option value="">Select PayPal Account</option>';

            if (groupId === "") {
                fetch('index.php?c=accountRuler&a=fetchAllAccounts')
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(account => {
                            var option = document.createElement('option');
                            option.value = account
                                .paypal_account_id;
                            option.textContent = account
                                .paypal_email;
                            accountSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error fetching accounts:', error));
            } else {
                fetch('index.php?c=accountRuler&a=fetchAccountsByGroup&group_id=' + groupId)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(account => {
                            var option = document.createElement('option');
                            option.value = account
                                .paypal_account_id;
                            option.textContent = account
                                .paypal_email;
                            accountSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error fetching accounts:', error));
            }
        });
        </script>

        <?php
            include('views/layouts/footer.php');
        ?>
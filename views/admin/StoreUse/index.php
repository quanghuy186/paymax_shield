<?php
include('views/layouts/head.php');
?>

<style>
.text-red {
    color: red;
}
</style>

<?php
$processedData = [];
$storeData = [];

foreach ($finalData as $item) {
    if (!isset($storeData[$item['store_id']])) {
        $storeData[$item['store_id']] = [
            'store_id' => $item['store_id'],
            'domain_name' => $item['store_domain_name'],
            'paypal_emails' => [],
            'store_redirects' => [],
        ];
    }

    if (!in_array($item['paypal_email'], $storeData[$item['store_id']]['paypal_emails'])) {
        $storeData[$item['store_id']]['paypal_emails'][] = $item['paypal_email'];
    }

    if (!in_array($item['store_redirect_domain_name'], $storeData[$item['store_id']]['store_redirects'])) {
        $storeData[$item['store_id']]['store_redirects'][] = $item['store_redirect_domain_name'];
    }
}

foreach ($storeData as $store) {
    $processedData[] = [
        'store_id' => $store['store_id'],
        'domain_name' => $store['domain_name'],
        'paypal_emails' => nl2br(implode("\n", $store['paypal_emails'])),
        'store_redirects' => nl2br(implode("\n", $store['store_redirects'])),
    ];
}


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
                                    Store Use
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Log Store Use </h3>
                        </div>

                        <form action="index.php" method="GET">
                            <input type="hidden" name="c" value="StoreUse">
                            <input type="hidden" name="a" value="search">

                            <div class="row container mt-3">
                                <div class="col-md-10">
                                    <div class="mb-3">
                                        <label for="storeSelect" class="form-label">Select Store</label>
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

                                <div class="col-md-2 d-flex mb-3 align-items-end">
                                    <button type="submit" class="btn btn-lg btn-primary w-100">Search</button>
                                </div>
                            </div>

                        </form>


                        <div class="card-body">

                            <table class="table table-bordered" id="myTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 10px">STT</th>

                                        <th class="text-center">Domain Name</th>
                                        <th class="text-center">Paypal Email</th>
                                        <th class="text-center">Store Redirect Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($processedData)): ?>
                                    <?php
                                        $stt = 1;
                                        foreach ($processedData as $item): ?>
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <?php echo $stt++; ?>
                                        </td>

                                        <td class="text-center">
                                            <?php echo $item['domain_name']; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $item['paypal_emails']; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $item['store_redirects']; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No records found.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </main>
        <?php
        include('views/layouts/footer.php');
        ?>
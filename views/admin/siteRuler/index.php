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
                                    Site Ruler
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Site Ruler</h3>
                        </div>

                        <div class="row container-fluid mt-3">
                            <form action="index.php?c=siteRuler&a=store" method="POST">
                                <div class="row align-items-end">
                                    <div class="mb-3 col-md-5">
                                        <label for="site_store_id" class="form-label">Select Store</label>
                                        <select class="form-select form-select-lg" name="site_store_id"
                                            id="site_store_id">
                                            <option value="">Select Store</option>
                                            <?php foreach ($domains as $domain) {
                                             $selected = ($domain['id'] == $selected_store_id) ? 'selected' : ''; ?>
                                            <option value="<?php echo htmlspecialchars($domain['id']); ?>"
                                                <?php echo $selected; ?>>
                                                <?php echo htmlspecialchars($domain['domain_name']); ?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="mb-3 col-md-5">
                                        <label for="site_redirect_id" class="form-label">Select Store Redirect</label>
                                        <select class="form-select form-select-lg" name="site_redirect_id"
                                            id="site_redirect_id">
                                            <option value="">Select Store Redirect</option>
                                            <?php foreach ($redirects as $redirect) {
                                                $selected = ($redirect['id'] == $selected_redirect_id) ? 'selected' : ''; ?>
                                            <option value="<?php echo htmlspecialchars($redirect['id']); ?>"
                                                <?php echo $selected; ?>>
                                                <?php echo htmlspecialchars($redirect['domain_name']); ?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="col-md-2 mb-3">
                                        <button type="submit" class="btn btn-success btn-lg">Add New</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <?php
                        $groupedData = []; 

                        if (!empty($links)) {
                            foreach ($links as $row) {
                                $storeId = $row['store_id'];
                                if (!isset($groupedData[$storeId])) {
                                    $groupedData[$storeId] = [
                                        'store_name' => $row['store_name'],
                                        'redirects' => []
                                    ];
                                }
                                $groupedData[$storeId]['redirects'][] = [
                                    'store_redirect_id' => $row['store_redirect_id'],
                                    'redirect_name' => $row['redirect_name']
                                ];
                            }
                        }
                        ?>

                        <div class=" mt-4 container-fluid">
                            <div class="store-list">
                                <?php if (!empty($groupedData)): ?>
                                <?php foreach ($groupedData as $storeId => $storeData): ?>
                                <?php if (!empty($storeData['redirects'])): ?>
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="h5 mb-0"><?php echo htmlspecialchars($storeData['store_name']); ?>
                                        </h3>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach ($storeData['redirects'] as $redirect): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <?php echo ($redirect['redirect_name']) ?? ''; ?>
                                            <?php if (!empty($redirect['store_redirect_id'])): ?>
                                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                onclick="setDeleteUrl(<?php echo $storeId; ?>, <?php echo $redirect['store_redirect_id']; ?>)">
                                                Delete
                                            </button>

                                            <div class="modal fade" id="deleteModal" tabindex="-1"
                                                aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteModalLabel">Confirm delete
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete it?
                                                        </div>
                                                        <div class="modal-footer flex justify-content-between">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <a id="confirmDeleteBtn" href="#"
                                                                class="btn btn-danger">Delete</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <p>No data.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script>
        function setDeleteUrl(storeId, storeRedirectId) {
            var deleteUrl = 'index.php?c=siteRuler&a=delete&store_id=' + storeId + '&store_redirect_id=' +
                storeRedirectId;
            document.getElementById('confirmDeleteBtn').setAttribute('href', deleteUrl);
        }
        </script>


        <?php
            include('views/layouts/footer.php');
        ?>
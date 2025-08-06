<?php
include('views/layouts/head.php');
?>

<style>
.text-red {
    color: red;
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
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Store Redirect Search
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Store Redirect Search </h3>
                        </div>

                        <form action="index.php" method="GET">
                            <input type="hidden" name="c" value="StoreRedirectSearch">
                            <input type="hidden" name="a" value="search">

                            <div class="row container mt-3">
                                <div class="col-md-10">
                                    <div class="mb-3">
                                        <label for="domain_name" class="form-label">Store Redirect Domain</label>
                                        <input name="domain_name" style="height: 50px; width: 100%;" type="text"
                                            class="form-control" id="domain_name"
                                            placeholder="Enter Store Redirect Domain"
                                            value="<?php echo isset($_GET['domain_name']) ? htmlspecialchars($_GET['domain_name']) : ''; ?>" />
                                    </div>
                                </div>

                                <div class="col-md-2 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-lg btn-primary w-100">Search</button>
                                </div>
                            </div>
                        </form>

                        <div class=" table-responsive">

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
                                    <?php if (!empty($finalData)): ?>
                                    <?php
                                        $stt = 1;

                                        foreach ($finalData as $item): ?>
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <?php echo $stt++; ?>
                                        </td>

                                        <td class="text-center">
                                            <?php echo $item['domain_name']; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $item['paypal_email']; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $item['store_redirect_name']; ?>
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
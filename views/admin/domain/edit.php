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
                                    Store
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Store </h3>
                        </div>
                        <div class="card-body">
                            <div class="container mt-3">
                                <h2>Edit Store</h2>
                                <form action="index.php?c=domain&a=update&id=<?php echo $domain['id'] ?>" method="post">
                                    <div class="mb-3">
                                        <input hidden type="text" class="form-control" id="id" name="id"
                                            value="<?php echo $domain['id']; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="domain_name" class="form-label">Domain Name</label>
                                        <input type="text" class="form-control" id="domain_name" name="domain_name"
                                            value="<?php echo $domain['domain_name']; ?>">
                                    </div>

                                    <?php
                             if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['domain_name'])){
                                 echo "<div class='text-danger text-left mb-3'>Please enter your domain name</div>";
                             }
                         ?>
                                    <div class="mb-3">
                                        <label for="consumer_key" class="form-label">Consumer Key</label>
                                        <input type="text" class="form-control" id="consumer_key" name="consumer_key"
                                            value="<?php echo $domain['consumer_key']; ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="consumer_secret" class="form-label">Consumer Secret</label>
                                        <input type="text" class="form-control" id="consumer_secret"
                                            name="consumer_secret" value="<?php echo $domain['consumer_secret']; ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="secret_key" class="form-label">Secret Key</label>
                                        <input type="text" class="form-control" id="secret_key" name="secret_key"
                                            value="<?php echo $domain['secret_key']; ?>" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="alias_name" class="form-label"></label>
                                        <input type="text" class="form-control" id="alias_name" name="alias_name"
                                            value="<?php echo $domain['alias_name']; ?>">
                                    </div>

                                    <div class="form-check mb-3">
                                        <input type="checkbox" id="is_active" name="is_active" class="form-check-input"
                                            value="1" <?php echo $domain['is_active'] ? 'checked' : ''; ?>>
                                        <label for="is_active" class="form-check-label">Is Active</label>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input type="checkbox" id="is_physical" name="is_physical"
                                            class="form-check-input" value="1"
                                            <?php echo $domain['is_physical'] ? 'checked' : ''; ?>>
                                        <label for="is_physical" class="form-check-label">Is Physical</label>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <a class="btn btn-primary" href="index.php?c=domain">Back</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- /.card -->
                </div>
            </div>
        </main>
        <?php
            include('views/layouts/footer.php');
        ?>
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
                                    Store Redirect
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Store Redirect </h3>
                        </div> <!-- /.card-header -->
                        <div class="card-body">
                            <div class="container mt-3">
                                <h2>Edit Store Redirect</h2>
                                <form action="index.php?c=redirect&a=update&id=<?php echo $redirect['id'] ?> "
                                    method="post">
                                    <div class="mb-3">
                                        <label for="domain_name" class="form-label">Domain Name</label>
                                        <input type="text" class="form-control" id="domain_name" name="domain_name"
                                            value="<?php echo $redirect['domain_name']; ?>" required>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input type="checkbox" id="is_active" name="is_active" class="form-check-input"
                                            value="1" <?php echo $redirect['is_active'] ? 'checked' : ''; ?>>
                                        <label for="is_active" class="form-check-label">Is Active</label>
                                    </div>

                                    <div class="d-flex justify-content-between align-item-center">
                                        <button type="submit" class="btn btn-primary px-5 h-50">Update</button>
                                        <a href="<?php echo 'index.php?c=redirect' ?>" class="btn btn-primary">Back
                                        </a>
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
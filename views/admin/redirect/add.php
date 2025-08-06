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
                                <h2>Add Store Redirect</h2>
                                <?php
                                $error = isset($_GET['error']) ? $_GET['error'] : '';
                                ?>

                                <?php if ($error === 'invalid_domain'): ?>
                                <div class="alert alert-danger" role="alert">
                                    The domain name you entered is invalid. Please try again.
                                </div>
                                <?php elseif ($error === 'save_failed'): ?>
                                <div class="alert alert-danger" role="alert">
                                    Failed to save the domain. Please try again later.
                                </div>
                                <?php elseif ($error === 'domain_exists'): ?>
                                <div class="alert alert-danger" role="alert">
                                    The domain name has existed.
                                </div>
                                <?php endif; ?>

                                <form action="index.php?c=redirect&a=store" method="post">
                                    <div class="mb-3">
                                        <label for="domain_name" class="form-label">Domain Name</label>
                                        <input
                                            value="<?php echo isset($_POST['domain_name']) ? htmlspecialchars($_POST['domain_name']) : ''?>"
                                            type="text" class="form-control" id="domain_name" name="domain_name">
                                    </div>

                                    <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['domain_name'])){
                                            echo "<div class='text-danger text-left mb-3'>Please enter your domain name</div>";
                                        }
                                    ?>

                                    <div class="mb-3 form-check">
                                        <input type="checkbox" checked class="form-check-input" id="is_active"
                                            name="is_active">
                                        <label class="form-check-label" for="is_active">Is Active</label>
                                    </div>

                                    <div class="d-flex justify-content-between align-item-center">
                                        <button type="submit" class="btn btn-primary px-5 h-50">Submit</button>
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
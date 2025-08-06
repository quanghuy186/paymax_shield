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
                                <h2>Add Store</h2>
                                <?php
                                    $error = isset($_GET['error']) ? $_GET['error'] : '';
                                ?>
                                <?php if ($error === 'error_domain'): ?>
                                <div class="alert alert-danger" role="alert">
                                    The domain name not invalid.
                                </div>
                                <?php endif; ?>

                                <?php
                                    $error = isset($_GET['error']) ? $_GET['error'] : '';
                                ?>
                                <?php if ($error === 'domain_exists'): ?>
                                <div class="alert alert-danger" role="alert">
                                    The domain name has existed.
                                </div>
                                <?php endif; ?>

                                <form action="index.php?c=domain&a=store" method="post">
                                    <div class="">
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
                                    <div class="mt-3">
                                        <input hidden readonly type="text" class="form-control" id="serve_key"
                                            name="serve_key">
                                    </div>

                                    <div class="mt-3">
                                        <label for="consumer_key" class="form-label">Consumer key</label>
                                        <input
                                            value="<?php echo isset($_POST['consumer_key']) ? htmlspecialchars($_POST['consumer_key']) : ''?>"
                                            type="text" class="form-control" id="consumer_key" name="consumer_key">
                                    </div>
                                    <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['consumer_key'])){
                                            echo "<div class='text-danger text-left mb-3'>Please enter your Consumer key</div>";
                                        }
                                    ?>

                                    <div class="mt-3">
                                        <label for="consumer_secret" class="form-label">Consumer secret</label>
                                        <input
                                            value="<?php echo isset($_POST['consumer_secret']) ? htmlspecialchars($_POST['consumer_secret']) : ''?>"
                                            type="text" class="form-control" id="consumer_secret"
                                            name="consumer_secret">
                                    </div>
                                    <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['consumer_secret'])){
                                            echo "<div class='text-danger text-left mb-3'>Please enter your Consumer secret</div>";
                                        }
                                    ?>

                                    <div class="mt-3">
                                        <label for="alias_name " class="form-label">Alias name</label>
                                        <input
                                            value="<?php echo isset($_POST['alias_name ']) ? htmlspecialchars($_POST['alias_name ']) : ''?>"
                                            type="text" class="form-control" id="alias_name " name="alias_name">
                                    </div>


                                    <div class="mt-3 form-check">
                                        <input type="checkbox" class="form-check-input" checked id="is_active"
                                            name="is_active">
                                        <label class="form-check-label" for="is_active">Is Active</label>
                                    </div>

                                    <div class="mt-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_physical"
                                            name="is_physical" value="0">
                                        <label class="form-check-label" for="is_physical">Is Physical</label>
                                    </div>

                                    <div class="d-flex justify-content-between align-item-center mt-3">
                                        <button type="submit" class="btn btn-primary px-5 h-50">Submit</button>
                                        <a href="<?php echo 'index.php?c=domain' ?>" class="btn btn-primary">Back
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
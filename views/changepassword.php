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
                                    Change Password
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Change Password </h3>
                        </div>

                        <div class="main my-5 d-flex justify-content-center align-item-center w-100">
                            <div class="w-50    ">
                                <h1 class="h3 mb-4 text-center">Change Password</h1>

                                <?php
                                    $error = isset($_GET['error']) ? $_GET['error'] : '';
                                ?>

                                <?php if ($error === 'passwordMismatch'): ?>
                                <div class="alert alert-danger" role="alert">
                                    The new passwords do not match!
                                </div>
                                <?php
                                elseif ($error === 'wrongOldPassword'): ?>
                                <div class="alert alert-danger" role="alert">
                                    The password is incorrect, please try again.
                                </div>
                                <?php
                                elseif ($error === 'emptyFields'): ?>
                                <div class="alert alert-danger" role="alert">
                                    Please fill in all the fields.
                                </div>
                                <?php endif; ?>

                                <form action="index.php?c=account&a=process_pass" method="POST">
                                    <div class="mb-3">
                                        <label for="old_password" class="form-label">Old Password</label>
                                        <input type="password" id="old_password" name="old_password"
                                            class="form-control">
                                    </div>

                                    <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['old_password'])){
                                                echo "<div class='text-danger text-left mb-3'>Please enter your password</div>";
                                            }
                                        ?>

                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password" id="new_password" name="new_password"
                                            class="form-control">
                                    </div>

                                    <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['new_password'])){
                                                echo "<div class='text-danger text-left mb-3'>Please enter your new password</div>";
                                            }
                                        ?>

                                    <div class="mb-3">
                                        <label for="cpassword" class="form-label">Confirm New Password</label>
                                        <input type="password" id="cpassword" name="cpassword" class="form-control">
                                    </div>

                                    <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['cpassword'])){
                                                echo "<div class='text-danger text-left mb-3'>Please enter your confirm password</div>";
                                            }
                                        ?>

                                    <div class="text-center">
                                        <button type="submit"
                                            class="btn btn-primary w-25 my-3 mb-3 text-center py-3">Change
                                            Password</button>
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
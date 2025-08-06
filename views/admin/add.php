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
                                    Add Account
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Account</h3>
                        </div>
                        <div class="card-body">
                            <h2 class="text-3xl font-bold mb-6 text-gray-800 flex justify-center">Add New Account
                            </h2>
                            <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <?php endif; ?>

                            <!-- Error message if present -->
                            <form action="index.php?c=account&a=store" method="POST">
                                <div class="mb-3">
                                    <label for="username" class="form-label">User Name</label>
                                    <input type="text" class="form-control" name="username" id="username"
                                        aria-describedby="emailHelpId" placeholder="Enter Username" />
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        aria-describedby="emailHelpId" placeholder="Enter email" />
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" name="password" id="password"
                                        placeholder="Enter password" />
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" name="cpassword" id=""
                                        placeholder="Enter confirm password" />
                                </div>

                                <div class="text-center">
                                    <button class="btn btn-success px-3">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div> <!-- /.card -->

                </div>
            </div>
        </main>
        <?php
        include('views/layouts/footer.php');
        ?>
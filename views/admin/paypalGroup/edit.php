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
                                    Paypal Group
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Paypal Group</h3>
                        </div>
                        <div class="card-body">
                            <div class="container mt-3">
                                <h2>Edit Paypal Group</h2>
                                <form action="index.php?c=paypalGroup&a=update&id=<?php echo $paypalGroup['id'] ?>"
                                    method="post">
                                    <div class="mb-3">
                                        <label for="group_name" class="form-label">Group Name</label>
                                        <input type="text" class="form-control" id="group_name" name="group_name"
                                            value="<?php echo $paypalGroup['group_name']; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="time_stamp" class="form-label">Time Stamp</label>
                                        <input readonly type="text" class="form-control" id="time_stamp"
                                            name="time_stamp" value="<?php echo $paypalGroup['time_stamp']; ?>">
                                    </div>

                                    <div class="d-flex justify-content-between align-item-center">
                                        <button type="submit" class="btn btn-primary px-5 h-50">Submit</button>
                                        <a href="<?php echo 'index.php?c=paypalGroup' ?>" class="btn btn-primary">Back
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
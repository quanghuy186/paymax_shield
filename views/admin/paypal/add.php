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
                                    Paypal Account
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manager Paypal Account </h3>
                        </div> <!-- /.card-header -->
                        <div class="card-body">
                            <div class="container mt-3">
                                <h2>Add Paypal Account</h2>

                                <?php
                                     $error = isset($_GET['error']) ? $_GET['error'] : '';
                                ?>

                                <?php if ($error === 'email_exists'): ?>
                                <div class="alert alert-danger" role="alert">
                                    The email address already exists. Please use a different email.
                                </div>
                                <?php endif; ?>

                                <form action="index.php?c=paypal&a=store" method="post">
                                    <select class="form-select w-25 mt-3" aria-label="Default select example"
                                        name="paypal_group_id">
                                        <option value="99999">No group</option>
                                        <?php
                                            $selectedGroupId = isset($selectedGroupId) ? $selectedGroupId : null;
                                            foreach($paypalGroups as $group){
                                                $selected = ($group['id'] == $selectedGroupId) ? 'selected' : '';
                                        ?>
                                        <option class="paypal_group_id" value="<?php echo $group['id']?>"
                                            <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($group['group_name']); ?>
                                        </option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                    <div class="mt-3">
                                        <label for="paypal_email" class="form-label">Paypal Email</label>
                                        <input
                                            value="<?php echo isset($_POST['paypal_email']) ? htmlspecialchars($_POST['paypal_email']) : ''?>"
                                            type="text" class="form-control" id="paypal_email" name="paypal_email">
                                    </div>

                                    <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['paypal_email'])){
                                            echo "<div class='text-danger mb-3 text-left'>Please enter your paypal email</div>";
                                        }
                                    ?>

                                    <div class="mt-3 form-check">
                                        <input checked type="checkbox" class="form-check-input" id="is_active"
                                            name="is_active">
                                        <label class="form-check-label" for="is_active">Is Active</label>
                                    </div>

                                    <div class="mt-3 form-check">
                                        <input checked type="checkbox" class="form-check-input" id="is_died"
                                            name="is_died">
                                        <label class="form-check-label" for="is_died">Live</label>
                                    </div>

                                    <div class="col-md-2 mt-3">
                                        <div class="mb-3">
                                            <label for="data_register " class="form-label">Data register</label>
                                            <input name="data_register " type="date" class="form-control"
                                                id="data_register " />
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="mb-3">
                                            <input name="limit_from " type="date" class="form-control" id="limit_from "
                                                hidden />
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="mb-3">
                                            <input name="limit_to " type="date" class="form-control" id="limit_to "
                                                hidden />
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <input type="text" class="form-control" id="limit_amount" name="limit_amount"
                                            hidden>
                                    </div>

                                    <div class="my-3">
                                        <div class="mb-3">
                                            <label for="max_amount_receive_per_day" class="form-label">Max amount
                                                receive
                                                per day (default 1000000$)</label>
                                            <input value="1000000" type="number" class="form-control"
                                                name="max_amount_receive_per_day" id="max_amount_receive_per_day"
                                                aria-describedby="helpId" placeholder="" />
                                        </div>

                                        <?php
                                        if($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['max_amount_receive_per_day'])){
                                            echo "<div class='text-danger mb-3 text-left'>Please enter Max amount receive per day</div>";
                                        }
                                    ?>
                                    </div>

                                    <div class="my-3">
                                        <label for="note" class="form-label">Note</label>
                                        <textarea class="form-control" name="note" id="note" rows="3"></textarea>
                                    </div>


                                    <div class="d-flex justify-content-between align-item-center">
                                        <button type="submit" class="btn btn-primary px-5 h-50">Submit</button>
                                        <a href="<?php echo 'index.php?c=paypal' ?>" class="btn btn-primary">Back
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
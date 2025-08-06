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
                        </div>
                        <div class="card-body">
                            <div class="container mt-3">
                                <h2>Edit Paypal Account</h2>
                                <form action="index.php?c=paypal&a=update&id=<?php echo $paypal['id']; ?>"
                                    method="post">
                                    <select class="form-select w-25 my-3" aria-label="Default select example"
                                        name="paypal_group_id">
                                        <?php
                                            foreach($paypalGroups as $group){
                                                $selected = ($group['id'] == $currentPaypalGroupId['id']) ? 'selected' : '';
                                                ?>
                                        <option class="paypal_group_id" name="paypal_group_id"
                                            value="<?php echo $group['id']?>" <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($group['group_name']); ?>
                                        </option>
                                        <?php
                                                }
                                        ?>
                                    </select>

                                    <div class="mb-3">
                                        <label for="paypal_email" class="form-label">Paypal email</label>
                                        <input type="text" class="form-control" id="paypal_email" name="paypal_email"
                                            value="<?php echo $paypal['paypal_email']; ?>" required>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input type="checkbox" id="is_active" name="is_active" class="form-check-input"
                                            value="1" <?php echo $paypal['is_active'] ? 'checked' : ''; ?>>
                                        <label for="is_active" class="form-check-label">Is Active</label>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input type="checkbox" id="is_died" name="is_died" class="form-check-input"
                                            value="1" <?php echo $paypal['is_died'] ? 'checked' : ''; ?>>
                                        <label for="is_died" class="form-check-label">Live</label>
                                    </div>

                                    <div class="mb-3">
                                        <label for="max_amount_receive_per_day"
                                            class="form-label">max_amount_receive_per_day</label>
                                        <input type="text" class="form-control" id="max_amount_receive_per_day"
                                            name="max_amount_receive_per_day"
                                            value="<?php echo $paypal['max_amount_receive_per_day']; ?>">
                                    </div>

                                    <div class="col-md mt-3">
                                        <div class="mb-3">
                                            <label for="data_register" class="form-label">Data Register</label>
                                            <input name="data_register" type="date" class="form-control"
                                                id="data_register" value="<?php echo $paypal['data_register'] ?>" />
                                        </div>
                                    </div>

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label for="limit_from" class="form-label">Limit From</label>
                                            <input name="limit_from" type="date" class="form-control" id="limit_from"
                                                value="<?php echo $paypal['limit_from'] ?>" />
                                        </div>
                                    </div>

                                    <div class="col-md">
                                        <div class="mb-3">
                                            <label for="limit_to" class="form-label">Limit To</label>
                                            <input name="limit_to" type="date" class="form-control" id="limit_to"
                                                value="<?php echo $paypal['limit_to'] ?>" />
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label for="limit_amount" class="form-label">Limit Amount</label>
                                        <input type="number" class="form-control" id="limit_amount" name="limit_amount"
                                            value="<?php echo $paypal['limit_amount'] ?>" />
                                    </div>

                                    <div class="mb-3 mt-3">
                                        <label for="note" class="form-label">Note</label>
                                        <textarea class="form-control" id="note"
                                            name="note"><?php echo htmlspecialchars($paypal['note']); ?></textarea>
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
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const limitFromInput = document.getElementById('limit_from');
            const limitToInput = document.getElementById('limit_to');

            function updateLimitTo() {
                const limitFromValue = limitFromInput.value;
                if (limitFromValue) {
                    const limitFromDate = new Date(limitFromValue);
                    limitFromDate.setDate(limitFromDate.getDate() + 180);
                    const limitToDate = limitFromDate.toISOString().split('T')[0];
                    limitToInput.value = limitToDate;
                } else {
                    limitToInput.value = '';
                }
            }

            limitFromInput.addEventListener('change', updateLimitTo);

            updateLimitTo();
        });
        </script>
        <?php
            include('views/layouts/footer.php');
        ?>
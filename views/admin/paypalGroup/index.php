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
                        </div> <!-- /.card-header -->
                        <div class="card-body">
                            <a href="<?php echo "index.php?c=paypalGroup&a=add" ?>" class="btn btn-success my-3">Add
                                Paypal Group</a>

                            <table class="table table-bordered" id="myTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 10px">STT</th>
                                        <th>Paypal group name</th>
                                        <th>Time stamp</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($paypalGroups)): ?>
                                    <?php $stt = 1; ?>
                                    <?php foreach ($paypalGroups as $item): ?>
                                    <tr class="align-middle">
                                        <td class="text-center"><?php echo $stt++; ?>.</td>
                                        <td><?php echo htmlspecialchars($item['group_name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['time_stamp']); ?></td>
                                        <td class="text-center">
                                            <a href="index.php?c=paypalGroup&a=edit&id=<?php echo $item['id']; ?>"
                                                class="btn btn-primary">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal<?php echo $item['id']; ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                            <div class="modal fade" id="deleteModal<?php echo $item['id']; ?>"
                                                tabindex="-1"
                                                aria-labelledby="deleteModalLabel<?php echo $item['id']; ?>"
                                                aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteModalLabel<?php echo $item['id']; ?>">
                                                                Confirm delete</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Đóng"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete this item?
                                                        </div>
                                                        <div class="modal-footer flex justify-content-between">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <a href="index.php?c=paypalGroup&a=delete&id=<?php echo $item['id']; ?>"
                                                                class="btn btn-danger">
                                                                Delete
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No records found.</td>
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
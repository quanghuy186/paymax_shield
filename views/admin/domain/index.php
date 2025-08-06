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

                <div class="app-content">
                    <div class="col-md">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between">
                                <h3 class="card-title">Manager store</h3>
                            </div>
                            <div class="card-body">
                                <a href="index.php?c=domain&a=add" class="container">
                                    <div class="my-3 btn btn-success">
                                        <span class="">Add store</span>
                                    </div>
                                </a>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="myTable">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 10px">STT</th>
                                                <th>Domain Name</th>
                                                <th>Secret Key</th>
                                                <th>Consumer key</th>
                                                <th>Consumer secret</th>
                                                <th>Alias Name </th>
                                                <th class="text-center">Active</th>
                                                <th class="text-center">Physical</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($domains)): ?>
                                            <?php $stt = 1; ?>
                                            <?php foreach ($domains as $domain): ?>
                                            <tr class="align-middle">
                                                <td class="text-center"><?php echo $stt++; ?>.</td>
                                                <td><?php echo htmlspecialchars($domain['domain_name']); ?></td>
                                                <td><?php echo htmlspecialchars($domain['secret_key']); ?></td>
                                                <td><?php echo htmlspecialchars($domain['consumer_key']); ?></td>
                                                <td><?php echo htmlspecialchars($domain['consumer_secret']); ?></td>
                                                <td><?php echo htmlspecialchars($domain['alias_name']); ?></td>
                                                <td class="text-center">
                                                    <?php echo $domain['is_active'] ? 'Yes' : 'No'; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php echo $domain['is_physical'] ? 'Yes' : 'No'; ?>
                                                </td>
                                                <td class="text-center">
                                                    <a href="index.php?c=domain&a=edit&id=<?php echo $domain['id']; ?>"
                                                        class="btn btn-primary">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal<?php echo $domain['id']; ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                    <div class="modal fade" id="deleteModal<?php echo $domain['id']; ?>"
                                                        tabindex="-1"
                                                        aria-labelledby="deleteModalLabel<?php echo $domain['id']; ?>"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="deleteModalLabel<?php echo $domain['id']; ?>">
                                                                        Confirm delete</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    Are you sure you want to delete this item?
                                                                </div>
                                                                <div class="modal-footer flex justify-content-between">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Cancel</button>
                                                                    <a href="index.php?c=domain&a=delete&id=<?php echo $domain['id']; ?>"
                                                                        class="btn btn-danger">Delete</a>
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
                        </div> <!-- /.card -->
                    </div>

                </div>

            </div>
        </main>
        <?php
            include('views/layouts/footer.php');
        ?>
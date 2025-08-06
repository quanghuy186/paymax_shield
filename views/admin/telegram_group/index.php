<?php
include('views/layouts/head.php');

if (isset($settings)) {
    $id = htmlspecialchars($settings['id']);
    $hide_cancel_url = $settings['hide_cancel_url'] ? 1 : 0;
    $use_telegram = $settings['use_telegram'] ? 1 : 0;
} 
?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php
            include('views/layouts/nav.php');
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
                                    Site Setting
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="app-content">
                    <div class="col-md">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between">
                                <h3 class="card-title">Manager Site Setting</h3>
                            </div>
                            <div class="card-body">
                                <div class="container-fluid">

                                    <h3>Settings</h3>
                                    <form method="POST" action="index.php?c=TelegramGroup&a=update">
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                                        <div class="form-check mb-4 mx-1">
                                            <label class="form-check-label" for="hide_cancel_url">
                                                Hide Info in PayPal Checkout Page
                                            </label>
                                            <input type="checkbox" id="hide_cancel_url" name="hide_cancel_url"
                                                class="form-check-input" style="transform: scale(1.5);"
                                                <?php echo $hide_cancel_url ? 'checked' : ''; ?>>
                                        </div>

                                        <div class="form-check mb-4 mx-1">
                                            <label class="form-check-label" for="use_telegram">
                                                Use Telegram
                                            </label>
                                            <input type="checkbox" id="use_telegram" name="use_telegram"
                                                class="form-check-input" style="transform: scale(1.5);"
                                                <?php echo $use_telegram ? 'checked' : ''; ?>>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </form>


                                </div>

                            </div>
                        </div> <!-- /.card -->

                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between">
                                <h3 class="card-title">Manager Telegram Group</h3>
                            </div>
                            <div class="card-body">
                                <div class="container-fluid">

                                    <a class="btn btn-success" href="index.php?c=TelegramGroup&a=add">Add new group</a>

                                    <div class="table-responsive mt-3">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">Telegram API Token</th>
                                                    <th scope="col">Telegram Group ID</th>
                                                    <th scope="col" class="text-center">Active</th>
                                                    <th scope="col" class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    foreach ($telegram_settings as $index => $item) { 
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($index + 1); ?></td>
                                                    <td><?php echo htmlspecialchars($item['api_token']); ?></td>
                                                    <td><?php echo htmlspecialchars($item['chat_id']); ?></td>
                                                    <td class="text-center">
                                                        <?php echo $item['is_active'] == 1 ? 'Yes' : 'No'; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="index.php?c=TelegramGroup&a=edit&id=<?php echo $item['id']; ?>"
                                                            class="btn btn-primary btn-sm">Edit</a>
                                                        <a href="index.php?c=TelegramGroup&a=delete&id=<?php echo $item['id']; ?>"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                                                        <!-- Delete link styled as a button -->
                                                    </td>
                                                </tr>
                                                <?php
                                                    }   
                                                ?>
                                            </tbody>
                                        </table>

                                    </div>

                                </div>
                            </div>
                        </div> <!-- /.card -->
                    </div>

                </div>

            </div>
        </main>
        <?php include('views/layouts/footer.php'); ?>
    </div>
</body>
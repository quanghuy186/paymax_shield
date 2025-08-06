<?php
include('views/layouts/head.php');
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
                            <h3 class="mb-0">Edit Telegram API Key</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit API Key</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Edit Telegram API Key</h3>
                    </div>
                    <div class="card-body">
                        <form
                            action="index.php?c=TelegramGroup&a=upgrade&id=<?php echo htmlspecialchars($telegram['id']); ?>"
                            method="POST">
                            <div class="mb-3">
                                <label for="api_token" class="form-label">API Token</label>
                                <input type="text" class="form-control" id="api_token" name="api_token"
                                    value="<?php echo htmlspecialchars($telegram['api_token']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="chat_id" class="form-label">Chat ID</label>
                                <input type="text" class="form-control" id="chat_id" name="chat_id"
                                    value="<?php echo htmlspecialchars($telegram['chat_id']); ?>" required>
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="telegram_active"
                                    name="telegram_active" <?php echo $telegram['is_active'] ? 'checked' : ''; ?> />
                                <label class="form-check-label" for="telegram_active">Active</label>
                            </div>

                            <button type="submit" class="btn btn-success">Update API Key</button>
                            <a href="index.php?c=TelegramGroup" class="btn btn-primary">Cancel</a>
                        </form>

                    </div>
                </div> <!-- /.card -->
            </div>
        </main>
        <?php include('views/layouts/footer.php'); ?>
    </div>
</body>
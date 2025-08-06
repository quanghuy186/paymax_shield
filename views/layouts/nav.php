<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item"> <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"> <i
                        class="bi bi-list"></i> </a> </li>
            </li>
            <li class="nav-item d-none d-md-block"> <a href="index.php?c=home" class="nav-link">Home</a> </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end"> <a href="#" class="dropdown-item">
                </a>
                <div class="dropdown-divider"></div> <a href="#" class="dropdown-item">

                </a>
                <div class="dropdown-divider"></div> <a href="#" class="dropdown-item">
                    <div class="d-flex">
                        <div class="flex-shrink-0"> <img src="public/dist/assets/img/user3-128x128.jpg"
                                alt="User Avatar" class="img-size-50 rounded-circle me-3"> </div>
                        <div class="flex-grow-1">
                            <h3 class="dropdown-item-title">
                                Nora Silvester
                                <span class="float-end fs-7 text-warning"> <i class="bi bi-star-fill"></i>
                                </span>
                            </h3>
                            <p class="fs-7">The subject goes here</p>
                            <p class="fs-7 text-secondary"> <i class="bi bi-clock-fill me-1"></i> 4 Hours
                                Ago
                            </p>
                        </div>
                    </div>
                </a>
                <div class="dropdown-divider"></div> <a href="#" class="dropdown-item dropdown-footer">See
                    All Messages</a>
            </div>
            </li>

            <li class="nav-item"> <a class="nav-link" href="#" data-lte-toggle="fullscreen"> <i data-lte-icon="maximize"
                        class="bi bi-arrows-fullscreen"></i> <i data-lte-icon="minimize" class="bi bi-fullscreen-exit"
                        style="display: none;"></i> </a>
            </li>
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"> <img
                        src="public/dist/assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow"
                        alt="User Image"> <span class="d-none d-md-inline">
                        <?php
                        if (isset($_SESSION['name'])) {
                            echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
                        }
                        ?>
                    </span>
                </a>

                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-primary"> <img src="public/dist/assets/img/user2-160x160.jpg"
                            class="rounded-circle shadow" alt="User Image">
                        <p>
                            <?php
                            if (isset($_SESSION['name'])) {
                                echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
                            }
                            ?>
                        </p>
                    </li>
                    <li class="user-footer"> <a href="index.php?c=account&a=changePass"
                            class="btn btn-default btn-flat">Change password</a> <a href="index.php?c=logout&a=logout"
                            class="btn btn-default btn-flat float-end">Sign
                            out</a> </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
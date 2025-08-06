<style>
ul.sidebar-menu ul.nav-treeview li.nav-item {
    margin-left: 5px;
}
</style>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="index.php?c=home" class="brand-link">
            <!--begin::Brand Image--> <img src="public/dist/assets/img/pp.png" class="brand-image opacity-75 shadow">
            <!--begin::Brand Text--> <span class="brand-text fw-light"> PayMax Gateway</span>
        </a>
    </div>
    <?php
    $currentC = isset($_GET['c']) ? $_GET['c'] : '';
    $currentA = isset($_GET['a']) ? $_GET['a'] : '';
    ?>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item menu-open">
                    <a href="index.php?c=home" class="nav-link <?php echo ($currentC === 'home') ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-house"></i>
                        <p>Home</p>
                    </a>
                </li>

                <li class="nav-item menu-open"> <a href="#" class="nav-link active"> <i
                            class="nav-icon bi-menu-button-wide-fill"></i>
                        <p>
                            Statistics
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="index.php?c=logPayment&a=search"
                                class="nav-link <?php echo ($currentC === 'logPayment' && $currentA === 'search') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-plus"></i>
                                <p>Payment Logs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?c=logDetail"
                                class="nav-link <?php echo ($currentC === 'logDetail') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-plus"></i>
                                <p>Detail Logs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?c=StoreUse"
                                class="nav-link <?php echo ($currentC === 'StoreUse') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-plus"></i>
                                <p>Site-A Used Log</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?c=PaypalSearch"
                                class="nav-link  <?php echo ($currentC === 'PaypalSearch') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-plus"></i>
                                <p>PP-Account Used Logs</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?c=StoreRedirectSearch"
                                class="nav-link <?php echo ($currentC === 'StoreRedirectSearch') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-plus"></i>
                                <p>Site-C Used Logs</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?c=BalanceChange"
                                class="nav-link  <?php echo ($currentC === 'BalanceChange') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-plus"></i>
                                <p>Balance Change Log</p>
                            </a>
                        </li>

                    </ul>
                </li>
            </ul>

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item menu-open"> <a href="#" class="nav-link active"> <i class="nav-icon bi-shop"></i>
                        <p>
                            Store Managements
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item"> <a href="index.php?c=domain"
                                class="nav-link <?php echo ($currentC === 'domain') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-plus"></i>
                                <p>Store - A</p>
                            </a> </li>
                        <li class="nav-item"> <a href="index.php?c=redirect"
                                class="nav-link  <?php echo ($currentC === 'redirect') ? 'active' : ''; ?>"> <i
                                    class="nav-icon bi bi-plus"></i>
                                <p>Site Redirect - C</p>
                            </a> </li>
                    </ul>
                </li>
            </ul>

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item menu-open"> <a href="#" class="nav-link active"> <i class="nav-icon bi-paypal"></i>
                        <p>
                            PayPal Managements
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"> <a href="index.php?c=paypalGroup"
                                class="nav-link  <?php echo ($currentC === 'paypalGroup') ? 'active' : ''; ?>"> <i
                                    class="nav-icon bi bi-plus"></i>
                                <p>Groups</p>
                            </a> </li>
                        <li class="nav-item"> <a href="index.php?c=paypal&a=search_status&active_status=1&live_status=1"
                                class="nav-link  <?php echo ($currentC === 'paypal') ? 'active' : ''; ?>"> <i
                                    class="nav-icon bi bi-plus"></i>
                                <p>Accounts</p>
                            </a> </li>


                    </ul>
                </li>
            </ul>

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item menu-open"> <a href="#" class="nav-link active"> <i
                            class="nav-icon bi-gear-wide-connected"></i>
                        <p>
                            Redirect Setting
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"> <a href="index.php?c=siteRuler"
                                class="nav-link <?php echo ($currentC === 'siteRuler') ? 'active' : ''; ?>"> <i
                                    class="nav-icon bi bi-plus"></i>
                                <p>Sites</p>
                            </a> </li>
                        <li class="nav-item"> <a href="index.php?c=accountRuler"
                                class="nav-link  <?php echo ($currentC === 'accountRuler') ? 'active' : ''; ?>"> <i
                                    class="nav-icon bi bi-plus"></i>
                                <p>Accounts</p>
                            </a> </li>
                    </ul>
                </li>
            </ul>
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item menu-open"> <a href="#" class="nav-link active"> <i class="nav-icon bi-gear"></i>
                        <p>
                            General Settings
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="index.php?c=TelegramGroup"
                                class="nav-link <?php echo ($currentC === 'TelegramGroup') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-sliders"></i>
                                <p> Site Setting</p>
                            </a>
                        </li>

                        <li class="nav-item"> <a href="index.php?c=account&a=add"
                                class="nav-link  <?php echo ($currentC === 'account' && $currentA === 'add') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-person"></i>
                                <p>Add Account</p>
                            </a> </li>

                        <li class="nav-item"> <a href="index.php?c=account&a=changePass"
                                class="nav-link  <?php echo ($currentC === 'account' && $currentA === 'changePass') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-key"></i>
                                <p>Change Password</p>
                            </a> </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
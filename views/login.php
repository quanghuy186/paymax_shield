<?php
require(ROOT . "/views/layouts/header.php");
if (isset($_SESSION['name'])) {
    header("Location: index.php?c=home");
    exit();
}
?>

<body class="login-page bg-body-secondary" style="background-image: url('public/dist/assets/img/home_bg.png');">
    <div class="login-box">
        <div class="login-logo"> <a href=""><b>Login</b></a> </div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>
                <form action="index.php?c=login&a=xlLogin" method="POST">
                    <div class="input-group mb-3"> <input name="fullName" type="text" class="form-control"
                            placeholder="Full Name">
                        <div class="input-group-text"> <span class="bi bi-envelope"></span> </div>
                    </div>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['fullName'])) {
                        echo "<div class='text-danger mb-3 text-left'>Please enter your name</div>";
                    }
                    ?>
                    <div class="input-group mb-3"> <input name="password" type="password" class="form-control"
                            placeholder="Password">
                        <div class="input-group-text"> <span class="bi bi-lock-fill"></span> </div>
                    </div>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST['password'])) {
                        echo "<div class='text-danger mb-3 text-left'>Please enter your password</div>";
                    }
                    ?>
                    <div class="row">
                        <div class="col-8 d-flex align-items-center">
                            <div class="form-check">
                                <input style="width: 20px; height: 20px;" class="form-check-input" name="remember_me"
                                    type="checkbox" checked id="flexCheckDefault">
                                <label class="form-check-label ms-2 mt-1" for="flexCheckDefault">
                                    Remember Me
                                </label>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="d-grid gap-2"> <button type="submit" class="btn btn-primary">Log In</button>
                            </div>
                        </div>
                    </div>
                    <?php
                        if(SETTING_CAPTCHA == 1){
                            ?>
                    <div class="row" style="margin-top: 12px;">
                        <div class="g-recaptcha" data-sitekey="<?php echo SITE_KEY_CAPTCHA ?>">
                        </div>
                    </div>
                    <?php
                             }
                        ?>
                </form>
            </div>
        </div>
</body>
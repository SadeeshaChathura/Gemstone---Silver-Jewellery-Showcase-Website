<?php include "include/header.php"; 

$currentURL = current_url(true)->getSegment(1); ?>

<?php include "include/topnavbar.php"; ?> 

   <!--breadcrumb section start-->
    <div class="breadcrumb-section pt-40 pb-40" data-background="assets/images/shapes/breadcrumb-bg.jpg">
        <div class="container">
            <p class="breadcrumb-text fw-light mb-0"><a href="index-2.html">Home</a> / <span class="primary-text-color">Login</span></p>
        </div>
    </div>
    <!--breadcrumb section end-->

    <!--login area start-->
    <div class="login-area ptb-120 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <form class="theme-form" autocomplete="off" action="<?= site_url('login'); ?>" method="POST">
                        <?= csrf_field() ?>
                        <h3 class="mb-40">Login Account</h3>
                        <input type="text" name="username" placeholder="User name or email address*" class="theme-input" required>
                        <input type="password" name="password" placeholder="Password*" class="theme-input mt-3" required>
                        <button type="submit" class="template-btn primary-btn w-100 mt-32"><span>Login</span></button>
                        <p class="mb-0 mt-32">Not registered yet? 
                            <a href="<?= site_url('signup'); ?>" class="secondary-text-color">Create an Account</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--login area end-->

<?php include "include/footerbar.php"; ?>
<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>
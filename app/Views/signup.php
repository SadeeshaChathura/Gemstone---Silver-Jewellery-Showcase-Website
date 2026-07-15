<?php include "include/header.php"; 

$currentURL = current_url(true)->getSegment(1); ?>

<?php include "include/topnavbar.php"; ?> 

    <!--breadcrumb section start-->
    <div class="breadcrumb-section pt-40 pb-40" data-background="assets/images/shapes/breadcrumb-bg.jpg">
        <div class="container">
            <p class="breadcrumb-text fw-light mb-0"><a href="index-2.html">Home</a> / <span class="primary-text-color">Signup</span></p>
        </div>
    </div>
    <!--breadcrumb section end-->

    <!--login area start-->
    <div class="login-area ptb-120 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <form class="theme-form" autocomplete="off" action="<?= site_url('register'); ?>" method="POST">
                        <?= csrf_field() ?>
                        <h3 class="mb-40">Create Account</h3>
                        <input type="text" name="name" placeholder="Your Name" class="theme-input" required>
                        <input type="text" name="username" placeholder="Username" class="theme-input mt-3" required>
                        <input type="password" name="password" placeholder="Password*" class="theme-input mt-3"
                            required>
                        <div class="forgot-password d-flex align-items-center justify-content-between gap-2 mt-32">
                            <label class="mb-0">
                                <input type="checkbox" id="terms"> Accept The Terms and Privacy Policy
                            </label>
                        </div>
                        <button type="submit" id="signupBtn" class="template-btn primary-btn w-100 mt-32" disabled style="opacity: 0.5; cursor: not-allowed; pointer-events: none;">
                            <span>Signup</span>
                        </button>
                        <p class="mb-0 mt-32">Already have an account?
                            <a href="<?= site_url('login'); ?>" class="secondary-text-color">Login</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--login area end-->

<?php include "include/footerbar.php"; ?>
<?php include "include/footerscripts.php"; ?>
<script>
    const terms = document.getElementById('terms');
    const signupBtn = document.getElementById('signupBtn');

    terms.addEventListener('change', function () {
        if (this.checked) {
            signupBtn.disabled = false;
            signupBtn.style.opacity = '1';
            signupBtn.style.cursor = 'pointer';
            signupBtn.style.pointerEvents = 'auto';
        } else {
            signupBtn.disabled = true;
            signupBtn.style.opacity = '0.5';
            signupBtn.style.cursor = 'not-allowed';
            signupBtn.style.pointerEvents = 'none';
        }
    });
</script>
<?php include "include/footer.php"; ?>
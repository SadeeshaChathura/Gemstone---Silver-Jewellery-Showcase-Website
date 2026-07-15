<?php include "include/header.php"; ?>
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4">
                        <div class="card shadow-lg mt-5">
                            <img src="images/NV_white_vector.png" class="card-img-top" alt="...">
                            <div class="row">
                                <div class="col-12">
                                    <hr class="mt-0">
                                </div>
                            </div>
                            <div class="card-body">
                                <?php if(isset($_GET['error'])) { ?>
                                    <div class="alert alert-danger text-center" role="alert">
                                    Incorrect username or password, Please check and insert again.
                                    </div>
                                <?php } ?>
                                <form action="process/login_process.php" method="post" autocomplete="off">
                                    <div class="form-group"><label class="small mb-1" for="inputEmailAddress">Username</label><input class="form-control form-control-sm py-3" id="username" name="username" type="text" placeholder="username" autofocus /></div>
                                    <div class="form-group"><label class="small mb-1" for="inputPassword">Password</label><input class="form-control form-control-sm py-3" id="password" name="password" type="password" placeholder="****" /></div>
                                    <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0"><button type="submit" class="btn btn-primary btn-sm ml-auto px-4"><i class="fas fa-lock mr-2"></i>Login</button></div>
                                </form>
                            </div>
                            <div class="card-footer">
                                <div class="row">
                                    <div class="col-md-12 small text-center">Copyright &copy; Notevole Ceylon Gems <?php echo date('Y') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>

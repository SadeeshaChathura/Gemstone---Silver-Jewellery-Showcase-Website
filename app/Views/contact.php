<?php include "include/header.php"; 

$currentURL = current_url(true)->getSegment(1); ?>

<?php include "include/topnavbar.php"; ?> 
   
   
   <!--breadcrumb section start-->
    <div class="breadcrumb-section pt-40 pb-40" data-background="assets/images/shapes/breadcrumb-bg.jpg">
        <div class="container">
            <p class="breadcrumb-text fw-light mb-0"><a href="index-2.html">Home</a> / <span class="primary-text-color">Contact</span></p>
        </div>
    </div>
    <!--breadcrumb section end-->

    <!--contact section start-->
    <section class="contact-section bg-white ptb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <div class="text-center">
                        <span class="text-uppercase secondary-text-color fw-light fs-sm">Contact Us</span>
                        <h2 class="mb-4 mt-2">Keep In Touch with Us</h2>
                        <p class="text-color fw-light">Our Customer Care team are available for support Monday - Friday from 9am to 5pm GMT. Alternatively, look to our FAQs page for answers to common queries.</p>
                    </div>
                </div>
            </div>
            <div class="light-bg contact-form-box mt-60">
                <form action="#" class="ct-form">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="input-field">
                                <input type="text" placeholder="Your Name*" class="theme-input bg-white">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-field">
                                <input type="email" placeholder="Email Address*" class="theme-input bg-white">
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-field">
                                <textarea class="theme-input bg-white" placeholder="Type Message here" rows="7"></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="template-btn primary-btn w-100 text-uppercase fw-normal mt-32"><span>Send Message</span></button>
                </form>
            </div>
        </div>
    </section>
    <!--contact section end-->

    <!--location map start-->
    <div class="location-map overflow-hidden">
        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d2461.7802665529507!2d-2.074594523356273!3d51.90147397190566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNTHCsDU0JzA1LjMiTiAywrAwNCcxOS4zIlc!5e0!3m2!1sen!2slk!4v1777620239973!5m2!1sen!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <!--location map end-->

<?php include "include/footerbar.php"; ?>
<?php include "include/footerscripts.php"; ?>

<!--Esential Js Files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/slick.js"></script>
<script src="assets/js/jquery-ui.js"></script>
<script src="assets/js/nice-select.js"></script>
<script src="assets/js/fancybox.js"></script>
<script src="assets/js/countdown.min.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/script.js"></script>

<?php include "include/footer.php"; ?>


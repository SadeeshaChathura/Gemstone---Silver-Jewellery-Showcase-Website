<!--newsletter section start-->
<section class="newsletter-section light-bg ptb-120 position-relative z-1">
    <img src="<?php echo base_url('assets/images/shapes/Email_Image.png'); ?>" alt="neaklace" class="position-absolute end-0 top-0 z--1 d-none d-xxl-block">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6">
                <div class="newsletter-box text-center">
                    <span class="fs-sm fw-light secondary-text-color">GET OUR NEWSLETTER</span>
                    <h2 class="fw-normal mt-4 mb-50">Get News & Update to Your Inbox</h2>
                    <form class="newsletter-form d-flex align-items-center" id="newsletterForm1">
                        <?= csrf_field() ?>
                        <input type="email" name="email" placeholder=" Email address..." required>
                        <button type="submit" class="template-btn primary-btn"><span>Subscribe</span></button>
                    </form>
                    <div id="newsletter-msg-1" class="mt-3"></div>
                    <p class="mb-0 mt-32 fw-light">Will be used accordance with our <a href="#" class="text-decoration-underline primary-text-color hover-secondary">Privacy Policy</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!--newsletter section end-->

<!--footer section start-->
<footer class="footer-style-3 primary-bg-color pt-120 pb-3 pb-xl-0">
    <div class="container-large">
        <div class="row">
            <div class="col-xl-8">
                <div class="row g-4">
                    <div class="col-xxl-4 col-xl-4 col-lg-3 col-md-6">
                        <div class="ur3-footer-widget">
                            <a href="<?= site_url('/'); ?>" class="footer-logo d-inline-block" style="position: relative; top: -100px;">
                                <img src="<?php echo base_url('assets/images/NV_white_vector.png'); ?>" alt="logo" class="img-fluid">
                            </a>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-xl-2 col-lg-3 ps-lg-5 ps-xl-0 col-md-6">
                        <div class="ur3-footer-widget">
                            <h4 class="text-white widget-title mb-40 fw-normal">Categories</h4>
                            <ul class="ur3-footer-links">
                                <li><a href="<?= site_url('shop?category=rings') ?>">Rings</a></li>
                                <li><a href="<?= site_url('shop?category=necklaces') ?>">Necklaces</a></li>
                                <li><a href="<?= site_url('shop?category=earrings') ?>">Earrings</a></li>
                                <li><a href="<?= site_url('shop?category=bracelets') ?>">Bracelets</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-xl-3 ps-xl-5 ps-xxl-0 col-lg-3 col-md-6">
                        <div class="ur3-footer-widget">
                            <h4 class="text-white widget-title mb-40 fw-normal">Pages</h4>
                            <ul class="ur3-footer-links">
                                <li><a href="#">About Us</a></li>
                                <li><a href="#">Shop</a></li>
                                <li><a href="#">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-xl-3 ps-xl-5 ps-xxl-0 col-lg-3 col-md-6">
                        <div class="ur3-footer-widget">
                            <h4 class="text-white widget-title mb-40 fw-normal">Quick Contact</h4>
                            <ul class="ur3-footer-links">
                                <a href="#"><h5 class="text-white fw-normal mt-1">+(44) 7500049352</h5></a>
                                <div class="ur3-footer-social mt-32">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Footer Newsletter Form -->
                <div class="ur3-newsletter-box mt-60">
                    <div class="row g-3 g-sm-4 align-items-center">
                        <div class="col-xl-5 col-lg-6">
                            <div class="ur3-newsletter-content">
                                <h3 class="mb-4 text-white">Our Newsletter</h3>
                                <p class="mb-0 fw-light text-color">Subscribe to discover Sri Lanka's finest gemstones, exclusive collections, and artisan jewelry straight to your inbox.</p>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-6 col-md-8">
                            <form class="ur3-newsletter-form d-flex align-items-center gap-4" id="newsletterForm2">
                                <?= csrf_field() ?>
                                <input type="email" name="email" placeholder="Enter your email" class="theme-input" required>
                                <button type="submit" class="template-btn secondary-btn flex-shrink-0"><span>Subscribe Now</span></button>
                            </form>
                            <div id="newsletter-msg-2" class="mt-2"></div>
                        </div>
                    </div>
                </div>

                <div class="ur3-footer-copyright">
                    <div class="row align-items-center g-3">
                        <div class="col-md-6">
                            <p class="mb-0 text-white">© 2026 Notevole. All Rights Reserved</p>
                        </div>
                        <div class="col-md-6">
                            <div class="text-md-end">
                                <img src="<?php echo base_url('assets/images/icons/cards.png'); ?>" alt="cards" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <ul class="footer-instagram-gallery ps-xl-5">
                    <?php for ($i = 1; $i <= 9; $i++) : ?>
                        <li>
                            <img src="<?php echo base_url('assets/images/gallery/insta-' . $i . '.png'); ?>" alt="gallery image" class="img-fluid">
                            <a href="<?php echo base_url('assets/images/gallery/insta-' . $i . '.png'); ?>" data-fancybox="gallery2"><i class="fab fa-instagram"></i></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </div>
        </div>
    </div>
</footer>
<!--footer section end-->

<!-- =========================================
     NEWSLETTER — forms 1 & 2
     handleNewsletterForm() is defined in topnavbar.php
========================================= -->
<script>
    handleNewsletterForm('newsletterForm1', 'newsletter-msg-1', 'Subscribe');
    handleNewsletterForm('newsletterForm2', 'newsletter-msg-2', 'Subscribe Now');
</script>
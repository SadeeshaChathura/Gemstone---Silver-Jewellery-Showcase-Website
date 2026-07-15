<?php include "include/header.php"; 

$currentURL = current_url(true)->getSegment(1); ?>

<?php include "include/topnavbar.php"; ?> 

    <!--breadcrumb section start-->
    <div class="breadcrumb-section pt-40 pb-40" data-background="assets/images/shapes/breadcrumb-bg.jpg">
        <div class="container">
            <p class="breadcrumb-text fw-light mb-0"><a href="index-2.html">Home</a>/<span class="primary-text-color">About Company</span></p>
        </div>
    </div>
    <!--breadcrumb section end-->

    <!--history / about section start--> 
    <section class="company-history bg-white ptb-120 overflow-hidden">
        <div class="container">
            <div class="row g-5 g-lg-4 align-items-center">
                <div class="col-xl-5 col-lg-6">
                    <div class="image-wrapper">
                        <img src="<?php echo base_url('assets/images/about/About_1.png'); ?>" alt="Notevole Ceylon Gems" class="img-fluid">
                    </div>
                </div>
                <div class="ps-xl-5 col-xl-5 col-lg-6">
                    <div class="history-content">
                        <span class="secondary-text-color text-uppercase fs-sm d-block mb-4">About Us</span>
                        <h2 class="display-3 fw-normal mb-5">Heritage & Trust</h2>
                        <h4 class="fw-light mb-4">From the Mines of Rathnapura to the Streets of London</h4>
                        <p class="mb-4 primary-text-color fw-light">
                            Notevole Ceylon Gems was founded on a single principle: <strong>Transparency</strong>. While the gemstone trade is often shrouded in mystery, we operate with a <em>"mine-to-market"</em> philosophy. By sourcing directly from our partners in Sri Lanka, we eliminate the middlemen, ensuring that our UK clients receive the highest quality stones at their true value.
                        </p>
                        <p class="mb-5 fw-light">
                            Our team combines deep Sri Lankan heritage with a sophisticated understanding of the UK jewellery market. Every stone is hand-selected for its <strong>"life"</strong>—the internal fire and brilliance that only a genuine Ceylon gem possesses.
                        </p>
                        <a href="<?= site_url('contact') ?>" class="template-btn primary-btn text-uppercase"><span>Contact Us</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--history / about section end-->

    <!--video section start-->
    <div class="video-box position-relative z-1 overflow-hidden" data-background="assets/images/about/video_bg.png">
        <a href="https://www.youtube.com/watch?v=6WZOxnYi4Cs" data-fancybox class="template-video-btn"><i class="fas fa-play"></i></a>
    </div>
    <!--video sectin end-->

    
    <!--newsticker area start-->
    <div class="ur-ticker-area overflow-hidden">
        <div class="ur-ticker-wrapper primary-bg-color">
            <div class="ur-ticker">
                <span class="text-white text-uppercase">Get 20% Discount on your first product</span>
                <span class="text-white text-uppercase">DISCOVER LATEST COLLECTIONS AND TOP DESIGNERS </span>
                <span class="text-white text-uppercase">10% DISCOUNT FOR REGISTERED USERS</span>
                <span class="text-white text-uppercase">Get 20% Discount on your first product</span>
                <span class="text-white text-uppercase">DISCOVER LATEST COLLECTIONS AND TOP DESIGNERS</span>
                <span class="text-white text-uppercase">10% DISCOUNT FOR REGISTERED USERS</span>
            </div>
        </div>
    </div>
    <!--newsticker area end-->

    <!-- mission area start-->
    <section class="ptb-120 bg-white overflow-hidden">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-xl-4 col-lg-6">
                    <div class="theme-card">
                        <div class="overflow-hidden">
                           <img src="<?php echo base_url('assets/images/about/About_2.png'); ?>" alt="not found" class="img-fluid">
                        </div>
                        <div class="mt-40">
                            <h3 class="mb-30">Our Mission</h3>
                            <p class="fw-light">To provide customers with fully certificated natural gemstones and authentic jewelry by maintaining transparent sourcing, fair pricing, expert guidance, and care.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 d-none d-xl-block">
                    <div class="feature-image about-mission-box">
                       <img src="<?php echo base_url('assets/images/about/About_3.png'); ?>" alt="not found" class="img-fluid">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6">
                    <div>
                        <h3 class="mb-32">Our Vision</h3>
                        <p class="fw-light mb-40">To honor Sri Lankan's gem heritage within a trusted United Kingdom luxury brand.</p>
                        <div class="accordion ur2-accordion" id="ur2_accordion">
                            <div class="accordion-item">
                                <div class="accordion-header">
                                    <a href="#acc_1" data-bs-toggle="collapse" class="collapsed">Celebrating Heritage</a>
                                </div>
                                <div class="accordion-collapse collapse show" id="acc_1" data-bs-parent="#ur2_accordion">
                                    <div class="accordion-body px-0 pb-0">
                                        <p class="mb-0 fw-light mb-0">We honor Sri Lanka’s centuries-old gem heritage by carefully selecting each stone for its natural brilliance and authenticity.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header">
                                    <a href="#acc_2" data-bs-toggle="collapse">Transparency & Trust</a>
                                </div>
                                <div class="accordion-collapse collapse" id="acc_2" data-bs-parent="#ur2_accordion">
                                    <div class="accordion-body px-0 pb-0">
                                        <p class="mb-0 fw-light mb-0">Our mine-to-market philosophy ensures every gem is ethically sourced and fully certified, giving our clients confidence in their purchase.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header">
                                    <a href="#acc_3" data-bs-toggle="collapse">Expert Guidance</a>
                                </div>
                                <div class="accordion-collapse collapse" id="acc_3" data-bs-parent="#ur2_accordion">
                                    <div class="accordion-body px-0 pb-0">
                                        <p class="mb-0 fw-light mb-0">Our team combines deep knowledge of Sri Lankan gemstones with insights into the UK luxury market to provide expert advice and personalized service.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- mission area end-->

    <!--ab feature section start-->
    <section class="ab-feature-section primary-bg-color ptb-120 overflow-hidden">
        <div class="container">
            <div class="row align-items-center justify-content-center g-5">

                <!-- Gems -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="ab-feature-box text-center">
                        <span class="icon-wrapper">
                            <svg width="60" height="60" viewBox="0 0 24 24" fill="white">
                                <path d="M12 2L2 9l10 13 10-13-10-7zm0 2.5L19 9H5l7-4.5zM5 10h14l-7 9-7-9z"/>
                            </svg>
                        </span>
                        <h6 class="text-white mt-4 mb-3">Ceylon Gemstones</h6>
                        <p class="mb-30 fw-light">
                            Genuine gemstones sourced from Sri Lanka, known worldwide for their brilliance and quality.
                        </p>
                    </div>
                </div>

                <!-- Silver Jewellery -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="ab-feature-box text-center">
                        <span class="icon-wrapper">
                            <svg width="60" height="60" viewBox="0 0 24 24" fill="white">
                                <path d="M12 1a5 5 0 00-5 5c0 1.38.56 2.63 1.46 3.54L3 15v4h4l5.46-5.46A5 5 0 1012 1zm0 2a3 3 0 110 6 3 3 0 010-6zm-7 13l4-4 3 3-4 4H5v-3z"/>
                            </svg>
                        </span>
                        <h6 class="text-white mt-4 mb-3">Sterling Silver Jewellery</h6>
                        <p class="mb-30 fw-light">
                            Beautifully crafted silver jewellery combining modern elegance with timeless design.
                        </p>
                    </div>
                </div>

                <!-- UK Shop -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="ab-feature-box text-center">
                        <span class="icon-wrapper">
                            <svg width="60" height="60" viewBox="0 0 24 24" fill="white">
                                <path d="M3 3h13v10h5l-2-4h-3V3H3v12h2a3 3 0 006 0h2a3 3 0 006 0h2v-5h-5V3zM8 17a1 1 0 110 2 1 1 0 010-2zm10 0a1 1 0 110 2 1 1 0 010-2z"/>
                            </svg>
                        </span>
                        <h6 class="text-white mt-4 mb-3">UK Based Shop</h6>
                        <p class="mb-30 fw-light">
                            Proudly based in the United Kingdom, offering fast, secure and reliable delivery.
                        </p>
                    </div>
                </div>

                <!-- Quality -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="ab-feature-box text-center">
                        <span class="icon-wrapper">
                            <svg width="60" height="60" viewBox="0 0 24 24" fill="white">
                                <path d="M12 1l9 4v6c0 5-3.8 9.7-9 11-5.2-1.3-9-6-9-11V5l9-4zm-1 13l-3-3 1.4-1.4L11 11.2l4.6-4.6L17 8l-6 6z"/>
                            </svg>
                        </span>
                        <h6 class="text-white mt-4 mb-3">Trusted Quality</h6>
                        <p class="mb-30 fw-light">
                            Each piece is carefully selected and inspected to ensure authenticity and lasting beauty.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--ab feature section end-->
    


<?php include "include/footerbar.php"; ?>
<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>

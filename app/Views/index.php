<?php include "include/header.php"; ?> 
<?php include "include/topnavbar.php";?> 

<style>
    .product-card {
        text-align: center;
    }

    /* No frame, no border */
    .product-image-wrapper {
        padding: 0;
        background: transparent;
    }

    /* Clean image */
    .product-image-wrapper img {
        max-height: 200px;
        object-fit: contain;
        margin: auto;
        display: block;
    }

    /* Title */
    .product-title a {
        color: #000;
        text-decoration: none;
    }

    /* Price */
    .product-price {
        color: #f36a07;
        font-size: 16px;
    }

    /* Category */
    .product-category {
        color: #777;
    }

    /* Slick arrows */
    .slick-prev:before,
    .slick-next:before {
        color: #000;
    }

    .slick-prev:hover:before,
    .slick-next:hover:before {
        color: #f36a07;
    }
</style>

    <!--hero section start-->
    <section class="ur-hero-section position-relative z-1 overflow-hidden" data-background="assets/images/bg/hero-bg.jpg">
        <span class="circle-white position-absolute z--1 rounded-circle"></span>
        <img src="<?php echo base_url('assets/images/shapes/circle-1.png'); ?>" alt="circle" class="position-absolute end-0 bottom-0 z--1 circle-color">
        <div class="container">
            <div class="ur-hero-slider slider-spacing">
                <div class="ur-hero-single-slide">
                    <div class="row align-items-center">
                        <div class="col-xxl-5 col-xl-6">
                            <div class="hero-left-content">
                                <h5 class="hero-subtitle fw-normal mb-40">Curated for the Connoisseur</h5>
                                <h1 class="hero-title mb-50">The Timeless Brilliance of Ceylon</h1>
                                <a href="<?= site_url('shop'); ?>" class="template-btn primary-btn"><span>Shop Now</span></a>
                            </div>
                        </div>
                        <div class="col-xxl-7 col-xl-6">
                            <div class="hero-right mt-5 mt-xl-0">
                                <img src="<?php echo base_url('assets/images/home1/Girl_1.png'); ?>" alt="girl" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ur-hero-single-slide">
                    <div class="row align-items-center">
                        <div class="col-xxl-5 col-xl-6">
                            <div class="hero-left-content">
                                <h5 class="hero-subtitle fw-normal mb-40">From Sri Lanka to the UK</h5>
                                <h1 class="hero-title mb-50">Ethical Gemstones & Silver Jewelry</h1>
                                <a href="<?= site_url('shop'); ?>" class="template-btn primary-btn"><span>Shop Now</span></a>
                            </div>
                        </div>
                        <div class="col-xxl-7 col-xl-6">
                            <div class="hero-right mt-5 mt-xl-0">
                                <img src="<?php echo base_url('assets/images/home1/Girl_3.png'); ?>" alt="girl" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ur-hero-feature-card d-flex align-items-center bg-white">
            <div class="item-thumb">
                <a href="#"><img src="<?php echo base_url('assets/images/products/ring-sm.png'); ?>" alt="product" class="img-fluid"></a>
            </div>
            <div>
                <h5 class="mb-2 fw-normal">Ceylon Heritage Gem Ring in Silver</h5>
                <p class="text-muted small">Authentic Ceylon craftsmanship with timeless elegance</p>
            </div>
        </div>
    </section>
    <!--hero section end-->

    <!--category section start-->
    <section class="ptb-120 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="text-center mb-60">
                        <h2 class="h1 fw-normal mb-4 wow fadeInUp" data-wow-duration="0.5s">
                            The Origin Story: Why Ceylon?
                        </h2>
                        <p class="mb-0 fw-light wow fadeInUp" data-wow-delay="0.5s" data-wow-duration="0.5s">
                            For over 2,000 years, Sri Lanka has been known as Rathna-Deepa (The Island of Gems).
                            We bridge the gap between these ancient mines and modern British elegance.
                        </p>
                    </div>
                </div>
            </div>
            <div class="ur-category-slider slider-spacing">
                <div class="position-relative pp-overlay-card overflow-hidden">
                    <img src="<?php echo base_url('assets/images/products/Earring.png'); ?>" alt="earrings" class="img-fluid">
                    <span class="category-title position-absolute">Earrings</span>
                    <a href="<?= site_url('shop'); ?>" class="pp-overlay position-absolute">
                        <span>Earrings</span>
                    </a>
                </div>
                <div class="position-relative pp-overlay-card overflow-hidden">
                    <img src="<?php echo base_url('assets/images/products/Neaklace.png'); ?>" alt="necklaces" class="img-fluid">
                    <span class="category-title position-absolute">Necklaces</span>
                    <a href="<?= site_url('shop'); ?>" class="pp-overlay position-absolute">
                        <span>Necklaces</span>
                    </a>
                </div>
                <div class="position-relative pp-overlay-card overflow-hidden">
                    <img src="<?php echo base_url('assets/images/products/Ring.png'); ?>" alt="rings" class="img-fluid">
                    <span class="category-title position-absolute">Rings</span>
                    <a href="<?= site_url('shop'); ?>" class="pp-overlay position-absolute">
                        <span>Rings</span>
                    </a>
                </div>
                <div class="position-relative pp-overlay-card overflow-hidden">
                    <img src="<?php echo base_url('assets/images/products/Bracelet.png'); ?>" alt="bracelets" class="img-fluid">
                    <span class="category-title position-absolute">Bracelets</span>
                    <a href="<?= site_url('shop'); ?>" class="pp-overlay position-absolute">
                        <span>Bracelets</span>
                    </a>
                </div>
                <div class="position-relative pp-overlay-card overflow-hidden">
                    <img src="<?php echo base_url('assets/images/products/Ring.png'); ?>" alt="rings" class="img-fluid">
                    <span class="category-title position-absolute">Rings</span>
                    <a href="<?= site_url('shop'); ?>" class="pp-overlay position-absolute">
                        <span>Rings</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!--category section end-->

    <!--newsticker area start-->
    <div class="ur-ticker-area overflow-hidden">
        <div class="ur-ticker-wrapper primary-bg-color">
            <div class="ur-ticker">
                <span class="text-white text-uppercase">The Notevole Promise</span>
                <span class="text-white text-uppercase">100% Genuine</span>
                <span class="text-white text-uppercase">Ethically Mined</span>
                <span class="text-white text-uppercase">Expertly Certified</span>
            </div>
        </div>
    </div>
    <!--newsticker area end-->

    <!--call to action start-->
    <section class="ur-cta-section position-relative z-1 ptb-120 overflow-hidden bg-white">
        <span class="bg-shape position-absolute z--1 light-bg"></span>
        <div class="container"> 
            <div class="row justify-content-center align-items-center g-5">
                <div class="col-xl-5 col-lg-5">
                    <div class="feature-image-wrapper">
                        <div class="cta-image position-relative">
                            <img src="<?php echo base_url('assets/images/products/F_P_3.png'); ?>" alt="rings" class="img-fluid feature-image wow fadeInUp" data-wow-duration="0.5s">
                            <img src="<?php echo base_url('assets/images/products/F_P_4.png'); ?>" alt="shape" class="position-absolute shape-image d-none d-xl-block wow fadeInUp" data-wow-delay="0.3s">
                        </div>
                    </div>
                    
                </div>
                <div class="col-xl-6 offset-xl-1 col-lg-7 ps-xl-5">
                    <div class="ps-2 ur-cta-content">
                        <h2 class="display-3 mb-32 fw-normal wow fadeInUp" data-wow-duration="0.5s">
                            Featured Collections
                        </h2>

                        <div class="mb-50 wow fadeInUp" data-wow-delay="0.3s" data-wow-duration="0.5s">
                            <p class="fw-bold mb-2">Loose Gemstones</p>
                            <p class="fw-light mb-4">Iconic Royal Blue Sapphires and rare Padparadscha, sourced
                                ethically from Sri Lanka.</p>

                            <p class="fw-bold mb-2">Silver Elegance</p>
                            <p class="fw-light mb-4">Handcrafted sterling silver jewellery featuring genuine Sri Lankan
                                gemstones, designed for timeless elegance.</p>
                        </div>

                        <a href="<?= site_url('shop'); ?>" class="template-btn primary-btn wow fadeInUp" data-wow-delay="0.5s"
                            data-wow-duration="0.5s">
                            <span>Discover More</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--call to action end-->

    <!--deal section start-->
    <section class="primary-bg-color position-relative z-1 overflow-hidden deal-section">
        <span class="dark-overlay d-none d-xxl-block"></span>
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-xl-3">
                    <div>
                        <h2 class="display-3 mb-5 text-white">Today's Curated Gems</h2>
                        <ul class="nav nav-tabs ur-tab-control border-0">
                            <li><a href="#sapphires" class="active" data-bs-toggle="tab">01. Sapphires</a></li>
                            <li><a href="#rubies" data-bs-toggle="tab">02. Rubies</a></li>
                            <li><a href="#silver-jewellery" data-bs-toggle="tab">03. Silver Jewellery</a></li>
                            <li><a href="#artisan-collections" data-bs-toggle="tab">04. Artisan Collections</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="bracelets">
                            <div class="row align-items-center g-4">
                                <div class="col-xl-7 col-lg-7 col-md-6">
                                    <div class="banner-image ps-xl-5 mt-5 mt-xl-0">
                                        <img src="<?php echo base_url('assets/images/products/Curated_Gems_1.png'); ?>" alt="chain" class="img-fluid">
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-5 col-md-6 ps-md-4">
                                    <div class="ur-product-card position-relative bg-white">
                                        <div class="feature-image d-flex align-items-cneter justify-content-center">
                                            <img src="<?php echo base_url('assets/images/products/Curated_Gems_2.png'); ?>" alt="rings" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--deal section end-->

    <!--latest arrival start-->
    <section class="ur-latest-arrival ptb-120 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="text-center">
                        <h2 class="h1 mb-40">Latest Arrivals</h2>
                        <p class="mb-20 fw-light">Discover our newest collection of exquisite gemstones and jewelry pieces.</p>
                    </div>
                </div>
            </div>

            <div class="ur-latest-arrivals-slider slider-spacing">
                <?php
                include_once 'connection/db.php';

                $sql = "SELECT  p.*, c.category_name, (SELECT image_path FROM tbl_product_images  WHERE tbl_product_idtbl_product = p.idtbl_product  AND status = 1 ORDER BY idtbl_product_images ASC LIMIT 1) AS image FROM tbl_product p LEFT JOIN tbl_category c ON p.tbl_category_idtbl_category = c.idtbl_category WHERE p.status = 1 ORDER BY p.insertdatetime DESC LIMIT 6";

                $result = mysqli_query($conn, $sql);

                if ($result && mysqli_num_rows($result) > 0):
                    while ($product = mysqli_fetch_assoc($result)):

                        $image_url = !empty($product['image']) 
                            ? base_url($product['image']) 
                            : base_url('assets/images/products/placeholder.jpg');

                        $price = '£' . number_format($product['price'], 2);
                ?>

                <div class="product-card">

                    <div class="product-image-wrapper">

                        <a href="<?= site_url('product/' . $product['idtbl_product']); ?>">
                            <img src="<?= $image_url; ?>" 
                                alt="<?= htmlspecialchars($product['name']); ?>" 
                                class="img-fluid product-image">
                        </a>

                    </div>

                    <div class="product-info text-center mt-3">

                        <h6 class="product-title mb-2">
                            <a href="<?= site_url('product/' . $product['idtbl_product']); ?>">
                                <?= htmlspecialchars($product['name']); ?>
                            </a>
                        </h6>

                        <div class="product-price fw-bold">
                            <?= $price; ?>
                        </div>

                        <div class="product-category small mt-1">
                            <?= htmlspecialchars($product['category_name'] ?? 'Category'); ?>
                        </div>

                    </div>

                </div>

                <?php
                    endwhile;
                else:
                    for ($i = 1; $i <= 6; $i++):
                ?>

                <div class="product-card">
                    <div class="product-image-wrapper overflow-hidden">

                        <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"
                            class="img-fluid product-image">

                        <div
                            class="product-overlay position-absolute w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="action-btn">
                                <a data-product-id="<?= $product['idtbl_product']; ?>"
                                    href="<?= site_url('product/details/' . $product['idtbl_product']); ?>" class="eye-btn">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                            </div>
                        </div>

                    </div>

                    <div class="product-info text-center mt-3">

                        <h6 class="product-title mb-2">
                            <a href="<?= site_url('product/details/' . $product['idtbl_product']); ?>">
                                <?= htmlspecialchars($product['name']); ?>
                            </a>
                        </h6>

                        <div class="product-price fw-bold">
                            <?= $price; ?>
                        </div>

                        <div class="product-category small mt-1">
                            <?= htmlspecialchars($product['category_name'] ?? 'Category'); ?>
                        </div>

                    </div>
                </div>

                <?php
                    endfor;
                endif;

                mysqli_close($conn);
                ?>
            </div>

            <div class="text-center mt-60">
                <a href="<?= site_url('shop'); ?>" class="template-btn primary-btn">
                    <span>View All Products</span>
                </a>
            </div>
        </div>
    </section>
    <!--latest arrival end-->

    <!--feedback section start-->
    <section class="ptb-120 feedback-section overflow-hidden position-relative z-1" data-background="<?php echo base_url('assets/images/banner/bg-overlay.jpg'); ?>">
        <img src="<?php echo base_url('assets/images/shapes/Email_Image_3.png'); ?>" alt="neaklace" class="position-absolute start-0 top-0 z--1 neaklace-shape">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-xl-6 col-lg-6 order-2 order-lg-1">
                    <div class="section-content">
                        <span class="fw-light fs-sm text-white">YOUR WORDS</span>
                        <h2 class="h1 mt-4 mb-5 text-white">Our Customer Testimonial</h2>
                        <div class="ur-feedback-slider slider-spacing">
                            <div class="ur-feedback-single">
                                <p class="fw-light mb-4">“Globally recaptiualize world channels and virtual niche markets enhance premium initiatives enabled technology extend powered whereas sticky services reconceptualize optimal”</p>
                                <h3 class="text-white mb-0">Antor Walid</h3>
                                <span class="fs-sm fw-light text-white">DESIGNER</span>
                            </div>
                            <div class="ur-feedback-single">
                                <p class="fw-light mb-4">“Globally recaptiualize world channels and virtual niche markets enhance premium initiatives enabled technology extend powered whereas sticky services reconceptualize optimal”</p>
                                <h3 class="text-white mb-0">Jacyka Jacy</h3>
                                <span class="fs-sm fw-light text-white">Developer</span>
                            </div>
                            <div class="ur-feedback-single">
                                <p class="fw-light mb-4">“Globally recaptiualize world channels and virtual niche markets enhance premium initiatives enabled technology extend powered whereas sticky services reconceptualize optimal”</p>
                                <h3 class="text-white mb-0">Devid Lyes</h3>
                                <span class="fs-sm fw-light text-white">Manager</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 order-1 order-lg-2">
                    <div class="feedback-clients-thumbail-slider slider-spacing">
                        <div class="single-item">
                            <img src="<?php echo base_url('assets/images/clients/client-lg-1.jpg'); ?>" alt="not found" class="img-fluid">
                        </div>  
                        <div class="single-item">
                            <img src="<?php echo base_url('assets/images/clients/client-lg-2.jpg'); ?>" alt="not found" class="img-fluid">
                        </div>  
                        <div class="single-item">
                            <img src="<?php echo base_url('assets/images/clients/client-lg-3.jpg'); ?>" alt="not found" class="img-fluid">
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--feedback section end-->

    <!--brand slider start-->
    <!-- <div class="brand-section ptb-120 bg-white">
        <div class="container">
            <div class="ur-brand-slider slider-spacing">
                <div class="ur-brand-single text-center">
                    <a href="#">
                        <img src="<?php echo base_url('assets/images/brands/brand-1.png'); ?>" alt="brand" class="img-fluid">
                    </a>
                </div>
                <div class="ur-brand-single text-center">
                    <a href="#">
                        <img src="<?php echo base_url('assets/images/brands/brand-2.png'); ?>" alt="brand" class="img-fluid">
                    </a>
                </div>
                <div class="ur-brand-single text-center">
                    <a href="#">
                        <img src="<?php echo base_url('assets/images/brands/brand-3.png'); ?>" alt="brand" class="img-fluid">
                    </a>
                </div>
                <div class="ur-brand-single text-center">
                    <a href="#">
                        <img src="<?php echo base_url('assets/images/brands/brand-4.png'); ?>" alt="brand" class="img-fluid">
                    </a>
                </div>
                <div class="ur-brand-single text-center">
                    <a href="#">
                        <img src="<?php echo base_url('assets/images/brands/brand-5.png'); ?>" alt="brand" class="img-fluid">
                    </a>
                </div>
                <div class="ur-brand-single text-center">
                    <a href="#">
                        <img src="<?php echo base_url('assets/images/brands/brand-5.png'); ?>" alt="brand" class="img-fluid">
                    </a>
                </div>
            </div>
        </div>
    </div> -->
    <!--brand slider end-->

    <!--devider-->
    <span class="theme-devider"></span>

    <!--blog section start-->
    <!--why ceylon gems section start-->
<!--why ceylon gems section start-->
<section class="ptb-120 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="image-wrapper wow fadeInLeft" data-wow-duration="0.8s">
                    <img src="<?php echo base_url('assets/images/gallery/gem-luminosity.jpg'); ?>" alt="Ceylon Sapphire" class="img-fluid rounded shadow">
                </div>
            </div>

            <!-- Right content -->
            <div class="col-lg-6">
                <div class="content-wrapper wow fadeInRight" data-wow-duration="0.8s">
                    <span class="secondary-text-color fs-sm text-uppercase mb-3 d-block">Educational Insight</span>
                    <h2 class="h1 fw-normal mb-4">The "Luminosity Factor"</h2>
                    <p class="fw-light mb-4">
                        Sri Lankan sapphires are celebrated worldwide for their <strong>exceptional clarity</strong> and <strong>low iron content</strong>, allowing more light to pass through each stone. This creates a brilliance that remains radiant even in low-light conditions—a crucial feature for the UK’s climate.
                    </p>

                    <!-- Key Highlights -->
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="fas fa-gem primary-text-color me-2"></i>Hand-selected for maximum clarity and sparkle</li>
                        <li class="mb-3"><i class="fas fa-map-marker-alt primary-text-color me-2"></i>Sourced directly from Rathnapura mines</li>
                        <li class="mb-3"><i class="fas fa-lightbulb primary-text-color me-2"></i>Lower iron content enhances natural brilliance</li>
                    </ul>

                    <a href="<?php echo base_url('shop'); ?>" class="template-btn primary-btn text-uppercase"><span>Shop Now</span></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--why ceylon gems section end-->
    <!--why ceylon gems section end-->
    <!--blog section end-->

<?php include "include/footerbar.php"; ?>
<?php include "include/footerscripts.php"; ?>
<script>
    $(document).ready(function () {
        $('.ur-latest-arrivals-slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2500,
            arrows: false,
            dots: false,
            infinite: true,
            speed: 600,
            pauseOnHover: true,

            responsive: [{
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    });
</script>
<?php include "include/footer.php"; ?>

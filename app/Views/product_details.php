<?php include "include/header.php"; ?>
<?php include "include/topnavbar.php"; ?>

    <!--breadcrumb section start-->
    <div class="breadcrumb-section pt-40 pb-40" data-background="assets/images/shapes/breadcrumb-bg.jpg">
        <div class="container">
            <p class="breadcrumb-text fw-light mb-0">
                <a href="<?= base_url('home') ?>">Home</a>/
                <a href="<?= base_url('shop') ?>">Shop</a>/
                <span class="primary-text-color">Product Details</span>
            </p>
        </div>
    </div>
    <!--breadcrumb section end-->

    <!--product details section start-->
    <section class="product-details-section bg-white ptb-120">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-6">
                    <div class="product-gallery bg-white border rounded-4 shadow-sm p-4">
                        <div class="main-image position-relative overflow-hidden rounded-4 mb-4" id="mainImageContainer">
                            <span class="badge status-badge position-absolute top-3 start-3 shadow-sm"><?= esc($product['status_label']) ?></span>
                            <img id="mainImage" src="<?= esc($product['images'][0]['url'] ?? 'assets/images/products/placeholder.jpg') ?>" alt="Product" class="img-fluid w-100 zoom-image">
                        </div>
                        <div id="imageThumbs" class="d-flex flex-wrap gap-3">
                            <?php foreach ($product['images'] as $index => $image): ?>
                            <button type="button" class="thumb-btn rounded-4 <?= $index === 0 ? 'active' : '' ?>" data-image-index="<?= $index ?>">
                                <img src="<?= esc($image['url']) ?>" alt="<?= esc($image['alt']) ?>" class="img-fluid">
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="product-info py-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 gap-3">
                            <a href="#" class="category-btn text-uppercase fs-xs badge-category"><?= esc($product['category_name'] ?? 'Category') ?></a>
                        </div>
                        <h1 class="product-title mb-3"><?= esc($product['name']) ?></h1>

                        <div class="d-flex align-items-center justify-content-between mb-3 gap-3">
                            <div>
                                <?php
                                    $price          = (float) ($product['price'] ?? 0);
                                    $discount       = (float) ($product['discount'] ?? 0);
                                    $discountAmount = ($discount > 0) ? ($price * $discount / 100) : 0;
                                    $finalPrice     = $price - $discountAmount;
                                ?>
                                <div class="price-wrapper">
                                    <?php if ($discount > 0): ?>
                                        <span class="badge-discount mb-2 d-inline-block"><?= $discount ?>% OFF</span>
                                        <div class="price-display text-success">£<?= number_format($finalPrice, 2) ?></div>
                                        <div class="old-price text-muted"><del>£<?= number_format($price, 2) ?></del></div>
                                    <?php else: ?>
                                        <div class="price-display">£<?= number_format($price, 2) ?></div>
                                    <?php endif; ?>
                                </div>
                                <span class="text-muted small">Premium quality, verified product</span>
                            </div>

                            <?php if ($product['stock_status'] == 1): ?>
                                <span class="badge badge-stock-in"><i class="fas fa-check-circle"></i> In Stock</span>
                            <?php else: ?>
                                <span class="badge badge-stock-out"><i class="fas fa-times-circle"></i> Out of Stock</span>
                            <?php endif; ?>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Color</span>
                                <p class="mb-0 fw-medium"><?= esc($product['color'] ?? 'N/A') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Weight</span>
                                <p class="mb-0 fw-medium"><?= esc($product['weight'] ?? 'N/A') ?>g</p>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Shape</span>
                                <p class="mb-0 fw-medium"><?= esc($product['shape'] ?? 'N/A') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Cut</span>
                                <p class="mb-0 fw-medium"><?= esc($product['cut'] ?? 'N/A') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Measurements</span>
                                <p class="mb-0 fw-medium"><?= esc($product['measurements'] ?? 'N/A') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Species</span>
                                <p class="mb-0 fw-medium"><?= esc($product['species'] ?? 'N/A') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Variety</span>
                                <p class="mb-0 fw-medium"><?= esc($product['variety'] ?? 'N/A') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-uppercase small text-muted">Added</span>
                                <p class="mb-0 fw-medium"><?= esc($product['insertdatetime_formatted']) ?></p>
                            </div>
                        </div>

                        <div class="product-description mt-4">
                            <h5 class="mb-3">Description</h5>
                            <p class="mb-0 text-muted description-text"><?= strip_tags($product['description'] ?? 'No description available.') ?></p>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="d-flex align-items-center mt-4 gap-3 flex-wrap">
                            <a href="<?= base_url('contact') ?>" class="inquire_now_btn btn btn-dark shadow-sm">
                                Inquire Now
                                <span class="ms-2"><i class="fa-solid fa-message"></i></span>
                            </a>

                            <!-- CERTIFICATE BUTTON -->
                            <?php if (!empty($product['certificate'])): ?>
                                <button type="button" class="btn btn-certificate shadow-sm" data-bs-toggle="modal" data-bs-target="#certificateModal">
                                    <i class="fa-solid fa-certificate me-2"></i> View Certificate
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-certificate-none shadow-sm" disabled>
                                    <i class="fa-solid fa-certificate me-2"></i> No Certificate
                                </button>
                            <?php endif; ?>

                            <a href="<?= base_url('shop') ?>" class="btn btn-outline-secondary">Back to Shop</a>
                        </div>

                        <div class="product-meta mt-5 pt-4">
                            <div class="d-flex align-items-center flex-wrap gap-3 mb-3">
                                <span class="text-uppercase small text-muted">Share:</span>
                                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                            </div>
                            <div class="d-flex align-items-center flex-wrap gap-3">
                                <span class="text-uppercase small text-muted">Payments accepted:</span>
                                <img src="<?php echo base_url('assets/images/icons/cards.png'); ?>" alt="cards" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--product details section end-->

    <!-- =============================================
         CERTIFICATE MODAL
    ============================================= -->
    <?php if (!empty($product['certificate'])): ?>
        
    <?php
        $certFile = $product['certificate'];
        $certUrl  = base_url($certFile);
        $certExt  = strtolower(pathinfo($certFile, PATHINFO_EXTENSION));
        $isPdf    = ($certExt === 'pdf');
        $isImage  = in_array($certExt, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
    ?>
    <div class="modal fade" id="certificateModal" tabindex="-1" aria-labelledby="certificateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                <!-- Modal Header -->
                <div class="modal-header certificate-modal-header px-4 py-3">
                    <div class="d-flex align-items-center gap-3">
                        <!-- Icon wrap — orange accent -->
                        <div class="cert-icon-wrap">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0" id="certificateModalLabel">Product Certificate</h5>
                            <p class="mb-0 small cert-subtitle"><?= esc($product['name']) ?></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <!-- Download Button — orange -->
                        <a href="<?= $certUrl ?>" download class="btn btn-download-cert btn-sm">
                            <i class="fa-solid fa-download me-1"></i> Download
                        </a>
                        <!-- Open in New Tab — outlined orange -->
                        <a href="<?= $certUrl ?>" target="_blank" class="btn btn-open-cert btn-sm">
                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open
                        </a>
                        <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-0 certificate-modal-body">
                    <?php if ($isPdf): ?>
                        <!-- PDF Viewer -->
                        <div class="cert-pdf-wrap">
                            <iframe
                                src="<?= $certUrl ?>#toolbar=1&navpanes=0&scrollbar=1&view=FitH"
                                class="cert-iframe"
                                title="Product Certificate PDF">
                            </iframe>
                        </div>
                    <?php elseif ($isImage): ?>
                        <!-- Image Viewer -->
                        <div class="cert-image-wrap text-center p-4">
                            <img src="<?= $certUrl ?>"
                                 alt="Product Certificate"
                                 class="cert-image img-fluid rounded-3 shadow-sm">
                        </div>
                    <?php else: ?>
                        <!-- Unsupported format fallback -->
                        <div class="cert-fallback text-center py-5">
                            <div class="cert-fallback-icon mb-4">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <h5 class="mb-3" style="color: #162c5b;">Preview not available</h5>
                            <p class="text-muted mb-4">This certificate format cannot be previewed in the browser.</p>
                            <a href="<?= $certUrl ?>" download class="btn btn-download-cert">
                                <i class="fa-solid fa-download me-2"></i> Download Certificate
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer certificate-modal-footer px-4 py-3 justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-shield-halved" style="color: #f36a07;"></i>
                        <span class="small" style="color: #162c5b; font-weight: 500;">Verified &amp; authenticated certificate</span>
                    </div>
                    <button type="button" class="btn btn-close-footer" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>
    <?php endif; ?>

    <style>
        .product-details-section { background: #f8f9fb; }
        .product-gallery { background: #ffffff; }
        .main-image {
            min-height: 420px;
            background: #fff;
            transition: box-shadow 0.25s ease;
        }
        .main-image:hover { box-shadow: 0 28px 80px rgba(0,0,0,0.12); }
        .zoom-image {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease, transform-origin 0.1s ease;
            transform-origin: center center;
            will-change: transform;
        }
        .main-image:hover .zoom-image { transform: scale(1.75); }
        .thumb-btn {
            width: 84px;
            height: 84px;
            border: 1px solid transparent;
            padding: 0;
            background: #ffffff;
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .thumb-btn img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .thumb-btn.active,
        .thumb-btn:hover {
            border-color: #162c5b;
            box-shadow: 0 12px 24px rgba(22, 44, 91, 0.15);
        }
        .product-info { min-height: 100%; }
        .product-info h1,
        .product-info .price-display,
        .product-info .description-text { margin-bottom: 0; }
        .category-btn {
            color: #f36a07;
            background: #ffffff;
            border: 1px solid #f36a07;
            padding: 6px 14px;
            border-radius: 999px;
            text-decoration: none;
            letter-spacing: 0.02em;
        }
        .product-title {
            font-size: 2.35rem;
            line-height: 1.05;
            font-weight: 700;
            letter-spacing: -0.03em;
        }
        .price-display {
            font-size: 2.4rem;
            font-weight: 700;
            color: #162c5b;
        }
        .price-display.text-success {
            color: #162c5b !important;
            font-size: 2.4rem;
            font-weight: 700;
        }
        .status-badge {
            background: #162c5b;
            color: #fff;
            font-size: 0.8rem;
            padding: 10px 18px;
            border-radius: 999px;
            letter-spacing: 0.02em;
        }
        .badge-category { font-size: 0.75rem; padding: 8px 14px; }
        .badge-stock-in {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: #fff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(40,167,69,0.25);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-stock-out {
            background: linear-gradient(135deg, #dc3545, #6c757d);
            color: #fff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(220,53,69,0.25);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .price-wrapper { display: flex; flex-direction: column; gap: 4px; }
        .badge-discount {
            background: linear-gradient(135deg, #ff3d3d, #ff7b7b);
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(255,61,61,0.3);
            width: fit-content;
        }
        .old-price { font-size: 20px; }
        .product-description h5 { font-size: 1.05rem; font-weight: 600; }
        .description-text { color: #6c757d; line-height: 1.8; }
        .inquire_now_btn {
            background: #162c5b;
            color: #fff;
            padding: 12px 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            transition: background 0.3s ease, transform 0.3s ease;
            text-decoration: none;
        }
        .inquire_now_btn:hover {
            background: #0e1e3f;
            transform: translateY(-2px);
            color: #fff;
        }
        .social-icon {
            width: 50px;
            height: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            background: #ffffff;
            transition: background 0.25s ease, transform 0.25s ease;
            text-decoration: none;
        }
        .social-icon:hover {
            background: #162c5b;
            transform: translateY(-2px);
            border-color: #162c5b;
        }
        .social-icon i { font-size: 20px; color: #495057; }
        .social-icon:hover i { color: #ffffff; }

        .btn-certificate {
            background: #f36a07;
            color: #fff;
            padding: 12px 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            border: none;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 15px rgba(243, 106, 7, 0.35);
        }
        .btn-certificate:hover {
            background: #d45a00;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(243, 106, 7, 0.45);
            color: #fff;
        }
        .btn-certificate-none {
            background: #e9ecef;
            color: #adb5bd;
            padding: 12px 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            border: none;
            font-weight: 600;
            cursor: not-allowed;
        }

        .certificate-modal-header {
            background: #162c5b;
            border-bottom: 3px solid #f36a07;
        }
        .certificate-modal-header .modal-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .cert-subtitle {
            color: rgba(255, 255, 255, 0.65) !important;
            font-size: 13px;
        }

        .cert-icon-wrap {
            width: 46px;
            height: 46px;
            background: #f36a07;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            box-shadow: 0 4px 12px rgba(243, 106, 7, 0.4);
            flex-shrink: 0;
        }

        .btn-download-cert {
            background: #f36a07;
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 7px 18px;
            font-weight: 600;
            font-size: 13px;
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .btn-download-cert:hover {
            background: #d45a00;
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-open-cert {
            background: transparent;
            color: #fff;
            border: 1.5px solid rgba(255, 255, 255, 0.5);
            border-radius: 999px;
            padding: 7px 18px;
            font-weight: 500;
            font-size: 13px;
            transition: border-color 0.25s ease, background 0.25s ease;
        }
        .btn-open-cert:hover {
            border-color: #f36a07;
            background: rgba(243, 106, 7, 0.15);
            color: #fff;
        }

        .certificate-modal-body {
            background: #f4f6fa;
            min-height: 500px;
        }

        .cert-pdf-wrap {
            width: 100%;
            height: 75vh;
        }
        .cert-iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        .cert-image-wrap { background: #f4f6fa; }
        .cert-image {
            max-height: 75vh;
            width: auto;
            max-width: 100%;
            border: 3px solid #162c5b;
        }

        .cert-fallback { background: #f4f6fa; }
        .cert-fallback-icon {
            width: 80px;
            height: 80px;
            background: rgba(22, 44, 91, 0.08);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #162c5b;
            margin: 0 auto;
        }

        .certificate-modal-footer {
            background: #ffffff;
            border-top: 2px solid #162c5b;
        }

        .btn-close-footer {
            background: #000000;
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 7px 22px;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .btn-close-footer:hover {
            background: #162c5b;
            color: #ffffff;
            transform: translateY(-1px);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainImage   = document.getElementById('mainImage');
            const imageThumbs = document.querySelectorAll('#imageThumbs button');
            const container   = document.getElementById('mainImageContainer');
            const images      = <?= json_encode($product['images']) ?>;

            imageThumbs.forEach(button => {
                button.addEventListener('click', function () {
                    const idx = this.getAttribute('data-image-index');
                    if (images[idx]) {
                        mainImage.src = images[idx].url;
                        mainImage.alt = images[idx].alt;
                        imageThumbs.forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                    }
                });
            });

            if (container && mainImage) {
                container.addEventListener('pointermove', function (event) {
                    const rect = container.getBoundingClientRect();
                    const x = ((event.clientX - rect.left) / rect.width) * 100;
                    const y = ((event.clientY - rect.top) / rect.height) * 100;
                    mainImage.style.transformOrigin = `${x}% ${y}%`;
                });
                container.addEventListener('pointerleave', function () {
                    mainImage.style.transformOrigin = 'center center';
                });
            }

            const certModal = document.getElementById('certificateModal');
            if (certModal) {
                const iframe = certModal.querySelector('.cert-iframe');
                if (iframe) {
                    const certSrc = iframe.src;
                    iframe.src    = '';
                    certModal.addEventListener('shown.bs.modal', function () {
                        if (!iframe.src || iframe.src === window.location.href) {
                            iframe.src = certSrc;
                        }
                    });
                    certModal.addEventListener('hidden.bs.modal', function () {
                        iframe.src = '';
                    });
                }
            }
        });
    </script>

<?php include "include/footerbar.php"; ?>
<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>
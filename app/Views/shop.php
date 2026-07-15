<?php include "include/header.php"; 

$currentURL = current_url(true)->getSegment(1); ?>

<?php include "include/topnavbar.php"; ?> 

    <!--breadcrumb section start-->
    <div class="breadcrumb-section pt-40 pb-40" data-background="assets/images/shapes/breadcrumb-bg.jpg">
        <div class="container">
            <p class="breadcrumb-text fw-light mb-0"><a href="index.php">Home</a>/<span class="primary-text-color">Shop</span></p>
        </div>
    </div>
    <!--breadcrumb section end-->

    <!--shop section start-->
    <section class="shop-section bg-white ptb-120">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-4 order-2 order-xl-1">
                    <div class="shop-sidebar pe-xl-5 mt-5 mt-xl-0">

                        <!-- Search Widget -->
                        <div class="sidebar-widget search-widget">
                            <div class="mb-3">
                                <input id="shopSearch" type="text" placeholder="Search Here..." class="theme-input fw-light w-100">
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <button id="shopReset" type="button" class="template-btn primary-btn"><span>Reset</span></button>
                                <span class="text-muted small mb-0">Search, filter &amp; sort products</span>
                            </div>
                        </div>

                        <!-- Categories Widget (DB-driven) -->
                        <div class="sidebar-widget categories-widget mt-60">
                            <h4 class="widget-title position-relative fw-normal mb-5">Categories</h4>
                            <ul class="sidebar-check-fields">
                                <?php foreach ($categories as $cat): ?>
                                <li>
                                    <label>
                                        <input type="checkbox"
                                               class="shop-filter shop-category"
                                               value="<?= esc($cat['idtbl_category']) ?>">
                                        <span><?= esc($cat['category_name']) ?></span>
                                    </label>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Price Filter Widget -->
                        <div class="sidebar-widget filter-widget mt-60">
                            <h4 class="widget-title position-relative mb-5">Filter by price</h4>
                            <div class="ur-pricing-range"></div>
                            <div class="row g-3 mt-4">
                                <div class="col-6">
                                    <label class="form-label">Min</label>
                                    <input id="priceMin" type="number"
                                           value="<?= esc($priceRange['min']) ?>"
                                           min="<?= esc($priceRange['min']) ?>"
                                           max="<?= esc($priceRange['max']) ?>"
                                           class="theme-input w-100">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Max</label>
                                    <input id="priceMax" type="number"
                                           value="<?= esc($priceRange['max']) ?>"
                                           min="<?= esc($priceRange['min']) ?>"
                                           max="<?= esc($priceRange['max']) ?>"
                                           class="theme-input w-100">
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-4">
                                <p class="mb-0">
                                    <label for="amount">Range:</label>
                                    <input type="text" id="amount" readonly class="theme-input fw-light" style="width: 150px;">
                                </p>
                                <button id="priceFilterBtn" type="button" class="submit-btn">
                                    Apply<span class="ms-2"><i class="fas fa-arrow-right"></i></span>
                                </button>
                            </div>
                        </div>

                        <!-- Color Select Widget (DB-driven) -->
                        <?php if (!empty($colors)): ?>
                        <div class="sidebar-widget color-select-widget mt-60">
                            <h4 class="widget-title position-relative mb-5">Select Color</h4>
                            <ul class="color-select">
                                <?php foreach ($colors as $colorRow):
                                    $colorName = esc($colorRow['color']);
                                    // Generate a CSS-safe slug for the color class
                                    $colorSlug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $colorRow['color']));
                                ?>
                                <li class="color-item">
                                <label class="color-box border rounded d-flex align-items-center gap-2 p-2">
                                    <input type="checkbox"
                                        class="shop-filter shop-color"
                                        value="<?= $colorName ?>">

                                    <span class="color-label">
                                        <?= $colorName ?>
                                    </span>
                                </label>
                            </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Products Grid Column -->
                <div class="col-xl-8 order-1 order-xl-2">
                    <div class="shop-grid">
                        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                            <p class="mb-0 fw-light" id="shopResultsText">Loading products…</p>
                            <div class="d-flex align-items-center gap-4">
                                <div class="select-wrapper">
                                    <select id="shopSort" class="nice_select">
                                        <option value="default">Default Sorting</option>
                                        <option value="price_asc">Sort by Price: Low to High</option>
                                        <option value="price_desc">Sort by Price: High to Low</option>
                                        <option value="newest">Sort by Newest</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Products will be injected here by JS -->
                        <div class="products-grid mt-40">
                            <div id="shopProductsGrid" class="row g-4">
                                <!-- Skeleton loader shown while AJAX loads -->
                                <?php for ($i = 0; $i < 6; $i++): ?>
                                <div class="col-lg-4 col-md-6 shop-skeleton">
                                    <div class="ur-product-card position-relative card-sm-small">
                                        <div class="feature-image light-bg" style="min-height:220px; background:#f0f0f0; animation: pulse 1.5s infinite;"></div>
                                        <div class="mt-4">
                                            <div style="height:12px;width:60%;background:#eee;border-radius:4px;margin-bottom:8px;animation:pulse 1.5s infinite;"></div>
                                            <div style="height:16px;width:80%;background:#eee;border-radius:4px;margin-bottom:8px;animation:pulse 1.5s infinite;"></div>
                                            <div style="height:14px;width:40%;background:#eee;border-radius:4px;animation:pulse 1.5s infinite;"></div>
                                        </div>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <nav id="shopPagination" aria-label="Shop pagination" class="mt-50"></nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--shop section end-->

    <!-- Pass PHP config to JS -->
    <script>
        window.shopConfig = {
            ajaxUrl: '<?= base_url('shop/getProducts') ?>',
            productUrl: '<?= base_url('product') ?>',
            priceMin: <?= (float) $priceRange['min'] ?>,
            priceMax: <?= (float) $priceRange['max'] ?>
        };
    </script>

    <style>
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        /* Custom pagination styling for black theme */
        #shopPagination .pagination-dark .page-link {
            background-color: #000;
            border-color: #000;
            color: #fff;
        }

        #shopPagination .pagination-dark .page-link:hover {
            background-color: #333;
            border-color: #333;
            color: #fff;
        }

        #shopPagination .pagination-dark .page-item.active .page-link {
            background-color: #000;
            border-color: #000;
            color: #fff;
        }

        #shopPagination .pagination-dark .page-item.disabled .page-link {
            background-color: #000;
            border-color: #000;
            color: #666;
        }

        .product-card {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            transition: 0.3s ease;
            border: 1px solid #eee;
        }

        .product-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transform: translateY(-4px);
        }

        /* IMAGE */
        .feature-image {
            border-radius: 8px;
            padding: 10px;
        }

        .product-img {
            transition: 0.3s ease;
            max-height: 220px;
            object-fit: contain;
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        /* INFO AREA */
        .product-info {
            gap: 10px;
        }

        /* EYE BUTTON (OUTSIDE IMAGE) */
        .eye-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #f5f5f5;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s ease;
            font-size: 15px;
        }

        .eye-btn:hover {
            background: #000;
            color: #fff;
        }

        .inquire_now_btn {
            background: #000;
            color: #fff;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: 0.3s ease;
        }

        .inquire_now_btn:hover {
            background: #333;
            transform: translateY(-2px);
        }
        .price-wrapper {
            font-size: 14px;
        }

        .price-wrapper .text-decoration-line-through {
            font-size: 13px;
        }

        .badge.bg-danger {
            font-size: 12px;
            padding: 5px 8px;
            border-radius: 6px;
        }
    </style>

<?php include "include/footerbar.php"; ?>
<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>
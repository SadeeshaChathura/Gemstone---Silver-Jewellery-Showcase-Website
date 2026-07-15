(function($){

    /*
        1. Data Background Function
        2. Scroll top button
        3. Offcanvus toggle
        4. Theme Slider Functions
        5. Pricing Range Slider
        6. Nice Select
        7. Shop Grid: AJAX-based search, filtering, sorting, and pagination
        8. Checkout Toggle
        9. Header Sticky
        10. Mobile Menu
        11. Header Search 
        12. Preloader
        13. Fancybox
        14. Countdown
        15. Cart Drawer
        16. Wow Js
        17. Accordion Boxs
    */


    //1. Data Background Set
    $('[data-background]').each(function () {
        $(this).css('background-image', 'url(' + $(this).attr('data-background') + ')');
    });

    //2. Scroll top button
    $(window).on("scroll", function(){
        var scrollBar = $(this).scrollTop();
        if(scrollBar > 150 ) {
            $(".scroll-top-btn").fadeIn();
        } else {
            $(".scroll-top-btn").fadeOut();
        }
    })
    $(".scroll-top-btn").on("click", function(){
        $("body,html").animate({ scrollTop: 0 });
    });


    //3. Offcanvus toggle
    $(".offcanvus-toggle").on("click", function () {
        $(".offcanvus-box").addClass("active");
    });
    $(".offcanvus-close").on("click", function(){
        $(".offcanvus-box").removeClass("active");
    });
    $(document).on("mouseup", function (e) {
        var offCanvusMenu = $(".offcanvus-box");
        if (!offCanvusMenu.is(e.target) && offCanvusMenu.has(e.target).length === 0) {
            $(".offcanvus-box").removeClass("active");
        }
    });


    //4. Theme Sliders
    $(".theme-slider").slick({});

    $(".ur-hero-slider").slick({
        slidesToShow: 1, autoplay: true, speed: 700, fade: true, dots: true,
        prevArrow: '<button type="button" class="prev-arrow"><i class="fa-solid fa-angle-up"></i></button>',
        nextArrow: '<button type="button" class="next-arrow"><i class="fa-solid fa-angle-down"></i></button>'
    });

    $(".ur-category-slider").slick({
        slidesToShow: 4, arrows: false, autoplay: true, speed: 700,
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 3 } },
            { breakpoint: 992,  settings: { slidesToShow: 2 } },
            { breakpoint: 576,  settings: { slidesToShow: 1 } }
        ]
    });

    $(".feature-product-slider").slick({
        slidesToShow: 4, autoplay: true, speed: 700,
        prevArrow: "<button class='prev-arrow'><i class='fa-solid fa-chevron-left'></i></button>",
        nextArrow: "<button class='next-arrow'><i class='fa-solid fa-chevron-right'></i></button>",
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 3 } },
            { breakpoint: 992,  settings: { slidesToShow: 2 } },
            { breakpoint: 500,  settings: { slidesToShow: 1 } }
        ]
    });

    $(".ur-brand-slider").slick({
        slidesToShow: 5, autoplay: true, speed: 700, arrows: false,
        responsive: [
            { breakpoint: 992, settings: { slidesToShow: 4 } },
            { breakpoint: 768, settings: { slidesToShow: 3 } },
            { breakpoint: 450, settings: { slidesToShow: 2 } }
        ]
    });

    $(".ur-feedback-slider").slick({
        slidesToShow: 1, autoplay: true, speed: 700, arrows: false, dots: true,
        asNavFor: '.feedback-clients-thumbail-slider'
    });

    $(".feedback-clients-thumbail-slider").slick({
        slidesToShow: 1, autoplay: true, speed: 700, arrows: false,
        asNavFor: '.ur-feedback-slider', fade: true, cssEase: 'linear'
    });

    $(".instagram-slider").slick({
        slidesToShow: 3, autoplay: true, speed: 700, centerMode: true, centerPadding: 0,
        prevArrow: "<button class='prev-arrow'><i class='fa-solid fa-chevron-left'></i></button>",
        nextArrow: "<button class='next-arrow'><i class='fa-solid fa-chevron-right'></i></button>",
        responsive: [{ breakpoint: 768, settings: { slidesToShow: 2, centerMode: false } }]
    });

    $(".ur2-hero-slider").slick({
        slidesToShow: 1, autoplay: true, speed: 700, arrows: false, pauseOnHover: false, fade: true
    });

    $(".ur2-feedback-slider").slick({
        slidesToShow: 1, autoplay: true, speed: 700,
        prevArrow: '<button type"button" class="prev-arrow"><svg width="41" height="26" viewBox="0 0 41 26" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.15625 12.6094C0.921875 12.8438 0.921875 13.2344 1.15625 13.4688L13.0312 25.3438C13.1094 25.5 13.2656 25.5 13.5 25.5C13.6562 25.5 13.8125 25.4219 13.8906 25.2656C14.125 25.0312 14.125 24.6406 13.8906 24.4062L3.10938 13.625H40.375C40.6875 13.625 41 13.3906 41 13C41 12.6875 40.6875 12.375 40.375 12.375H3.10938L13.8906 1.59375C14.125 1.35938 14.125 0.96875 13.8906 0.734375C13.6562 0.5 13.2656 0.5 13.0312 0.734375L1.15625 12.6094Z" fill="#121111"/></svg></button>',
        nextArrow: '<button type"button" class="next-arrow"><svg width="41" height="26" viewBox="0 0 41 26" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39.8438 12.6094C40.0781 12.8438 40.0781 13.2344 39.8438 13.4688L27.9688 25.3438C27.8906 25.5 27.7344 25.5 27.5 25.5C27.3438 25.5 27.1875 25.4219 27.1094 25.2656C26.875 25.0312 26.875 24.6406 27.1094 24.4062L37.8906 13.625H0.625C0.3125 13.625 0 13.3906 0 13C0 12.6875 0.3125 12.375 0.625 12.375H37.8906L27.1094 1.59375C26.875 1.35938 26.875 0.96875 27.1094 0.734375C27.3438 0.5 27.7344 0.5 27.9688 0.734375L39.8438 12.6094Z" fill="#74787C"/></svg></button>',
    });

    $(".ur-instagram-slider").slick({
        slidesToShow: 4, autoplay: true, speed: 700, arrows: false,
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 3 } },
            { breakpoint: 992,  settings: { slidesToShow: 2 } },
            { breakpoint: 576,  settings: { slidesToShow: 1 } }
        ]
    });

    $(".single-product-slider").slick({ slidesToShow: 1, arrows: false, asNavFor: ".product-nav-slider" });
    $(".product-nav-slider").slick({
        slidesToShow: 5, arrows: false, asNavFor: ".single-product-slider",
        vertical: true, verticalSwiping: true, focusOnSelect: true,
        responsive: [{ breakpoint: 768, settings: { vertical: false, slidesToShow: 3, verticalSwiping: false } }]
    });

    $(".single-product-slider2").slick({ slidesToShow: 1, arrows: false, asNavFor: ".product-nav-slider2" });
    $(".product-nav-slider2").slick({
        slidesToShow: 3, arrows: false, asNavFor: ".single-product-slider2",
        vertical: true, verticalSwiping: true, focusOnSelect: true,
        responsive: [
            { breakpoint: 1400, settings: { slidesToShow: 5 } },
            { breakpoint: 1200, settings: { slidesToShow: 4 } },
            { breakpoint: 992,  settings: { vertical: false, slidesToShow: 3, verticalSwiping: false } },
            { breakpoint: 768,  settings: { vertical: false, slidesToShow: 2, verticalSwiping: false } }
        ]
    });

    $(".ur3-gift-slider").slick({
        slidesToShow: 3, arrows: false, autoplay: true,
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 2 } },
            { breakpoint: 768,  settings: { slidesToShow: 1 } }
        ]
    });

    $(".ur3-category-slider").slick({
        slidesToShow: 6, arrows: false, autoplay: true,
        responsive: [
            { breakpoint: 1400, settings: { slidesToShow: 5 } },
            { breakpoint: 1200, settings: { slidesToShow: 4 } },
            { breakpoint: 992,  settings: { slidesToShow: 3 } },
            { breakpoint: 768,  settings: { slidesToShow: 2 } },
            { breakpoint: 430,  settings: { slidesToShow: 1 } }
        ]
    });

    $(".ur3-featured-slider").slick({
        slidesToShow: 2, arrows: false, autoplay: true,
        responsive: [{ breakpoint: 768, settings: { slidesToShow: 1 } }]
    });


    //5. Pricing Range Slider
    var priceMin = (window.shopConfig && window.shopConfig.priceMin) ? window.shopConfig.priceMin : 0;
    var priceMax = (window.shopConfig && window.shopConfig.priceMax) ? window.shopConfig.priceMax : 500;

    $(".ur-pricing-range").slider({
        range: true,
        min: priceMin,
        max: priceMax,
        values: [priceMin, priceMax],
        slide: function(event, ui) {
            $("#amount").val("£" + ui.values[0] + " - £" + ui.values[1]);
            $("#priceMin").val(ui.values[0]);
            $("#priceMax").val(ui.values[1]);
        }
    });
    $("#amount").val("£" + priceMin + " - £" + priceMax);


    //6. Nice Select
    $('.nice_select').niceSelect();


    // =========================================================
    // 7. Shop Grid: AJAX-based filtering, sorting & pagination
    // =========================================================
    if ($('#shopProductsGrid').length && window.shopConfig && window.shopConfig.ajaxUrl) {

        var shopState = {
            search:     '',
            categories: [],
            colors:     [],
            minPrice:   priceMin,
            maxPrice:   priceMax,
            sort:       'default',
            page:       1,
            perPage:    8
        };

        var $shopGrid       = $('#shopProductsGrid');
        var $shopResultsText = $('#shopResultsText');
        var $shopPagination  = $('#shopPagination');
        var $shopSearch      = $('#shopSearch');
        var $shopSort        = $('#shopSort');
        var $categoryInputs  = $('.shop-category');
        var $colorInputs     = $('.shop-color');
        var $priceMinInput   = $('#priceMin');
        var $priceMaxInput   = $('#priceMax');
        var $priceFilterBtn  = $('#priceFilterBtn');
        var $shopReset       = $('#shopReset');

        var ajaxXHR = null; // track in-flight request

        // ---- Build a single product card HTML ----
        function buildProductHtml(product) {
            var imgSrc = product.image_url || 'assets/images/products/placeholder.jpg';
            var category = product.category_name || '';
            var productId = product.idtbl_product || '';

            var price = parseFloat(product.price) || 0;
            var discount = parseFloat(product.discount) || 0;

            var hasDiscount = discount > 0;

            var discountedPrice = price - (price * discount / 100);

            var productUrl = '/notevole/product/' + productId;

            return `
            <div class="col-lg-6 col-md-6">

                <div class="ur-product-card product-card position-relative">

                    <!-- DISCOUNT BADGE -->
                    ${hasDiscount ? `
                        <span class="badge bg-danger position-absolute" style="top:10px; left:10px; z-index:2; font-size: 15px;">
                            ${discount}%
                        </span>
                    ` : ''}

                    <!-- IMAGE CLICK -->
                    <div class="feature-image light-bg text-center overflow-hidden">
                        <a href="${productUrl}">
                            <img src="${imgSrc}"
                                alt="${escapeHtml(product.name)}"
                                class="img-fluid product-img">
                        </a>
                    </div>

                    <!-- DETAILS -->
                    <div class="product-info d-flex justify-content-between align-items-start mt-3">

                        <div>
                            <span class="text-uppercase small secondary-text-color">
                                ${escapeHtml(category)}
                            </span>

                            <h6 class="mb-1 fw-medium product-title">
                                ${escapeHtml(product.name)}
                            </h6>

                            <!-- PRICE SECTION -->
                            <div class="price-wrapper">

                                ${hasDiscount ? `
                                    <span class="text-muted text-decoration-line-through me-2">
                                        £${price.toFixed(2)}
                                    </span>

                                    <span class="primary-text-color fw-bold">
                                        £${discountedPrice.toFixed(2)}
                                    </span>
                                ` : `
                                    <span class="primary-text-color fw-semibold">
                                        £${price.toFixed(2)}
                                    </span>
                                `}

                            </div>
                        </div>

                        <!-- VIEW BUTTON -->
                        <div class="action-btn">
                            <a data-product-id="${productId}" href="#" class="eye-btn">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                        </div>

                    </div>

                </div>
            </div>`;
        }

        // ---- Escape helpers ----
        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }
        function escapeAttr(str) {
            return String(str || '').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        // ---- Collect checked values ----
        function getCheckedValues($inputs) {
            return $inputs.filter(':checked').map(function() { return this.value; }).get();
        }

        // ---- Skeleton loader ----
        function showSkeleton() {
            var html = '';
            for (var i = 0; i < 6; i++) {
                html += '<div class="col-lg-4 col-md-6 shop-skeleton">' +
                    '<div class="ur-product-card position-relative card-sm-small">' +
                        '<div class="feature-image light-bg" style="min-height:220px;background:#f0f0f0;animation:pulse 1.5s infinite;"></div>' +
                        '<div class="mt-4">' +
                            '<div style="height:12px;width:60%;background:#eee;border-radius:4px;margin-bottom:8px;animation:pulse 1.5s infinite;"></div>' +
                            '<div style="height:16px;width:80%;background:#eee;border-radius:4px;margin-bottom:8px;animation:pulse 1.5s infinite;"></div>' +
                            '<div style="height:14px;width:40%;background:#eee;border-radius:4px;animation:pulse 1.5s infinite;"></div>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            }
            $shopGrid.html(html);
        }

        // ---- Main fetch function ----
        function fetchProducts() {
            if (ajaxXHR) {
                ajaxXHR.abort();
            }

            showSkeleton();

            // Build params — use $.param with traditional:true so arrays
            // are sent as categories[]=1&categories[]=2 which PHP reads correctly
            var requestData = {
                search:     shopState.search,
                'categories[]': shopState.categories,
                'colors[]':     shopState.colors,
                min_price:  shopState.minPrice,
                max_price:  shopState.maxPrice,
                sort:       shopState.sort,
                page:       shopState.page,
                per_page:   shopState.perPage
            };

            ajaxXHR = $.ajax({
                url:      window.shopConfig.ajaxUrl,
                method:   'GET',
                data:     $.param(requestData, true),
                dataType: 'json',
                success: function(response) {
                    if (!response.success) {
                        $shopGrid.html('<div class="col-12"><p class="text-danger">Failed to load products.</p></div>');
                        return;
                    }

                    var products = response.products || [];
                    var total    = response.total || 0;
                    var from     = response.from || 0;
                    var to       = response.to || 0;

                    if (!products.length) {
                        $shopGrid.html(
                            '<div class="col-12">' +
                            '<p class="mb-0 fw-light text-muted">No products match your filters. Try resetting your search.</p>' +
                            '</div>'
                        );
                        $shopResultsText.text('Showing 0 results');
                        $shopPagination.html('');
                        return;
                    }

                    var html = '';
                    $.each(products, function(i, product) {
                        html += buildProductHtml(product);
                    });
                    $shopGrid.html(html);

                    $shopResultsText.text(
                        'Showing ' + from + ' - ' + to + ' of ' + total + ' results'
                    );

                    renderPagination(response.total_pages, response.page);
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    $shopGrid.html(
                        '<div class="col-12">' +
                        '<p class="text-danger mb-0">Something went wrong. Please try again.</p>' +
                        '</div>'
                    );
                    $shopResultsText.text('');
                    $shopPagination.html('');
                }
            });
        }

        // ---- Render pagination ----
        function renderPagination(totalPages, currentPage) {
            if (totalPages < 1) {
                $shopPagination.html('');
                return;
            }

            var html = '<ul class="pagination pagination-dark justify-content-center">';

            if (currentPage > 1) {
                html += '<li class="page-item"><a class="page-link" href="#" data-page="' + (currentPage - 1) + '">Previous</a></li>';
            }

            var startPage = Math.max(1, currentPage - 2);
            var endPage   = Math.min(totalPages, currentPage + 2);

            if (startPage > 1) {
                html += '<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>';
                if (startPage > 2) {
                    html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
                }
            }
            for (var p = startPage; p <= endPage; p++) {
                html += '<li class="page-item' + (p === currentPage ? ' active' : '') + '">' +
                    '<a class="page-link" href="#" data-page="' + p + '">' + p + '</a>' +
                    '</li>';
            }
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
                }
                html += '<li class="page-item"><a class="page-link" href="#" data-page="' + totalPages + '">' + totalPages + '</a></li>';
            }
            if (currentPage < totalPages) {
                html += '<li class="page-item"><a class="page-link" href="#" data-page="' + (currentPage + 1) + '">Next</a></li>';
            }
            html += '</ul>';
            $shopPagination.html(html);
        }

        // ---- Reset filters ----
        function resetFilters() {
            $shopSearch.val('');
            $categoryInputs.prop('checked', false);
            $colorInputs.prop('checked', false);
            $priceMinInput.val(priceMin);
            $priceMaxInput.val(priceMax);
            $(".ur-pricing-range").slider('values', [priceMin, priceMax]);
            $("#amount").val('£' + priceMin + ' - £' + priceMax);
            $shopSort.val('default').niceSelect('update');

            shopState.search     = '';
            shopState.categories = [];
            shopState.colors     = [];
            shopState.minPrice   = priceMin;
            shopState.maxPrice   = priceMax;
            shopState.sort       = 'default';
            shopState.page       = 1;

            fetchProducts();
        }

        // ---- Event listeners ----

        // Live search with 400ms debounce
        var searchTimer = null;
        $shopSearch.on('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                shopState.search = $shopSearch.val();
                shopState.page   = 1;
                fetchProducts();
            }, 400);
        });

        // Category / Color checkboxes
        $categoryInputs.add($colorInputs).on('change', function() {
            shopState.categories = getCheckedValues($categoryInputs);
            shopState.colors     = getCheckedValues($colorInputs);
            shopState.page       = 1;
            fetchProducts();
        });

        // Sort dropdown — NiceSelect replaces the <select> with a custom div.
        // We listen on both the native change event AND NiceSelect's custom click on options.
        $shopSort.on('change', function() {
            shopState.sort = $(this).val();
            shopState.page = 1;
            fetchProducts();
        });

        // NiceSelect fires a change on the underlying <select> but only after its
        // internal update; also catch clicks on .nice-select .option as a fallback.
        $(document).on('click', '.nice-select .option', function() {
            // Give NiceSelect time to update the underlying <select> value
            setTimeout(function() {
                var newSort = $shopSort.val();
                if (newSort !== shopState.sort) {
                    shopState.sort = newSort;
                    shopState.page = 1;
                    fetchProducts();
                }
            }, 50);
        });

        // Price filter apply button
        $priceFilterBtn.on('click', function() {
            var minVal = parseFloat($priceMinInput.val());
            var maxVal = parseFloat($priceMaxInput.val());
            if (isNaN(minVal)) minVal = priceMin;
            if (isNaN(maxVal)) maxVal = priceMax;
            shopState.minPrice = Math.min(minVal, maxVal);
            shopState.maxPrice = Math.max(minVal, maxVal);
            $(".ur-pricing-range").slider('values', [shopState.minPrice, shopState.maxPrice]);
            $("#amount").val('£' + shopState.minPrice + ' - £' + shopState.maxPrice);
            shopState.page = 1;
            fetchProducts();
        });

        // Pagination clicks
        $shopPagination.on('click', 'a.page-link', function(e) {
            e.preventDefault();
            var page = parseInt($(this).data('page'), 10);
            if (!isNaN(page) && page !== shopState.page) {
                shopState.page = page;
                fetchProducts();
                $('html, body').animate({ scrollTop: $('#shopProductsGrid').offset().top - 100 }, 300);
            }
        });

        // Reset button
        $shopReset.on('click', resetFilters);

        // ---- Pre-fill search from URL ?q= param (header search) ----
        var urlParams = new URLSearchParams(window.location.search);
        var queryParam = urlParams.get('q');
        if (queryParam) {
            $shopSearch.val(queryParam);
            shopState.search = queryParam.trim();
        }

        fetchProducts();

        // Eye button click handler
        $(document).on('click', '.eye-btn', function(e) {
            e.preventDefault();
            var productId = $(this).data('product-id');
            if (productId) {
                window.location.href = '/notevole/product/' + productId;
            }
        });
    }


    //8. Checkout toggle
    $(".checkout-toggle-form").each(function() {
        var toggleBtn = $(this).find(".form-toggle-btn");
        toggleBtn.on("click", function(){
            $(this).parents(".checkout-toggle-form").find(".toggle-form").slideToggle();
            return false;
        });
    });

    //9. Header Sticky
    $(window).on("scroll", function(){
        var scrollBar = $(this).scrollTop();
        if (scrollBar > 150) {
            $(".header-sticky").addClass("sticky-on");
        } else {
            $(".header-sticky").removeClass("sticky-on");
        }
    });

    //10. Mobile Menu
    $(".mobile-menu-toggle").on("click", function () {
        $(".mobile-menu").addClass("active");
    });
    $(".mobile-menu .close").on("click", function () {
        $(".mobile-menu").removeClass("active");
    });
    $(".mobile-menu ul li.has-submenu i").each(function () {
        $(this).on("click", function () {
            $(this).siblings('ul').slideToggle();
            $(this).toggleClass("icon-rotate");
        });
    });
    $(document).on("mouseup", function (e) {
        var offCanvusMenu = $(".mobile-menu");
        if (!offCanvusMenu.is(e.target) && offCanvusMenu.has(e.target).length === 0) {
            $(".mobile-menu").removeClass("active");
        }
    });

    //11. Header Search Open
    $(".header-search-open").on("click", function(){
        $(".ur-search-form").addClass("active");
    });
    $(".ur-search-form .close").on("click", function(){
        $(".ur-search-form").removeClass("active");
    });

    //12. Preloader
    $(window).on("load", function(){
        $(".preloader").fadeOut();
    });

    //13. Fancybox
    Fancybox.bind("[data-fancybox]", {});

    //14. Countdown
    $(".countdown-timer").each(function () {
        var $data_date = $(this).data('date');
        $(this).countdown({ date: $data_date });
    });

    //15. Cart Drawer
    $(".user-cart .cart-btn, .ur3-cart-btn").on("click", function(){
        $(".cart-drawer").addClass("active");
    });
    $(".drawer-close").on("click", function(){
        $(".cart-drawer").removeClass("active");
    });
    $(document).on("mouseup", function (e) {
        var offCanvusMenu = $(".cart-drawer");
        if (!offCanvusMenu.is(e.target) && offCanvusMenu.has(e.target).length === 0) {
            $(".cart-drawer").removeClass("active");
        }
    });

    //16. Wow JS
    new WOW().init();

    //17. Accordion Boxes
    const items = document.querySelectorAll('.accordion button');
    function toggleAccordion() {
        const itemToggle = this.getAttribute('aria-expanded');
        for (var i = 0; i < items.length; i++) {
            items[i].setAttribute('aria-expanded', 'false');
        }
        if (itemToggle == 'false') {
            this.setAttribute('aria-expanded', 'true');
        }
    }
    items.forEach(function(item) { item.addEventListener('click', toggleAccordion); });

    $(document).ready(function(){
        $('.rtl-slider').slick({
            slidesToShow: 1, slidesToScroll: 1, arrows: false, asNavFor: '.rtl-slider-nav'
        });
        $('.rtl-slider-nav').slick({
            slidesToShow: 2, slidesToScroll: 1, vertical: true,
            asNavFor: '.rtl-slider', centerMode: false, focusOnSelect: true, arrows: false,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3, vertical: false, verticalSwiping: false } },
                { breakpoint: 500,  settings: { slidesToShow: 2, vertical: false } }
            ]
        });
    });
})(jQuery)
<style>
    .ur-navmenu ul li a {
        transition: 0.3s ease;
    }

    .ur-navmenu ul li a:hover {
        color: #f36a07;
    }

    .ur-navmenu ul li.active a {
        color: #f36a07;
        font-weight: 600;
        position: relative;
    }

    .ur-navmenu ul li.active a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -5px;
        width: 100%;
        height: 2px;
        background: #f36a07;
    }

    /* replace/add these in your <style> block */
    .ur-header-right {
        gap: 12px !important;
    }

    .ur-user-links {
        position: relative;
        margin-right: 0;
    }

    .user-btn {
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        padding: 0;
    }

    .user-btn span {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 14px;
        font-weight: 500;
    }

    /* hide welcome text on mobile, show only icon */
    @media (max-width: 1199px) {
        .user-btn .welcome-text,
        .user-btn .fa-chevron-down {
            display: none !important;
        }
    }
</style>

<!--header section start-->
<header class="ur_header_section primary-bg-color header-sticky">
    <div class="topbar py-2 bottom-border d-none d-lg-block">
        <div class="container-large">
            <div class="d-flex align-items-center justify-content-end gap-48 topbar-info flex-wrap">
                <a href="shop.html" class="item-single text-uppercase">+44 7500 049352</a>
                <a href="#" class="item-single text-uppercase">44 Winchcombe Street, Cheltenham, Gloucestershire, GL52 2ND</a>
            </div>
        </div>
    </div>
    <div class="header-wrapper">
        <div class="container-large">
            <div class="row align-items-center">

                <!-- LOGO: takes col-6 on mobile, col-xl-2 on desktop -->
                <div class="col-xl-2 col-6">
                    <a href="<?= site_url('/'); ?>" class="logo-white">
                        <img src="<?php echo base_url('assets/images/NV_white_vector.png'); ?>" alt="logo"
                            class="img-fluid" style="width: 125px;">
                    </a>
                </div>

                <!-- NAV: only visible on xl+ -->
                <div class="col-xxl-6 col-xl-6 d-none d-xl-block">
                    <nav class="ur-navmenu">
                        <ul>
                            <li class="<?= (uri_string() == '' ? 'active' : '') ?>">
                                <a href="<?= site_url('/'); ?>">Home</a>
                            </li>
                            <li class="<?= (uri_string() == 'about' ? 'active' : '') ?>">
                                <a href="<?= site_url('about'); ?>">About</a>
                            </li>
                            <li class="<?= (uri_string() == 'shop' ? 'active' : '') ?>">
                                <a href="<?= site_url('shop'); ?>">Shop</a>
                            </li>
                            <li class="<?= (uri_string() == 'contact' ? 'active' : '') ?>">
                                <a href="<?= site_url('contact'); ?>">Contact</a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <!-- RIGHT SIDE: col-6 on mobile, col-xl-4 on desktop -->
                <div class="col-xxl-4 col-xl-4 col-6">
                    <div class="ur-header-right d-flex align-items-center justify-content-end">

                        <!-- USER -->
                        <div class="ur-user-links">
                            <?php if (session()->get('loggedin')): ?>
                                <button type="button" class="user-btn">
                                    <i class="fa-regular fa-user"></i>
                                    <span class="welcome-text">
                                        Welcome, <?= esc(session()->get('fullname')) ?>
                                    </span>
                                </button>
                                <ul class="position-absolute user-menu">
                                    <li style="padding: 8px 16px; color: #aaa; font-size: 13px; border-bottom: 1px solid #eee;">
                                        <?= esc(session()->get('fullname')) ?>
                                    </li>
                                    <li><a href="<?= site_url('logout'); ?>">Logout</a></li>
                                </ul>
                            <?php else: ?>
                                <button type="button" class="user-btn">
                                    <i class="fa-regular fa-user"></i>
                                </button>
                                <ul class="position-absolute user-menu">
                                    <li><a href="<?= site_url('login'); ?>">Login</a></li>
                                    <li><a href="<?= site_url('signup'); ?>">Sign Up</a></li>
                                </ul>
                            <?php endif; ?>
                        </div>

                        <!-- CART: only on small screens -->
                        <!-- <div class="d-sm-none">
                            <a href="cart.html" class="header-link">
                                <i class="fa-solid fa-basket-shopping"></i>
                            </a>
                        </div> -->

                        <!-- SEARCH: desktop -->
                        <div class="header-search d-none d-sm-block">
                            <div class="dropdown">
                                <button class="search-btn" data-bs-toggle="dropdown">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <form class="search-form d-flex align-items-center gap-2"
                                        action="<?= site_url('shop'); ?>" method="GET">
                                        <input type="text" name="q" placeholder="Search..."
                                            class="theme-input bg-transparent">
                                        <button type="submit" class="submit-btn">Go</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- SEARCH: mobile -->
                        <div class="d-sm-none">
                            <a href="javascript:void(0)" class="header-link header-search-open">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </a>
                        </div>

                        <!-- HAMBURGER -->
                        <div class="header-toggle">
                            <button type="button" class="ur3-header-toggle offcanvus-toggle d-none d-xl-inline-block">
                                <span></span><span></span><span></span>
                            </button>
                            <button type="button" class="ur3-header-toggle mobile-menu-toggle d-xl-none">
                                <span></span><span></span><span></span>
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</header>
<!--header section end-->

<!--offcanvus start-->
<div class="offcanvus-box position-fixed bg-white">
    <a href="javascript:void(0)" class="offcanvus-close"><i class="fa-solid fa-xmark"></i></a>
    <div class="content-top mb-100">
        <h1>Notevole</h1>
        <p class="mb-0 mt-32 fw-light">44 Winchcombe Street, Cheltenham, Gloucestershire, GL52 2ND</p>
        <p>+44 7500 049352</p>
    </div>
    <div class="offcanvus-gallery d-flex align-items-center flex-wrap">
        <img src="assets/images/gallery/img_1.png" alt="not found">
        <img src="assets/images/gallery/img_2.png" alt="not found">
        <img src="assets/images/gallery/img_3.png" alt="not found">
        <img src="assets/images/gallery/img_4.png" alt="not found">
        <img src="assets/images/gallery/img_5.png" alt="not found">
        <img src="assets/images/gallery/img_6.png" alt="not found">
    </div>
    <div class="offcanvus-newsletter">
        <h4 class="mb-4 text-center">Newsletter</h4>
        <form id="newsletterForm3">
            <?= csrf_field() ?>
            <input type="email" name="email" placeholder="Enter your e-mail" class="theme-input" required>
            <button type="submit" class="template-btn primary-btn mt-3 w-100"><span>SUBSCRIBE NOW</span></button>
        </form>
        <!-- ✅ ADD THIS LINE — was missing -->
        <div id="newsletter-msg-3" class="mt-2 text-center" style="font-size: 13px;"></div>
    </div>
</div>
<!--offcanvus end-->

<!--mobile menu start-->
<div class="mobile-menu">
    <a href="javascript:void(0)" class="close"><i class="fas fa-xmark"></i></a>
    <a href="<?= site_url('/'); ?>" class="logo">
        <img src="<?php echo base_url('assets/images/NV_white_vector.png'); ?>" alt="logo"
            class="img-fluid" style="width: 125px;">
    </a>
    <ul class="mobile-nav-menu">
        <li><a href="<?= site_url('/'); ?>">Home</a></li>
        <li><a href="<?= site_url('about'); ?>">About</a></li>
        <li><a href="<?= site_url('shop'); ?>">Shop</a></li>
        <li><a href="<?= site_url('contact'); ?>">Contact</a></li>
        <!-- mobile login/logout links -->
        <?php if (session()->get('loggedin')): ?>
            <li><a href="<?= site_url('logout'); ?>">Logout (<?= esc(session()->get('fullname')) ?>)</a></li>
        <?php else: ?>
            <li><a href="<?= site_url('login'); ?>">Login</a></li>
            <li><a href="<?= site_url('signup'); ?>">Sign Up</a></li>
        <?php endif; ?>
    </ul>
    <form class="mobile-search d-flex align-items-center mt-5"
        action="<?= site_url('shop'); ?>" method="GET">
        <input type="text" name="q" placeholder="Search..." class="theme-input">
        <button type="submit" class="template-btn primary-btn"><span>Go</span></button>
    </form>
</div>
<!--mobile menu end-->

<!-- =========================================
     NEWSLETTER AJAX SCRIPT (handles all 3 forms)
========================================= -->
<script>
    const NEWSLETTER_URL  = '<?= site_url("newsletter/subscribe") ?>';
    const CSRF_HEADER     = '<?= csrf_header() ?>';
    const CSRF_HASH       = '<?= csrf_hash() ?>';

    function handleNewsletterForm(formId, msgId, defaultBtnText) {
        const form   = document.getElementById(formId);
        const msgBox = document.getElementById(msgId);

        if (!form || !msgBox) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const email = form.querySelector('input[name="email"]').value.trim();
            const btn   = form.querySelector('button[type="submit"]');

            if (!email) return;

            btn.disabled     = true;
            btn.innerHTML    = '<span>Please wait...</span>';
            msgBox.textContent = '';

            fetch(NEWSLETTER_URL, {
                method : 'POST',
                headers: {
                    'Content-Type'    : 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    [CSRF_HEADER]     : CSRF_HASH
                },
                body: new URLSearchParams({ email: email })
            })
            .then(res => res.json())
            .then(data => {
                const colors = {
                    success: '#28a745',
                    warning: '#ffc107',
                    error  : '#dc3545'
                };
                msgBox.style.color    = colors[data.status] || '#fff';
                msgBox.style.fontSize = '13px';
                msgBox.textContent    = data.message;

                if (data.status === 'success') form.reset();

                // Auto clear message after 4 seconds
                setTimeout(() => { msgBox.textContent = ''; }, 4000);
            })
            .catch(() => {
                msgBox.style.color = '#dc3545';
                msgBox.textContent = 'Something went wrong. Please try again.';
            })
            .finally(() => {
                btn.disabled  = false;
                btn.innerHTML = `<span>${defaultBtnText}</span>`;
            });
        });
    }

    // Form 3 — Offcanvas (header.php)
    handleNewsletterForm('newsletterForm3', 'newsletter-msg-3', 'SUBSCRIBE NOW');
</script>
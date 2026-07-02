<div class="topbar d-none d-lg-block">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="topbar__left">
            <a href="tel:<?php echo $site['phone_clean']; ?>"><i
                    class="fa-solid fa-phone"></i><?php echo $site['phone']; ?></a>
            <a href="mailto:<?php echo $site['email']; ?>"><i
                    class="fa-solid fa-envelope"></i><?php echo $site['email']; ?></a>
            <span><i class="fa-solid fa-clock"></i><?php echo $site['hours']; ?></span>
        </div>
        <span>Trusted visa guidance for students, families, and professionals</span>
    </div>
</div>

<nav class="navbar navbar-expand-xl sticky-top main-navbar" aria-label="Primary navigation">
    <div class="container">
        <a class="navbar-brand brand" href="index.php" aria-label="Next Step Global home">
            <span class="brand__mark">NS</span>
            <span><strong>Next Step Global</strong><small>Immigration Consultancy</small></span>
        </a>
        <div class="nav-actions order-xl-3">
            <button class="icon-btn search-toggle" type="button" aria-label="Open search"><i
                    class="fa-solid fa-magnifying-glass"></i></button>
            <a class="btn btn-gradient d-none d-md-inline-flex" href="contact.php">Free Consultation</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav"
                aria-controls="mobileNav" aria-label="Open menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse navbar-collapse order-xl-2" id="desktopNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link <?php echo is_active('index.php'); ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item"><a class="nav-link <?php echo is_active('about.php'); ?>"
                        href="about.php">About</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo is_active('services.php'); ?>" href="services.php"
                        role="button" data-bs-toggle="dropdown">Services</a>
                    <ul class="dropdown-menu luxury-dropdown">
                        <?php foreach ($services as $service): ?>
                            <li><a class="dropdown-item"
                                    href="services.php#<?php echo strtolower(str_replace(' ', '-', $service['title'])); ?>"><i
                                        class="fa-solid <?php echo $service['icon']; ?>"></i><?php echo $service['title']; ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo is_active('countries.php'); ?>" href="countries.php"
                        role="button" data-bs-toggle="dropdown">Countries</a>
                    <ul class="dropdown-menu luxury-dropdown">
                        <?php foreach ($countries as $country): ?>
                            <li><a class="dropdown-item"
                                    href="countries.php#<?php echo strtolower(str_replace(' ', '-', $country['name'])); ?>"><span
                                        class="flag-pill"><?php echo $country['flag']; ?></span><?php echo $country['name']; ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link <?php echo is_active('success-stories.php'); ?>"
                        href="success-stories.php">Success Stories</a></li>
                <li class="nav-item"><a class="nav-link <?php echo is_active('blog.php'); ?>" href="blog.php">Blog</a>
                </li>
                <li class="nav-item"><a class="nav-link <?php echo is_active('faq.php'); ?>" href="faq.php">FAQ</a></li>
                <li class="nav-item"><a class="nav-link <?php echo is_active('contact.php'); ?>"
                        href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end mobile-menu" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header">
        <a class="brand" href="index.php" id="mobileNavLabel"><span class="brand__mark">NS</span><span><strong>Next Step
                    Global</strong><small>Immigration Consultancy</small></span></a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="navbar-nav mobile-links">
            <?php foreach ($navLinks as $label => $href): ?>
                <li class="nav-item"><a class="nav-link <?php echo is_active($href); ?>"
                        href="<?php echo $href; ?>"><?php echo $label; ?></a></li>
            <?php endforeach; ?>
        </ul>
        <a class="btn btn-gradient w-100 mt-4" href="contact.php">Book Free Consultation</a>
        <div class="mobile-contact">
            <a href="tel:<?php echo $site['phone_clean']; ?>"><i
                    class="fa-solid fa-phone"></i><?php echo $site['phone']; ?></a>
            <a href="<?php echo $site['whatsapp']; ?>"><i class="fa-brands fa-whatsapp"></i>Chat on WhatsApp</a>
        </div>
    </div>
</div>

<div class="search-panel" aria-hidden="true">
    <div class="container">
        <form class="search-box" role="search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" placeholder="Search visas, countries, articles..." aria-label="Search">
            <button class="search-close" type="button" aria-label="Close search"><i
                    class="fa-solid fa-xmark"></i></button>
        </form>
    </div>
</div>

<div class="floating-actions">
    <a class="float-btn float-whatsapp" href="<?php echo $site['whatsapp']; ?>" aria-label="WhatsApp"><i
            class="fa-brands fa-whatsapp"></i></a>
    <a class="float-btn float-call" href="tel:<?php echo $site['phone_clean']; ?>" aria-label="Call"><i
            class="fa-solid fa-phone"></i></a>
</div>
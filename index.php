<?php
$pageTitle = 'Next Step Global | Premium Immigration & Visa Consultancy';
$pageDescription = 'Professional immigration consultancy for study, work, travel, PR, business, and family visa pathways.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7" data-aos="fade-right">
                    <span class="hero-badge"><i class="fa-solid fa-shield-heart"></i> Trusted immigration
                        strategy</span>
                    <h1 class="animate__animated animate__fadeInUp">Your next step deserves a smarter global plan.</h1>
                    <p>Premium visa consulting for students, skilled professionals, entrepreneurs, and families moving
                        across borders with confidence.</p>
                    <div class="hero-actions">
                        <a href="contact.php" class="btn btn-gradient btn-lg ripple">Free Consultation</a>
                        <a href="services.php" class="btn btn-outline-light btn-lg">Explore Services</a>
                    </div>
                    <div class="hero-trust">
                        <span><strong>4.9/5</strong> Client Rating</span>
                        <span><strong>1,200+</strong> Applications Guided</span>
                        <span><strong>18+</strong> Destination Routes</span>
                    </div>
                </div>
                <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="150">
                    <div class="hero-card glass-card">
                        <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=900&q=80"
                            alt="Immigration consultants reviewing visa documents">
                        <div class="visa-status"><i class="fa-solid fa-circle-check"></i>
                            <div><strong>Case readiness</strong><span>Documents verified</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-up"><span class="section-kicker">About Next Step Global</span>
                    <h2>Corporate-grade guidance with human attention.</h2>
                </div>
                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                    <p class="lead">We help applicants make informed immigration decisions through transparent
                        eligibility checks, organized documentation, and route-specific planning. Every case is treated
                        like a strategic project, not a form-filling exercise.</p><a href="about.php"
                        class="link-arrow">Learn about our approach <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-heading text-center" data-aos="fade-up"><span class="section-kicker">Services</span>
                <h2>Visa pathways built around your goal.</h2>
            </div>
            <div class="row g-4">
                <?php foreach ($services as $service): ?>
                    <div class="col-md-6 col-xl-4" data-aos="fade-up">
                        <article class="service-card">
                            <div class="card-icon"><i class="fa-solid <?php echo $service['icon']; ?>"></i></div>
                            <h3><?php echo $service['title']; ?></h3>
                            <p><?php echo $service['summary']; ?></p><a
                                href="services.php#<?php echo strtolower(str_replace(' ', '-', $service['title'])); ?>">View
                                details</a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading" data-aos="fade-up"><span class="section-kicker">Popular Countries</span>
                <h2>Destination expertise for high-demand routes.</h2>
            </div>
            <div class="swiper countrySwiper" data-aos="fade-up">
                <div class="swiper-wrapper">
                    <?php foreach ($countries as $country): ?>
                        <div class="swiper-slide">
                            <article class="country-card"><img src="<?php echo $country['image']; ?>"
                                    alt="<?php echo $country['name']; ?> city view">
                                <div class="country-card__body"><span
                                        class="flag-pill"><?php echo $country['flag']; ?></span>
                                    <h3><?php echo $country['name']; ?></h3>
                                    <p><?php echo $country['summary']; ?></p><small><?php echo $country['types']; ?></small>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5" data-aos="fade-right"><span class="section-kicker">Why choose us</span>
                    <h2>Clarity before commitment. Precision before filing.</h2>
                    <p>Our consultants combine route knowledge, document discipline, and premium communication so your
                        case moves with confidence.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <?php foreach (['Transparent eligibility review', 'Route-specific document strategy', 'Dedicated case coordinator', 'Fast status communication'] as $item): ?>
                            <div class="col-sm-6" data-aos="zoom-in">
                                <div class="feature-tile"><i class="fa-solid fa-check"></i><?php echo $item; ?></div>
                            </div><?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading text-center" data-aos="fade-up"><span class="section-kicker">Our process</span>
                <h2>A calm, structured path from idea to application.</h2>
            </div>
            <div class="process-grid">
                <?php foreach (['Profile Discovery', 'Eligibility Mapping', 'Document Strategy', 'Application Filing', 'Status Support'] as $i => $step): ?>
                    <div class="process-step" data-aos="fade-up" data-aos-delay="<?php echo $i * 80; ?>">
                        <span>0<?php echo $i + 1; ?></span>
                        <h3><?php echo $step; ?></h3>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="stats-band">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-lg-3"><strong class="counter" data-target="1200">0</strong><span>Applications
                        Guided</span></div>
                <div class="col-6 col-lg-3"><strong class="counter" data-target="18">0</strong><span>Visa Routes</span>
                </div>
                <div class="col-6 col-lg-3"><strong class="counter" data-target="96">0</strong><span>Document Readiness
                        %</span></div>
                <div class="col-6 col-lg-3"><strong class="counter" data-target="4">0</strong><span>Global Intake
                        Seasons</span></div>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-up"><span class="section-kicker">Client voices</span>
                    <h2>Applicants trust us with life-changing decisions.</h2>
                </div>
                <div class="col-lg-7" data-aos="fade-up">
                    <div class="swiper testimonialSwiper">
                        <div class="swiper-wrapper"><?php foreach ($testimonials as $testimonial): ?>
                                <div class="swiper-slide">
                                    <blockquote class="testimonial-card"><i class="fa-solid fa-quote-left"></i>
                                        <p><?php echo $testimonial['quote']; ?></p>
                                        <footer>
                                            <strong><?php echo $testimonial['name']; ?></strong><span><?php echo $testimonial['route']; ?></span>
                                        </footer>
                                    </blockquote>
                                </div><?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6" data-aos="fade-up"><span class="section-kicker">FAQ</span>
                    <h2>Questions applicants ask before they begin.</h2>
                    <div class="accordion premium-accordion" id="homeFaq">
                        <?php foreach (array_slice($faqs, 0, 3) as $i => $faq): ?>
                            <div class="accordion-item">
                                <h3 class="accordion-header"><button
                                        class="accordion-button <?php echo $i ? 'collapsed' : ''; ?>" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#homeFaq<?php echo $i; ?>"><?php echo $faq['q']; ?></button></h3>
                                <div id="homeFaq<?php echo $i; ?>"
                                    class="accordion-collapse collapse <?php echo $i ? '' : 'show'; ?>"
                                    data-bs-parent="#homeFaq">
                                    <div class="accordion-body"><?php echo $faq['a']; ?></div>
                                </div>
                            </div><?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100"><span class="section-kicker">Latest
                        Blogs</span>
                    <h2>Fresh guidance for smarter planning.</h2><?php foreach ($blogs as $blog): ?><a class="blog-row"
                            href="blog.php"><img src="<?php echo $blog['image']; ?>"
                                alt="<?php echo $blog['title']; ?>"><span><small><?php echo $blog['category']; ?> |
                                    <?php echo $blog['date']; ?></small><strong><?php echo $blog['title']; ?></strong></span></a><?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
<?php
$pageTitle = 'Contact Next Step Global | Free Visa Consultation';
$pageDescription = 'Contact Next Step Global for a free immigration and visa consultation.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="page-hero">
        <div class="container"><span class="section-kicker">Contact</span>
            <h1>Talk to a consultant before you choose your pathway.</h1>
            <p>Share your goal and our team will guide you toward the right next step.</p>
        </div>
    </section>
    <section class="section section-soft">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7" data-aos="fade-up">
                    <form class="contact-form">
                        <div class="row g-3">
                            <div class="col-md-6"><label>Full Name</label><input class="form-control" type="text"
                                    placeholder="Your name"></div>
                            <div class="col-md-6"><label>Email</label><input class="form-control" type="email"
                                    placeholder="you@example.com"></div>
                            <div class="col-md-6"><label>Phone</label><input class="form-control" type="tel"
                                    placeholder="+91 98765 43210"></div>
                            <div class="col-md-6"><label>Interested Country</label><select class="form-select">
                                    <option>Canada</option>
                                    <option>Australia</option>
                                    <option>Germany</option>
                                    <option>United Kingdom</option>
                                </select></div>
                            <div class="col-12"><label>Message</label><textarea class="form-control" rows="5"
                                    placeholder="Tell us about your visa goal"></textarea></div>
                            <div class="col-12"><button class="btn btn-gradient btn-lg" type="button">Submit
                                    Enquiry</button></div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-card">
                        <h2>Office</h2>
                        <p><i class="fa-solid fa-location-dot"></i><?php echo $site['address']; ?></p>
                        <p><i class="fa-solid fa-envelope"></i><?php echo $site['email']; ?></p>
                        <p><i class="fa-solid fa-phone"></i><?php echo $site['phone']; ?></p>
                        <p><i class="fa-solid fa-clock"></i><?php echo $site['hours']; ?></p>
                        <div class="social-links"><?php foreach ($site['socials'] as $name => $url): ?><a
                                    href="<?php echo $url; ?>" aria-label="<?php echo ucfirst($name); ?>"><i
                                        class="fa-brands fa-<?php echo $name; ?>"></i></a><?php endforeach; ?></div>
                    </div>
                    <div class="map-placeholder mt-4"><i class="fa-solid fa-map-location-dot"></i><span>Google Map
                            Placeholder</span></div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
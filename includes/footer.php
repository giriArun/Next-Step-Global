<footer class="text-center p-4 border-top mt-5">© Next Step Global</footer>
<?php /*
  */ ?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-cta" data-aos="fade-up">
            <div>
                <span class="section-kicker">Start with clarity</span>
                <h2>Ready to plan your next global move?</h2>
            </div>
            <a href="contact.php" class="btn btn-light btn-lg">Book Consultation</a>
        </div>
        <div class="row g-4 footer-main">
            <div class="col-lg-4">
                <a class="brand brand--footer" href="index.php"><span class="brand__mark">NS</span><span><strong>Next
                            Step Global</strong><small>Immigration Consultancy</small></span></a>
                <p><?php echo $site['tagline']; ?> We simplify complex immigration decisions with precise strategy and
                    premium client care.</p>
                <div class="social-links">
                    <?php foreach ($site['socials'] as $name => $url): ?>
                        <a href="<?php echo $url; ?>" aria-label="<?php echo ucfirst($name); ?>"><i
                                class="fa-brands fa-<?php echo $name; ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Quick Links</h3>
                <?php foreach ($navLinks as $label => $href): ?>
                    <a href="<?php echo $href; ?>"><?php echo $label; ?></a>
                <?php endforeach; ?>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Services</h3>
                <?php foreach ($services as $service): ?>
                    <a
                        href="services.php#<?php echo strtolower(str_replace(' ', '-', $service['title'])); ?>"><?php echo $service['title']; ?></a>
                <?php endforeach; ?>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Countries</h3>
                <?php foreach (array_slice($countries, 0, 6) as $country): ?>
                    <a
                        href="countries.php#<?php echo strtolower(str_replace(' ', '-', $country['name'])); ?>"><?php echo $country['name']; ?></a>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-2">
                <h3>Newsletter</h3>
                <p>Monthly visa updates and intake alerts.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Email address" aria-label="Email address">
                    <button type="button" aria-label="Subscribe"><i class="fa-solid fa-arrow-right"></i></button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?php echo date('Y'); ?> <?php echo $site['name']; ?>. All rights reserved.</span>
            <span>Privacy Policy | Terms of Service</span>
        </div>
    </div>
</footer>
<?php include __DIR__ . '/scripts.php'; ?>
</body>

</html>
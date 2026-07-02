<?php
$pageTitle = 'Countries | Next Step Global';
$pageDescription = 'Explore visa and immigration pathways for Canada, Australia, Germany, UK, Portugal, Malta, Croatia, and Luxembourg.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="page-hero">
        <div class="container"><span class="section-kicker">Countries</span>
            <h1>Destination-specific guidance for study, work, PR, and residence.</h1>
            <p>Compare popular countries and start with a realistic route assessment.</p>
        </div>
    </section>
    <section class="section section-soft">
        <div class="container">
            <div class="row g-4"><?php foreach ($countries as $country): ?>
                    <div class="col-md-6 col-xl-3" id="<?php echo strtolower(str_replace(' ', '-', $country['name'])); ?>"
                        data-aos="fade-up">
                        <article class="country-card country-card--grid"><img src="<?php echo $country['image']; ?>"
                                alt="<?php echo $country['name']; ?>">
                            <div class="country-card__body"><span class="flag-pill"><?php echo $country['flag']; ?></span>
                                <h2><?php echo $country['name']; ?></h2><small><?php echo $country['types']; ?></small>
                                <p><?php echo $country['summary']; ?></p><a class="btn btn-sm btn-gradient"
                                    href="contact.php">Check Eligibility</a>
                            </div>
                        </article>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
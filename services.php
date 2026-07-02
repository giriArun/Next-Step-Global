<?php
$pageTitle = 'Visa Services | Next Step Global';
$pageDescription = 'Student, tourist, work, business, permanent residency, and family visa consulting services.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="page-hero">
        <div class="container"><span class="section-kicker">Services</span>
            <h1>Immigration services designed around your exact pathway.</h1>
            <p>Each service includes eligibility review, document planning, process guidance, and filing support.</p>
        </div>
    </section>
    <section class="section section-soft">
        <div class="container">
            <div class="row g-4"><?php foreach ($services as $service): ?>
                    <div class="col-md-6 col-xl-4" data-aos="fade-up">
                        <article class="service-card">
                            <div class="card-icon"><i class="fa-solid <?php echo $service['icon']; ?>"></i></div>
                            <h2><?php echo $service['title']; ?></h2>
                            <p><?php echo $service['summary']; ?></p><a
                                href="#<?php echo strtolower(str_replace(' ', '-', $service['title'])); ?>">See full
                                service</a>
                        </article>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="container"><?php foreach ($services as $service): ?>
                <article class="service-detail" id="<?php echo strtolower(str_replace(' ', '-', $service['title'])); ?>"
                    data-aos="fade-up">
                    <div class="service-detail__head">
                        <div class="card-icon"><i class="fa-solid <?php echo $service['icon']; ?>"></i></div>
                        <div><span class="section-kicker">Visa service</span>
                            <h2><?php echo $service['title']; ?></h2>
                            <p><?php echo $service['summary']; ?></p>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-3">
                            <h3>Benefits</h3>
                            <ul><?php foreach ($service['benefits'] as $benefit): ?>
                                    <li><?php echo $benefit; ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="col-md-3">
                            <h3>Eligibility</h3>
                            <p><?php echo $service['eligibility']; ?></p>
                        </div>
                        <div class="col-md-3">
                            <h3>Documents</h3>
                            <p><?php echo $service['documents']; ?></p>
                        </div>
                        <div class="col-md-3">
                            <h3>Process</h3>
                            <p><?php echo $service['process']; ?></p>
                        </div>
                    </div><a class="btn btn-gradient mt-3" href="contact.php">Discuss <?php echo $service['title']; ?></a>
                </article><?php endforeach; ?>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
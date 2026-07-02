<?php
$pageTitle = 'Success Stories | Next Step Global';
$pageDescription = 'Client reviews, visa success stories, testimonials, and video case placeholders.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="page-hero">
        <div class="container"><span class="section-kicker">Success Stories</span>
            <h1>Real journeys, careful preparation, better outcomes.</h1>
            <p>Stories from applicants who trusted our team with important global decisions.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="row g-4"><?php foreach ($testimonials as $testimonial): ?>
                    <div class="col-md-4" data-aos="fade-up">
                        <blockquote class="testimonial-card h-100"><i class="fa-solid fa-quote-left"></i>
                            <p><?php echo $testimonial['quote']; ?></p>
                            <footer>
                                <strong><?php echo $testimonial['name']; ?></strong><span><?php echo $testimonial['route']; ?></span>
                            </footer>
                        </blockquote>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="section section-soft">
        <div class="container">
            <div class="section-heading text-center"><span class="section-kicker">Visa Success</span>
                <h2>Recent client milestones.</h2>
            </div>
            <div class="row g-4">
                <?php foreach ([['Canada', 'Student visa approved for September intake.'], ['Australia', 'Skilled pathway documentation completed.'], ['Germany', 'Work visa file submitted after employer review.']] as $story): ?>
                    <div class="col-md-4" data-aos="zoom-in">
                        <div class="success-card"><i class="fa-solid fa-circle-check"></i>
                            <h3><?php echo $story[0]; ?></h3>
                            <p><?php echo $story[1]; ?></p>
                        </div>
                    </div><?php endforeach; ?>
            </div>
            <div class="video-placeholder mt-5" data-aos="fade-up"><i class="fa-solid fa-play"></i><span>Client video
                    story placeholder</span></div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
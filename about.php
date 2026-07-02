<?php
$pageTitle = 'About Next Step Global | Immigration Consultancy';
$pageDescription = 'Learn about Next Step Global, our mission, values, team, and structured immigration consulting process.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="page-hero">
        <div class="container"><span class="section-kicker">About us</span>
            <h1>Built for applicants who want clear, premium immigration guidance.</h1>
            <p>We combine disciplined documentation, honest eligibility advice, and a calm client experience.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right"><img class="rounded-image"
                        src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1000&q=80"
                        alt="Consulting team in meeting"></div>
                <div class="col-lg-6" data-aos="fade-left"><span class="section-kicker">Company Story</span>
                    <h2>From complex visa questions to confident global moves.</h2>
                    <p>Next Step Global was founded to bring a more thoughtful, transparent standard to immigration
                        consulting. Our team supports students, professionals, founders, and families with route
                        selection, evidence planning, and application readiness.</p>
                    <p>We believe applicants deserve strategy before paperwork and clarity before fees.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="section section-soft">
        <div class="container">
            <div class="row g-4">
                <?php foreach ([['Mission', 'To make global mobility simpler, ethical, and better organized.'], ['Vision', 'To become a trusted international advisory brand for life-changing migration decisions.'], ['Values', 'Transparency, empathy, precision, accountability, and continuous learning.']] as $item): ?>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="value-card">
                            <h2><?php echo $item[0]; ?></h2>
                            <p><?php echo $item[1]; ?></p>
                        </div>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-heading text-center"><span class="section-kicker">Timeline</span>
                <h2>Our growth journey.</h2>
            </div>
            <div class="timeline">
                <?php foreach ([['2021', 'Started as a specialist student visa advisory.'], ['2022', 'Expanded into Canada, Australia, UK, and Germany routes.'], ['2024', 'Launched structured PR and skilled migration case reviews.'], ['2026', 'Built a premium full-service immigration consulting model.']] as $event): ?>
                    <div class="timeline-item" data-aos="fade-up"><span><?php echo $event[0]; ?></span>
                        <p><?php echo $event[1]; ?></p>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="section section-soft">
        <div class="container">
            <div class="section-heading text-center"><span class="section-kicker">Team</span>
                <h2>Advisors, coordinators, and document specialists.</h2>
            </div>
            <div class="row g-4">
                <?php foreach ([['Aarav Mehta', 'Lead Immigration Strategist'], ['Sara Fernandes', 'Student Visa Advisor'], ['Kabir Rao', 'Documentation Specialist']] as $person): ?>
                    <div class="col-md-4" data-aos="zoom-in">
                        <div class="team-card"><img
                                src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=700&q=80"
                                alt="<?php echo $person[0]; ?>">
                            <h3><?php echo $person[0]; ?></h3>
                            <p><?php echo $person[1]; ?></p>
                        </div>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="stats-band">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4"><strong>1,200+</strong><span>Guided Cases</span></div>
                <div class="col-md-4"><strong>18+</strong><span>Routes Covered</span></div>
                <div class="col-md-4"><strong>4.9/5</strong><span>Client Rating</span></div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
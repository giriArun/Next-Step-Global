<?php
$pageTitle = 'FAQ | Next Step Global';
$pageDescription = 'Frequently asked questions about visa consulting, eligibility, documents, timelines, and fees.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="page-hero">
        <div class="container"><span class="section-kicker">FAQ</span>
            <h1>Answers before you book a consultation.</h1>
            <p>Search common questions by visa category, documentation, timelines, and service process.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="faq-tools" data-aos="fade-up"><input id="faqSearch" class="form-control" type="search"
                    placeholder="Search questions..." aria-label="Search FAQ">
                <div class="faq-categories">
                    <?php foreach (['All', 'General', 'Student', 'PR', 'Documents', 'Fees'] as $cat): ?><button type="button"
                            class="btn btn-filter"
                            data-category="<?php echo $cat; ?>"><?php echo $cat; ?></button><?php endforeach; ?></div>
            </div>
            <div class="accordion premium-accordion" id="faqList"><?php foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item faq-item" data-category="<?php echo $faq['category']; ?>"
                        data-question="<?php echo strtolower($faq['q']); ?>">
                        <h2 class="accordion-header"><button class="accordion-button <?php echo $i ? 'collapsed' : ''; ?>"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq<?php echo $i; ?>"><?php echo $faq['q']; ?></button></h2>
                        <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i ? '' : 'show'; ?>"
                            data-bs-parent="#faqList">
                            <div class="accordion-body"><?php echo $faq['a']; ?></div>
                        </div>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
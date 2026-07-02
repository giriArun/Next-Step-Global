<?php
$pageTitle = 'Immigration Blog | Next Step Global';
$pageDescription = 'Visa articles, application tips, country updates, and immigration planning insights.';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="page-hero">
        <div class="container"><span class="section-kicker">Blog</span>
            <h1>Practical immigration insights for better decisions.</h1>
            <p>Dummy articles for Phase 1 frontend, ready for a CMS later.</p>
        </div>
    </section>
    <section class="section section-soft">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="row g-4"><?php foreach (array_merge($blogs, $blogs) as $blog): ?>
                            <div class="col-md-6" data-aos="fade-up">
                                <article class="blog-card"><img src="<?php echo $blog['image']; ?>"
                                        alt="<?php echo $blog['title']; ?>">
                                    <div><small><?php echo $blog['category']; ?> | <?php echo $blog['date']; ?></small>
                                        <h2><?php echo $blog['title']; ?></h2>
                                        <p>Clear, applicant-friendly guidance to help you prepare a stronger immigration
                                            file.</p><a href="#">Read article</a>
                                    </div>
                                </article>
                            </div><?php endforeach; ?>
                    </div>
                </div>
                <aside class="col-lg-4">
                    <div class="sidebar-card">
                        <h2>Search</h2><input class="form-control" type="search" placeholder="Search articles">
                    </div>
                    <div class="sidebar-card">
                        <h2>Categories</h2>
                        <?php foreach (['Student Visa', 'PR', 'Work Visa', 'Travel', 'Documents'] as $cat): ?><a
                                href="#"><?php echo $cat; ?></a><?php endforeach; ?>
                    </div>
                    <div class="sidebar-card featured">
                        <h2>Featured Article</h2>
                        <p>How to organize financial documents before filing a visa application.</p><a href="#"
                            class="link-arrow">Read featured <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
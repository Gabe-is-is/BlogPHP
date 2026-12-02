<?php
$extraCss = ['blog.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';
?>

<section class="about-section">
    <div class="blog-page-header">
        <h1 class="blog-page-title">Page Title</h1>
        <nav class="blog-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= $pagesPath ?>home.php">Home</a>
            <span class="blog-breadcrumb-divider" aria-hidden="true"></span>
            <span>Link One</span>
        </nav>
    </div>
    <div class="about-hero">
        <img class="about-hero-img" src="<?= $imgPath ?>about-main.svg" alt="">
    </div>
    <?php include __DIR__ . '/../../Components/Visitor/posts-grid-no-title.php'; ?>
</section>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
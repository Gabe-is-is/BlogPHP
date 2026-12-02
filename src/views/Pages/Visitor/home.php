<?php
$extraCss = ['home.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';
?>

<section class="home-section">
    <div class="home-hero">
        <img class="home-hero-img" src="<?= $imgPath ?>home-main.svg" alt="">
        <article class="home-card">
            <div class="home-card-header">
                <span class="home-card-badge">Technology</span>
                <h1 class="home-card-title">The Impact of Technology on the Workplace: How Technology is Changing</h1>
            </div>
            <div class="home-card-meta">
                <div class="home-card-author">
                    <div class="home-card-avatar">
                        <img src="<?= $imgPath ?>Jason.svg" alt="Jason Francisco">
                    </div>
                    <span>Jason Francisco</span>
                </div>
                <time datetime="2022-08-20">August 20, 2022</time>
            </div>
        </article>
    </div>
    <div class="home-posts">
        <?php include __DIR__ . '/../../Components/Visitor/posts-grid.php'; ?>
    </div>
</section>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
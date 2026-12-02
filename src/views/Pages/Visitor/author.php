<?php
$extraCss = ['author.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';
?>

<section class="author-section">
    <div class="author-card">
        <div class="author-profile">
            <img class="author-avatar" src="<?= $imgPath ?>Jason2.svg" alt="Jonathan Doe">
            <div class="author-info">
                <h1>Jonathan Doe</h1>
                <span>Collaborator &amp; Editor</span>
            </div>
        </div>
        <p class="author-bio">
            Meet Jonathan Doe, a passionate writer and blogger with a love for technology and travel. Jonathan holds a degree in Computer Science and has spent years working in the tech industry, gaining a deep understanding of the impact technology has on our lives.
        </p>
        <div class="author-socials">
            <a href="#" aria-label="Facebook">
                <img src="<?= $imgPath ?>facebook.svg" alt="Facebook">
            </a>
            <a href="#" aria-label="Twitter">
                <img src="<?= $imgPath ?>twitter.svg" alt="Twitter">
            </a>
            <a href="#" aria-label="Instagram">
                <img src="<?= $imgPath ?>instagram.svg" alt="Instagram">
            </a>
            <a href="#" aria-label="YouTube">
                <img src="<?= $imgPath ?>youtube.svg" alt="YouTube">
            </a>
        </div>
    </div>

    <?php include __DIR__ . '/../../Components/Visitor/posts-grid-simple.php'; ?>
</section>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
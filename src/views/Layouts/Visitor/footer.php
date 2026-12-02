<?php

use src\Helpers\AssetsHelper;

$currentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isInsideVisitorPages = (strpos($currentScript, '/Pages/Visitor') !== false);
$isDirectLayout = (basename($currentScript) === 'header.php' || basename($currentScript) === 'footer.php');

if (!isset($imgPath)) {
    if ($isInsideVisitorPages) {
        $imgPath = '../../../../public/assets/images/';
        $pagesPath = '';
    } elseif ($isDirectLayout) {
        $imgPath = '../../../../public/assets/images/';
        $pagesPath = '../../Pages/Visitor/';
    } else {
        $imgPath = '../../public/assets/images/';
        $pagesPath = 'Pages/Visitor/';
    }
} else {
    $pagesPath = $pagesPath ?? ($isInsideVisitorPages ? '' : ($isDirectLayout ? '../../Pages/Visitor/' : 'Pages/Visitor/'));
}
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= AssetsHelper::loadAsset('footer.css') ?>">

<footer>
    <div class="footer-container">
        <div class="footer-top">
            <div class="footer-col footer-col-about">
                <h3>About</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
                <div class="footer-contact">
                    <p><strong>Email :</strong> info@jstemplate.net</p>
                    <p><strong>Phone :</strong> 880 123 456 789</p>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Link</h3>
                <ul>
                    <li><a href="<?= $pagesPath ?>home.php">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="<?= $pagesPath ?>blog.php">Blog</a></li>
                    <li><a href="#">Archived</a></li>
                    <li><a href="<?= $pagesPath ?>author.php">Author</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Category</h3>
                <ul>
                    <li><a href="#">Lifestyle</a></li>
                    <li><a href="#">Technology</a></li>
                    <li><a href="#">Travel</a></li>
                    <li><a href="#">Business</a></li>
                    <li><a href="#">Economy</a></li>
                    <li><a href="#">Sports</a></li>
                </ul>
            </div>
            <div class="footer-newsletter-card">
                <h3>Weekly Newsletter</h3>
                <p>Get blog articles and offers via email</p>
                <form action="#" method="POST">
                    <div class="newsletter-input-group">
                        <input type="email" placeholder="Your Email" required>
                        <img src="<?= $imgPath ?>mail.svg" alt="">
                    </div>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-brand">
                <a href="#">
                    <img src="<?= $imgPath ?>Union.svg">
                </a>
                <div>
                    <h3>Meta<strong>Blog</strong></h3>
                    <p>© JS Template 2023. All Rights Reserved.</p>
                </div>
            </div>
            <div class="footer-legal">
                <a href="#">Terms of Use</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
</main>
</body>
</html>

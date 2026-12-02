<?php

use src\Helpers\AssetsHelper;
$currentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isInsideVisitorPages = (strpos($currentScript, '/Pages/Visitor') !== false);
$isDirectLayout = (basename($currentScript) === 'header.php' || basename($currentScript) === 'footer.php');

if ($isInsideVisitorPages) {
    $basePath = '../../';
    $cssPath = '../../Layouts/Visitor/';
    $imgPath = '../../../../public/assets/images/';
    $pagesPath = '';
} elseif ($isDirectLayout) {
    $basePath = '../../';
    $cssPath = '';
    $imgPath = '../../../../public/assets/images/';
    $pagesPath = '../../Pages/Visitor/';
} else {
    $basePath = '';
    $cssPath = 'Layouts/Visitor/';
    $imgPath = '../../public/assets/images/';
    $pagesPath = 'Pages/Visitor/';
}

$pageTitle = $pageTitle ?? 'MetaBlog';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= AssetsHelper::loadAsset('global.css') ?>">
    <link rel="stylesheet" href="<?= AssetsHelper::loadAsset('header.css') ?>">
    <link rel="stylesheet" href="<?= AssetsHelper::loadAsset('footer.css') ?>">
    <?php if (!empty($extraCss)): ?>
        <?php foreach ((array)$extraCss as $cssFile): ?>
            <link rel="stylesheet" href="<?= AssetsHelper::loadAsset($cssFile)?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
</head>

<body>
    <main>
        <div>
            <header>
                <div>
                    <a href="<?= $pagesPath ?>home.php">
                        <img src="<?= $imgPath ?>Logo.svg" alt="MetaBlog Logo">
                    </a>
                </div>
                <nav>
                    <a href="<?= $pagesPath ?>home.php">Home</a>
                    <a href="<?= $pagesPath ?>blog.php">Blog</a>
                    <a href="<?= $pagesPath ?>post.php">Single Post</a>
                    <a href="<?= $pagesPath ?>author.php">Pages</a>
                </nav>
                <div>
                    <input type="text" placeholder="Search">
                    <img src="<?= $imgPath ?>Search.svg" alt="Search">
                </div>
                <div>
                    <div>
                        <img src="<?= $imgPath ?>Swich.svg" alt="Switch Mode">
                    </div>
                </div>
            </header>
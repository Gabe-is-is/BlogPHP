<?php

use src\Helpers\AssetsHelper;

const DATES = 'August 20, 2022';
const TEXT = 'The Impact of Technology on the Workplace: How Technology is Changing';

$postsAvatars = $postsAvatars ?? [
    'Tracey Wilson'    => 'Tracey.svg',
    'Jason Francisco'  => 'Jason.svg',
    'Elizabeth Slavin' => 'Elizabeth.svg',
    'Ernie Smith'      => 'Ernie.svg',
    'Eric Smith'       => 'Eric.svg',
];

$postsList = $postsList ?? [
    ['author' => 'Tracey Wilson',    'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Jason Francisco',  'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Elizabeth Slavin', 'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Ernie Smith',      'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Eric Smith',       'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Tracey Wilson',    'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Jason Francisco',  'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Elizabeth Slavin', 'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
    ['author' => 'Ernie Smith',      'date' => DATES, 'category' => 'Technology', 'title' => TEXT, 'image' => 'posts.svg'],
];

$postsSectionTitle = array_key_exists('postsSectionTitle', get_defined_vars()) ? $postsSectionTitle : 'Latest Post';
$postsButtonText   = array_key_exists('postsButtonText', get_defined_vars()) ? $postsButtonText : 'View All Post';
$postsButtonHref   = $postsButtonHref ?? (($pagesPath ?? '') . 'blog.php');

if (empty($postsGridCssLoaded)) {
    $postsGridCssLoaded = true;
        echo '<link rel="stylesheet" href="' . AssetsHelper::loadAsset('posts-grid.css') . '">' . "\n";
}
?>

<div class="posts-section">
    <?php if (!empty($postsSectionTitle)): ?>
        <h2 class="posts-section-title"><?= htmlspecialchars($postsSectionTitle) ?></h2>
    <?php endif; ?>

    <div class="posts-grid">
        <?php foreach ($postsList as $post): ?>
            <article class="post-card">
                <img class="post-card-img" src="<?= ($imgPath ?? '') . htmlspecialchars($post['image'] ?? 'posts.svg') ?>" alt="">
                <div class="post-card-content">
                    <div class="post-card-header">
                        <span class="post-card-badge"><?= htmlspecialchars($post['category'] ?? 'Technology') ?></span>
                        <h3 class="post-card-title">
                            <a href="<?= ($pagesPath ?? '') ?>post.php"><?= htmlspecialchars($post['title'] ?? 'The Impact of Technology on the Workplace: How Technology is Changing') ?></a>
                        </h3>
                    </div>
                    <div class="post-card-meta">
                        <div class="post-card-author">
                            <img class="post-card-avatar" src="<?= ($imgPath ?? '') . ($postsAvatars[$post['author']] ?? 'Jason.svg') ?>" alt="<?= htmlspecialchars($post['author']) ?>">
                            <span><?= htmlspecialchars($post['author']) ?></span>
                        </div>
                        <time datetime="2022-08-20"><?= htmlspecialchars($post['date']) ?></time>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($postsButtonText)): ?>
        <div class="posts-section-footer">
            <a href="<?= htmlspecialchars($postsButtonHref) ?>" class="posts-section-btn"><?= htmlspecialchars($postsButtonText) ?></a>
        </div>
    <?php endif; ?>
</div>
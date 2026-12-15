<?php

require_once dirname(__DIR__) . '/config.php';

$currentPage = basename($_SERVER['PHP_SELF']);

$navigation = [
    'index.php' => 'Home',
    'about.php' => 'About',
    'projects.php' => 'Projects',
    'contact.php' => 'Contact'
];

$pageTitle = $pageTitle ?? SITE_NAME;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="<?= e(SITE_DESCRIPTION) ?>">

    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>

<header class="site-header">

    <div class="container navbar">

        <a href="<?= BASE_URL ?>/index.php" class="logo">
            Dev<span>Deploy</span>.
        </a>

        <nav class="navigation">

            <?php foreach ($navigation as $file => $label): ?>

                <a
                    href="<?= BASE_URL ?>/<?= e($file) ?>"
                    class="<?= $currentPage === $file ? 'active' : '' ?>"
                >
                    <?= e($label) ?>
                </a>

            <?php endforeach; ?>

        </nav>

    </div>

</header>

<main>

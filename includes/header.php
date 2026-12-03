<?php
/*
 * Top of every public page: <head>, and the navigation bar.
 * Before including this file, a page can set:
 *   $page_title  - text in the browser tab
 *   $active_page - 'home', 'games', 'shop' or 'contact' (highlights the menu link)
 */

if (!isset($page_title)) {
    $page_title = 'Solitary Studios';
}
if (!isset($active_page)) {
    $active_page = '';
}

// Games for the "Games" dropdown menu
$menu_games = get_all_games();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="Solitary Studios is an independent Filipino game studio, the developer of Nyctophobia: Devil Unleashed.">
    <link rel="icon" type="image/png" href="assets/images/brand/favicon.png">

    <!-- Fonts and icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Our stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">

        <a href="index.php" class="header-logo">
            <img src="assets/images/brand/logo.png" alt="Solitary Studios">
        </a>

        <!-- Hamburger button, only visible on small screens -->
        <button class="menu-toggle" id="menu-toggle" aria-label="Open menu" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="main-nav" id="main-nav">
            <a href="index.php" class="nav-link <?= $active_page === 'home' ? 'is-active' : '' ?>">Home</a>

            <div class="nav-dropdown">
                <a href="games.php" class="nav-link <?= $active_page === 'games' ? 'is-active' : '' ?>">
                    Games <i class="fa-solid fa-chevron-down nav-caret"></i>
                </a>
                <div class="dropdown-panel">
                    <p class="dropdown-title">All games</p>
                    <ul class="dropdown-list">
                        <?php foreach ($menu_games as $menu_game): ?>
                            <li>
                                <a href="game.php?slug=<?= e($menu_game['slug']) ?>"><?= e($menu_game['title']) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <a href="shop.php" class="nav-link <?= $active_page === 'shop' ? 'is-active' : '' ?>">Shop</a>
            <a href="contact.php" class="nav-link <?= $active_page === 'contact' ? 'is-active' : '' ?>">Contact</a>
        </nav>

    </div>
</header>

<main>

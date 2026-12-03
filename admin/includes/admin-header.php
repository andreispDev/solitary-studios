<?php
/*
 * Top of every admin page (after login): <head>, sidebar and page title.
 * Set before including:
 *   $page_title  - title shown at the top of the page
 *   $active_menu - 'dashboard', 'games', 'messages' or 'account'
 */

$unread_count = count_unread_messages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | Admin | Solitary Studios</title>
    <link rel="icon" type="image/png" href="../assets/images/brand/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-layout">

    <!-- ===== Sidebar ===== -->
    <aside class="sidebar" id="sidebar">
        <a href="index.php" class="sidebar-brand">
            <span class="sidebar-mark">S</span>
            <span>Solitary Admin</span>
        </a>

        <nav class="sidebar-nav">
            <a href="index.php" class="<?= $active_menu === 'dashboard' ? 'is-active' : '' ?>">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="games.php" class="<?= $active_menu === 'games' ? 'is-active' : '' ?>">
                <i class="fa-solid fa-gamepad"></i> Games
            </a>
            <a href="messages.php" class="<?= $active_menu === 'messages' ? 'is-active' : '' ?>">
                <i class="fa-solid fa-envelope"></i> Messages
                <?php if ($unread_count > 0): ?>
                    <span class="badge badge--accent" id="unread-badge"><?= $unread_count ?></span>
                <?php endif; ?>
            </a>
            <a href="account.php" class="<?= $active_menu === 'account' ? 'is-active' : '' ?>">
                <i class="fa-solid fa-user-gear"></i> Account
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View website</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log out</a>
        </div>
    </aside>

    <!-- ===== Main area ===== -->
    <div class="admin-main">
        <header class="topbar">
            <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="topbar-title"><?= e($page_title) ?></h1>
            <span class="topbar-user"><i class="fa-solid fa-circle-user"></i> <?= e($_SESSION['admin_username']) ?></span>
        </header>

        <div class="admin-content">
            <?php show_flash(); ?>

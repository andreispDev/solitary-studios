<?php
/*
 * Home page
 */

require_once 'includes/functions.php';

$page_title = 'Solitary Studios | Indie Filipino game developers';
$active_page = 'home';

$featured_games = get_featured_games();

include 'includes/header.php';
?>

<!-- ===== Hero ===== -->
<section class="hero hero--home" style="background-image: url('assets/games/nyctophobia-devil-unleashed/screenshots/07.png');">
    <div class="container hero-content">
        <p class="hero-eyebrow">Indie game studio &middot; Philippines</p>
        <h1 class="hero-title">Independent Filipino game developers</h1>
        <p class="hero-text">The studio behind Nyctophobia: Devil Unleashed.</p>

        <div class="button-row">
            <button type="button" class="button button--primary" data-video="assets/videos/home-trailer.mp4">
                <i class="fa-solid fa-play"></i> Watch trailer
            </button>
            <a href="games.php" class="button button--ghost">Browse games</a>
        </div>
    </div>
</section>

<!-- ===== Featured games ===== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Most popular games</h2>
            <a href="games.php" class="text-link">See all games <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="game-grid">
            <?php foreach ($featured_games as $game): ?>
                <?php include 'includes/game-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== About the studio ===== -->
<section class="section section--dark">
    <div class="container split">
        <div class="split-media">
            <img src="assets/images/brand/studio-logo.jpg" alt="Solitary Studios logo" class="rounded-image">
        </div>

        <div class="split-text">
            <p class="eyebrow">About us</p>
            <h2 class="section-title">Solitary Studios</h2>
            <p>
                Solitary Studios is a small independent game studio from Laguna, Philippines.
                We make games that are built to be played in the dark, with the lights off and the volume up.
            </p>
            <p>
                Our best known release is Nyctophobia: Devil Unleashed, and the Nyctophobia story
                continues with Nyctophobia: Bloodline. All of our games are available on itch.io.
            </p>
            <a href="contact.php" class="button button--ghost">Work with us</a>
        </div>
    </div>
</section>

<?php include 'includes/partners.php'; ?>

<!-- ===== Video popup (filled by main.js) ===== -->
<div class="video-modal" id="video-modal">
    <button type="button" class="modal-close" aria-label="Close video">&times;</button>
    <video controls></video>
</div>

<?php include 'includes/footer.php'; ?>

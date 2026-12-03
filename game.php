<?php
/*
 * Single game page
 * Example url: game.php?slug=goodnight
 */

require_once 'includes/functions.php';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$game = get_game_by_slug($slug);

// Unknown game: show a simple "not found" page
if (!$game) {
    http_response_code(404);
    $page_title = 'Game not found | Solitary Studios';
    $active_page = 'games';
    include 'includes/header.php';
    ?>
    <section class="page-banner">
        <div class="container">
            <h1 class="page-title">Game not found</h1>
            <p class="page-text">We could not find that game.</p>
            <a href="games.php" class="button button--primary">See all games</a>
        </div>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

$screenshots = get_game_screenshots($game['id']);
$other_games = get_other_games($game['id']);

$page_title = $game['title'] . ' | Solitary Studios';
$active_page = 'games';
$page_scripts = ['assets/js/gallery.js'];

// Use the hero image as background, or the cover if there is no hero image
$hero_image = $game['hero_image'] ? $game['hero_image'] : $game['cover_image'];

include 'includes/header.php';
?>

<!-- ===== Hero ===== -->
<section class="hero hero--game" style="background-image: url('<?= e($hero_image) ?>');">
    <div class="container hero-content">
        <p class="hero-eyebrow">A Solitary Studios game</p>
        <h1 class="hero-title"><?= e($game['title']) ?></h1>
        <?php if ($game['tagline']): ?>
            <p class="hero-text"><?= e($game['tagline']) ?></p>
        <?php endif; ?>

        <div class="button-row">
            <?php if ($game['download_url']): ?>
                <a href="<?= e($game['download_url']) ?>" class="button button--primary" target="_blank" rel="noopener">
                    <i class="fa-brands fa-itch-io"></i> Download on itch.io
                </a>
            <?php endif; ?>
            <?php if ($game['trailer_video']): ?>
                <a href="#trailer" class="button button--ghost"><i class="fa-solid fa-play"></i> Watch trailer</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== About the game ===== -->
<section class="section">
    <div class="container split">
        <div class="split-media">
            <img src="<?= e($game['cover_image']) ?>" alt="<?= e($game['title']) ?> cover" class="rounded-image">
        </div>
        <div class="split-text">
            <p class="eyebrow">About the game</p>
            <h2 class="section-title"><?= e($game['title']) ?></h2>
            <p><?= format_text($game['description']) ?></p>
        </div>
    </div>
</section>

<!-- ===== Trailer ===== -->
<?php if ($game['trailer_video']): ?>
    <section class="section section--dark" id="trailer">
        <div class="container">
            <h2 class="section-title section-title--center">Trailer</h2>
            <div class="video-frame">
                <video src="<?= e($game['trailer_video']) ?>" controls preload="metadata" poster="<?= e($hero_image) ?>"></video>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- ===== Screenshots ===== -->
<?php if (count($screenshots) > 0): ?>
    <section class="section">
        <div class="container">
            <h2 class="section-title section-title--center">Screenshots</h2>

            <div class="screenshot-grid">
                <?php foreach ($screenshots as $index => $screenshot): ?>
                    <button type="button" class="screenshot" data-index="<?= $index ?>">
                        <img src="<?= e($screenshot['image_path']) ?>" alt="<?= e($game['title']) ?> screenshot <?= $index + 1 ?>" loading="lazy">
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Screenshot popup (controlled by gallery.js) -->
    <div class="lightbox" id="lightbox">
        <button type="button" class="modal-close" aria-label="Close">&times;</button>
        <button type="button" class="lightbox-arrow lightbox-prev" aria-label="Previous screenshot"><i class="fa-solid fa-chevron-left"></i></button>
        <img alt="Screenshot" class="lightbox-image">
        <button type="button" class="lightbox-arrow lightbox-next" aria-label="Next screenshot"><i class="fa-solid fa-chevron-right"></i></button>
        <p class="lightbox-counter"></p>
    </div>
<?php endif; ?>

<!-- ===== More games ===== -->
<?php if (count($other_games) > 0): ?>
    <section class="section section--dark">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">More games</h2>
                <a href="games.php" class="text-link">See all games <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="game-grid">
                <?php foreach ($other_games as $game): ?>
                    <?php include 'includes/game-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

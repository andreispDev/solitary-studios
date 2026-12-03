<?php
/*
 * All games page
 */

require_once 'includes/functions.php';

$page_title = 'Games | Solitary Studios';
$active_page = 'games';

$games = get_all_games();

include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">Our library</p>
        <h1 class="page-title">Games</h1>
        <p class="page-text">Every game we have released, from full games to free demos.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (count($games) === 0): ?>
            <p class="empty-text">No games yet. Check back soon.</p>
        <?php else: ?>
            <div class="game-grid">
                <?php foreach ($games as $game): ?>
                    <?php include 'includes/game-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

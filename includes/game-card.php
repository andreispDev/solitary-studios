<?php
/*
 * One game card. Used inside a loop:
 *   foreach ($games as $game) { include 'includes/game-card.php'; }
 */
?>
<a href="game.php?slug=<?= e($game['slug']) ?>" class="game-card">
    <div class="game-card-image">
        <img src="<?= e($game['cover_image']) ?>" alt="<?= e($game['title']) ?>" loading="lazy">
    </div>
    <div class="game-card-body">
        <h3 class="game-card-title"><?= e($game['title']) ?></h3>
        <p class="game-card-text"><?= e($game['tagline']) ?></p>
    </div>
</a>

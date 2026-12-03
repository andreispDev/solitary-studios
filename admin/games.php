<?php
/*
 * Admin: list of all games
 */

require_once 'includes/admin-functions.php';
require_login();

$page_title = 'Games';
$active_menu = 'games';

// All games, with how many screenshots each one has
$result = run_query('
    SELECT games.*, COUNT(game_screenshots.id) AS screenshot_count
    FROM games
    LEFT JOIN game_screenshots ON game_screenshots.game_id = games.id
    GROUP BY games.id
    ORDER BY games.sort_order ASC, games.title ASC
');
$games = mysqli_fetch_all($result, MYSQLI_ASSOC);

include 'includes/admin-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">All games (<?= count($games) ?>)</h2>
        <a href="game-form.php" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add game</a>
    </div>

    <?php if (count($games) === 0): ?>
        <p class="empty-state">No games yet. Click "Add game" to create the first one.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Game</th>
                    <th>Featured</th>
                    <th>Screenshots</th>
                    <th>Order</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($games as $game): ?>
                    <tr id="game-row-<?= $game['id'] ?>">
                        <td>
                            <div class="game-cell">
                                <?php if ($game['cover_image']): ?>
                                    <img src="../<?= e($game['cover_image']) ?>" alt="" class="thumb">
                                <?php else: ?>
                                    <span class="thumb thumb--empty"><i class="fa-solid fa-image"></i></span>
                                <?php endif; ?>
                                <div>
                                    <strong><?= e($game['title']) ?></strong><br>
                                    <span class="muted">game.php?slug=<?= e($game['slug']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($game['is_featured']): ?>
                                <span class="badge badge--accent">Featured</span>
                            <?php else: ?>
                                <span class="muted">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $game['screenshot_count'] ?></td>
                        <td><?= $game['sort_order'] ?></td>
                        <td class="text-right nowrap">
                            <a href="../game.php?slug=<?= e($game['slug']) ?>" target="_blank" class="icon-btn" title="View on website"><i class="fa-solid fa-eye"></i></a>
                            <a href="game-form.php?id=<?= $game['id'] ?>" class="icon-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <button type="button" class="icon-btn icon-btn--danger js-delete-game" data-id="<?= $game['id'] ?>" data-title="<?= e($game['title']) ?>" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'includes/admin-footer.php'; ?>

<?php
/*
 * Admin dashboard
 */

require_once 'includes/admin-functions.php';
require_login();

$page_title = 'Dashboard';
$active_menu = 'dashboard';

// Numbers for the stat cards
$total_games    = count_rows('SELECT COUNT(*) AS total FROM games');
$featured_games = count_rows('SELECT COUNT(*) AS total FROM games WHERE is_featured = 1');
$total_messages = count_rows('SELECT COUNT(*) AS total FROM messages');
$unread         = count_unread_messages();

// The 5 newest messages
$result = run_query('SELECT * FROM messages ORDER BY created_at DESC LIMIT 5');
$latest_messages = mysqli_fetch_all($result, MYSQLI_ASSOC);

include 'includes/admin-header.php';
?>

<!-- ===== Stat cards ===== -->
<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-icon"><i class="fa-solid fa-gamepad"></i></span>
        <div>
            <p class="stat-label">Games</p>
            <p class="stat-value"><?= $total_games ?></p>
        </div>
    </div>
    <div class="stat-card">
        <span class="stat-icon"><i class="fa-solid fa-star"></i></span>
        <div>
            <p class="stat-label">Featured on home page</p>
            <p class="stat-value"><?= $featured_games ?></p>
        </div>
    </div>
    <div class="stat-card">
        <span class="stat-icon"><i class="fa-solid fa-envelope"></i></span>
        <div>
            <p class="stat-label">Messages</p>
            <p class="stat-value"><?= $total_messages ?></p>
        </div>
    </div>
    <div class="stat-card">
        <span class="stat-icon stat-icon--accent"><i class="fa-solid fa-envelope-open-text"></i></span>
        <div>
            <p class="stat-label">Unread messages</p>
            <p class="stat-value"><?= $unread ?></p>
        </div>
    </div>
</div>

<!-- ===== Latest messages ===== -->
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">Latest messages</h2>
        <a href="messages.php" class="btn btn--light btn--small">View all</a>
    </div>

    <?php if (count($latest_messages) === 0): ?>
        <p class="empty-state">No messages yet. Messages from the contact form will show up here.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest_messages as $message): ?>
                    <tr class="<?= $message['is_read'] ? '' : 'is-unread' ?>">
                        <td>
                            <strong><?= e($message['full_name']) ?></strong><br>
                            <span class="muted"><?= e($message['email']) ?></span>
                        </td>
                        <td class="cell-preview"><?= e(mb_strimwidth($message['message'], 0, 90, '...')) ?></td>
                        <td class="muted nowrap"><?= date('M j, Y', strtotime($message['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- ===== Quick actions ===== -->
<div class="panel">
    <h2 class="panel-title">Quick actions</h2>
    <div class="action-row">
        <a href="game-form.php" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add a game</a>
        <a href="games.php" class="btn btn--light"><i class="fa-solid fa-list"></i> Manage games</a>
        <a href="../index.php" target="_blank" class="btn btn--light"><i class="fa-solid fa-eye"></i> View website</a>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>

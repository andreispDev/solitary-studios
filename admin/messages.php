<?php
/*
 * Admin: messages sent from the contact form
 *   messages.php            -> all messages
 *   messages.php?filter=unread -> only unread messages
 */

require_once 'includes/admin-functions.php';
require_login();

$page_title = 'Messages';
$active_menu = 'messages';

$filter = isset($_GET['filter']) && $_GET['filter'] === 'unread' ? 'unread' : 'all';

if ($filter === 'unread') {
    $result = run_query('SELECT * FROM messages WHERE is_read = 0 ORDER BY created_at DESC');
} else {
    $result = run_query('SELECT * FROM messages ORDER BY created_at DESC');
}
$messages = mysqli_fetch_all($result, MYSQLI_ASSOC);

include 'includes/admin-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <div class="tabs">
            <a href="messages.php" class="tab <?= $filter === 'all' ? 'is-active' : '' ?>">All</a>
            <a href="messages.php?filter=unread" class="tab <?= $filter === 'unread' ? 'is-active' : '' ?>">Unread</a>
        </div>
        <p class="muted">Click a message to read it.</p>
    </div>

    <?php if (count($messages) === 0): ?>
        <p class="empty-state">No messages here.</p>
    <?php else: ?>
        <div class="message-list">
            <?php foreach ($messages as $message): ?>
                <div class="message <?= $message['is_read'] ? '' : 'is-unread' ?>" id="message-<?= $message['id'] ?>" data-id="<?= $message['id'] ?>">

                    <!-- Summary line (click to open) -->
                    <div class="message-summary js-open-message">
                        <span class="message-dot"></span>
                        <div class="message-from">
                            <strong><?= e($message['full_name']) ?></strong>
                            <span class="muted"><?= e($message['email']) ?></span>
                        </div>
                        <p class="message-preview"><?= e(mb_strimwidth($message['message'], 0, 100, '...')) ?></p>
                        <span class="muted nowrap"><?= date('M j, Y g:i A', strtotime($message['created_at'])) ?></span>
                    </div>

                    <!-- Full message (hidden until opened) -->
                    <div class="message-body">
                        <p class="message-meta">
                            <span><i class="fa-solid fa-envelope"></i> <?= e($message['email']) ?></span>
                            <?php if ($message['mobile']): ?>
                                <span><i class="fa-solid fa-phone"></i> <?= e($message['mobile']) ?></span>
                            <?php endif; ?>
                        </p>
                        <p class="message-text"><?= format_text($message['message']) ?></p>

                        <div class="action-row">
                            <a href="mailto:<?= e($message['email']) ?>" class="btn btn--primary btn--small"><i class="fa-solid fa-reply"></i> Reply by email</a>
                            <button type="button" class="btn btn--light btn--small js-toggle-read">
                                <?= $message['is_read'] ? 'Mark as unread' : 'Mark as read' ?>
                            </button>
                            <button type="button" class="btn btn--danger btn--small js-delete-message"><i class="fa-solid fa-trash"></i> Delete</button>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/admin-footer.php'; ?>

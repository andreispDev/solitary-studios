<?php
/*
 * AJAX: mark a message as read or unread.
 * Expects POST: id, is_read (1 or 0), csrf_token
 */

require_once '../includes/admin-functions.php';
require_login_json();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid()) {
    send_json(false, 'Invalid request. Please reload the page.');
}

$id = (int) ($_POST['id'] ?? 0);
$is_read = ($_POST['is_read'] ?? '1') === '1' ? 1 : 0;

run_query('UPDATE messages SET is_read = ? WHERE id = ?', 'ii', [$is_read, $id]);

send_json(true, 'Message updated.', ['unread' => count_unread_messages()]);

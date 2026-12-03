<?php
/*
 * AJAX: delete a contact form message.
 * Expects POST: id, csrf_token
 */

require_once '../includes/admin-functions.php';
require_login_json();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid()) {
    send_json(false, 'Invalid request. Please reload the page.');
}

$id = (int) ($_POST['id'] ?? 0);

run_query('DELETE FROM messages WHERE id = ?', 'i', [$id]);

send_json(true, 'Message deleted.', ['unread' => count_unread_messages()]);

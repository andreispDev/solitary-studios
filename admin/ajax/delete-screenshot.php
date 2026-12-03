<?php
/*
 * AJAX: delete one screenshot.
 * Expects POST: id, csrf_token
 */

require_once '../includes/admin-functions.php';
require_login_json();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid()) {
    send_json(false, 'Invalid request. Please reload the page.');
}

$id = (int) ($_POST['id'] ?? 0);

$result = run_query('SELECT * FROM game_screenshots WHERE id = ?', 'i', [$id]);
$screenshot = mysqli_fetch_assoc($result);

if (!$screenshot) {
    send_json(false, 'Screenshot not found.');
}

delete_uploaded_file($screenshot['image_path']);
run_query('DELETE FROM game_screenshots WHERE id = ?', 'i', [$id]);

send_json(true, 'Screenshot deleted.');

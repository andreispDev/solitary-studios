<?php
/*
 * AJAX: delete a game, its screenshots and its uploaded files.
 * Expects POST: id, csrf_token
 */

require_once '../includes/admin-functions.php';
require_login_json();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid()) {
    send_json(false, 'Invalid request. Please reload the page.');
}

$id = (int) ($_POST['id'] ?? 0);
$game = get_game_by_id($id);

if (!$game) {
    send_json(false, 'Game not found.');
}

// Delete the uploaded files first (original asset files are kept)
foreach (get_game_screenshots($id) as $screenshot) {
    delete_uploaded_file($screenshot['image_path']);
}
delete_uploaded_file($game['cover_image']);
delete_uploaded_file($game['hero_image']);
delete_uploaded_file($game['trailer_video']);

// Deleting the game also deletes its screenshot rows (ON DELETE CASCADE)
run_query('DELETE FROM games WHERE id = ?', 'i', [$id]);

send_json(true, 'Game deleted.');

<?php
/*
 * Helper functions for the admin panel only.
 * Every admin page includes this file first.
 */

require_once __DIR__ . '/../../includes/functions.php';

session_start();


/* ---------------------------------------------------------------
 * Login checks
 * ------------------------------------------------------------- */

function is_logged_in()
{
    return isset($_SESSION['admin_id']);
}

// Use at the top of every admin page. Sends visitors who are not logged in to the login page.
function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Same check for AJAX files: answer with JSON instead of redirecting
function require_login_json()
{
    if (!is_logged_in()) {
        send_json(false, 'Your session has expired. Please log in again.');
    }
}

function admin_exists()
{
    $result = run_query('SELECT COUNT(*) AS total FROM admins');
    $row = mysqli_fetch_assoc($result);
    return $row['total'] > 0;
}


/* ---------------------------------------------------------------
 * CSRF protection
 * A secret token is saved in the session and added to every form.
 * When a form is sent we check that the token matches, so other
 * websites cannot send forms to our admin panel.
 * ------------------------------------------------------------- */

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Prints the hidden input to put inside a <form>
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_is_valid()
{
    return isset($_POST['csrf_token']) && hash_equals(csrf_token(), $_POST['csrf_token']);
}


/* ---------------------------------------------------------------
 * Flash messages: a message that is shown once on the next page,
 * for example "Game saved." after a redirect.
 * ------------------------------------------------------------- */

function set_flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash()
{
    if (empty($_SESSION['flash'])) {
        return;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    echo '<div class="alert alert--' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
}


/* ---------------------------------------------------------------
 * File uploads
 * ------------------------------------------------------------- */

$image_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$video_extensions = ['mp4', 'webm'];

/*
 * Saves one uploaded file into the uploads/games folder.
 * Returns an array:
 *   ['path' => 'uploads/games/abc.jpg', 'error' => '']  when it worked
 *   ['path' => '', 'error' => '']                       when no file was chosen
 *   ['path' => '', 'error' => 'Some message']           when something went wrong
 */
function upload_file($file, $allowed_extensions, $label)
{
    // No file chosen
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['path' => '', 'error' => ''];
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return ['path' => '', 'error' => $label . ' is too big. Increase upload_max_filesize in php.ini or use a smaller file.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['path' => '', 'error' => $label . ' could not be uploaded. Please try again.'];
    }

    // Check the file type by its extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed_extensions)) {
        return ['path' => '', 'error' => $label . ' must be one of: ' . implode(', ', $allowed_extensions) . '.'];
    }

    // For pictures, also check that the file really is an image
    global $image_extensions;
    if (in_array($extension, $image_extensions) && getimagesize($file['tmp_name']) === false) {
        return ['path' => '', 'error' => $label . ' is not a valid image.'];
    }

    // Give the file a new random name so it never replaces another file
    $new_name = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $folder = __DIR__ . '/../../uploads/games/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $folder . $new_name)) {
        return ['path' => '', 'error' => $label . ' could not be saved. Check that the uploads folder is writable.'];
    }

    return ['path' => 'uploads/games/' . $new_name, 'error' => ''];
}

/*
 * PHP gives multiple uploaded files (<input type="file" multiple>) in a strange shape.
 * This turns them into a normal list: [ [name, type, tmp_name, error, size], ... ]
 */
function list_uploaded_files($files)
{
    $list = [];

    if (!isset($files['name']) || !is_array($files['name'])) {
        return $list;
    }

    foreach ($files['name'] as $i => $name) {
        $list[] = [
            'name'     => $name,
            'type'     => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i],
        ];
    }

    return $list;
}

/*
 * Deletes a file that was uploaded from the admin panel.
 * Files outside the uploads folder (the original game assets) are never deleted.
 */
function delete_uploaded_file($path)
{
    if (!$path || strpos($path, 'uploads/') !== 0) {
        return;
    }

    $full_path = __DIR__ . '/../../' . $path;
    if (is_file($full_path)) {
        unlink($full_path);
    }
}


/* ---------------------------------------------------------------
 * Counts used on the dashboard and in the sidebar
 * ------------------------------------------------------------- */

function count_rows($sql)
{
    $result = run_query($sql);
    $row = mysqli_fetch_assoc($result);
    return (int) $row['total'];
}

function count_unread_messages()
{
    return count_rows('SELECT COUNT(*) AS total FROM messages WHERE is_read = 0');
}

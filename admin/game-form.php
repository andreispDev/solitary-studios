<?php
/*
 * Admin: add a new game, or edit an existing one.
 *   game-form.php        -> add a new game
 *   game-form.php?id=3   -> edit the game with id 3
 * The form sends itself back to this same page.
 */

require_once 'includes/admin-functions.php';
require_login();


/* ---------------------------------------------------------------
 * 1. Load the game (when editing)
 * ------------------------------------------------------------- */

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$game = null;

if ($id > 0) {
    $game = get_game_by_id($id);

    if (!$game) {
        set_flash('That game does not exist.', 'error');
        header('Location: games.php');
        exit;
    }
}

$is_editing = ($game !== null);

// Values shown in the form fields
$form = [
    'title'        => $is_editing ? $game['title'] : '',
    'slug'         => $is_editing ? $game['slug'] : '',
    'tagline'      => $is_editing ? $game['tagline'] : '',
    'description'  => $is_editing ? $game['description'] : '',
    'download_url' => $is_editing ? $game['download_url'] : '',
    'is_featured'  => $is_editing ? (int) $game['is_featured'] : 0,
    'sort_order'   => $is_editing ? (int) $game['sort_order'] : 0,
];

$errors = [];


/* ---------------------------------------------------------------
 * 2. The form was sent: check it and save
 * ------------------------------------------------------------- */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Read what the admin typed
    $form['title']        = trim($_POST['title'] ?? '');
    $form['slug']         = make_slug($_POST['slug'] ?? '');
    $form['tagline']      = trim($_POST['tagline'] ?? '');
    $form['description']  = trim($_POST['description'] ?? '');
    $form['download_url'] = trim($_POST['download_url'] ?? '');
    $form['is_featured']  = isset($_POST['is_featured']) ? 1 : 0;
    $form['sort_order']   = (int) ($_POST['sort_order'] ?? 0);

    // No slug typed? Make one from the title.
    if ($form['slug'] === '') {
        $form['slug'] = make_slug($form['title']);
    }

    // --- Check the values ---
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
        // PHP throws away the whole form when the files are bigger than post_max_size
        $errors[] = 'The files you chose are too big. Increase post_max_size and upload_max_filesize in php.ini or use smaller files.';
    } elseif (!csrf_is_valid()) {
        $errors[] = 'Your session expired. Please send the form again.';
    }

    if ($form['title'] === '') {
        $errors[] = 'Please enter a title.';
    }

    if ($form['download_url'] !== '' && !filter_var($form['download_url'], FILTER_VALIDATE_URL)) {
        $errors[] = 'The download link must be a full web address, for example https://solitarystudios.itch.io/goodnight';
    }

    // The slug must be unique, because it is used in the url
    $result = run_query('SELECT id FROM games WHERE slug = ? AND id != ?', 'si', [$form['slug'], $id]);
    if (mysqli_num_rows($result) > 0) {
        $errors[] = 'Another game already uses the url name "' . $form['slug'] . '". Please choose another one.';
    }

    $has_cover = $is_editing && $game['cover_image'];
    $cover_chosen = isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] !== UPLOAD_ERR_NO_FILE;
    if (!$has_cover && !$cover_chosen) {
        $errors[] = 'Please choose a cover image.';
    }

    // --- Upload the files (only when everything above is fine) ---
    $cover_path   = $is_editing ? $game['cover_image'] : null;
    $hero_path    = $is_editing ? $game['hero_image'] : null;
    $trailer_path = $is_editing ? $game['trailer_video'] : null;
    $new_screenshots = [];

    if (count($errors) === 0) {
        $cover = upload_file($_FILES['cover_image'] ?? [], $image_extensions, 'Cover image');
        $hero = upload_file($_FILES['hero_image'] ?? [], $image_extensions, 'Background image');
        $trailer = upload_file($_FILES['trailer_video'] ?? [], $video_extensions, 'Trailer video');

        foreach ([$cover, $hero, $trailer] as $upload) {
            if ($upload['error']) {
                $errors[] = $upload['error'];
            }
        }

        foreach (list_uploaded_files($_FILES['screenshots'] ?? []) as $file) {
            $upload = upload_file($file, $image_extensions, 'Screenshot "' . $file['name'] . '"');
            if ($upload['error']) {
                $errors[] = $upload['error'];
            } elseif ($upload['path']) {
                $new_screenshots[] = $upload['path'];
            }
        }

        // A new file replaces the old one
        if ($cover['path']) {
            delete_uploaded_file($cover_path);
            $cover_path = $cover['path'];
        }
        if ($hero['path']) {
            delete_uploaded_file($hero_path);
            $hero_path = $hero['path'];
        }
        if ($trailer['path']) {
            delete_uploaded_file($trailer_path);
            $trailer_path = $trailer['path'];
        }

        // "Remove trailer" checkbox
        if (isset($_POST['remove_trailer']) && !$trailer['path']) {
            delete_uploaded_file($trailer_path);
            $trailer_path = null;
        }
    }

    // --- Save to the database ---
    if (count($errors) === 0) {

        if ($is_editing) {
            run_query(
                'UPDATE games SET title = ?, slug = ?, tagline = ?, description = ?, cover_image = ?, hero_image = ?,
                 trailer_video = ?, download_url = ?, is_featured = ?, sort_order = ? WHERE id = ?',
                'ssssssssiii',
                [$form['title'], $form['slug'], $form['tagline'], $form['description'], $cover_path, $hero_path,
                 $trailer_path, $form['download_url'], $form['is_featured'], $form['sort_order'], $id]
            );
            $game_id = $id;
        } else {
            run_query(
                'INSERT INTO games (title, slug, tagline, description, cover_image, hero_image, trailer_video, download_url, is_featured, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                'ssssssssii',
                [$form['title'], $form['slug'], $form['tagline'], $form['description'], $cover_path, $hero_path,
                 $trailer_path, $form['download_url'], $form['is_featured'], $form['sort_order']]
            );
            $game_id = mysqli_insert_id($conn);
        }

        // New screenshots go after the existing ones
        $result = run_query('SELECT COALESCE(MAX(sort_order), 0) AS last FROM game_screenshots WHERE game_id = ?', 'i', [$game_id]);
        $order = (int) mysqli_fetch_assoc($result)['last'];

        foreach ($new_screenshots as $path) {
            $order++;
            run_query('INSERT INTO game_screenshots (game_id, image_path, sort_order) VALUES (?, ?, ?)', 'isi', [$game_id, $path, $order]);
        }

        set_flash($is_editing ? 'Game updated.' : 'Game added.');
        header('Location: game-form.php?id=' . $game_id);
        exit;
    }
}


/* ---------------------------------------------------------------
 * 3. Show the page
 * ------------------------------------------------------------- */

$screenshots = $is_editing ? get_game_screenshots($id) : [];

$page_title = $is_editing ? 'Edit game' : 'Add game';
$active_menu = 'games';

include 'includes/admin-header.php';
?>

<a href="games.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to games</a>

<?php if (count($errors) > 0): ?>
    <div class="alert alert--error">
        <strong>Please fix the following:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-layout">
    <?= csrf_field() ?>

    <!-- ===== Left column: text ===== -->
    <div class="panel">
        <h2 class="panel-title">Game details</h2>

        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= e($form['title']) ?>" required>
        </div>

        <div class="field">
            <label for="slug">URL name <span class="hint">(letters, numbers and dashes, used in the link)</span></label>
            <div class="input-prefix">
                <span>game.php?slug=</span>
                <input type="text" id="slug" name="slug" value="<?= e($form['slug']) ?>" data-edited="<?= $is_editing ? '1' : '0' ?>">
            </div>
        </div>

        <div class="field">
            <label for="tagline">Tagline <span class="hint">(one short sentence shown on cards)</span></label>
            <input type="text" id="tagline" name="tagline" value="<?= e($form['tagline']) ?>" maxlength="255">
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="8"><?= e($form['description']) ?></textarea>
        </div>

        <div class="field">
            <label for="download_url">Download link <span class="hint">(itch.io page)</span></label>
            <input type="url" id="download_url" name="download_url" value="<?= e($form['download_url']) ?>" placeholder="https://solitarystudios.itch.io/...">
        </div>

        <div class="field-row">
            <div class="field">
                <label for="sort_order">Order <span class="hint">(lower shows first)</span></label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e($form['sort_order']) ?>">
            </div>
            <div class="field">
                <label>&nbsp;</label>
                <label class="checkbox">
                    <input type="checkbox" name="is_featured" value="1" <?= $form['is_featured'] ? 'checked' : '' ?>>
                    Show on the home page
                </label>
            </div>
        </div>
    </div>

    <!-- ===== Right column: media ===== -->
    <div class="panel">
        <h2 class="panel-title">Images and video</h2>

        <div class="field">
            <label for="cover_image">Cover image <span class="hint">(best size 630 &times; 500)</span></label>
            <?php if ($is_editing && $game['cover_image']): ?>
                <img src="../<?= e($game['cover_image']) ?>" alt="" class="preview js-preview" id="cover-preview">
            <?php else: ?>
                <img src="" alt="" class="preview js-preview is-hidden" id="cover-preview">
            <?php endif; ?>
            <input type="file" id="cover_image" name="cover_image" accept="image/*" data-preview="#cover-preview">
        </div>

        <div class="field">
            <label for="hero_image">Background image <span class="hint">(wide picture for the top of the game page)</span></label>
            <?php if ($is_editing && $game['hero_image']): ?>
                <img src="../<?= e($game['hero_image']) ?>" alt="" class="preview js-preview" id="hero-preview">
            <?php else: ?>
                <img src="" alt="" class="preview js-preview is-hidden" id="hero-preview">
            <?php endif; ?>
            <input type="file" id="hero_image" name="hero_image" accept="image/*" data-preview="#hero-preview">
        </div>

        <div class="field">
            <label for="trailer_video">Trailer video <span class="hint">(mp4 or webm)</span></label>
            <?php if ($is_editing && $game['trailer_video']): ?>
                <video src="../<?= e($game['trailer_video']) ?>" controls preload="metadata" class="preview"></video>
                <label class="checkbox">
                    <input type="checkbox" name="remove_trailer" value="1"> Remove this trailer
                </label>
            <?php endif; ?>
            <input type="file" id="trailer_video" name="trailer_video" accept="video/mp4,video/webm">
        </div>
    </div>

    <!-- ===== Screenshots ===== -->
    <div class="panel form-layout-full">
        <h2 class="panel-title">Screenshots</h2>

        <?php if (count($screenshots) > 0): ?>
            <div class="screenshot-list">
                <?php foreach ($screenshots as $screenshot): ?>
                    <div class="screenshot-item" id="screenshot-<?= $screenshot['id'] ?>">
                        <img src="../<?= e($screenshot['image_path']) ?>" alt="">
                        <button type="button" class="screenshot-delete js-delete-screenshot" data-id="<?= $screenshot['id'] ?>" title="Delete screenshot">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="muted">No screenshots yet.</p>
        <?php endif; ?>

        <div class="field">
            <label for="screenshots">Add screenshots <span class="hint">(you can choose several files at once)</span></label>
            <input type="file" id="screenshots" name="screenshots[]" accept="image/*" multiple>
        </div>
    </div>

    <div class="form-actions form-layout-full">
        <a href="games.php" class="btn btn--light">Cancel</a>
        <button type="submit" class="btn btn--primary"><?= $is_editing ? 'Save changes' : 'Add game' ?></button>
    </div>
</form>

<?php include 'includes/admin-footer.php'; ?>

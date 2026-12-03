<?php
/*
 * Admin: change your password
 */

require_once 'includes/admin-functions.php';
require_login();

$page_title = 'Account';
$active_menu = 'account';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $result = run_query('SELECT * FROM admins WHERE id = ?', 'i', [$_SESSION['admin_id']]);
    $admin = mysqli_fetch_assoc($result);

    if (!csrf_is_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    if (!$admin || !password_verify($current_password, $admin['password_hash'])) {
        $errors[] = 'Your current password is wrong.';
    }
    if (strlen($new_password) < 8) {
        $errors[] = 'The new password must be at least 8 characters.';
    }
    if ($new_password !== $confirm_password) {
        $errors[] = 'The two new passwords do not match.';
    }

    if (count($errors) === 0) {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        run_query('UPDATE admins SET password_hash = ? WHERE id = ?', 'si', [$password_hash, $admin['id']]);

        set_flash('Your password has been changed.');
        header('Location: account.php');
        exit;
    }
}

include 'includes/admin-header.php';
?>

<div class="panel panel--narrow">
    <h2 class="panel-title">Change password</h2>
    <p class="muted">Logged in as <strong><?= e($_SESSION['admin_username']) ?></strong>.</p>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert--error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form method="post">
        <?= csrf_field() ?>

        <div class="field">
            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" required>
        </div>

        <div class="field">
            <label for="new_password">New password <span class="hint">(at least 8 characters)</span></label>
            <input type="password" id="new_password" name="new_password" required>
        </div>

        <div class="field">
            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn btn--primary">Change password</button>
    </form>
</div>

<?php include 'includes/admin-footer.php'; ?>

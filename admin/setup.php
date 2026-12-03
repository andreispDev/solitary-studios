<?php
/*
 * First time setup: create the first admin account.
 * This page only works while there are no admin accounts yet.
 */

require_once 'includes/admin-functions.php';

if (admin_exists()) {
    header('Location: login.php');
    exit;
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!csrf_is_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    if (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    if (count($errors) === 0) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        run_query('INSERT INTO admins (username, password_hash) VALUES (?, ?)', 'ss', [$username, $password_hash]);

        // Log the new admin in straight away
        session_regenerate_id(true);
        $_SESSION['admin_id'] = mysqli_insert_id($conn);
        $_SESSION['admin_username'] = $username;

        set_flash('Welcome! Your admin account has been created.');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup | Solitary Studios Admin</title>
    <link rel="icon" type="image/png" href="../assets/images/brand/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="auth-page">

<form method="post" class="auth-card">
    <img src="../assets/images/brand/favicon.png" alt="" class="auth-logo">
    <h1 class="auth-title">Create admin account</h1>
    <p class="auth-text">This is the first visit to the admin panel. Choose a username and password for the main admin.</p>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert--error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <?= csrf_field() ?>

    <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
    </div>

    <div class="field">
        <label for="password">Password <span class="hint">(at least 8 characters)</span></label>
        <input type="password" id="password" name="password" required>
    </div>

    <div class="field">
        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>

    <button type="submit" class="btn btn--primary btn--full">Create account</button>
</form>

</body>
</html>

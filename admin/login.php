<?php
/*
 * Admin login page
 */

require_once 'includes/admin-functions.php';

// Already logged in? Go to the dashboard.
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

// No admin account yet? Create the first one.
if (!admin_exists()) {
    header('Location: setup.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_is_valid()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $result = run_query('SELECT * FROM admins WHERE username = ?', 's', [$username]);
        $admin = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Correct: start a fresh session for this admin
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header('Location: index.php');
            exit;
        }

        $error = 'Wrong username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | Solitary Studios Admin</title>
    <link rel="icon" type="image/png" href="../assets/images/brand/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="auth-page">

<form method="post" class="auth-card">
    <img src="../assets/images/brand/favicon.png" alt="" class="auth-logo">
    <h1 class="auth-title">Admin login</h1>
    <p class="auth-text">Log in to manage the Solitary Studios website.</p>

    <?php if ($error): ?>
        <div class="alert alert--error"><?= e($error) ?></div>
    <?php endif; ?>

    <?= csrf_field() ?>

    <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
    </div>

    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn--primary btn--full">Log in</button>

    <a href="../index.php" class="auth-back">&larr; Back to website</a>
</form>

</body>
</html>

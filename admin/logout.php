<?php
/*
 * Log out: clear the session and go back to the login page.
 */

session_start();

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;

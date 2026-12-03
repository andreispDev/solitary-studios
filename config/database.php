<?php
/*
 * Database connection
 * Change these values to match your own MySQL setup.
 * The defaults below work with a fresh XAMPP install.
 */

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'solitary_studios';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die('Could not connect to the database. Did you import database/solitary_studios.sql? Error: ' . mysqli_connect_error());
}

// Use UTF-8 so names and special characters are saved correctly
mysqli_set_charset($conn, 'utf8mb4');

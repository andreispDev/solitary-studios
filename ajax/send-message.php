<?php
/*
 * Saves a message from the contact form.
 * Called with AJAX from assets/js/contact.js
 * Always answers with JSON: { "success": true/false, "message": "..." }
 */

require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Invalid request.');
}

// Spam bots fill in the hidden "website" field. Pretend it worked.
if (!empty($_POST['website'])) {
    send_json(true, 'Thank you! Your message has been sent.');
}

// Read and clean the form values
$full_name = trim($_POST['full_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$mobile    = trim($_POST['mobile'] ?? '');
$message   = trim($_POST['message'] ?? '');

// Validate
if ($full_name === '' || $email === '' || $message === '') {
    send_json(false, 'Please fill in your name, email and message.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json(false, 'Please enter a valid email address.');
}

if (strlen($full_name) > 100 || strlen($mobile) > 30 || strlen($message) > 5000) {
    send_json(false, 'One of the fields is too long.');
}

// Save to the database
run_query(
    'INSERT INTO messages (full_name, email, mobile, message) VALUES (?, ?, ?, ?)',
    'ssss',
    [$full_name, $email, $mobile, $message]
);

send_json(true, 'Thank you! Your message has been sent. We will get back to you soon.');

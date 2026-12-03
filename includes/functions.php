<?php
/*
 * Helper functions used by the public website and the admin panel.
 */

require_once __DIR__ . '/../config/database.php';


/* ---------------------------------------------------------------
 * Small helpers
 * ------------------------------------------------------------- */

// Escape text before printing it in HTML (protects against XSS)
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Turn "Nyctophobia: Devil Unleashed" into "nyctophobia-devil-unleashed"
function make_slug($text)
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

// Print a description with line breaks kept
function format_text($text)
{
    return nl2br(e($text));
}

// Send a JSON answer back to an AJAX request and stop the script
function send_json($success, $message, $extra = [])
{
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}


/* ---------------------------------------------------------------
 * Database helper
 * Runs a prepared statement and returns the result.
 *   $types  = one letter per value: s = string, i = number
 *   $values = the values that replace the ? marks in $sql
 * ------------------------------------------------------------- */
function run_query($sql, $types = '', $values = [])
{
    global $conn;

    $statement = mysqli_prepare($conn, $sql);

    if ($types !== '') {
        mysqli_stmt_bind_param($statement, $types, ...$values);
    }

    mysqli_stmt_execute($statement);

    return mysqli_stmt_get_result($statement);
}


/* ---------------------------------------------------------------
 * Games
 * ------------------------------------------------------------- */

function get_all_games()
{
    $result = run_query('SELECT * FROM games ORDER BY sort_order ASC, title ASC');
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function get_featured_games()
{
    $result = run_query('SELECT * FROM games WHERE is_featured = 1 ORDER BY sort_order ASC, title ASC');
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function get_game_by_slug($slug)
{
    $result = run_query('SELECT * FROM games WHERE slug = ?', 's', [$slug]);
    return mysqli_fetch_assoc($result);
}

function get_game_by_id($id)
{
    $result = run_query('SELECT * FROM games WHERE id = ?', 'i', [$id]);
    return mysqli_fetch_assoc($result);
}

function get_game_screenshots($game_id)
{
    $result = run_query('SELECT * FROM game_screenshots WHERE game_id = ? ORDER BY sort_order ASC, id ASC', 'i', [$game_id]);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Other games to show at the bottom of a game page
function get_other_games($current_id, $limit = 3)
{
    $result = run_query('SELECT * FROM games WHERE id != ? ORDER BY is_featured DESC, sort_order ASC LIMIT ?', 'ii', [$current_id, $limit]);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

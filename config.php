<?php
// config.php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'task4');

function db_connect(){
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) {
        die("DB connection failed: " . $mysqli->connect_error);
    }
    $mysqli->set_charset("utf8mb4");
    return $mysqli;
}

function is_post() { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

function base_url($path = '') {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'];

    // Normalize base path
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

    // Normalize requested path
    $path = ltrim($path, '/\\');

    // Build final URL
    return $scheme . '://' . $host . ($base ? $base : '') . ($path ? "/$path" : '');
}



?>

<?php
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: ' . base_url() . '/login.php');
    exit;
}

$mysqli = db_connect();
$stmt = $mysqli->prepare("SELECT id, status FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    if ($row['status'] === 'blocked') {
        // logout and redirect to login
        session_unset();
        session_destroy();
        header('Location: ' . base_url() . '/login.php');
        exit;
    }
} else {
    // user not found (deleted) - destroy session and redirect to login
    session_unset();
    session_destroy();
    header('Location: ' . base_url() . '/login.php');
    exit;
}
$stmt->close();
$mysqli->close();

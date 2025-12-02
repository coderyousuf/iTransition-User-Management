<?php
require_once 'auth_check.php';
require_once 'config.php';

if (!is_post()) {
    header('Location: ' . rtrim(base_url(), '/') . '/admin.php');
    exit;
}

$action = $_POST['action'] ?? '';
$ids = $_POST['ids'] ?? [];

$mysqli = db_connect();
$affected_current_user = false;

if ($action === 'delete_unverified') {
    $stmt = $mysqli->prepare("DELETE FROM users WHERE status = 'unverified'");
    $stmt->execute();
    $stmt->close();
    header('Location: ' . rtrim(base_url(), '/') . '/admin.php');
    exit;
}

if (!is_array($ids) || count($ids) === 0) {
    header('Location: ' . rtrim(base_url(), '/') . '/admin.php');
    exit;
}

// sanitize IDs
$ids = array_map('intval', $ids);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

if ($action === 'block') {
    $sql = "UPDATE users SET status = 'blocked' WHERE id IN ($placeholders)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    $stmt->close();
    if (in_array($_SESSION['user_id'], $ids)) $affected_current_user = true;
}
elseif ($action === 'unblock') {
    $sql = "UPDATE users SET status = 'active' WHERE id IN ($placeholders)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    $stmt->close();
}
elseif ($action === 'delete') {
    // delete physically
    $sql = "DELETE FROM users WHERE id IN ($placeholders)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    $stmt->close();
    if (in_array($_SESSION['user_id'], $ids)) $affected_current_user = true;
}

$mysqli->close();

if ($affected_current_user) {
    // if current user blocked/deleted, logout and redirect to login page
    session_unset();
    session_destroy();
    header('Location: ' . rtrim(base_url(), '/') . '/login.php');
    exit;
}

header('Location: ' . rtrim(base_url(), '/') . '/admin.php');
exit;

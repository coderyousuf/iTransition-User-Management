<?php
require_once 'config.php';
$token = $_GET['token'] ?? '';
$message = '';

if ($token) {
    $mysqli = db_connect();
    $stmt = $mysqli->prepare("SELECT id, status FROM users WHERE confirm_token = ? LIMIT 1");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if ($row['status'] === 'blocked') {
            $message = "Your account is blocked; status remains blocked.";
        } else {
            $stmt2 = $mysqli->prepare("UPDATE users SET status = 'active', confirm_token = NULL WHERE id = ?");
            $stmt2->bind_param('i', $row['id']);
            $stmt2->execute();
            $message = "E-mail confirmed — account activated. You can login now.";
            $stmt2->close();
        }
    } else {
        $message = "Invalid or expired token.";
    }
    $stmt->close();
    $mysqli->close();
} else {
    $message = "No token provided.";
}

require_once 'header.php';
?>
<div class="row">
  <div class="col-md-8">
    <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <p><a href="<?= base_url() ?>/login.php" class="btn btn-primary">Go to Login</a></p>
  </div>
</div>
<?php require_once 'footer.php'; ?>

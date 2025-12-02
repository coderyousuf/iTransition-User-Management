<?php
require_once 'config.php';


$errors = [];
if (is_post()) {
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "E-mail and password required";
    } else {
        $mysqli = db_connect();
        $stmt = $mysqli->prepare("SELECT id, password, status FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if ($row['status'] === 'blocked') {
                $errors[] = "Account blocked. Contact admin.";
            } else {
                if (password_verify($password, $row['password'])) {
                    // login
                    $_SESSION['user_id'] = $row['id'];
                    // update last_login
                    $stmt2 = $mysqli->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                    $stmt2->bind_param('i', $row['id']);
                    $stmt2->execute();
                    $stmt2->close();
                    header('Location: ' . base_url() . '/admin.php');
                    exit;
                } else {
                    $errors[] = "Invalid credentials";
                }
            }
        } else {
            $errors[] = "Invalid credentials";
        }
        $stmt->close();
        $mysqli->close();
    }
}

require_once 'header.php';
?>
<div class="row">
  <div class="col-md-6">
    <h3>Login</h3>
    <?php if ($errors): ?>
      <div class="alert alert-danger"><?php foreach ($errors as $e) echo "<div>" . htmlspecialchars($e) . "</div>"; ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control">
      </div>
      <button class="btn btn-primary">Sign In</button>
    </form>
  </div>
</div>
<?php require_once 'footer.php'; ?>

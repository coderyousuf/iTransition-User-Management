<?php
require_once 'config.php';

$errors = [];
$success = '';

if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '') $errors[] = "Name required";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid e-mail required";
    if ($password === '') $errors[] = "Password must not be empty";

    if (!$errors) {
        $mysqli = db_connect();
        $email = mb_strtolower($email); // store lowercase
        // generate confirmation token
        $token = bin2hex(random_bytes(16));
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert and handle unique index errors
        $stmt = $mysqli->prepare("INSERT INTO users (name, email, password, confirm_token, status) VALUES (?, ?, ?, ?, 'unverified')");
        if (!$stmt) { $errors[] = "Prepare failed: " . $mysqli->error; }
        else {
            $stmt->bind_param('ssss', $name, $email, $hash, $token);
            
            try {
              $stmt = $mysqli->prepare("INSERT INTO users (name, email, password, confirm_token, status) VALUES (?, ?, ?, ?, 'unverified')");
              if (!$stmt) {
                  throw new Exception("Prepare failed: " . $mysqli->error);
              }

              $stmt->bind_param('ssss', $name, $email, $hash, $token);
              $stmt->execute(); // exceptions will be caught if duplicate email or other error
              $stmt->close();

              // Build confirmation link
              $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
              $host = $_SERVER['HTTP_HOST'];
              $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
              $confirmUrl = "{$scheme}://{$host}{$base}/confirm.php?token={$token}";

              // Success message
              $success = "Registered. Check email and click confirmation link (for testing, link shown below).";
              $show_confirm_link = $confirmUrl;

          } catch (mysqli_sql_exception $e) {
    // Handle duplicate email (unique index) and other DB errors
            if ($e->getCode() === 1062) {
                $errors[] = "E-mail already registered.";
            } else {
                $errors[] = "Insert failed: " . $e->getMessage();
            }
}

        }
        $mysqli->close();
    }
}

require_once 'header.php';
?>
<div class="row">
  <div class="col-md-6">
    <h3>Register</h3>
    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $e) echo "<div>" . htmlspecialchars($e) . "</div>"; ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php if (!empty($show_confirm_link)): ?>
        <div class="mb-3">
          <strong>Test confirm link:</strong><br>
          <a href="<?= htmlspecialchars($show_confirm_link) ?>"><?= htmlspecialchars($show_confirm_link) ?></a>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control">
        <div class="form-text">Any non-empty password allowed for this task.</div>
      </div>
      <button class="btn btn-primary">Register</button>
    </form>
  </div>
</div>

<?php require_once 'footer.php'; ?>

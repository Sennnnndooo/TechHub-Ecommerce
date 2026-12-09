<?php
include 'config.php';

$token = $_GET['token'] ?? '';
$error = "";
$message = "";

$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token=?");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("Invalid or expired token.");
}

if ($_POST) {
    $new     = $_POST['new'];
    $confirm = $_POST['confirm'];

    if ($new != $confirm) {
        $error = "<div class='alert alert-danger'>Passwords do not match.</div>";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password=?, reset_token=NULL WHERE id=?");
        $update->execute([$hash, $user['id']]);
        $message = "<div class='alert alert-success'>Password reset successful! <a href='login.php'>Login now</a></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card-oc p-5">
          <div class="text-center mb-4">
            <h2 class="fw-bold">Reset Password</h2>
          </div>

          <?= $error ?>
          <?= $message ?>

          <?php if (!$message): ?>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="new" class="form-control" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
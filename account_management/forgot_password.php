<?php
include 'config.php';
$message = "";

if ($_POST) {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = md5(rand());
        $update = $pdo->prepare("UPDATE users SET reset_token=? WHERE id=?");
        $update->execute([$token, $user['id']]);
        $message = "<div class='alert alert-success'>Reset link: <a href='reset_password.php?token=$token'>Click here to reset password</a></div>";
    } else {
        $message = "<div class='alert alert-danger'>Email not found.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card-oc p-5">
          <div class="text-center mb-4">
            <h2 class="fw-bold">Forgot Password</h2>
            <p class="text-muted">Enter your email to reset your password</p>
          </div>

          <?= $message ?>

          <form method="POST">
            <div class="mb-4">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Send Reset Link</button>
          </form>

          <div class="text-center mt-4">
            <a href="login.php" class="text-decoration-none">Back to Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
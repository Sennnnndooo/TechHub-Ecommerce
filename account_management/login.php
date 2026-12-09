<?php
include 'config.php';
$error = "";

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role'] = $user['role'] ?? 'customer';

        if ($_SESSION['role'] === 'admin') {
            header("Location: ../admin_dashboard/index.php");
        } else {
            header("Location: ../public_catalog/index.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
  
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card-oc p-5">
          <div class="text-center mb-4">
            <h2 class="fw-bold">TechHub</h2>
            <p class="text-muted">Sign in to your account</p>
          </div>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Username or Email</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
          </form>

          <div class="text-center mt-4">
            <a href="register.php" class="text-decoration-none">Create Account</a> 
            <span class="text-muted mx-2">|</span> 
            <a href="forgot_password.php" class="text-decoration-none">Forgot Password</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
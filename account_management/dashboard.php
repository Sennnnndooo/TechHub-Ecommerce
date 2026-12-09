<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Account | TechHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
  <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="../public_catalog/index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
      <div>
        <span class="me-3 text-light">Hello, <?= htmlspecialchars($_SESSION['fullname']) ?>!</span>
        <a href="../public_catalog/index.php" class="btn btn-outline-light btn-sm me-2">View Store</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <div class="container pb-5">
    <h2 class="mb-4 fw-bold">My Account</h2>
    
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="card-oc p-4 text-center h-100">
          <i class="bi bi-box-seam display-4 text-primary mb-3"></i>
          <h5>My Orders</h5>
          <p class="text-muted small">Track and view your recent orders</p>
          <a href="../order_management/orders.php" class="btn btn-outline-primary w-100 mt-auto">View Orders</a>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-3">
        <div class="card-oc p-4 text-center h-100">
          <i class="bi bi-heart display-4 text-danger mb-3"></i>
          <h5>Wishlist</h5>
          <p class="text-muted small">Products you have saved for later</p>
          <a href="../wishlist_reviews/wishlist.php" class="btn btn-outline-danger w-100 mt-auto">View Wishlist</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card-oc p-4 text-center h-100">
          <i class="bi bi-person display-4 text-success mb-3"></i>
          <h5>Edit Profile</h5>
          <p class="text-muted small">Update your personal information</p>
          <a href="profile.php" class="btn btn-outline-success w-100 mt-auto">Edit Profile</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card-oc p-4 text-center h-100">
          <i class="bi bi-lock display-4 text-warning mb-3"></i>
          <h5>Security</h5>
          <p class="text-muted small">Change your account password</p>
          <a href="change_password.php" class="btn btn-outline-warning w-100 mt-auto">Change Password</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
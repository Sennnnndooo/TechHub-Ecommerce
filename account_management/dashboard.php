<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<body>
<h2>Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>

<a href="profile.php">Edit Profile</a> |
<a href="change_password.php">Change Password</a> |
<a href="logout.php">Logout</a>
</body>
</html>
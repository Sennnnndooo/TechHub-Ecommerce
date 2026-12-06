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
        $error = "Passwords do not match.";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password=?, reset_token=NULL WHERE id=?");
        $update->execute([$hash, $user['id']]);
        $message = "Password reset! <a href='login.php'>Login now</a>";
    }
}
?>


<!DOCTYPE html>
<html>
<body>
<h2>Reset Password</h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if ($message) echo "<p style='color:green'>$message</p>"; ?>

<?php if (!$message): ?>
<form method="POST">
    New Password: <input type="password" name="new"><br><br>
    Confirm Password: <input type="password" name="confirm"><br><br>
    <button type="submit">Reset</button>
</form>
<?php endif; ?>
</body>
</html>
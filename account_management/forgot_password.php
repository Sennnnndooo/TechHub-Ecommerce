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
        $message = "Reset link: <a href='reset_password.php?token=$token'>Click here</a>";
    } else {
        $message = "Email not found.";
    }
}
?>


<!DOCTYPE html>
<html>
<body>
<h2>Forgot Password</h2>

<?php if ($message) echo "<p>$message</p>"; ?>

<form method="POST">
    Enter your email: <input type="email" name="email"><br><br>
    <button type="submit">Send Reset Link</button>
</form>

<p><a href="login.php">Back to Login</a></p>
</body>
</html>
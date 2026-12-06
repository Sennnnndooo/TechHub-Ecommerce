<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];
$error = "";
$message = "";

if ($_POST) {
    $current = $_POST['current'];
    $new     = $_POST['new'];
    $confirm = $_POST['confirm'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id=?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!password_verify($current, $user['password'])) {
        $error = "Current password is wrong.";
    } elseif ($new != $confirm) {
        $error = "New passwords do not match.";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
        $update->execute([$hash, $id]);
        $message = "Password changed!";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Change Password</h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if ($message) echo "<p style='color:green'>$message</p>"; ?>

<form method="POST">
    Current Password: <input type="password" name="current"><br><br>
    New Password: <input type="password" name="new"><br><br>
    Confirm New Password: <input type="password" name="confirm"><br><br>
    <button type="submit">Change Password</button>
</form>

<p><a href="dashboard.php">Back</a></p>
</body>
</html>
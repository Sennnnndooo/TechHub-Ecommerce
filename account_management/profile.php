<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$message = "";

if ($_POST) {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];

    $update = $pdo->prepare("UPDATE users SET fullname=?, email=? WHERE id=?");
    $update->execute([$fullname, $email, $id]);

    $_SESSION['fullname'] = $fullname;
    $message = "Profile updated!";
    $user['fullname'] = $fullname;
    $user['email']    = $email;
}
?>


<!DOCTYPE html>
<html>
<body>
<h2>Edit Profile</h2>

<?php if ($message) echo "<p style='color:green'>$message</p>"; ?>

<form method="POST">
    Full Name: <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>"><br><br>
    Username: <input type="text" value="<?php echo $user['username']; ?>" disabled><br><br>
    <button type="submit">Update</button>
</form>

<p><a href="dashboard.php">Back</a></p>
</body>
</html>
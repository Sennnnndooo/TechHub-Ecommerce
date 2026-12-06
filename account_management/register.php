<?php
include 'config.php';
$error = "";

if ($_POST) {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } elseif ($password != $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT * FROM users WHERE email=? OR username=?");
        $check->execute([$email, $username]);

        if ($check->rowCount() > 0) {
            $error = "Email or username already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?,?,?,?)");
            $insert->execute([$fullname, $email, $username, $hash]);
            header("Location: login.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html>
<body>
<h2>Register</h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    Full Name: <input type="text" name="fullname"><br><br>
    Email: <input type="email" name="email"><br><br>
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    Confirm Password: <input type="password" name="confirm"><br><br>
    <button type="submit">Register</button>
</form>

<p><a href="login.php">Already have an account? Login</a></p>
</body>
</html>
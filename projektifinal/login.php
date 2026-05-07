<?php
require 'db.php';
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        logActivity($pdo, $user['id'], "Logged in");
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - MusicHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-box">
        <h2>LOGIN</h2>
        <?php if($error) echo "<p style='color:#ff4d4d;'>$error</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Let's Play</button>
        </form>
        <div style="margin-top: 20px;">
            <a href="forgot_password.php" style="font-size: 14px; color: #b3b3b3;">Forgot Password?</a><br><br>
            <a href="register.php" style="color: #1DB954;">Create Account</a>
        </div>
    </div>
</body>
</html>
<?php
require 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Create a unique token
        $token = bin2hex(random_bytes(20));
        $stmt = $pdo->prepare("UPDATE users SET reset_token = ? WHERE email = ?");
        $stmt->execute([$token, $email]);

        // Simulated Email
        $resetLink = "reset_password.php?token=" . $token;
        $message = "Reset link sent! <br><br> <a href='$resetLink' style='color:#1DB954;'>[SIMULATED EMAIL: Click here to reset]</a>";
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-box">
        <h2>RESET PASSWORD</h2>
        <p style="color: #b3b3b3;">Enter your email to receive a reset link.</p>
        <?php if($message) echo "<div style='background:rgba(0,0,0,0.5); padding:10px; border-radius:10px;'>$message</div>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        <p><a href="login.php">Back to Login</a></p>
    </div>
</body>
</html>
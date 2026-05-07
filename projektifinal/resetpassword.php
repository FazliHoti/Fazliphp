<?php
require 'db.php';
$message = "";

if (!isset($_GET['token'])) {
    die("No token provided.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newToken = bin2hex(random_bytes(20)); // Invalidate old token
    $newPass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE reset_token = ?");
    if ($stmt->execute([$newPass, $_GET['token']])) {
        $message = "Password updated! <a href='login.php'>Login now</a>";
    } else {
        $message = "Invalid token.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-box">
        <h2>NEW PASSWORD</h2>
        <?php if($message) echo "<p>$message</p>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Enter New Password" required>
            <button type="submit" class="btn">Update Password</button>
        </form>
    </div>
</body>
</html>
<?php
require 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // Hardcoded to user

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$user, $email, $pass, $role])) {
            $message = "Account created! <a href='login.php' style='color:white;'>Login here</a>";
        }
    } catch (PDOException $e) {
        $message = "Username or Email already exists.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - MusicHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-box">
        <h2>REGISTER</h2>
        <?php if($message) echo "<p>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Create Account</button>
        </form>
        <p><a href="login.php">Back to Login</a></p>
    </div>
</body>
</html>
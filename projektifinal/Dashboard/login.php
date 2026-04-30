<?php
session_start();

include('Connect.php');

$errors = array();

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Validation and Sanitization
  $username = htmlspecialchars($username);
  $password = htmlspecialchars($password);

    if (empty($username) || empty($password)) {
        $errors[] = "Username and password are required.";
    } 

    if (count($errors) === 0) {
        $query = "SELECT * FROM users WHERE username = :username";
        $checkquery = $conn->prepare($query);
        $checkquery->bindParam(':username', $username);
        $checkquery->execute();
        //# $checkQuery->query();
        $result = $checkquery->fetch();
        if ($result && password_verify($password, $result['password'])) {
            // Successful login
            $_SESSION['username'] = $result['username'];
            echo "<script>alert('Login successful!');</script>";
            echo "<script>window.open('admin.php', '_self');</script>";
        } else {
            $errors[] = "Invalid username or password.";
        }
    
}
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Form</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
    <div class="header">
        <h2>Login</h2>
    </div>

    <form method="post">
        <?php  if (count($errors) > 0) { ?>
        <div class="error">
            <?php foreach ($errors as $error) { ?>
            <p><?php echo $error ?></p>
            <?php } ?>
        </div>
        <?php  } ?>
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username">
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password">
        </div>
        <div class="input-group">
            <button type="submit" class="btn" name="login">Login</button>
        </div>
        <p>
            Not yet a member? <a href="#">Sign up</a>
        </p>
    </form>
</body>

</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        .empty {
            color:red;
        }
    </style>
</head>
<body>
    <?php
        $empUsername = "";
        $empPassword = "";
        $empEmail = "";
    if($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];

        if(empty($username)) 
            {
            $empUsername = "Username is required";
        }
        if(empty($password)) 
            {
            $empPassword = "Password is required";
        }
        if(empty($email)) 
            {
            $empEmail = "Email is required";
        }
        if(!empty($username) and empty($password) and empty($email)) 
        {
            $empUsername = "Username is required";
            $empPassword = "Password is required";
            $empEmail = "Email is required";
        }
        else if($username !="" and $password !="" and $email !="") 
        {
            echo "<script>alert('Register Successfully!')</script>";
        }
    }
    ?>
    <p><span class="empty">* Required</span></p>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        Username: <input type="text" name="username">
        <span class="empty">* <?php echo $empUsername; ?></span>
        <br><br>
        Password: <input type="password" name="password">
        <span class="empty">* <?php echo $empPassword; ?></span>
        <br><br>
        Email: <input type="text" name="email">
        <span class="empty">* <?php echo $empEmail; ?></span>
        <br><br>
        <input type="submit" value="Register">
        <input type="reset" value="Cancel">
</body>
</html>
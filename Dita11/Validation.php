<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
            background-color: grey;
        }
    </style>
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
        $username = secure($_POST['username']);
        $password = secure($_POST['password']);
        $email = secure($_POST['email']);

        if(empty($username)) 
            {
            $empUsername = "Username is required";
        }
        else if(!preg_match("/^[a-zA-Z-' ]*$/",$username)) 
            {
            $empUsername = "Only letters and white space allowed";
        }
        if(empty($password)) 
            {
            $empPassword = "Password is required";
        }
        else if(strlen($password) < 8) 
            {
            $empPassword = "Password must be at least 8 characters long";
        }
        if(empty($email)) 
            {
            $empEmail = "Email is required";
        }
        else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) 
            {
            $empEmail = "Invalid email format";
        }
        else if($username !="" and $password !="" and $email !="" and !preg_match("/^[a-zA-Z-' ]*$/",$username)) 
        if(!empty($username) and empty($password) and empty($email)) 
        {
            $empUsername = "Username is required";
            $empPassword = "Password is required";
            $empEmail = "Email is required";
        }
        else if($username !="" and $password !="" and $email !="" and !preg_match("/^[a-zA-Z-' ]*$/",$username)) 
        {
            $empUsername = "Only letters and white space allowed";
        }
        else if($username !="" and $password !="" and $email !="")
        {
            echo "<script>alert('Register Successfully!')</script>";
        }
    }
        function secure($x): string {
    $x = htmlspecialchars($x); //Ky funksion mundeson qe karakteret speciale te i konverton ne karaktere te HTML
    $x = trim($x); //Ky funksion largon karakteret e panevojshme si (extra space, tab, newline etj), nga te dhenat hyrse te perdoruesit.
    $x = stripslashes($x); //Ky funksion largon karakterin "\" (backslash).
    return $x;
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
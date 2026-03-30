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
        include 'form.php';
        include 'navbar.php';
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
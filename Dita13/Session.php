<?php
    Session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session</title>
</head>
<body>
    <?php
        $_SESSION["Emri"] = "Fazli";
        $_SESSION["mbiemri"] = "Hoti";
        echo "Session set.";
        echo "<br>";
        print_r($_SESSION);
    ?>

    <?php
        if(!isset($_SESSION["Emri"])) {
            $_SESSION["count"] = 1;
        } 
        else {
            $_SESSION["count"]++;
        }
        echo . $_SESSION["count"];
    ?>

    <br>

    <?php
        // session_destroy();
    ?>

    <a href="Session1.php">Go to Session1.php</a>
</body>
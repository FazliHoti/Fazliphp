<?php
<link rel="stylesheet" href="style.css">
 
session_start();

$_SESSION = array();

session_destroy();

header("Location: login.php");
exit;
?>
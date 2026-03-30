<?php 
    $cookie_name = "user";
    $cookie_value = "John Doe";
    //setcookie(name, value, expire, path, domain, secure, httponly);
    setcookie(name: $cookie_name, value: $cookie_value, expires_or_options: time() +10,
     path: "/");
     
     if(!isset($_COOKIE[$cookie_name])) {
    echo "Cookie named '" . $cookie_name . "' is not set!";
} 
else {
    echo "Cookie '" . $cookie_name . "' is set!<br>";
    echo "Value is: " . $_COOKIE[$cookie_name];
}
?>


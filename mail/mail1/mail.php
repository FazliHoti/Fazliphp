<?php
    require 'phpold/PHPMailerAutoload.php';
    $mail = new PHPMailer;
    $mail ->isSMTP();
    
    $mail ->Host = 'smtp.gmail.com';
    $mail ->Port = 587;
    $mail ->SMTPAuth = true;
    $mail ->SMTPSecure = 'tls';
    
    $mail ->Username = 'fazahoti58@gmail.com';
    $mail ->Password ='pwid ftop nrer dptz';
    $mail ->setFrom('fazahoti58@gmail.com','ShkollaDigjitalePrizren');
    $mail ->addAddress('fazahoti58@gmail.com');
    $mail ->addReplyTo('fazahoti58@gmail.com');
    
    $mail ->isHTML(true);
    $mail ->Subject = 'PHP Mailer Subject';
    $mail ->Body = '<h1>Arianit Tershnjaku Dragash</h1>';
    
    if(!$mail->send()){
        echo "Messages Could not be send!";
        echo 'Error: '. $mail->ErrorInfo;
    }
    else{
        echo "Message has been send!";
}
?>

<?php
$to = "sabitha@intersmart.in";
$subject = "My subject";
$txt = "Hello world!";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <no-reply@intersmarthosting.in>' . "\r\n";

if(mail($to,$subject,$txt,$headers)){
    die('send');
}
?>
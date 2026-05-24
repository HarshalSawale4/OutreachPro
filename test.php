<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try{

    $mail->isSMTP();

    $mail->Host = 'smtp.gmail.com';

    $mail->SMTPAuth = true;

    $mail->Username = 'harshfreelancer4u@gmail.com';

    $mail->Password = 'zzzcdppjiqovbbjy';

    $mail->SMTPSecure = 'tls';

    $mail->Port = 587;

    // IMPORTANT
    $mail->setFrom(
        'harshfreelancer4u@gmail.com',
        'Harshal Sawale'
    );

    // SEND TO YOURSELF FIRST
    $mail->addAddress(
        'harshfreelancer4u@gmail.com'
    );

    $mail->isHTML(true);

    $mail->Subject = 'SMTP Testing';

    $mail->Body = '
    <h2>Hello</h2>
    <p>This is test email.</p>
    ';

    // REMOVE THIS IF resume.pdf NOT EXISTS
    // $mail->addAttachment("resume.pdf");

    $mail->SMTPDebug = 2;

    $mail->send();

    echo "MAIL SENT";

}catch(Exception $e){

    echo $mail->ErrorInfo;
}
?>
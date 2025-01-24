<?php
// require '../db.php';
$user = 'user';
$pass = 'pass';


$email ='email';
$subject ='subject';
$body ='body';
//$atch =$_POST['file'];

$cur_dir = getcwd();
  
// displaying current directory


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require './Exception.php';
require './PHPMailer.php';
require './SMTP.php';

// passing true in constructor enables exceptions in PHPMailer
$ecom_mail = new PHPMailer();
//$ecom_mail->SMTPDebug = true;
$ecom_mail->IsSMTP(); // enable SMTP
$ecom_mail->Mailer = "smtp";
$ecom_mail->SMTPAuth = true; // authentication enabled
$ecom_mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
$ecom_mail->Host = "host";
$ecom_mail->Port = 465; // or 587
$ecom_mail->IsHTML(true);
$ecom_mail->Username = $user;
$ecom_mail->Password = $pass;
$ecom_mail->SetFrom('from');
$ecom_mail->AddAddress($email);

    $ecom_mail->IsHTML(true);
    // if ($atch != ''){
        
    //     $ecom_mail->addAttachment($cur_dir.$atch);
        
    // }
    $ecom_mail->Subject = $subject;
    $ecom_mail->Body = $body;

    $ecom_mail->send();


?>


<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location:../index.php");
}
require_once('../../connection/db.php');

require '../libs/PHPMailer/src/Exception.php';
require '../libs/PHPMailer/src/PHPMailer.php';
require '../libs/PHPMailer/src/SMTP.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$userID = $_SESSION['userid'];
$updatedatetime = date('Y-m-d h:i:s');

$record = $_GET['record'];
$type = $_GET['type'];

if ($type == 1) {
    $value = 1;
} else if ($type == 2) {
    $value = 2;
}

$sql = "UPDATE `tbl_registration` SET `approve_status`='$value' WHERE `idtbl_registration`='$record'";
if ($conn->query($sql) == true) {
    
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'live.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 587;
        $mail->Username = 'api';
        $mail->Password = '28a7d9521ebdc3f03bb871c00b27b982';

        //Recipients
        $mail->setFrom('oo7455889@gmail.com', 'Mailer');
        $mail->addAddress('boyhawa44@gmail.com'); // Add recipient email

        //Content
        $mail->isHTML(true);
        $mail->Subject = 'Registration Status Update';
        $mail->Body = "Dear User,<br><br>Your registration status has been updated to:.<br><br>Thank you.";

        $mail->send();
        echo 'Email has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
    // header("Location:../registration_inquiry.php?action=$type");
} else {
    header("Location:../registration_inquiry.php?action=5");
}

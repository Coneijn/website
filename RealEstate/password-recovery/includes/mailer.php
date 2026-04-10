<?php
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

// Server settings
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';       // Your SMTP server
$mail->SMTPAuth = true;
$mail->Username = 'pokemapler@gmail.com';   // SMTP username
$mail->Password = 'qugf tuoi anyg gurp'; // SMTP password
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

// Sender info
$mail->setFrom('noreply@yourdomain.com', 'FlipeandoPapeles');
$mail->isHTML(true);
<?php
include 'db_connect.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $check = mysqli_query($conn, "SELECT id FROM vendors WHERE email = '$email'");

  if (mysqli_num_rows($check) > 0) {
    $token = bin2hex(random_bytes(30));
    mysqli_query($conn, "UPDATE vendors SET reset_token = '$token' WHERE email = '$email'");

    $link = "http://localhost/multi-vendor-e-commerce/vendor_reset_password.php?token=$token";

    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'moeendastgir@gmail.com';         // 🔁 change
    $mail->Password = 'dotf uikw ccve unga';      // 🔁 use App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
    $mail->Port       = 465; 

    $mail->setFrom('moeendastgir@gmail.com', 'MyShop');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Reset Your Vendor Password';
    $mail->Body = "Click the link below to reset your password:<br><a href='$link'>$link</a>";

    if ($mail->send()) {
      echo "<script>alert('Reset link sent to your email.'); window.location='vendor_login.php';</script>";
    } else {
      echo "<script>alert('Failed to send email.'); window.location='vendor_forgot_password.php';</script>";
    }
  } else {
    echo "<script>alert('Email not found.'); window.location='vendor_forgot_password.php';</script>";
  }
}

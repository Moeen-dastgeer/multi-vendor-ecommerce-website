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
  $check = mysqli_query($conn, "SELECT id FROM customers WHERE email = '$email'");

  if (mysqli_num_rows($check) > 0) {
    // Generate token
    $token = bin2hex(random_bytes(30));
    mysqli_query($conn, "UPDATE customers SET reset_token = '$token' WHERE email = '$email'");

    $link = "http://localhost/multi-vendor-e-commerce/reset_password.php?token=$token"; // change to your domain

    // Send email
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
    $mail->Subject = 'Reset Your Password';
    $mail->Body = "Click the link below to reset your password:<br><br><a href='$link'>$link</a>";

    if ($mail->send()) {
      echo "<script>alert('Reset link sent to your email.'); window.location='login.php';</script>";
    } else {
      echo "<script>alert('Email failed to send. Try again.'); window.location='forgot_password.php';</script>";
    }
  } else {
    echo "<script>alert('Email not found.'); window.location='forgot_password.php';</script>";
  }
}

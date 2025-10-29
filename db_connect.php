<?php
$host = "localhost";      // usually localhost
$user = "root";           // your DB username
$password = "";           // your DB password
$database = "ecommerce";  // your database name

$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

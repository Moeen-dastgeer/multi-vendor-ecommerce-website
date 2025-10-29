<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM vendors WHERE id = $id");
header("Location: admin_vendors.php");

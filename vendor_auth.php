<?php
session_start();
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit;
}

include 'db_connect.php';

$vendor_id = $_SESSION['vendor_id'];
$query = mysqli_query($conn, "SELECT status FROM vendors WHERE id = $vendor_id");

if (!$query || mysqli_num_rows($query) == 0) {
    session_destroy();
    header("Location: vendor_login.php");
    exit;
}

$vendor = mysqli_fetch_assoc($query);

if ($vendor['status'] != 'approved') {
    header("Location: vendor_pending.php");
    exit;
}

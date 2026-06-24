<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil user_id dari session
$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query_user);
$user_id = $user['id'];

// Cek apakah user sudah jadi member
$query_member = mysqli_query($conn, "SELECT * FROM members WHERE user_id='$user_id'");

if (mysqli_num_rows($query_member) > 0) {
    // Sudah member, redirect ke member dashboard
    header("Location: member_dashboard.php");
    exit;
} else {
    // Belum member, redirect ke member registration
    header("Location: member_register.php");
    exit;
}
?>
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil user_id
$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query_user);
$user_id = $user['id'];

// Ambil data dari form
$nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
$tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
$jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);

// Set tanggal expired (1 bulan dari sekarang)
$tanggal_expired = date('Y-m-d', strtotime('+1 month'));

// Insert data member
$query = "INSERT INTO members (user_id, nomor_telepon, alamat, tanggal_lahir, jenis_kelamin, membership_status, tanggal_expired) 
          VALUES ('$user_id', '$nomor_telepon', '$alamat', '$tanggal_lahir', '$jenis_kelamin', 'active', '$tanggal_expired')";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Selamat! Anda telah terdaftar sebagai member Iron House Gym. Membership berlaku hingga $tanggal_expired');
            window.location='member_dashboard.php';
          </script>";
} else {
    echo "<script>
            alert('Registrasi member gagal! Error: " . mysqli_error($conn) . "');
            window.location='member_register.php';
          </script>";
}
?>
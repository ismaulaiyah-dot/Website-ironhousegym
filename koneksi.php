<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "iron_house_gym";

$conn = mysqli_connect($host, $user, $pass, $db);
$koneksi = $conn; // tambahkan ini untuk kompatibilitas

// cek koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
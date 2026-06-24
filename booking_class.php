<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil member_id
$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query_user);
$user_id = $user['id'];

$query_member = mysqli_query($conn, "SELECT * FROM members WHERE user_id='$user_id'");
$member = mysqli_fetch_assoc($query_member);

if (!$member) {
    echo "<script>
            alert('Anda harus menjadi member terlebih dahulu!');
            window.location='member_register.php';
          </script>";
    exit;
}

$member_id = $member['id'];
$class_id = mysqli_real_escape_string($conn, $_POST['class_id']);

// Ambil info kelas
$query_class = mysqli_query($conn, "SELECT * FROM gym_classes WHERE id='$class_id'");
$class = mysqli_fetch_assoc($query_class);

if (!$class) {
    echo "<script>
            alert('Kelas tidak ditemukan!');
            window.location='member_dashboard.php';
          </script>";
    exit;
}

// Tentukan tanggal booking
$tanggal_booking = date('Y-m-d');

// Cek apakah sudah pernah booking kelas yang sama
$cek_duplikat = mysqli_query($conn, "
    SELECT * FROM class_bookings 
    WHERE member_id='$member_id' 
    AND class_id='$class_id' 
    AND tanggal_booking='$tanggal_booking'
    AND status IN ('pending', 'confirmed')
");

if (mysqli_num_rows($cek_duplikat) > 0) {
    echo "<script>
            alert('Anda sudah booking kelas ini untuk tanggal yang sama!');
            window.location='member_dashboard.php';
          </script>";
    exit;
}

// Insert booking dengan status pending
$query = "INSERT INTO class_bookings (member_id, class_id, tanggal_booking, status) 
          VALUES ('$member_id', '$class_id', '$tanggal_booking', 'pending')";

if (mysqli_query($conn, $query)) {
    $booking_id = mysqli_insert_id($conn);
    // Redirect ke halaman pembayaran
    header("Location: payment.php?booking_id=" . $booking_id);
    exit;
} else {
    echo "<script>
            alert('Booking gagal! Error: " . mysqli_error($conn) . "');
            window.location='member_dashboard.php';
          </script>";
}
?>
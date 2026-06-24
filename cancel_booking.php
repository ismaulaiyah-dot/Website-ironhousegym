<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);

// Update status booking menjadi cancelled
$query = "UPDATE class_bookings SET status='cancelled' WHERE id='$booking_id'";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Booking berhasil dibatalkan!');
            window.location='member_dashboard.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal membatalkan booking! Error: " . mysqli_error($conn) . "');
            window.location='member_dashboard.php';
          </script>";
}
?>
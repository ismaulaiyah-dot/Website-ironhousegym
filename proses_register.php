<?php
include "koneksi.php";

// Ambil data dari form
$nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];
$konfirmasi_password = $_POST['konfirmasi_password'];

// Validasi password
if ($password !== $konfirmasi_password) {
    echo "<script>
            alert('❌ Password dan konfirmasi password tidak cocok!');
            window.location='register.php';
          </script>";
    exit;
}

// Validasi panjang password minimal
if (strlen($password) < 6) {
    echo "<script>
            alert('❌ Password minimal 6 karakter!');
            window.location='register.php';
          </script>";
    exit;
}

// Cek apakah username sudah ada
$cek_username = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek_username) > 0) {
    echo "<script>
            alert('❌ Username sudah digunakan! Silakan pilih username lain.');
            window.location='register.php';
          </script>";
    exit;
}

// Cek apakah email sudah ada
$cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cek_email) > 0) {
    echo "<script>
            alert('❌ Email sudah terdaftar! Silakan gunakan email lain atau login.');
            window.location='register.php';
          </script>";
    exit;
}

// Hash password
$password_hash = md5($password);

// Insert data ke database - TAMBAHKAN role='member'
$query = "INSERT INTO users (nama, email, username, password, role, created_at) 
          VALUES ('$nama', '$email', '$username', '$password_hash', 'member', NOW())";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('✅ Registrasi berhasil! Silakan login dengan akun Anda.');
            window.location='login.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Registrasi gagal! Terjadi kesalahan: " . mysqli_error($conn) . "');
            window.location='register.php';
          </script>";
}
?>
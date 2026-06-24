<?php
session_start();
include "koneksi.php";

// Debug mode (comment out setelah testing)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        
        // Set session dengan data lengkap
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        
        // Redirect berdasarkan role
        if ($user['role'] == 'admin') {
            // ADMIN → langsung ke admin dashboard
            header("Location: admin_dashboard.php");
            exit;
            
        } elseif ($user['role'] == 'member') {
            // MEMBER → cek apakah sudah register member atau belum
            $member_check = mysqli_query($conn, "SELECT * FROM members WHERE user_id='{$user['id']}'");
            
            if (mysqli_num_rows($member_check) > 0) {
                // Sudah register member → ke member dashboard
                header("Location: dashboard.php");
            } else {
                // Belum register member → ke form registrasi member
                header("Location: member_register.php");
            }
            exit;
            
        } else {
            // Role tidak valid
            echo "<script>
                    alert('⚠️ Role tidak valid! Role: {$user['role']}');
                    window.location='login.php';
                  </script>";
            exit;
        }
        
    } else {
        // Username atau password salah
        echo "<script>
                alert('❌ Username atau password salah!');
                window.location='login.php';
              </script>";
        exit;
    }
} else {
    // Bukan POST request
    header("Location: login.php");
    exit;
}
?>
<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Jika user konfirmasi logout (klik tombol Ya)
if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    session_destroy();
    header("Location: get_started.php");
    exit;
}

// Ambil username untuk ditampilkan
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout | Iron House GYM</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('background index.jpg') center/cover no-repeat fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
      padding: 20px;
    }

    .logout-container {
      background: white;
      border-radius: 20px;
      padding: 50px 40px;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      text-align: center;
      animation: slideIn 0.4s ease-out;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .logout-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #ffb703 0%, #ff8c00 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 30px;
      font-size: 40px;
      color: white;
      box-shadow: 0 10px 25px rgba(255, 183, 3, 0.3);
    }

    .logout-container h1 {
      color: #0d182e;
      font-size: 28px;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .logout-container p {
      color: #555;
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 10px;
    }

    .username {
      color: #ffb703;
      font-weight: 700;
      font-size: 18px;
    }

    .button-group {
      display: flex;
      gap: 15px;
      margin-top: 35px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn {
      padding: 14px 35px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s ease;
      display: inline-block;
      min-width: 150px;
    }

    .btn-logout {
      background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
      color: white;
      box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }

    .btn-logout:hover {
      background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
    }

    .btn-cancel {
      background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
      color: white;
      box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
    }

    .btn-cancel:hover {
      background: linear-gradient(135deg, #5a6268 0%, #4e555b 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(108, 117, 125, 0.4);
    }

    .warning-text {
      background: #fff3cd;
      color: #856404;
      padding: 12px 20px;
      border-radius: 8px;
      margin: 25px 0;
      font-size: 14px;
      border-left: 4px solid #ffc107;
    }

    @media (max-width: 480px) {
      .logout-container {
        padding: 40px 25px;
      }

      .logout-container h1 {
        font-size: 24px;
      }

      .button-group {
        flex-direction: column;
      }

      .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="logout-container">
    <div class="logout-icon">
      👋
    </div>
    
    <h1>Konfirmasi Logout</h1>
    
    <p>Halo, <span class="username"><?php echo htmlspecialchars($username); ?></span>!</p>
    <p>Apakah Anda yakin ingin keluar dari akun Anda?</p>
    
    <div class="warning-text">
      ⚠️ Setelah logout, Anda perlu login kembali untuk mengakses halaman member.
    </div>

    <div class="button-group">
      <a href="logout.php?confirm=yes" class="btn btn-logout">
         Ya, Logout
      </a>
      <a href="dashboard.php" class="btn btn-cancel">
        Batal, Tetap di Sini
      </a>
    </div>
  </div>

</body>
</html>
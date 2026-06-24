<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil data user untuk auto-fill form (opsional)
include "koneksi.php";
$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query_user);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact | Iron House GYM</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    /* Additional Contact Styles */
    .contact-hero {
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('background index.jpg') center/cover;
      min-height: 40vh;
    }

    .contact-content {
      padding: 50px 20px;
      background: #f5f5f5;
    }

    .contact-card {
      max-width: 800px;
      margin: 0 auto;
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .contact-card h2 {
      color: #f4b000;
      margin-bottom: 30px;
      font-size: 28px;
      text-align: center;
    }

    .contact-form {
      margin-bottom: 30px;
    }

    .contact-form label {
      display: block;
      margin-bottom: 8px;
      color: #333;
      font-weight: 600;
      font-size: 14px;
    }

    .contact-form label.required::after {
      content: ' *';
      color: #dc3545;
    }

    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 15px;
      font-family: 'Poppins', sans-serif;
      transition: border-color 0.3s;
    }

    .contact-form input:focus,
    .contact-form textarea:focus {
      outline: none;
      border-color: #f4b000;
    }

    .contact-form input.error,
    .contact-form textarea.error {
      border-color: #dc3545;
      background: #fff5f5;
    }

    .contact-form textarea {
      min-height: 150px;
      resize: vertical;
    }

    .error-text {
      color: #dc3545;
      font-size: 13px;
      margin-top: -15px;
      margin-bottom: 15px;
      display: none;
    }

    .error-text.show {
      display: block;
    }

    .btn-primary {
      width: 100%;
      padding: 15px;
      background: linear-gradient(135deg, #f4b000 0%, #ff8c00 100%);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 18px;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .btn-primary:hover:not(:disabled) {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(244, 176, 0, 0.3);
    }

    .btn-primary:disabled {
      background: #ccc;
      cursor: not-allowed;
      opacity: 0.6;
    }

    #form-notification {
      margin: 20px 0;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      font-weight: 600;
      display: none !important; /* Hide by default */
      animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    #form-notification.success {
      background: #d4edda;
      color: #155724;
      border: 2px solid #c3e6cb;
      display: block !important; /* FORCE SHOW */
      box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
    }

    #form-notification.error {
      background: #f8d7da;
      color: #721c24;
      border: 2px solid #f5c6cb;
      display: block !important; /* FORCE SHOW */
      box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);
    }

    #form-notification .icon {
      font-size: 48px;
      margin-bottom: 10px;
    }

    #form-notification .title {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    #form-notification .message {
      font-size: 15px;
      font-weight: 400;
      line-height: 1.8;
    }

    #form-notification .message small {
      display: block;
      margin-top: 12px;
      padding-top: 12px;
      border-top: 1px solid rgba(0,0,0,0.1);
      line-height: 1.6;
    }

    .contact-info {
      background: #f8f9fa;
      padding: 25px;
      border-radius: 8px;
      margin: 30px 0;
    }

    .contact-info h3 {
      color: #f4b000;
      margin-bottom: 15px;
      font-size: 20px;
    }

    .contact-info p {
      margin: 10px 0;
      color: #555;
      font-size: 16px;
    }

    .back-home {
      text-align: center;
      margin-top: 20px;
    }

    .btn-secondary {
      display: inline-block;
      padding: 12px 30px;
      background: #6c757d;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      transition: background 0.3s;
    }

    .btn-secondary:hover {
      background: #5a6268;
    }

    .footer {
      background: #0d182e;
      color: white;
      text-align: center;
      padding: 20px;
    }

    .footer-bottom {
      margin: 0;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">
      <img src="logo header.png" alt="Iron House GYM Logo" />
      <h1>Iron House GYM</h1>
    </div>
    <nav>
      <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="member_check.php">Member</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.php" class="active">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero contact-hero">
    <div class="hero-content">
      <h1>Hubungi Kami</h1>
      <p>Punya pertanyaan seputar gym? Silakan kirim pesan, kami akan segera merespons.</p>
    </div>
  </section>

  <!-- Contact Form -->
  <section class="contact-content">
    <div class="contact-card">
      <h2>📬 Form Kontak</h2>

      <form id="contact-form" class="contact-form" novalidate>
        <label for="name" class="required">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="<?php echo isset($user['nama']) ? $user['nama'] : ''; ?>" placeholder="Masukkan nama lengkap Anda" required>
        <span class="error-text" id="error-name">Nama lengkap wajib diisi (minimal 3 karakter)</span>

        <label for="email" class="required">Email</label>
        <input type="email" id="email" name="email" value="<?php echo isset($user['email']) ? $user['email'] : ''; ?>" placeholder="contoh@email.com" required>
        <span class="error-text" id="error-email">Email wajib diisi dengan format yang benar</span>
        
        <label for="subject" class="required">Subjek</label>
        <input type="text" id="subject" name="subject" placeholder="Topik pesan Anda" required>
        <span class="error-text" id="error-subject">Subjek wajib diisi (minimal 5 karakter)</span>
        
        <label for="message" class="required">Pesan</label>
        <textarea id="message" name="message" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
        <span class="error-text" id="error-message">Pesan wajib diisi (minimal 10 karakter)</span>
        
        <button type="submit" class="btn-primary" id="submit-btn" disabled>Kirim Pesan</button>
      </form>

      <!-- Notifikasi -->
      <div id="form-notification"></div>

      <div class="contact-info">
        <h3>📞 Informasi Lainnya</h3>
        <p>📍 <strong>Alamat:</strong> Jl. Ketintang No.1, Kota Surabaya</p>
        <p>📞 <strong>Telepon:</strong> +62 812 3456 7890</p>
        <p>✉️ <strong>Email:</strong> info@ironhousegym.com</p>
        <p>⏰ <strong>Jam Buka:</strong> Senin - Sabtu: 06:00 - 22:00 | Minggu: 08:00 - 20:00</p>
      </div>

      <div class="back-home">
        <a href="dashboard.php" class="btn-secondary">Kembali ke Home</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <p class="footer-bottom">© <span id="year"></span> Iron House GYM. All Rights Reserved.</p>
  </footer>

  <!-- Link ke file JavaScript external -->
  <script src="contact.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Register - Iron House Gym</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; }
  
  html {
    height: 100%;
    overflow-y: auto; /* Enable scroll */
  }
  
  body {
    min-height: 100%;
    margin: 0;
    padding: 20px 0; /* Padding atas bawah */
    font-family: 'Montserrat', sans-serif;
    background: url('background index.jpg') center/cover no-repeat fixed;
    background-color: #00000066;
    background-blend-mode: overlay;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .register-container {
    width: 100%;
    max-width: 500px;
    margin: 20px auto; /* Margin atas bawah untuk spacing */
    padding: 0 20px; /* Padding kiri kanan untuk mobile */
  }

  .register-box {
    width: 100%;
    padding: 36px;
    border-radius: 12px;
    background: rgba(0,0,0,0.78);
    box-shadow: 0 6px 30px rgba(0,0,0,0.65);
    color: #fff;
    text-align: left;
    animation: fadeIn 0.5s ease-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .register-box h2 {
    text-align: center;
    margin: 0 0 22px;
    font-weight: 700;
    letter-spacing: 1px;
    font-size: 24px;
  }

  .title {
    text-align: center;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 10px;
    letter-spacing: 2px;
    color: #f4b000;
  }

  form {
    width: 100%;
  }

  .input-group {
    margin-bottom: 16px;
  }

  .input-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
    font-weight: 600;
    color: #eaeaea;
  }

  .input-group input {
    display: block;
    width: 100%;
    padding: 12px 14px;
    border-radius: 8px;
    border: 2px solid transparent;
    outline: none;
    font-size: 15px;
    background: #fff;
    color: #111;
    transition: border-color 0.3s;
  }

  .input-group input:focus {
    border-color: #f4b000;
  }

  .btn-register {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    background: #f4b000;
    color: #000;
    margin-top: 6px;
    transition: all 0.2s;
  }

  .btn-register:hover { 
    filter: brightness(1.1); 
    transform: translateY(-1px);
  }

  .btn-register:active {
    transform: translateY(0);
  }

  .login-link {
    display: block;
    width: 100%;
    text-align: center;
    margin-top: 16px;
    color: #eaeaea;
    font-size: 14px;
  }

  .login-link a {
    color: #f4b000;
    text-decoration: none;
    font-weight: 600;
  }

  .login-link a:hover {
    text-decoration: underline;
  }

  .back {
    display: block;
    width: 100%;
    text-align: center;
    margin-top: 10px;
    color: #f4b000;
    text-decoration: none;
    font-size: 14px;
  }

  .back:hover {
    text-decoration: underline;
  }

  /* Responsive untuk layar kecil */
  @media (max-width: 600px) {
    body {
      padding: 15px 0;
    }
    
    .register-container {
      padding: 0 15px;
    }
    
    .register-box { 
      padding: 24px;
    }
    
    .title {
      font-size: 22px;
    }
    
    .register-box h2 {
      font-size: 20px;
    }
  }

  /* Untuk layar sangat kecil (landscape mode) */
  @media (max-height: 600px) {
    body {
      align-items: flex-start;
      padding: 30px 0;
    }
    
    .register-box {
      padding: 20px;
    }
    
    .input-group {
      margin-bottom: 12px;
    }
    
    .title {
      font-size: 20px;
      margin-bottom: 5px;
    }
    
    .register-box h2 {
      font-size: 18px;
      margin-bottom: 15px;
    }
  }

  /* Scroll indicator untuk UX yang lebih baik */
  .scroll-indicator {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    color: #f4b000;
    font-size: 12px;
    animation: bounce 2s infinite;
    display: none;
  }

  @keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
      transform: translateX(-50%) translateY(0);
    }
    40% {
      transform: translateX(-50%) translateY(-10px);
    }
    60% {
      transform: translateX(-50%) translateY(-5px);
    }
  }

  @media (max-height: 700px) {
    .scroll-indicator {
      display: block;
    }
  }
</style>
</head>
<body>

  <div class="register-container">
    <div class="register-box">
      <h1 class="title">IRON HOUSE GYM</h1>
      <h2>REGISTRASI</h2>

      <form action="proses_register.php" method="POST" autocomplete="off">
        <div class="input-group">
          <label for="nama_lengkap">Nama Lengkap</label>
          <input id="nama_lengkap" type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required />
        </div>

        <div class="input-group">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" placeholder="contoh@email.com" required />
        </div>

        <div class="input-group">
          <label for="username">Username</label>
          <input id="username" type="text" name="username" placeholder="Minimal 4 karakter" required minlength="4" />
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" placeholder="Minimal 6 karakter" required minlength="6" />
        </div>

        <div class="input-group">
          <label for="konfirmasi_password">Konfirmasi Password</label>
          <input id="konfirmasi_password" type="password" name="konfirmasi_password" placeholder="Ulangi password" required minlength="6" />
        </div>

        <button class="btn-register" type="submit">Daftar Sekarang</button>
      </form>

      <div class="login-link">
        Sudah punya akun? <a href="login.php">Masuk di sini</a>
      </div>

      <a href="get_started.php" class="back">Kembali</a>
    </div>
  </div>

  <!-- Scroll indicator untuk layar kecil -->
  <div class="scroll-indicator" id="scrollIndicator">
    ↓ Scroll untuk melanjutkan
  </div>

  <script>
    // Hide scroll indicator setelah user scroll
    window.addEventListener('scroll', function() {
      const indicator = document.getElementById('scrollIndicator');
      if (indicator) {
        indicator.style.display = 'none';
      }
    }, { once: true });

    // Auto scroll ke top saat page load
    window.addEventListener('load', function() {
      window.scrollTo(0, 0);
    });
  </script>

</body>
</html>
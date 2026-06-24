<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Login - Iron House Gym</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; }
  html,body { height: 100%; margin: 0; padding: 0; }

  body{
    font-family: 'Montserrat', sans-serif;
    background: url('background index.jpg') center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:100vh;
    background-color: #00000066;
    background-blend-mode: overlay;
  }

  .login-box {
    width: 500px;
    padding: 36px;
    border-radius: 12px;
    background: rgba(0,0,0,0.78);
    box-shadow: 0 6px 30px rgba(0,0,0,0.65);
    color: #fff;
    text-align: left;
  }

  .login-box h2 {
    text-align: center;
    margin: 0 0 22px;
    font-weight:700;
    letter-spacing:1px;
    font-size:24px;
  }

  form {
    width: 100%;
  }

  .input-group {
    margin-bottom: 16px;
  }

  .input-group label {
    display:block;
    margin-bottom:6px;
    font-size:14px;
    font-weight:600;
    color: #eaeaea;
  }

  .input-group input {
    display:block;
    width:100%;
    padding:12px 14px;
    border-radius:8px;
    border: none;
    outline: none;
    font-size:15px;
    background:#fff;
    color:#111;
  }

  .btn-login {
    width:100%;
    padding:12px;
    border-radius:8px;
    border:none;
    font-weight:700;
    font-size:16px;
    cursor:pointer;
    background:#f4b000;
    color:#000;
    margin-top:6px;
  }

  .btn-login:hover { 
    filter:brightness(1.1);
    transform: translateY(-1px);
    transition: all 0.2s;
  }

  .register-link {
    display:block;
    width:100%;
    text-align:center;
    margin-top:16px;
    color:#eaeaea;
    font-size:14px;
  }

  .register-link a {
    color:#f4b000;
    text-decoration:none;
    font-weight:600;
  }

  .register-link a:hover {
    text-decoration:underline;
  }

  .back {
    display:block;
    width:100%;
    text-align:center;
    margin-top:10px;
    color:#f4b000;
    text-decoration:none;
    font-size:14px;
  }

  .title {
    text-align: center;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 10px;
    letter-spacing: 2px;
    color: #f4b000;
  }

  @media (max-width:400px){
    .login-box{ width:92%; padding:24px; }
  }
</style>
</head>
<body>

  <div class="login-box">
    <h1 class="title">IRON HOUSE GYM</h1>
    <h2>LOGIN</h2>

    <form action="cek_login.php" method="POST" autocomplete="off">
      <div class="input-group">
        <label for="username">Username</label>
        <input id="username" type="text" name="username" required />
      </div>

      <div class="input-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required />
      </div>

      <button class="btn-login" type="submit">Masuk</button>
    </form>

    <div class="register-link">
      Belum punya akun? <a href="register.php">Daftar di sini</a>
    </div>

    <a href="get_started.php" class="back">Kembali</a>
  </div>

</body>
</html>
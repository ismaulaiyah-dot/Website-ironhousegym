<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query_user);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Registrasi Member - Iron House Gym</title>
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
    padding: 20px 0;
  }

  .member-box {
    width: 600px;
    max-width: 95%;
    padding: 36px;
    border-radius: 12px;
    background: rgba(0,0,0,0.85);
    box-shadow: 0 6px 30px rgba(0,0,0,0.65);
    color: #fff;
    text-align: left;
    margin: 20px auto;
  }

  .title {
    text-align: center;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 10px;
    letter-spacing: 2px;
    color: #f4b000;
  }

  .member-box h2 {
    text-align: center;
    margin: 0 0 10px;
    font-weight:700;
    letter-spacing:1px;
    font-size:24px;
  }

  .subtitle {
    text-align: center;
    margin-bottom: 25px;
    color: #ccc;
    font-size: 14px;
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

  .input-group input,
  .input-group select,
  .input-group textarea {
    display:block;
    width:100%;
    padding:12px 14px;
    border-radius:8px;
    border: none;
    outline: none;
    font-size:15px;
    background:#fff;
    color:#111;
    font-family: 'Montserrat', sans-serif;
  }

  .input-group textarea {
    resize: vertical;
    min-height: 80px;
  }

  .row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
  }

  .btn-submit {
    width:100%;
    padding:12px;
    border-radius:8px;
    border:none;
    font-weight:700;
    font-size:16px;
    cursor:pointer;
    background:#f4b000;
    color:#000;
    margin-top:10px;
  }

  .btn-submit:hover { 
    filter:brightness(1.1); 
    transform: translateY(-1px);
    transition: all 0.2s;
  }

  .back {
    display:block;
    width:100%;
    text-align:center;
    margin-top:14px;
    color:#f4b000;
    text-decoration:none;
    font-size:14px;
  }

  @media (max-width:600px){
    .row {
      grid-template-columns: 1fr;
    }
  }
</style>
</head>
<body>

  <div class="member-box">
    <h1 class="title">IRON HOUSE GYM</h1>
    <h2>REGISTRASI MEMBER</h2>
    <p class="subtitle">Lengkapi data berikut untuk menjadi member kami</p>

    <form action="proses_member_register.php" method="POST" autocomplete="off">
      <div class="input-group">
        <label for="nama">Nama Lengkap</label>
        <input id="nama" type="text" name="nama" value="<?php echo $user['nama']; ?>" readonly style="background:#e9e9e9;" />
      </div>

      <div class="input-group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?php echo isset($user['email']) ? $user['email'] : ''; ?>" readonly style="background:#e9e9e9;" />
      </div>

      <div class="row">
        <div class="input-group">
          <label for="nomor_telepon">Nomor Telepon</label>
          <input id="nomor_telepon" type="tel" name="nomor_telepon" placeholder="08xxxxxxxxxx" required />
        </div>

        <div class="input-group">
          <label for="tanggal_lahir">Tanggal Lahir</label>
          <input id="tanggal_lahir" type="date" name="tanggal_lahir" required />
        </div>
      </div>

      <div class="input-group">
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
          <option value="">Pilih Jenis Kelamin</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <div class="input-group">
        <label for="alamat">Alamat Lengkap</label>
        <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap Anda" required></textarea>
      </div>

      <button class="btn-submit" type="submit">Daftar Sebagai Member</button>
    </form>

    <a href="dashboard.php" class="back">Kembali ke Dashboard</a>
  </div>

</body>
</html>
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Iron House GYM</title> 
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">
      <img src="logo header.png" alt="Home Gym Fix Logo" />
      <h1>Iron House GYM</h1>
    </div>

    <nav>
      <ul class="nav-links">
        <li><a href="dashboard.php" class="active">Home</a></li>
        <li><a href="member_check.php">Member</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Welcome to<br><span>IronHouse GYM</span></h1>
      <p>"Push yourself because no one else is going to do it for you."<br>
        <em>(Dorong dirimu sendiri, karena tidak ada orang lain yang akan melakukannya untukmu.)</em>
      </p>
    </div>
  </section>

  <!-- Blog Title Section -->
  <section class="shop-title-wrapper" id="featured">
    <div class="shop-title-box">
      <h2>Iron Blog Posts</h2>
    </div>
  </section>

  <!-- Blog Section -->
  <section class="blog-section">
    <div class="blog-card">
      <img src="alat 1.jpg" alt="Power Cage">
      <div class="blog-content">
        <h2>POWER CAGE</h2>
        <p class="subtitle">Back squat, bench press, pull up, overhead press</p>
        <a href="power cage.html" class="learn-more">Pelajari</a>
      </div>
    </div>

    <div class="blog-card">
      <img src="alat 2.jpg" alt="Barbel Clamp">
      <div class="blog-content">
        <h2>BARBEL CLAMP</h2>
        <p class="subtitle">Squat, Bench Press, Deadlift, Overhead Press</p>
        <a href="barber clamp.html" class="learn-more">Pelajari</a>
      </div>
    </div>

    <div class="blog-card">
      <img src="alat 3.jpg" alt="Treadmill">
      <div class="blog-content">
        <h2>TREADMILL</h2>
        <p class="subtitle">Cardio, berjalan, jogging, berlari di tempat</p>
        <a href="treadmill.html" class="learn-more">Pelajari</a>
      </div>
    </div>
  </section>

  <!-- Blog Title Section -->
  <section class="shop-title-wrapper" id="featured">
    <div class="shop-title-box">
      <h2>IronEats</h2>
    </div>
  </section>

  <!-- Blog Section -->
  <section class="blog-section">
    <div class="blog-card">
      <img src="BULLKING.jpeg" alt="Power Cage">
      <div class="blog-content">
        <h2>BULKING</h2>
        <p class="subtitle">Bulking adalah fase dalam dunia fitness atau bodybuilding di mana seseorang secara sengaja menambah berat badan dan massa otot dengan cara mengonsumsi lebih banyak kalori daripada yang dibakar tubuh setiap hari.</p>
        <a href="bullking.html" class="learn-more">start bulking</a>
      </div>
    </div>

    <div class="blog-card">
      <img src="cutting.jpeg" alt="Barbel Clamp">
      <div class="blog-content">
        <h2>CUTTING</h2>
        <p class="subtitle">Cutting adalah fase dalam dunia fitness atau bodybuilding yang berfokus pada mengurangi lemak tubuh sambil mempertahankan massa otot yang telah dibangun selama fase bulking, Biasanya fase ini dilakukan setelah fase bulking.</p>
        <a href="cutting.html" class="learn-more">start cutting</a>
      </div>
    </div>
  </section>

</body>
</html>
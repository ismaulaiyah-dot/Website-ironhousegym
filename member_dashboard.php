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
$user_id = $user['id'];

// Ambil data member
$query_member = mysqli_query($conn, "SELECT * FROM members WHERE user_id='$user_id'");
$member = mysqli_fetch_assoc($query_member);

if (!$member) {
    header("Location: member_register.php");
    exit;
}

$member_id = $member['id'];

// Ambil semua kelas gym
$query_classes = mysqli_query($conn, "SELECT * FROM gym_classes WHERE status='active' ORDER BY hari, waktu_mulai");

// Ambil booking member dengan info payment - DIPERBAIKI: gunakan 'status' bukan 'status_payment'
$query_bookings = mysqli_query($conn, "
    SELECT 
        cb.id,
        cb.member_id,
        cb.class_id,
        cb.tanggal_booking,
        cb.status as booking_status,
        cb.created_at,
        gc.nama_kelas,
        gc.instruktur,
        gc.hari,
        gc.waktu_mulai,
        gc.waktu_selesai,
        gc.harga,
        p.id as payment_id,
        p.metode_pembayaran,
        p.status as payment_status,
        p.bukti_transfer
    FROM class_bookings cb 
    JOIN gym_classes gc ON cb.class_id = gc.id 
    LEFT JOIN payments p ON cb.id = p.booking_id
    WHERE cb.member_id='$member_id' 
    ORDER BY cb.tanggal_booking DESC, cb.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Member Dashboard - Iron House GYM</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    .member-info {
      background: linear-gradient(135deg, #f4b000 0%, #ff8c00 100%);
      padding: 30px;
      border-radius: 12px;
      margin: 20px auto;
      max-width: 1200px;
      color: white;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .member-info h2 {
      margin: 0 0 10px 0;
      font-size: 28px;
    }
    
    .member-info p {
      margin: 5px 0;
      font-size: 16px;
    }
    
    .status-badge {
      display: inline-block;
      padding: 5px 15px;
      border-radius: 20px;
      background: white;
      color: #f4b000;
      font-weight: 600;
      margin-top: 10px;
    }
    
    .classes-section {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }
    
    .section-title {
      text-align: center;
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 30px;
      color: #333;
    }
    
    .classes-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 25px;
      margin-bottom: 50px;
    }
    
    .class-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .class-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    
    .class-card h3 {
      color: #f4b000;
      margin: 0 0 10px 0;
      font-size: 22px;
    }
    
    .class-info {
      color: #666;
      font-size: 14px;
      margin: 8px 0;
    }
    
    .class-info strong {
      color: #333;
    }
    
    .btn-book {
      width: 100%;
      padding: 12px;
      background: #f4b000;
      color: black;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      margin-top: 15px;
      transition: background 0.3s;
    }
    
    .btn-book:hover {
      background: #ff8c00;
    }
    
    .bookings-table {
      width: 100%;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .bookings-table table {
      width: 100%;
      border-collapse: collapse;
    }
    
    .bookings-table th {
      background: #f4b000;
      color: white;
      padding: 15px;
      text-align: left;
      font-weight: 600;
    }
    
    .bookings-table td {
      padding: 15px;
      border-bottom: 1px solid #eee;
      color: #333;
    }
    
    .bookings-table tr:hover {
      background: #f9f9f9;
    }
    
    /* Status Badges */
    .badge-unpaid {
      display: inline-block;
      padding: 6px 12px;
      background: #fff3cd;
      color: #856404;
      border-radius: 15px;
      font-size: 13px;
      font-weight: 600;
    }
    
    .badge-pending {
      display: inline-block;
      padding: 6px 12px;
      background: #d1ecf1;
      color: #0c5460;
      border-radius: 15px;
      font-size: 13px;
      font-weight: 600;
    }
    
    .badge-verified {
      display: inline-block;
      padding: 6px 12px;
      background: #d4edda;
      color: #155724;
      border-radius: 15px;
      font-size: 13px;
      font-weight: 600;
    }
    
    .badge-rejected {
      display: inline-block;
      padding: 6px 12px;
      background: #f8d7da;
      color: #721c24;
      border-radius: 15px;
      font-size: 13px;
      font-weight: 600;
    }
    
    /* Action Buttons */
    .btn-pay {
      display: inline-block;
      padding: 8px 16px;
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .btn-pay:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }
    
    .btn-waiting {
      display: inline-block;
      padding: 8px 16px;
      background: #6c757d;
      color: white;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
      cursor: not-allowed;
      opacity: 0.7;
    }
    
    .btn-success {
      display: inline-block;
      padding: 8px 16px;
      background: #28a745;
      color: white;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
    }
    
    .btn-cancel {
      padding: 8px 16px;
      background: #dc3545;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .btn-cancel:hover {
      background: #c82333;
      transform: translateY(-2px);
    }
    
    .no-data {
      text-align: center;
      padding: 40px;
      color: #999;
      font-size: 16px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">
      <img src="logo header.png" alt="Iron House Gym Logo" />
      <h1>Iron House GYM</h1>
    </div>

    <nav>
      <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="member_dashboard.php" class="active">Member</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Member Info -->
  <div class="member-info">
    <h2>Welcome, <?php echo htmlspecialchars($user['nama']); ?>!</h2>
    <p><strong>Member ID:</strong> #<?php echo str_pad($member['id'], 5, '0', STR_PAD_LEFT); ?></p>
    <p><strong>Status:</strong> <span class="status-badge"><?php echo strtoupper($member['membership_status']); ?></span></p>
    <p><strong>Member Sejak:</strong> <?php echo date('d F Y', strtotime($member['tanggal_daftar'])); ?></p>
    <p><strong>Berlaku Hingga:</strong> <?php echo date('d F Y', strtotime($member['tanggal_expired'])); ?></p>
  </div>

  <!-- Available Classes -->
  <div class="classes-section">
    <h2 class="section-title">🏋️ Kelas Gym Tersedia</h2>
    <div class="classes-grid">
      <?php while ($class = mysqli_fetch_assoc($query_classes)): ?>
        <div class="class-card">
          <h3><?php echo htmlspecialchars($class['nama_kelas']); ?></h3>
          <p style="color: #666; font-size: 14px; margin: 10px 0;"><?php echo htmlspecialchars($class['deskripsi']); ?></p>
          <div class="class-info"><strong>Instruktur:</strong> <?php echo htmlspecialchars($class['instruktur']); ?></div>
          <div class="class-info"><strong>Jadwal:</strong> <?php echo $class['hari']; ?>, <?php echo date('H:i', strtotime($class['waktu_mulai'])); ?> - <?php echo date('H:i', strtotime($class['waktu_selesai'])); ?></div>
          <div class="class-info"><strong>Kuota:</strong> <?php echo $class['kuota']; ?> orang</div>
          <div class="class-info"><strong>Harga:</strong> Rp <?php echo number_format($class['harga'], 0, ',', '.'); ?></div>
          
          <form action="booking_class.php" method="POST">
            <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
            <button type="submit" class="btn-book">📅 Pesan Kelas Ini</button>
          </form>
        </div>
      <?php endwhile; ?>
    </div>

    <!-- My Bookings -->
    <h2 class="section-title">📋 Riwayat Booking Saya</h2>
    <div class="bookings-table">
      <?php if (mysqli_num_rows($query_bookings) > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Kelas</th>
              <th>Instruktur</th>
              <th>Jadwal</th>
              <th>Tanggal Booking</th>
              <th>Metode Bayar</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($booking = mysqli_fetch_assoc($query_bookings)): 
              // Logika status dan aksi
              $status_display = '';
              $status_class = '';
              $aksi_button = '';
              
              if (!$booking['payment_id']) {
                // Belum ada payment
                $status_display = '<span class="badge-unpaid">⚠️ Belum Bayar</span>';
                $aksi_button = '<a href="payment.php?booking_id=' . $booking['id'] . '" class="btn-pay">💳 Bayar Sekarang</a>';
              } elseif ($booking['payment_status'] == 'pending') {
                // Payment pending verifikasi
                $status_display = '<span class="badge-pending">⏳ Menunggu Verifikasi</span>';
                $aksi_button = '<span class="btn-waiting">Menunggu Admin</span>';
              } elseif ($booking['payment_status'] == 'verified') {
                // Payment verified
                $status_display = '<span class="badge-verified">✅ Terverifikasi</span>';
                $aksi_button = '<span class="btn-success">Selesai</span>';
              } elseif ($booking['payment_status'] == 'rejected') {
                // Payment rejected
                $status_display = '<span class="badge-rejected">❌ Ditolak</span>';
                $aksi_button = '<a href="payment.php?booking_id=' . $booking['id'] . '" class="btn-pay">🔄 Bayar Ulang</a>';
              }
            ?>
              <tr>
                <td><?php echo htmlspecialchars($booking['nama_kelas']); ?></td>
                <td><?php echo htmlspecialchars($booking['instruktur']); ?></td>
                <td><?php echo $booking['hari']; ?>, <?php echo date('H:i', strtotime($booking['waktu_mulai'])); ?></td>
                <td><?php echo date('d M Y', strtotime($booking['tanggal_booking'])); ?></td>
                <td><?php echo $booking['metode_pembayaran'] ? htmlspecialchars($booking['metode_pembayaran']) : '-'; ?></td>
                <td><?php echo $status_display; ?></td>
                <td><?php echo $aksi_button; ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="no-data">
          <p>📭 Anda belum memiliki booking kelas</p>
          <p style="font-size: 14px; color: #666; margin-top: 10px;">Pilih kelas di atas untuk mulai booking!</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>© <?php echo date('Y'); ?> Iron House GYM. All Rights Reserved.</p>
  </footer>

</body>
</html>
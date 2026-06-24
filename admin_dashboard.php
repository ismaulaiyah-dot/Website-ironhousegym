<?php
session_start();
include "koneksi.php";

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // Jika bukan admin, redirect ke halaman sesuai role
    if ($_SESSION['role'] == 'member') {
        header("Location: member_dashboard.php"); // atau halaman member
    } else {
        header("Location: index.php"); // atau halaman utama
    }
    exit;
}

// Get admin info
$admin_id = $_SESSION['user_id'];
$query_admin = mysqli_query($conn, "SELECT nama FROM users WHERE id='$admin_id'");
$admin = mysqli_fetch_assoc($query_admin);

// Statistics
$total_members = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM members"));
$total_classes = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM gym_classes"));
$total_bookings = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM class_bookings"));
$pending_payments = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM payments WHERE status='pending'"));
$total_verified_payments = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM payments WHERE status='verified'"));

// Recent bookings
$query_recent_bookings = mysqli_query($conn, "
    SELECT 
        cb.*,
        gc.nama_kelas,
        gc.instruktur,
        gc.hari,
        gc.waktu_mulai,
        u.nama as member_name
    FROM class_bookings cb
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN members m ON cb.member_id = m.id
    JOIN users u ON m.user_id = u.id
    ORDER BY cb.tanggal_booking DESC
    LIMIT 5
");

// Most popular classes
$query_popular_classes = mysqli_query($conn, "
    SELECT 
        gc.nama_kelas,
        gc.instruktur,
        gc.hari,
        gc.waktu_mulai,
        COUNT(cb.id) as total_bookings
    FROM gym_classes gc
    LEFT JOIN class_bookings cb ON gc.id = cb.class_id
    GROUP BY gc.id
    ORDER BY total_bookings DESC
    LIMIT 5
");

// Recent members
$query_recent_members = mysqli_query($conn, "
    SELECT 
        u.nama,
        u.email,
        m.tanggal_daftar
    FROM members m
    JOIN users u ON m.user_id = u.id
    ORDER BY m.tanggal_daftar DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - GymClass</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #f5f5f5;
      min-height: 100vh;
    }

    .dashboard-container {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 280px;
      background: linear-gradient(135deg, #0d182e 0%, #1a2744 100%);
      color: white;
      padding: 30px 20px;
      position: fixed;
      height: 100vh;
      overflow-y: auto;
    }

    .sidebar-header {
      text-align: center;
      margin-bottom: 40px;
      padding-bottom: 20px;
      border-bottom: 2px solid rgba(255,255,255,0.1);
    }

    .sidebar-header h2 {
      font-size: 24px;
      color: #f4b000;
      margin-bottom: 5px;
    }

    .sidebar-header p {
      font-size: 14px;
      color: rgba(255,255,255,0.7);
    }

    .menu-list {
      list-style: none;
    }

    .menu-item {
      margin-bottom: 10px;
    }

    .menu-item a {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s;
      font-size: 15px;
    }

    .menu-item a:hover {
      background: rgba(244, 176, 0, 0.2);
      transform: translateX(5px);
    }

    .menu-item a.active {
      background: #f4b000;
      color: #000;
      font-weight: 600;
    }

    .menu-item a span {
      margin-right: 12px;
      font-size: 18px;
    }

    .logout-btn {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 2px solid rgba(255,255,255,0.1);
    }

    .logout-btn a {
      background: rgba(220, 53, 69, 0.2);
      color: #ff6b6b;
    }

    .logout-btn a:hover {
      background: #dc3545;
      color: white;
    }

    /* Main Content */
    .main-content {
      margin-left: 280px;
      width: calc(100% - 280px);
      padding: 30px;
    }

    .top-bar {
      background: white;
      padding: 20px 30px;
      border-radius: 12px;
      margin-bottom: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .top-bar h1 {
      font-size: 28px;
      color: #333;
    }

    .admin-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .admin-avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f4b000, #ff8c00);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      font-weight: 700;
      color: white;
    }

    /* Stats Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(180deg, #f4b000, #ff8c00);
    }

    .stat-icon {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .stat-number {
      font-size: 32px;
      font-weight: 700;
      color: #333;
      margin-bottom: 5px;
    }

    .stat-label {
      font-size: 14px;
      color: #666;
    }

    .stat-card.alert {
      background: linear-gradient(135deg, #fff5f5 0%, #ffe5e5 100%);
    }

    .stat-card.alert .stat-number {
      color: #dc3545;
    }

    /* Content Sections */
    .content-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .content-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .content-card h3 {
      font-size: 20px;
      color: #333;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .content-card h3 span {
      font-size: 24px;
    }

    .list-item {
      padding: 15px;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .list-item:last-child {
      border-bottom: none;
    }

    .list-item:hover {
      background: #f9f9f9;
      border-radius: 8px;
    }

    .item-info h4 {
      font-size: 15px;
      color: #333;
      margin-bottom: 5px;
    }

    .item-info p {
      font-size: 13px;
      color: #666;
    }

    .badge {
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    .badge-pending {
      background: #fff3cd;
      color: #856404;
    }

    .badge-confirmed {
      background: #d4edda;
      color: #155724;
    }

    .badge-cancelled {
      background: #f8d7da;
      color: #721c24;
    }

    .no-data {
      text-align: center;
      padding: 30px;
      color: #999;
    }

    .view-all-btn {
      display: block;
      text-align: center;
      padding: 12px;
      background: #f4b000;
      color: #000;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      margin-top: 15px;
      transition: all 0.3s;
    }

    .view-all-btn:hover {
      background: #ff8c00;
      transform: translateY(-2px);
    }

    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }

    .action-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 20px;
      background: white;
      border-radius: 12px;
      text-decoration: none;
      color: #333;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: all 0.3s;
    }

    .action-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
      background: linear-gradient(135deg, #f4b000, #ff8c00);
      color: white;
    }

    .action-btn span {
      font-size: 24px;
    }
  </style>
</head>
<body>

  <div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <h2>🏋️ GymClass</h2>
        <p>Admin Panel</p>
      </div>

      <ul class="menu-list">
        <li class="menu-item">
          <a href="admin_dashboard.php" class="active">
            <span>📊</span> Dashboard
          </a>
        </li>
        <li class="menu-item">
          <a href="admin_manage_classses.php">
            <span>🏃</span> Kelola Kelas
          </a>
        </li>
        <li class="menu-item">
          <a href="admin_manage_bookings.php">
            <span>📅</span> Kelola Booking
          </a>
        </li>
        <li class="menu-item">
          <a href="admin_verify_payments.php">
            <span>💳</span> Verifikasi Pembayaran
          </a>
        </li>
        <li class="menu-item">
          <a href="admin_manage_members.php">
            <span>👥</span> Kelola Member
          </a>
        </li>
        <li class="menu-item">
          <a href="admin_manage_reports.php">
            <span>📈</span> Laporan
          </a>
        </li>
      </ul>

      <div class="logout-btn">
        <li class="menu-item">
          <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
            <span>🚪</span> Logout
          </a>
        </li>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <!-- Top Bar -->
      <div class="top-bar">
        <h1>Dashboard Admin</h1>
        <div class="admin-info">
          <div class="admin-avatar">
            <?php echo strtoupper(substr($admin['nama'], 0, 1)); ?>
          </div>
          <div>
            <p style="font-weight: 600; color: #333;"><?php echo htmlspecialchars($admin['nama']); ?></p>
            <p style="font-size: 12px; color: #666;">Administrator</p>
          </div>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <div class="stat-number"><?php echo $total_members; ?></div>
          <div class="stat-label">Total Member</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">🏃</div>
          <div class="stat-number"><?php echo $total_classes; ?></div>
          <div class="stat-label">Total Kelas</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">📅</div>
          <div class="stat-number"><?php echo $total_bookings; ?></div>
          <div class="stat-label">Total Booking</div>
        </div>

        <div class="stat-card alert">
          <div class="stat-icon">⏳</div>
          <div class="stat-number"><?php echo $pending_payments; ?></div>
          <div class="stat-label">Menunggu Verifikasi</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">✅</div>
          <div class="stat-number"><?php echo $total_verified_payments; ?></div>
          <div class="stat-label">Payment Terverifikasi</div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="quick-actions">
        <a href="admin_manage_classses.php?action=add" class="action-btn">
          <span>➕</span> Tambah Kelas Baru
        </a>
        <a href="admin_verify_payments.php" class="action-btn">
          <span>💳</span> Verifikasi Payment
        </a>
        <a href="admin_manage_bookings.php" class="action-btn">
          <span>📋</span> Lihat Semua Booking
        </a>
        <a href="admin_reports.php" class="action-btn">
          <span>📊</span> Lihat Laporan
        </a>
      </div>

      <!-- Content Row -->
      <div class="content-row">
        <!-- Recent Bookings -->
        <div class="content-card">
          <h3><span>📅</span> Booking Terbaru</h3>
          <?php if (mysqli_num_rows($query_recent_bookings) > 0): ?>
            <?php while ($booking = mysqli_fetch_assoc($query_recent_bookings)): ?>
              <div class="list-item">
                <div class="item-info">
                  <h4><?php echo htmlspecialchars($booking['nama_kelas']); ?></h4>
                  <p><?php echo htmlspecialchars($booking['member_name']); ?> • <?php echo date('d M Y', strtotime($booking['tanggal_booking'])); ?></p>
                </div>
                <span class="badge badge-<?php echo $booking['status']; ?>">
                  <?php 
                    $status_label = [
                      'pending' => '⏳ Pending',
                      'confirmed' => '✅ Confirmed',
                      'cancelled' => '❌ Cancelled'
                    ];
                    echo $status_label[$booking['status']] ?? $booking['status'];
                  ?>
                </span>
              </div>
            <?php endwhile; ?>
            <a href="admin_manage_bookings.php" class="view-all-btn">Lihat Semua Booking</a>
          <?php else: ?>
            <div class="no-data">Belum ada booking</div>
          <?php endif; ?>
        </div>

        <!-- Popular Classes -->
        <div class="content-card">
          <h3><span>🔥</span> Kelas Terpopuler</h3>
          <?php if (mysqli_num_rows($query_popular_classes) > 0): ?>
            <?php while ($class = mysqli_fetch_assoc($query_popular_classes)): ?>
              <div class="list-item">
                <div class="item-info">
                  <h4><?php echo htmlspecialchars($class['nama_kelas']); ?></h4>
                  <p><?php echo htmlspecialchars($class['instruktur']); ?> • <?php echo $class['hari']; ?></p>
                </div>
                <div style="text-align: right;">
                  <div style="font-size: 20px; font-weight: 700; color: #f4b000;"><?php echo $class['total_bookings']; ?></div>
                  <div style="font-size: 12px; color: #666;">Booking</div>
                </div>
              </div>
            <?php endwhile; ?>
            <a href="admin_manage_classses.php" class="view-all-btn">Kelola Semua Kelas</a>
          <?php else: ?>
            <div class="no-data">Belum ada data kelas</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Recent Members -->
      <div class="content-card">
        <h3><span>👤</span> Member Terbaru</h3>
        <?php if (mysqli_num_rows($query_recent_members) > 0): ?>
          <?php while ($member = mysqli_fetch_assoc($query_recent_members)): ?>
            <div class="list-item">
              <div class="item-info">
                <h4><?php echo htmlspecialchars($member['nama']); ?></h4>
                <p><?php echo htmlspecialchars($member['email']); ?></p>
              </div>
              <p style="font-size: 13px; color: #666;">
                Bergabung: <?php echo date('d M Y', strtotime($member['tanggal_daftar'])); ?>
              </p>
            </div>
          <?php endwhile; ?>
          <a href="admin_manage_members.php" class="view-all-btn">Kelola Semua Member</a>
        <?php else: ?>
          <div class="no-data">Belum ada member terdaftar</div>
        <?php endif; ?>
      </div>

    </main>
  </div>

</body>
</html>
<?php
session_start();
include "koneksi.php";

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Update Status Booking
if (isset($_GET['action']) && isset($_GET['booking_id'])) {
    $booking_id = mysqli_real_escape_string($conn, $_GET['booking_id']);
    $action = $_GET['action'];
    
    if ($action == 'confirm') {
        mysqli_query($conn, "UPDATE class_bookings SET status='confirmed' WHERE id='$booking_id'");
        echo "<script>alert('✅ Booking dikonfirmasi!'); window.location='admin_manage_bookings.php';</script>";
    } elseif ($action == 'cancel') {
        mysqli_query($conn, "UPDATE class_bookings SET status='cancelled' WHERE id='$booking_id'");
        echo "<script>alert('❌ Booking dibatalkan!'); window.location='admin_manage_bookings.php';</script>";
    }
}

// Filter
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';
$filter_class = isset($_GET['class']) ? $_GET['class'] : 'all';

// Query bookings
$where_clauses = [];
if ($filter_status != 'all') {
    $where_clauses[] = "cb.status='$filter_status'";
}
if ($filter_class != 'all') {
    $where_clauses[] = "cb.class_id='$filter_class'";
}
$where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

$query_bookings = mysqli_query($conn, "
    SELECT 
        cb.*,
        gc.nama_kelas,
        gc.instruktur,
        gc.hari,
        gc.waktu_mulai,
        gc.harga,
        u.nama as member_name,
        u.email,
        p.status as payment_status,
        p.metode_pembayaran
    FROM class_bookings cb
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN members m ON cb.member_id = m.id
    JOIN users u ON m.user_id = u.id
    LEFT JOIN payments p ON cb.id = p.booking_id
    $where_sql
    ORDER BY cb.tanggal_booking DESC, cb.created_at DESC
");

// Get classes for filter
$query_classes = mysqli_query($conn, "SELECT id, nama_kelas FROM gym_classes ORDER BY nama_kelas");

// Stats
$total_bookings = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM class_bookings"));
$confirmed = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM class_bookings WHERE status='confirmed'"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM class_bookings WHERE status='pending'"));
$cancelled = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM class_bookings WHERE status='cancelled'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Booking - Admin</title>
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
      padding: 20px;
    }

    .admin-header {
      background: linear-gradient(135deg, #0d182e 0%, #1a2744 100%);
      color: white;
      padding: 20px 30px;
      border-radius: 12px;
      margin-bottom: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .admin-header h1 {
      font-size: 28px;
    }

    .btn-back {
      background: #f4b000;
      color: #000;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s;
    }

    .btn-back:hover {
      background: #ff8c00;
      transform: translateY(-2px);
    }

    .stats-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
    }

    .stat-card h3 {
      font-size: 32px;
      color: #f4b000;
      margin-bottom: 10px;
    }

    .stat-card p {
      color: #666;
      font-size: 14px;
    }

    .filter-section {
      background: white;
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .filter-form {
      display: flex;
      gap: 15px;
      align-items: end;
      flex-wrap: wrap;
    }

    .filter-group {
      flex: 1;
      min-width: 200px;
    }

    .filter-group label {
      display: block;
      margin-bottom: 5px;
      font-size: 14px;
      font-weight: 600;
      color: #333;
    }

    .filter-group select {
      width: 100%;
      padding: 10px;
      border: 2px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
    }

    .btn-filter {
      padding: 10px 20px;
      background: #f4b000;
      color: #000;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-filter:hover {
      background: #ff8c00;
    }

    .bookings-table {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background: #f4b000;
      color: white;
    }

    th {
      padding: 15px;
      text-align: left;
      font-weight: 600;
      font-size: 14px;
    }

    td {
      padding: 15px;
      border-bottom: 1px solid #eee;
      color: #333;
      font-size: 14px;
    }

    tr:hover {
      background: #f9f9f9;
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

    .badge-verified {
      background: #d4edda;
      color: #155724;
    }

    .badge-waiting {
      background: #d1ecf1;
      color: #0c5460;
    }

    .action-buttons {
      display: flex;
      gap: 5px;
    }

    .btn-action {
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      border: none;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-confirm {
      background: #28a745;
      color: white;
    }

    .btn-confirm:hover {
      background: #218838;
    }

    .btn-cancel {
      background: #dc3545;
      color: white;
    }

    .btn-cancel:hover {
      background: #c82333;
    }

    .no-data {
      text-align: center;
      padding: 40px;
      color: #999;
    }
  </style>
</head>
<body>

  <div class="admin-header">
    <h1>📅 Kelola Booking Kelas</h1>
    <a href="admin_dashboard.php" class="btn-back">← Kembali</a>
  </div>

  <!-- Stats -->
  <div class="stats-cards">
    <div class="stat-card">
      <h3><?php echo $total_bookings; ?></h3>
      <p>📊 Total Booking</p>
    </div>
    <div class="stat-card">
      <h3><?php echo $confirmed; ?></h3>
      <p>✅ Confirmed</p>
    </div>
    <div class="stat-card">
      <h3><?php echo $pending; ?></h3>
      <p>⏳ Pending</p>
    </div>
    <div class="stat-card">
      <h3><?php echo $cancelled; ?></h3>
      <p>❌ Cancelled</p>
    </div>
  </div>

  <!-- Filter -->
  <div class="filter-section">
    <form method="GET" class="filter-form">
      <div class="filter-group">
        <label>Status Booking</label>
        <select name="status">
          <option value="all" <?php echo $filter_status=='all'?'selected':''; ?>>Semua Status</option>
          <option value="pending" <?php echo $filter_status=='pending'?'selected':''; ?>>Pending</option>
          <option value="confirmed" <?php echo $filter_status=='confirmed'?'selected':''; ?>>Confirmed</option>
          <option value="cancelled" <?php echo $filter_status=='cancelled'?'selected':''; ?>>Cancelled</option>
        </select>
      </div>
      
      <div class="filter-group">
        <label>Kelas</label>
        <select name="class">
          <option value="all">Semua Kelas</option>
          <?php while($class = mysqli_fetch_assoc($query_classes)): ?>
            <option value="<?php echo $class['id']; ?>" <?php echo $filter_class==$class['id']?'selected':''; ?>>
              <?php echo htmlspecialchars($class['nama_kelas']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      
      <button type="submit" class="btn-filter">🔍 Filter</button>
    </form>
  </div>

  <!-- Bookings Table -->
  <div class="bookings-table">
    <?php if (mysqli_num_rows($query_bookings) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Member</th>
            <th>Kelas</th>
            <th>Instruktur</th>
            <th>Jadwal</th>
            <th>Tanggal Booking</th>
            <th>Status Booking</th>
            <th>Status Payment</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($booking = mysqli_fetch_assoc($query_bookings)): ?>
            <tr>
              <td>
                <strong><?php echo htmlspecialchars($booking['member_name']); ?></strong><br>
                <small style="color: #666;"><?php echo htmlspecialchars($booking['email']); ?></small>
              </td>
              <td><?php echo htmlspecialchars($booking['nama_kelas']); ?></td>
              <td><?php echo htmlspecialchars($booking['instruktur']); ?></td>
              <td><?php echo $booking['hari']; ?>, <?php echo date('H:i', strtotime($booking['waktu_mulai'])); ?></td>
              <td><?php echo date('d M Y', strtotime($booking['tanggal_booking'])); ?></td>
              <td>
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
              </td>
              <td>
                <?php if ($booking['payment_status']): ?>
                  <span class="badge badge-<?php echo $booking['payment_status']=='verified'?'verified':'waiting'; ?>">
                    <?php echo $booking['payment_status']=='verified'?'✅ Lunas':'⏳ Waiting'; ?>
                  </span>
                <?php else: ?>
                  <span class="badge badge-pending">Belum Bayar</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="action-buttons">
                  <?php if ($booking['status'] == 'pending'): ?>
                    <a href="?action=confirm&booking_id=<?php echo $booking['id']; ?>" 
                       onclick="return confirm('Konfirmasi booking ini?')" 
                       class="btn-action btn-confirm">✅ Confirm</a>
                    <a href="?action=cancel&booking_id=<?php echo $booking['id']; ?>" 
                       onclick="return confirm('Batalkan booking ini?')" 
                       class="btn-action btn-cancel">❌ Cancel</a>
                  <?php else: ?>
                    <span style="color: #999; font-size: 13px;">-</span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="no-data">
        <p>Tidak ada data booking dengan filter yang dipilih</p>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
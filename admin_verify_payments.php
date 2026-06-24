<?php
session_start();
include "koneksi.php";

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Verify Payment
if (isset($_GET['action']) && isset($_GET['payment_id'])) {
    $payment_id = mysqli_real_escape_string($conn, $_GET['payment_id']);
    $action = $_GET['action'];
    
    if ($action == 'verify') {
        // Update payment status menjadi verified
        mysqli_query($conn, "UPDATE payments SET status='verified' WHERE id='$payment_id'");
        
        // Get booking_id
        $get_booking = mysqli_query($conn, "SELECT booking_id FROM payments WHERE id='$payment_id'");
        $payment = mysqli_fetch_assoc($get_booking);
        
        // Update booking status menjadi confirmed
        if ($payment) {
            mysqli_query($conn, "UPDATE class_bookings SET status='confirmed' WHERE id='{$payment['booking_id']}'");
        }
        
        echo "<script>alert('✅ Payment berhasil diverifikasi!'); window.location='admin_verify_payments.php';</script>";
        
    } elseif ($action == 'reject') {
        // Update payment status menjadi rejected
        mysqli_query($conn, "UPDATE payments SET status='rejected' WHERE id='$payment_id'");
        
        // Get booking_id
        $get_booking = mysqli_query($conn, "SELECT booking_id FROM payments WHERE id='$payment_id'");
        $payment = mysqli_fetch_assoc($get_booking);
        
        // Update booking status kembali ke pending
        if ($payment) {
            mysqli_query($conn, "UPDATE class_bookings SET status='pending' WHERE id='{$payment['booking_id']}'");
        }
        
        echo "<script>alert('❌ Payment ditolak! Member harus bayar ulang.'); window.location='admin_verify_payments.php';</script>";
    }
}

// Query payments yang pending verifikasi
$query_payments = mysqli_query($conn, "
    SELECT 
        p.*,
        cb.tanggal_booking,
        gc.nama_kelas,
        gc.instruktur,
        gc.hari,
        gc.waktu_mulai,
        u.nama as member_name,
        m.id as member_id
    FROM payments p
    JOIN class_bookings cb ON p.booking_id = cb.id
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN members m ON p.member_id = m.id
    JOIN users u ON m.user_id = u.id
    WHERE p.status = 'pending'
    ORDER BY p.tanggal_bayar DESC
");

// Query payments yang sudah diverifikasi
$query_verified = mysqli_query($conn, "
    SELECT 
        p.*,
        cb.tanggal_booking,
        gc.nama_kelas,
        gc.instruktur,
        gc.hari,
        gc.waktu_mulai,
        u.nama as member_name,
        m.id as member_id
    FROM payments p
    JOIN class_bookings cb ON p.booking_id = cb.id
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN members m ON p.member_id = m.id
    JOIN users u ON m.user_id = u.id
    WHERE p.status = 'verified'
    ORDER BY p.tanggal_bayar DESC
    LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Payment - Admin</title>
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

    .section-title {
      font-size: 24px;
      margin: 30px 0 20px 0;
      color: #333;
      font-weight: 700;
    }

    .payments-table {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin-bottom: 40px;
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

    .badge-pending {
      background: #d1ecf1;
      color: #0c5460;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    .badge-verified {
      background: #d4edda;
      color: #155724;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    .btn-view {
      background: #17a2b8;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      margin-right: 5px;
      display: inline-block;
    }

    .btn-view:hover {
      background: #138496;
    }

    .btn-verify {
      background: #28a745;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      margin-right: 5px;
      display: inline-block;
    }

    .btn-verify:hover {
      background: #218838;
    }

    .btn-reject {
      background: #dc3545;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      display: inline-block;
    }

    .btn-reject:hover {
      background: #c82333;
    }

    .no-data {
      text-align: center;
      padding: 40px;
      color: #999;
    }

    .stats-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
  </style>
</head>
<body>

  <div class="admin-header">
    <h1>💳 Verifikasi Pembayaran</h1>
    <a href="admin_dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
  </div>

  <!-- Stats Cards -->
  <div class="stats-cards">
    <?php
    $count_pending = mysqli_num_rows($query_payments);
    $count_verified_all = mysqli_query($conn, "SELECT COUNT(*) as total FROM payments WHERE status='verified'");
    $verified_count = mysqli_fetch_assoc($count_verified_all)['total'];
    ?>
    <div class="stat-card">
      <h3><?php echo $count_pending; ?></h3>
      <p>⏳ Menunggu Verifikasi</p>
    </div>
    <div class="stat-card">
      <h3><?php echo $verified_count; ?></h3>
      <p>✅ Total Terverifikasi</p>
    </div>
  </div>

  <!-- Pending Payments -->
  <h2 class="section-title">⏳ Payment Menunggu Verifikasi</h2>
  <div class="payments-table">
    <?php if (mysqli_num_rows($query_payments) > 0): ?>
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
          <?php while ($payment = mysqli_fetch_assoc($query_payments)): ?>
            <tr>
              <td><?php echo htmlspecialchars($payment['nama_kelas']); ?></td>
              <td><?php echo htmlspecialchars($payment['instruktur']); ?></td>
              <td><?php echo $payment['hari']; ?>, <?php echo date('H:i', strtotime($payment['waktu_mulai'])); ?></td>
              <td><?php echo date('d M Y', strtotime($payment['tanggal_booking'])); ?></td>
              <td><?php echo htmlspecialchars($payment['metode_pembayaran']); ?></td>
              <td><span class="badge-pending">⏳ Menunggu Verifikasi</span></td>
              <td>
                <a href="uploads/payments/<?php echo $payment['bukti_transfer']; ?>" target="_blank" class="btn-view">👁️ Lihat Bukti</a>
                <a href="?action=verify&payment_id=<?php echo $payment['id']; ?>" 
                   onclick="return confirm('Verifikasi payment dari <?php echo $payment['member_name']; ?>?')" 
                   class="btn-verify">✅ Verify</a>
                <a href="?action=reject&payment_id=<?php echo $payment['id']; ?>" 
                   onclick="return confirm('Tolak payment ini? Member harus bayar ulang!')" 
                   class="btn-reject">❌ Reject</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="no-data">
        <p>✅ Tidak ada payment yang menunggu verifikasi</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Verified Payments -->
  <h2 class="section-title">✅ Payment Terverifikasi (10 Terbaru)</h2>
  <div class="payments-table">
    <?php if (mysqli_num_rows($query_verified) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Kelas</th>
            <th>Member</th>
            <th>Jadwal</th>
            <th>Metode Bayar</th>
            <th>Tanggal Bayar</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($payment = mysqli_fetch_assoc($query_verified)): ?>
            <tr>
              <td><?php echo htmlspecialchars($payment['nama_kelas']); ?></td>
              <td><?php echo htmlspecialchars($payment['member_name']); ?></td>
              <td><?php echo $payment['hari']; ?>, <?php echo date('H:i', strtotime($payment['waktu_mulai'])); ?></td>
              <td><?php echo htmlspecialchars($payment['metode_pembayaran']); ?></td>
              <td><?php echo date('d M Y H:i', strtotime($payment['tanggal_bayar'])); ?></td>
              <td><span class="badge-verified">✅ Terverifikasi</span></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="no-data">
        <p>Belum ada payment yang terverifikasi</p>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
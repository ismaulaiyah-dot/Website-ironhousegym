<?php
session_start();
include "koneksi.php";

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Update Member Status
if (isset($_GET['action']) && isset($_GET['member_id'])) {
    $member_id = mysqli_real_escape_string($conn, $_GET['member_id']);
    $action = $_GET['action'];
    
    if ($action == 'activate') {
        // Perpanjang membership 1 bulan dari sekarang
        $new_expired = date('Y-m-d', strtotime('+1 month'));
        mysqli_query($conn, "UPDATE members SET membership_status='active', tanggal_expired='$new_expired' WHERE id='$member_id'");
        echo "<script>alert('✅ Membership diaktifkan hingga $new_expired'); window.location='admin_manage_members.php';</script>";
    } elseif ($action == 'deactivate') {
        mysqli_query($conn, "UPDATE members SET membership_status='inactive' WHERE id='$member_id'");
        echo "<script>alert('❌ Membership dinonaktifkan'); window.location='admin_manage_members.php';</script>";
    } elseif ($action == 'delete') {
        // Cek apakah ada booking
        $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM class_bookings WHERE member_id='$member_id'");
        $count = mysqli_fetch_assoc($check)['total'];
        
        if ($count > 0) {
            echo "<script>alert('❌ Tidak bisa dihapus! Member ini memiliki $count booking.'); window.location='admin_manage_members.php';</script>";
        } else {
            $member = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM members WHERE id='$member_id'"));
            mysqli_query($conn, "DELETE FROM members WHERE id='$member_id'");
            mysqli_query($conn, "DELETE FROM users WHERE id='{$member['user_id']}'");
            echo "<script>alert('✅ Member berhasil dihapus!'); window.location='admin_manage_members.php';</script>";
        }
    }
}

// Query members
$query_members = mysqli_query($conn, "
    SELECT 
        m.*,
        u.nama,
        u.email,
        u.username,
        COUNT(DISTINCT cb.id) as total_bookings,
        COUNT(DISTINCT CASE WHEN p.status='verified' THEN p.id END) as total_payments
    FROM members m
    JOIN users u ON m.user_id = u.id
    LEFT JOIN class_bookings cb ON m.id = cb.member_id
    LEFT JOIN payments p ON cb.id = p.booking_id
    GROUP BY m.id
    ORDER BY m.tanggal_daftar DESC
");

// Stats
$total_members = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM members"));
$active_members = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM members WHERE membership_status='active' AND tanggal_expired >= CURDATE()"));
$expired_members = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM members WHERE tanggal_expired < CURDATE()"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Member - Admin</title>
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

    .members-table {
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
      font-size: 14px;
    }

    tr:hover {
      background: #f9f9f9;
    }

    .badge-active {
      background: #d4edda;
      color: #155724;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    .badge-inactive {
      background: #f8d7da;
      color: #721c24;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    .badge-expired {
      background: #fff3cd;
      color: #856404;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    .action-buttons {
      display: flex;
      gap: 5px;
      flex-wrap: wrap;
    }

    .btn-action {
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 12px;
      font-weight: 600;
      transition: all 0.3s;
    }

    .btn-activate {
      background: #28a745;
      color: white;
    }

    .btn-deactivate {
      background: #ffc107;
      color: #000;
    }

    .btn-delete {
      background: #dc3545;
      color: white;
    }
  </style>
</head>
<body>

  <div class="admin-header">
    <h1>👥 Kelola Member</h1>
    <a href="admin_dashboard.php" class="btn-back">← Kembali</a>
  </div>

  <div class="stats-cards">
    <div class="stat-card">
      <h3><?php echo $total_members; ?></h3>
      <p>📊 Total Member</p>
    </div>
    <div class="stat-card">
      <h3><?php echo $active_members; ?></h3>
      <p>✅ Member Aktif</p>
    </div>
    <div class="stat-card">
      <h3><?php echo $expired_members; ?></h3>
      <p>⏰ Membership Expired</p>
    </div>
  </div>

  <div class="members-table">
    <table>
      <thead>
        <tr>
          <th>Member</th>
          <th>Kontak</th>
          <th>Tanggal Daftar</th>
          <th>Expired</th>
          <th>Status</th>
          <th>Booking</th>
          <th>Payments</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($member = mysqli_fetch_assoc($query_members)): 
          $is_expired = strtotime($member['tanggal_expired']) < time();
        ?>
          <tr>
            <td>
              <strong><?php echo htmlspecialchars($member['nama']); ?></strong><br>
              <small style="color: #666;">@<?php echo htmlspecialchars($member['username']); ?></small>
            </td>
            <td>
              <small>📧 <?php echo htmlspecialchars($member['email']); ?></small><br>
              <small>📱 <?php echo htmlspecialchars($member['nomor_telepon']); ?></small>
            </td>
            <td><?php echo date('d M Y', strtotime($member['tanggal_daftar'])); ?></td>
            <td>
              <?php 
                echo date('d M Y', strtotime($member['tanggal_expired']));
                if ($is_expired) echo '<br><small style="color:#dc3545;">⚠️ Expired</small>';
              ?>
            </td>
            <td>
              <?php if ($is_expired): ?>
                <span class="badge-expired">⏰ Expired</span>
              <?php elseif ($member['membership_status'] == 'active'): ?>
                <span class="badge-active">✅ Active</span>
              <?php else: ?>
                <span class="badge-inactive">❌ Inactive</span>
              <?php endif; ?>
            </td>
            <td><?php echo $member['total_bookings']; ?> kelas</td>
            <td>Rp <?php echo number_format($member['total_payments'] * 75000, 0, ',', '.'); ?></td>
            <td>
              <div class="action-buttons">
                <?php if ($is_expired || $member['membership_status'] == 'inactive'): ?>
                  <a href="?action=activate&member_id=<?php echo $member['id']; ?>" 
                     onclick="return confirm('Aktifkan membership?')" 
                     class="btn-action btn-activate">✅ Aktifkan</a>
                <?php else: ?>
                  <a href="?action=deactivate&member_id=<?php echo $member['id']; ?>" 
                     onclick="return confirm('Nonaktifkan membership?')" 
                     class="btn-action btn-deactivate">⏸️ Nonaktifkan</a>
                <?php endif; ?>
                <a href="?action=delete&member_id=<?php echo $member['id']; ?>" 
                   onclick="return confirm('Yakin hapus member ini?')" 
                   class="btn-action btn-delete">🗑️ Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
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
    if ($_SESSION['role'] == 'member') {
        header("Location: dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

// Filter periode
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$date_condition = "";

switch($filter) {
    case 'today':
        $date_condition = "AND DATE(cb.tanggal_booking) = CURDATE()";
        break;
    case 'week':
        $date_condition = "AND YEARWEEK(cb.tanggal_booking) = YEARWEEK(NOW())";
        break;
    case 'month':
        $date_condition = "AND MONTH(cb.tanggal_booking) = MONTH(NOW()) AND YEAR(cb.tanggal_booking) = YEAR(NOW())";
        break;
    case 'year':
        $date_condition = "AND YEAR(cb.tanggal_booking) = YEAR(NOW())";
        break;
}

// Total Revenue
$query_revenue = mysqli_query($conn, "
    SELECT SUM(gc.harga) as total_revenue
    FROM class_bookings cb
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN payments p ON cb.id = p.booking_id
    WHERE p.status = 'verified' $date_condition
");
$total_revenue = mysqli_fetch_assoc($query_revenue)['total_revenue'] ?? 0;

// Total Bookings
$query_total_bookings = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM class_bookings cb
    WHERE 1=1 $date_condition
");
$total_bookings = mysqli_fetch_assoc($query_total_bookings)['total'];

// Booking by Status
$query_status = mysqli_query($conn, "
    SELECT 
        status,
        COUNT(*) as total
    FROM class_bookings cb
    WHERE 1=1 $date_condition
    GROUP BY status
");

$booking_stats = [
    'pending' => 0,
    'confirmed' => 0,
    'cancelled' => 0
];

while($row = mysqli_fetch_assoc($query_status)) {
    $booking_stats[$row['status']] = $row['total'];
}

// Most Popular Classes
$query_popular = mysqli_query($conn, "
    SELECT 
        gc.nama_kelas,
        gc.instruktur,
        COUNT(cb.id) as total_bookings,
        SUM(CASE WHEN p.status='verified' THEN gc.harga ELSE 0 END) as revenue
    FROM gym_classes gc
    LEFT JOIN class_bookings cb ON gc.id = cb.class_id $date_condition
    LEFT JOIN payments p ON cb.id = p.booking_id
    GROUP BY gc.id
    ORDER BY total_bookings DESC
    LIMIT 10
");

// Monthly Revenue Chart Data
$query_monthly = mysqli_query($conn, "
    SELECT 
        DATE_FORMAT(cb.tanggal_booking, '%Y-%m') as bulan,
        SUM(gc.harga) as revenue,
        COUNT(cb.id) as bookings
    FROM class_bookings cb
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN payments p ON cb.id = p.booking_id
    WHERE p.status = 'verified'
    AND cb.tanggal_booking >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(cb.tanggal_booking, '%Y-%m')
    ORDER BY bulan ASC
");

$chart_data = [];
while($row = mysqli_fetch_assoc($query_monthly)) {
    $chart_data[] = $row;
}

// Top Members
$query_top_members = mysqli_query($conn, "
    SELECT 
        u.nama,
        COUNT(cb.id) as total_bookings,
        SUM(gc.harga) as total_spent
    FROM users u
    JOIN members m ON u.id = m.user_id
    JOIN class_bookings cb ON m.id = cb.member_id
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN payments p ON cb.id = p.booking_id
    WHERE p.status = 'verified' $date_condition
    GROUP BY u.id
    ORDER BY total_bookings DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan - Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    .filter-bar {
      background: white;
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .filter-bar label {
      font-weight: 600;
      color: #333;
    }

    .filter-btn {
      padding: 10px 20px;
      border: 2px solid #ddd;
      background: white;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      color: #333;
      transition: all 0.3s;
    }

    .filter-btn:hover,
    .filter-btn.active {
      background: #f4b000;
      border-color: #f4b000;
      color: #000;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      position: relative;
      overflow: hidden;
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
      font-size: 32px;
      margin-bottom: 10px;
    }

    .stat-number {
      font-size: 28px;
      font-weight: 700;
      color: #333;
      margin-bottom: 5px;
    }

    .stat-label {
      font-size: 14px;
      color: #666;
    }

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

    .section-title {
      font-size: 20px;
      color: #333;
      margin-bottom: 20px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-title span {
      font-size: 24px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background: #f9f9f9;
    }

    th {
      padding: 12px;
      text-align: left;
      font-size: 13px;
      font-weight: 600;
      color: #666;
      border-bottom: 2px solid #eee;
    }

    td {
      padding: 12px;
      font-size: 14px;
      color: #333;
      border-bottom: 1px solid #eee;
    }

    tr:hover {
      background: #f9f9f9;
    }

    .no-data {
      text-align: center;
      padding: 40px;
      color: #999;
    }

    .chart-container {
      position: relative;
      height: 300px;
      margin-top: 20px;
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

    .revenue-highlight {
      color: #28a745;
      font-weight: 700;
    }
  </style>
</head>
<body>

  <div class="admin-header">
    <h1>📈 Laporan & Statistik</h1>
    <a href="admin_dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
  </div>

  <!-- Filter Bar -->
  <div class="filter-bar">
    <label>📅 Periode:</label>
    <a href="?filter=all" class="filter-btn <?php echo $filter == 'all' ? 'active' : ''; ?>">Semua</a>
    <a href="?filter=today" class="filter-btn <?php echo $filter == 'today' ? 'active' : ''; ?>">Hari Ini</a>
    <a href="?filter=week" class="filter-btn <?php echo $filter == 'week' ? 'active' : ''; ?>">Minggu Ini</a>
    <a href="?filter=month" class="filter-btn <?php echo $filter == 'month' ? 'active' : ''; ?>">Bulan Ini</a>
    <a href="?filter=year" class="filter-btn <?php echo $filter == 'year' ? 'active' : ''; ?>">Tahun Ini</a>
  </div>

  <!-- Stats Summary -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">💰</div>
      <div class="stat-number">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></div>
      <div class="stat-label">Total Revenue</div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">📅</div>
      <div class="stat-number"><?php echo $total_bookings; ?></div>
      <div class="stat-label">Total Booking</div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">✅</div>
      <div class="stat-number"><?php echo $booking_stats['confirmed']; ?></div>
      <div class="stat-label">Booking Confirmed</div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">⏳</div>
      <div class="stat-number"><?php echo $booking_stats['pending']; ?></div>
      <div class="stat-label">Booking Pending</div>
    </div>
  </div>

  <!-- Chart Revenue -->
  <div class="content-card">
    <h2 class="section-title"><span>📊</span> Grafik Revenue 6 Bulan Terakhir</h2>
    <div class="chart-container">
      <canvas id="revenueChart"></canvas>
    </div>
  </div>

  <!-- Content Row -->
  <div class="content-row">
    <!-- Popular Classes -->
    <div class="content-card">
      <h2 class="section-title"><span>🔥</span> Kelas Terpopuler</h2>
      <?php if (mysqli_num_rows($query_popular) > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Kelas</th>
              <th>Instruktur</th>
              <th>Booking</th>
              <th>Revenue</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($class = mysqli_fetch_assoc($query_popular)): ?>
              <tr>
                <td><?php echo htmlspecialchars($class['nama_kelas']); ?></td>
                <td><?php echo htmlspecialchars($class['instruktur']); ?></td>
                <td><?php echo $class['total_bookings']; ?>x</td>
                <td class="revenue-highlight">Rp <?php echo number_format($class['revenue'], 0, ',', '.'); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="no-data">Belum ada data</div>
      <?php endif; ?>
    </div>

    <!-- Top Members -->
    <div class="content-card">
      <h2 class="section-title"><span>👑</span> Member Paling Aktif</h2>
      <?php if (mysqli_num_rows($query_top_members) > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Booking</th>
              <th>Total Belanja</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($member = mysqli_fetch_assoc($query_top_members)): ?>
              <tr>
                <td><?php echo htmlspecialchars($member['nama']); ?></td>
                <td><?php echo $member['total_bookings']; ?>x</td>
                <td class="revenue-highlight">Rp <?php echo number_format($member['total_spent'], 0, ',', '.'); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="no-data">Belum ada data</div>
      <?php endif; ?>
    </div>
  </div>

  <script>
    // Chart Data from PHP
    const chartData = <?php echo json_encode($chart_data); ?>;
    
    const labels = chartData.map(item => {
      const [year, month] = item.bulan.split('-');
      const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      return monthNames[parseInt(month) - 1] + ' ' + year;
    });
    
    const revenueData = chartData.map(item => item.revenue);
    const bookingData = chartData.map(item => item.bookings);
    
    // Create Chart
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Revenue (Rp)',
          data: revenueData,
          borderColor: '#f4b000',
          backgroundColor: 'rgba(244, 176, 0, 0.1)',
          tension: 0.4,
          fill: true,
          yAxisID: 'y'
        }, {
          label: 'Jumlah Booking',
          data: bookingData,
          borderColor: '#17a2b8',
          backgroundColor: 'rgba(23, 162, 184, 0.1)',
          tension: 0.4,
          fill: true,
          yAxisID: 'y1'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false,
        },
        plugins: {
          legend: {
            position: 'top',
          }
        },
        scales: {
          y: {
            type: 'linear',
            display: true,
            position: 'left',
            ticks: {
              callback: function(value) {
                return 'Rp ' + value.toLocaleString('id-ID');
              }
            }
          },
          y1: {
            type: 'linear',
            display: true,
            position: 'right',
            grid: {
              drawOnChartArea: false,
            }
          }
        }
      }
    });
  </script>

</body>
</html>
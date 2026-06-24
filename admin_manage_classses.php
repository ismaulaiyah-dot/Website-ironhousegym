<?php
session_start();
include "koneksi.php";

// Periksa apakah kolom 'kapasitas' ada di tabel gym_classes
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM gym_classes LIKE 'kapasitas'");
$has_kapasitas = ($col_check && mysqli_num_rows($col_check) > 0);

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    if ($_SESSION['role'] == 'member') {
        header("Location: member_dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

// Handle Delete Class
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $class_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Cek apakah ada booking untuk kelas ini
    $check_bookings = mysqli_query($conn, "SELECT COUNT(*) as total FROM class_bookings WHERE class_id='$class_id'");
    $booking_count = mysqli_fetch_assoc($check_bookings)['total'];
    
    if ($booking_count > 0) {
        echo "<script>alert('❌ Tidak bisa menghapus! Kelas ini memiliki $booking_count booking aktif.'); window.location='admin_manage_classses.php';</script>";
    } else {
        mysqli_query($conn, "DELETE FROM gym_classes WHERE id='$class_id'");
        echo "<script>alert('✅ Kelas berhasil dihapus!'); window.location='admin_manage_classses.php';</script>";
    }
    exit;
}

// Handle Add/Edit Class
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $instruktur = mysqli_real_escape_string($conn, $_POST['instruktur']);
    $hari = mysqli_real_escape_string($conn, $_POST['hari']);
    $waktu_mulai = mysqli_real_escape_string($conn, $_POST['waktu_mulai']);
    $waktu_selesai = mysqli_real_escape_string($conn, $_POST['waktu_selesai']);
    if ($has_kapasitas) {
      $kapasitas = mysqli_real_escape_string($conn, $_POST['kapasitas']);
    } else {
      $kapasitas = null;
    }
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    
    if (isset($_POST['class_id']) && !empty($_POST['class_id'])) {
        // Update existing class
        $class_id = mysqli_real_escape_string($conn, $_POST['class_id']);
        $sets = [];
        $sets[] = "nama_kelas='$nama_kelas'";
        $sets[] = "deskripsi='$deskripsi'";
        $sets[] = "instruktur='$instruktur'";
        $sets[] = "hari='$hari'";
        $sets[] = "waktu_mulai='$waktu_mulai'";
        $sets[] = "waktu_selesai='$waktu_selesai'";
        if ($has_kapasitas) {
          $sets[] = "kapasitas='$kapasitas'";
        }
        $sets[] = "harga='$harga'";

        $query = "UPDATE gym_classes SET " . implode(", ", $sets) . " WHERE id='$class_id'";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('✅ Kelas berhasil diupdate!'); window.location='admin_manage_classses.php';</script>";
        } else {
            echo "<script>alert('❌ Gagal update kelas!');</script>";
        }
    } else {
        // Add new class
        $columns = ['nama_kelas','deskripsi','instruktur','hari','waktu_mulai','waktu_selesai','harga'];
        $values = ["'$nama_kelas'","'$deskripsi'","'$instruktur'","'$hari'","'$waktu_mulai'","'$waktu_selesai'","'$harga'"];
        if ($has_kapasitas) {
          array_splice($columns, 6, 0, 'kapasitas');
          array_splice($values, 6, 0, "'$kapasitas'");
        }

        $query = "INSERT INTO gym_classes (" . implode(',', $columns) . ") VALUES (" . implode(',', $values) . ")";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('✅ Kelas baru berhasil ditambahkan!'); window.location='admin_manage_classses.php';</script>";
        } else {
            echo "<script>alert('❌ Gagal menambahkan kelas!');</script>";
        }
    }
}

// Get class data for edit
$edit_class = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $class_id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM gym_classes WHERE id='$class_id'");
    $edit_class = mysqli_fetch_assoc($result);
}

// Query all classes with booking count
$query_classes = mysqli_query($conn, "
    SELECT 
        gc.*,
        COUNT(cb.id) as total_bookings
    FROM gym_classes gc
    LEFT JOIN class_bookings cb ON gc.id = cb.class_id
    GROUP BY gc.id
    ORDER BY gc.hari, gc.waktu_mulai
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kelas - Admin</title>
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

    .content-wrapper {
      display: grid;
      grid-template-columns: 1fr 400px;
      gap: 20px;
    }

    .classes-section {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .section-title {
      font-size: 22px;
      margin-bottom: 20px;
      color: #333;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .class-card {
      background: #f9f9f9;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 15px;
      border-left: 4px solid #f4b000;
      transition: all 0.3s;
    }

    .class-card:hover {
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transform: translateX(5px);
    }

    .class-header {
      display: flex;
      justify-content: space-between;
      align-items: start;
      margin-bottom: 15px;
    }

    .class-title {
      font-size: 18px;
      font-weight: 700;
      color: #333;
      margin-bottom: 5px;
    }

    .class-instructor {
      font-size: 14px;
      color: #666;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .class-actions {
      display: flex;
      gap: 8px;
    }

    .btn-edit {
      background: #17a2b8;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.3s;
    }

    .btn-edit:hover {
      background: #138496;
    }

    .btn-delete {
      background: #dc3545;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.3s;
    }

    .btn-delete:hover {
      background: #c82333;
    }

    .class-info {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-bottom: 10px;
    }

    .info-item {
      font-size: 13px;
      color: #666;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .info-item strong {
      color: #333;
    }

    .class-stats {
      display: flex;
      gap: 15px;
      padding-top: 10px;
      border-top: 1px solid #ddd;
      margin-top: 10px;
    }

    .stat-item {
      font-size: 13px;
      color: #666;
    }

    .stat-item span {
      font-weight: 700;
      color: #f4b000;
    }

    .form-section {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      position: sticky;
      top: 20px;
      max-height: calc(100vh - 40px);
      overflow-y: auto;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      color: #333;
      margin-bottom: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #f4b000;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 80px;
    }

    .btn-submit {
      width: 100%;
      background: linear-gradient(135deg, #f4b000, #ff8c00);
      color: white;
      padding: 14px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(244, 176, 0, 0.3);
    }

    .btn-cancel {
      width: 100%;
      background: #6c757d;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      text-align: center;
      text-decoration: none;
      display: block;
      transition: all 0.3s;
    }

    .btn-cancel:hover {
      background: #5a6268;
    }

    .no-data {
      text-align: center;
      padding: 40px;
      color: #999;
    }

    @media (max-width: 1024px) {
      .content-wrapper {
        grid-template-columns: 1fr;
      }
      
      .form-section {
        position: relative;
        top: 0;
        max-height: none;
      }
    }
  </style>
</head>
<body>

  <div class="admin-header">
    <h1>🏃 Kelola Kelas Gym</h1>
    <a href="admin_dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
  </div>

  <div class="content-wrapper">
    <!-- Classes List -->
    <div class="classes-section">
      <h2 class="section-title">📋 Daftar Semua Kelas</h2>
      
      <?php if (mysqli_num_rows($query_classes) > 0): ?>
        <?php while ($class = mysqli_fetch_assoc($query_classes)): ?>
          <div class="class-card">
            <div class="class-header">
              <div>
                <div class="class-title"><?php echo htmlspecialchars($class['nama_kelas']); ?></div>
                <div class="class-instructor">👤 <?php echo htmlspecialchars($class['instruktur']); ?></div>
              </div>
              <div class="class-actions">
                <a href="?action=edit&id=<?php echo $class['id']; ?>" class="btn-edit">✏️ Edit</a>
                <a href="?action=delete&id=<?php echo $class['id']; ?>" 
                   onclick="return confirm('Yakin ingin menghapus kelas <?php echo htmlspecialchars($class['nama_kelas']); ?>?')" 
                   class="btn-delete">🗑️ Hapus</a>
              </div>
            </div>
            
            <div class="class-info">
              <div class="info-item">📅 <strong><?php echo $class['hari']; ?></strong></div>
              <div class="info-item">🕐 <strong><?php echo date('H:i', strtotime($class['waktu_mulai'])); ?> - <?php echo date('H:i', strtotime($class['waktu_selesai'])); ?></strong></div>
              <div class="info-item">💰 <strong>Rp <?php echo number_format($class['harga'], 0, ',', '.'); ?></strong></div>
            </div>
            
            <div class="class-stats">
              <div class="stat-item">📊 Total Booking: <span><?php echo $class['total_bookings']; ?></span></div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="no-data">
          <p>Belum ada kelas yang tersedia. Tambahkan kelas baru di form sebelah kanan.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Add/Edit Form -->
    <div class="form-section">
      <h2 class="section-title">
        <?php echo $edit_class ? '✏️ Edit Kelas' : '➕ Tambah Kelas Baru'; ?>
      </h2>
      
      <form method="POST" action="">
        <?php if ($edit_class): ?>
          <input type="hidden" name="class_id" value="<?php echo $edit_class['id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
          <label>Nama Kelas *</label>
          <input type="text" name="nama_kelas" 
                 value="<?php echo $edit_class ? htmlspecialchars($edit_class['nama_kelas']) : ''; ?>" 
                 required placeholder="Contoh: Yoga Class">
        </div>

        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="deskripsi" 
                    placeholder="Deskripsi kelas..."><?php echo $edit_class ? htmlspecialchars($edit_class['deskripsi']) : ''; ?></textarea>
        </div>

        <div class="form-group">
          <label>Instruktur *</label>
          <input type="text" name="instruktur" 
                 value="<?php echo $edit_class ? htmlspecialchars($edit_class['instruktur']) : ''; ?>" 
                 required placeholder="Nama instruktur">
        </div>

        <div class="form-group">
          <label>Hari *</label>
          <select name="hari" required>
            <option value="">Pilih Hari</option>
            <?php 
            $hari_options = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            foreach ($hari_options as $hari): 
            ?>
              <option value="<?php echo $hari; ?>" 
                      <?php echo ($edit_class && $edit_class['hari'] == $hari) ? 'selected' : ''; ?>>
                <?php echo $hari; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Waktu Mulai *</label>
          <input type="time" name="waktu_mulai" 
                 value="<?php echo $edit_class ? $edit_class['waktu_mulai'] : ''; ?>" 
                 required>
        </div>

        <div class="form-group">
          <label>Waktu Selesai *</label>
          <input type="time" name="waktu_selesai" 
                 value="<?php echo $edit_class ? $edit_class['waktu_selesai'] : ''; ?>" 
                 required>
        </div>

        <?php if ($has_kapasitas): ?>
        <div class="form-group">
          <label>Kapasitas *</label>
          <input type="number" name="kapasitas"
                 value="<?php echo ($edit_class && isset($edit_class['kapasitas'])) ? htmlspecialchars($edit_class['kapasitas']) : ''; ?>"
                 required min="1" placeholder="Jumlah peserta maksimal">
        </div>
        <?php endif; ?>

        <div class="form-group">
          <label>Harga (Rp) *</label>
          <input type="number" name="harga" 
                 value="<?php echo $edit_class ? $edit_class['harga'] : ''; ?>" 
                 required min="0" placeholder="50000">
        </div>

        <button type="submit" class="btn-submit">
          <?php echo $edit_class ? '✅ Update Kelas' : '➕ Tambah Kelas'; ?>
        </button>

        <?php if ($edit_class): ?>
          <a href="admin_manage_classses.php" class="btn-cancel">❌ Batal Edit</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

</body>
</html>
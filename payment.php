<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$booking_id = mysqli_real_escape_string($conn, $_GET['booking_id']);

// Ambil data booking
$query_booking = mysqli_query($conn, "
    SELECT cb.*, gc.nama_kelas, gc.harga, gc.instruktur, gc.hari, gc.waktu_mulai, gc.waktu_selesai,
           m.id as member_id, u.nama
    FROM class_bookings cb
    JOIN gym_classes gc ON cb.class_id = gc.id
    JOIN members m ON cb.member_id = m.id
    JOIN users u ON m.user_id = u.id
    WHERE cb.id = '$booking_id'
");

$booking = mysqli_fetch_assoc($query_booking);

if (!$booking) {
    echo "<script>
            alert('Booking tidak ditemukan!');
            window.location='member_dashboard.php';
          </script>";
    exit;
}

// Cek apakah sudah bayar
$cek_payment = mysqli_query($conn, "SELECT * FROM payments WHERE booking_id='$booking_id'");
if (mysqli_num_rows($cek_payment) > 0) {
    echo "<script>
            alert('Booking ini sudah dibayar!');
            window.location='member_dashboard.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Pembayaran - Iron House Gym</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; }
  html,body { min-height: 100%; margin: 0; padding: 0; }

  body{
    font-family: 'Montserrat', sans-serif;
    background: url('background index.jpg') center/cover no-repeat fixed;
    position: relative;
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:100vh;
    padding: 20px;
  }

  body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: -1;
  }

  .payment-container {
    width: 100%;
    max-width: 800px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    overflow: hidden;
  }

  .payment-header {
    background: linear-gradient(135deg, #f4b000 0%, #ff8c00 100%);
    padding: 30px;
    color: white;
    text-align: center;
  }

  .payment-header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
  }

  .payment-header p {
    margin: 5px 0;
    opacity: 0.9;
  }

  .payment-body {
    padding: 30px;
  }

  .booking-details {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
  }

  .booking-details h3 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 20px;
  }

  .detail-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #e0e0e0;
  }

  .detail-row:last-child {
    border-bottom: none;
  }

  .detail-label {
    color: #666;
    font-weight: 500;
  }

  .detail-value {
    color: #333;
    font-weight: 600;
  }

  .total-price {
    background: #f4b000;
    color: white;
    padding: 15px 20px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 20px 0;
    font-size: 20px;
    font-weight: 700;
  }

  .payment-form {
    margin-top: 25px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 600;
    font-size: 14px;
  }

  .form-group input,
  .form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.3s;
    font-family: 'Montserrat', sans-serif;
  }

  .form-group input:focus,
  .form-group select:focus {
    outline: none;
    border-color: #f4b000;
  }

  .form-group input.error,
  .form-group select.error {
    border-color: #dc3545;
    background: #fff5f5;
  }

  .form-group .error-text {
    color: #dc3545;
    font-size: 13px;
    margin-top: 5px;
    display: none;
  }

  .form-group .error-text.show {
    display: block;
  }

  .required-label::after {
    content: ' *';
    color: #dc3545;
    font-weight: bold;
  }

  .bank-info {
    background: #e3f2fd;
    padding: 15px;
    border-radius: 8px;
    margin-top: 10px;
    display: none;
  }

  .bank-info.active {
    display: block;
  }

  .bank-info h4 {
    margin: 0 0 10px 0;
    color: #1976d2;
    font-size: 16px;
  }

  .bank-info p {
    margin: 5px 0;
    color: #333;
  }

  .bank-info strong {
    color: #f4b000;
  }

  .file-upload {
    border: 2px dashed #e0e0e0;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
  }

  .file-upload:hover {
    border-color: #f4b000;
    background: #fff9f0;
  }

  .file-upload input[type="file"] {
    display: none;
  }

  .file-upload-label {
    cursor: pointer;
    color: #666;
  }

  .file-name {
    margin-top: 10px;
    color: #28a745;
    font-weight: 600;
  }

  .file-preview {
    margin-top: 15px;
    text-align: center;
    display: none;
  }

  .file-preview img {
    max-width: 100%;
    max-height: 300px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  .file-preview p {
    margin-top: 10px;
    color: #666;
    font-size: 13px;
  }

  .error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 8px;
    margin-top: 10px;
    display: none;
    border-left: 4px solid #dc3545;
  }

  .file-info {
    margin-top: 10px;
    padding: 10px;
    background: #e7f3ff;
    border-radius: 6px;
    font-size: 13px;
    color: #004085;
    display: none;
  }

  .btn-submit {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #f4b000 0%, #ff8c00 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s;
  }

  .btn-submit:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(244, 176, 0, 0.3);
  }

  .btn-submit:disabled {
    background: #ccc;
    cursor: not-allowed;
    opacity: 0.6;
  }

  .btn-cancel {
    width: 100%;
    padding: 12px;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
    text-decoration: none;
    display: block;
    text-align: center;
  }

  .btn-cancel:hover {
    background: #5a6268;
  }
</style>
</head>
<body>

<div class="payment-container">
  <div class="payment-header">
    <h1>💳 Pembayaran Booking Kelas</h1>
    <p>Iron House Gym - Booking ID: #<?php echo str_pad($booking_id, 6, '0', STR_PAD_LEFT); ?></p>
  </div>

  <div class="payment-body">
    <div class="booking-details">
      <h3>📋 Detail Booking</h3>
      <div class="detail-row">
        <span class="detail-label">Nama Member</span>
        <span class="detail-value"><?php echo $booking['nama']; ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Kelas</span>
        <span class="detail-value"><?php echo $booking['nama_kelas']; ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Instruktur</span>
        <span class="detail-value"><?php echo $booking['instruktur']; ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Jadwal</span>
        <span class="detail-value"><?php echo $booking['hari']; ?>, <?php echo date('H:i', strtotime($booking['waktu_mulai'])); ?> - <?php echo date('H:i', strtotime($booking['waktu_selesai'])); ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Booking</span>
        <span class="detail-value"><?php echo date('d F Y', strtotime($booking['tanggal_booking'])); ?></span>
      </div>
    </div>

    <div class="total-price">
      <span>Total Pembayaran</span>
      <span>Rp <?php echo number_format($booking['harga'], 0, ',', '.'); ?></span>
    </div>

    <form action="proses_payment.php" method="POST" enctype="multipart/form-data" class="payment-form">
      <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
      <input type="hidden" name="member_id" value="<?php echo $booking['member_id']; ?>">
      <input type="hidden" name="jumlah" value="<?php echo $booking['harga']; ?>">

      <div class="form-group">
        <label for="metode_pembayaran" class="required-label">Metode Pembayaran</label>
        <select id="metode_pembayaran" name="metode_pembayaran" required onchange="showBankInfo(this.value); validateForm()">
          <option value="">Pilih Metode Pembayaran</option>
          <option value="BCA">Transfer Bank BCA</option>
          <option value="Mandiri">Transfer Bank Mandiri</option>
          <option value="BNI">Transfer Bank BNI</option>
          <option value="BRI">Transfer Bank BRI</option>
          <option value="GoPay">GoPay</option>
          <option value="OVO">OVO</option>
          <option value="DANA">DANA</option>
        </select>
        <span class="error-text" id="error-metode">Metode pembayaran wajib dipilih</span>
      </div>

      <div id="bank-bca" class="bank-info">
        <h4>📍 Info Transfer BCA</h4>
        <p><strong>Nomor Rekening:</strong> 1234567890</p>
        <p><strong>Atas Nama:</strong> Iron House Gym</p>
      </div>

      <div id="bank-mandiri" class="bank-info">
        <h4>📍 Info Transfer Mandiri</h4>
        <p><strong>Nomor Rekening:</strong> 9876543210</p>
        <p><strong>Atas Nama:</strong> Iron House Gym</p>
      </div>

      <div id="bank-bni" class="bank-info">
        <h4>📍 Info Transfer BNI</h4>
        <p><strong>Nomor Rekening:</strong> 5551234567</p>
        <p><strong>Atas Nama:</strong> Iron House Gym</p>
      </div>

      <div id="bank-bri" class="bank-info">
        <h4>📍 Info Transfer BRI</h4>
        <p><strong>Nomor Rekening:</strong> 7778889990</p>
        <p><strong>Atas Nama:</strong> Iron House Gym</p>
      </div>

      <div id="bank-gopay" class="bank-info">
        <h4>📍 Info GoPay</h4>
        <p><strong>Nomor:</strong> 081234567890</p>
        <p><strong>Atas Nama:</strong> Iron House Gym</p>
      </div>

      <div id="bank-ovo" class="bank-info">
        <h4>📍 Info OVO</h4>
        <p><strong>Nomor:</strong> 081234567890</p>
        <p><strong>Atas Nama:</strong> Iron House Gym</p>
      </div>

      <div id="bank-dana" class="bank-info">
        <h4>📍 Info DANA</h4>
        <p><strong>Nomor:</strong> 081234567890</p>
        <p><strong>Atas Nama:</strong> Iron House Gym</p>
      </div>

      <div class="form-group">
        <label for="nomor_rekening" class="required-label">Nomor Rekening/HP Pengirim</label>
        <input type="text" id="nomor_rekening" name="nomor_rekening" placeholder="Contoh: 1234567890" required 
               pattern="[0-9]+" minlength="8" maxlength="20" 
               oninput="this.value = this.value.replace(/[^0-9]/g, ''); validateForm()">
        <span class="error-text" id="error-rekening">Nomor rekening wajib diisi (8-20 digit angka)</span>
      </div>

      <div class="form-group">
        <label for="nama_pemilik" class="required-label">Nama Pemilik Rekening</label>
        <input type="text" id="nama_pemilik" name="nama_pemilik" placeholder="Sesuai rekening pengirim" required 
               minlength="3" maxlength="100" oninput="validateForm()">
        <span class="error-text" id="error-nama">Nama pemilik wajib diisi (minimal 3 karakter)</span>
      </div>

      <div class="form-group">
        <label class="required-label">Upload Bukti Transfer</label>
        <div class="file-upload" onclick="document.getElementById('bukti_transfer').click()">
          <input type="file" id="bukti_transfer" name="bukti_transfer" accept="image/jpeg,image/jpg,image/png,image/gif" required onchange="validateAndPreviewFile(this)">
          <label for="bukti_transfer" class="file-upload-label">
            📤 Klik untuk upload bukti transfer<br>
            <small style="color: #999;">Format: JPG, PNG, GIF | Max: 2MB | Min: 300x300px</small>
          </label>
        </div>
        
        <div id="error-message" class="error-message"></div>
        <span class="error-text" id="error-file">Bukti transfer wajib diupload</span>
        <div id="file-info" class="file-info"></div>
        <div id="file-preview" class="file-preview">
          <img id="preview-image" src="" alt="Preview">
          <p id="preview-info"></p>
        </div>
      </div>

      <button type="submit" class="btn-submit" id="submit-btn" disabled>Konfirmasi Pembayaran</button>
      <a href="member_dashboard.php" class="btn-cancel">Batalkan</a>
    </form>
  </div>
</div>

<script>
// State untuk tracking validasi
let isFileValid = false;
let isFormValid = false;

function showBankInfo(metode) {
  // Hide all bank info
  document.querySelectorAll('.bank-info').forEach(el => el.classList.remove('active'));
  
  // Show selected bank info
  if (metode === 'BCA') document.getElementById('bank-bca').classList.add('active');
  if (metode === 'Mandiri') document.getElementById('bank-mandiri').classList.add('active');
  if (metode === 'BNI') document.getElementById('bank-bni').classList.add('active');
  if (metode === 'BRI') document.getElementById('bank-bri').classList.add('active');
  if (metode === 'GoPay') document.getElementById('bank-gopay').classList.add('active');
  if (metode === 'OVO') document.getElementById('bank-ovo').classList.add('active');
  if (metode === 'DANA') document.getElementById('bank-dana').classList.add('active');
}

function validateForm() {
  const metode = document.getElementById('metode_pembayaran');
  const rekening = document.getElementById('nomor_rekening');
  const nama = document.getElementById('nama_pemilik');
  const submitBtn = document.getElementById('submit-btn');
  
  let isValid = true;
  
  // Validasi Metode Pembayaran
  if (!metode.value) {
    metode.classList.add('error');
    document.getElementById('error-metode').classList.add('show');
    isValid = false;
  } else {
    metode.classList.remove('error');
    document.getElementById('error-metode').classList.remove('show');
  }
  
  // Validasi Nomor Rekening
  if (!rekening.value || rekening.value.length < 8) {
    rekening.classList.add('error');
    document.getElementById('error-rekening').classList.add('show');
    isValid = false;
  } else {
    rekening.classList.remove('error');
    document.getElementById('error-rekening').classList.remove('show');
  }
  
  // Validasi Nama Pemilik
  if (!nama.value || nama.value.length < 3) {
    nama.classList.add('error');
    document.getElementById('error-nama').classList.add('show');
    isValid = false;
  } else {
    nama.classList.remove('error');
    document.getElementById('error-nama').classList.remove('show');
  }
  
  // Validasi File Upload
  if (!isFileValid) {
    document.getElementById('error-file').classList.add('show');
    isValid = false;
  } else {
    document.getElementById('error-file').classList.remove('show');
  }
  
  isFormValid = isValid;
  
  // Enable/Disable submit button
  submitBtn.disabled = !isValid;
  
  return isValid;
}

function validateAndPreviewFile(input) {
  const errorDiv = document.getElementById('error-message');
  const fileInfoDiv = document.getElementById('file-info');
  const previewDiv = document.getElementById('file-preview');
  const previewImage = document.getElementById('preview-image');
  const previewInfo = document.getElementById('preview-info');
  
  // Reset
  errorDiv.style.display = 'none';
  errorDiv.textContent = '';
  fileInfoDiv.style.display = 'none';
  previewDiv.style.display = 'none';
  isFileValid = false;
  
  const file = input.files[0];
  
  if (!file) {
    validateForm();
    return;
  }
  
  // Validasi 1: Tipe File
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
  if (!allowedTypes.includes(file.type)) {
    showError('❌ Format file tidak valid! Gunakan JPG, PNG, atau GIF.');
    input.value = '';
    validateForm();
    return;
  }
  
  // Validasi 2: Ukuran File (Max 2MB)
  const maxSize = 2 * 1024 * 1024; // 2MB in bytes
  if (file.size > maxSize) {
    const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
    showError(`❌ Ukuran file terlalu besar! (${sizeMB}MB). Maksimal 2MB.`);
    input.value = '';
    validateForm();
    return;
  }
  
  // Show file info
  const sizeKB = (file.size / 1024).toFixed(2);
  fileInfoDiv.innerHTML = `📄 ${file.name} (${sizeKB} KB)`;
  fileInfoDiv.style.display = 'block';
  
  // Preview & Validasi Dimensi
  const reader = new FileReader();
  reader.onload = function(e) {
    const img = new Image();
    img.onload = function() {
      // Validasi 3: Dimensi Minimum
      if (img.width < 300 || img.height < 300) {
        showError(`❌ Resolusi gambar terlalu kecil! (${img.width}x${img.height}px). Minimal 300x300px agar bukti transfer terlihat jelas.`);
        input.value = '';
        isFileValid = false;
        fileInfoDiv.style.display = 'none';
        validateForm();
        return;
      }
      
      // Show preview
      previewImage.src = e.target.result;
      previewInfo.textContent = `✅ Resolusi: ${img.width}x${img.height}px - Siap diupload!`;
      previewDiv.style.display = 'block';
      isFileValid = true;
      
      showSuccess(`✅ File valid! Siap untuk diupload.`);
      validateForm();
    };
    img.src = e.target.result;
  };
  reader.readAsDataURL(file);
}

function showError(message) {
  const errorDiv = document.getElementById('error-message');
  errorDiv.textContent = message;
  errorDiv.style.display = 'block';
}

function showSuccess(message) {
  const fileInfoDiv = document.getElementById('file-info');
  fileInfoDiv.innerHTML = message;
  fileInfoDiv.style.display = 'block';
  fileInfoDiv.style.background = '#d4edda';
  fileInfoDiv.style.color = '#155724';
  fileInfoDiv.style.borderLeft = '4px solid #28a745';
}

// Validasi form sebelum submit
document.querySelector('form').addEventListener('submit', function(e) {
  e.preventDefault();
  
  // Final validation
  if (!validateForm()) {
    // Scroll ke field pertama yang error
    const firstError = document.querySelector('.error');
    if (firstError) {
      firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
      firstError.focus();
    }
    
    alert('⚠️ Mohon lengkapi semua field yang wajib diisi!');
    return false;
  }
  
  // Validasi file
  const fileInput = document.getElementById('bukti_transfer');
  if (!fileInput.files || !fileInput.files[0]) {
    alert('⚠️ Mohon upload bukti transfer terlebih dahulu!');
    return false;
  }
  
  // Konfirmasi submit
  const metode = document.getElementById('metode_pembayaran').value;
  const rekening = document.getElementById('nomor_rekening').value;
  const nama = document.getElementById('nama_pemilik').value;
  const fileName = fileInput.files[0].name;
  
  const confirmMessage = 
    '🔍 KONFIRMASI DATA PEMBAYARAN\n\n' +
    '💳 Metode: ' + metode + '\n' +
    '🔢 No. Rekening: ' + rekening + '\n' +
    '👤 Nama: ' + nama + '\n' +
    '📄 Bukti: ' + fileName + '\n\n' +
    'Apakah data sudah benar?';
  
  if (!confirm(confirmMessage)) {
    return false;
  }
  
  // Show loading
  const submitBtn = document.getElementById('submit-btn');
  submitBtn.disabled = true;
  submitBtn.textContent = '⏳ Memproses Pembayaran...';
  
  // Submit form
  this.submit();
});

// Real-time validation saat user mengetik
document.addEventListener('DOMContentLoaded', function() {
  const metode = document.getElementById('metode_pembayaran');
  const rekening = document.getElementById('nomor_rekening');
  const nama = document.getElementById('nama_pemilik');
  
  metode.addEventListener('change', validateForm);
  rekening.addEventListener('input', validateForm);
  nama.addEventListener('input', validateForm);
  
  // Initial validation
  validateForm();
});
</script>

</body>
</html>
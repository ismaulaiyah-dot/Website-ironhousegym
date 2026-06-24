<?php
session_start();
include "koneksi.php";

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: member_dashboard.php");
    exit;
}

// Ambil data dari form
$booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
$member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
$jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
$metode_pembayaran = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);
$nomor_rekening = mysqli_real_escape_string($conn, $_POST['nomor_rekening']);
$nama_pemilik = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);

// Validasi data
$errors = [];

if (empty($booking_id)) $errors[] = "Booking ID tidak valid";
if (empty($member_id)) $errors[] = "Member ID tidak valid";
if (empty($jumlah) || $jumlah <= 0) $errors[] = "Jumlah pembayaran tidak valid";
if (empty($metode_pembayaran)) $errors[] = "Metode pembayaran wajib dipilih";
if (empty($nomor_rekening) || strlen($nomor_rekening) < 8) $errors[] = "Nomor rekening minimal 8 digit";
if (empty($nama_pemilik) || strlen($nama_pemilik) < 3) $errors[] = "Nama pemilik minimal 3 karakter";

// Cek apakah booking exists
$cek_booking = mysqli_query($conn, "SELECT * FROM class_bookings WHERE id='$booking_id' AND member_id='$member_id'");
if (mysqli_num_rows($cek_booking) == 0) {
    $errors[] = "Booking tidak ditemukan";
}

// Cek apakah sudah dibayar
$cek_payment = mysqli_query($conn, "SELECT * FROM payments WHERE booking_id='$booking_id'");
if (mysqli_num_rows($cek_payment) > 0) {
    $errors[] = "Booking ini sudah dibayar";
}

// Handle Upload Bukti Transfer
$bukti_transfer = '';
$upload_dir = 'uploads/payments/';

if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['bukti_transfer'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_type = $file['type'];
    
    // Validasi tipe file
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    if (!in_array($file_type, $allowed_types)) {
        $errors[] = "Format file tidak valid. Gunakan JPG, PNG, atau GIF";
    }
    
    // Validasi ukuran file (max 2MB)
    $max_size = 2 * 1024 * 1024; // 2MB
    if ($file_size > $max_size) {
        $errors[] = "Ukuran file terlalu besar. Maksimal 2MB";
    }
    
    // Validasi dimensi gambar (min 300x300px)
    $image_info = getimagesize($file_tmp);
    if ($image_info !== false) {
        $width = $image_info[0];
        $height = $image_info[1];
        
        if ($width < 300 || $height < 300) {
            $errors[] = "Resolusi gambar minimal 300x300 piksel";
        }
    } else {
        $errors[] = "File bukan gambar yang valid";
    }
    
    // Jika tidak ada error, upload file
    if (empty($errors)) {
        // Buat nama file unik
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_file_name = 'payment_' . $booking_id . '_' . time() . '.' . $file_ext;
        
        // Buat folder jika belum ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $upload_path = $upload_dir . $new_file_name;
        
        // Upload file
        if (move_uploaded_file($file_tmp, $upload_path)) {
            $bukti_transfer = $new_file_name;
        } else {
            $errors[] = "Gagal mengupload file";
        }
    }
} else {
    $errors[] = "Bukti transfer wajib diupload";
}

// Jika ada error, redirect kembali dengan pesan error
if (!empty($errors)) {
    $error_message = implode(", ", $errors);
    echo "<script>
            alert('Error: $error_message');
            window.history.back();
          </script>";
    exit;
}

// Insert payment ke database
$tanggal_bayar = date('Y-m-d H:i:s');

// Query INSERT - menggunakan 'status' (standar)
$query_insert = "INSERT INTO payments (booking_id, member_id, jumlah, metode_pembayaran, nomor_rekening, nama_pemilik, bukti_transfer, tanggal_bayar, status) 
                 VALUES ('$booking_id', '$member_id', '$jumlah', '$metode_pembayaran', '$nomor_rekening', '$nama_pemilik', '$bukti_transfer', '$tanggal_bayar', 'pending')";

if (mysqli_query($conn, $query_insert)) {
    $payment_id = mysqli_insert_id($conn);
    
    // Update status booking menjadi 'pending' (menunggu verifikasi payment)
    mysqli_query($conn, "UPDATE class_bookings SET status='pending' WHERE id='$booking_id'");
    
    echo "<script>
            alert('✅ Pembayaran berhasil disubmit!\\n\\nPembayaran Anda sedang dalam proses verifikasi oleh admin.\\nAnda akan menerima notifikasi setelah pembayaran diverifikasi.');
            window.location='member_dashboard.php';
          </script>";
} else {
    // Hapus file yang sudah diupload jika insert gagal
    if (!empty($bukti_transfer) && file_exists($upload_dir . $bukti_transfer)) {
        unlink($upload_dir . $bukti_transfer);
    }
    
    $error = mysqli_error($conn);
    echo "<script>
            alert('❌ Gagal menyimpan pembayaran: $error');
            window.history.back();
          </script>";
}

mysqli_close($conn);
?>
<?php
// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Jangan tampilkan error di output (bisa merusak JSON)
ini_set('log_errors', 1);

// Start output buffering untuk mencegah output sebelum JSON
ob_start();

// Include koneksi database
include "koneksi.php";

// Set header untuk JSON response
header('Content-Type: application/json');

try {
    // Cek metode request
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Log untuk debugging
    error_log("POST data: " . print_r($_POST, true));

    // Cek apakah data POST ada
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['subject']) || empty($_POST['message'])) {
        throw new Exception('Semua field harus diisi');
    }

    // Ambil data dari POST
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    // Validasi server-side
    $errors = [];

    // Validasi nama
    if (strlen($name) < 3) {
        $errors[] = 'Nama lengkap minimal 3 karakter';
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    }

    // Validasi subject
    if (strlen($subject) < 5) {
        $errors[] = 'Subjek minimal 5 karakter';
    }

    // Validasi message
    if (strlen($message) < 10) {
        $errors[] = 'Pesan minimal 10 karakter';
    }

    // Jika ada error
    if (!empty($errors)) {
        throw new Exception(implode(', ', $errors));
    }

    // Cek koneksi database
    if (!$conn) {
        throw new Exception('Koneksi database gagal');
    }

    // Insert ke database
    $query = "INSERT INTO contact_messages (name, email, subject, message, status, created_at) 
              VALUES ('$name', '$email', '$subject', '$message', 'new', NOW())";

    error_log("Query: " . $query);

    if (mysqli_query($conn, $query)) {
        $response = [
            'success' => true,
            'message' => 'Pesan berhasil dikirim! Terima kasih telah menghubungi kami.',
            'id' => mysqli_insert_id($conn)
        ];
    } else {
        throw new Exception('Gagal menyimpan pesan: ' . mysqli_error($conn));
    }

} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
    error_log("Error: " . $e->getMessage());
}

// Clear output buffer
ob_end_clean();

// Output JSON
echo json_encode($response);

// Close connection
if (isset($conn)) {
    mysqli_close($conn);
}
?>
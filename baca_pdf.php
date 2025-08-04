<?php
// baca_pdf.php
// File ini berfungsi untuk mengambil file PDF dari server
// dan menampilkannya di browser.

// Sertakan file koneksi database
require_once 'koneksi.php';

// Pastikan parameter 'id' ada di URL dan merupakan angka
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID buku tidak valid.");
}

$id_buku = $_GET['id'];

// --- Menggunakan Prepared Statements untuk mencegah SQL Injection ---
// Query untuk mengambil nama file PDF dari database
$query_pdf = "SELECT file_pdf FROM buku WHERE id_buku = ?";
$stmt_pdf = $conn->prepare($query_pdf);

// Periksa apakah statement berhasil disiapkan
if ($stmt_pdf === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt_pdf->bind_param("i", $id_buku);
$stmt_pdf->execute();
$result_pdf = $stmt_pdf->get_result();
$buku = $result_pdf->fetch_assoc();

if (!$buku || empty($buku['file_pdf'])) {
    // Tampilkan pesan error jika buku atau file PDF tidak ditemukan
    die("File PDF untuk buku ini tidak ditemukan.");
}

// Lokasi folder tempat file PDF disimpan
// Asumsi folder PDF ada di 'assets/pdfs/'
$file_path = 'assets/pdfs/' . $buku['file_pdf'];

// Periksa apakah file benar-benar ada di server
if (!file_exists($file_path)) {
    die("File PDF '{$buku['file_pdf']}' tidak ditemukan di server.");
}

// Menetapkan header agar browser menampilkannya sebagai PDF
header('Content-type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
header('Content-Transfer-Encoding: binary');
header('Accept-Ranges: bytes');

// Membaca file dan mengirimkannya ke output browser
// '@' digunakan untuk menekan peringatan (warning) jika terjadi error,
// karena header sudah dikirim dan tidak bisa diubah.
@readfile($file_path);

// Tutup koneksi
$stmt_pdf->close();
$conn->close();
exit;
?>

<?php
// koneksi.php
// File ini bertanggung jawab untuk membuat koneksi ke database.
// File lain akan menyertakan (include) file ini agar tidak perlu menulis ulang kode koneksi.

// Informasi koneksi database
$db_host = 'localhost';
$db_port = 3307;
$db_user = 'root';
$db_pass = '';
$db_name = 'pinjambuku';

// Membuat koneksi ke database
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

// Cek koneksi, jika gagal tampilkan pesan error
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
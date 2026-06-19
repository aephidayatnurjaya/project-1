<?php
// Konfigurasi Database
$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan jika tidak ada password di XAMPP/MariaDB
$db   = "sagalalada_db"; // Pastikan nama database sesuai dengan gambar phpMyAdmin Anda

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset agar karakter khusus (seperti emoji/karakter non-latin) tidak error
mysqli_set_charset($conn, "utf8mb4");
?>
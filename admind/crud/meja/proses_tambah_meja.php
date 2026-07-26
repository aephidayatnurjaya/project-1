<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';
include 'phpqrcode/qrlib.php';

if (isset($_POST['simpan'])) {

    $nomor_meja = trim($_POST['nomor_meja']);

    if (empty($nomor_meja)) {
        die("Nomor meja tidak boleh kosong.");
    }

    // Cek apakah ekstensi GD aktif sebelum lanjut generate QR
    if (!function_exists('imagecreatetruecolor')) {
        die("Ekstensi GD belum aktif di PHP. Aktifkan dulu di php.ini lalu restart Apache.");
    }

    // Gunakan prepared statement untuk mencegah SQL Injection
    $query = "INSERT INTO meja (nomor_meja) VALUES (?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $nomor_meja);

    if (mysqli_stmt_execute($stmt)) {

        $id_meja = mysqli_insert_id($conn);
        $nama_file = 'qr_meja_' . $id_meja . '.png';
        $folder_simpan = 'temp_qr/';

        if (!file_exists($folder_simpan)) {
            mkdir($folder_simpan, 0777, true);
        }

        $isi_qr = "http://localhost/project1/pelanggan/menu.php?jenis=dinein&meja=" . urlencode($nomor_meja);
        $path_qr = $folder_simpan . $nama_file;

        try {
            QRcode::png($isi_qr, $path_qr, QR_ECLEVEL_L, 10);
        } catch (Throwable $e) {
            die("Gagal membuat QR Code: " . $e->getMessage());
        }

        if (!file_exists($path_qr)) {
            die("File QR gagal disimpan. Periksa permission folder 'temp_qr/'.");
        }

        // Update data QR ke database, juga pakai prepared statement
        $update_query = "UPDATE meja SET url_qr = ?, gambar_qr = ? WHERE id_meja = ?";
        $update_stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($update_stmt, "ssi", $isi_qr, $path_qr, $id_meja);
        mysqli_stmt_execute($update_stmt);
        mysqli_stmt_close($update_stmt);

        mysqli_stmt_close($stmt);

        header("Location: index_meja.php");
        exit();

    } else {
        echo "Gagal menyimpan data meja: " . mysqli_error($conn);
        mysqli_stmt_close($stmt);
    }

} else {
    echo "Permintaan tidak valid.";
}

ob_end_flush();
?>
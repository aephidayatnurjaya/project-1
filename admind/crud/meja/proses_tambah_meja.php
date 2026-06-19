<?php
ob_start(); // Tambahkan ini di baris pertama
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';
include 'phpqrcode/qrlib.php'; 

if (isset($_POST['simpan'])) {
    $nomor_meja = $_POST['nomor_meja'];
    
    $query = "INSERT INTO meja (nomor_meja) VALUES ('$nomor_meja')";
    
    if (mysqli_query($conn, $query)) {
        $id_meja = mysqli_insert_id($conn);
        $nama_file = 'qr_meja_' . $id_meja . '.png';
        $folder_simpan = 'temp_qr/';
        
        if (!file_exists($folder_simpan)) {
            mkdir($folder_simpan, 0777, true);
        }
        
        $isi_qr = "http://localhost/project1/pelanggan/menu.php?jenis=dinein&meja=" . $nomor_meja;
        QRcode::png($isi_qr, $folder_simpan . $nama_file, QR_ECLEVEL_L, 10);
        
        $path_qr = $folder_simpan . $nama_file;
        mysqli_query($conn, "UPDATE meja SET url_qr='$isi_qr', gambar_qr='$path_qr' WHERE id_meja='$id_meja'");
        
        header("Location: index_meja.php");
        exit();
    }
}
ob_end_flush(); // Tambahkan ini di baris terakhir
?>
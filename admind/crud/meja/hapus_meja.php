<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 1. Hapus dulu data pesanan yang menggunakan meja tersebut
    mysqli_query($conn, "DELETE FROM pesanan WHERE id_meja = '$id'");
    
    // 2. Baru kemudian hapus mejanya
    $query = "DELETE FROM meja WHERE id_meja = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Meja dan data terkait berhasil dihapus!'); window.location='index_meja.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
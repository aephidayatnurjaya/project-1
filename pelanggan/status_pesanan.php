<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID Pesanan tidak ditemukan.");
}

$id_pesanan = mysqli_real_escape_string($conn, $_GET['id']);

$query = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id_pesanan'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pesanan tidak ada di database.");
}

$status           = $data['status_pesanan']; 
$metode_bayar     = isset($data['metode_pembayaran']) ? strtolower($data['metode_pembayaran']) : 'tunai';
$nomor_pesanan_db = $data['nomor_pesanan'];
$jenis_pesanan    = $data['jenis_pesanan'] ?? 'dinein';
$tanggal_preorder = $data['tanggal_preorder'] ?? null;
$jam_preorder     = $data['jam_preorder'] ?? null;

$jadwal_preorder = '';
if ($tanggal_preorder && $jam_preorder) {
    $hari   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $ts     = strtotime($tanggal_preorder);
    $jadwal_preorder = $hari[date('w',$ts)] . ', ' . date('d',$ts) . ' ' . $bulan[(int)date('m',$ts)] . ' ' . date('Y',$ts) . ' pukul ' . substr($jam_preorder,0,5) . ' WIB';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - SagalaLada</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { min-height:100vh; display:flex; justify-content:center; align-items:center; background:#f5f5f5; }

        .status-card {
            width:350px; background:white; border-radius:25px;
            padding:40px 25px; text-align:center;
            box-shadow:0 10px 30px rgba(0,0,0,0.08); transition:all 0.5s ease;
        }
        .order-id { font-size:13px; color:#bbb; margin-bottom:30px; letter-spacing:1px; }

        /* Icon */
        .check-icon {
            width:80px; height:80px; margin:auto; border-radius:50%;
            background:#22c55e; display:flex; justify-content:center;
            align-items:center; color:white; font-size:35px; animation:pop .4s ease;
        }
        .bg-gold   { background:#f59e0b !important; }
        .bg-maroon { background:#8b1e2d !important; }
        .bg-blue   { background:#3b82f6 !important; }
        @keyframes pop  { from { transform:scale(0); } to { transform:scale(1); } }

        /* Loader */
        .loader {
            width:60px; height:60px; border:5px solid #f3f3f3;
            border-top:5px solid #8b1e2d; border-radius:50%;
            margin:auto; animation:spin 1s linear infinite;
        }
        @keyframes spin { 100% { transform:rotate(360deg); } }

        h2 { margin-top:25px; margin-bottom:10px; color:#222; font-size:22px; }
        p  { color:#777; line-height:1.5; font-size:14px; margin-bottom:20px; }

        /* Jadwal box */
        .jadwal-box {
            background:#eff6ff; border:1px solid #3b82f6; border-radius:12px;
            padding:12px 16px; margin:10px 0 20px; font-size:13px; color:#1e40af;
        }
        .jadwal-box i { margin-right:6px; }

        /* Tombol utama */
        .btn-dashboard {
            display:inline-block; padding:12px 25px; background:#8b1e2d;
            color:white; text-decoration:none; border-radius:50px;
            font-weight:600; font-size:13px; transition:0.3s;
        }
        .btn-dashboard:hover { background:#6d1723; transform:scale(1.05); }
    </style>
</head>
<body>

<div class="status-card" id="statusCard"></div>

<script>
const statusCard     = document.getElementById('statusCard');

let currentStatus    = '';
const idPesanan      = "<?= $id_pesanan ?>";
const nomorPesanan   = "<?= $nomor_pesanan_db ?>";
const metodeBayar    = "<?= $metode_bayar ?>";
const jenisPesanan   = "<?= $jenis_pesanan ?>";
const jadwalPreorder = "<?= $jadwal_preorder ?>";

/* ── Render Status ── */
function renderStatus(status) {
    status = status ? status.toLowerCase().trim() : '';
    if (status === currentStatus) return;
    currentStatus = status;

    const displayID = '#' + nomorPesanan;

    const jadwalHtml = (jenisPesanan === 'preorder' && jadwalPreorder)
        ? `<div class="jadwal-box"><i class="fa-solid fa-calendar-clock"></i>Jadwal Ambil: <strong>${jadwalPreorder}</strong></div>`
        : '';

    /* ── PENDING ── */
    if (status === 'pending') {
        let ikonHtml  = '';
        let judul     = '';
        let pesanTeks = '';

        if (jenisPesanan === 'preorder') {
            ikonHtml  = `<div class="check-icon bg-blue"><i class="fa-solid fa-calendar-check"></i></div>`;
            judul     = 'Pre-Order Diterima';
            pesanTeks = metodeBayar === 'qris'
                ? `Bukti pembayaran QRIS untuk pre-order ${displayID} telah dikirim. Admin akan memverifikasi pembayaran Anda segera.`
                : `Pre-order ${displayID} berhasil dibuat. Silakan lakukan pembayaran ke kasir saat mengambil pesanan.`;
        } else if (metodeBayar === 'qris') {
            ikonHtml  = `<div class="check-icon bg-gold"><i class="fa-solid fa-clock-rotate-left"></i></div>`;
            judul     = 'Menunggu Konfirmasi Pembayaran';
            pesanTeks = `Bukti pembayaran QRIS untuk pesanan ${displayID} telah dikirim. Mohon tunggu, admin sedang memverifikasi pembayaran Anda.`;
        } else {
            ikonHtml  = `<div class="check-icon bg-gold"><i class="fa-solid fa-money-bill-wave"></i></div>`;
            judul     = 'Menunggu Pembayaran';
            pesanTeks = `Pesanan ${displayID} berhasil dibuat. Silakan lakukan pembayaran ke kasir agar pesanan dapat diproses.`;
        }

        statusCard.innerHTML = `
            <div class="order-id">PESANAN ${displayID}</div>
            ${ikonHtml}
            <h2>${judul}</h2>
            ${jadwalHtml}
            <p>${pesanTeks}</p>
        `;

    /* ── DIBAYAR ── */
    } else if (status === 'dibayar') {
        const pesanTeks = jenisPesanan === 'preorder'
            ? `Pembayaran pre-order ${displayID} telah dikonfirmasi. Pesanan Anda akan disiapkan sesuai jadwal.`
            : `Terima kasih. Pembayaran untuk ${displayID} telah dikonfirmasi dan pesanan akan segera diproses oleh dapur.`;

        statusCard.innerHTML = `
            <div class="order-id">PESANAN ${displayID}</div>
            <div class="check-icon bg-maroon"><i class="fa-solid fa-check"></i></div>
            <h2>Pembayaran ${jenisPesanan === 'preorder' ? 'Dikonfirmasi' : 'Berhasil'}</h2>
            ${jadwalHtml}
            <p>${pesanTeks}</p>
        `;

    /* ── DIPROSES ── */
    } else if (status === 'diproses') {
        const pesanTeks = jenisPesanan === 'preorder'
            ? `Pesanan pre-order ${displayID} sedang disiapkan oleh dapur sesuai jadwal yang ditentukan.`
            : `Pesanan ${displayID} sedang disiapkan. Koki kami sedang menyiapkan pesanan Anda. Mohon tunggu sebentar.`;

        statusCard.innerHTML = `
            <div class="order-id">PESANAN ${displayID}</div>
            <div class="loader"></div>
            <h2>${jenisPesanan === 'preorder' ? 'Pre-Order Sedang Disiapkan' : 'Pesanan Sedang Dibuat'}</h2>
            ${jadwalHtml}
            <p>${pesanTeks}</p>
        `;

    /* ── SELESAI ── */
    } else if (status === 'selesai') {
        const ikonHtml  = jenisPesanan === 'preorder'
            ? `<div class="check-icon bg-gold"><i class="fa-solid fa-bag-shopping"></i></div>`
            : `<div class="check-icon bg-gold"><i class="fa-solid fa-utensils"></i></div>`;
        const judul     = jenisPesanan === 'preorder' ? 'Pre-Order Siap Diambil!' : 'Pesanan Siap!';
        const pesanTeks = jenisPesanan === 'preorder'
            ? `Pesanan pre-order ${displayID} sudah selesai disiapkan dan siap untuk diambil. Terima kasih sudah memesan! 😊`
            : `Pesanan ${displayID} Anda sudah selesai dibuat dan siap disajikan. Selamat menikmati 😊`;

        statusCard.innerHTML = `
            <div class="order-id">PESANAN ${displayID}</div>
            ${ikonHtml}
            <h2>${judul}</h2>
            <p>${pesanTeks}</p>
            <a href="../index.php" class="btn-dashboard"><i class="fa-solid fa-house"></i> Kembali ke Beranda</a>
        `;

    /* ── DIBATALKAN ── */
    } else if (status === 'dibatalkan') {
        statusCard.innerHTML = `
            <div class="order-id">PESANAN ${displayID}</div>
            <div class="check-icon" style="background:#ef4444;"><i class="fa-solid fa-xmark"></i></div>
            <h2>Pesanan Dibatalkan</h2>
            <p>Pesanan ${displayID} ini telah dibatalkan. Jika terjadi kesalahan silakan hubungi kasir.</p>
            <a href="menu.php" class="btn-dashboard" style="background:#444;"><i class="fa-solid fa-rotate-left"></i> Pesan Lagi</a>
        `;

    /* ── FALLBACK ── */
    } else {
        statusCard.innerHTML = `
            <div class="order-id">MENYINKRONKAN...</div>
            <div class="loader"></div>
            <h2>Memperbarui Status</h2>
            <p>Mohon tunggu sebentar...</p>
        `;
    }
}

renderStatus("<?= $status ?>");

const autoCheck = setInterval(() => {
    if (currentStatus === 'selesai' || currentStatus === 'dibatalkan') {
        clearInterval(autoCheck);
        return;
    }
    fetch('cek_status.php?id=' + idPesanan)
        .then(res => res.text())
        .then(data => { if (data.trim() !== '') renderStatus(data); })
        .catch(err => console.log('Gagal sinkron status:', err));
}, 3000);
</script>

</body>
</html>
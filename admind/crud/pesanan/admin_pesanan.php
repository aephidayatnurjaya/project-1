<?php
include "koneksi.php";
require_once __DIR__ . '/../../middleware/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Pesanan Aktif</title>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="../../asset/style_sidebar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Poppins', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f5f2;
            min-height: 100vh;
            margin: 0;
        }

        .main-content { margin-left: 260px; padding: 25px; }

        /* ========================= PAGE HEADER ========================= */
        .page-header {
            background: linear-gradient(135deg, #7d0a0a, #a31621);
            padding: 20px 25px;
            border-radius: 18px;
            margin-bottom: 25px;
            color: white;
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
        }
        .page-header h1 { margin:0; font-size:24px; font-weight:600; }
        .page-header p  { margin-top:6px; opacity:.9; font-size:14px; color:rgba(255,255,255,.85); }

        /* ========================= SUMMARY GRID ========================= */
        .summary-grid {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        .summary-card {
            min-height: 110px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,.06);
        }
        .summary-icon {
            width: 64px; height: 64px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            background: #fdf1f1;
        }
        .summary-icon svg { width:28px; height:28px; }
        .summary-icon.preorder-icon { background: #ede9fe; }
        .summary-icon.preorder-icon svg { stroke: #5b21b6; }
        .summary-card span  { font-size:13px; font-weight:600; color:#64748b; }
        .summary-card h3    { margin-top:4px; font-size:28px; line-height:1.1; font-weight:700; color:#7d0a0a; }
        .summary-card small { font-size:13px; color:#94a3b8; }

        /* ========================= FILTER BAR ========================= */
        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .filter-group { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
        .filter-bar input,
        .filter-bar select {
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            font-family: 'Poppins', sans-serif;
        }
        .filter-bar input   { min-width: 250px; }
        .filter-bar select  { min-width: 200px; }
        .filter-bar input:focus,
        .filter-bar select:focus {
            border-color: #8b1e2d;
            box-shadow: 0 0 0 3px rgba(139,30,45,.1);
        }

        /* ========================= TABLE ========================= */
        .table-wrapper {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }
        table { border-collapse:collapse; width:100%; background:white; }
        tbody tr { transition: background 0.2s ease; }
        tbody tr:hover { background: #f9fafb; }
        th, td { padding:12px; text-align:left; border-right:1px solid #ddd; }
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }
        th {
            background: rgba(139,30,45,.92);
            backdrop-filter: blur(10px);
            color: #fff;
            padding: 22px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            border-right: 1px solid rgba(255,255,255,.15);
        }

        /* ========================= PESANAN INFO ========================= */
        .pesanan-info       { display:flex; align-items:center; gap:15px; }
        .pelanggan-icon {
            width:55px; height:55px; border-radius:50%;
            background:#fdf2f2; color:#8b1e2d;
            display:flex; justify-content:center; align-items:center; flex-shrink:0;
        }
        .pelanggan-icon svg { width:24px; height:24px; stroke:#8b1e2d; }
        .nomor-pesanan      { font-size:20px; font-weight:600; color:#8b1e2d; margin-bottom:1.2px; display:block; }
        .nama-pelanggan     { font-size:16px; color:#111; }
        .total-harga        { font-size:16px; font-weight:600; color:#7a1a26; }

        /* ========================= TIPE BADGE ========================= */
        .tipe-badge {
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .tipe-badge.delivery  { background:#e0f2fe; color:#0369a1; }
        .tipe-badge.dinein    { background:#d1fae5; color:#065f46; }
        .tipe-badge.takeaway  { background:#fef3c7; color:#92400e; }
        .tipe-badge.preorder  { background:#ede9fe; color:#5b21b6; }

        .preorder-info {
            font-size: 11px;
            color: #6b7280;
            margin-top: 5px;
            line-height: 1.6;
        }
        .preorder-info span {
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        /* ========================= METODE BADGE ========================= */
        .metode-badge {
            display: inline-block;
            padding: 5px 10px;
            background: #f3f4f6;
            color: #1f2937;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .metode-badge.qris { background:#e0f2fe; color:#0369a1; }

        /* ========================= STATUS BADGE ========================= */
        .status-badge {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }
        .pending    { background:#fff3cd; color:#856404; }
        .dibayar    { background:#c3e6cb; color:#155724; border:1px solid green; }
        .diproses   { background:#b8daff; color:#004085; }
        .selesai    { background:#d4edda; color:#155724; }
        .preorder   { background:#ede9fe; color:#5b21b6; }

        /* ========================= AKSI BUTTONS ========================= */
        .aksi-group { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
        .aksi-group button,
        .aksi-group a {
            padding: 6px 12px;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 999px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            border: 1px solid transparent;
            transition: 0.2s ease;
            white-space: nowrap;
        }
        .btn-detail  { color:#334155; background:#eef2f7; border:1px solid #d6dee8; }
        .btn-detail:hover { background:#e2e8f0; }
        .btn-bukti   { color:#d35400; background:#fff1e6; border:1px solid #ffd2b3; }
        .btn-bukti:hover { background:#ffe1cc; }
        .btn-bayar   { color:#1e40af; background:#e8f0ff; border:1px solid #b6ccff; }
        .btn-bayar:hover { background:#d6e4ff; }
        .btn-proses  { color:#5b21b6; background:#f1e9ff; border:1px solid #d8c2ff; }
        .btn-proses:hover { background:#e6dbff; }
        .btn-selesai { color:#166534; background:#e6f7ed; border:1px solid #a7e3bf; }
        .btn-selesai:hover { background:#d1f2df; }
        .btn-konfirm-preorder { color:#5b21b6; background:#f1e9ff; border:1px solid #d8c2ff; font-weight:600; }
        .btn-konfirm-preorder:hover { background:#e6dbff; }

        /* ========================= TABLE FOOTER ========================= */
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            font-size: 14px;
            color: #6b7280;
        }
        .pagination { display:flex; align-items:center; gap:8px; }
        .page-btn,
        .page-number {
            width:38px; height:38px;
            display:flex; align-items:center; justify-content:center;
            border-radius:10px;
            text-decoration:none;
            border:1px solid #e5e7eb;
            background:white;
            color:#64748b;
            transition:.2s;
        }
        .page-number.active { background:#8b1e2d; color:white; border-color:#8b1e2d; }
        .page-btn.disabled  { pointer-events:none; opacity:.4; cursor:not-allowed; }

        /* ========================= MODAL BUKTI ========================= */
        .modal {
            display: none; position:fixed; z-index:9999;
            padding-top:50px; left:0; top:0; width:100%; height:100%;
            overflow:auto; background:rgba(0,0,0,.8); backdrop-filter:blur(5px);
        }
        .modal-content {
            margin:auto; display:block; width:80%; max-width:450px;
            border-radius:12px; animation:zoom .3s ease-in-out;
        }
        @keyframes zoom { from{transform:scale(0)} to{transform:scale(1)} }
        .close-modal {
            position:absolute; top:15px; right:35px;
            color:#f1f1f1; font-size:40px; font-weight:bold; cursor:pointer;
        }

        /* ========================= MODAL DETAIL ========================= */
        .modal-detail {
            display:none; position:fixed; inset:0; z-index:9998;
            background:rgba(0,0,0,.55);
            justify-content:center; align-items:center; padding:20px;
        }
        .modal-detail-content {
            width:100%; max-width:850px; max-height:90vh;
            overflow-y:auto; background:#fff;
            border-radius:18px; padding:0;
            box-shadow:0 15px 40px rgba(0,0,0,.15);
        }
        .modal-header-premium {
            background: linear-gradient(135deg, #7a1a26, #a32232);
            color:white; padding:18px 22px;
            display:flex; justify-content:space-between; align-items:center;
            border-radius: 18px 18px 0 0;
        }
        .modal-header-premium h3 { font-size:18px; font-weight:700; }
        .close-detail-modal { font-size:26px; cursor:pointer; color:rgba(255,255,255,.8); transition:.2s; }
        .close-detail-modal:hover { color:white; transform:scale(1.1); }

        /* ========================= DETAIL CARD ========================= */
        .detail-card {
            background:#f8fafc; border:1px solid #eef2f7;
            border-radius:14px; padding:16px; margin:14px 18px;
            box-shadow:0 4px 12px rgba(0,0,0,.04); transition:.2s;
        }
        .detail-card:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(0,0,0,.06); }
        .detail-card h4 {
            margin-bottom:12px; font-weight:700; position:relative;
            font-size:14px; letter-spacing:.5px; color:#374151;
        }
        .detail-card h4::after {
            content:""; display:block; margin-top:6px;
            height:1px; background:linear-gradient(to right,#e5e7eb,transparent);
        }

        /* Pre-order highlight card */
        .detail-card.preorder-card {
            background: #faf7ff;
            border: 1px solid #d8c2ff;
        }
        .detail-card.preorder-card h4 { color: #5b21b6; }

        .detail-row {
            display:flex; justify-content:space-between; align-items:center;
            padding:10px 0; border-bottom:1px dashed #e5e7eb; font-size:14px;
        }
        .detail-row span   { color:#6b7280; }
        .detail-row strong { color:#111827; font-weight:600; }

        /* ========================= CASH BOX ========================= */
        .cash-box {
            margin-top:12px; padding:14px;
            background:#fff7ed; border:1px solid #fed7aa; border-radius:12px;
        }
        .form-group { margin-top:15px; }
        .form-group label { display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#374151; }
        .form-group input {
            width:100%; padding:12px; border:1px solid #d1d5db;
            border-radius:10px; outline:none; font-family:'Poppins',sans-serif;
        }
        .form-group input:focus { border-color:#8b1e2d; box-shadow:0 0 0 3px rgba(139,30,45,.1); }

        /* ========================= MAP BOX ========================= */
        .map-box { margin-top:10px; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb; }
        #map-detail { height:280px; width:100%; }

        /* ========================= QRIS ========================= */
        .bukti-qris { width:100%; max-height:350px; object-fit:contain; border-radius:12px; border:1px solid #e5e7eb; }

        /* ========================= BTN MAPS ========================= */
        .btn-maps {
            background:#ea4335; color:white !important; text-decoration:none;
            margin-top:5px; display:inline-flex; align-items:center; justify-content:center;
            padding:10px 15px; border-radius:10px; font-weight:600; font-size:13px;
        }

        /* ========================= INVOICE ========================= */
 @media print {

    /* Hilangkan elemen yang tidak perlu */
    .modal-header-premium,
    .modal-footer,
    .btn-invoice,
    .btn-print,
    #section_preorder,
    #section_delivery,
    #section_qris,
    .detail-card:not(#section_invoice) {
        display: none !important;
    }

    /* Hilangkan background gelap modal */
    .modal-detail {
        background: white !important;
    }

    .modal-detail-content {
        position: static !important;
        overflow: visible !important;
        max-height: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        background: white !important;
    }

    /* Area invoice */
    #invoiceContainer {
        display: block !important;
        width: 80mm !important;
        margin: 0 auto !important;
    }

    @page {
        size: 80mm auto;
        margin: 0;
    }

    body {
        margin: 0;
        padding: 0;
        background: white;
    }
}

@media print {

    @page {
        size: 80mm auto;
        margin: 0;
    }

    body {
        margin: 0;
        padding: 0;
    }

    #invoiceContainer {
        width: 80mm;
    }
}
        .btn-invoice,
        .btn-print {
            padding:10px 15px; border:none; border-radius:10px;
            cursor:pointer; font-weight:600; margin-right:8px; font-family:'Poppins',sans-serif;
        }
        .btn-invoice { background:#e5e7eb; color:#111827; }
        .btn-print   { background:#22c55e; color:white; }

        /* ========================= MODAL FOOTER ========================= */
        .modal-footer {
            background:#f8fafc; padding:14px;
            border-top:1px solid #e5e7eb;
            display:flex; gap:10px; flex-wrap:wrap;
        }
        .modal-footer button {
            border-radius:10px; padding:10px 14px;
            font-weight:600; font-size:13px;
            transition:.2s; border:none; cursor:pointer; font-family:'Poppins',sans-serif;
        }
        .modal-footer button:hover { transform:translateY(-2px); opacity:.9; }
        .btn-setuju  { background:#22c55e; color:white; }
        .btn-tolak   { background:#dc2626; color:white; }
        .btn-batal   { background:#6b7280; color:white; }
        .btn-konfirmasi-preorder { background:#7c3aed; color:white; }

        /* ========================= DETAIL ITEM TABLE ========================= */
        .detail-item-table { width:100%; border-collapse:collapse; margin-top:8px; background:transparent; border:none; box-shadow:none; }
        .detail-item-table td { padding:12px 0; border-bottom:1px dashed #d1d5db; }
        .detail-item-table td:nth-child(3) { text-align:right; font-weight:700; color:#7a1a26; }
        .item-nama    { font-weight:600; color:#111827; margin-bottom:4px; }
        .item-pedas   { display:inline-block; margin-top:4px; padding:4px 10px; background:#fee2e2; color:#dc2626; border-radius:999px; font-size:12px; font-weight:600; }
        .item-catatan { margin-top:6px; color:#6b7280; font-size:13px; line-height:1.4; font-style:italic; }

        /* ========================= TOAST ========================= */
        #toastContainer { position:fixed; top:20px; right:20px; z-index:99999; }

        /* ========================= RESPONSIVE ========================= */
     /* ==========================================================
   RESPONSIVE - TABLET
========================================================== */
@media (max-width:1024px){

    .main-content{
        margin-left:0;
        padding:20px;
    }

    .summary-grid{
        grid-template-columns:repeat(2,1fr);
        gap:16px;
    }

    .summary-card{
        padding:18px;
    }

    


    .table-wrapper{
        overflow-x:auto;
    }

    table{
        min-width:900px;
    }

    .modal-detail-content{
        max-width:95%;
    }

}

/* ==========================================================
   RESPONSIVE - MOBILE
========================================================== */
@media (max-width:768px){

    .main-content{
        padding:18px;
    }

    .page-header{
        padding:18px;
    }

    .page-header h1{
        font-size:22px;
    }

    .page-header p{
        font-size:13px;
    }

    .summary-grid{
        grid-template-columns:1fr;
    }

    .summary-card{
        min-height:auto;
        padding:16px;
    }

    table{
    min-width:900px;
}

.table-wrapper th{
    padding:14px 10px;
    font-size:13px;
}

.table-wrapper td{
    padding:12px 10px;
    font-size:13px;
}

.nomor-pesanan{
    font-size:17px;
}

.nama-pelanggan,
.total-harga{
    font-size:14px;
}

.pelanggan-icon{
    width:46px;
    height:46px;
}

.pelanggan-icon svg{
    width:20px;
    height:20px;
}

.status-badge,
.tipe-badge,
.metode-badge{
    font-size:11px;
    padding:4px 8px;
}

.aksi-group{
    gap:6px;
}

.aksi-group button,
.aksi-group a{
    padding:5px 9px;
    font-size:11px;
}

.pagination a{
    width:34px;
    height:34px;
    font-size:13px;
}
    .table-footer{
        flex-direction:column;
        gap:15px;
        align-items:flex-start;
    }

    .filter-bar{
    flex-direction:column;
    align-items:stretch;
}

.filter-group{
    display:flex;
    gap:10px;
    width:100%;
}

.filter-group input{
    flex:2;
    min-width:0;
}

.filter-group select{
    flex:1;
    min-width:0;
}


.table-footer{
    flex-direction:column;
    align-items:center;
    text-align:center;
}
    /* ===== Modal Detail ===== */

    .modal-detail{
        padding:12px;
        align-items:flex-end;
    }

    .modal-detail-content{
        width:100%;
        max-width:none;
        max-height:94vh;
        border-radius:18px 18px 0 0;
    }

    .modal-header-premium{
        padding:16px;
    }

    .modal-header-premium h3{
        font-size:17px;
    }

    .detail-card{
        margin:12px;
        padding:14px;
    }

    .detail-row{
        flex-direction:column;
        align-items:flex-start;
        gap:6px;
    }

    .detail-row strong{
        width:100%;
        word-break:break-word;
    }

    .cash-box{
        padding:12px;
    }

    .modal-footer{
        flex-direction:column;
    }

    .modal-footer button,
    .btn-invoice,
    .btn-print{
        width:100%;
        margin:0 0 10px;
    }

    #map-detail{
        height:220px;
    }

    #invoiceContainer{
        width:100% !important;
        overflow-x:auto;
    }

}

/* ==========================================================
   RESPONSIVE - MOBILE KECIL
========================================================== */
@media (max-width:576px){

    .main-content{
        padding:15px;
    }

    .page-header{
        border-radius:14px;
    }

    .summary-card{
        padding:15px;
        gap:14px;
    }

    .summary-icon{
        width:50px;
        height:50px;
    }

    .summary-icon svg{
        width:24px;
        height:24px;
    }

    .summary-card h3{
        font-size:22px;
    }

    .summary-card span,
    .summary-card small{
        font-size:12px;
    }


.table-wrapper th{
    padding:12px 8px;
    font-size:12px;
}

.table-wrapper td{
    padding:10px 8px;
    font-size:12px;
}

.nomor-pesanan{
    font-size:15px;
}

.nama-pelanggan,
.total-harga{
    font-size:13px;
}

.pelanggan-icon{
    width:40px;
    height:40px;
}

.pelanggan-icon svg{
    width:18px;
    height:18px;
}

.status-badge,
.tipe-badge,
.metode-badge{
    font-size:10px;
    padding:3px 7px;
}

.aksi-group button,
.aksi-group a{
    padding:4px 8px;
    font-size:10px;
}

.pagination a{
    width:32px;
    height:32px;
    font-size:12px;
}


.pagination{
    justify-content:center;
}

    /* Modal Bukti */

    .modal{
        padding-top:40px;
    }

    .modal-content{
        width:94%;
        max-width:none;
    }

    .close-modal{
        right:18px;
        top:10px;
        font-size:34px;
    }

}
    </style>
</head>
<body>
<?php
$halaman = "pesanan";
include "../../components/sidebar.php";

$today = date('Y-m-d');

function getCount($conn, $status) {
    global $today;
    $sql = "SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal) = '$today' AND LOWER(TRIM(status_pesanan)) = '$status'";
    $res = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

function getCountPreorder($conn) {
    global $today;
    $sql = "SELECT COUNT(*) as total FROM pesanan
            WHERE jenis_pesanan = 'preorder'
            AND status_pesanan NOT IN ('selesai','dibatalkan')";
    $res = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

$count_pending   = getCount($conn, 'pending');
$count_dibayar   = getCount($conn, 'dibayar');
$count_proses    = getCount($conn, 'diproses');
$count_selesai   = getCount($conn, 'selesai');
$count_batal     = getCount($conn, 'dibatalkan');
$count_preorder  = getCountPreorder($conn);
?>

<div class="main-content">
    <div class="page-header">
        <h1>Manajemen Pesanan</h1>
        <p>Kelola seluruh pesanan pelanggan mulai dari konfirmasi pembayaran hingga pesanan selesai.</p>
    </div>

    <!-- ========================= SUMMARY CARDS ========================= -->
    <div class="summary-grid">
        <div class="summary-card total-card">
            <div class="summary-icon"><i data-feather="clock"></i></div>
            <div>
                <span>Menunggu Bayar</span>
                <h3><?= $count_pending; ?></h3>
                <small>Hari ini</small>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i data-feather="credit-card"></i></div>
            <div>
                <span>Siap Diproses</span>
                <h3><?= $count_dibayar; ?></h3>
                <small>Hari ini</small>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i data-feather="coffee"></i></div>
            <div>
                <span>Diproses</span>
                <h3><?= $count_proses; ?></h3>
                <small>Hari ini</small>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i data-feather="check-circle"></i></div>
            <div>
                <span>Selesai</span>
                <h3><?= $count_selesai; ?></h3>
                <small>Hari ini</small>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i data-feather="x-circle"></i></div>
            <div>
                <span>Dibatalkan</span>
                <h3><?= $count_batal; ?></h3>
                <small>Hari ini</small>
            </div>
        </div>
        <!-- NEW: Pre-Order Card -->
        <div class="summary-card">
            <div class="summary-icon preorder-icon"><i data-feather="calendar"></i></div>
            <div>
                <span>Pre-Order Aktif</span>
                <h3><?= $count_preorder; ?></h3>
                <small>Semua tanggal</small>
            </div>
        </div>
    </div>

    <!-- ========================= FILTER BAR ========================= -->
    <div class="filter-bar">
        <div class="filter-group">
            <input
                type="text"
                id="searchInput"
                placeholder="Cari nomor pesanan / nama pelanggan...">

            <select id="kategoriSelect">
                <option value="">Semua Status</option>
                <option value="menunggu pembayaran">Menunggu Pembayaran</option>
                <option value="siap diproses">Siap Diproses</option>
                <option value="sedang diproses">Sedang Diproses</option>
                <option value="pre-order">Pre-Order</option>
            </select>

            <select id="tipeSelect">
                <option value="">Semua Tipe</option>
                <option value="dine in">Dine In</option>
                <option value="take away">Take Away</option>
                <option value="delivery">Delivery</option>
                <option value="pre-order">Pre-Order</option>
            </select>
        </div>
    </div>

    <!-- ========================= TABLE ========================= -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Tipe</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $perPage = 5;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

            // Count query — includes preorder yang belum selesai/batal
            $countSql = "
                SELECT COUNT(*) AS total
                FROM pesanan p
                JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                WHERE (
                    LOWER(TRIM(p.status_pesanan)) IN ('pending','dibayar','diproses')
                    OR (
                        LOWER(TRIM(p.jenis_pesanan)) = 'preorder'
                        AND LOWER(TRIM(p.status_pesanan)) NOT IN ('selesai','dibatalkan')
                    )
                )
            ";

            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';
            $tipe   = $_GET['tipe']   ?? '';

            if (!empty($status)) {
                $countSql .= " AND LOWER(TRIM(p.status_pesanan)) = '" . mysqli_real_escape_string($conn, $status) . "'";
            }
            if (!empty($search)) {
                $esc = mysqli_real_escape_string($conn, $search);
                $countSql .= " AND (p.nomor_pesanan LIKE '%$esc%' OR pl.nama_pelanggan LIKE '%$esc%')";
            }
            if (!empty($tipe)) {
                $countSql .= " AND LOWER(TRIM(p.jenis_pesanan)) = '" . mysqli_real_escape_string($conn, $tipe) . "'";
            }

            $totalData = mysqli_fetch_assoc(mysqli_query($conn, $countSql))['total'];
            $totalPage = max(1, ceil($totalData / $perPage));
            if ($page < 1) $page = 1;
            if ($page > $totalPage) $page = $totalPage;
            $offset    = ($page - 1) * $perPage;
            $startData = ($totalData == 0) ? 0 : $offset + 1;
            $endData   = min($offset + $perPage, $totalData);

            // Main query
            $sql = "
                SELECT p.*, pl.nama_pelanggan
                FROM pesanan p
                JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                WHERE (
                    LOWER(TRIM(p.status_pesanan)) IN ('pending','dibayar','diproses')
                    OR (
                        LOWER(TRIM(p.jenis_pesanan)) = 'preorder'
                        AND LOWER(TRIM(p.status_pesanan)) NOT IN ('selesai','dibatalkan')
                    )
                )
            ";

            if (!empty($status)) {
                $sql .= " AND LOWER(TRIM(p.status_pesanan)) = '" . mysqli_real_escape_string($conn, $status) . "'";
            }
            if (!empty($search)) {
                $esc = mysqli_real_escape_string($conn, $search);
                $sql .= " AND (p.nomor_pesanan LIKE '%$esc%' OR pl.nama_pelanggan LIKE '%$esc%')";
            }
            if (!empty($tipe)) {
                $sql .= " AND LOWER(TRIM(p.jenis_pesanan)) = '" . mysqli_real_escape_string($conn, $tipe) . "'";
            }

            $sql .= " ORDER BY
                        CASE WHEN LOWER(TRIM(p.jenis_pesanan)) = 'preorder' THEN 0 ELSE 1 END,
                        p.id_pesanan DESC
                      LIMIT $perPage OFFSET $offset";

            $query = mysqli_query($conn, $sql);

            if (mysqli_num_rows($query) > 0):
                while ($row = mysqli_fetch_assoc($query)):
                    $id_p         = $row['id_pesanan'];
                    $status_raw   = strtolower(trim($row['status_pesanan']));
                    $metode       = strtoupper($row['metode_pembayaran'] ?? 'KASIR');
                    $jenis        = strtolower(trim($row['jenis_pesanan'] ?? 'dinein'));
                    $is_preorder  = ($jenis === 'preorder');
            ?>
            <tr id="row_pesanan_<?= $id_p ?>">

                <!-- KOLOM PELANGGAN -->
                <td>
                    <div class="pesanan-info">
                        <div class="pelanggan-icon">
                            <i data-feather="user"></i>
                        </div>
                        <div>
                            <span class="nomor-pesanan"><?= htmlspecialchars($row['nomor_pesanan']); ?></span>
                            <div class="nama-pelanggan"><?= htmlspecialchars($row['nama_pelanggan']); ?></div>
                            <span class="tanggal-pesanan" style="font-size:12px;color:#94a3b8;">
                                <?= date('d M Y H:i', strtotime($row['tanggal'])); ?>
                            </span>
                        </div>
                    </div>
                </td>

                <!-- KOLOM TIPE -->
                <td>
                    <?php if ($is_preorder): ?>
                        <span class="tipe-badge preorder">Pre-Order</span>
                        <div class="preorder-info">
                            <?php if (!empty($row['jam_preorder'])): ?>
                                <span>⏰ <?= htmlspecialchars($row['jam_preorder']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php elseif ($jenis === 'delivery'): ?>
                        <span class="tipe-badge delivery">Delivery</span>
                    <?php elseif (!empty($row['id_meja'])): ?>
                        <span class="tipe-badge dinein">Dine In</span>
                    <?php else: ?>
                        <span class="tipe-badge takeaway">Take Away</span>
                    <?php endif; ?>
                </td>

                <!-- KOLOM METODE -->
                <td>
                    <span class="metode-badge <?= strtolower($metode) ?>">
                        <?= $metode ?>
                    </span>
                </td>

                <!-- KOLOM TOTAL -->
                <td>
                    <div class="total-harga">
                        Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                    </div>
                    <?php if ($jenis === 'delivery' && !empty($row['ongkir'])): ?>
                        <small style="color:#6b7280;">Ongkir Rp <?= number_format($row['ongkir'], 0, ',', '.'); ?></small>
                    <?php endif; ?>
                </td>

                <!-- KOLOM STATUS -->
                <td>
                    <?php
                    $labelStatus = '';
                    switch ($status_raw) {
                        case 'pending':   $labelStatus = $is_preorder ? 'Pre-Order (Pending)' : 'Menunggu Pembayaran'; break;
                        case 'dibayar':   $labelStatus = $is_preorder ? 'Pre-Order (Dibayar)' : 'Siap Diproses'; break;
                        case 'diproses':  $labelStatus = $is_preorder ? 'Pre-Order (Diproses)' : 'Sedang Diproses'; break;
                        default:          $labelStatus = ucfirst($status_raw);
                    }
                    $badgeClass = $is_preorder ? 'preorder' : $status_raw;
                    ?>
                    <span id="status_<?= $id_p ?>" class="status-badge <?= $badgeClass ?>">
                        <?= $labelStatus ?>
                    </span>
                </td>

                <!-- KOLOM AKSI -->
                <td>
                    <div class="aksi-group">
                        <button type="button" class="btn-detail" onclick="bukaDetail(<?= $id_p ?>)">
                            <i data-feather="eye"></i> Detail
                        </button>

                        <?php if ($status_raw === 'pending'): ?>
                            <?php if ($metode === 'QRIS'): ?>
                                <button class="btn-bukti" onclick="bukaDetail(<?= $id_p ?>)">
                                    Verifikasi QRIS
                                </button>
                            <?php else: ?>
                                <button class="btn-bayar" onclick="bukaDetail(<?= $id_p ?>)">
                                    <?= $is_preorder ? 'Konfirmasi Pre-Order' : 'Terima Pembayaran' ?>
                                </button>
                            <?php endif; ?>

                        <?php elseif ($status_raw === 'dibayar'): ?>
                            <a href="konfirmasi_proses.php?id=<?= $id_p ?>&status=diproses" class="btn-proses">
                                Mulai Proses
                            </a>

                        <?php elseif ($status_raw === 'diproses'): ?>
                            <a href="konfirmasi_proses.php?id=<?= $id_p ?>&status=selesai" class="btn-selesai">
                                Selesaikan
                            </a>
                        <?php endif; ?>
                    </div>
                </td>

            </tr>
            <?php
                endwhile;
            else:
                echo "<tr><td colspan='6' style='text-align:center;padding:30px;color:#6b7280;'>Tidak ada pesanan aktif saat ini.</td></tr>";
            endif;
            ?>
            </tbody>
        </table>
    </div>

    <!-- ========================= TABLE FOOTER ========================= -->
    <div class="table-footer">
        <div>
            Menampilkan <?= $startData ?> - <?= $endData ?> dari <?= $totalData ?> pesanan
        </div>
        <div class="pagination">
            <a href="?page=<?= $page - 1 ?>" class="page-btn <?= ($page <= 1) ? 'disabled' : '' ?>">
                <i data-feather="chevron-left"></i>
            </a>
            <span class="page-number active"><?= $page ?></span>
            <a href="?page=<?= $page + 1 ?>" class="page-btn <?= ($page >= $totalPage) ? 'disabled' : '' ?>">
                <i data-feather="chevron-right"></i>
            </a>
        </div>
    </div>

</div><!-- end main-content -->

<!-- ========================= MODAL BUKTI ========================= -->
<div id="modalBukti" class="modal">
    <span class="close-modal" onclick="tutupBukti()">&times;</span>
    <img class="modal-content" id="imgBukti">
</div>

<!-- ========================= MODAL DETAIL ========================= -->
<div class="modal-detail" id="modalDetail">
    <div class="modal-detail-content">
        <input type="hidden" id="detail_id_pesanan">

        <!-- Header -->
        <div class="modal-header-premium">
            <h3>Detail Pesanan</h3>
            <span class="close-detail-modal" onclick="tutupDetail()">&times;</span>
        </div>

        <!-- Informasi Pesanan -->
        <div class="detail-card">
            <h4>Informasi Pesanan</h4>
            <div class="detail-row"><span>Status</span><strong id="detail_status">-</strong></div>
            <div class="detail-row"><span>No Pesanan</span><strong id="detail_nomor_pesanan">-</strong></div>
            <div class="detail-row"><span>Pelanggan</span><strong id="detail_pelanggan">-</strong></div>
            <div class="detail-row"><span>Tanggal Pesan</span><strong id="detail_tanggal">-</strong></div>
            <div class="detail-row"><span>Tipe</span><strong id="detail_tipe">-</strong></div>
            <div class="detail-row"><span>Meja</span><strong id="detail_meja">-</strong></div>
        </div>

        <!-- Informasi Pre-Order -->
        <div id="section_preorder" class="detail-card preorder-card" style="display:none;">
            <h4>⏰ Informasi Pre-Order</h4>
            <div class="detail-row">
                <span>Jam Ambil / Antar</span>
                <strong id="detail_jam_preorder">-</strong>
            </div>
            <div class="detail-row">
                <span>No HP</span>
                <strong id="detail_nohp_preorder">-</strong>
            </div>
        </div>
        <!-- Item Pesanan -->
        <div class="detail-card">
            <h4>Item Pesanan</h4>
            <table class="detail-item-table">
                <tbody id="detail_item_container"></tbody>
            </table>
        </div>

        <!-- Pembayaran -->
        <div class="detail-card">
            <h4>Pembayaran</h4>
            <div class="detail-row"><span>Metode</span><strong id="detail_metode">-</strong></div>
            <div class="detail-row"><span>Total</span><strong id="detail_total">Rp0</strong></div>
            <div id="section_uang_tunai" class="cash-box">
                <div class="form-group">
                    <label>Uang Diterima</label>
                    <input type="text" id="uang_pelanggan" oninput="hitungKembalian()" placeholder="Masukkan nominal...">
                </div>
                <div class="detail-row">
                    <span>Kembalian</span>
                    <strong id="kembalian_preview">Rp0</strong>
                </div>
            </div>
        </div>

        <!-- QRIS -->
        <div id="section_qris" class="detail-card" style="display:none;">
            <h4>Bukti Pembayaran QRIS</h4>
            <img src="" id="detail_bukti_qris" class="bukti-qris">
        </div>

        <!-- Delivery -->
        <div id="section_delivery" class="detail-card" style="display:none;">
            <h4>Informasi Delivery</h4>
            <div class="detail-row"><span>Alamat</span><strong id="detail_alamat">-</strong></div>
            <div class="detail-row"><span>No HP</span><strong id="detail_no_hp">-</strong></div>
            <div class="map-box">
                <div id="map-detail"></div>
            </div>
            <a href="javascript:void(0)" id="detail_maps" class="btn-maps">
                Lihat di Google Maps
            </a>
        </div>

        <!-- Invoice -->
        <div id="section_invoice" class="detail-card">
            <h4>Invoice</h4>
            <div id="invoiceContainer" style="display:none;"></div>
            <button id="btnPreviewInvoice" class="btn-invoice">Preview Invoice</button>
            <button id="btnPrintInvoice" class="btn-print">Cetak Invoice</button>
            <button onclick="downloadInvoicePDF()" class="btn-invoice">Download PDF</button>
        </div>

        <!-- Footer Buttons -->
        <div class="modal-footer">
            <button id="footer_btn_bayar"              class="btn-bayar"                style="display:none;">Konfirmasi Pembayaran</button>
            <button id="footer_btn_batal"              class="btn-batal"                style="display:none;">Batalkan</button>
            <button id="footer_btn_setuju"             class="btn-setuju"               style="display:none;">Setujui Pembayaran QRIS</button>
            <button id="footer_btn_tolak"              class="btn-tolak"                style="display:none;">Tolak Pembayaran</button>
            <button id="footer_btn_proses"             class="btn-proses"               style="display:none;">Mulai Proses</button>
            <button id="footer_btn_selesai"            class="btn-selesai"              style="display:none;">Selesaikan</button>
            <button id="footer_btn_konfirm_preorder"   class="btn-konfirmasi-preorder"  style="display:none;">✅ Konfirmasi Pre-Order (Dibayar)</button>
        </div>
    </div>
</div>

<div id="toastContainer"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
/* ========================= VARS ========================= */
let detailMap    = null;
let detailMarker = null;

feather.replace();

/* ========================= FORMAT HELPERS ========================= */
function formatTanggal(tanggal) {
    return new Date(tanggal).toLocaleString("id-ID", {
        day: "2-digit", month: "short", year: "numeric",
        hour: "2-digit", minute: "2-digit"
    });
}

function formatStatus(status, isPreorder = false) {
    const map = {
        pending:     isPreorder ? "Pre-Order (Pending)"   : "Menunggu Pembayaran",
        dibayar:     isPreorder ? "Pre-Order (Dibayar)"   : "Siap Diproses",
        diproses:    isPreorder ? "Pre-Order (Diproses)"  : "Sedang Diproses",
        selesai:     "Selesai",
        dibatalkan:  "Dibatalkan"
    };
    return map[status] ?? status;
}

function hitungKembalian() {
    let uang  = document.getElementById("uang_pelanggan").value;
    let total = parseInt(document.getElementById("detail_total").innerText.replace(/[^0-9]/g, ""));
    let bayar = parseInt(uang.replace(/[^0-9]/g, ""));
    if (isNaN(bayar)) { document.getElementById("kembalian_preview").innerText = "Rp0"; return; }
    let kembali = bayar - total;
    document.getElementById("kembalian_preview").innerText =
        "Rp " + (kembali >= 0 ? kembali.toLocaleString("id-ID") : 0);
}

/* ========================= MODAL BUKTI ========================= */
function bukaBukti(src) {
    document.getElementById("modalBukti").style.display = "block";
    document.getElementById("imgBukti").src = src;
}
function tutupBukti() {
    document.getElementById("modalBukti").style.display = "none";
}

/* ========================= MODAL DETAIL ========================= */
async function bukaDetail(id) {
    document.getElementById("modalDetail").style.display = "flex";

    // Reset
    ["detail_nomor_pesanan","detail_pelanggan","detail_tanggal","detail_tipe",
    "detail_meja","detail_metode","detail_jam_preorder",
    "detail_nohp_preorder"].forEach(el => {
        let e = document.getElementById(el);
        if (e) e.innerText = "-";
    });
    document.getElementById("detail_total").innerText = "Rp0";
    document.getElementById("detail_item_container").innerHTML =
        `<tr><td colspan="3" style="padding:12px;color:#6b7280;">Memuat data...</td></tr>`;

    try {
        let res  = await fetch("get_detail_pesanan.php?id=" + id);
        let data = await res.json();

        if (data.status !== "success") { showToast(data.message, "error"); return; }

        let p      = data.data.pesanan;
        let items  = data.data.items;
        let isPreorder = (p.tipe_pesanan === "preorder");

        document.getElementById("detail_id_pesanan").value = p.id;

        // ---- Render Buttons ----
        renderModalButtons(p.status, p.metode, isPreorder);

        // ---- Info Pesanan ----
        document.getElementById("detail_status").innerText        = formatStatus(p.status, isPreorder);
        document.getElementById("detail_nomor_pesanan").innerText = p.nomor_pesanan;
        document.getElementById("detail_pelanggan").innerText     = p.nama_pelanggan;
        document.getElementById("detail_tanggal").innerText       = formatTanggal(p.tanggal);
        document.getElementById("detail_tipe").innerText          = isPreorder ? "Pre-Order" : p.tipe_pesanan;
        document.getElementById("detail_metode").innerText        = p.metode;
        document.getElementById("detail_total").innerText         = "Rp " + Number(p.total).toLocaleString("id-ID");
        document.getElementById("detail_meja").innerText          = p.meja ? "Meja " + p.meja : "-";

        // ---- Uang tunai ----
        if (p.metode === "QRIS") {
            document.getElementById("section_uang_tunai").style.display = "none";
        } else {
            document.getElementById("section_uang_tunai").style.display = "block";
        }
        document.getElementById("uang_pelanggan").value = p.uang_diterima ?? "";
        hitungKembalian();

        // ---- Pre-Order Section ----
        // SESUDAH
        if (isPreorder) {
            document.getElementById("section_preorder").style.display = "block";
            document.getElementById("detail_jam_preorder").innerText  = p.jam_preorder ?? "-";
            document.getElementById("detail_nohp_preorder").innerText = p.no_hp ?? "-";
        } else {
            document.getElementById("section_preorder").style.display = "none";
        }

        // ---- Items ----
        let html = "";
        items.forEach(item => {
            let extra = "";
            if (item.pedas && item.pedas !== "Original") {
                extra += `<div class="item-pedas">${item.pedas}</div>`;
            }
            if (item.catatan && item.catatan.trim() !== "") {
                extra += `<div class="item-catatan">Catatan: ${item.catatan}</div>`;
            }
            html += `
                <tr>
                    <td><div class="item-nama">${item.nama_menu}</div>${extra}</td>
                    <td style="text-align:center;">x${item.jumlah}</td>
                    <td>Rp ${Number(item.subtotal).toLocaleString("id-ID")}</td>
                </tr>`;
        });
        document.getElementById("detail_item_container").innerHTML = html;

        // ---- Delivery Section ----
        if (p.tipe_pesanan === "delivery") {
            document.getElementById("section_delivery").style.display = "block";
            document.getElementById("detail_alamat").innerText        = p.alamat || "-";
            document.getElementById("detail_no_hp").innerText         = p.no_hp  || "-";
        } else {
            document.getElementById("section_delivery").style.display = "none";
        }

        // ---- QRIS Section ----
        if (p.metode === "QRIS" && p.bukti) {
            document.getElementById("section_qris").style.display = "block";
            document.getElementById("detail_bukti_qris").src = "../../../pelanggan/upload/bukti/" + p.bukti;
        } else {
            document.getElementById("section_qris").style.display = "none";
        }

        // ---- Map ----
        let lat = p.latitude;
        let lng = p.longitude;

        document.getElementById("detail_maps").onclick = function () {
            if (!lat || !lng) { alert("Lokasi tidak tersedia"); return; }
            window.open(`https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`, "_blank");
        };

        if (lat && lng) {
            setTimeout(() => {
                if (detailMap !== null) { detailMap.remove(); detailMap = null; }
                detailMap = L.map('map-detail').setView([lat, lng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap'
                }).addTo(detailMap);
                L.marker([lat, lng]).addTo(detailMap).bindPopup("Lokasi Pesanan").openPopup();
                setTimeout(() => detailMap.invalidateSize(), 200);
            }, 300);
        }

    } catch (error) {
        console.error(error);
        showToast("Gagal mengambil data pesanan", "error");
    }
}

function tutupDetail() {
    document.getElementById("modalDetail").style.display = "none";
    document.getElementById("invoiceContainer").innerHTML = "";
    document.getElementById("invoiceContainer").style.display = "none";
}

/* ========================= RENDER MODAL BUTTONS ========================= */
function renderModalButtons(status, metode, isPreorder) {
    const all = ["bayar","batal","setuju","tolak","proses","selesai","konfirm_preorder"];
    all.forEach(btn => {
        let el = document.getElementById("footer_btn_" + btn);
        if (el) el.style.display = "none";
    });

    if (isPreorder) {
        // Pre-Order flow
        if (status === "pending") {
            if (metode === "QRIS") {
                show("footer_btn_setuju");
                show("footer_btn_tolak");
            } else {
                show("footer_btn_konfirm_preorder");
                show("footer_btn_batal");
            }
        } else if (status === "dibayar") {
            show("footer_btn_proses");
            show("footer_btn_tolak");
        } else if (status === "diproses") {
            show("footer_btn_selesai");
        }
        return;
    }

    // Regular flow
    if (status === "pending") {
        if (metode === "QRIS") {
            show("footer_btn_setuju");
            show("footer_btn_tolak");
        } else {
            show("footer_btn_bayar");
            show("footer_btn_batal");
        }
    } else if (status === "dibayar") {
        show("footer_btn_proses");
        show("footer_btn_tolak");
    } else if (status === "diproses") {
        show("footer_btn_selesai");
    }
}

function show(id) {
    let el = document.getElementById(id);
    if (el) el.style.display = "inline-block";
}

/* ========================= KONFIRMASI PEMBAYARAN ========================= */
async function konfirmasiPembayaran() {
    let id   = document.getElementById("detail_id_pesanan").value;
    let uang = document.getElementById("uang_pelanggan").value.replace(/[^0-9]/g, "");
    if (!uang) { alert("Masukkan uang pelanggan!"); return; }

    try {
        let res  = await fetch("update_pembayaran_cash.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id=${id}&uang=${uang}&status=dibayar`
        });
        let data = await res.json();
        if (data.status === "success") {
            showToast("Pembayaran berhasil dikonfirmasi", "success");
            bukaDetail(id);
        } else {
            showToast(data.message, "error");
        }
    } catch (err) {
        console.error(err);
        showToast("Gagal proses pembayaran", "error");
    }
}

/* ========================= UPDATE STATUS ========================= */
async function actionUpdateStatus(id, statusBaru) {
    try {
        let res  = await fetch("update_status_pesanan.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id=${id}&status=${statusBaru}`
        });
        let data = await res.json();
        if (data.status === "success") {
            showToast("Status berhasil diupdate", "success");
            let badge = document.getElementById("status_" + id);
            if (badge) {
                badge.className = "status-badge " + statusBaru;
                badge.innerText = formatStatus(statusBaru);
            }
            bukaDetail(id);
        } else {
            showToast(data.message, "error");
        }
    } catch (error) {
        console.error(error);
        showToast("Gagal update status", "error");
    }
}

/* ========================= INVOICE ========================= */
/* ========================= INVOICE ========================= */
function generateInvoiceHTML(data) {
    const RESTO_NAME    = "SAGALALADA RESTAURANT";
    const RESTO_ADDRESS = "Jalan Contoh No. 123";

    let p     = data.pesanan || data.data?.pesanan;
    let items = data.items   || data.data?.items;

    if (!p || !items) return `<p style="color:red;">Data invoice tidak valid</p>`;

    const jenis = (p.tipe_pesanan || '').toLowerCase();

    /* ── Label tipe pesanan ── */
    let labelTipe = '';
    if (jenis === 'dinein') {
        labelTipe = 'Dine In' + (p.meja ? ` - Meja ${p.meja}` : '');
    } else if (jenis === 'delivery') {
        labelTipe = 'Delivery';
    } else if (jenis === 'preorder') {
        labelTipe = 'Pre-Order';
    } else {
        labelTipe = p.tipe_pesanan || '-';
    }

    /* ── Badge pre-order ── */
    const badgePreorder = jenis === 'preorder'
        ? `<div style="text-align:center;border:2px solid #000;padding:4px 8px;
                       margin-bottom:10px;font-weight:700;letter-spacing:1px;font-size:13px;">
               ★ PRE-ORDER ★
           </div>`
        : '';

    /* ── Info tambahan delivery (alamat) ── */
    const infoDelivery = jenis === 'delivery' && p.alamat
        ? `<div style="border-top:1px dashed #ddd;margin:10px 0;"></div>
           <div style="font-size:12px;color:#374151;line-height:1.6;">
               <div><b>Alamat Pengiriman:</b></div>
               <div>${p.alamat}</div>
           </div>`
        : '';

    /* ── Info tambahan pre-order (tanggal & jam ambil) ── */
    const infoPreorder = jenis === 'preorder'
        ? `<div style="border-top:1px dashed #ddd;margin:10px 0;"></div>
           <div style="border-left:3px solid #000;padding:5px 8px;font-size:12px;
                       color:#374151;line-height:1.8;">
               ${p.tanggal_preorder
                   ? `<div><b>Tanggal Ambil:</b> ${formatTanggal(p.tanggal_preorder)}</div>`
                   : ''}
               ${p.jam_preorder
                   ? `<div><b>Jam Ambil:</b> <span style="font-weight:700;font-size:13px;">
                           ${p.jam_preorder} WIB
                      </span></div>`
                   : '<div><i>Jam pengambilan belum ditentukan</i></div>'}
           </div>`
        : '';

    /* ── Baris ongkir (khusus delivery) ── */
    const ongkir   = Number(p.ongkir ?? 0);
    const subtotal = Number(p.total ?? 0) - ongkir;
    const total    = Number(p.total ?? 0);

    const barisOngkir = (jenis === 'delivery' && ongkir > 0)
        ? `<div style="display:flex;justify-content:space-between;">
               <span>Subtotal</span>
               <span>Rp ${subtotal.toLocaleString("id-ID")}</span>
           </div>
           <div style="display:flex;justify-content:space-between;margin-top:4px;">
               <span>Ongkir</span>
               <span>Rp ${ongkir.toLocaleString("id-ID")}</span>
           </div>`
        : '';

    /* ── Baris kembalian (khusus tunai) ── */
    const isTunai = (p.metode || '').toLowerCase() === 'tunai';
    const barisTunai = isTunai
        ? `<div style="display:flex;justify-content:space-between;margin-top:4px;">
               <span>Uang Diterima</span>
               <span>Rp ${Number(p.uang_diterima ?? 0).toLocaleString("id-ID")}</span>
           </div>
           <div style="display:flex;justify-content:space-between;margin-top:4px;">
               <span>Kembalian</span>
               <span>Rp ${Math.max((Number(p.uang_diterima ?? 0)) - total, 0).toLocaleString("id-ID")}</span>
           </div>`
        : '';

    /* ── Build item rows ── */
    let itemRows = '';
    items.forEach(item => {
        itemRows += `
        <tr>
            <td style="padding:4px 0;">${item.nama_menu}</td>
            <td style="text-align:center;color:#374151;">x${item.jumlah}</td>
            <td style="text-align:right;font-weight:600;">
                Rp ${Number(item.subtotal).toLocaleString("id-ID")}
            </td>
        </tr>`;
    });

    /* ── Render HTML ── */
    return `
<div style="font-family:'Segoe UI',Tahoma,sans-serif;width:380px;padding:24px;
            border-radius:14px;background:#fff;border:1px solid #e5e7eb;
            box-shadow:0 10px 25px rgba(0,0,0,.08);">

    <!-- Header -->
    <div style="text-align:center;margin-bottom:10px;">
        <div style="font-size:18px;font-weight:700;letter-spacing:1px;">${RESTO_NAME}</div>
        <div style="font-size:12px;color:#6b7280;">${RESTO_ADDRESS}</div>
    </div>

    <!-- Badge pre-order -->
    ${badgePreorder}

    <div style="border-top:1px dashed #ddd;margin:10px 0;"></div>

    <!-- Info utama -->
    <div style="font-size:12px;color:#374151;line-height:1.6;">
        <div><b>No:</b> ${p.nomor_pesanan}</div>
        <div><b>Pelanggan:</b> ${p.nama_pelanggan}</div>
        <div><b>Tipe:</b> ${labelTipe}</div>
        ${p.metode
            ? `<div><b>Metode Bayar:</b> ${p.metode.toUpperCase()}</div>`
            : ''}
        <div><b>Tanggal:</b> ${formatTanggal(p.tanggal)}</div>
    </div>

    <!-- Info delivery -->
    ${infoDelivery}

    <!-- Info pre-order -->
    ${infoPreorder}

    <div style="border-top:1px dashed #ddd;margin:10px 0;"></div>

    <!-- Item pesanan -->
    <table style="width:100%;font-size:12px;border-collapse:collapse;">
        ${itemRows}
    </table>

    <div style="border-top:1px dashed #ddd;margin:12px 0;"></div>

    <!-- Total -->
    <div style="font-size:12px;color:#374151;">
        ${barisOngkir}
        <div style="display:flex;justify-content:space-between;font-weight:700;font-size:14px;">
            <span>Total</span>
            <span>Rp ${total.toLocaleString("id-ID")}</span>
        </div>
        ${barisTunai}
    </div>

    <div style="text-align:center;margin-top:14px;font-size:12px;color:#6b7280;">
        Terima kasih!
    </div>
</div>`;
}

async function previewInvoice() {
    let id = document.getElementById("detail_id_pesanan").value;
    if (!id) { showToast("ID pesanan kosong", "error"); return; }
    try {
        let res  = await fetch("get_detail_pesanan.php?id=" + id);
        let data = await res.json();
        if (data.status !== "success") { showToast("Gagal load invoice", "error"); return; }
        let container = document.getElementById("invoiceContainer");
        container.innerHTML = generateInvoiceHTML(data);
        container.style.display = "block";
        showToast("Invoice siap dipreview", "success");
    } catch (err) {
        console.error(err);
        showToast("Error invoice: cek console", "error");
    }
}
function printInvoice() {
    const container = document.getElementById("invoiceContainer");

    if (!container || !container.innerHTML.trim()) {
        alert("Silakan preview invoice dulu");
        return;
    }

    const printFrame = document.createElement("iframe");
    printFrame.style.position = "absolute";
    printFrame.style.width = "0";
    printFrame.style.height = "0";
    printFrame.style.border = "0";

    document.body.appendChild(printFrame);

    const doc = printFrame.contentWindow.document;

    doc.open();
    doc.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Invoice</title>
            <style>
                @page {
                    size: 80mm auto;
                    margin: 0;
                }

                body {
                    margin: 0;
                    padding: 10px;
                    font-family: Arial, sans-serif;
                    background: #fff;
                }
            </style>
        </head>
        <body>
            ${container.innerHTML}
        </body>
        </html>
    `);
    doc.close();

    setTimeout(() => {
        printFrame.contentWindow.focus();
        printFrame.contentWindow.print();

        setTimeout(() => {
            document.body.removeChild(printFrame);
        }, 1000);
    }, 300);
}
function downloadInvoicePDF() {
    let container = document.getElementById("invoiceContainer");
    if (!container || !container.innerHTML.trim()) { alert("Silakan preview invoice dulu"); return; }
    html2pdf().set({
        margin: 0.5, filename: 'invoice-pesanan.pdf',
        image: { type:'jpeg', quality:0.98 },
        html2canvas: { scale:2 },
        jsPDF: { unit:'in', format:'a4', orientation:'portrait' }
    }).from(container).save();
}

/* ========================= TOAST ========================= */
function showToast(message, type = "success") {
    let toast = document.createElement("div");
    toast.innerText = message;
    Object.assign(toast.style, {
        position:"fixed", bottom:"20px", right:"20px",
        padding:"12px 16px", borderRadius:"8px", color:"#fff",
        zIndex:"9999", fontSize:"14px", fontFamily:"'Poppins',sans-serif",
        background: type === "success" ? "#22c55e" : type === "error" ? "#ef4444" : "#334155"
    });
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}

/* ========================= SEARCH / FILTER ========================= */
document.getElementById("searchInput").addEventListener("input", cariPesanan);
document.getElementById("kategoriSelect").addEventListener("change", cariPesanan);
document.getElementById("tipeSelect").addEventListener("change", cariPesanan);

function cariPesanan() {
    let keyword = document.getElementById("searchInput").value.toLowerCase();
    let status  = document.getElementById("kategoriSelect").value.toLowerCase();
    let tipe    = document.getElementById("tipeSelect").value.toLowerCase();

    document.querySelectorAll("tbody tr").forEach(row => {
        let teks        = row.innerText.toLowerCase();
        let statusBaris = row.cells[4]?.innerText.trim().toLowerCase() ?? "";
        let tipeBaris   = row.cells[1]?.innerText.trim().toLowerCase() ?? "";

        let ok = teks.includes(keyword)
            && (status === "" || statusBaris.includes(status))
            && (tipe   === "" || tipeBaris.includes(tipe));

        row.style.display = ok ? "" : "none";
    });
}

/* ========================= MODAL EVENTS ========================= */
function initModalEvents() {
    document.getElementById("footer_btn_bayar").addEventListener("click", () => konfirmasiPembayaran());

    document.getElementById("footer_btn_batal").addEventListener("click", () => {
        let id = document.getElementById("detail_id_pesanan").value;
        if (confirm("Yakin batalkan pesanan ini?")) actionUpdateStatus(id, "dibatalkan");
    });

    document.getElementById("footer_btn_proses").addEventListener("click", () => {
        let id = document.getElementById("detail_id_pesanan").value;
        actionUpdateStatus(id, "diproses");
    });

    document.getElementById("footer_btn_selesai").addEventListener("click", () => {
        let id = document.getElementById("detail_id_pesanan").value;
        actionUpdateStatus(id, "selesai");
    });

    document.getElementById("footer_btn_tolak").addEventListener("click", () => {
        let id = document.getElementById("detail_id_pesanan").value;
        if (confirm("Yakin tolak/batalkan pesanan ini?")) actionUpdateStatus(id, "dibatalkan");
    });

    document.getElementById("footer_btn_setuju").addEventListener("click", () => {
        let id = document.getElementById("detail_id_pesanan").value;
        actionUpdateStatus(id, "dibayar");
    });

    // NEW: Konfirmasi Pre-Order (set jadi dibayar)
    document.getElementById("footer_btn_konfirm_preorder").addEventListener("click", () => {
        let id   = document.getElementById("detail_id_pesanan").value;
        let uang = document.getElementById("uang_pelanggan").value.replace(/[^0-9]/g, "");
        if (!uang) { alert("Masukkan uang yang diterima terlebih dahulu!"); return; }
        if (confirm("Konfirmasi pembayaran pre-order ini?")) konfirmasiPembayaran();
    });

    document.getElementById("btnPreviewInvoice").addEventListener("click", previewInvoice);
    document.getElementById("btnPrintInvoice").addEventListener("click", printInvoice);
}

window.addEventListener("DOMContentLoaded", function () {
    initModalEvents();
    feather.replace();
});

window.onclick = function (event) {
    let modalBukti  = document.getElementById("modalBukti");
    let modalDetail = document.getElementById("modalDetail");
    if (event.target == modalBukti)  modalBukti.style.display  = "none";
    if (event.target == modalDetail) modalDetail.style.display = "none";
};
</script>
</body>
</html>
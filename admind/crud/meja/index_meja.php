<?php
include 'koneksi.php';
require_once __DIR__ . '/../../middleware/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Meja</title>

    <link rel="stylesheet" href="../../asset/style_sidebar.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --primary:#8b1e2d;
            --primary-dark:#6d1723;
            --bg:#f5f7fb;
            --white:#fff;
            --text:#1e293b;
            --border:#e2e8f0;
            --danger:#dc2626;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:var(--bg);
            color:var(--text);
        }

        .main-content{
            margin-left:260px;
            padding:30px;
        }

        /* HEADER */
        .page-header{
            background:linear-gradient(135deg,#7d0a0a,#a31621);
            color:white;
            padding:30px;
            border-radius:20px;
            margin-bottom:25px;
            box-shadow:0 15px 35px rgba(0,0,0,.15);
        }

        .page-header h1{
            font-size:28px;
            margin-bottom:8px;
        }

        .page-header p{
            opacity:.9;
        }

        /* TOOLBAR */
        .toolbar{
            margin-bottom:20px;
        }

        .btn-tambah{
            background:var(--primary);
            color:white;
            text-decoration:none;
            padding:12px 20px;
            border-radius:12px;
            display:inline-flex;
            align-items:center;
            gap:8px;
            font-weight:600;
            transition:.3s;
        }

        .btn-tambah:hover{
            background:var(--primary-dark);
            transform:translateY(-2px);
        }

        /* TABLE CARD */
        .table-wrapper{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:var(--primary);
        }

        th{
            color:white;
            padding:18px;
            text-align:center;
        }

        td{
            padding:18px;
            text-align:center;
            border-bottom:1px solid var(--border);
        }

        tbody tr{
            transition:.3s;
        }

        tbody tr:hover{
            background:#fff7f7;
        }

        /* QR */
        .qr-thumb{
            width:70px;
            height:70px;
            border-radius:12px;
            border:1px solid #ddd;
            cursor:pointer;
            transition:.3s;
        }

        .qr-thumb:hover{
            transform:scale(1.1);
        }

        /* URL */
        .url-box{
            background:#f8fafc;
            padding:8px 14px;
            border-radius:10px;
            display:inline-block;
            text-decoration:none;
            color:#475569;
            border:1px solid #cbd5e1;
            transition:.3s;
            max-width:250px;
            overflow:hidden;
            text-overflow:ellipsis;
            white-space:nowrap;
        }

        .url-box:hover{
            color:var(--primary);
            border-color:var(--primary);
        }

        /* BUTTONS */
        .action-group{
            display:flex;
            justify-content:center;
            gap:8px;
            flex-wrap:wrap;
        }

        .btn-download{
            background:#dcfce7;
            color:#15803d;
            text-decoration:none;
            padding:8px 12px;
            border-radius:10px;
            font-size:13px;
            font-weight:600;
            display:flex;
            align-items:center;
            gap:5px;
        }

        .btn-hapus{
            background:#fee2e2;
            color:#dc2626;
            text-decoration:none;
            padding:8px 12px;
            border-radius:10px;
            font-size:13px;
            font-weight:600;
            display:flex;
            align-items:center;
            gap:5px;
        }

        /* MODAL */
        .modal{
            display:none;
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,.8);
            z-index:9999;
            justify-content:center;
            align-items:center;
        }

        .modal-content{
            background:white;
            padding:25px;
            border-radius:20px;
            text-align:center;
            max-width:500px;
            width:90%;
        }

        .modal-content img{
            width:100%;
            max-width:350px;
        }

        .close{
            float:right;
            cursor:pointer;
            font-size:28px;
            font-weight:bold;
            color:#555;
        }

        .download-large{
            margin-top:20px;
            display:inline-block;
            background:var(--primary);
            color:white;
            text-decoration:none;
            padding:12px 20px;
            border-radius:12px;
            font-weight:600;
        }
/* ==========================================================
   RESPONSIVE - TABLET
========================================================== */
@media (max-width:1024px){

    .main-content{
        margin-left:0;
        padding:20px;
    }

    .page-header{
        padding:24px;
    }

    .page-header h1{
        font-size:24px;
    }

    .table-wrapper{
        overflow-x:auto;
    }

    table{
        min-width:900px;
    }

    .modal-content{
        width:95%;
        max-width:480px;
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
        padding:20px;
    }

    .page-header h1{
        font-size:22px;
    }

    .page-header p{
        font-size:13px;
    }

    .toolbar{
        display:flex;
    }

    .btn-tambah{
        width:100%;
        justify-content:center;
    }

    .qr-thumb{
        width:60px;
        height:60px;
    }

    .url-box{
        max-width:180px;
        font-size:13px;
    }

    .action-group{
        flex-direction:column;
        align-items:center;
    }

    .btn-download,
    .btn-hapus{
        width:100%;
        justify-content:center;
    }

    .modal-content{
        padding:20px;
    }

    .modal-content img{
        max-width:280px;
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
        padding:18px;
        border-radius:16px;
    }

    .page-header h1{
        font-size:20px;
    }

    .btn-tambah{
        padding:11px 16px;
        font-size:14px;
    }

    .qr-thumb{
        width:55px;
        height:55px;
    }

    .url-box{
        max-width:150px;
        font-size:12px;
    }

    .modal-content{
        width:94%;
        padding:18px;
    }

    .modal-content img{
        max-width:220px;
    }

    .download-large{
        width:100%;
        text-align:center;
    }

}
    </style>
</head>
<body>

<?php
$data = mysqli_query($conn, "SELECT * FROM meja ORDER BY nomor_meja ASC");
?>

<?php include "../../components/sidebar.php"; ?>

<div class="main-content">

    <div class="page-header">
        <h1>Manajemen Meja</h1>
        <p>Kelola QR Code dan akses pemesanan pelanggan</p>
    </div>

    <div class="toolbar">
        <a href="tambah_meja.php" class="btn-tambah">
            <i data-feather="plus"></i>
            Tambah Meja
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th width="70">No</th>
                    <th>QR Code</th>
                    <th>Nomor Meja</th>
                    <th>URL Akses</th>
                    <th width="250">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>

                <?php
                $qrPath = "temp_qr/qr_meja_" . $row['id_meja'] . ".png";
                ?>

                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <img
                            src="<?= $qrPath ?>"
                            class="qr-thumb"
                            onclick="showQR('<?= $qrPath ?>')"
                            alt="QR Code">
                    </td>

                    <td>
                        <strong>Meja <?= htmlspecialchars($row['nomor_meja']); ?></strong>
                    </td>

                    <td>
                        <a href="<?= $row['url_qr']; ?>"
                           target="_blank"
                           class="url-box">
                            <?= $row['url_qr']; ?>
                        </a>
                    </td>

                    <td>
                        <div class="action-group">

                            <a href="<?= $qrPath ?>"
                               download="QR-Meja-<?= $row['nomor_meja']; ?>.png"
                               class="btn-download">
                                <i data-feather="download"></i>
                                Download
                            </a>

                            <a href="hapus_meja.php?id=<?= $row['id_meja']; ?>"
                               class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus meja ini?')">
                                <i data-feather="trash-2"></i>
                                Hapus
                            </a>

                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL QR -->
<div id="qrModal" class="modal">
    <div class="modal-content">

        <span class="close" onclick="closeQR()">&times;</span>

        <h2 style="margin-bottom:20px;">
            Preview QR Code
        </h2>

        <img id="modalQR" src="">

        <br>

        <a id="downloadBtn"
           href=""
           download
           class="download-large">
            Download QR Code
        </a>

    </div>
</div>

<script>

function showQR(src)
{
    document.getElementById("qrModal").style.display="flex";
    document.getElementById("modalQR").src=src;
    document.getElementById("downloadBtn").href=src;
}

function closeQR()
{
    document.getElementById("qrModal").style.display="none";
}

window.onclick=function(event)
{
    let modal=document.getElementById("qrModal");

    if(event.target==modal)
    {
        closeQR();
    }
}

feather.replace();

</script>

</body>
</html>
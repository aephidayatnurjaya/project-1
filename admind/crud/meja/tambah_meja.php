<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Meja Baru</title>
    <link rel="stylesheet" href="../../asset/style_sidebar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        :root { --primary: #8b1e2d; }
        body { font-family: 'Poppins', sans-serif; background: #f8f5f2; color: #0f172a; margin: 0; }
        .main-content{
    margin-left:260px;
    padding:25px;
}
.content-wrapper{
    width:100%;
    max-width:520px;
}
.form-container{
    display:flex;
    justify-content:center;
}

.form-wrapper{
    width:100%;
    max-width:500px;
}

        /* Header yang Konsisten */
        .page-header { background: linear-gradient(135deg,#7d0a0a,#a31621); padding: 25px; border-radius: 20px; color: white; box-shadow: 0 10px 25px rgba(0,0,0,.12); margin-bottom: 25px; }
        .page-header h1 { font-size: 24px; margin: 0; }

        /* Form Styling */
        .form-wrapper{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    width:100%;
}
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #334155; }
        input { width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px; font-family: inherit; transition: .3s; box-sizing: border-box; }
        input:focus{
    outline:none;
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(139,30,45,.12);
}

        /* Buttons */
        .btn-action-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn-tambah { background: var(--primary); color: white; padding: 14px 24px; border-radius: 12px; border: none; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: .3s; }
        .btn-tambah:hover { background: #6e1723; transform: translateY(-2px); }
        .btn-kembali { background: #64748b; color: white; padding: 14px 24px; border-radius: 12px; text-decoration: none; font-weight: 600; transition: .3s; }
        .btn-kembali:hover { background: #475569; }

        /* ==========================================================
   RESPONSIVE - TABLET
========================================================== */
@media (max-width:1024px){

    .main-content{
        margin-left:0;
        padding:20px;
    }

    .page-header{
        padding:22px;
    }

    .page-header h1{
        font-size:22px;
    }

    .form-wrapper{
        max-width:100%;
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
        font-size:21px;
    }

    .form-wrapper{
        padding:24px;
    }

    .btn-action-group{
        flex-direction:column;
    }

    .btn-tambah,
    .btn-kembali{
        width:100%;
        justify-content:center;
        text-align:center;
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

    .form-wrapper{
        padding:20px;
        border-radius:16px;
    }

    .form-group{
        margin-bottom:18px;
    }

    input{
        padding:12px;
        font-size:14px;
    }

    .btn-tambah,
    .btn-kembali{
        padding:12px 16px;
        font-size:14px;
    }

}
    </style>
</head>
<body>
<?php include "../../components/sidebar.php"; ?>
<div class="main-content">

    <div class="page-header">
        <h1>Tambah Meja Baru</h1>
    </div>

    <div class="form-container">
        <div class="form-wrapper">
            <form action="proses_tambah_meja.php" method="POST">
                
            <div class="form-group">
                <label>Nomor Meja</label>
                <input type="text" name="nomor_meja" required>
            </div>

            <div class="btn-action-group">
                <button type="submit" name="simpan" class="btn-tambah">
                    Simpan Meja
                </button>

                <a href="index_meja.php" class="btn-kembali">
                    Batal
                </a>
            </div>
            </form>
        </div>
    </div>

</div>
<script>
    feather.replace();
</script>
</body>
</html>
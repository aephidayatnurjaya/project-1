<?php

include "koneksi.php";
require_once __DIR__ . '/../middleware/auth.php';

if (!isset($_SESSION['id_users'])) {
    header("Location: ../../login/index.php");
    exit;
}

$id_users = $_SESSION['id_users'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id_users='$id_users'"
);

$user = mysqli_fetch_assoc($query);

if(!$user){
    die("Data user tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profil</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f5f7fb;
}

.container{
    max-width:700px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

h2{
    color:#8B000F;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

input{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:12px;
}

.btn-save{
    background:#8B000F;
    color:white;
    border:none;
    padding:14px 24px;
    border-radius:12px;
    cursor:pointer;
}

.btn-save:hover{
    opacity:.9;
}

.btn-back{
    text-decoration:none;
    color:#666;
    margin-left:15px;
}

/* ==========================================
   LAPTOP / TABLET BESAR (<=1024px)
========================================== */

@media (max-width:1024px){

    .container{
        max-width:90%;
        margin:30px auto;
        padding:28px;
    }

}

/* ==========================================
   TABLET (<=768px)
========================================== */

@media (max-width:768px){

    .container{
        width:92%;
        margin:25px auto;
        padding:24px;
        border-radius:18px;
    }

    h2{
        font-size:26px;
        margin-bottom:22px;
    }

    input{
        padding:13px;
        font-size:15px;
    }

    .btn-save{
        width:100%;
        padding:14px;
        margin-bottom:14px;
        font-size:15px;
    }

    .btn-back{
        display:block;
        margin-left:0;
        text-align:center;
        margin-top:5px;
    }

}

/* ==========================================
   MOBILE (<=576px)
========================================== */

@media (max-width:576px){

    body{
        padding:15px;
    }

    .container{
        width:100%;
        margin:10px auto;
        padding:20px;
        border-radius:16px;
    }

    h2{
        font-size:22px;
        text-align:center;
        margin-bottom:20px;
    }

    .form-group{
        margin-bottom:18px;
    }

    label{
        font-size:14px;
    }

    input{
        padding:12px;
        font-size:14px;
        border-radius:10px;
    }

    .btn-save{
        width:100%;
        padding:13px;
        font-size:14px;
        border-radius:10px;
        margin-bottom:12px;
    }

    .btn-back{
        display:block;
        width:100%;
        text-align:center;
        margin:0;
        font-size:14px;
    }

}
</style>
</head>
<body>

<div class="container">

    <h2>Edit Profil</h2>

    <form action="proses_edit_profile.php" method="POST">

        <input
            type="hidden"
            name="id_users"
            value="<?= $user['id_users'] ?>">

        <div class="form-group">
            <label>Username</label>

            <input
                type="text"
                name="username"
                value="<?= htmlspecialchars($_SESSION['username']) ?>"
                required>
        </div>

        <div class="form-group">
            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($user['email']) ?>">
        </div>

        <button type="submit" class="btn-save">
            Simpan Perubahan
        </button>

        <a href="profile.php" class="btn-back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
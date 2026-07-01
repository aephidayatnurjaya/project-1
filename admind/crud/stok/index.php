<?php include 'koneksi.php'; 
require_once __DIR__ . '/../../middleware/auth.php';
// Logika card

$qTotalMenu = mysqli_query($conn, "SELECT COUNT(*) as total FROM menu");
$totalMenu = mysqli_fetch_assoc($qTotalMenu)['total'] ?? 0;

$qTersedia = mysqli_query($conn, "SELECT COUNT(*) as total FROM menu WHERE stok > 5");
$tersedia = mysqli_fetch_assoc($qTersedia)['total'] ?? 0;

$qMenipis = mysqli_query($conn, "SELECT COUNT(*) as total FROM menu WHERE stok > 0 AND stok <= 5");
$menipis = mysqli_fetch_assoc($qMenipis)['total'] ?? 0;

$qHabis = mysqli_query($conn, "SELECT COUNT(*) as total FROM menu WHERE stok = 0");
$habis = mysqli_fetch_assoc($qHabis)['total'] ?? 0;

$qTotalUnit = mysqli_query($conn, "SELECT SUM(stok) as total FROM menu");
$totalUnit = mysqli_fetch_assoc($qTotalUnit)['total'] ?? 0;

// Logika badge

$totalMenu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM menu"))['total'] ?? 0;

$tersedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM menu WHERE stok > 5"))['total'] ?? 0;

$percent = $totalMenu > 0 ? round(($tersedia / $totalMenu) * 100) : 0;

if ($percent >= 50) {
    $label = "Stok Aman";
    $class = "safe";
} elseif ($percent >= 30) {
    $label = "Perlu Perhatian";
    $class = "warning";
} else {
    $label = "Stok Kritis";
    $class = "danger";
}

// Logila
$total = $totalMenu;
$tersediaPct = $total ? ($tersedia / $total) * 100 : 0;
$menipisPct = $total ? ($menipis / $total) * 100 : 0;
$habisPct = $total ? ($habis / $total) * 100 : 0;

function renderStokTable($conn)
{

    
    ?>
  <?php  }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Stok Menu</title>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="../../asset/style_sidebar.css">
    <link rel="stylesheet" href="css/style.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>
<body>

<?php $halaman = "stok"; ?>
<?php include "../../components/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header">
        <h1>Manajemen Stok</h1>
        <p>Kelola seluruh pesanan pelanggan mulai dari konfirmasi pembayaran hingga pesanan selesai.</p>
    </div>

<div class="summary-grid">
    <div class="summary-card safe-card">
    <div class="summary-icon">
        <i data-feather="check-circle"></i>
    </div>
    <div>
        <span>Stok Aman</span>
        <h3><?= $tersedia ?></h3>
        <small>menu siap dipesan</small>
    </div>
</div>

    <div class="summary-card warning-card">
    <div class="summary-icon">
        <i data-feather="alert-triangle"></i>
    </div>
    <div>
        <span>Stok Menipis</span>
        <h3><?= $menipis ?></h3>
        <small>perlu segera isi ulang</small>
    </div>
</div>

<div class="summary-card danger-card">
    <div class="summary-icon">
        <i data-feather="x-circle"></i>
    </div>
    <div>
        <span>Stok Habis</span>
        <h3><?= $habis ?></h3>
        <small>tidak tersedia hari ini</small>
    </div>
</div>

    <div class="summary-card stock-card">
    <div class="summary-icon">
        <i data-feather="layers"></i>
    </div>
    <div>
        <span>Total Unit Stok</span>
        <h3><?= $totalUnit ?? 0 ?></h3>
        <small>jumlah seluruh stok</small>
    </div>
</div>

</div>
<div class="stock-overview">

    <div class="stock-progress-card">

        <div class="stock-top">

            <!-- KIRI -->
            <div class="stock-info">

                <div class="stock-header">

                    <div>
                        <h3>Ringkasan Status Stok</h3>
                    </div>

                    <div class="stock-badge <?= $class ?>">
                        <?= $percent ?>% <?= $label ?>
                    </div>

                </div>

                <div class="stock-bar">

                    <div class="stock-available" style="width: <?= $tersediaPct ?>%"></div>

                    <div class="stock-warning" style="width: <?= $menipisPct ?>%"></div>

                    <div class="stock-empty" style="width: <?= $habisPct ?>%"></div>

                </div>

                <div class="stock-legend">

                    <div class="legend-item">
                        <i class="dot available"></i>
                        <span>Aman</span>
                        <strong><?= $tersedia ?></strong>
                    </div>

                    <div class="legend-item">
                        <i class="dot warning"></i>
                        <span>Menipis</span>
                        <strong><?= $menipis ?></strong>

                    </div>

                    <div class="legend-item">
                        <i class="dot empty"></i>
                        <span>Habis</span>
                        <strong><?= $habis ?></strong>  
                    </div>

                </div>

            </div>

            <!-- KANAN -->
            <div class="stock-alert">

                <div class="alert-icon">
                    <i data-feather="bell"></i>
                </div>

                <div>
                    <h4>Perhatian!</h4>
                    <p>
                        Beberapa menu memiliki stok yang hampir habis.
                        Segera lakukan restock untuk menjaga ketersediaan menu.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>


<!-- FILTER -->
<form method="GET" class="table-toolbar">

    <div class="filter">

        <input
        type="text"
        name="search"
        id="searchInput"
        placeholder="Cari menu..."
        value="<?= $_GET['search'] ?? '' ?>"
        class="search-input">

        <select
            name="status"
            id="statusSelect"
            class="filter-select">
            <option value="">Semua Status</option>

            <option value="tersedia"
                <?= ($_GET['status'] ?? '') == 'tersedia' ? 'selected' : '' ?>>
                Tersedia
            </option>

            <option value="habis"
                <?= ($_GET['status'] ?? '') == 'habis' ? 'selected' : '' ?>>
                Habis
            </option>

        </select>


    </div>

</form>


<!-- FORM UPDATE STOK -->
<form action="update_stok.php" method="POST">

    <div class="table-wrapper" id="stok-table">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Stok Saat Ini</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php

            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';

            // Pagination
            $perPage = 10;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

            $where = [];

            if ($search != "") {
                $search = mysqli_real_escape_string($conn, $search);
                $where[] = "nama_menu LIKE '%$search%'";
            }

            if ($status != "") {
                $status = mysqli_real_escape_string($conn, $status);
                $where[] = "status = '$status'";
            }

            $whereSql = "";

            if (!empty($where)) {
                $whereSql = "WHERE " . implode(" AND ", $where);
            }

            // Total data
            $totalData = mysqli_fetch_assoc(mysqli_query($conn, "
                SELECT COUNT(*) AS total
                FROM menu
                $whereSql
            "))['total'];

            $totalPage = max(1, ceil($totalData / $perPage));

            if ($page > $totalPage) $page = $totalPage;
            if ($page < 1) $page = 1;

            $offset = ($page - 1) * $perPage;

            $startData = ($totalData == 0) ? 0 : $offset + 1;
            $endData = min($offset + $perPage, $totalData);

            // Data menu
            $sql = "
            SELECT *
            FROM menu
            $whereSql
            ORDER BY nama_menu ASC
            LIMIT $perPage OFFSET $offset
            ";

            $data = mysqli_query($conn, $sql);

            $no = $offset + 1;
            while ($row = mysqli_fetch_array($data)) {

                if ($row['stok'] == 0) {
                    $stokClass = 'stok-habis';
                } elseif ($row['stok'] <= 5) {
                    $stokClass = 'stok-warning';
                } else {
                    $stokClass = 'stok-aman';
                }

            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td class="menu-name">
                        <?= htmlspecialchars($row['nama_menu']) ?>

                        <input
                            type="hidden"
                            name="id_menu[]"
                            value="<?= $row['id_menu'] ?>">
                    </td>

                    <td>
                        <div class="stok-control <?= $stokClass ?>">

                            <button type="button" class="btn-minus">−</button>

                            <input
                                type="number"
                                name="stok[]"
                                value="<?= $row['stok'] ?>"
                                min="0"
                                required
                                class="stok-input">

                            <button type="button" class="btn-plus">+</button>

                        </div>
                    </td>

                    <td>

                        <select
                            name="status[]"
                            class="status-select <?= $row['status'] ?> ">

                            <option value="tersedia"
                                <?= $row['status'] == 'tersedia' ? 'selected' : '' ?>>
                                Tersedia
                            </option>

                            <option value="habis"
                                <?= $row['status'] == 'habis' ? 'selected' : '' ?>>
                                Habis
                            </option>

                        </select>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>
    

<div class="table-footer">

    <div class="showing-info">
        Menampilkan <?= $startData ?> - <?= $endData ?>
        dari <?= $totalData ?> menu
    </div>

    <div class="pagination">

        
            <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>#stok-table"
   class="page-btn <?= ($page <= 1) ? 'disabled' : '' ?>">
    <i data-feather="chevron-left"></i>
</a>

<span class="page-number active">
    <?= $page ?>
</span>

<a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>#stok-table"
   class="page-btn <?= ($page >= $totalPage) ? 'disabled' : '' ?>">
    <i data-feather="chevron-right"></i>
</a>

    </div>

</div>

<div class="table-action">

    <button type="submit" class="btn-update">
        <i data-feather="save"></i>
        Update Semua Stok
    </button>

</div>
</div>
</form>

</div>
<script>
    feather.replace();

</script>
<script>
document.querySelectorAll('.btn-plus').forEach(btn => {
    btn.addEventListener('click', function() {

        let input = this.parentElement.querySelector('.stok-input');

        input.value = parseInt(input.value || 0) + 1;
    });
});

document.querySelectorAll('.btn-minus').forEach(btn => {
    btn.addEventListener('click', function() {

        let input = this.parentElement.querySelector('.stok-input');

        let value = parseInt(input.value || 0);

        if(value > 0){
            input.value = value - 1;
        }
    });
});
</script>
<script>
document.getElementById("searchInput").addEventListener("input", filterStok);
document.getElementById("statusSelect").addEventListener("change", filterStok);

function filterStok() {

    const keyword =
        document.getElementById("searchInput").value.toLowerCase();

    const status =
        document.getElementById("statusSelect").value;

    const rows =
        document.querySelectorAll("tbody tr");

    rows.forEach(row => {

        const namaMenu =
            row.cells[1].textContent.toLowerCase();

       const statusMenu =
    row.querySelector('select[name="status[]"]').value;

const cocokNama =
    namaMenu.includes(keyword);

let cocokStatus = true;

if (status !== "") {
    cocokStatus = statusMenu === status;
}

        row.style.display =
            (cocokNama && cocokStatus) ? "" : "none";
   
        });
}
</script>
</body>
</html>

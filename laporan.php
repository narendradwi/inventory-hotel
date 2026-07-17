<?php
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// ================= FILTER =================
$where = [];

if(!empty($_GET['dari']) && !empty($_GET['sampai'])){
    $where[] = "bk.tanggal BETWEEN '{$_GET['dari']}' AND '{$_GET['sampai']}'";
}

if(!empty($_GET['nama'])){
    $where[] = "b.nama LIKE '%{$_GET['nama']}%'";
}

$where_sql = "";
if(count($where) > 0){
    $where_sql = "WHERE " . implode(" AND ", $where);
}

// ================= TOTAL =================
$total = $db->query("
    SELECT SUM(bk.jumlah) as total 
    FROM barang_keluar bk
    LEFT JOIN barang b ON b.id = bk.barang_id
    $where_sql
")->fetch();

$total_masuk = $db->query("
    SELECT SUM(bm.jumlah) as total 
    FROM barang_masuk bm
    LEFT JOIN barang b ON b.id = bm.barang_id
    " . str_replace("bk.", "bm.", $where_sql) . "
")->fetch();

$total_stok = $db->query("
    SELECT SUM(jumlah) as total FROM barang
")->fetch();

// ================= GRAFIK =================

$nama_bulan = [
    "01"=>"Jan","02"=>"Feb","03"=>"Mar","04"=>"Apr",
    "05"=>"Mei","06"=>"Jun","07"=>"Jul","08"=>"Agu",
    "09"=>"Sep","10"=>"Okt","11"=>"Nov","12"=>"Des"
];

$bulan = [];
$data_keluar = [];
$data_masuk = [];

// BARANG KELUAR
$keluar = $db->query("
    SELECT strftime('%m', tanggal) as bulan,
    SUM(jumlah) as total
    FROM barang_keluar
    GROUP BY bulan
")->fetchAll(PDO::FETCH_ASSOC);

foreach($keluar as $k){

    // jika bulan kosong skip
    if(empty($k['bulan'])) continue;

    $bulan_k = $nama_bulan[$k['bulan']];

    if(!in_array($bulan_k, $bulan)){
        $bulan[] = $bulan_k;
    }

    $data_keluar[$bulan_k] = (int)$k['total'];
}

// BARANG MASUK
$masuk = $db->query("
    SELECT strftime('%m', tanggal) as bulan,
    SUM(jumlah) as total
    FROM barang_masuk
    GROUP BY bulan
")->fetchAll(PDO::FETCH_ASSOC);

foreach($masuk as $m){

    $bulan_m = $nama_bulan[$m['bulan']];

    if(!in_array($bulan_m, $bulan)){
        $bulan[] = $bulan_m;
    }

    $data_masuk[$bulan_m] = (int)$m['total'];
}

// RAPIIKAN DATA
sort($bulan);

$final_keluar = [];
$final_masuk = [];

foreach($bulan as $b){

    $final_keluar[] = $data_keluar[$b] ?? 0;
    $final_masuk[] = $data_masuk[$b] ?? 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <div class="header">
        <button id="toggleBtn">☰</button>
        <h3>📊 Laporan Barang</h3>
    </div>

    <div class="content">

        <div class="report-box">

            <!-- PRINT -->
            <button onclick="window.print()" class="btn-print">
                🖨️ Print / Save PDF
            </button>

            <!-- FILTER -->
            <form method="GET" class="filter-box">

                <input type="date" name="dari" value="<?= $_GET['dari'] ?? '' ?>">
                <input type="date" name="sampai" value="<?= $_GET['sampai'] ?? '' ?>">
                <input type="text" name="nama" placeholder="Cari barang..."
                       value="<?= $_GET['nama'] ?? '' ?>">

                <button class="btn-save">🔍 Filter</button>

            </form>

            <!-- TOTAL -->
            <div style="display:flex; gap:15px; margin-top:20px; flex-wrap:wrap;">

                <div class="total-card">
                    <p>Total Barang Keluar</p>
                    <h2><?= $total['total'] ?? 0 ?></h2>
                </div>

                <div class="total-card" style="background: green;">
                    <p>Total Barang Masuk</p>
                    <h2><?= $total_masuk['total'] ?? 0 ?></h2>
                </div>

                <div class="total-card" style="background: orange;">
                    <p>Total Stok Sekarang</p>
                    <h2><?= $total_stok['total'] ?? 0 ?></h2>
                </div>

            </div>

            <!-- GRAFIK -->
            <div class="chart-box" style="margin-top:30px;">
                <canvas id="myChart" height="120"></canvas>
            </div>

        </div>

    </div>

</div>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const labels = <?= json_encode($bulan) ?>;
const dataKeluar = <?= json_encode($final_keluar) ?>;
const dataMasuk = <?= json_encode($final_masuk) ?>;

new Chart(document.getElementById('myChart'), {

    type: 'bar',

    data: {
        labels: labels,

        datasets: [

        {
            label: 'Barang Keluar',
            data: dataKeluar,
            backgroundColor: 'rgba(255, 99, 132, 0.7)',
            borderRadius: 10
        },

        {
            label: 'Barang Masuk',
            data: dataMasuk,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderRadius: 10
        }

        ]
    },

    options: {

        responsive: true,

        plugins: {
            legend: {
                position: 'top'
            }
        },

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<!-- TOGGLE -->
<script>
const btn = document.getElementById("toggleBtn");
const sidebar = document.querySelector(".sidebar");
const main = document.querySelector(".main");

btn.onclick = function() {
    sidebar.classList.toggle("active");
    main.classList.toggle("active");
}
</script>

</body>
</html>
<?php
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user']['username'];

// TOTAL
$total_barang = $db->query("SELECT COUNT(*) FROM barang")->fetchColumn();
$total_masuk = $db->query("SELECT IFNULL(SUM(jumlah),0) FROM barang_masuk")->fetchColumn();
$total_keluar = $db->query("SELECT IFNULL(SUM(jumlah),0) FROM barang_keluar")->fetchColumn();
$total_stok = $db->query("SELECT IFNULL(SUM(jumlah),0) FROM barang")->fetchColumn();

// BARANG MASUK TERBARU
$terbaru = $db->query("
    SELECT bm.*, b.nama
    FROM barang_masuk bm
    JOIN barang b ON bm.barang_id = b.id
    ORDER BY bm.id DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>
.header {
    background: #2d2a72;
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
}

.profile img {
    width: 35px;
    border-radius: 50%;
}

/* CARD */
.card-row {
    display: flex;
     flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

.card {
    flex: 1 1 220px;
    padding: 20px;
    border-radius: 20px;
    color: white;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card:hover {
    transform: translateY(-8px);
    transition: 0.3s;
}

.total { background: linear-gradient(135deg, #4e73df, #6f8cff); }
.masuk { background: linear-gradient(135deg, #1cc88a, #36e0a5); }
.keluar { background: linear-gradient(135deg, #e74a3b, #ff6b5c); }
.stok { background: linear-gradient(135deg, #f39c12, #ffb347); }

/* BOX */
.box {
    background: white;
    padding: 20px;
    border-radius: 20px;
    margin-bottom: 20px;
}

table {
    width: 100%;
}

td {
    padding: 8px;
}

.warning {
    color: red;
    font-weight: bold;
}
</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

<!-- HEADER -->
<div class="header">
    <button id="toggleBtn">☰</button>

    <div class="profile">
        <span><?= $user ?></span>
        <img src="https://i.pravatar.cc/100">
    </div>
</div>

<div class="content">

    <!-- CARD -->
<div class="card-row">

    <div class="card total">
        <p>Jenis Barang</p>
        <h2><?= $total_barang ?></h2>
    </div>

    <div class="card masuk">
        <p>Total Barang Masuk</p>
        <h2><?= $total_masuk ?></h2>
    </div>

    <div class="card keluar">
        <p>Total Barang Keluar</p>
        <h2><?= $total_keluar ?></h2>
    </div>

    <div class="card stok">
        <p>Total Stok Saat Ini</p>
        <h2><?= $total_stok ?></h2>
    </div>

</div>
</div>

    </div>


    <!-- BARANG MASUK TERBARU -->
    <div class="box">
        <h3>📥 Barang Masuk Terbaru</h3>
        <table>
            <?php foreach($terbaru as $row): ?>
            <tr>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><?= $row['tanggal'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>

</div>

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
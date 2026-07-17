<?php
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// ambil data barang
$barang = $db->query("SELECT * FROM barang");

// SIMPAN DATA + VALIDASI
if(isset($_POST['simpan'])){
    $barang_id = $_POST['barang_id'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    // ================= AMBIL STOK =================
    $stok = $db->query("
        SELECT jumlah FROM barang WHERE id=$barang_id
    ")->fetchColumn();

    // ================= VALIDASI =================
    if($jumlah > $stok){
        echo "<script>alert('Stok tidak cukup!');</script>";
    } else {

        // simpan barang keluar
        $db->exec("
            INSERT INTO barang_keluar (barang_id, jumlah, tanggal)
            VALUES ($barang_id, $jumlah, '$tanggal')
        ");

        // ================= KURANGI STOK =================
        $db->exec("
            UPDATE barang 
            SET jumlah = jumlah - $jumlah
            WHERE id = $barang_id
        ");

        echo "<script>alert('Barang keluar berhasil');window.location='barang_keluar.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Barang Keluar</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <!-- HEADER -->
    <div class="header">
        <button id="toggleBtn">☰</button>
        <h3>📤 Barang Keluar</h3>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- FORM -->
        <div class="form-card">
            <h2>Input Barang Keluar</h2>

            <form method="POST">

    <label>Pilih Barang</label>
    <select name="barang_id" required>
        <option value="">-- pilih barang --</option>

        <?php foreach($barang as $b): ?>
            <option value="<?= $b['id'] ?>">
                <?= $b['nama'] ?> (stok: <?= $b['jumlah'] ?>)
            </option>
        <?php endforeach; ?>

    </select>

    <label>Jumlah Keluar</label>
    <input type="number" name="jumlah" required>

    <label>Tanggal</label>
    <input 
        type="date" 
        name="tanggal"
        value="<?= date('Y-m-d') ?>"
        required
    >

    <button name="simpan" class="btn-save">
        💾 Simpan
    </button>

</form>
        </div>

        <!-- TABEL -->
        <h2 style="margin-top:30px;">Riwayat Barang Keluar</h2>

        <table>
            <tr>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>

            <?php
            $data = $db->query("
                SELECT bk.*, b.nama 
                FROM barang_keluar bk
                LEFT JOIN barang b ON b.id = bk.barang_id
                ORDER BY bk.id DESC
            ");

            foreach($data as $row):
            ?>
            <tr>
                <td><?= $row['nama'] ?? '-' ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><?= $row['tanggal'] ?></td>
            </tr>
            <?php endforeach; ?>

        </table>

    </div>

</div>

<!-- TOGGLE SIDEBAR -->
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
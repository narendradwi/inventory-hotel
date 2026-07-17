<?php
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// ambil data barang
$barang = $db->query("SELECT * FROM barang");

// simpan
if(isset($_POST['simpan'])){
    $barang_id = $_POST['barang_id'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $db->exec("
        INSERT INTO barang_masuk (barang_id, jumlah, tanggal)
        VALUES ('$barang_id', '$jumlah', '$tanggal')
    ");

    // update stok
    $db->exec("
        UPDATE barang
        SET jumlah = jumlah + $jumlah
        WHERE id = $barang_id
    ");

    echo "<script>alert('Barang masuk berhasil');window.location='barang_masuk.php';</script>";
}

// ambil riwayat
$data = $db->query("
    SELECT bm.*, b.nama 
    FROM barang_masuk bm
    LEFT JOIN barang b ON b.id = bm.barang_id
    ORDER BY bm.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Barang Masuk</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <div class="header">
        <button id="toggleBtn">☰</button>
        <h3>📥 Barang Masuk</h3>
    </div>

    <div class="content">

        <!-- FORM -->
        <div class="form-box">

            <form method="POST">

                <label>Nama Barang</label>
                <select name="barang_id" required>
                    <option value="">-- pilih barang --</option>
                    <?php foreach($barang as $b): ?>
                        <option value="<?= $b['id'] ?>">
                            <?= $b['nama'] ?> (Stok: <?= $b['jumlah'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Jumlah</label>
                <input type="number" name="jumlah" required>

                <label>Tanggal</label>
                <input type="date" name="tanggal" required>

                <button name="simpan" class="btn-save">Simpan</button>

            </form>

        </div>

        <!-- RIWAYAT -->
        <div class="report-box" style="margin-top:20px;">

            <h3>Riwayat Barang Masuk</h3>

            <table>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                </tr>

                <?php foreach($data as $row): ?>
                <tr>
                    <td><?= $row['nama'] ?? '-' ?></td>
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
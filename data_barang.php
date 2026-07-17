<?php
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Barang</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <!-- HEADER -->
    <div class="header">
        <button id="toggleBtn">☰</button>
        <h3>📦 Data Barang</h3>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="top">
            <h2>Data Barang</h2>
            <?php if($_SESSION['user']['role'] == 'admin'): ?>
                <a href="tambah_barang.php" class="btn">+ Tambah Barang</a>
            <?php endif; ?>
        </div>

        <div class="search">
            <input type="text" id="searchInput" placeholder="Cari barang...">
        </div>

        <table id="tableBarang">
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kode</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>

            <?php
            $data = $db->query("SELECT * FROM barang");
            foreach($data as $row):
            ?>
            <tr>
                <td>
                    <img src="upload/<?= $row['gambar'] ?>" width="60">
                </td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['kode'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td>
                <td>
                <?php if($_SESSION['user']['role'] == 'admin'): ?>

                  <a href="edit.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
                  <a href="hapus.php?id=<?= $row['id'] ?>" class="hapus">Hapus</a>

                    <?php else: ?>

                        <span class="badge-view">👁️ View</span>

                    <?php endif; ?>
                    </td>
                    </a>
                </td>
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

<!-- SEARCH -->
<script>
const search = document.getElementById("searchInput");
const table = document.getElementById("tableBarang");
const rows = table.getElementsByTagName("tr");

search.addEventListener("keyup", function() {
    const keyword = search.value.toLowerCase();

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].innerText.toLowerCase();

        if (text.includes(keyword)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
});
</script>

</body>
</html>
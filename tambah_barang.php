<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $kode = $_POST['kode'];
    $jumlah = $_POST['jumlah'];

    // ================= UPLOAD GAMBAR =================
    $nama_file = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // biar tidak tabrakan nama file
    $nama_file = time() . "_" . $nama_file;

    move_uploaded_file($tmp, "upload/" . $nama_file);

    // ================= SIMPAN DATABASE =================
    $db->exec("
        INSERT INTO barang (nama, kode, jumlah, gambar)
        VALUES ('$nama', '$kode', '$jumlah', '$nama_file')
    ");

    echo "<script>alert('Barang berhasil ditambahkan');window.location='data_barang.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Barang</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <div class="header">
        <button id="toggleBtn">☰</button>
        <h3>➕ Tambah Barang</h3>
    </div>

    <div class="content">

        <div class="form-box">

            <form method="POST" enctype="multipart/form-data">

                <label>Nama Barang</label>
                <input type="text" name="nama" required>

                <label>Kode</label>
                <input type="text" name="kode" required>

                <label>Jumlah</label>
                <input type="number" name="jumlah" required>

                <label>Gambar</label>
                <input type="file" name="gambar" required>

                <button name="simpan" class="btn-save">Simpan</button>

            </form>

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
<?php
include "koneksi.php";

$id = $_GET['id'];

// ambil data lama
$data = $db->query("SELECT * FROM barang WHERE id=$id")->fetch();

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $kode = $_POST['kode'];
    $jumlah = $_POST['jumlah'];

    // cek apakah upload gambar baru
    if($_FILES['gambar']['name'] != ""){

        $nama_file = time() . "_" . $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "upload/" . $nama_file);

        // hapus gambar lama
        if(file_exists("upload/" . $data['gambar'])){
            unlink("upload/" . $data['gambar']);
        }

    } else {
        // pakai gambar lama
        $nama_file = $data['gambar'];
    }

    // update database
    $db->exec("
        UPDATE barang SET
        nama='$nama',
        kode='$kode',
        jumlah='$jumlah',
        gambar='$nama_file'
        WHERE id=$id
    ");

    echo "<script>alert('Barang berhasil diupdate');window.location='data_barang.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Barang</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <div class="header">
        <button id="toggleBtn">☰</button>
        <h3>✏️ Edit Barang</h3>
    </div>

    <div class="content">

        <div class="form-box">

            <form method="POST" enctype="multipart/form-data">

                <label>Nama Barang</label>
                <input type="text" name="nama" value="<?= $data['nama'] ?>" required>

                <label>Kode</label>
                <input type="text" name="kode" value="<?= $data['kode'] ?>" required>

                <label>Jumlah</label>
                <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" required>

                <label>Gambar Lama</label><br>
                <img src="upload/<?= $data['gambar'] ?>" width="80"><br><br>

                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar">

                <button name="update" class="btn-save">Update</button>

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
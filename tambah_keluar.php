<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $kode = $_POST['kode'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $tempat = $_POST['tempat'];

    // ambil stok lama
    $cek = $db->query("SELECT jumlah FROM barang WHERE kode='$kode'")->fetch();
    $stok_lama = $cek['jumlah'];

    // validasi stok
    if($jumlah > $stok_lama){
        echo "<script>alert('Stok tidak cukup!');</script>";
    } else {

        // hitung stok baru
        $stok_baru = $stok_lama - $jumlah;

        // simpan ke barang_keluar
        $db->exec("INSERT INTO barang_keluar (nama, kode, jumlah, tanggal, keterangan, tempat, gambar)
        VALUES ('$nama','$kode','$jumlah','$tanggal','$keterangan','$tempat','upload/default.png')");

        // update stok barang
        $db->exec("UPDATE barang SET jumlah='$stok_baru' WHERE kode='$kode'");

        echo "<script>alert('Berhasil disimpan!'); window.location='barang_keluar.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Barang Keluar</title>
<link rel="stylesheet" href="style.css">

<style>
.container {
    padding: 30px;
}

input {
    display: block;
    margin: 10px 0;
    padding: 10px;
    width: 300px;
}

button {
    padding: 10px 15px;
    background: green;
    color: white;
    border: none;
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">
    <h2>Tambah Barang Keluar</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Barang" required>
        <input type="text" name="kode" placeholder="Kode Barang" required>
        <input type="number" name="jumlah" placeholder="Jumlah" required>
        <input type="date" name="tanggal" required>
        <input type="text" name="keterangan" placeholder="Keterangan">
        <input type="text" name="tempat" placeholder="Tempat">

        <button name="simpan">Simpan</button>
    </form>
</div>

</body>
</html>
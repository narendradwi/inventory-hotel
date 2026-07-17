<?php
include "koneksi.php";

$id = $_GET['id'];

// ambil data barang
$data = $db->query("SELECT * FROM barang WHERE id=$id")->fetch();

// ================= HAPUS GAMBAR =================
if(file_exists("upload/" . $data['gambar'])){
    unlink("upload/" . $data['gambar']);
}

// ================= HAPUS DI BARANG MASUK =================
$db->exec("
    DELETE FROM barang_masuk
    WHERE barang_id = $id
");

// ================= HAPUS DI BARANG KELUAR =================
$db->exec("
    DELETE FROM barang_keluar
    WHERE barang_id = $id
");

// ================= HAPUS DI BARANG =================
$db->exec("DELETE FROM barang WHERE id=$id");

echo "<script>alert('Barang & riwayat berhasil dihapus');window.location='data_barang.php';</script>";
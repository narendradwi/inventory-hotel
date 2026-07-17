<?php
include "koneksi.php";

try {

    // Hapus semua transaksi
    $db->exec("DELETE FROM barang_masuk");
    $db->exec("DELETE FROM barang_keluar");

    // Reset stok semua barang menjadi 0
    $db->exec("UPDATE barang SET jumlah = 0");

    // Reset auto increment SQLite
    $db->exec("DELETE FROM sqlite_sequence WHERE name='barang_masuk'");
    $db->exec("DELETE FROM sqlite_sequence WHERE name='barang_keluar'");

    echo "
    <h2 style='color:green'>✔ Data berhasil direset.</h2>
    <p>Barang Masuk : 0</p>
    <p>Barang Keluar : 0</p>
    <p>Stok Barang : 0</p>

    <br>

    <a href='dashboard.php'>Kembali ke Dashboard</a>
    ";

} catch(Exception $e){
    echo $e->getMessage();
}
?>
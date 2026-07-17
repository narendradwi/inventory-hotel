<?php
session_start();

// koneksi SQLite
$db = new PDO("sqlite:" . __DIR__ . "/database.db");

// error mode
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// ================= USERS =================
$db->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE,
    password TEXT,
    role TEXT
)
");

// default admin
$db->exec("
INSERT INTO users (username, password, role)
SELECT 'rendra', '12345', 'admin'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE username = 'rendra'
)
");

// ================= BARANG =================
// ================= BARANG MASUK =================
$db->exec("
CREATE TABLE IF NOT EXISTS barang_masuk (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    barang_id INTEGER,
    nama TEXT,
    kode TEXT,
    jumlah INTEGER,
    tanggal TEXT
)
");

// ================= BARANG KELUAR =================
$db->exec("
CREATE TABLE IF NOT EXISTS barang_keluar (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    barang_id INTEGER,
    nama TEXT,
    kode TEXT,
    jumlah INTEGER,
    tanggal TEXT
)
");
$db->exec("
CREATE TABLE IF NOT EXISTS barang (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT,
    kode TEXT,
    jumlah INTEGER,
    gambar TEXT
)
");
?>
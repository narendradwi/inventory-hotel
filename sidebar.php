<div class="sidebar">

    <div class="logo">
        <img src="logo.png">
    </div>

    <div class="menu">

        <a href="dashboard.php">
            🏠 <span>Dashboard</span>
        </a>

        <a href="data_barang.php">
            📦 <span>Data Barang</span>
        </a>

        <a href="laporan.php">
            📊 <span>Laporan</span>
        </a>

        <?php if($_SESSION['user']['role'] == 'admin'): ?>

        <a href="barang_masuk.php">
            📥 <span>Barang Masuk</span>
        </a>

        <a href="barang_keluar.php">
            📤 <span>Barang Keluar</span>
        </a>

        <a href="users.php">
            👥 <span>Manajemen User</span>
        </a>

        <?php endif; ?>

    </div>

    <div class="logout">
        <a href="logout.php">
            🚪 <span>Logout</span>
        </a>
    </div>

</div>
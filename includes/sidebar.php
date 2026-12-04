<div class="admin-layout">
    <aside class="admin-sidebar">
        <p class="sidebar-heading">MENU UTAMA</p>
        <nav class="sidebar-nav" aria-label="Navigasi administrator">
            <a href="dashboard.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'dashboard.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">⌂</span>Dashboard
            </a>
            <a href="pengiriman.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'pengiriman.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">▤</span>Data Pengiriman
            </a>
            <a href="update_status.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'update_status.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">↻</span>Update Status Pengiriman
            </a>
            <a href="tambah_pengiriman.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'tambah_pengiriman.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">＋</span>Tambah Pengiriman
            </a>
            <a href="pelanggan.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'pelanggan.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">♙</span>Pelanggan
            </a>
            <a href="laporan.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'laporan.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">▧</span>Laporan
            </a>
        </nav>
    </aside>
    <main class="admin-main">

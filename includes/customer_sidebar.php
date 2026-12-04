<div class="admin-layout">
    <aside class="admin-sidebar">
        <p class="sidebar-heading">AREA PELANGGAN</p>
        <nav class="sidebar-nav" aria-label="Navigasi pelanggan">
            <a href="dashboard.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'dashboard.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">⌂</span>Dashboard
            </a>
            <a href="lacak.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'lacak.php' ? 'is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true">⌕</span>Lacak Paket
            </a>
        </nav>
    </aside>
    <main class="admin-main">

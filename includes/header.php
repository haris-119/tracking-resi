<?php
$scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
$isAdminPage = strpos($scriptName, '/admin/') !== false;
$isCustomerPage = strpos($scriptName, '/pelanggan/') !== false;
$isPanelPage = $isAdminPage || $isCustomerPage;
$assetPrefix = $isPanelPage ? '../' : '';
$isHomePage = basename(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '') === 'index.php';
$pageTitles = array(
    'tracking.php' => 'Detail Tracking',
    'dashboard.php' => $isCustomerPage ? 'Dashboard Pelanggan' : 'Dashboard Admin',
    'lacak.php' => 'Lacak Paket',
    'pengiriman.php' => 'Data Pengiriman',
    'tambah_pengiriman.php' => 'Tambah Pengiriman',
    'edit_pengiriman.php' => 'Edit Pengiriman',
    'detail_pengiriman.php' => 'Detail Pengiriman',
    'update_status.php' => 'Update Status Pengiriman',
    'pelanggan.php' => 'Data Pelanggan',
    'detail_pelanggan.php' => 'Detail Pelanggan',
    'laporan.php' => 'Laporan Pengiriman'
);
$pageName = basename(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '');
$documentTitle = isset($pageTitles[$pageName]) ? $pageTitles[$pageName] . ' - Tracking Resi' : 'Tracking Resi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title><?php echo htmlspecialchars($documentTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $assetPrefix; ?>assets/css/style.css">
</head>
<body class="<?php echo $isPanelPage ? 'admin-page' : 'public-page'; ?>">
<header class="site-header<?php echo $isPanelPage ? ' admin-topbar' : ''; ?>">
    <div class="nav-container">
        <a class="brand" href="<?php echo $isPanelPage ? '../index.php' : 'index.php'; ?>" aria-label="Tracking Resi - Beranda">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="m3.75 7.5 8.25-4.2 8.25 4.2v9l-8.25 4.2-8.25-4.2v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="m3.9 7.6 8.1 4.1 8.1-4.1M12 11.8v8.4M8 5.4l8.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span>Tracking<span class="brand-accent">Resi</span></span>
        </a>
        <?php if ($isPanelPage): ?>
            <div class="admin-topbar-actions">
                <span class="admin-topbar-label"><?php echo $isAdminPage ? 'Panel Administrator' : 'Area Pelanggan'; ?></span>
                <a class="button button-quiet button-small" href="../auth/logout.php">Keluar</a>
            </div>
        <?php else: ?>
            <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="primary-navigation">
                <span></span><span></span><span></span>
            </button>
            <nav class="primary-navigation" id="primary-navigation" aria-label="Navigasi utama">
                <a href="index.php">Beranda</a>
                <a href="<?php echo $isHomePage ? '#lacak' : 'index.php#lacak'; ?>">Lacak Paket</a>
                <a href="<?php echo $isHomePage ? '#tentang' : 'index.php#tentang'; ?>">Tentang</a>
                <a class="button button-primary nav-login" href="auth/login_pelanggan.php">Login</a>
            </nav>
        <?php endif; ?>
    </div>
</header>

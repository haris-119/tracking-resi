<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

include '../includes/header.php';
include '../includes/sidebar.php';

// Fetch statistics for the dashboard
$total_pengiriman = (int) $conn->query("SELECT COUNT(*) FROM pengiriman")->fetchColumn();
$total_menunggu = (int) $conn->query("SELECT COUNT(*) FROM pengiriman WHERE status = 'menunggu'")->fetchColumn();
$total_dalam_perjalanan = (int) $conn->query("SELECT COUNT(*) FROM pengiriman WHERE status = 'dalam perjalanan'")->fetchColumn();
$total_berhasil = (int) $conn->query("SELECT COUNT(*) FROM pengiriman WHERE status = 'berhasil'")->fetchColumn();
$total_bermasalah = (int) $conn->query("SELECT COUNT(*) FROM pengiriman WHERE status = 'bermasalah'")->fetchColumn();
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">RINGKASAN OPERASIONAL</span><h1>Dashboard</h1><p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>. Berikut ringkasan pengiriman Anda.</p></div>
        <a class="button button-primary" href="tambah_pengiriman.php"><span aria-hidden="true">＋</span> Tambah Pengiriman</a>
    </div>

    <section class="stats-grid" aria-label="Statistik pengiriman">
        <article class="stat-card"><span class="stat-icon icon-blue" aria-hidden="true">▤</span><span class="stat-label">Total Pengiriman</span><strong><?php echo $total_pengiriman; ?></strong><small>Seluruh paket terdaftar</small></article>
        <article class="stat-card"><span class="stat-icon icon-amber" aria-hidden="true">◷</span><span class="stat-label">Menunggu</span><strong><?php echo $total_menunggu; ?></strong><small>Menanti proses berikutnya</small></article>
        <article class="stat-card"><span class="stat-icon icon-violet" aria-hidden="true">↗</span><span class="stat-label">Dalam Perjalanan</span><strong><?php echo $total_dalam_perjalanan; ?></strong><small>Sedang menuju tujuan</small></article>
        <article class="stat-card"><span class="stat-icon icon-green" aria-hidden="true">✓</span><span class="stat-label">Berhasil</span><strong><?php echo $total_berhasil; ?></strong><small>Telah sampai tujuan</small></article>
    </section>

    <section class="admin-panels">
        <article class="admin-panel chart-panel">
            <div class="panel-heading"><div><h2>Ringkasan Status</h2><p>Distribusi paket berdasarkan status saat ini.</p></div></div>
            <?php
            $statusMetrics = array(
                array('Menunggu', $total_menunggu, 'bar-amber'),
                array('Dalam Perjalanan', $total_dalam_perjalanan, 'bar-blue'),
                array('Berhasil', $total_berhasil, 'bar-green'),
                array('Bermasalah', $total_bermasalah, 'bar-red')
            );
            ?>
            <div class="chart-bars">
                <?php foreach ($statusMetrics as $metric): ?>
                    <?php $percentage = $total_pengiriman > 0 ? round(($metric[1] / $total_pengiriman) * 100) : 0; ?>
                    <div class="chart-row">
                        <div class="chart-label"><span><?php echo $metric[0]; ?></span><strong><?php echo $metric[1]; ?></strong></div>
                        <div class="chart-track"><span class="<?php echo $metric[2]; ?>" style="width: <?php echo $percentage; ?>%"></span></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>
        <article class="admin-panel attention-panel">
            <span class="attention-icon" aria-hidden="true">✓</span>
            <h2>Pengiriman terpantau</h2>
            <p>Gunakan menu Data Pengiriman untuk melihat rincian dan memperbarui informasi paket.</p>
            <a class="text-link" href="pengiriman.php">Kelola pengiriman <span aria-hidden="true">→</span></a>
        </article>
    </section>

    <section class="admin-panel recent-panel">
        <div class="panel-heading"><div><h2>Pengiriman Terbaru</h2><p>Lima data terakhir yang tercatat.</p></div><a class="text-link" href="pengiriman.php">Lihat semua <span aria-hidden="true">→</span></a></div>
        <div class="table-scroll">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Nomor Resi</th><th>Nama Pengirim</th><th>Status</th><th>Tanggal Pengiriman</th></tr></thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM pengiriman ORDER BY created_at DESC LIMIT 5";
                    $result = $conn->query($query);
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $rowStatus = isset($row['status']) ? $row['status'] : '';
                        $rowStatusClass = stripos($rowStatus, 'berhasil') !== false
                            ? 'status-success'
                            : (stripos($rowStatus, 'perjalanan') !== false || stripos($rowStatus, 'dikirim') !== false
                                ? 'status-progress'
                                : (stripos($rowStatus, 'bermasalah') !== false ? 'status-danger' : 'status-pending'));
                    ?>
                        <tr>
                            <td><?php echo (int) $row['id']; ?></td>
                            <td class="table-strong"><?php echo htmlspecialchars($row['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="status-badge <?php echo $rowStatusClass; ?>"><?php echo htmlspecialchars($rowStatus, ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><?php echo htmlspecialchars($row['tanggal_pengiriman'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php include '../includes/footer.php'; ?>
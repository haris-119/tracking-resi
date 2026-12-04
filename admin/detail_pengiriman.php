<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $query = "SELECT * FROM pengiriman WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute(array($id));
    $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($shipment === false) {
        echo "<script>alert('Data tidak ditemukan.'); window.location.href='pengiriman.php';</script>";
        exit();
    }

    $queryHistory = "SELECT * FROM riwayat_pengiriman WHERE pengiriman_id = ? ORDER BY waktu DESC";
    $stmtHistory = $conn->prepare($queryHistory);
    $stmtHistory->execute(array($id));
    $historyResult = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo "<script>alert('ID pengiriman tidak valid.'); window.location.href='pengiriman.php';</script>";
    exit();
}

include '../includes/header.php';
include '../includes/sidebar.php';

$status = isset($shipment['status']) ? $shipment['status'] : '';
$statusClass = stripos($status, 'berhasil') !== false || stripos($status, 'diterima') !== false
    ? 'status-success'
    : (stripos($status, 'perjalanan') !== false || stripos($status, 'dikirim') !== false
        ? 'status-progress'
        : (stripos($status, 'bermasalah') !== false ? 'status-danger' : 'status-pending'));
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">MANAJEMEN PAKET</span><h1>Detail Pengiriman</h1><p>Informasi paket dan riwayat perjalanannya.</p></div>
        <div class="admin-heading-actions">
            <a class="button button-primary" href="update_status.php?pengiriman_id=<?php echo (int) $shipment['id']; ?>">Update Status</a>
            <a class="button button-quiet" href="pengiriman.php">← Kembali</a>
        </div>
    </div>

    <section class="shipment-card admin-shipment-card">
        <div class="shipment-card-top">
            <div><span class="detail-label">NOMOR RESI</span><p class="tracking-number"><?php echo htmlspecialchars($shipment['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></p></div>
            <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <div class="route-overview">
            <div class="route-city"><span class="detail-label">KOTA ASAL</span><strong><?php echo htmlspecialchars($shipment['kota_asal'], ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo htmlspecialchars($shipment['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></small></div>
            <span class="route-connector" aria-hidden="true"><span></span><b>→</b><span></span></span>
            <div class="route-city route-destination"><span class="detail-label">KOTA TUJUAN</span><strong><?php echo htmlspecialchars($shipment['kota_tujuan'], ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></small></div>
        </div>
        <div class="shipment-meta">
            <div><span class="detail-label">TANGGAL KIRIM</span><strong><?php echo htmlspecialchars($shipment['tanggal_pengiriman'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <div><span class="detail-label">ESTIMASI TIBA</span><strong><?php echo htmlspecialchars($shipment['estimasi_tiba'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <div><span class="detail-label">JENIS LAYANAN</span><strong><?php echo htmlspecialchars($shipment['layanan'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <div><span class="detail-label">BERAT PAKET</span><strong><?php echo htmlspecialchars($shipment['berat'], ENT_QUOTES, 'UTF-8'); ?> kg</strong></div>
        </div>
        <div class="people-grid">
            <div class="person-card"><span class="person-icon" aria-hidden="true">↗</span><div><span class="detail-label">PENGIRIM</span><strong><?php echo htmlspecialchars($shipment['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo htmlspecialchars($shipment['alamat_pengirim'], ENT_QUOTES, 'UTF-8'); ?></p></div></div>
            <div class="person-card"><span class="person-icon person-icon-green" aria-hidden="true">↙</span><div><span class="detail-label">PENERIMA</span><strong><?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo htmlspecialchars($shipment['alamat_penerima'], ENT_QUOTES, 'UTF-8'); ?></p></div></div>
        </div>
    </section>

    <section class="admin-panel admin-timeline-panel">
        <div class="panel-heading"><div><h2>Timeline Pengiriman</h2><p>Riwayat pembaruan status dan lokasi paket.</p></div></div>
        <?php if (count($historyResult) > 0): ?>
            <ol class="timeline">
                <?php $eventIndex = 0; ?>
                <?php foreach ($historyResult as $history): ?>
                    <li class="timeline-item <?php echo $eventIndex === 0 ? 'timeline-current' : 'timeline-complete'; ?>">
                        <span class="timeline-marker" aria-hidden="true"><?php echo $eventIndex === 0 ? '•' : '✓'; ?></span>
                        <div class="timeline-content">
                            <div class="timeline-event-heading"><h3><?php echo htmlspecialchars($history['status'], ENT_QUOTES, 'UTF-8'); ?></h3><time><?php echo htmlspecialchars(date('d M Y, H:i', strtotime($history['waktu'])), ENT_QUOTES, 'UTF-8'); ?></time></div>
                            <p class="timeline-location"><span aria-hidden="true">⌖</span> <?php echo htmlspecialchars($history['lokasi'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <p><?php echo htmlspecialchars($history['keterangan'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </li>
                    <?php $eventIndex++; ?>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <div class="empty-state">Belum ada riwayat perjalanan untuk paket ini.</div>
        <?php endif; ?>
    </section>
</div>

<?php include '../includes/footer.php'; ?>

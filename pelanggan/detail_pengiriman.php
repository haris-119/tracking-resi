<?php
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../config/database.php';

$customerId = (int) $_SESSION['user_id'];
$rawId = isset($_GET['id']) && is_scalar($_GET['id']) ? (string) $_GET['id'] : '';
$shipmentId = filter_var(
    $rawId,
    FILTER_VALIDATE_INT,
    array('options' => array('min_range' => 1))
);
$shipment = false;
$history = array();

if ($shipmentId !== false) {
    $shipmentStmt = $conn->prepare(
        'SELECT id, nomor_resi, nama_pengirim, telepon_pengirim, alamat_pengirim,
            nama_penerima, telepon_penerima, alamat_penerima, kota_asal, kota_tujuan,
            layanan, berat, tanggal_pengiriman, estimasi_tiba, status
        FROM pengiriman
        WHERE id = :id AND pelanggan_id = :pelanggan_id'
    );
    $shipmentStmt->execute(array(
        ':id' => (int) $shipmentId,
        ':pelanggan_id' => $customerId
    ));
    $shipment = $shipmentStmt->fetch(PDO::FETCH_ASSOC);

    if ($shipment !== false) {
        $historyStmt = $conn->prepare(
            'SELECT status, lokasi, keterangan, waktu
            FROM riwayat_pengiriman
            WHERE pengiriman_id = :pengiriman_id
            ORDER BY waktu ASC, id ASC'
        );
        $historyStmt->execute(array(':pengiriman_id' => (int) $shipment['id']));
        $history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

if ($shipment === false) {
    http_response_code(404);
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/customer_sidebar.php';
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">PENGIRIMAN SAYA</span><h1>Detail Pengiriman</h1><p>Informasi paket dan timeline perjalanan.</p></div>
        <a class="button button-quiet" href="dashboard.php">← Kembali</a>
    </div>

    <?php if ($shipment === false): ?>
        <div class="empty-state" role="status">Pengiriman tidak ditemukan atau bukan milik akun Anda.</div>
    <?php else: ?>
        <?php
        $statusClass = $shipment['status'] === 'berhasil'
            ? 'status-success'
            : ($shipment['status'] === 'dalam perjalanan'
                ? 'status-progress'
                : ($shipment['status'] === 'bermasalah' ? 'status-danger' : 'status-pending'));
        ?>
        <section class="shipment-card admin-shipment-card">
            <div class="shipment-card-top">
                <div><span class="detail-label">NOMOR RESI</span><p class="tracking-number"><?php echo htmlspecialchars($shipment['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars(ucwords($shipment['status']), ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="route-overview">
                <div class="route-city"><span class="detail-label">KOTA ASAL</span><strong><?php echo htmlspecialchars($shipment['kota_asal'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <span class="route-connector" aria-hidden="true"><span></span><b>→</b><span></span></span>
                <div class="route-city route-destination"><span class="detail-label">KOTA TUJUAN</span><strong><?php echo htmlspecialchars($shipment['kota_tujuan'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            </div>
            <div class="shipment-meta">
                <div><span class="detail-label">TANGGAL KIRIM</span><strong><?php echo htmlspecialchars($shipment['tanggal_pengiriman'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div><span class="detail-label">ESTIMASI TIBA</span><strong><?php echo htmlspecialchars($shipment['estimasi_tiba'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div><span class="detail-label">JENIS LAYANAN</span><strong><?php echo htmlspecialchars($shipment['layanan'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div><span class="detail-label">BERAT PAKET</span><strong><?php echo htmlspecialchars($shipment['berat'], ENT_QUOTES, 'UTF-8'); ?> kg</strong></div>
            </div>
            <div class="people-grid">
                <div class="person-card">
                    <span class="person-icon" aria-hidden="true">↗</span>
                    <div><span class="detail-label">PENGIRIM</span><strong><?php echo htmlspecialchars($shipment['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo htmlspecialchars($shipment['telepon_pengirim'], ENT_QUOTES, 'UTF-8'); ?></p><p><?php echo htmlspecialchars($shipment['alamat_pengirim'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                </div>
                <div class="person-card">
                    <span class="person-icon person-icon-green" aria-hidden="true">↙</span>
                    <div><span class="detail-label">PENERIMA</span><strong><?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo htmlspecialchars($shipment['telepon_penerima'], ENT_QUOTES, 'UTF-8'); ?></p><p><?php echo htmlspecialchars($shipment['alamat_penerima'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                </div>
            </div>
        </section>

        <section class="timeline-section">
            <div class="timeline-heading">
                <div><span class="eyebrow">PERJALANAN PAKET</span><h2>Timeline Pengiriman</h2></div>
                <span class="timeline-count"><?php echo count($history); ?> pembaruan</span>
            </div>
            <?php if (count($history) > 0): ?>
                <ol class="timeline">
                    <?php foreach ($history as $index => $event): ?>
                        <li class="timeline-item <?php echo $index === count($history) - 1 ? 'timeline-current' : 'timeline-complete'; ?>">
                            <span class="timeline-marker" aria-hidden="true"><?php echo $index === count($history) - 1 ? '•' : '✓'; ?></span>
                            <div class="timeline-content">
                                <div class="timeline-event-heading">
                                    <h3><?php echo htmlspecialchars($event['status'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <time><?php echo htmlspecialchars(date('d M Y, H:i', strtotime($event['waktu'])), ENT_QUOTES, 'UTF-8'); ?></time>
                                </div>
                                <p class="timeline-location"><span aria-hidden="true">⌖</span> <?php echo htmlspecialchars($event['lokasi'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <p><?php echo htmlspecialchars($event['keterangan'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <div class="empty-state">Belum ada riwayat perjalanan untuk paket ini.</div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

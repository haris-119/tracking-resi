<?php
session_start();
include 'config/database.php';

$error_message = null;
$shipment = null;
$history = array();
$tracking_number = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_number = trim(isset($_POST['tracking_number']) ? $_POST['tracking_number'] : '');

    if ($tracking_number === '') {
        $error_message = 'Masukkan nomor resi untuk melihat status pengiriman.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM pengiriman WHERE nomor_resi = :nomor_resi");
        $stmt->execute(array(':nomor_resi' => $tracking_number));
        $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($shipment !== false) {
            $stmt_history = $conn->prepare("SELECT * FROM riwayat_pengiriman WHERE pengiriman_id = :pengiriman_id ORDER BY waktu DESC");
            $stmt_history->execute(array(':pengiriman_id' => (int) $shipment['id']));
            $history = $stmt_history->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $error_message = "Nomor resi tidak ditemukan.";
        }
    }
}

include 'includes/header.php';
?>

<main class="tracking-page">
    <div class="page-container">
        <div class="page-heading">
            <span class="eyebrow">INFORMASI PENGIRIMAN</span>
            <h1>Detail Tracking</h1>
            <p>Informasi perjalanan paket Anda, tersaji dengan jelas.</p>
        </div>

        <?php if ($error_message !== null): ?>
            <div class="notice notice-danger" role="alert">
                <span class="notice-icon" aria-hidden="true">!</span>
                <div><strong>Resi belum dapat ditemukan</strong><p><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></p></div>
            </div>
            <form class="tracking-form tracking-form-compact" action="tracking.php" method="POST">
                <label class="sr-only" for="tracking-number">Nomor resi</label>
                <span class="search-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <input id="tracking-number" type="text" name="tracking_number" placeholder="Masukkan nomor resi Anda" value="<?php echo htmlspecialchars($tracking_number, ENT_QUOTES, 'UTF-8'); ?>" required minlength="4" maxlength="50" pattern="[A-Za-z0-9\-]+">
                <button class="button button-primary" type="submit">Lacak Sekarang <span aria-hidden="true">→</span></button>
            </form>
        <?php elseif (isset($shipment)): ?>
            <?php
            $status = isset($shipment['status']) ? $shipment['status'] : '';
            $statusClass = stripos($status, 'berhasil') !== false || stripos($status, 'diterima') !== false
                ? 'status-success'
                : (stripos($status, 'perjalanan') !== false || stripos($status, 'dikirim') !== false
                    ? 'status-progress'
                    : (stripos($status, 'bermasalah') !== false ? 'status-danger' : 'status-pending'));
            ?>
            <section class="shipment-card" aria-label="Informasi paket">
                <div class="shipment-card-top">
                    <div>
                        <span class="detail-label">NOMOR RESI</span>
                        <p class="tracking-number"><?php echo htmlspecialchars($shipment['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="route-overview">
                    <div class="route-city">
                        <span class="detail-label">KOTA ASAL</span>
                        <strong><?php echo htmlspecialchars($shipment['kota_asal'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <small><?php echo htmlspecialchars($shipment['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </div>
                    <span class="route-connector" aria-hidden="true"><span></span><b>→</b><span></span></span>
                    <div class="route-city route-destination">
                        <span class="detail-label">KOTA TUJUAN</span>
                        <strong><?php echo htmlspecialchars($shipment['kota_tujuan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <small><?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </div>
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
                        <div><span class="detail-label">PENGIRIM</span><strong><?php echo htmlspecialchars($shipment['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo htmlspecialchars($shipment['alamat_pengirim'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                    </div>
                    <div class="person-card">
                        <span class="person-icon person-icon-green" aria-hidden="true">↙</span>
                        <div><span class="detail-label">PENERIMA</span><strong><?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo htmlspecialchars($shipment['alamat_penerima'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                    </div>
                </div>
            </section>

            <section class="timeline-section">
                <div class="timeline-heading">
                    <div><span class="eyebrow">PERJALANAN PAKET</span><h2>Riwayat Pengiriman</h2></div>
                    <span class="timeline-count"><?php echo count($history); ?> pembaruan</span>
                </div>
                <?php if (count($history) > 0): ?>
                    <ol class="timeline">
                        <?php foreach ($history as $index => $event): ?>
                            <li class="timeline-item <?php echo $index === 0 ? 'timeline-current' : 'timeline-complete'; ?>">
                                <span class="timeline-marker" aria-hidden="true"><?php echo $index === 0 ? '•' : '✓'; ?></span>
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
        <?php else: ?>
            <div class="tracking-empty">
                <span class="empty-icon" aria-hidden="true">⌕</span>
                <h2>Siap melacak paket?</h2>
                <p>Masukkan nomor resi di halaman utama untuk melihat perjalanan pengiriman.</p>
                <a class="button button-primary" href="index.php#lacak">Lacak Paket</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

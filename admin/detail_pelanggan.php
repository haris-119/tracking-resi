<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

$rawId = isset($_GET['id']) && is_scalar($_GET['id']) ? (string) $_GET['id'] : '';
$customerId = filter_var(
    $rawId,
    FILTER_VALIDATE_INT,
    array('options' => array('min_range' => 1))
);
$customer = false;
$shipments = array();

if ($customerId !== false) {
    $customerStmt = $conn->prepare(
        "SELECT id, username, nama, telepon, created_at
        FROM users
        WHERE id = :id AND role = 'pelanggan'"
    );
    $customerStmt->execute(array(':id' => (int) $customerId));
    $customer = $customerStmt->fetch(PDO::FETCH_ASSOC);

    if ($customer !== false) {
        $shipmentStmt = $conn->prepare(
            'SELECT id, nomor_resi, nama_penerima, kota_tujuan, tanggal_pengiriman, estimasi_tiba, status
            FROM pengiriman
            WHERE pelanggan_id = :pelanggan_id
            ORDER BY created_at DESC'
        );
        $shipmentStmt->execute(array(':pelanggan_id' => (int) $customer['id']));
        $shipments = $shipmentStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

if ($customer === false) {
    http_response_code(404);
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">MANAJEMEN AKUN</span><h1>Detail Pelanggan</h1><p>Informasi akun dan daftar pengiriman yang terhubung.</p></div>
        <a class="button button-quiet" href="pelanggan.php">← Kembali</a>
    </div>

    <?php if ($customer === false): ?>
        <div class="empty-state" role="status">Pelanggan tidak ditemukan.</div>
    <?php else: ?>
        <section class="admin-panel customer-profile">
            <div><span class="detail-label">NAMA PELANGGAN</span><strong><?php echo htmlspecialchars($customer['nama'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <div><span class="detail-label">USERNAME</span><strong><?php echo htmlspecialchars($customer['username'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <div><span class="detail-label">NOMOR TELEPON</span><strong><?php echo htmlspecialchars($customer['telepon'] !== null ? $customer['telepon'] : '—', ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <div><span class="detail-label">TERDAFTAR</span><strong><?php echo htmlspecialchars($customer['created_at'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
        </section>

        <section class="admin-panel recent-panel">
            <div class="panel-heading"><div><h2>Pengiriman Pelanggan</h2><p><?php echo count($shipments); ?> pengiriman terhubung ke akun ini.</p></div></div>
            <?php if (count($shipments) > 0): ?>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead><tr><th>Nomor Resi</th><th>Penerima</th><th>Kota Tujuan</th><th>Tanggal Kirim</th><th>Estimasi Tiba</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach ($shipments as $shipment): ?>
                                <?php
                                $statusClass = $shipment['status'] === 'berhasil'
                                    ? 'status-success'
                                    : ($shipment['status'] === 'dalam perjalanan'
                                        ? 'status-progress'
                                        : ($shipment['status'] === 'bermasalah' ? 'status-danger' : 'status-pending'));
                                ?>
                                <tr>
                                    <td class="table-strong"><?php echo htmlspecialchars($shipment['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($shipment['kota_tujuan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($shipment['tanggal_pengiriman'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($shipment['estimasi_tiba'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars(ucwords($shipment['status']), ENT_QUOTES, 'UTF-8'); ?></span></td>
                                    <td><a class="button button-quiet button-small" href="detail_pengiriman.php?id=<?php echo (int) $shipment['id']; ?>">Detail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">Belum ada pengiriman yang terhubung dengan pelanggan ini.</div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

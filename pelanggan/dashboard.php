<?php
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../config/database.php';

$customerId = (int) $_SESSION['user_id'];
$accountStmt = $conn->prepare(
    "SELECT nama, telepon FROM users WHERE id = :id AND role = 'pelanggan'"
);
$accountStmt->execute(array(':id' => $customerId));
$account = $accountStmt->fetch(PDO::FETCH_ASSOC);

if ($account === false) {
    header('Location: ../auth/logout.php', true, 302);
    exit();
}

$statsStmt = $conn->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'menunggu') AS menunggu,
        SUM(status = 'dalam perjalanan') AS dalam_perjalanan,
        SUM(status = 'berhasil') AS berhasil,
        SUM(status = 'bermasalah') AS bermasalah
    FROM pengiriman
    WHERE pelanggan_id = :pelanggan_id"
);
$statsStmt->execute(array(':pelanggan_id' => $customerId));
$stats = $statsStmt->fetch(PDO::FETCH_ASSOC);

$shipmentStmt = $conn->prepare(
    'SELECT id, nomor_resi, nama_penerima, kota_tujuan, tanggal_pengiriman, estimasi_tiba, status
    FROM pengiriman
    WHERE pelanggan_id = :pelanggan_id
    ORDER BY created_at DESC'
);
$shipmentStmt->execute(array(':pelanggan_id' => $customerId));
$shipments = $shipmentStmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/customer_sidebar.php';
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div>
            <span class="eyebrow">AREA PELANGGAN</span>
            <h1>Dashboard</h1>
            <p>Selamat datang, <?php echo htmlspecialchars($account['nama'], ENT_QUOTES, 'UTF-8'); ?>. Berikut ringkasan pengiriman Anda.</p>
        </div>
        <a class="button button-primary" href="lacak.php">Lacak Paket</a>
    </div>

    <section class="stats-grid" aria-label="Ringkasan pengiriman">
        <article class="stat-card"><span class="stat-icon icon-blue">▤</span><span class="stat-label">Total Pengiriman</span><strong><?php echo (int) $stats['total']; ?></strong></article>
        <article class="stat-card"><span class="stat-icon icon-amber">◷</span><span class="stat-label">Menunggu</span><strong><?php echo (int) $stats['menunggu']; ?></strong></article>
        <article class="stat-card"><span class="stat-icon icon-blue">→</span><span class="stat-label">Dalam Perjalanan</span><strong><?php echo (int) $stats['dalam_perjalanan']; ?></strong></article>
        <article class="stat-card"><span class="stat-icon icon-green">✓</span><span class="stat-label">Berhasil</span><strong><?php echo (int) $stats['berhasil']; ?></strong></article>
        <article class="stat-card"><span class="stat-icon icon-amber">!</span><span class="stat-label">Bermasalah</span><strong><?php echo (int) $stats['bermasalah']; ?></strong></article>
    </section>

    <section class="admin-panel recent-panel" id="pengiriman-saya">
        <div class="panel-heading">
            <div><h2>Pengiriman Saya</h2><p>Hanya paket yang terhubung dengan akun Anda yang ditampilkan.</p></div>
        </div>
        <?php if (count($shipments) > 0): ?>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nomor Resi</th>
                            <th>Penerima</th>
                            <th>Kota Tujuan</th>
                            <th>Tanggal Kirim</th>
                            <th>Estimasi Tiba</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shipments as $shipment): ?>
                            <?php
                            $shipmentStatus = $shipment['status'];
                            $statusClass = $shipmentStatus === 'berhasil'
                                ? 'status-success'
                                : ($shipmentStatus === 'dalam perjalanan'
                                    ? 'status-progress'
                                    : ($shipmentStatus === 'bermasalah' ? 'status-danger' : 'status-pending'));
                            ?>
                            <tr>
                                <td class="table-strong"><?php echo htmlspecialchars($shipment['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($shipment['kota_tujuan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($shipment['tanggal_pengiriman'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($shipment['estimasi_tiba'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars(ucwords($shipmentStatus), ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td><a class="button button-quiet button-small" href="detail_pengiriman.php?id=<?php echo (int) $shipment['id']; ?>">Detail</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">Belum ada pengiriman yang terhubung dengan akun Anda.</div>
        <?php endif; ?>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

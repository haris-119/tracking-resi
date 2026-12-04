<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

include '../includes/header.php';
include '../includes/sidebar.php';

$result = $conn->query("SELECT * FROM pengiriman");
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">RINGKASAN OPERASIONAL</span><h1>Laporan Pengiriman</h1><p>Ringkasan status dan informasi pengiriman paket.</p></div>
    </div>
    <div class="admin-panel table-scroll">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomor Resi</th>
                <th>Nama Pengirim</th>
                <th>Nama Penerima</th>
                <th>Status</th>
                <th>Tanggal Pengiriman</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td><?php echo (int) $row['id']; ?></td>
                    <td class="table-strong"><?php echo htmlspecialchars($row['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="status-badge status-<?php echo stripos($row['status'], 'berhasil') !== false ? 'success' : (stripos($row['status'], 'perjalanan') !== false ? 'progress' : (stripos($row['status'], 'bermasalah') !== false ? 'danger' : 'pending')); ?>"><?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td><?php echo htmlspecialchars($row['tanggal_pengiriman'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
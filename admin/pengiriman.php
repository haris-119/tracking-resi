<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

include '../includes/header.php';
include '../includes/sidebar.php';

// Fetch shipment data from the database
$result = $conn->query("SELECT * FROM pengiriman");

?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">MANAJEMEN OPERASIONAL</span><h1>Data Pengiriman</h1><p>Kelola informasi dan status setiap paket.</p></div>
        <a href="tambah_pengiriman.php" class="button button-primary">＋ Tambah Pengiriman</a>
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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                <?php
                $rowStatus = isset($row['status']) ? $row['status'] : '';
                $rowStatusClass = stripos($rowStatus, 'berhasil') !== false || stripos($rowStatus, 'diterima') !== false
                    ? 'status-success'
                    : (stripos($rowStatus, 'perjalanan') !== false || stripos($rowStatus, 'dikirim') !== false
                        ? 'status-progress'
                        : (stripos($rowStatus, 'bermasalah') !== false ? 'status-danger' : 'status-pending'));
                ?>
                <tr>
                    <td><?php echo (int) $row['id']; ?></td>
                    <td class="table-strong"><?php echo htmlspecialchars($row['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="status-badge <?php echo $rowStatusClass; ?>"><?php echo htmlspecialchars($rowStatus, ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td>
                        <div class="table-actions">
                            <a href="edit_pengiriman.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="delete_pengiriman.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengiriman ini?');">Hapus</a>
                            <a href="detail_pengiriman.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-info">Detail</a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
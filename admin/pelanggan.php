<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$query = "SELECT u.id, u.username, u.nama, u.telepon, COUNT(p.id) AS jumlah_pengiriman
    FROM users u
    LEFT JOIN pengiriman p ON p.pelanggan_id = u.id
    WHERE u.role = 'pelanggan'";
$parameters = array();

if ($search !== '') {
    $query .= ' AND (u.nama LIKE :nama OR u.username LIKE :username)';
    $searchValue = '%' . $search . '%';
    $parameters[':nama'] = $searchValue;
    $parameters[':username'] = $searchValue;
}

$query .= ' GROUP BY u.id, u.username, u.nama, u.telepon ORDER BY u.id ASC';
$customerStmt = $conn->prepare($query);
$customerStmt->execute($parameters);
$customers = $customerStmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">MANAJEMEN AKUN</span><h1>Data Pelanggan</h1><p>Lihat akun pelanggan dan pengiriman yang terhubung.</p></div>
    </div>

    <form class="customer-search-form" method="GET" action="pelanggan.php">
        <label class="sr-only" for="customer-search">Cari nama atau username</label>
        <input id="customer-search" type="search" name="q" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Cari nama atau username pelanggan">
        <button class="button button-primary" type="submit">Cari</button>
        <?php if ($search !== ''): ?><a class="button button-quiet" href="pelanggan.php">Reset</a><?php endif; ?>
    </form>

    <div class="admin-panel table-scroll">
        <?php if (count($customers) > 0): ?>
            <table class="data-table">
                <thead>
                    <tr><th>No.</th><th>Username</th><th>Nama Pelanggan</th><th>Nomor Telepon</th><th>Pengiriman</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $rowNumber = 1; ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?php echo $rowNumber++; ?></td>
                            <td class="table-strong"><?php echo htmlspecialchars($customer['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($customer['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($customer['telepon'] !== null ? $customer['telepon'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo (int) $customer['jumlah_pengiriman']; ?></td>
                            <td><a class="button button-quiet button-small" href="detail_pelanggan.php?id=<?php echo (int) $customer['id']; ?>">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state"><?php echo $search === '' ? 'Belum ada akun pelanggan.' : 'Pelanggan tidak ditemukan.'; ?></div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../config/database.php';

$customerId = (int) $_SESSION['user_id'];
$trackingNumber = '';
$errorMessage = null;
$searchSubmitted = array_key_exists('nomor_resi', $_GET);

if ($searchSubmitted) {
    if (!is_string($_GET['nomor_resi'])) {
        $errorMessage = 'Nomor resi tidak valid.';
    } else {
        $trackingNumber = trim($_GET['nomor_resi']);

        if ($trackingNumber === '') {
            $errorMessage = 'Masukkan nomor resi yang ingin dilacak.';
        } elseif (strlen($trackingNumber) > 50) {
            $errorMessage = 'Nomor resi maksimal 50 karakter.';
        } else {
            $shipmentStmt = $conn->prepare(
                'SELECT id
                FROM pengiriman
                WHERE nomor_resi = :nomor_resi AND pelanggan_id = :pelanggan_id
                LIMIT 1'
            );
            $shipmentStmt->execute(array(
                ':nomor_resi' => $trackingNumber,
                ':pelanggan_id' => $customerId
            ));
            $shipmentId = $shipmentStmt->fetchColumn();

            if ($shipmentId !== false) {
                header('Location: detail_pengiriman.php?id=' . (int) $shipmentId, true, 303);
                exit();
            }

            $errorMessage = 'Nomor resi tidak ditemukan pada akun Anda.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/customer_sidebar.php';
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div>
            <span class="eyebrow">AREA PELANGGAN</span>
            <h1>Lacak Paket</h1>
            <p>Masukkan nomor resi untuk melihat status dan perjalanan paket Anda.</p>
        </div>
        <a class="button button-quiet" href="dashboard.php#pengiriman-saya">Pengiriman Saya</a>
    </div>

    <?php if ($errorMessage !== null): ?>
        <div class="notice notice-danger" role="alert">
            <span class="notice-icon" aria-hidden="true">!</span>
            <div>
                <strong>Paket tidak ditemukan</strong>
                <p><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    <?php endif; ?>

    <form class="customer-search-form" method="GET" action="lacak.php">
        <label class="sr-only" for="nomor-resi">Nomor resi</label>
        <input
            id="nomor-resi"
            type="search"
            name="nomor_resi"
            value="<?php echo htmlspecialchars($trackingNumber, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="Masukkan nomor resi"
            maxlength="50"
            autocomplete="off"
            required
        >
        <button class="button button-primary" type="submit">Lacak Paket <span aria-hidden="true">→</span></button>
    </form>

    <section class="admin-panel">
        <h2>Cari paket dengan nomor resi</h2>
        <p>Pelacakan hanya menampilkan paket yang sudah terhubung dengan akun pelanggan ini.</p>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

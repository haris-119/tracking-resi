<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

$allowedStatuses = array(
    'menunggu' => 'Menunggu',
    'dalam perjalanan' => 'Dalam Perjalanan',
    'berhasil' => 'Berhasil',
    'bermasalah' => 'Bermasalah'
);
$selectedShipmentId = isset($_GET['pengiriman_id']) ? (int) $_GET['pengiriman_id'] : 0;
$status = '';
$shipmentStatus = '';
$location = '';
$description = '';
$eventDateTime = (string) $conn->query("SELECT DATE_FORMAT(NOW(), '%Y-%m-%dT%H:%i')")->fetchColumn();
$initialEventDateTime = $eventDateTime;
$errorMessage = null;
$successMessage = null;

if (
    !isset($_SESSION['update_status_token'])
    || !is_string($_SESSION['update_status_token'])
    || strlen($_SESSION['update_status_token']) !== 64
) {
    $_SESSION['update_status_token'] = bin2hex(random_bytes(32));
}

if (isset($_SESSION['update_status_success'])) {
    $successMessage = $_SESSION['update_status_success'];
    unset($_SESSION['update_status_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawShipmentId = isset($_POST['pengiriman_id']) && is_scalar($_POST['pengiriman_id'])
        ? (string) $_POST['pengiriman_id']
        : '';
    $validatedShipmentId = filter_var(
        $rawShipmentId,
        FILTER_VALIDATE_INT,
        array('options' => array('min_range' => 1))
    );
    $selectedShipmentId = $validatedShipmentId === false ? 0 : (int) $validatedShipmentId;
    $status = isset($_POST['status']) && is_string($_POST['status']) ? trim($_POST['status']) : '';
    $shipmentStatus = isset($_POST['status_utama']) && is_string($_POST['status_utama'])
        ? $_POST['status_utama']
        : '';
    $location = isset($_POST['lokasi']) && is_string($_POST['lokasi']) ? trim($_POST['lokasi']) : '';
    $description = isset($_POST['keterangan']) && is_string($_POST['keterangan']) ? trim($_POST['keterangan']) : '';
    $eventDateTime = isset($_POST['waktu_kejadian']) && is_string($_POST['waktu_kejadian'])
        ? $_POST['waktu_kejadian']
        : '';
    $initialEventDateTime = isset($_POST['waktu_awal']) && is_string($_POST['waktu_awal'])
        ? $_POST['waktu_awal']
        : '';
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    $locationLength = function_exists('mb_strlen') ? mb_strlen($location, 'UTF-8') : strlen($location);
    $statusLength = function_exists('mb_strlen') ? mb_strlen($status, 'UTF-8') : strlen($status);
    $descriptionLength = function_exists('mb_strlen') ? mb_strlen($description, 'UTF-8') : strlen($description);

    if (!hash_equals($_SESSION['update_status_token'], $submittedToken)) {
        $errorMessage = 'Sesi formulir tidak valid. Muat ulang halaman, lalu coba kembali.';
    } elseif ($selectedShipmentId < 1) {
        $errorMessage = 'Pilih paket yang akan diperbarui.';
    } elseif ($status === '' || $statusLength > 100) {
        $errorMessage = 'Status riwayat wajib diisi dan maksimal 100 karakter.';
    } elseif ($shipmentStatus !== '' && !array_key_exists($shipmentStatus, $allowedStatuses)) {
        $errorMessage = 'Pilih status utama pengiriman yang tersedia.';
    } elseif ($location === '' || $locationLength > 100) {
        $errorMessage = 'Lokasi wajib diisi dan maksimal 100 karakter.';
    } elseif ($description === '' || $descriptionLength > 5000) {
        $errorMessage = 'Keterangan wajib diisi dan maksimal 5000 karakter.';
    } elseif ($eventDateTime === '') {
        $errorMessage = 'Tanggal dan jam kejadian wajib diisi.';
    } else {
        $eventTimeValue = null;
        $useCurrentEventTime = false;
        if ($eventDateTime === $initialEventDateTime) {
            $useCurrentEventTime = true;
        } else {
            $parsedEventDateTime = DateTime::createFromFormat('!Y-m-d\TH:i', $eventDateTime);
            $dateTimeErrors = DateTime::getLastErrors();
            $dateTimeHasErrors = $dateTimeErrors !== false
                && ($dateTimeErrors['warning_count'] > 0 || $dateTimeErrors['error_count'] > 0);

            if (
                $parsedEventDateTime === false
                || $parsedEventDateTime->format('Y-m-d\TH:i') !== $eventDateTime
                || $dateTimeHasErrors
            ) {
                $errorMessage = 'Tanggal dan jam kejadian tidak valid.';
            } else {
                $eventTimeValue = $parsedEventDateTime->format('Y-m-d H:i:s');
            }
        }

        if ($errorMessage === null) {
            try {
                $conn->beginTransaction();

                $shipmentCheck = $conn->prepare('SELECT id FROM pengiriman WHERE id = :id FOR UPDATE');
                $shipmentCheck->execute(array(':id' => $selectedShipmentId));

                if ($shipmentCheck->fetchColumn() === false) {
                    $conn->rollBack();
                    $errorMessage = 'Paket yang dipilih tidak ditemukan.';
                } else {
                    if ($shipmentStatus !== '') {
                        $updateShipment = $conn->prepare('UPDATE pengiriman SET status = :status WHERE id = :id');
                        $updateShipment->execute(array(
                            ':status' => $shipmentStatus,
                            ':id' => $selectedShipmentId
                        ));
                    }

                    $insertHistory = $conn->prepare(
                        'INSERT INTO riwayat_pengiriman (pengiriman_id, status, lokasi, keterangan, waktu)
                        VALUES (
                            :pengiriman_id,
                            :status,
                            :lokasi,
                            :keterangan,
                            CASE WHEN :use_current_time = 1 THEN NOW() ELSE :waktu END
                        )'
                    );
                    $insertHistory->execute(array(
                        ':pengiriman_id' => $selectedShipmentId,
                        ':status' => $status,
                        ':lokasi' => $location,
                        ':keterangan' => $description,
                        ':use_current_time' => $useCurrentEventTime ? 1 : 0,
                        ':waktu' => $eventTimeValue
                    ));

                    $conn->commit();
                    $_SESSION['update_status_success'] = $shipmentStatus === ''
                        ? 'Riwayat perjalanan berhasil diperbarui. Status utama tidak diubah.'
                        : 'Status utama dan riwayat perjalanan berhasil diperbarui.';
                    unset($_SESSION['update_status_token']);

                    header('Location: update_status.php?pengiriman_id=' . $selectedShipmentId, true, 303);
                    exit();
                }
            } catch (PDOException $exception) {
                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }

                error_log('Shipment status update failed: ' . $exception->getMessage());
                $errorMessage = 'Pembaruan gagal disimpan. Silakan periksa data dan coba kembali.';
            }
        }
    }
}

$shipments = $conn->query(
    'SELECT id, nomor_resi, kota_asal, kota_tujuan, status
    FROM pengiriman
    ORDER BY created_at DESC'
)->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-page-heading">
        <div>
            <span class="eyebrow">MANAJEMEN PAKET</span>
            <h1>Update Status Pengiriman</h1>
            <p>Simpan status terbaru dan tambahkan catatan perjalanan ke timeline paket.</p>
        </div>
        <a class="button button-quiet" href="pengiriman.php">Lihat Pengiriman</a>
    </div>

    <?php if ($successMessage !== null): ?>
        <div class="notice notice-success" role="status">
            <span class="notice-icon" aria-hidden="true">✓</span>
            <div><strong>Berhasil</strong><p><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></p></div>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage !== null): ?>
        <div class="notice notice-danger" role="alert">
            <span class="notice-icon" aria-hidden="true">!</span>
            <div><strong>Pembaruan belum tersimpan</strong><p><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p></div>
        </div>
    <?php endif; ?>

    <?php if (count($shipments) > 0): ?>
        <form class="admin-form admin-panel status-update-form" method="POST" action="update_status.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['update_status_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label for="pengiriman-id">Pilih Paket</label>
                <select id="pengiriman-id" name="pengiriman_id" required>
                    <option value="">Pilih nomor resi</option>
                    <?php foreach ($shipments as $shipment): ?>
                        <option value="<?php echo (int) $shipment['id']; ?>" <?php echo $selectedShipmentId === (int) $shipment['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($shipment['nomor_resi'] . ' — ' . $shipment['kota_asal'] . ' ke ' . $shipment['kota_tujuan'], ENT_QUOTES, 'UTF-8'); ?>
                            (<?php echo htmlspecialchars($shipment['status'], ENT_QUOTES, 'UTF-8'); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status Riwayat Pengiriman</label>
                <input id="status" type="text" name="status" maxlength="100" value="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Paket diterima kurir" required>
            </div>

            <div class="form-group">
                <label for="status-utama">Status Utama Pengiriman (opsional)</label>
                <select id="status-utama" name="status_utama">
                    <option value="">Tidak mengubah status utama</option>
                    <?php foreach ($allowedStatuses as $value => $label): ?>
                        <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $shipmentStatus === $value ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Paket</label>
                <input id="lokasi" type="text" name="lokasi" maxlength="100" value="<?php echo htmlspecialchars($location, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Gudang sortir Bandung" required>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan Perjalanan</label>
                <textarea id="keterangan" name="keterangan" maxlength="5000" placeholder="Jelaskan perkembangan perjalanan paket..." required><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="form-group">
                <label for="waktu-kejadian">Tanggal dan Jam Kejadian</label>
                <input id="waktu-kejadian" type="datetime-local" name="waktu_kejadian" value="<?php echo htmlspecialchars($eventDateTime, ENT_QUOTES, 'UTF-8'); ?>" required>
                <input type="hidden" name="waktu_awal" value="<?php echo htmlspecialchars($initialEventDateTime, ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="status-update-actions">
                <p>Waktu kejadian dapat diubah untuk riwayat lama. Jika tidak diubah, waktu saat disimpan akan digunakan.</p>
                <button class="button button-primary" type="submit">Simpan Pembaruan <span aria-hidden="true">→</span></button>
            </div>
        </form>
    <?php else: ?>
        <div class="empty-state">Belum ada data pengiriman yang dapat diperbarui.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

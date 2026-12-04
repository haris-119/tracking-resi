<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/customer_link.php';
require_once __DIR__ . '/../config/database.php';

$customers = $conn->query(
    "SELECT id, username, nama FROM users WHERE role = 'pelanggan' ORDER BY nama ASC, id ASC"
)->fetchAll(PDO::FETCH_ASSOC);
$formError = null;

// Get the shipment ID from the URL
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Fetch shipment data from the database
    $stmt = $conn->prepare("SELECT * FROM pengiriman WHERE id = ?");
    $stmt->execute(array($id));
    $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$shipment) {
        echo "Data pengiriman tidak ditemukan.";
        exit();
    }
} else {
    echo "ID pengiriman tidak ditentukan.";
    exit();
}

// Handle form submission for editing shipment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor_resi = $_POST['nomor_resi'];
    $nama_pengirim = $_POST['nama_pengirim'];
    $telepon_pengirim = $_POST['telepon_pengirim'];
    $alamat_pengirim = $_POST['alamat_pengirim'];
    $nama_penerima = $_POST['nama_penerima'];
    $telepon_penerima = $_POST['telepon_penerima'];
    $alamat_penerima = $_POST['alamat_penerima'];
    $kota_asal = $_POST['kota_asal'];
    $kota_tujuan = $_POST['kota_tujuan'];
    $layanan = $_POST['layanan'];
    $berat = $_POST['berat'];
    $biaya = $_POST['biaya'];
    $tanggal_pengiriman = $_POST['tanggal_pengiriman'];
    $estimasi_tiba = $_POST['estimasi_tiba'];
    $status = $_POST['status'];

    $selectedCustomerId = isset($_POST['pelanggan_id']) ? $_POST['pelanggan_id'] : '';
    $customerId = tracking_resolve_customer_id($conn, $selectedCustomerId);

    if ($customerId === false) {
        $formError = 'Akun pelanggan yang dipilih tidak valid.';
    } else {
        // Update shipment data in the database
        $update_stmt = $conn->prepare(
            'UPDATE pengiriman SET
                pelanggan_id = :pelanggan_id, customer_id = :customer_id,
                nomor_resi = :nomor_resi, nama_pengirim = :nama_pengirim,
                telepon_pengirim = :telepon_pengirim, alamat_pengirim = :alamat_pengirim,
                nama_penerima = :nama_penerima, telepon_penerima = :telepon_penerima,
                alamat_penerima = :alamat_penerima, kota_asal = :kota_asal,
                kota_tujuan = :kota_tujuan, layanan = :layanan, berat = :berat,
                biaya = :biaya, tanggal_pengiriman = :tanggal_pengiriman,
                estimasi_tiba = :estimasi_tiba, status = :status
            WHERE id = :id'
        );
        if ($update_stmt->execute(array(
            ':pelanggan_id' => $customerId,
            ':customer_id' => $customerId,
            ':nomor_resi' => $nomor_resi,
            ':nama_pengirim' => $nama_pengirim,
            ':telepon_pengirim' => $telepon_pengirim,
            ':alamat_pengirim' => $alamat_pengirim,
            ':nama_penerima' => $nama_penerima,
            ':telepon_penerima' => $telepon_penerima,
            ':alamat_penerima' => $alamat_penerima,
            ':kota_asal' => $kota_asal,
            ':kota_tujuan' => $kota_tujuan,
            ':layanan' => $layanan,
            ':berat' => $berat,
            ':biaya' => $biaya,
            ':tanggal_pengiriman' => $tanggal_pengiriman,
            ':estimasi_tiba' => $estimasi_tiba,
            ':status' => $status,
            ':id' => $id
        ))) {
            header("Location: pengiriman.php?message=Data pengiriman berhasil diperbarui.");
            exit();
        } else {
            $formError = 'Terjadi kesalahan saat memperbarui data pengiriman.';
        }
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

    <div class="admin-content">
        <div class="admin-page-heading">
            <div><span class="eyebrow">MANAJEMEN PAKET</span><h1>Edit Pengiriman</h1><p>Perbarui informasi pengiriman paket.</p></div>
            <a class="button button-quiet" href="pengiriman.php">← Kembali</a>
        </div>
        <form class="admin-form admin-panel" method="POST">
            <?php if ($formError !== null): ?>
                <div class="notice notice-danger" role="alert"><?php echo htmlspecialchars($formError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label>Nomor Resi</label>
                <input type="text" name="nomor_resi" value="<?php echo htmlspecialchars($shipment['nomor_resi'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label for="pelanggan_id">Hubungkan ke Akun Pelanggan</label>
                <select id="pelanggan_id" name="pelanggan_id">
                    <option value="">Tidak dihubungkan</option>
                    <?php
                    $linkedCustomerId = $shipment['pelanggan_id'] !== null
                        ? (string) $shipment['pelanggan_id']
                        : ($shipment['customer_id'] !== null ? (string) $shipment['customer_id'] : '');
                    if (isset($_POST['pelanggan_id']) && is_string($_POST['pelanggan_id'])) {
                        $linkedCustomerId = $_POST['pelanggan_id'];
                    }
                    ?>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?php echo (int) $customer['id']; ?>" <?php echo $linkedCustomerId === (string) $customer['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($customer['nama'] . ' (@' . $customer['username'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Pengirim</label>
                <input type="text" name="nama_pengirim" value="<?php echo htmlspecialchars($shipment['nama_pengirim'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Telepon Pengirim</label>
                <input type="text" name="telepon_pengirim" value="<?php echo htmlspecialchars($shipment['telepon_pengirim'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat Pengirim</label>
                <textarea name="alamat_pengirim" required><?php echo htmlspecialchars($shipment['alamat_pengirim'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
            <div class="form-group">
                <label>Nama Penerima</label>
                <input type="text" name="nama_penerima" value="<?php echo htmlspecialchars($shipment['nama_penerima'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Telepon Penerima</label>
                <input type="text" name="telepon_penerima" value="<?php echo htmlspecialchars($shipment['telepon_penerima'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat Penerima</label>
                <textarea name="alamat_penerima" required><?php echo htmlspecialchars($shipment['alamat_penerima'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
            <div class="form-group">
                <label>Kota Asal</label>
                <input type="text" name="kota_asal" value="<?php echo htmlspecialchars($shipment['kota_asal'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Kota Tujuan</label>
                <input type="text" name="kota_tujuan" value="<?php echo htmlspecialchars($shipment['kota_tujuan'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Jenis Layanan</label>
                <input type="text" name="layanan" value="<?php echo htmlspecialchars($shipment['layanan'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Berat Paket (kg)</label>
                <input type="number" step="0.01" name="berat" value="<?php echo htmlspecialchars($shipment['berat'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Biaya Pengiriman</label>
                <input type="number" name="biaya" value="<?php echo htmlspecialchars($shipment['biaya'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Pengiriman</label>
                <input type="date" name="tanggal_pengiriman" value="<?php echo htmlspecialchars($shipment['tanggal_pengiriman'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Estimasi Tiba</label>
                <input type="date" name="estimasi_tiba" value="<?php echo htmlspecialchars($shipment['estimasi_tiba'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="menunggu" <?php echo (strcasecmp($shipment['status'], 'menunggu') === 0) ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="dalam perjalanan" <?php echo (strcasecmp($shipment['status'], 'dalam perjalanan') === 0) ? 'selected' : ''; ?>>Dalam Perjalanan</option>
                    <option value="berhasil" <?php echo (strcasecmp($shipment['status'], 'berhasil') === 0) ? 'selected' : ''; ?>>Berhasil</option>
                    <option value="bermasalah" <?php echo (strcasecmp($shipment['status'], 'bermasalah') === 0) ? 'selected' : ''; ?>>Bermasalah</option>
                </select>
            </div>
            <button class="button button-primary" type="submit">Simpan Perubahan <span aria-hidden="true">→</span></button>
        </form>
    </div>

<?php include '../includes/footer.php'; ?>
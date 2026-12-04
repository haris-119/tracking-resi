<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/customer_link.php';
require_once __DIR__ . '/../config/database.php';

$customers = $conn->query(
    "SELECT id, username, nama FROM users WHERE role = 'pelanggan' ORDER BY nama ASC, id ASC"
)->fetchAll(PDO::FETCH_ASSOC);
$formError = null;

// Initialize variables
$nama_pengirim = $telepon_pengirim = $alamat_pengirim = "";
$nama_penerima = $telepon_penerima = $alamat_penerima = "";
$kota_asal = $kota_tujuan = $layanan = "";
$berat = $biaya = $tanggal_pengiriman = $estimasi_tiba = "";
$status = "menunggu";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    $selectedCustomerId = isset($_POST['pelanggan_id']) ? $_POST['pelanggan_id'] : '';
    $customerId = tracking_resolve_customer_id($conn, $selectedCustomerId);

    if ($customerId === false) {
        $formError = 'Akun pelanggan yang dipilih tidak valid.';
    } else {
        // Generate unique tracking number
        $nomor_resi = uniqid('RESI-');

        // Insert data into the database
        $stmt = $conn->prepare(
            'INSERT INTO pengiriman (
                pelanggan_id, customer_id, nomor_resi, nama_pengirim, telepon_pengirim,
                alamat_pengirim, nama_penerima, telepon_penerima, alamat_penerima,
                kota_asal, kota_tujuan, layanan, berat, biaya, tanggal_pengiriman,
                estimasi_tiba, status
            ) VALUES (
                :pelanggan_id, :customer_id, :nomor_resi, :nama_pengirim, :telepon_pengirim,
                :alamat_pengirim, :nama_penerima, :telepon_penerima, :alamat_penerima,
                :kota_asal, :kota_tujuan, :layanan, :berat, :biaya, :tanggal_pengiriman,
                :estimasi_tiba, :status
            )'
        );
        if ($stmt->execute(array(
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
            ':status' => $status
        ))) {
            echo "<script>alert('Pengiriman berhasil ditambahkan! Nomor Resi: $nomor_resi'); window.location.href='pengiriman.php';</script>";
        } else {
            $formError = 'Terjadi kesalahan saat menambahkan pengiriman.';
        }
    }
}

?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

    <div class="admin-content">
        <div class="admin-page-heading">
            <div><span class="eyebrow">MANAJEMEN PAKET</span><h1>Tambah Pengiriman</h1><p>Lengkapi informasi pengirim dan penerima paket.</p></div>
            <a class="button button-quiet" href="pengiriman.php">← Kembali</a>
        </div>
        <form class="admin-form admin-panel" method="POST" action="">
            <?php if ($formError !== null): ?>
                <div class="notice notice-danger" role="alert"><?php echo htmlspecialchars($formError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="pelanggan_id">Hubungkan ke Akun Pelanggan</label>
                <select id="pelanggan_id" name="pelanggan_id">
                    <option value="">Tidak dihubungkan</option>
                    <?php foreach ($customers as $customer): ?>
                        <?php $selectedCustomerId = isset($_POST['pelanggan_id']) && is_string($_POST['pelanggan_id']) ? $_POST['pelanggan_id'] : ''; ?>
                        <option value="<?php echo (int) $customer['id']; ?>" <?php echo $selectedCustomerId === (string) $customer['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($customer['nama'] . ' (@' . $customer['username'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Pengirim</label>
                <input type="text" name="nama_pengirim" required>
            </div>
            <div class="form-group">
                <label>Telepon Pengirim</label>
                <input type="text" name="telepon_pengirim" required>
            </div>
            <div class="form-group">
                <label>Alamat Pengirim</label>
                <textarea name="alamat_pengirim" required></textarea>
            </div>
            <div class="form-group">
                <label>Nama Penerima</label>
                <input type="text" name="nama_penerima" required>
            </div>
            <div class="form-group">
                <label>Telepon Penerima</label>
                <input type="text" name="telepon_penerima" required>
            </div>
            <div class="form-group">
                <label>Alamat Penerima</label>
                <textarea name="alamat_penerima" required></textarea>
            </div>
            <div class="form-group">
                <label>Kota Asal</label>
                <input type="text" name="kota_asal" required>
            </div>
            <div class="form-group">
                <label>Kota Tujuan</label>
                <input type="text" name="kota_tujuan" required>
            </div>
            <div class="form-group">
                <label>Jenis Layanan</label>
                <input type="text" name="layanan" required>
            </div>
            <div class="form-group">
                <label>Berat Paket (kg)</label>
                <input type="number" name="berat" required>
            </div>
            <div class="form-group">
                <label>Biaya Pengiriman</label>
                <input type="number" name="biaya" required>
            </div>
            <div class="form-group">
                <label>Tanggal Pengiriman</label>
                <input type="date" name="tanggal_pengiriman" required>
            </div>
            <div class="form-group">
                <label>Estimasi Tiba</label>
                <input type="date" name="estimasi_tiba" required>
            </div>
            <button class="button button-primary" type="submit">Tambah Pengiriman <span aria-hidden="true">→</span></button>
        </form>
    </div>

<?php include '../includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../includes/auth_session.php';
tracking_session_start();
tracking_send_private_headers();
require_once __DIR__ . '/../includes/customer_link.php';
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'pelanggan') {
    header('Location: ../pelanggan/dashboard.php', true, 302);
    exit();
}

if (!isset($_SESSION['customer_registration_token']) || !is_string($_SESSION['customer_registration_token'])) {
    $_SESSION['customer_registration_token'] = bin2hex(random_bytes(32));
}

$name = '';
$username = '';
$phoneInput = '';
$error = null;
$success = isset($_SESSION['customer_registration_success'])
    ? $_SESSION['customer_registration_success']
    : null;
unset($_SESSION['customer_registration_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['nama']) && is_string($_POST['nama']) ? trim($_POST['nama']) : '';
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $phoneInput = isset($_POST['telepon']) && is_string($_POST['telepon']) ? trim($_POST['telepon']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $passwordConfirmation = isset($_POST['konfirmasi_password']) && is_string($_POST['konfirmasi_password'])
        ? $_POST['konfirmasi_password']
        : '';
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';

    $nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
    $usernameLength = strlen($username);

    if (!hash_equals($_SESSION['customer_registration_token'], $submittedToken)) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman, lalu coba kembali.';
    } elseif ($name === '' || $nameLength > 100) {
        $error = 'Nama wajib diisi dan maksimal 100 karakter.';
    } elseif (
        $usernameLength < 3
        || $usernameLength > 50
        || preg_match('/^[A-Za-z0-9._-]+$/', $username) !== 1
    ) {
        $error = 'Username harus 3–50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    } elseif (!tracking_valid_phone_number($phoneInput)) {
        $error = 'Nomor telepon tidak valid. Gunakan 8–15 digit dan format angka yang wajar.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Password harus terdiri dari 8–72 karakter.';
    } elseif ($password !== $passwordConfirmation) {
        $error = 'Password dan konfirmasi password tidak cocok.';
    } else {
        try {
            $usernameCheck = $conn->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
            $usernameCheck->execute(array(':username' => $username));

            if ($usernameCheck->fetchColumn() !== false) {
                $error = 'Username sudah digunakan. Silakan pilih username lain.';
            } else {
                $conn->beginTransaction();
                $createCustomer = $conn->prepare(
                    'INSERT INTO users (username, password, nama, telepon, role)
                    VALUES (:username, :password, :nama, :telepon, :role)'
                );
                $createCustomer->execute(array(
                    ':username' => $username,
                    ':password' => password_hash($password, PASSWORD_DEFAULT),
                    ':nama' => $name,
                    ':telepon' => tracking_normalize_phone_number($phoneInput),
                    ':role' => 'pelanggan'
                ));

                $customerId = (int) $conn->lastInsertId();
                tracking_link_legacy_shipments(
                    $conn,
                    $customerId,
                    tracking_normalize_phone_number($phoneInput)
                );
                $conn->commit();

                $_SESSION['customer_registration_success'] = 'Registrasi berhasil. Silakan login menggunakan akun pelanggan Anda.';
                unset($_SESSION['customer_registration_token']);
                header('Location: registrasi_pelanggan.php', true, 303);
                exit();
            }
        } catch (PDOException $exception) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            if ($exception->getCode() === '23000') {
                $error = 'Username sudah digunakan. Silakan pilih username lain.';
            } else {
                error_log('Customer registration failed: ' . $exception->getMessage());
                $error = 'Registrasi gagal disimpan. Silakan coba kembali.';
            }
        }
    }
}

if (!isset($_SESSION['customer_registration_token'])) {
    $_SESSION['customer_registration_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8fafc">
    <title>Registrasi Pelanggan - Tracking Resi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
    <main class="login-layout">
        <section class="login-intro">
            <a class="brand brand-light" href="../index.php">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m3.75 7.5 8.25-4.2 8.25 4.2v9l-8.25 4.2-8.25-4.2v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="m3.9 7.6 8.1 4.1 8.1-4.1M12 11.8v8.4M8 5.4l8.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>Tracking<span class="brand-accent">Resi</span></span>
            </a>
            <div class="login-intro-copy">
                <span class="eyebrow eyebrow-light">BUAT AKUN PELANGGAN</span>
                <h1>Semua paket Anda, satu akun.</h1>
                <p>Daftar untuk melihat pengiriman yang terhubung dengan nomor telepon Anda.</p>
            </div>
            <span class="login-decoration" aria-hidden="true"></span>
        </section>
        <section class="login-panel">
            <div class="login-card">
                <a class="login-back-link" href="login_pelanggan.php">← Kembali ke login pelanggan</a>
                <span class="eyebrow">REGISTRASI PELANGGAN</span>
                <h2>Buat akun</h2>
                <p class="login-subtitle">Lengkapi informasi Anda untuk mendaftar.</p>
                <?php if ($success !== null): ?>
                    <div class="notice notice-success" role="status">
                        <span class="notice-icon" aria-hidden="true">✓</span>
                        <div><strong>Berhasil</strong><p><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></p></div>
                    </div>
                <?php endif; ?>
                <?php if ($error !== null): ?>
                    <div class="notice notice-danger" role="alert">
                        <span class="notice-icon" aria-hidden="true">!</span>
                        <div><strong>Registrasi gagal</strong><p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p></div>
                    </div>
                <?php endif; ?>
                <form class="login-form" action="" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['customer_registration_token'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-field">
                        <label for="nama">Nama lengkap</label>
                        <input type="text" id="nama" name="nama" maxlength="100" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="name" required>
                    </div>
                    <div class="form-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="username" required>
                    </div>
                    <div class="form-field">
                        <label for="telepon">Nomor telepon</label>
                        <input type="tel" id="telepon" name="telepon" maxlength="24" value="<?php echo htmlspecialchars($phoneInput, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="tel" placeholder="Contoh: 081234567890" required>
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <div class="form-field">
                        <label for="konfirmasi-password">Konfirmasi password</label>
                        <input type="password" id="konfirmasi-password" name="konfirmasi_password" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <button class="button button-primary button-full" type="submit">Daftar sebagai Pelanggan <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </section>
    </main>
    <script src="../assets/js/app.js"></script>
</body>
</html>

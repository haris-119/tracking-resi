<?php
require_once __DIR__ . '/../includes/auth_session.php';
tracking_session_start();
tracking_send_private_headers();
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'pelanggan') {
    header('Location: ../pelanggan/dashboard.php', true, 302);
    exit();
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    $stmt = $conn->prepare(
        "SELECT id, username, password FROM users WHERE username = :username AND role = 'pelanggan'"
    );
    $stmt->execute(array(':username' => $username));
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user !== false && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION = array();
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = 'pelanggan';
        $_SESSION['last_activity'] = time();
        header('Location: ../pelanggan/dashboard.php', true, 303);
        exit();
    }

    $error = 'Username atau password pelanggan tidak valid.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8fafc">
    <title>Login Pelanggan - Tracking Resi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=20261204-login-spacing">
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
                <span class="eyebrow eyebrow-light">AREA PELANGGAN</span>
                <h1>Pantau semua pengiriman Anda.</h1>
                <p>Masuk untuk melihat ringkasan, detail, dan perjalanan paket yang terhubung dengan akun Anda.</p>
            </div>
            <span class="login-decoration" aria-hidden="true"></span>
        </section>
        <section class="login-panel">
            <div class="login-card">
                <a class="login-back-link" href="../index.php">← Kembali ke beranda</a>
                <span class="eyebrow">SELAMAT DATANG</span>
                <h2>Login Pelanggan</h2>
                <p class="login-subtitle">Masukkan username dan password akun pelanggan Anda.</p>
                <?php if ($error !== null): ?>
                    <div class="notice notice-danger" role="alert">
                        <span class="notice-icon" aria-hidden="true">!</span>
                        <div><strong>Login gagal</strong><p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p></div>
                    </div>
                <?php endif; ?>
                <form class="login-form" action="" method="POST">
                    <div class="form-field">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" autocomplete="username" required>
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" autocomplete="current-password" required>
                    </div>
                    <button class="button button-primary button-full" type="submit">Login ke Akun <span aria-hidden="true">→</span></button>
                </form>
                <p class="login-subtitle">Belum punya akun? <a class="text-link" href="registrasi_pelanggan.php">Daftar sebagai pelanggan</a></p>
                <p class="login-subtitle"><a class="text-link" href="login.php">Login administrator</a></p>
            </div>
        </section>
    </main>
    <script src="../assets/js/app.js"></script>
</body>
</html>

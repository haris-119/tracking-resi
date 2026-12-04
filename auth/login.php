<?php
require_once __DIR__ . '/../includes/auth_session.php';
tracking_session_start();
tracking_send_private_headers();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    $stmt = $conn->prepare('SELECT id, username, password, role FROM users WHERE username = :username');
    $stmt->execute(array(':username' => $username));
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user !== false && $user['role'] === 'admin' && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION = array();
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = 'admin';
        $_SESSION['last_activity'] = time();
        header('Location: ../admin/dashboard.php', true, 303);
        exit();
    } else {
        $error = 'Username atau password admin tidak valid.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tracking Resi</title>
    <meta name="theme-color" content="#f8fafc">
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
                <span class="eyebrow eyebrow-light">PANEL ADMINISTRATOR</span>
                <h1>Kelola pengiriman dengan lebih mudah.</h1>
                <p>Masuk untuk mengelola data pengiriman, pelanggan, dan riwayat perjalanan paket.</p>
            </div>
            <span class="login-decoration" aria-hidden="true"></span>
        </section>
        <section class="login-panel">
            <div class="login-card">
                <a class="login-back-link" href="../index.php">← Kembali ke beranda</a>
                <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
                <h2>Login Admin</h2>
                <p class="login-subtitle">Masukkan akun administrator Anda untuk melanjutkan.</p>
        <?php if (isset($error)): ?>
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
                    <button class="button button-primary button-full" type="submit">Login ke Dashboard <span aria-hidden="true">→</span></button>
                </form>
                <p class="login-subtitle"><a class="text-link" href="login_pelanggan.php">Login sebagai pelanggan</a></p>
            </div>
        </section>
    </main>
    <script src="../assets/js/app.js"></script>
</body>
</html>
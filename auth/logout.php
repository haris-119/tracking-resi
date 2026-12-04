<?php
require_once __DIR__ . '/../includes/auth_session.php';
tracking_session_start();
tracking_send_private_headers();

$loginPage = isset($_SESSION['role']) && $_SESSION['role'] === 'pelanggan'
    ? 'login_pelanggan.php'
    : 'login.php';

tracking_destroy_session();
header('Location: ' . $loginPage, true, 302);
exit();

<?php
$scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
$isAdminPage = strpos($scriptName, '/admin/') !== false;
$isCustomerPage = strpos($scriptName, '/pelanggan/') !== false;
$isPanelPage = $isAdminPage || $isCustomerPage;
$assetPrefix = $isPanelPage ? '../' : '';
?>
<?php if ($isPanelPage): ?>
    </main>
</div>
<?php else: ?>
    <footer class="site-footer" id="footer">
        <div class="footer-inner">
            <div class="footer-about">
                <a class="brand brand-light" href="index.php">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m3.75 7.5 8.25-4.2 8.25 4.2v9l-8.25 4.2-8.25-4.2v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="m3.9 7.6 8.1 4.1 8.1-4.1M12 11.8v8.4M8 5.4l8.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span>Tracking<span class="brand-accent">Resi</span></span>
                </a>
                <p>Pantau perjalanan paket Anda dengan mudah, cepat, dan akurat.</p>
            </div>
            <div class="footer-column">
                <h2>Navigasi</h2>
                <a href="index.php">Beranda</a>
                <a href="index.php#lacak">Lacak Paket</a>
                <a href="index.php#tentang">Tentang Kami</a>
            </div>
            <div class="footer-column">
                <h2>Layanan</h2>
                <a href="index.php#lacak">Pelacakan Pengiriman</a>
                <a href="auth/login_pelanggan.php">Login Pelanggan</a>
                <a href="auth/login.php">Administrator</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?php echo date('Y'); ?> Tracking Resi. Hak cipta dilindungi.</span>
            <span>Pengiriman transparan, dari awal hingga tujuan.</span>
        </div>
    </footer>
<?php endif; ?>
<script src="<?php echo $assetPrefix; ?>assets/js/app.js"></script>
</body>
</html>

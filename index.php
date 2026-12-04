<?php include 'includes/header.php'; ?>

<main>
    <section class="hero-section" id="lacak">
        <div class="hero-inner">
            <div class="hero-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> INFORMASI PENGIRIMAN DALAM GENGGAMAN</span>
                <h1>Lacak Pengiriman <span>Anda</span></h1>
                <p class="hero-description">Pantau perjalanan paket Anda dengan mudah, cepat, dan akurat.</p>
                <form class="tracking-form" action="tracking.php" method="POST">
                    <label class="sr-only" for="tracking-number">Nomor resi</label>
                    <span class="search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/>
                            <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input id="tracking-number" type="text" name="tracking_number" placeholder="Masukkan nomor resi Anda" required minlength="4" maxlength="50" pattern="[A-Za-z0-9\-]+" title="Gunakan huruf, angka, atau tanda hubung.">
                    <button class="button button-primary" type="submit">Lacak Sekarang <span aria-hidden="true">→</span></button>
                </form>
                <p class="hero-hint"><span aria-hidden="true">✓</span> Informasi pengiriman Anda mudah diakses kapan saja</p>
            </div>
            <div class="hero-art" aria-hidden="true">
                <div class="art-orbit orbit-one"></div>
                <div class="art-orbit orbit-two"></div>
                <div class="art-card art-card-main">
                    <div class="package-illustration">
                        <svg viewBox="0 0 240 220" fill="none">
                            <path d="m48 76 72-37 72 37v84l-72 38-72-38V76Z" fill="#DBEAFE" stroke="#2563EB" stroke-width="3" stroke-linejoin="round"/>
                            <path d="m48 76 72 38 72-38M120 114v84" stroke="#2563EB" stroke-width="3" stroke-linejoin="round"/>
                            <path d="m90 55 72 39v30l-72-39V55Z" fill="#BFDBFE" stroke="#2563EB" stroke-width="3" stroke-linejoin="round"/>
                            <path d="M92 94v28l18 10v-28L92 94Z" fill="#fff" stroke="#2563EB" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M141 142h31M141 153h22" stroke="#93C5FD" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="184" cy="54" r="17" fill="#DCFCE7"/>
                            <path d="m177 54 5 5 10-11" stroke="#16A34A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="art-card-caption">
                        <span class="caption-icon" aria-hidden="true">✓</span>
                        <span><strong>Paket Anda dalam perjalanan</strong><small>Informasi status yang mudah dipahami</small></span>
                    </div>
                </div>
                <div class="art-floating-label"><span class="floating-dot"></span> Pantau setiap langkah</div>
            </div>
        </div>
        <div class="hero-bottom-line" aria-hidden="true"></div>
    </section>

    <section class="section features-section" id="tentang">
        <div class="section-heading">
            <span class="eyebrow">DIBUAT UNTUK MEMUDAHKAN ANDA</span>
            <h2>Mengapa Memilih Kami?</h2>
            <p>Pengalaman melacak pengiriman yang praktis, jelas, dan tepercaya.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card">
                <span class="feature-icon icon-blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48 2.12 2.12m0-12.72-2.12 2.12m-8.48 8.48-2.12 2.12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.8"/></svg>
                </span>
                <h3>Pelacakan Real-Time</h3>
                <p>Pantau perkembangan status pengiriman dengan mudah.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon icon-violet" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M5 4.5h14v15H5zM8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3>Informasi Lengkap</h3>
                <p>Dapatkan informasi perjalanan paket secara transparan.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon icon-green" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 21s8-4 8-10V5l-8-3-8 3v6c0 6 8 10 8 10Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3>Aman dan Terpercaya</h3>
                <p>Informasi pengiriman dikelola dengan sistem yang terstruktur.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon icon-amber" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 12h16M12 4l8 8-8 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 6v12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <h3>Mudah Digunakan</h3>
                <p>Lacak paket hanya dengan memasukkan nomor resi.</p>
            </article>
        </div>
    </section>

    <section class="section steps-section">
        <div class="section-heading">
            <span class="eyebrow">TIGA LANGKAH SEDERHANA</span>
            <h2>Cara Melacak Paket</h2>
            <p>Ketahui posisi paket Anda tanpa proses yang rumit.</p>
        </div>
        <div class="steps-grid">
            <article class="step-card">
                <span class="step-number">01</span>
                <span class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 7h16v13H4zM8 7V4h8v3M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <h3>Masukkan Nomor Resi</h3>
                <p>Ketik nomor resi pada kolom pencarian di bagian atas.</p>
            </article>
            <article class="step-card">
                <span class="step-number">02</span>
                <span class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <h3>Klik Tombol Lacak</h3>
                <p>Kirim pencarian dan biarkan sistem menemukan informasi paket.</p>
            </article>
            <article class="step-card">
                <span class="step-number">03</span>
                <span class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M3 12s3.2-6 9-6 9 6 9 6-3.2 6-9 6-9-6-9-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.8"/></svg></span>
                <h3>Lihat Status Pengiriman</h3>
                <p>Lihat status terkini beserta riwayat perjalanan paket Anda.</p>
            </article>
        </div>
    </section>

    <section class="tracking-callout">
        <div>
            <span class="eyebrow">SIAP MELACAK PAKET?</span>
            <h2>Perjalanan paket, lebih mudah dipantau.</h2>
        </div>
        <a class="button button-light" href="#lacak">Lacak Paket <span aria-hidden="true">↑</span></a>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

-- Jalankan satu kali pada database db_tracking_resi yang sudah ada.
-- Kolom tambahan bersifat nullable agar seluruh data lama tetap tersimpan.
ALTER TABLE users
    ADD COLUMN telepon VARCHAR(20) NULL AFTER nama;

ALTER TABLE pengiriman
    ADD COLUMN customer_id INT NULL AFTER id,
    ADD KEY idx_pengiriman_customer_id (customer_id),
    ADD CONSTRAINT fk_pengiriman_customer
        FOREIGN KEY (customer_id) REFERENCES users(id)
        ON DELETE SET NULL;

-- Pengiriman lama yang nomornya cocok secara unik akan dihubungkan
-- ketika pemilik mendaftarkan akun pelanggan dengan nomor yang sama.

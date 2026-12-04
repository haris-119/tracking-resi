-- Jalankan satu kali setelah 20261201_customer_accounts.sql pada db_tracking_resi.
-- Relasi customer_id lama dipertahankan agar kompatibilitas dan data lama tidak hilang.
ALTER TABLE pengiriman
    ADD COLUMN pelanggan_id INT NULL AFTER customer_id,
    ADD KEY idx_pengiriman_pelanggan_id (pelanggan_id),
    ADD CONSTRAINT fk_pengiriman_pelanggan
        FOREIGN KEY (pelanggan_id) REFERENCES users(id)
        ON DELETE SET NULL;

-- Salin relasi lama hanya jika menunjuk ke akun yang benar-benar ber-role pelanggan.
UPDATE pengiriman p
JOIN users u ON u.id = p.customer_id AND u.role = 'pelanggan'
SET p.pelanggan_id = u.id
WHERE p.pelanggan_id IS NULL;

-- Cocokkan nomor telepon yang dinormalisasi. Hanya tautkan jika hasilnya unik.
UPDATE pengiriman p
JOIN (
    SELECT shipment.id, MIN(customer.id) AS pelanggan_id
    FROM pengiriman shipment
    JOIN (
        SELECT id, REGEXP_REPLACE(COALESCE(telepon_pengirim, ''), '[^0-9]', '') AS phone_digits
        FROM pengiriman
    ) shipment_phone ON shipment_phone.id = shipment.id
    JOIN (
        SELECT
            id,
            CASE
                WHEN LEFT(phone_digits, 2) = '00' THEN SUBSTRING(phone_digits, 3)
                WHEN LEFT(phone_digits, 1) = '0' THEN CONCAT('62', SUBSTRING(phone_digits, 2))
                ELSE phone_digits
            END AS phone_normalized
        FROM (
            SELECT id, REGEXP_REPLACE(COALESCE(telepon, ''), '[^0-9]', '') AS phone_digits
            FROM users
            WHERE role = 'pelanggan' AND telepon IS NOT NULL
        ) user_phones
    ) customer ON customer.phone_normalized = (
        CASE
            WHEN LEFT(shipment_phone.phone_digits, 2) = '00' THEN SUBSTRING(shipment_phone.phone_digits, 3)
            WHEN LEFT(shipment_phone.phone_digits, 1) = '0' THEN CONCAT('62', SUBSTRING(shipment_phone.phone_digits, 2))
            ELSE shipment_phone.phone_digits
        END
    )
    WHERE shipment.pelanggan_id IS NULL
      AND shipment_phone.phone_digits <> ''
    GROUP BY shipment.id
    HAVING COUNT(DISTINCT customer.id) = 1
) phone_matches ON phone_matches.id = p.id
SET p.pelanggan_id = phone_matches.pelanggan_id
WHERE p.pelanggan_id IS NULL;

-- Untuk data impor lama dengan telepon pengirim berbeda, gunakan nama lengkap
-- hanya sebagai fallback jika tepat satu akun pelanggan memiliki nama tersebut.
UPDATE pengiriman p
JOIN (
    SELECT shipment.id, MIN(customer.id) AS pelanggan_id
    FROM pengiriman shipment
    JOIN users customer
        ON customer.role = 'pelanggan'
        AND LOWER(TRIM(customer.nama)) = LOWER(TRIM(shipment.nama_pengirim))
    WHERE shipment.pelanggan_id IS NULL
      AND TRIM(shipment.nama_pengirim) <> ''
      AND NOT EXISTS (
          SELECT 1
          FROM users possible_customer
          WHERE possible_customer.role = 'pelanggan'
            AND REGEXP_REPLACE(COALESCE(possible_customer.telepon, ''), '[^0-9]', '') <> ''
            AND (
                CASE
                    WHEN LEFT(REGEXP_REPLACE(COALESCE(possible_customer.telepon, ''), '[^0-9]', ''), 2) = '00'
                        THEN SUBSTRING(REGEXP_REPLACE(COALESCE(possible_customer.telepon, ''), '[^0-9]', ''), 3)
                    WHEN LEFT(REGEXP_REPLACE(COALESCE(possible_customer.telepon, ''), '[^0-9]', ''), 1) = '0'
                        THEN CONCAT('62', SUBSTRING(REGEXP_REPLACE(COALESCE(possible_customer.telepon, ''), '[^0-9]', ''), 2))
                    ELSE REGEXP_REPLACE(COALESCE(possible_customer.telepon, ''), '[^0-9]', '')
                END
            ) = (
                CASE
                    WHEN LEFT(REGEXP_REPLACE(COALESCE(shipment.telepon_pengirim, ''), '[^0-9]', ''), 2) = '00'
                        THEN SUBSTRING(REGEXP_REPLACE(COALESCE(shipment.telepon_pengirim, ''), '[^0-9]', ''), 3)
                    WHEN LEFT(REGEXP_REPLACE(COALESCE(shipment.telepon_pengirim, ''), '[^0-9]', ''), 1) = '0'
                        THEN CONCAT('62', SUBSTRING(REGEXP_REPLACE(COALESCE(shipment.telepon_pengirim, ''), '[^0-9]', ''), 2))
                    ELSE REGEXP_REPLACE(COALESCE(shipment.telepon_pengirim, ''), '[^0-9]', '')
                END
            )
      )
    GROUP BY shipment.id
    HAVING COUNT(DISTINCT customer.id) = 1
) name_matches ON name_matches.id = p.id
SET p.pelanggan_id = name_matches.pelanggan_id
WHERE p.pelanggan_id IS NULL;

-- Sinkronkan relasi baru ke kolom lama tanpa menimpa tautan yang sudah ada.
UPDATE pengiriman
SET customer_id = pelanggan_id
WHERE customer_id IS NULL AND pelanggan_id IS NOT NULL;

-- Tegakkan role pelanggan di database, termasuk pada perubahan di luar aplikasi.
DELIMITER //
CREATE TRIGGER trg_pengiriman_pelanggan_insert
BEFORE INSERT ON pengiriman
FOR EACH ROW
BEGIN
    IF NEW.pelanggan_id IS NOT NULL
       AND NOT EXISTS (
           SELECT 1 FROM users
           WHERE id = NEW.pelanggan_id AND role = 'pelanggan'
       ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'pelanggan_id harus menunjuk akun ber-role pelanggan';
    END IF;
END//

CREATE TRIGGER trg_pengiriman_pelanggan_update
BEFORE UPDATE ON pengiriman
FOR EACH ROW
BEGIN
    IF NEW.pelanggan_id IS NOT NULL
       AND NOT EXISTS (
           SELECT 1 FROM users
           WHERE id = NEW.pelanggan_id AND role = 'pelanggan'
       ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'pelanggan_id harus menunjuk akun ber-role pelanggan';
    END IF;
END//

CREATE TRIGGER trg_users_keep_pelanggan_role
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    IF NEW.role <> 'pelanggan'
       AND EXISTS (
           SELECT 1 FROM pengiriman
           WHERE pelanggan_id = OLD.id
       ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Akun dengan pengiriman tertaut tidak dapat diubah menjadi admin';
    END IF;
END//
DELIMITER ;

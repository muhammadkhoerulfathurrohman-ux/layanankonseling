-- Objek laporan BK untuk MySQL 5.7+ / MariaDB Laragon.
-- Jalankan pada database aplikasi setelah seluruh migrasi selesai.

CREATE TABLE IF NOT EXISTS riwayat_status_jadwal (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    jadwal_layanan_id BIGINT UNSIGNED NOT NULL,
    status_lama VARCHAR(20) NOT NULL,
    status_baru VARCHAR(20) NOT NULL,
    diubah_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_riwayat_jadwal_tanggal (jadwal_layanan_id, diubah_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TRIGGER IF EXISTS trg_jadwal_status_audit;
DELIMITER $$
CREATE TRIGGER trg_jadwal_status_audit
AFTER UPDATE ON jadwal_layanan
FOR EACH ROW
BEGIN
    IF NOT (OLD.status <=> NEW.status) THEN
        INSERT INTO riwayat_status_jadwal (jadwal_layanan_id, status_lama, status_baru)
        VALUES (NEW.id, OLD.status, NEW.status);
    END IF;
END$$
DELIMITER ;

DROP FUNCTION IF EXISTS fn_jumlah_layanan_siswa;
DELIMITER $$
CREATE FUNCTION fn_jumlah_layanan_siswa(p_siswa_id BIGINT UNSIGNED)
RETURNS BIGINT UNSIGNED
READS SQL DATA
BEGIN
    DECLARE v_jumlah BIGINT UNSIGNED DEFAULT 0;
    SELECT COUNT(*) INTO v_jumlah FROM jurnals WHERE siswa_id = p_siswa_id;
    RETURN v_jumlah;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_rekap_layanan_bk;
DELIMITER $$
CREATE PROCEDURE sp_rekap_layanan_bk(
    IN p_kelas_id BIGINT UNSIGNED,
    IN p_tanggal_mulai DATE,
    IN p_tanggal_selesai DATE
)
READS SQL DATA
BEGIN
    SELECT jl.id AS jadwal_id, jl.tanggal, jl.jam, jl.status, jl.jenis_layanan,
           s.id AS siswa_id, s.nama AS nama_siswa, s.nis,
           k.id AS kelas_id, k.nama AS nama_kelas,
           gb.id AS guru_bk_id, gb.nama AS nama_guru_bk,
           j.id AS jurnal_id
    FROM jadwal_layanan jl
    INNER JOIN siswa s ON s.id = jl.siswa_id
    LEFT JOIN kelas k ON k.id = s.kelas_id
    LEFT JOIN guru_bk gb ON gb.id = jl.guru_bk_id
    LEFT JOIN jurnals j ON j.jadwal_id = jl.id
    WHERE (p_kelas_id IS NULL OR s.kelas_id = p_kelas_id)
      AND (p_tanggal_mulai IS NULL OR jl.tanggal >= p_tanggal_mulai)
      AND (p_tanggal_selesai IS NULL OR jl.tanggal <= p_tanggal_selesai)
    ORDER BY jl.tanggal DESC, jl.jam DESC, jl.id DESC;
END$$
DELIMITER ;

CREATE OR REPLACE VIEW v_rekap_layanan_bk AS
SELECT jl.id AS jadwal_id, jl.tanggal, jl.jam, jl.jam_selesai, jl.hari,
       jl.jenis_layanan, jl.status AS status_jadwal,
       s.id AS siswa_id, s.nama AS nama_siswa, s.nis,
       k.id AS kelas_id, k.nama AS nama_kelas,
       gb.id AS guru_bk_id, gb.nama AS nama_guru_bk,
       j.id AS jurnal_id, j.jenis_layanan AS jenis_layanan_jurnal
FROM jadwal_layanan jl
INNER JOIN siswa s ON s.id = jl.siswa_id
LEFT JOIN kelas k ON k.id = s.kelas_id
LEFT JOIN guru_bk gb ON gb.id = jl.guru_bk_id
LEFT JOIN jurnals j ON j.jadwal_id = jl.id;

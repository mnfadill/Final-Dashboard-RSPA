-- ===================================
-- DATABASE SCHEMA
-- RS Puri Asih Dashboard
-- ===================================

-- Tabel: polis
-- Menyimpan data poliklinik
CREATE TABLE polis (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nama_poli VARCHAR(255) NOT NULL,
    kode_poli VARCHAR(255) NOT NULL UNIQUE,
    deskripsi TEXT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Tabel: kunjungan_pasiens
-- Menyimpan data kunjungan pasien ke poliklinik
CREATE TABLE kunjungan_pasiens (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    poli_id BIGINT UNSIGNED NOT NULL,
    no_rm VARCHAR(255) NULL,
    nama_pasien VARCHAR(255) NOT NULL,
    jenis_kunjungan ENUM('baru', 'kontrol') DEFAULT 'baru',
    tanggal_kunjungan DATE NOT NULL,
    waktu_kunjungan TIME NULL,
    keluhan TEXT NULL,
    status ENUM('menunggu', 'diperiksa', 'selesai') DEFAULT 'menunggu',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    -- Foreign Key
    FOREIGN KEY (poli_id) REFERENCES polis(id) ON DELETE CASCADE,
    
    -- Indexes untuk optimasi query
    INDEX idx_tanggal_kunjungan (tanggal_kunjungan),
    INDEX idx_poli_tanggal (poli_id, tanggal_kunjungan)
);

-- ===================================
-- DATA SEED - POLI
-- ===================================

INSERT INTO polis (nama_poli, kode_poli, deskripsi, is_active) VALUES
('Poli Umum', 'POL-001', 'Pelayanan kesehatan umum untuk berbagai keluhan', TRUE),
('Poli Gigi', 'POL-002', 'Pelayanan kesehatan gigi dan mulut', TRUE),
('Poli Anak', 'POL-003', 'Pelayanan kesehatan khusus anak-anak', TRUE),
('Poli Mata', 'POL-004', 'Pelayanan kesehatan mata', TRUE),
('Poli Jantung', 'POL-005', 'Pelayanan kesehatan jantung dan pembuluh darah', TRUE),
('Poli Kulit', 'POL-006', 'Pelayanan kesehatan kulit dan kelamin', TRUE),
('Poli Penyakit Dalam', 'POL-007', 'Pelayanan kesehatan penyakit dalam', TRUE),
('Poli Bedah', 'POL-008', 'Pelayanan kesehatan bedah', TRUE);

-- ===================================
-- CONTOH DATA - KUNJUNGAN PASIEN
-- ===================================

-- Kunjungan hari ini ke Poli Umum
INSERT INTO kunjungan_pasiens 
(poli_id, no_rm, nama_pasien, jenis_kunjungan, tanggal_kunjungan, waktu_kunjungan, keluhan, status) 
VALUES
(1, 'RM000001', 'Budi Santoso', 'baru', CURDATE(), '08:30:00', 'Demam dan batuk', 'selesai'),
(1, 'RM000002', 'Siti Aminah', 'kontrol', CURDATE(), '09:00:00', 'Kontrol tekanan darah', 'selesai'),
(1, 'RM000003', 'Ahmad Hidayat', 'baru', CURDATE(), '09:30:00', 'Sakit kepala', 'diperiksa'),
(1, 'RM000004', 'Dewi Lestari', 'kontrol', CURDATE(), '10:00:00', 'Kontrol diabetes', 'menunggu');

-- Kunjungan hari ini ke Poli Anak
INSERT INTO kunjungan_pasiens 
(poli_id, no_rm, nama_pasien, jenis_kunjungan, tanggal_kunjungan, waktu_kunjungan, keluhan, status) 
VALUES
(3, 'RM000005', 'Andi Pratama', 'baru', CURDATE(), '08:00:00', 'Demam tinggi', 'selesai'),
(3, 'RM000006', 'Putri Maharani', 'kontrol', CURDATE(), '08:30:00', 'Kontrol tumbuh kembang', 'selesai'),
(3, 'RM000007', 'Rizki Fadilah', 'baru', CURDATE(), '09:00:00', 'Batuk pilek', 'menunggu');

-- ===================================
-- QUERY BERGUNA
-- ===================================

-- 1. Total kunjungan hari ini
SELECT COUNT(*) as total_hari_ini
FROM kunjungan_pasiens
WHERE DATE(tanggal_kunjungan) = CURDATE();

-- 2. Total kunjungan kemarin
SELECT COUNT(*) as total_kemarin
FROM kunjungan_pasiens
WHERE DATE(tanggal_kunjungan) = DATE_SUB(CURDATE(), INTERVAL 1 DAY);

-- 3. Perbandingan kunjungan per poli (hari ini vs kemarin)
SELECT 
    p.nama_poli,
    p.kode_poli,
    COUNT(CASE WHEN DATE(kp.tanggal_kunjungan) = CURDATE() THEN 1 END) as hari_ini,
    COUNT(CASE WHEN DATE(kp.tanggal_kunjungan) = DATE_SUB(CURDATE(), INTERVAL 1 DAY) THEN 1 END) as kemarin,
    COUNT(CASE WHEN DATE(kp.tanggal_kunjungan) = CURDATE() THEN 1 END) - 
    COUNT(CASE WHEN DATE(kp.tanggal_kunjungan) = DATE_SUB(CURDATE(), INTERVAL 1 DAY) THEN 1 END) as selisih
FROM polis p
LEFT JOIN kunjungan_pasiens kp ON p.id = kp.poli_id
WHERE p.is_active = TRUE
GROUP BY p.id, p.nama_poli, p.kode_poli
ORDER BY hari_ini DESC;

-- 4. Poli tersibuk hari ini
SELECT 
    p.nama_poli,
    COUNT(kp.id) as total_kunjungan
FROM polis p
LEFT JOIN kunjungan_pasiens kp ON p.id = kp.poli_id
WHERE DATE(kp.tanggal_kunjungan) = CURDATE()
GROUP BY p.id, p.nama_poli
ORDER BY total_kunjungan DESC
LIMIT 1;

-- 5. Trend kunjungan 7 hari terakhir
SELECT 
    DATE(tanggal_kunjungan) as tanggal,
    COUNT(*) as total_kunjungan
FROM kunjungan_pasiens
WHERE tanggal_kunjungan >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
GROUP BY DATE(tanggal_kunjungan)
ORDER BY tanggal ASC;

-- 6. Detail kunjungan hari ini
SELECT 
    p.nama_poli,
    kp.no_rm,
    kp.nama_pasien,
    kp.jenis_kunjungan,
    kp.waktu_kunjungan,
    kp.keluhan,
    kp.status
FROM kunjungan_pasiens kp
JOIN polis p ON kp.poli_id = p.id
WHERE DATE(kp.tanggal_kunjungan) = CURDATE()
ORDER BY kp.waktu_kunjungan ASC;

-- 7. Statistik per jenis kunjungan
SELECT 
    jenis_kunjungan,
    COUNT(*) as total
FROM kunjungan_pasiens
WHERE DATE(tanggal_kunjungan) = CURDATE()
GROUP BY jenis_kunjungan;

-- 8. Pasien yang sedang menunggu
SELECT 
    p.nama_poli,
    kp.no_rm,
    kp.nama_pasien,
    kp.waktu_kunjungan
FROM kunjungan_pasiens kp
JOIN polis p ON kp.poli_id = p.id
WHERE DATE(kp.tanggal_kunjungan) = CURDATE()
  AND kp.status = 'menunggu'
ORDER BY kp.waktu_kunjungan ASC;

-- 9. Rata-rata kunjungan per hari (7 hari terakhir)
SELECT 
    AVG(daily_count) as rata_rata_kunjungan
FROM (
    SELECT 
        DATE(tanggal_kunjungan) as tanggal,
        COUNT(*) as daily_count
    FROM kunjungan_pasiens
    WHERE tanggal_kunjungan >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(tanggal_kunjungan)
) as daily_stats;

-- 10. Top 3 poli tersibuk (7 hari terakhir)
SELECT 
    p.nama_poli,
    COUNT(kp.id) as total_kunjungan
FROM polis p
LEFT JOIN kunjungan_pasiens kp ON p.id = kp.poli_id
WHERE kp.tanggal_kunjungan >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
GROUP BY p.id, p.nama_poli
ORDER BY total_kunjungan DESC
LIMIT 3;

-- ===================================
-- MAINTENANCE QUERIES
-- ===================================

-- Hapus data kunjungan lebih dari 1 tahun
DELETE FROM kunjungan_pasiens
WHERE tanggal_kunjungan < DATE_SUB(CURDATE(), INTERVAL 1 YEAR);

-- Backup data kunjungan ke tabel history (jika ada)
-- CREATE TABLE kunjungan_pasiens_history LIKE kunjungan_pasiens;
-- INSERT INTO kunjungan_pasiens_history SELECT * FROM kunjungan_pasiens WHERE tanggal_kunjungan < DATE_SUB(CURDATE(), INTERVAL 6 MONTH);

-- Check integritas data
SELECT 
    'Total Poli' as metric,
    COUNT(*) as value
FROM polis
UNION ALL
SELECT 
    'Poli Aktif' as metric,
    COUNT(*) as value
FROM polis WHERE is_active = TRUE
UNION ALL
SELECT 
    'Total Kunjungan' as metric,
    COUNT(*) as value
FROM kunjungan_pasiens
UNION ALL
SELECT 
    'Kunjungan Hari Ini' as metric,
    COUNT(*) as value
FROM kunjungan_pasiens WHERE DATE(tanggal_kunjungan) = CURDATE();

-- ===================================
-- INDEXES OPTIMIZATION
-- ===================================

-- Sudah ada index di migration, tapi untuk referensi:
-- CREATE INDEX idx_tanggal_kunjungan ON kunjungan_pasiens(tanggal_kunjungan);
-- CREATE INDEX idx_poli_tanggal ON kunjungan_pasiens(poli_id, tanggal_kunjungan);
-- CREATE INDEX idx_status ON kunjungan_pasiens(status);

-- Check index usage
-- SHOW INDEX FROM kunjungan_pasiens;
-- EXPLAIN SELECT * FROM kunjungan_pasiens WHERE DATE(tanggal_kunjungan) = CURDATE();


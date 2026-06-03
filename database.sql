-- Database: igd_sistem_pakar
-- Host: localhost
-- Port: 3306

CREATE DATABASE IF NOT EXISTS igd_sistem_pakar;
USE igd_sistem_pakar;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: pasien
CREATE TABLE IF NOT EXISTS pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    umur INT NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    keluhan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: gejala
CREATE TABLE IF NOT EXISTS gejala (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(200) NOT NULL,
    bobot DECIMAL(5,2) DEFAULT 1.0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: penyakit
CREATE TABLE IF NOT EXISTS penyakit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    solusi TEXT,
    tingkat_kegawatan ENUM('Rendah', 'Sedang', 'Tinggi', 'Kritis') DEFAULT 'Sedang',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: basis_pengetahuan (relasi antara gejala dan penyakit)
CREATE TABLE IF NOT EXISTS basis_pengetahuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gejala_id INT NOT NULL,
    penyakit_id INT NOT NULL,
    nilai_keyakinan DECIMAL(5,2) DEFAULT 0.5,
    FOREIGN KEY (gejala_id) REFERENCES gejala(id) ON DELETE CASCADE,
    FOREIGN KEY (penyakit_id) REFERENCES penyakit(id) ON DELETE CASCADE,
    UNIQUE KEY unique_gejala_penyakit (gejala_id, penyakit_id)
) ENGINE=InnoDB;

-- Table: hasil_diagnosa
CREATE TABLE IF NOT EXISTS hasil_diagnosa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasien_id INT NOT NULL,
    penyakit_id INT,
    persentase_keyakinan DECIMAL(5,2),
    prioritas_triase ENUM('Merah', 'Kuning', 'Hijau') DEFAULT 'Hijau',
    saran_tindakan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (penyakit_id) REFERENCES penyakit(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Insert default admin (username: Dokter, password: 123456)
INSERT INTO admin (nama_lengkap, username, password) 
VALUES ('Dokter Utama', 'Dokter', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample gejala
INSERT INTO gejala (kode, nama, bobot) VALUES
('G001', 'Demam tinggi (>38°C)', 1.0),
('G002', 'Sakit kepala berat', 0.8),
('G003', 'Mual dan muntah', 0.7),
('G004', 'Pusing', 0.6),
('G005', 'Lemas', 0.5),
('G006', 'Nyeri dada', 1.0),
('G007', 'Sesak napas', 1.0),
('G008', 'Batuk', 0.5),
('G009', 'Nyeri perut', 0.8),
('G010', 'Diare', 0.6),
('G011', 'Mengigil', 0.7),
('G012', 'Keringat malam', 0.5),
('G013', 'Penurunan kesadaran', 1.0),
('G014', 'Kejang', 1.0),
('G015', 'Pendarahan', 1.0),
('G016', 'Pembengkakan', 0.6),
('G017', 'Kuning pada kulit/mata', 0.8),
('G018', 'Bersihan jalan napas terganggu', 1.0),
('G019', 'Tekanan darah rendah', 0.8),
('G020', 'Detak jantung cepat', 0.7);

-- Insert sample penyakit
INSERT INTO penyakit (kode, nama, deskripsi, solusi, tingkat_kegawatan) VALUES
('P001', 'Demam Berdarah Dengue', 'Penyakit infeksi virus yang ditularkan melalui gigitan nyamuk Aedes Aegypti', 'Istirahat cukup, minum cairan cukup, paracetamol untuk demam, segera ke RS jika gejala memburuk', 'Tinggi'),
('P002', 'Malaria', 'Penyakit infeksi parasit yang ditularkan melalui gigitan nyamuk Anopheles', 'Pengobatan dengan obat antimalaria sesuai rekomendasi dokter, istirahat cukup', 'Tinggi'),
('P003', 'Typhoid', 'Infeksi bakteri Salmonella Typhi yang menyerang saluran pencernaan', 'Antibiotik sesuai resep dokter, istirahat, makan makanan mudah dicerna', 'Sedang'),
('P004', 'Penyakit Jantung', 'Gangguan pada fungsi jantung yang dapat mengancam jiwa', 'EKG, pemeriksaan jantung, pengobatan sesuai diagnosis, rujukan ke dokter spesialis jantung', 'Kritis'),
('P005', 'Asma', 'Penyakit peradangan kronis saluran napas yang menyebabkan sesak', 'Bronkodilator, kortikosteroid bila perlu, hindari pemicu, segera ke RS jika serangan berat', 'Sedang'),
('P006', 'Pneumonia', 'Infeksi paru-paru yang menyebabkan radang pada alveoli', 'Antibiotik, istirahat, cairan cukup, oksigen bila perlu', 'Tinggi'),
('P007', 'Gastroenteritis', 'Infeksi saluran pencernaan yang menyebabkan muntah dan diare', 'Rehidrasi oral, elektrolit, antibiotik bila disebabkan bakteri, makanan lembut', 'Sedang'),
('P008', 'Hipoglikemia', 'Kondisi kadar gula darah rendah di bawah normal', 'Pemberian glukosa oral atau infuse, pemantauan gula darah, identifikasi penyebab', 'Kritis'),
('P009', 'Stroke', 'Gangguan aliran darah ke otak yang menyebabkan kerusakan otak', 'CT scan/MRI, trombolitik bila indikasi, perawatan intensif, rehabilitasi', 'Kritis'),
('P010', 'Cholecystitis', 'Radang kantung empedu yang menyebabkan nyeri perut kanan atas', 'Puasa, antibiotik IV, operasi kolesistektomi bila diperlukan', 'Tinggi');

-- Insert basis pengetahuan (relasi gejala - penyakit dengan nilai keyakinan)
INSERT INTO basis_pengetahuan (gejala_id, penyakit_id, nilai_keyakinan) VALUES
-- Demam Berdarah Dengue
(1, 1, 1.0), (11, 1, 0.8), (2, 1, 0.7), (3, 1, 0.6), (4, 1, 0.5), (16, 1, 0.7),
-- Malaria
(1, 2, 1.0), (11, 2, 0.9), (12, 2, 0.8), (3, 2, 0.7), (5, 2, 0.6), (17, 2, 0.5),
-- Typhoid
(1, 3, 0.9), (3, 3, 0.8), (9, 3, 0.7), (5, 3, 0.6), (4, 3, 0.5),
-- Penyakit Jantung
(6, 4, 1.0), (7, 4, 0.9), (19, 4, 0.8), (20, 4, 0.7), (4, 4, 0.5), (5, 4, 0.6),
-- Asma
(7, 5, 1.0), (18, 5, 0.9), (8, 5, 0.6), (4, 5, 0.5),
-- Pneumonia
(1, 6, 0.9), (7, 6, 1.0), (8, 6, 0.8), (19, 6, 0.7), (5, 6, 0.6),
-- Gastroenteritis
(3, 7, 1.0), (10, 7, 0.9), (9, 7, 0.7), (1, 7, 0.6), (5, 7, 0.5),
-- Hipoglikemia
(4, 8, 0.8), (5, 8, 0.7), (13, 8, 1.0), (19, 8, 0.7), (3, 8, 0.5),
-- Stroke
(13, 9, 1.0), (14, 9, 0.9), (2, 9, 0.7), (6, 9, 0.5), (7, 9, 0.6),
-- Cholecystitis
(9, 10, 1.0), (17, 10, 0.8), (1, 10, 0.7), (3, 10, 0.6), (6, 10, 0.5);

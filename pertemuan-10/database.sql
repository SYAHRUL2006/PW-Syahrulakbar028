-- Jalankan di phpMyAdmin (tab SQL) atau MySQL CLI
CREATE DATABASE IF NOT EXISTS dt_kampus CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE dt_kampus;

CREATE TABLE IF NOT EXISTS t_mahasiswa (
    nim            VARCHAR(15)  NOT NULL PRIMARY KEY,
    nama           VARCHAR(100) NOT NULL,
    prodi          VARCHAR(50)  NOT NULL,
    jenis_kelamin  VARCHAR(15)  NOT NULL,
    alamat         VARCHAR(150) NOT NULL
);

INSERT INTO t_mahasiswa (nim, nama, prodi, jenis_kelamin, alamat) VALUES
('2611001', 'Andi Pratama',    'Sistem Informasi', 'Laki-laki', 'Jl. Merdeka No. 10, Pangkalpinang'),
('2611002', 'Siti Aisyah',     'Sistem Informasi', 'Perempuan', 'Jl. Ahmad Yani No. 5, Pangkalpinang'),
('2611003', 'Budi Santoso',    'Teknik Informatika', 'Laki-laki', 'Jl. Sudirman No. 21, Pangkalpinang'),
('2611004', 'Dewi Lestari',    'Teknik Informatika', 'Perempuan', 'Jl. Depati Amir No. 8, Pangkalpinang'),
('2611005', 'Rizky <Ramadhan>', 'Sistem Informasi', 'Laki-laki', 'Jl. Kenanga No. 3 & Blok B'); -- uji htmlspecialchars

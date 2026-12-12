-- Jalankan sekali pada database db_ppdb yang sudah ada untuk mengaktifkan akun login.
USE db_ppdb;

CREATE TABLE IF NOT EXISTS akun (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nisn VARCHAR(10) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('siswa', 'admin') NOT NULL DEFAULT 'siswa',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Untuk memberi role admin, ubah NISN akun pengelola secara manual:
-- UPDATE akun SET role = 'admin' WHERE nisn = 'NISN_PENGELOLA';

CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;


CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  sampul VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS anggota (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat VARCHAR(200) NOT NULL
);

CREATE TABLE IF NOT EXISTS peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  buku_id INT NOT NULL,
  anggota_id INT NOT NULL,
  tgl_pinjam DATE NOT NULL,
  tgl_kembali DATE,
  FOREIGN KEY (buku_id) REFERENCES buku(id),
  FOREIGN KEY (anggota_id) REFERENCES anggota(id)
);


-- Akun demo: admin / admin123
INSERT IGNORE INTO users (username, password) VALUES ('admin', '$2y$10$jvvJgPMaIHqfZm4Xy9Ol0eYP2QsPGyIH1t.AIAoCghK2iSkLNloMy');

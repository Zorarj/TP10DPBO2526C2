CREATE DATABASE IF NOT EXISTS db_perpustakaan CHARACTER SET utf8mb4;
USE db_perpustakaan;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE anggota (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NULL,
  alamat VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  tahun_terbit YEAR NULL,
  stok INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_buku_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  anggota_id INT NOT NULL,
  buku_id INT NOT NULL,
  tanggal_pinjam DATE NOT NULL,
  tanggal_kembali DATE NULL,
  status ENUM('Dipinjam','Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
  CONSTRAINT fk_pinjam_anggota FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pinjam_buku FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Teknologi','Buku pemrograman dan komputer'),
('Novel','Fiksi dan sastra');
INSERT INTO anggota (nama, email, telepon, alamat) VALUES
('Rina Putri','rina@mail.com','081234567890','Bandung');
INSERT INTO buku (kategori_id, judul, penulis, tahun_terbit, stok) VALUES
(1,'Belajar PHP Native','Budi Santoso',2022,5),
(2,'Laskar Pelangi','Andrea Hirata',2005,3);
INSERT INTO peminjaman (anggota_id, buku_id, tanggal_pinjam, status) VALUES
(1,1,CURDATE(),'Dipinjam');

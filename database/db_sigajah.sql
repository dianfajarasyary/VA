SET FOREIGN_KEY_CHECKS=0;
SET NAMES utf8mb4;

CREATE DATABASE db_sigajah2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_sigajah2;

---------------------------------------------------------
-- 1. tbl_kategori
---------------------------------------------------------
DROP TABLE IF EXISTS tbl_kategori;

CREATE TABLE tbl_kategori (
  id_kategori INT NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(255) NOT NULL,
  PRIMARY KEY (id_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tbl_kategori VALUES
(1,'Baby Sitter'),(2,'Tukang Kebun'),(3,'Supir'),(4,'Pembantu');

---------------------------------------------------------
-- 2. tbl_user
---------------------------------------------------------
DROP TABLE IF EXISTS tbl_user;

CREATE TABLE tbl_user (
  id_user INT NOT NULL AUTO_INCREMENT,
  anggota_id VARCHAR(50) NOT NULL,
  user VARCHAR(255) NOT NULL,
  pass VARCHAR(255) NOT NULL,
  level VARCHAR(255) NOT NULL,
  nama VARCHAR(255) NOT NULL,
  tempat_lahir VARCHAR(255) NOT NULL,
  tgl_lahir VARCHAR(255) NOT NULL,
  jenkel VARCHAR(255) NOT NULL,
  alamat TEXT NOT NULL,
  telepon VARCHAR(25) NOT NULL,
  email VARCHAR(255) NOT NULL,
  tgl_bergabung VARCHAR(255) NOT NULL,
  foto VARCHAR(255) NOT NULL,
  rekening TEXT NOT NULL,
  status ENUM('Aktif','Non Aktif') NOT NULL DEFAULT 'Aktif',
  PRIMARY KEY (id_user),
  UNIQUE KEY (anggota_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tbl_user VALUES
(1,'AG001','riri','202cb962ac59075b964b07152d234b70','Pemilik','Ririn','Solo','2000-05-10','Laki-Laki','Yogyakarta','081234567890','rianto@gmail.com','2019-11-20','1685367022-user.jpg','','Aktif'),
(2,'AG002','ayu','202cb962ac59075b964b07152d234b70','Customer','Ayu','Pati','2002-06-22','Perempuan','Pati','082123456789','silvaniviolita@gmail.com','2021-08-30','1683872301.png','','Aktif'),
(3,'AG003','sosha','202cb962ac59075b964b07152d234b70','Admin','Sosha','Cilacap','2001-01-12','Perempuan','Cilacap','085212237907','arlinda@gmail.com','2022-01-20','1683872290.png','','Aktif'),
(10,'AG0010','ali','202cb962ac59075b964b07152d234b70','Pekerja','Ali','Cilacap','1994-12-12','Laki-Laki','hkkkj','0899993341','a.y@gmail.com','2023-05-03','1685368376.jpg','','Aktif'),
(11,'AG0011','anggi','202cb962ac59075b964b07152d234b70','Pekerja','Reza','Cilacap','1994-02-03','Laki-Laki','asda','08122242131','a.yulistianto@gmail.com','2023-05-03','1683116852.png','','Aktif'),
(12,'AG0012','anggi1','202cb962ac59075b964b07152d234b70','Customer','Anggi Yulistianto','Cilacap','1993-10-31','Laki-Laki','Cilacap','081231123321','a@gm.com','2023-05-07','1683872311.png','','Aktif'),
(13,'AG0013','ari','202cb962ac59075b964b07152d234b70','Pekerja','Ari','Cilacap','1992-10-21','Laki-Laki','Jln Kawi','08912331231','a.yulistianto@gmail.com','2023-05-12','1683872264.png','','Aktif'),
(14,'AG0014','dwi','202cb962ac59075b964b07152d234b70','Pekerja','Dwi','Cilacap','2004-11-12','Perempuan','Cilacap','08912331231','dwi@gmail.com','2023-05-12','1683873790.png','','Aktif');

---------------------------------------------------------
-- 3. tbl_rating
---------------------------------------------------------
DROP TABLE IF EXISTS tbl_rating;

CREATE TABLE tbl_rating (
  id_rating INT NOT NULL AUTO_INCREMENT,
  rating VARCHAR(30) NOT NULL,
  nilai INT NOT NULL,
  icon TEXT NOT NULL,
  PRIMARY KEY (id_rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tbl_rating VALUES
(6,'Sangat Puas',5,'*'),
(7,'Puas',4,''),
(8,'Cukup',3,'*'),
(9,'Buruk',2,''),
(10,'Sangat Buruk',1,'*');

---------------------------------------------------------
-- 4. tbl_status_pembayaran
---------------------------------------------------------
DROP TABLE IF EXISTS tbl_status_pembayaran;

CREATE TABLE tbl_status_pembayaran (
  id_status_pembayaran INT NOT NULL AUTO_INCREMENT,
  status_pembayaran ENUM('Pembayaran Cash','Belum Dibayar','Menunggu','Lunas','Gagal') NOT NULL,
  PRIMARY KEY (id_status_pembayaran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tbl_status_pembayaran VALUES
(1,'Belum Dibayar'),
(2,'Menunggu'),
(3,'Pembayaran Cash'),
(4,'Lunas'),
(5,'Gagal');

---------------------------------------------------------
-- 5. tbl_status_sewa
---------------------------------------------------------
DROP TABLE IF EXISTS tbl_status_sewa;

CREATE TABLE tbl_status_sewa (
  id_status_sewa INT NOT NULL AUTO_INCREMENT,
  status_sewa ENUM('Menunggu','Bekerja','Selesai','Dibatalkan') NOT NULL,
  PRIMARY KEY (id_status_sewa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tbl_status_sewa VALUES
(1,'Menunggu'),
(2,'Bekerja'),
(3,'Selesai'),
(4,'Dibatalkan');

---------------------------------------------------------
-- 6. tbl_pekerja
---------------------------------------------------------
DROP TABLE IF EXISTS tbl_pekerja;

CREATE TABLE tbl_pekerja (
  id_pekerja INT NOT NULL AUTO_INCREMENT,
  anggota_id VARCHAR(50) NOT NULL,
  id_kategori INT NOT NULL,
  tarif VARCHAR(8) NOT NULL,
  deskripsi TEXT NOT NULL,
  PRIMARY KEY (id_pekerja),
  UNIQUE KEY (anggota_id),
  KEY (id_kategori),
  CONSTRAINT fk_pekerja_kategori FOREIGN KEY (id_kategori) REFERENCES tbl_kategori(id_kategori)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pekerja_user FOREIGN KEY (anggota_id) REFERENCES tbl_user(anggota_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tbl_pekerja VALUES
(12,'AG0010',4,'40000','Lorem ipsum...'),
(13,'AG0011',3,'35000','Lorem ipsum...'),
(14,'AG0013',3,'50000','Lorem ipsum...'),
(15,'AG0014',1,'35000','Lorem ipsum...');

---------------------------------------------------------
-- 7. tbl_sewa  
-- PERBAIKAN TERPENTING: anggota_id_pekerja VARCHAR(50)
---------------------------------------------------------
DROP TABLE IF EXISTS tbl_sewa;

CREATE TABLE tbl_sewa (
  id_sewa INT NOT NULL AUTO_INCREMENT,
  sewa_id VARCHAR(255) NOT NULL,
  anggota_id VARCHAR(50) NOT NULL,
  anggota_id_pekerja VARCHAR(50) NOT NULL,
  id_status_sewa INT NOT NULL,
  tgl_sewa VARCHAR(255) NOT NULL,
  jam_mulai TIME NOT NULL,
  lama_sewa INT NOT NULL,
  metode_pembayaran ENUM('Cash','Transfer') NOT NULL,
  id_status_pembayaran INT NOT NULL,
  tgl_balik VARCHAR(255) NOT NULL,
  id_rating INT NOT NULL,
  saran TEXT,
  kritik TEXT,
  tgl_kembali VARCHAR(255),
  keterangan_pembayaran TEXT NOT NULL,
  bukti_bayar TEXT NOT NULL,
  notif ENUM('admin','pekerja','customer','selesai') NOT NULL DEFAULT 'admin',
  total_bayar INT NOT NULL,
  PRIMARY KEY (id_sewa),

  CONSTRAINT fk_sewa_user FOREIGN KEY (anggota_id)
    REFERENCES tbl_user(anggota_id)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT fk_sewa_pekerja FOREIGN KEY (anggota_id_pekerja)
    REFERENCES tbl_pekerja(anggota_id)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT fk_sewa_status_sewa FOREIGN KEY (id_status_sewa)
    REFERENCES tbl_status_sewa(id_status_sewa)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT fk_sewa_status_pemb FOREIGN KEY (id_status_pembayaran)
    REFERENCES tbl_status_pembayaran(id_status_pembayaran)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS=1;

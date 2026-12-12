-- ============================================================
-- FINAL PROJECT SISTEM BASIS DATA - IF26D (Kelompok 9)
-- Sistem Manajemen Relawan dan Kegiatan Sosial Mahasiswa
-- Cara impor: SQLyog/phpMyAdmin -> jalankan seluruh file ini.
-- (Di hosting: hapus 3 baris DROP/CREATE DATABASE/USE jika DB sudah
--  dibuatkan, lalu pilih database tsb sebelum impor.)
-- ============================================================

DROP DATABASE IF EXISTS relawan_db;
CREATE DATABASE relawan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE relawan_db;

-- ============================================================
-- BAGIAN 1. DDL - CREATE TABLE (9 tabel: 8 inti + 1 log trigger)
-- ============================================================

-- Master
CREATE TABLE organisasi (
  id_organisasi   INT AUTO_INCREMENT PRIMARY KEY,
  nama_organisasi VARCHAR(100) NOT NULL UNIQUE,
  email           VARCHAR(100) NULL,
  no_telp         VARCHAR(20)  NULL
) ENGINE=InnoDB;

CREATE TABLE lokasi (
  id_lokasi   INT AUTO_INCREMENT PRIMARY KEY,
  nama_lokasi VARCHAR(100) NOT NULL,
  alamat      VARCHAR(200) NULL,
  kota        VARCHAR(60)  NOT NULL
) ENGINE=InnoDB;

CREATE TABLE relawan (
  id_relawan  INT AUTO_INCREMENT PRIMARY KEY,
  nim         VARCHAR(20)  NOT NULL UNIQUE,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(100) NULL,
  no_hp       VARCHAR(15)  NULL,
  prodi       VARCHAR(60)  NOT NULL,
  tgl_daftar  DATE NOT NULL DEFAULT (CURRENT_DATE)
) ENGINE=InnoDB;

-- Transaksi
CREATE TABLE kegiatan (
  id_kegiatan   INT AUTO_INCREMENT PRIMARY KEY,
  id_organisasi INT NOT NULL,
  id_lokasi     INT NOT NULL,
  nama_kegiatan VARCHAR(150) NOT NULL,
  deskripsi     TEXT NULL,
  tgl_mulai     DATE NOT NULL,
  tgl_selesai   DATE NOT NULL,
  kuota         INT NOT NULL DEFAULT 10,
  status        ENUM('Direncanakan','Berlangsung','Selesai','Dibatalkan') NOT NULL DEFAULT 'Direncanakan',
  CONSTRAINT fk_kegiatan_organisasi FOREIGN KEY (id_organisasi) REFERENCES organisasi(id_organisasi) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_kegiatan_lokasi     FOREIGN KEY (id_lokasi)     REFERENCES lokasi(id_lokasi)         ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pendaftaran_relawan (
  id_pendaftaran INT AUTO_INCREMENT PRIMARY KEY,
  id_relawan     INT NOT NULL,
  id_kegiatan    INT NOT NULL,
  tgl_pendaftaran DATE NOT NULL DEFAULT (CURRENT_DATE),
  status         ENUM('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
  CONSTRAINT uq_relawan_kegiatan UNIQUE (id_relawan, id_kegiatan),
  CONSTRAINT fk_daftar_relawan  FOREIGN KEY (id_relawan)  REFERENCES relawan(id_relawan)  ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_daftar_kegiatan FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id_kegiatan) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tugas_relawan (
  id_tugas       INT AUTO_INCREMENT PRIMARY KEY,
  id_pendaftaran INT NOT NULL,
  nama_tugas     VARCHAR(100) NOT NULL,
  deskripsi      VARCHAR(255) NULL,
  status         ENUM('Belum','Proses','Selesai') NOT NULL DEFAULT 'Belum',
  CONSTRAINT fk_tugas_pendaftaran FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran_relawan(id_pendaftaran) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE kehadiran (
  id_kehadiran   INT AUTO_INCREMENT PRIMARY KEY,
  id_pendaftaran INT NOT NULL,
  tanggal        DATE NOT NULL,
  status         ENUM('Hadir','Izin','Alpa') NOT NULL,
  jam_masuk      TIME NULL,
  jam_keluar     TIME NULL,
  CONSTRAINT uq_hadir_hari UNIQUE (id_pendaftaran, tanggal),
  CONSTRAINT fk_hadir_pendaftaran FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran_relawan(id_pendaftaran) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE dokumentasi (
  id_dokumentasi INT AUTO_INCREMENT PRIMARY KEY,
  id_kegiatan    INT NOT NULL,
  judul          VARCHAR(150) NOT NULL,
  jenis          ENUM('Foto','Video','Laporan') NOT NULL DEFAULT 'Foto',
  tautan         VARCHAR(255) NULL,
  penerima_manfaat INT NOT NULL DEFAULT 0,
  tgl_upload     DATE NOT NULL DEFAULT (CURRENT_DATE),
  CONSTRAINT fk_dok_kegiatan FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id_kegiatan) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabel jejak perubahan (diisi otomatis oleh Trigger)
CREATE TABLE log_pendaftaran (
  id_log         INT AUTO_INCREMENT PRIMARY KEY,
  id_pendaftaran INT NOT NULL,
  status_lama    VARCHAR(20) NOT NULL,
  status_baru    VARCHAR(20) NOT NULL,
  waktu_ubah     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- BAGIAN 2. DDL - ALTER TABLE
-- ============================================================
ALTER TABLE relawan ADD COLUMN angkatan YEAR NULL AFTER prodi;
ALTER TABLE relawan MODIFY no_hp VARCHAR(20) NULL;
ALTER TABLE kegiatan ADD CONSTRAINT chk_tanggal CHECK (tgl_selesai >= tgl_mulai);
ALTER TABLE kegiatan ADD CONSTRAINT chk_kuota CHECK (kuota > 0);
ALTER TABLE kegiatan ADD INDEX idx_kegiatan_status (status);
-- bukti struktur akhir:
-- DESCRIBE relawan;  SHOW CREATE TABLE kegiatan;  SHOW TABLES;

-- ============================================================
-- BAGIAN 3. DML - INSERT data uji (data fiktif, aman)
-- ============================================================
INSERT INTO organisasi (nama_organisasi, email, no_telp) VALUES
 ('BEM Universitas Amikom Purwokerto','bem@contoh.ac.id','081200000001'),
 ('UKM Peduli Sosial','pedulisosial@contoh.ac.id','081200000002'),
 ('HMP Informatika','hmpif@contoh.ac.id','081200000003');

INSERT INTO lokasi (nama_lokasi, alamat, kota) VALUES
 ('Desa Kalibagor','Jl. Desa Kalibagor No. 1','Banyumas'),
 ('Panti Asuhan Al-Hikmah','Jl. Melati No. 12','Purwokerto'),
 ('SD Negeri 2 Karangklesem','Jl. Pendidikan No. 5','Purwokerto'),
 ('Kampus Amikom Purwokerto','Jl. Letjen Pol. Soemarto','Purwokerto');

INSERT INTO relawan (nim, nama, email, no_hp, prodi, angkatan) VALUES
 ('26SA11A901','Andi Pratama','andi@contoh.com','081300000001','Informatika',2026),
 ('26SA11A902','Bunga Lestari','bunga@contoh.com','081300000002','Informatika',2026),
 ('26SA11A903','Citra Maharani','citra@contoh.com','081300000003','Sistem Informasi',2026),
 ('26SA11A904','Dimas Saputra','dimas@contoh.com','081300000004','Informatika',2026),
 ('26SA11A905','Eka Wulandari','eka@contoh.com','081300000005','Sistem Informasi',2026),
 ('26SA11A906','Fajar Nugroho','fajar@contoh.com','081300000006','Informatika',2026),
 ('26SA11A907','Gita Permata','gita@contoh.com','081300000007','Desain Komunikasi Visual',2026),
 ('26SA11A908','Hendra Wijaya','hendra@contoh.com','081300000008','Informatika',2026);

INSERT INTO kegiatan (id_organisasi,id_lokasi,nama_kegiatan,deskripsi,tgl_mulai,tgl_selesai,kuota,status) VALUES
 (1,1,'Bersih Desa dan Penanaman Pohon','Kerja bakti dan penanaman 100 bibit pohon','2026-11-28','2026-11-28',5,'Direncanakan'),
 (2,2,'Mengajar Anak Panti Asuhan','Pendampingan belajar mingguan','2026-10-10','2026-10-31',4,'Selesai'),
 (3,3,'Literasi Digital untuk SD','Pelatihan internet sehat untuk siswa SD','2026-11-14','2026-11-21',3,'Berlangsung'),
 (1,4,'Donor Darah Kampus','Kerja sama dengan PMI','2026-12-05','2026-12-05',6,'Direncanakan');

INSERT INTO pendaftaran_relawan (id_relawan,id_kegiatan,tgl_pendaftaran,status) VALUES
 (1,2,'2026-10-01','Diterima'),  -- id 1
 (2,2,'2026-10-01','Diterima'),  -- id 2
 (3,2,'2026-10-02','Diterima'),  -- id 3
 (4,2,'2026-10-02','Ditolak'),   -- id 4
 (1,3,'2026-11-05','Diterima'),  -- id 5
 (5,3,'2026-11-05','Diterima'),  -- id 6
 (6,3,'2026-11-06','Diterima'),  -- id 7  (kuota kegiatan 3 sudah penuh)
 (2,1,'2026-11-10','Diterima'),  -- id 8
 (7,1,'2026-11-11','Menunggu'),  -- id 9
 (8,1,'2026-11-11','Menunggu'),  -- id 10
 (3,1,'2026-11-12','Diterima'),  -- id 11
 (8,3,'2026-11-12','Menunggu');  -- id 12 (dipakai uji trigger kuota)

INSERT INTO tugas_relawan (id_pendaftaran,nama_tugas,deskripsi,status) VALUES
 (1,'Pengajar Matematika','Mengajar matematika dasar','Selesai'),
 (2,'Pengajar Bahasa Inggris','Kelas percakapan sederhana','Selesai'),
 (3,'Dokumentasi','Foto dan video kegiatan','Selesai'),
 (5,'Pemateri','Materi internet sehat','Proses'),
 (6,'Fasilitator Kelas','Mendampingi siswa praktik','Proses'),
 (7,'Registrasi Peserta','Mendata peserta didik','Belum'),
 (8,'Koordinator Lapangan','Mengatur pembagian area bersih desa','Belum');

INSERT INTO kehadiran (id_pendaftaran,tanggal,status,jam_masuk,jam_keluar) VALUES
 (1,'2026-10-10','Hadir','08:00','12:00'),(1,'2026-10-17','Hadir','08:00','12:00'),(1,'2026-10-24','Hadir','08:05','12:00'),
 (2,'2026-10-10','Hadir','08:00','12:00'),(2,'2026-10-17','Izin',NULL,NULL),(2,'2026-10-24','Hadir','08:00','12:00'),
 (3,'2026-10-10','Hadir','08:10','12:00'),(3,'2026-10-17','Alpa',NULL,NULL),(3,'2026-10-24','Alpa',NULL,NULL),
 (5,'2026-11-14','Hadir','09:00','13:00'),(5,'2026-11-15','Hadir','09:00','13:00'),
 (6,'2026-11-14','Hadir','09:00','13:00'),(6,'2026-11-15','Alpa',NULL,NULL),
 (7,'2026-11-14','Izin',NULL,NULL),(7,'2026-11-15','Alpa',NULL,NULL);

INSERT INTO dokumentasi (id_kegiatan,judul,jenis,tautan,penerima_manfaat) VALUES
 (2,'Foto kegiatan belajar bersama','Foto','https://contoh.com/foto-panti',25),
 (2,'Laporan akhir mengajar panti','Laporan','https://contoh.com/laporan-panti',25),
 (3,'Dokumentasi hari pertama literasi digital','Foto','https://contoh.com/foto-sd',60);

-- ============================================================
-- BAGIAN 4. DML - UPDATE & DELETE (tampilkan data sebelum/sesudah)
-- ============================================================
-- SELECT * FROM relawan WHERE id_relawan = 8;               -- sebelum
UPDATE relawan SET no_hp = '081399999999', email = 'hendra.w@contoh.com' WHERE id_relawan = 8;
-- SELECT * FROM relawan WHERE id_relawan = 8;               -- sesudah

INSERT INTO dokumentasi (id_kegiatan,judul,jenis,penerima_manfaat) VALUES (4,'Data uji hapus','Foto',0);
DELETE FROM dokumentasi WHERE judul = 'Data uji hapus';

-- ============================================================
-- BAGIAN 5. SELECT - WHERE - ORDER BY
-- ============================================================
SELECT nim, nama, prodi FROM relawan WHERE prodi = 'Informatika' ORDER BY nama ASC;
SELECT nama_kegiatan, tgl_mulai, kuota FROM kegiatan WHERE status IN ('Direncanakan','Berlangsung') ORDER BY tgl_mulai;

-- ============================================================
-- BAGIAN 6. JOIN, GROUP BY, HAVING
-- ============================================================
-- Daftar relawan diterima beserta kegiatan dan lokasinya
SELECT r.nama, k.nama_kegiatan, l.nama_lokasi, p.status
FROM pendaftaran_relawan p
JOIN relawan  r ON r.id_relawan  = p.id_relawan
JOIN kegiatan k ON k.id_kegiatan = p.id_kegiatan
JOIN lokasi   l ON l.id_lokasi   = k.id_lokasi
WHERE p.status = 'Diterima'
ORDER BY k.nama_kegiatan, r.nama;

-- Jumlah relawan diterima per kegiatan, hanya yang >= 2 orang
SELECT k.nama_kegiatan, k.kuota, COUNT(*) AS jml_diterima
FROM kegiatan k
JOIN pendaftaran_relawan p ON p.id_kegiatan = k.id_kegiatan
WHERE p.status = 'Diterima'
GROUP BY k.id_kegiatan, k.nama_kegiatan, k.kuota
HAVING COUNT(*) >= 2
ORDER BY jml_diterima DESC;

-- Total penerima manfaat per organisasi
SELECT o.nama_organisasi, SUM(d.penerima_manfaat) AS total_penerima
FROM organisasi o
JOIN kegiatan k    ON k.id_organisasi = o.id_organisasi
JOIN dokumentasi d ON d.id_kegiatan   = k.id_kegiatan
GROUP BY o.id_organisasi, o.nama_organisasi;

-- ============================================================
-- BAGIAN 7. FUNCTION (Control Flow IF & CASE)
-- ============================================================
DELIMITER $$

CREATE FUNCTION fn_persen_kehadiran(p_id_pendaftaran INT)
RETURNS DECIMAL(5,2)
DETERMINISTIC
READS SQL DATA
BEGIN
  DECLARE v_total INT DEFAULT 0;
  DECLARE v_hadir INT DEFAULT 0;
  SELECT COUNT(*), COALESCE(SUM(status = 'Hadir'),0)
    INTO v_total, v_hadir
    FROM kehadiran WHERE id_pendaftaran = p_id_pendaftaran;
  IF v_total = 0 THEN
    RETURN 0;
  END IF;
  RETURN ROUND(v_hadir / v_total * 100, 2);
END$$

CREATE FUNCTION fn_kategori_kehadiran(p_id_pendaftaran INT)
RETURNS VARCHAR(20)
DETERMINISTIC
READS SQL DATA
BEGIN
  DECLARE v_persen DECIMAL(5,2);
  IF NOT EXISTS (SELECT 1 FROM kehadiran WHERE id_pendaftaran = p_id_pendaftaran) THEN
    RETURN 'Belum ada data';
  END IF;
  SET v_persen = fn_persen_kehadiran(p_id_pendaftaran);
  RETURN CASE
    WHEN v_persen >= 90 THEN 'Sangat Aktif'
    WHEN v_persen >= 70 THEN 'Aktif'
    WHEN v_persen >= 50 THEN 'Cukup'
    ELSE 'Kurang'
  END;
END$$

-- ============================================================
-- BAGIAN 8. STORED PROCEDURE (Control Flow IF/ELSEIF)
-- ============================================================
CREATE PROCEDURE sp_daftar_relawan(
  IN  p_id_relawan  INT,
  IN  p_id_kegiatan INT,
  OUT p_pesan       VARCHAR(100))
BEGIN
  DECLARE v_status VARCHAR(20);
  DECLARE v_ada INT DEFAULT 0;
  DECLARE v_relawan INT DEFAULT 0;

  SET v_status  = (SELECT status FROM kegiatan WHERE id_kegiatan = p_id_kegiatan);
  SET v_relawan = (SELECT COUNT(*) FROM relawan WHERE id_relawan = p_id_relawan);
  SET v_ada     = (SELECT COUNT(*) FROM pendaftaran_relawan
                    WHERE id_relawan = p_id_relawan AND id_kegiatan = p_id_kegiatan);

  IF v_status IS NULL OR v_relawan = 0 THEN
    SET p_pesan = 'GAGAL: relawan atau kegiatan tidak ditemukan';
  ELSEIF v_status IN ('Selesai','Dibatalkan') THEN
    SET p_pesan = CONCAT('GAGAL: kegiatan sudah ', v_status);
  ELSEIF v_ada > 0 THEN
    SET p_pesan = 'GAGAL: relawan sudah terdaftar pada kegiatan ini';
  ELSE
    INSERT INTO pendaftaran_relawan (id_relawan, id_kegiatan) VALUES (p_id_relawan, p_id_kegiatan);
    SET p_pesan = 'BERHASIL: pendaftaran dicatat dengan status Menunggu';
  END IF;
END$$

-- ============================================================
-- BAGIAN 9. TRIGGER
-- ============================================================
-- (a) Validasi kuota sebelum relawan diterima
CREATE TRIGGER trg_pendaftaran_bu
BEFORE UPDATE ON pendaftaran_relawan
FOR EACH ROW
BEGIN
  DECLARE v_kuota INT;
  DECLARE v_terima INT;
  IF NEW.status = 'Diterima' AND OLD.status <> 'Diterima' THEN
    SET v_kuota  = (SELECT kuota FROM kegiatan WHERE id_kegiatan = NEW.id_kegiatan);
    SET v_terima = (SELECT COUNT(*) FROM pendaftaran_relawan
                     WHERE id_kegiatan = NEW.id_kegiatan AND status = 'Diterima');
    IF v_terima >= v_kuota THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Kuota kegiatan sudah penuh, relawan tidak dapat diterima';
    END IF;
  END IF;
END$$

-- (b) Jejak perubahan status pendaftaran
CREATE TRIGGER trg_pendaftaran_au
AFTER UPDATE ON pendaftaran_relawan
FOR EACH ROW
BEGIN
  IF OLD.status <> NEW.status THEN
    INSERT INTO log_pendaftaran (id_pendaftaran, status_lama, status_baru)
    VALUES (OLD.id_pendaftaran, OLD.status, NEW.status);
  END IF;
END$$

-- (c) Kehadiran hanya boleh dicatat untuk relawan yang diterima
CREATE TRIGGER trg_kehadiran_bi
BEFORE INSERT ON kehadiran
FOR EACH ROW
BEGIN
  DECLARE v_status VARCHAR(20);
  SET v_status = (SELECT status FROM pendaftaran_relawan WHERE id_pendaftaran = NEW.id_pendaftaran);
  IF v_status IS NULL OR v_status <> 'Diterima' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Kehadiran hanya untuk relawan berstatus Diterima';
  END IF;
END$$

DELIMITER ;

-- ============================================================
-- BAGIAN 10. PEMANGGILAN & PENGUJIAN
-- ============================================================
-- Function
SELECT p.id_pendaftaran, r.nama, fn_persen_kehadiran(p.id_pendaftaran) AS persen,
       fn_kategori_kehadiran(p.id_pendaftaran) AS kategori
FROM pendaftaran_relawan p JOIN relawan r ON r.id_relawan = p.id_relawan
WHERE p.id_kegiatan = 2 AND p.status = 'Diterima';

-- Stored Procedure
CALL sp_daftar_relawan(4, 4, @pesan);  SELECT @pesan;   -- BERHASIL
CALL sp_daftar_relawan(4, 4, @pesan);  SELECT @pesan;   -- GAGAL: sudah terdaftar
CALL sp_daftar_relawan(1, 2, @pesan);  SELECT @pesan;   -- GAGAL: kegiatan sudah Selesai

-- Trigger (b): terima pendaftaran id 9 (kuota kegiatan 1 = 5, masih longgar) -> tercatat di log
SELECT * FROM log_pendaftaran;                                    -- sebelum
UPDATE pendaftaran_relawan SET status = 'Diterima' WHERE id_pendaftaran = 9;
SELECT * FROM log_pendaftaran;                                    -- sesudah (1 baris baru)

-- Trigger (a) & (c): perintah berikut SENGAJA GAGAL (jalankan manual, lalu screenshot pesan error)
-- UPDATE pendaftaran_relawan SET status = 'Diterima' WHERE id_pendaftaran = 12;  -- kuota kegiatan 3 penuh
-- INSERT INTO kehadiran (id_pendaftaran,tanggal,status) VALUES (4,'2026-10-10','Hadir'); -- pendaftaran 4 Ditolak

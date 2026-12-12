# Sistem Manajemen Relawan dan Kegiatan Sosial Mahasiswa
Final Project Sistem Basis Data IF26D - Kelompok 9 - Universitas Amikom Purwokerto

## Kebutuhan
XAMPP (Apache + MariaDB/MySQL), PHP 8.0 atau lebih baru, SQLyog atau phpMyAdmin.

## Menjalankan secara lokal
1. Salin folder proyek ini ke `C:\xampp\htdocs\relawan` lalu jalankan Apache dan MySQL di XAMPP.
2. Buka phpMyAdmin (http://localhost/phpmyadmin) atau SQLyog, lalu jalankan seluruh isi `sql/database.sql`.
   Script membuat database `relawan_db`, 9 tabel, data uji, function, procedure, dan trigger.
3. Salin `config.example.php` menjadi `config.php` lalu sesuaikan DB_USER dan DB_PASS.
4. Buka http://localhost/relawan/

## Deployment ke hosting
1. Buat database kosong di panel hosting (cPanel > MySQL Databases) beserta user-nya.
2. Hapus 3 baris pertama di `sql/database.sql` (DROP DATABASE, CREATE DATABASE, USE), lalu impor lewat phpMyAdmin hosting pada database tersebut.
   Jika impor gagal di bagian DELIMITER, jalankan blok Function, Procedure, dan Trigger secara terpisah di tab SQL.
3. Unggah semua file proyek (kecuali folder `sql` dan `docs`) ke `public_html`.
4. Buat `config.php` langsung di server dengan kredensial hosting. Jangan menyertakannya di ZIP.
5. Uji akses, catat URL, lalu screenshot sebagai bukti deployment.

## Struktur
- `sql/database.sql` : DDL, ALTER, DML, query, Function, Procedure, Trigger, pengujian
- `includes/` : koneksi PDO, header, footer
- `*.php` : modul web (relawan, kegiatan, pendaftaran, tugas, kehadiran, dokumentasi, master, laporan)
- `docs/` : ERD, kamus data, normalisasi, skenario pengujian

# Kamus Data, Normalisasi, dan Skenario Uji - Kelompok 9

## 1. Kamus data ringkas
| Tabel | PK | FK | Fungsi |
|---|---|---|---|
| organisasi | id_organisasi | - | Master penyelenggara kegiatan |
| lokasi | id_lokasi | - | Master tempat kegiatan |
| relawan | id_relawan | - | Master mahasiswa relawan (nim UNIQUE) |
| kegiatan | id_kegiatan | id_organisasi, id_lokasi | Transaksi kegiatan sosial, kuota, status |
| pendaftaran_relawan | id_pendaftaran | id_relawan, id_kegiatan | Relasi M:N relawan-kegiatan, UNIQUE(id_relawan,id_kegiatan) |
| tugas_relawan | id_tugas | id_pendaftaran | Pembagian tugas per relawan di kegiatan |
| kehadiran | id_kehadiran | id_pendaftaran | Presensi harian, UNIQUE(id_pendaftaran,tanggal) |
| dokumentasi | id_dokumentasi | id_kegiatan | Bukti dan dampak (penerima manfaat) |
| log_pendaftaran | id_log | - (id_pendaftaran disimpan sebagai jejak) | Diisi trigger, sengaja tanpa FK agar riwayat tetap ada |

Kardinalitas: organisasi 1:N kegiatan; lokasi 1:N kegiatan; relawan 1:N pendaftaran; kegiatan 1:N pendaftaran
(sehingga relawan dan kegiatan M:N); pendaftaran 1:N tugas; pendaftaran 1:N kehadiran; kegiatan 1:N dokumentasi.

## 2. Normalisasi (contoh tahapan)
**Tabel awal (tidak normal):** LAPORAN(nim, nama, prodi, email, nama_kegiatan, tgl, kuota, nama_organisasi, kontak_org, nama_lokasi, kota, tugas1, tugas2, tanggal_hadir1, status_hadir1, ...)

**1NF:** hilangkan atribut berulang/multinilai (tugas1, tugas2, tanggal_hadir1, ...). Setiap tugas dan setiap presensi
menjadi satu baris sendiri. Setiap kolom atomik.

**2NF:** hilangkan ketergantungan parsial pada kunci gabungan (nim, nama_kegiatan).
- nim -> nama, prodi, email  : dipisah ke `relawan`
- nama_kegiatan -> tgl, kuota, organisasi, lokasi : dipisah ke `kegiatan`
- pasangan (nim, kegiatan) -> status pendaftaran : menjadi `pendaftaran_relawan`
- tugas dan kehadiran bergantung pada pendaftaran : `tugas_relawan`, `kehadiran`

**3NF:** hilangkan ketergantungan transitif.
- kegiatan -> nama_organisasi -> kontak_org  menjadi `organisasi`
- kegiatan -> nama_lokasi -> kota           menjadi `lokasi`
- dokumentasi bergantung pada kegiatan      menjadi `dokumentasi`

Hasil akhir: seluruh atribut non-kunci bergantung penuh pada PK tabelnya (3NF).

## 3. Skenario pengujian (isi kolom Aktual dan Status dari hasil nyata Anda)
| No | Skenario | Input | Diharapkan | Aktual | Status |
|---|---|---|---|---|---|
| 1 | Tambah relawan valid | NIM, nama, prodi lengkap | Data tersimpan, tampil di daftar | | |
| 2 | Tambah relawan NIM duplikat | NIM yang sudah ada | Pesan "NIM sudah terdaftar" | | |
| 3 | Email tidak valid | "abc" | Ditolak oleh validasi PHP | | |
| 4 | Daftar via procedure | Relawan 4, kegiatan 4 | BERHASIL, status Menunggu | | |
| 5 | Daftar ganda | Ulangi no 4 | GAGAL: sudah terdaftar | | |
| 6 | Daftar kegiatan selesai | Relawan 1, kegiatan 2 | GAGAL: kegiatan sudah Selesai | | |
| 7 | Trigger kuota | Terima pendaftaran #12 (kuota kegiatan 3 penuh) | Ditolak, muncul pesan kuota penuh | | |
| 8 | Trigger log | Ubah status pendaftaran #9 ke Diterima | 1 baris baru di log_pendaftaran | | |
| 9 | Trigger kehadiran | Catat hadir untuk pendaftaran #4 (Ditolak) | Ditolak trigger | | |
| 10 | Function | Buka halaman Kehadiran | Persen dan kategori sesuai data | | |
| 11 | JOIN/GROUP BY | Buka halaman Laporan | Hasil sama dengan query di SQL | | |
| 12 | Persistensi | Refresh setelah tambah data | Data tetap ada | | |
| 13 | Deployment | Akses URL hosting | Semua modul berjalan | | |

## 4. Tabel kontribusi (isi jujur sesuai pembagian nyata)
| Anggota | NIM | Kontribusi teknis |
|---|---|---|
| Faishal Septian Rasya (Koordinator) | 26SA11A121 | |
| Fauzi Achmad Adzim | 26SA11A122 | |
| Galih Putra Ramadhani | 26SA11A123 | |
| Windi Hestia Sutanto | 26SA11A128 | |
Saran pembagian: ERD+normalisasi | DDL+DML+query | Procedure/Function/Trigger | PHP+deployment+pengujian.

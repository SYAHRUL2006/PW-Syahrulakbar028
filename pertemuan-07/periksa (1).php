# Pertemuan 7: Pemrosesan Formulir dengan PHP, Validasi Sisi Peladen, dan PRG

Pemrograman Web, Institut Sains dan Bisnis Atma Luhur, Gasal 2026/2027.

## Daftar file

| File | Materi |
|---|---|
| `form.html`, `proses.php` | Form dengan `action` dan `method="get"` |
| `kirim_get.php` | Metode GET, `$_GET`, `isset()`, `htmlspecialchars()` |
| `kirim_post.php` | Metode POST, `$_POST` |
| `periksa.php` | `isset()`, `empty()`, operator `\|\|` |
| `validasi.php` | Validasi sisi peladen: `trim()`, `preg_match()`, `filter_var()` |
| `normalisasi.php` | `trim()`, `strtoupper()`, `ucwords()` |
| `sanitasi.php` | `preg_replace()` untuk membersihkan nomor telepon |
| `resubmission.php` | Masalah form resubmission |
| `prg.php` | Post-Redirect-Get dengan session |

## Pengujian

| No | File | Masukan | Hasil yang diharapkan | Hasil pengujian |
|---|---|---|---|---|
| 1 | `kirim_get.php` | `Fakhril` | URL berisi `?nama_mhs=Fakhril`, nama tampil | |
| 2 | `kirim_post.php` | `Fakhril` | URL tidak berubah, nama tampil | |
| 3 | `kirim_get.php` | `<b>Andi</b>` | Tampil sebagai teks, tidak dicetak tebal | |
| 4 | `periksa.php` | Nama kosong | "Nama atau NIM harus diisi!" | |
| 5 | `periksa.php` | Nama dan NIM terisi | "Data Berhasil Diterima" | |
| 6 | `validasi.php` | Semua kosong | Tiga pesan galat | |
| 7 | `validasi.php` | NIM `abc123` | "NIM harus berupa angka." | |
| 8 | `validasi.php` | Email `budi@` | "Format email tidak valid." | |
| 9 | `validasi.php` | Data valid | "Pendaftaran Berhasil" | |
| 10 | `normalisasi.php` | `  andi  ` dan `teknik informatika` | `ANDI` dan `Teknik Informatika` | |
| 11 | `sanitasi.php` | `0812-3456-7890` | `081234567890` | |
| 12 | `resubmission.php` | Kirim lalu Refresh | Browser meminta kirim ulang POST | |
| 13 | `prg.php` | Kirim lalu Refresh | Tidak ada permintaan kirim ulang, pesan hilang | |

## Galat yang ditemukan dan perbaikannya

(Isi sesuai pengalaman saat praktik.)

## Commit bertahap

```bash
git add form.html proses.php kirim_get.php kirim_post.php
git commit -m "feat: tambah pemrosesan formulir GET dan POST"
git add periksa.php validasi.php
git commit -m "feat: tambah pemeriksaan data dan validasi sisi peladen"
git add normalisasi.php sanitasi.php
git commit -m "feat: tambah normalisasi dan sanitasi input"
git add resubmission.php prg.php
git commit -m "feat: tambah demo resubmission dan pola PRG"
git add README.md
git commit -m "docs: perbarui README pertemuan 7"
git push origin main
```

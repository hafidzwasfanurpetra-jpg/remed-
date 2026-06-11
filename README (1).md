# Pencatatan Pelanggaran Siswa (BK)

Aplikasi CRUD sederhana untuk mencatat pelanggaran siswa dengan struktur tabel:

- id
- nis
- nama_siswa
- jenis_pelanggaran
- poin

## Cara penggunaan
1. Jalankan server Apache dan MySQL dari XAMPP.
2. Akses aplikasi melalui browser pada folder proyek ini.
3. Aplikasi akan otomatis membuat database `remedhz_bk` dan tabel `pelanggaran` jika belum ada.

## File utama
- `index.php` = daftar data dan form tambah
- `edit.php` = form edit
- `process.php` = proses tambah / update / hapus
- `db.php` = koneksi database dan pembuatan tabel

# SIMASET — Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web CRUD untuk tabel **Pengguna** dan **Produk**.
Dibuat dengan PHP Native (OOP), MySQL/MariaDB, Bootstrap 5, dan SweetAlert2.

## Cara menjalankan

1. Salin folder `simaset` ke `C:\xampp\htdocs\` (XAMPP) atau `C:\laragon\www\` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), lalu di tab **Import** pilih `database.sql` dan klik **Go**.
4. Buka `http://localhost/simaset`.

Pengaturan koneksi database ada di `config/Database.php` (bawaan: `localhost`, user `root`, password kosong).

## Pengujian unit

```
php tests/unit_test.php
```

## Struktur

| Folder / file | Isi |
|---|---|
| `index.php` | Daftar Pengguna & Produk |
| `tambah_*.php`, `update_*.php`, `delete.php` | Halaman Create, Update, Delete |
| `config/Database.php` | Koneksi database (Singleton) |
| `classes/` | `Model` (abstrak), `Pengguna`, `Produk`, `Validator` |
| `includes/` | Session & helper, header, footer, form |
| `assets/` | CSS & JavaScript (konfirmasi hapus SweetAlert2) |
| `tests/unit_test.php` | Pengujian unit |
| `database.sql` | Skrip pembuatan database |

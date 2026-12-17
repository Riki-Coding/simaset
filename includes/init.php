<?php

/**
 * init.php
 *
 * File awal yang di-include oleh setiap halaman:
 *  1. Memulai session (untuk notifikasi flash & token CSRF).
 *  2. Memuat semua kelas.
 *  3. Menyediakan fungsi bantu (helper) yang dipakai di semua halaman.
 *  4. Menangani error yang tidak terduga dengan pesan yang ramah.
 */

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../classes/Model.php';
require_once __DIR__ . '/../classes/Pengguna.php';
require_once __DIR__ . '/../classes/Produk.php';

/**
 * Penanganan error global: bila terjadi exception yang tidak tertangkap
 * (mis. database mati), tampilkan pesan ramah dan catat detailnya ke log server
 * alih-alih menampilkan pesan teknis ke pengguna.
 */
set_exception_handler(function (Throwable $e): void {
    error_log('[SIMASET] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Terjadi Kesalahan</title>'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
        . '</head><body class="bg-light"><div class="container py-5"><div class="alert alert-danger">'
        . '<h4 class="alert-heading">Terjadi kesalahan pada sistem</h4>'
        . '<p class="mb-0">Silakan coba lagi. Pastikan server database (MySQL) sudah berjalan.</p>'
        . '</div><a class="btn btn-primary" href="index.php">Kembali ke Beranda</a></div></body></html>';
});

/**
 * Escape teks sebelum ditampilkan di HTML (mencegah XSS).
 *
 * @param mixed $value
 * @return string
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Menyimpan notifikasi sekali-tampil (flash) di session.
 * Notifikasi ini ditampilkan dengan SweetAlert2 di halaman berikutnya (NFR-I.8).
 *
 * @param string $icon  success | error | warning | info
 * @param string $title Judul notifikasi.
 * @param string $text  Isi pesan.
 */
function setFlash(string $icon, string $title, string $text = ''): void
{
    $_SESSION['flash'] = ['icon' => $icon, 'title' => $title, 'text' => $text];
}

/**
 * Mengambil lalu menghapus notifikasi flash dari session.
 *
 * @return array{icon:string,title:string,text:string}|null
 */
function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Mengalihkan (redirect) ke halaman lain lalu menghentikan skrip.
 *
 * @param string $url
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Membuat (atau mengambil) token CSRF untuk form.
 * Token ini memastikan form benar-benar dikirim dari aplikasi ini.
 *
 * @return string
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memeriksa token CSRF yang dikirim form.
 *
 * @return bool true bila token cocok.
 */
function csrfValid(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && hash_equals(csrfToken(), $token);
}

/**
 * Format angka menjadi Rupiah, contoh: 10000000 -> "Rp 10.000.000".
 *
 * @param int $angka
 * @return string
 */
function rupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

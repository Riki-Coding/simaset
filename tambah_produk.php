<?php
/**
 * tambah_produk.php — CREATE Produk (FR-P.2).
 *
 * Alur sama dengan tambah_pengguna.php:
 *  GET  : form kosong.
 *  POST : CSRF -> validasi -> simpan -> redirect + notifikasi sukses.
 */
require_once __DIR__ . '/includes/init.php';

$produk     = new Produk();
$data       = ['nama_produk' => '', 'harga' => '', 'stok' => ''];
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        setFlash('error', 'Sesi tidak valid', 'Silakan muat ulang halaman lalu coba lagi.');
        redirect('tambah_produk.php');
    }

    $data       = $produk->validate($_POST);
    $formErrors = $produk->getErrors();

    if (empty($formErrors)) {
        if ($produk->create($data)) {
            setFlash('success', 'Berhasil!', 'Data produk berhasil ditambahkan.');
            redirect('index.php');
        }
        $formErrors = ['umum' => 'Data gagal disimpan, silakan coba lagi.'];
    }
}

$judul     = 'Tambah Produk';
$tombol    = 'Simpan';
$pageTitle = $judul;
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_produk.php';
require __DIR__ . '/includes/footer.php';

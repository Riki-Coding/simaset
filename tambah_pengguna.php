<?php
/**
 * tambah_pengguna.php — CREATE Pengguna (FR-U.2).
 *
 * Alur:
 *  GET  : tampilkan form kosong.
 *  POST : cek token CSRF -> validasi -> simpan -> redirect ke index.php
 *         dengan notifikasi sukses (pola Post/Redirect/Get).
 *         Bila validasi gagal, form ditampilkan lagi beserta pesan error.
 */
require_once __DIR__ . '/includes/init.php';

$pengguna   = new Pengguna();
$data       = ['nama' => '', 'email' => ''];
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        setFlash('error', 'Sesi tidak valid', 'Silakan muat ulang halaman lalu coba lagi.');
        redirect('tambah_pengguna.php');
    }

    $data       = $pengguna->validate($_POST);
    $formErrors = $pengguna->getErrors();

    if (empty($formErrors)) {
        if ($pengguna->create($data)) {
            setFlash('success', 'Berhasil!', 'Data pengguna berhasil ditambahkan.');
            redirect('index.php');
        }
        $formErrors = $pengguna->getErrors() ?: ['umum' => 'Data gagal disimpan, silakan coba lagi.'];
    }
}

$judul     = 'Tambah Pengguna';
$tombol    = 'Simpan';
$pageTitle = $judul;
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_pengguna.php';
require __DIR__ . '/includes/footer.php';

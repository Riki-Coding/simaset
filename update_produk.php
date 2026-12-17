<?php
/**
 * update_produk.php — UPDATE Produk (FR-P.3).
 *
 * Alur sama dengan update_pengguna.php:
 *  ID tidak valid / tidak ada -> index.php + notifikasi error.
 *  GET  : form berisi data lama.
 *  POST : CSRF -> validasi -> update -> redirect + notifikasi sukses.
 */
require_once __DIR__ . '/includes/init.php';

$produk = new Produk();
$id     = Validator::id($_GET['id'] ?? null);
$lama   = $id ? $produk->findById($id) : null;

if ($lama === null) {
    setFlash('error', 'Data tidak ditemukan', 'Produk yang ingin diubah tidak ada atau sudah dihapus.');
    redirect('index.php');
}

$data       = $lama;
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        setFlash('error', 'Sesi tidak valid', 'Silakan muat ulang halaman lalu coba lagi.');
        redirect('update_produk.php?id=' . $id);
    }

    $data       = $produk->validate($_POST, $id);
    $formErrors = $produk->getErrors();

    if (empty($formErrors)) {
        if ($produk->update($id, $data)) {
            setFlash('success', 'Berhasil!', 'Data produk berhasil diperbarui.');
            redirect('index.php');
        }
        $formErrors = ['umum' => 'Data gagal diperbarui, silakan coba lagi.'];
    }
}

$judul     = 'Ubah Produk';
$tombol    = 'Simpan Perubahan';
$pageTitle = $judul;
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_produk.php';
require __DIR__ . '/includes/footer.php';

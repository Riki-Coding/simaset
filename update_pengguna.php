<?php
/**
 * update_pengguna.php — UPDATE Pengguna (FR-U.3).
 *
 * Alur:
 *  1. Ambil & validasi parameter ?id= dari URL.
 *  2. Bila ID tidak valid / data tidak ditemukan -> kembali ke index.php
 *     dengan notifikasi error SweetAlert2.
 *  3. GET  : tampilkan form berisi data lama.
 *     POST : cek CSRF -> validasi -> update -> redirect dengan notifikasi sukses.
 */
require_once __DIR__ . '/includes/init.php';

$pengguna = new Pengguna();
$id       = Validator::id($_GET['id'] ?? null);
$lama     = $id ? $pengguna->findById($id) : null;

if ($lama === null) {
    setFlash('error', 'Data tidak ditemukan', 'Pengguna yang ingin diubah tidak ada atau sudah dihapus.');
    redirect('index.php');
}

$data       = $lama;
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        setFlash('error', 'Sesi tidak valid', 'Silakan muat ulang halaman lalu coba lagi.');
        redirect('update_pengguna.php?id=' . $id);
    }

    $data       = $pengguna->validate($_POST, $id);
    $formErrors = $pengguna->getErrors();

    if (empty($formErrors)) {
        if ($pengguna->update($id, $data)) {
            setFlash('success', 'Berhasil!', 'Data pengguna berhasil diperbarui.');
            redirect('index.php');
        }
        $formErrors = $pengguna->getErrors() ?: ['umum' => 'Data gagal diperbarui, silakan coba lagi.'];
    }
}

$judul     = 'Ubah Pengguna';
$tombol    = 'Simpan Perubahan';
$pageTitle = $judul;
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_pengguna.php';
require __DIR__ . '/includes/footer.php';

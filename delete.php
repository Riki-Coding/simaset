<?php
/**
 * delete.php — DELETE Pengguna / Produk (FR-U.4, FR-P.4).
 *
 * Hanya menerima POST dari tombol Hapus yang sudah dikonfirmasi lewat
 * SweetAlert2 (FR-C.2). Parameter:
 *  table : 'pengguna' atau 'produk' (dicocokkan dengan daftar putih)
 *  id    : primary key data yang dihapus
 *
 * Akses langsung lewat URL / parameter tidak lengkap / tabel tidak dikenal
 * -> redirect ke index.php dengan notifikasi error yang jelas.
 */
require_once __DIR__ . '/includes/init.php';

/** Daftar putih tabel yang boleh dihapus => kelas model & label. */
$daftarTabel = [
    'pengguna' => ['model' => Pengguna::class, 'label' => 'Pengguna'],
    'produk'   => ['model' => Produk::class,   'label' => 'Produk'],
];

// 1. Hanya izinkan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('error', 'Permintaan tidak valid', 'Penghapusan data hanya bisa dilakukan melalui tombol Hapus.');
    redirect('index.php');
}

// 2. Cek token CSRF
if (!csrfValid()) {
    setFlash('error', 'Sesi tidak valid', 'Silakan muat ulang halaman lalu coba lagi.');
    redirect('index.php');
}

// 3. Cek parameter table & id
$table = $_POST['table'] ?? '';
$id    = Validator::id($_POST['id'] ?? null);

if (!is_string($table) || !isset($daftarTabel[$table]) || $id === null) {
    setFlash('error', 'Parameter tidak lengkap', 'Parameter tabel atau ID tidak valid.');
    redirect('index.php');
}

// 4. Hapus data lewat model yang sesuai
$info  = $daftarTabel[$table];
$model = new $info['model']();

if ($model->delete($id)) {
    setFlash('success', 'Terhapus!', "Data {$info['label']} berhasil dihapus.");
} else {
    setFlash('error', 'Data tidak ditemukan', "Data {$info['label']} tidak ada atau sudah dihapus.");
}
redirect('index.php');

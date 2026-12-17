<?php
/**
 * index.php — Halaman utama.
 * Menampilkan daftar Pengguna (FR-U.1) dan Produk (FR-P.1) dalam tabel Bootstrap.
 * Tombol Hapus memunculkan konfirmasi SweetAlert2 (FR-C.2) lewat assets/js/app.js.
 */
require_once __DIR__ . '/includes/init.php';

$daftarPengguna = (new Pengguna())->getAll();
$daftarProduk   = (new Produk())->getAll();

$pageTitle = 'Beranda';
require __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
    <h1 class="h3 mb-1">Dashboard Data</h1>
    <p class="text-muted mb-0">Kelola data Pengguna dan Produk.</p>
</div>

<!-- ===================== Ringkasan ===================== -->
<div class="row g-3 mb-4">
    <div class="col-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-people-fill fs-2 text-primary"></i>
                <div><div class="text-muted small">Total Pengguna</div><div class="fs-4 fw-semibold"><?= count($daftarPengguna) ?></div></div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-box-seam-fill fs-2 text-success"></i>
                <div><div class="text-muted small">Total Produk</div><div class="fs-4 fw-semibold"><?= count($daftarProduk) ?></div></div>
            </div>
        </div>
    </div>
</div>

<!-- ===================== Tabel Pengguna ===================== -->
<div class="card border-0 shadow-sm mb-4" id="pengguna">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h2 class="h5 mb-0"><i class="bi bi-people text-primary"></i> Data Pengguna</h2>
        <a href="tambah_pengguna.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th class="text-center" style="width:60px">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th class="text-center" style="width:1%">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarPengguna)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data pengguna.</td></tr>
                <?php else: ?>
                    <?php foreach ($daftarPengguna as $no => $p): ?>
                        <tr>
                            <td class="text-center"><?= $no + 1 ?></td>
                            <td><?= e($p['nama']) ?></td>
                            <td class="text-break" style="min-width:140px"><?= e($p['email']) ?></td>
                            <td class="text-center text-nowrap">
                                <a href="update_pengguna.php?id=<?= (int) $p['id_pengguna'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-square"></i><span class="d-none d-sm-inline"> Edit</span>
                                </a>
                                <form action="delete.php" method="post" class="d-inline form-hapus" data-nama="<?= e($p['nama']) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="table" value="pengguna">
                                    <input type="hidden" name="id" value="<?= (int) $p['id_pengguna'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i><span class="d-none d-sm-inline"> Hapus</span></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ===================== Tabel Produk ===================== -->
<div class="card border-0 shadow-sm" id="produk">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h2 class="h5 mb-0"><i class="bi bi-box-seam text-success"></i> Data Produk</h2>
        <a href="tambah_produk.php" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th class="text-center" style="width:60px">No</th>
                    <th>Nama Produk</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center" style="width:1%">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarProduk)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data produk.</td></tr>
                <?php else: ?>
                    <?php foreach ($daftarProduk as $no => $pr): ?>
                        <tr>
                            <td class="text-center"><?= $no + 1 ?></td>
                            <td><?= e($pr['nama_produk']) ?></td>
                            <td class="text-end text-nowrap"><?= e(rupiah((int) $pr['harga'])) ?></td>
                            <td class="text-center"><?= (int) $pr['stok'] ?></td>
                            <td class="text-center text-nowrap">
                                <a href="update_produk.php?id=<?= (int) $pr['id_produk'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-square"></i><span class="d-none d-sm-inline"> Edit</span>
                                </a>
                                <form action="delete.php" method="post" class="d-inline form-hapus" data-nama="<?= e($pr['nama_produk']) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="table" value="produk">
                                    <input type="hidden" name="id" value="<?= (int) $pr['id_produk'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i><span class="d-none d-sm-inline"> Hapus</span></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

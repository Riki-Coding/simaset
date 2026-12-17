<?php
/**
 * form_produk.php — Formulir produk yang dipakai bersama oleh
 * tambah_produk.php (Create) dan update_produk.php (Update).
 *
 * Variabel yang harus disiapkan halaman pemanggil:
 *  $judul      string  Judul kartu form
 *  $data       array   Nilai field (nama_produk, harga, stok)
 *  $formErrors array   Pesan error per field
 *  $tombol     string  Teks tombol simpan
 *
 * Validasi sisi klien: HTML5 (required, type=number, min=0).
 * Validasi sisi server: kelas Produk (FR-C.3).
 */
$fieldClass = fn(string $f): string => isset($formErrors[$f]) ? 'form-control is-invalid' : 'form-control';
?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0"><i class="bi bi-box-seam text-success"></i> <?= e($judul) ?></h1>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" id="nama_produk" name="nama_produk" class="<?= $fieldClass('nama_produk') ?>"
                               value="<?= e($data['nama_produk'] ?? '') ?>" maxlength="100" required
                               placeholder="Contoh: Macbook Pro 1 Tb">
                        <div class="invalid-feedback"><?= e($formErrors['nama_produk'] ?? '') ?></div>
                    </div>

                    <div class="row">
                        <div class="col-sm-7 mb-3">
                            <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="harga" name="harga" class="<?= $fieldClass('harga') ?>"
                                   value="<?= e($data['harga'] ?? '') ?>" min="0" step="1" required
                                   placeholder="Contoh: 10000000">
                            <div class="invalid-feedback"><?= e($formErrors['harga'] ?? '') ?></div>
                        </div>
                        <div class="col-sm-5 mb-4">
                            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" id="stok" name="stok" class="<?= $fieldClass('stok') ?>"
                                   value="<?= e($data['stok'] ?? '') ?>" min="0" step="1" required
                                   placeholder="Contoh: 5">
                            <div class="invalid-feedback"><?= e($formErrors['stok'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> <?= e($tombol) ?></button>
                        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

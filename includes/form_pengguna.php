<?php
/**
 * form_pengguna.php — Formulir pengguna yang dipakai bersama oleh
 * tambah_pengguna.php (Create) dan update_pengguna.php (Update).
 *
 * Variabel yang harus disiapkan halaman pemanggil:
 *  $judul      string  Judul kartu form
 *  $data       array   Nilai field (nama, email)
 *  $formErrors array   Pesan error per field
 *  $tombol     string  Teks tombol simpan
 *
 * Validasi sisi klien memakai atribut HTML5 (required, maxlength, type=email, pattern).
 * Validasi sisi server tetap dijalankan oleh kelas Pengguna (FR-C.3).
 */
$fieldClass = fn(string $f): string => isset($formErrors[$f]) ? 'form-control is-invalid' : 'form-control';
?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0"><i class="bi bi-person-lines-fill text-primary"></i> <?= e($judul) ?></h1>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" class="<?= $fieldClass('nama') ?>"
                               value="<?= e($data['nama'] ?? '') ?>" maxlength="100" required
                               placeholder="Contoh: Wawan Setiawan">
                        <div class="invalid-feedback"><?= e($formErrors['nama'] ?? '') ?></div>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="<?= $fieldClass('email') ?>"
                               value="<?= e($data['email'] ?? '') ?>" maxlength="100" required
                               pattern="[^@\s]+@[^@\s]+\.[A-Za-z]{2,}"
                               title="Format email: nama@domain.com"
                               placeholder="Contoh: wawan@ipwija.ac.id">
                        <div class="invalid-feedback"><?= e($formErrors['email'] ?? '') ?></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= e($tombol) ?></button>
                        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

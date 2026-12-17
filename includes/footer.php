<?php
/**
 * footer.php — bagian bawah setiap halaman: JavaScript Bootstrap, SweetAlert2,
 * dan menampilkan notifikasi (NFR-I.8).
 *
 * Variabel opsional: $formErrors (array pesan error validasi dari halaman form).
 */
$flash = getFlash();

// Bila halaman form mengirim error validasi, tampilkan juga lewat SweetAlert2.
if (!empty($formErrors)) {
    $flash = [
        'icon'  => 'error',
        'title' => 'Data gagal disimpan',
        'html'  => '<ul class="text-start mb-0">' . implode('', array_map(
            fn($msg) => '<li>' . e($msg) . '</li>',
            $formErrors
        )) . '</ul>',
    ];
}
?>
</main>

<footer class="py-3 border-top bg-white">
    <div class="container small text-muted text-center">
        SIMASET &copy; <?= date('Y') ?> &mdash; Sistem Manajemen Multi-Tabel Sederhana
    </div>
</footer>

<!-- Library pre-existing: Bootstrap 5 JS + SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/app.js"></script>
<?php if ($flash): ?>
<script>
    // Notifikasi dari server (sukses / gagal) ditampilkan dengan SweetAlert2.
    // Warna tombol disamakan dengan tema Bootstrap (primary).
    Swal.fire(Object.assign(
        { confirmButtonText: 'OK', confirmButtonColor: '#0d6efd' },
        <?= json_encode($flash, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    ));
</script>
<?php endif; ?>
</body>
</html>

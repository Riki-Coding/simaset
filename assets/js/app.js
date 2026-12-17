/**
 * app.js — Interaksi sisi klien SIMASET.
 *
 * Konfirmasi hapus (FR-C.2, NFR-I.8):
 * Setiap form dengan kelas "form-hapus" dicegat. Data baru dikirim ke delete.php
 * bila admin menekan "Ya, Hapus!" pada dialog SweetAlert2.
 * Bila admin menekan "Batal", dialog ditutup dan tidak terjadi apa-apa.
 */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form.form-hapus').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const nama = form.dataset.nama || 'data ini';

            Swal.fire({
                title: 'Hapus data?',
                text: 'Data "' + nama + '" akan dihapus permanen dan tidak bisa dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                focusCancel: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit(); // kirim form tanpa memicu event submit lagi
                }
            });
        });
    });
});

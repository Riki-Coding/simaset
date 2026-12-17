<?php

/**
 * Class Validator
 *
 * Kumpulan fungsi statis untuk membersihkan (sanitize) dan memvalidasi input.
 * Dipakai oleh kelas model sebelum data disimpan ke database.
 *
 * Kebutuhan terkait: FR-C.3 (validasi dasar), NFR-I.10 (validasi & sanitasi).
 */
class Validator
{
    /**
     * Membersihkan teks: membuang tag HTML, karakter kontrol,
     * dan spasi berlebih di awal/akhir.
     *
     * Catatan: tanda kutip (') TIDAK dibuang. Keamanan terhadap SQL Injection
     * dijamin oleh Prepared Statements, bukan dengan merusak input pengguna.
     *
     * @param mixed $value Nilai mentah dari $_POST / $_GET.
     * @return string Teks yang sudah bersih.
     */
    public static function cleanText($value): string
    {
        $value = is_string($value) ? $value : '';
        $value = strip_tags($value);
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '';
        $value = preg_replace('/\s+/u', ' ', $value) ?? '';
        return trim($value);
    }

    /**
     * Mengecek apakah nilai kosong (wajib diisi).
     *
     * @param string $value
     * @return bool true bila kosong.
     */
    public static function isEmpty(string $value): bool
    {
        return $value === '';
    }

    /**
     * Mengecek panjang maksimal teks (sesuai VARCHAR di database).
     *
     * @param string $value
     * @param int    $max Panjang maksimal karakter.
     * @return bool true bila panjang masih dalam batas.
     */
    public static function maxLength(string $value, int $max): bool
    {
        return mb_strlen($value) <= $max;
    }

    /**
     * Validasi format email.
     * Selain filter bawaan PHP, domain wajib memiliki titik dan ekstensi
     * minimal 2 huruf, sehingga "Wawan@ipwija" dianggap TIDAK valid.
     *
     * @param string $email
     * @return bool true bila format email benar.
     */
    public static function isEmail(string $email): bool
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }
        return (bool) preg_match('/@[^@\s]+\.[a-z]{2,}$/i', $email);
    }

    /**
     * Mengecek bilangan bulat tidak negatif (0, 1, 2, ...).
     * Menolak teks ("Sepuluh Ribu"), desimal, dan angka negatif.
     *
     * @param string $value
     * @return bool true bila valid.
     */
    public static function isNonNegativeInt(string $value): bool
    {
        if (!preg_match('/^\d+$/', $value)) {
            return false;
        }
        // Batas atas tipe INT (signed) di MySQL.
        return strlen($value) <= 10 && (int) $value <= 2147483647;
    }

    /**
     * Memvalidasi ID dari URL/form. ID valid = bilangan bulat >= 1.
     *
     * @param mixed $value
     * @return int|null ID bila valid, null bila tidak.
     */
    public static function id($value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }
}

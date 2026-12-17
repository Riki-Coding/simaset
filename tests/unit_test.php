<?php
/**
 * unit_test.php — Pengujian unit SIMASET (J.620100.033.02).
 *
 * Jalankan dari terminal (bukan browser):
 *   php tests/unit_test.php
 *
 * Yang diuji:
 *  1. Kelas Validator (fungsi validasi & sanitasi).
 *  2. Kelas Pengguna & Produk (CRUD ke database + validasi).
 *  3. Keamanan: string SQL Injection disimpan sebagai teks biasa.
 *  4. Kinerja: waktu eksekusi tiap query CRUD < 1 detik (NFR-I.9).
 *
 * Data uji yang dibuat akan dihapus kembali di akhir pengujian.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Jalankan dari terminal: php tests/unit_test.php');
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../classes/Model.php';
require_once __DIR__ . '/../classes/Pengguna.php';
require_once __DIR__ . '/../classes/Produk.php';

$lulus = 0;
$gagal = 0;
$waktu = [];

/**
 * Mencatat satu hasil uji: tampilkan [LULUS] / [GAGAL].
 *
 * @param string $nama    Deskripsi kasus uji.
 * @param bool   $kondisi Hasil yang diharapkan bernilai true.
 */
function uji(string $nama, bool $kondisi): void
{
    global $lulus, $gagal;
    $kondisi ? $lulus++ : $gagal++;
    echo ($kondisi ? '  [LULUS] ' : '  [GAGAL] ') . $nama . PHP_EOL;
}

/**
 * Menjalankan fungsi sambil mengukur lama eksekusinya (milidetik).
 *
 * @param string   $label Nama operasi.
 * @param callable $fn    Operasi yang diukur.
 * @return mixed Hasil dari $fn.
 */
function ukur(string $label, callable $fn)
{
    global $waktu;
    $mulai = microtime(true);
    $hasil = $fn();
    $waktu[$label] = (microtime(true) - $mulai) * 1000;
    return $hasil;
}

echo PHP_EOL . '=== 1. Uji Kelas Validator ===' . PHP_EOL;
uji('cleanText membuang tag HTML & spasi', Validator::cleanText('  <b>Wawan</b>  ') === 'Wawan');
uji('cleanText mempertahankan tanda kutip', Validator::cleanText("O'Brian") === "O'Brian");
uji('isEmpty("") bernilai true', Validator::isEmpty('') === true);
uji('isEmail("Wawan@Ipwija.ac.id") valid', Validator::isEmail('Wawan@Ipwija.ac.id'));
uji('isEmail("Wawan@ipwija") TIDAK valid', !Validator::isEmail('Wawan@ipwija'));
uji('isEmail("wawan.ipwija.ac.id") TIDAK valid', !Validator::isEmail('wawan.ipwija.ac.id'));
uji('isNonNegativeInt("10000000") valid', Validator::isNonNegativeInt('10000000'));
uji('isNonNegativeInt("0") valid', Validator::isNonNegativeInt('0'));
uji('isNonNegativeInt("Sepuluh Ribu") TIDAK valid', !Validator::isNonNegativeInt('Sepuluh Ribu'));
uji('isNonNegativeInt("-1") TIDAK valid', !Validator::isNonNegativeInt('-1'));
uji('isNonNegativeInt("12.5") TIDAK valid', !Validator::isNonNegativeInt('12.5'));
uji('isNonNegativeInt("99999999999") TIDAK valid (melebihi INT)', !Validator::isNonNegativeInt('99999999999'));
uji('id("5") = 5', Validator::id('5') === 5);
uji('id("abc") = null', Validator::id('abc') === null);
uji('id("0") = null', Validator::id('0') === null);
uji('maxLength 101 karakter ditolak', !Validator::maxLength(str_repeat('a', 101), 100));

echo PHP_EOL . '=== 2. Uji Kelas Pengguna (CRUD) ===' . PHP_EOL;
$pengguna = new Pengguna();
$emailUji = 'unit.test.' . time() . '@ipwija.ac.id';

$data = $pengguna->validate(['nama' => '', 'email' => 'salah@format']);
uji('Validasi menolak nama kosong', isset($pengguna->getErrors()['nama']));
uji('Validasi menolak email format salah', isset($pengguna->getErrors()['email']));

$data = $pengguna->validate(['nama' => 'Pengguna Uji', 'email' => $emailUji]);
uji('Validasi menerima data valid', $pengguna->getErrors() === []);
uji('CREATE pengguna berhasil', ukur('CREATE pengguna', fn() => $pengguna->create($data)));

$semua = ukur('READ semua pengguna', fn() => $pengguna->getAll());
$baris = array_values(array_filter($semua, fn($r) => $r['email'] === $emailUji))[0] ?? null;
uji('READ menemukan pengguna baru', $baris !== null);
$idUji = (int) ($baris['id_pengguna'] ?? 0);

$pengguna->validate(['nama' => 'Lain', 'email' => $emailUji]);
uji('Validasi menolak email duplikat', isset($pengguna->getErrors()['email']));

$pengguna->validate(['nama' => 'Pengguna Uji', 'email' => $emailUji], $idUji);
uji('Email milik sendiri tidak dianggap duplikat saat edit', $pengguna->getErrors() === []);

$ubah = ['nama' => 'Budi Santoso', 'email' => $emailUji];
uji('UPDATE pengguna berhasil', ukur('UPDATE pengguna', fn() => $pengguna->update($idUji, $ubah)));
uji('Nama berubah menjadi "Budi Santoso"', ($pengguna->findById($idUji)['nama'] ?? '') === 'Budi Santoso');

uji('findById(99999) = null', $pengguna->findById(99999) === null);
uji('DELETE pengguna berhasil', ukur('DELETE pengguna', fn() => $pengguna->delete($idUji)));
uji('Data benar-benar terhapus', $pengguna->findById($idUji) === null);
uji('DELETE id yang tidak ada = false', $pengguna->delete(99999) === false);

echo PHP_EOL . '=== 3. Uji Kelas Produk (CRUD) ===' . PHP_EOL;
$produk = new Produk();

$produk->validate(['nama_produk' => 'X', 'harga' => 'Sepuluh Ribu', 'stok' => '-1']);
uji('Validasi menolak harga non-angka', isset($produk->getErrors()['harga']));
uji('Validasi menolak stok negatif', isset($produk->getErrors()['stok']));

$data = $produk->validate(['nama_produk' => 'Produk Uji', 'harga' => '10000000', 'stok' => '5']);
uji('Validasi menerima data valid', $produk->getErrors() === []);
uji('Harga & stok dikonversi ke integer', $data['harga'] === 10000000 && $data['stok'] === 5);
uji('CREATE produk berhasil', ukur('CREATE produk', fn() => $produk->create($data)));

$semua = ukur('READ semua produk', fn() => $produk->getAll());
$idProduk = (int) ($semua[0]['id_produk'] ?? 0);
uji('READ menemukan produk baru', ($semua[0]['nama_produk'] ?? '') === 'Produk Uji');

$data['stok'] = 10;
uji('UPDATE produk berhasil', ukur('UPDATE produk', fn() => $produk->update($idProduk, $data)));
uji('Stok berubah menjadi 10', (int) ($produk->findById($idProduk)['stok'] ?? 0) === 10);
uji('DELETE produk berhasil', ukur('DELETE produk', fn() => $produk->delete($idProduk)));

echo PHP_EOL . '=== 4. Uji Keamanan SQL Injection ===' . PHP_EOL;
$jumlahSebelum = count($pengguna->getAll());
$sqli  = "' OR '1'='1 -- ";
$data  = $pengguna->validate(['nama' => $sqli, 'email' => 'sqli.' . time() . '@ipwija.ac.id']);
$pengguna->create($data);
$semua = $pengguna->getAll();
$baris = $semua[0];
uji('String SQL Injection tersimpan apa adanya (literal)', $baris['nama'] === trim($sqli));
uji('Jumlah data hanya bertambah 1 (query lain tidak terpengaruh)', count($semua) === $jumlahSebelum + 1);
$pengguna->delete((int) $baris['id_pengguna']);
uji('findById dengan ID berisi SQL ditolak Validator', Validator::id("1 OR 1=1") === null);

echo PHP_EOL . '=== 5. Uji Kinerja (NFR-I.9: < 1000 ms) ===' . PHP_EOL;
foreach ($waktu as $label => $ms) {
    uji(sprintf('%-22s %8.2f ms', $label, $ms), $ms < 1000);
}

echo PHP_EOL . str_repeat('-', 50) . PHP_EOL;
printf('Total: %d uji | LULUS: %d | GAGAL: %d%s', $lulus + $gagal, $lulus, $gagal, PHP_EOL);
exit($gagal === 0 ? 0 : 1);

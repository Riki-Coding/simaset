<?php

/**
 * Abstract Class Model
 *
 * Kelas induk untuk semua entitas (Pengguna, Produk). Berisi operasi yang
 * sama untuk semua tabel: Read (getAll, findById) dan Delete.
 * Operasi yang berbeda per tabel (validate, create, update) dibuat abstract
 * sehingga WAJIB diimplementasikan oleh kelas turunan.
 *
 * Konsep OOP yang dipakai:
 *  - Abstraksi  : kelas abstract + method abstract.
 *  - Pewarisan  : Pengguna dan Produk "extends Model".
 *  - Enkapsulasi: properti protected, hanya diakses lewat method.
 *
 * Semua query memakai Prepared Statements (NFR-I.6).
 */
abstract class Model
{
    /** @var mysqli Koneksi database. */
    protected mysqli $db;

    /** @var string Nama tabel, diisi oleh kelas turunan. */
    protected string $table;

    /** @var string Nama kolom primary key, diisi oleh kelas turunan. */
    protected string $primaryKey;

    /** @var array<string,string> Pesan error validasi terakhir (nama field => pesan). */
    protected array $errors = [];

    /**
     * Mengambil koneksi dari kelas Database.
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * READ: mengambil semua baris data, terbaru di atas.
     *
     * Nama tabel & kolom berasal dari properti kelas (bukan dari input
     * pengguna), sehingga aman disisipkan ke dalam string SQL.
     *
     * @return array<int,array<string,mixed>>
     */
    public function getAll(): array
    {
        $sql  = "SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /**
     * READ: mengambil satu baris berdasarkan primary key.
     *
     * @param int $id
     * @return array<string,mixed>|null null bila data tidak ditemukan.
     */
    public function findById(int $id): ?array
    {
        $sql  = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /**
     * DELETE: menghapus satu baris berdasarkan primary key.
     *
     * @param int $id
     * @return bool true bila ada baris yang terhapus.
     */
    public function delete(int $id): bool
    {
        $sql  = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();
        return $deleted;
    }

    /**
     * Mengambil pesan error validasi terakhir.
     *
     * @return array<string,string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Membersihkan & memvalidasi input form.
     * Bila ada kesalahan, pesan disimpan di $this->errors.
     *
     * @param array<string,mixed> $input Data mentah dari $_POST.
     * @param int|null            $id    ID data yang sedang diubah (null saat tambah).
     * @return array<string,mixed> Data yang sudah bersih.
     */
    abstract public function validate(array $input, ?int $id = null): array;

    /**
     * CREATE: menyimpan data baru.
     *
     * @param array<string,mixed> $data Data hasil validate().
     * @return bool
     */
    abstract public function create(array $data): bool;

    /**
     * UPDATE: mengubah data yang sudah ada.
     *
     * @param int                 $id
     * @param array<string,mixed> $data Data hasil validate().
     * @return bool
     */
    abstract public function update(int $id, array $data): bool;
}

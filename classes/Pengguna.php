<?php

/**
 * Class Pengguna
 *
 * Model untuk tabel `pengguna` (FR-U.1 s/d FR-U.5).
 * Atribut: id_pengguna (PK), nama, email (unik).
 * Mewarisi getAll(), findById(), delete() dari kelas Model.
 */
class Pengguna extends Model
{
    protected string $table      = 'pengguna';
    protected string $primaryKey = 'id_pengguna';

    /** Kode error MySQL untuk data duplikat (UNIQUE). */
    private const DUPLICATE_ENTRY = 1062;

    /**
     * Membersihkan & memvalidasi input form pengguna.
     *
     * Aturan:
     *  - nama : wajib, maks. 100 karakter
     *  - email: wajib, format email valid, maks. 100 karakter, belum dipakai
     *
     * @param array<string,mixed> $input
     * @param int|null            $id ID pengguna yang diedit (agar email miliknya sendiri tidak dianggap duplikat).
     * @return array{nama:string,email:string}
     */
    public function validate(array $input, ?int $id = null): array
    {
        $this->errors = [];

        $data = [
            'nama'  => Validator::cleanText($input['nama'] ?? ''),
            'email' => Validator::cleanText($input['email'] ?? ''),
        ];

        // Validasi nama
        if (Validator::isEmpty($data['nama'])) {
            $this->errors['nama'] = 'Nama wajib diisi.';
        } elseif (!Validator::maxLength($data['nama'], 100)) {
            $this->errors['nama'] = 'Nama maksimal 100 karakter.';
        }

        // Validasi email
        if (Validator::isEmpty($data['email'])) {
            $this->errors['email'] = 'Email wajib diisi.';
        } elseif (!Validator::isEmail($data['email'])) {
            $this->errors['email'] = 'Format email tidak valid. Contoh: nama@domain.com';
        } elseif (!Validator::maxLength($data['email'], 100)) {
            $this->errors['email'] = 'Email maksimal 100 karakter.';
        } elseif ($this->emailExists($data['email'], $id)) {
            $this->errors['email'] = 'Email sudah terdaftar, gunakan email lain.';
        }

        return $data;
    }

    /**
     * Mengecek apakah email sudah dipakai pengguna lain.
     *
     * @param string   $email
     * @param int|null $excludeId ID yang dikecualikan (data yang sedang diedit).
     * @return bool
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $excludeId = $excludeId ?? 0;
        $stmt = $this->db->prepare(
            'SELECT 1 FROM pengguna WHERE email = ? AND id_pengguna <> ? LIMIT 1'
        );
        $stmt->bind_param('si', $email, $excludeId);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    /**
     * CREATE: menambah pengguna baru (FR-U.2) dengan Prepared Statement.
     *
     * @param array{nama:string,email:string} $data
     * @return bool
     */
    public function create(array $data): bool
    {
        try {
            $stmt = $this->db->prepare('INSERT INTO pengguna (nama, email) VALUES (?, ?)');
            $stmt->bind_param('ss', $data['nama'], $data['email']);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            return $this->handleDuplicate($e);
        }
    }

    /**
     * UPDATE: mengubah data pengguna (FR-U.3) dengan Prepared Statement.
     *
     * @param int                             $id
     * @param array{nama:string,email:string} $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        try {
            $stmt = $this->db->prepare(
                'UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?'
            );
            $stmt->bind_param('ssi', $data['nama'], $data['email'], $id);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            return $this->handleDuplicate($e);
        }
    }

    /**
     * Menangani error email duplikat yang lolos dari pengecekan awal
     * (misalnya dua admin menyimpan email yang sama pada saat bersamaan).
     * Error lain dilempar ulang agar tidak tersembunyi.
     *
     * @param mysqli_sql_exception $e
     * @return bool selalu false
     * @throws mysqli_sql_exception bila bukan error duplikat
     */
    private function handleDuplicate(mysqli_sql_exception $e): bool
    {
        if ($e->getCode() === self::DUPLICATE_ENTRY) {
            $this->errors['email'] = 'Email sudah terdaftar, gunakan email lain.';
            return false;
        }
        throw $e;
    }
}

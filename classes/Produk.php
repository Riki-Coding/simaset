<?php

/**
 * Class Produk
 *
 * Model untuk tabel `produk` (FR-P.1 s/d FR-P.5).
 * Atribut: id_produk (PK), nama_produk, harga (angka), stok (angka).
 * Mewarisi getAll(), findById(), delete() dari kelas Model.
 */
class Produk extends Model
{
    protected string $table      = 'produk';
    protected string $primaryKey = 'id_produk';

    /**
     * Membersihkan & memvalidasi input form produk.
     *
     * Aturan:
     *  - nama_produk: wajib, maks. 100 karakter
     *  - harga      : wajib, bilangan bulat >= 0 (bukan teks, bukan negatif)
     *  - stok       : wajib, bilangan bulat >= 0
     *
     * @param array<string,mixed> $input
     * @param int|null            $id (tidak dipakai, ada untuk keseragaman dengan Model)
     * @return array{nama_produk:string,harga:int|string,stok:int|string}
     */
    public function validate(array $input, ?int $id = null): array
    {
        $this->errors = [];

        $data = [
            'nama_produk' => Validator::cleanText($input['nama_produk'] ?? ''),
            'harga'       => Validator::cleanText($input['harga'] ?? ''),
            'stok'        => Validator::cleanText($input['stok'] ?? ''),
        ];

        // Validasi nama produk
        if (Validator::isEmpty($data['nama_produk'])) {
            $this->errors['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (!Validator::maxLength($data['nama_produk'], 100)) {
            $this->errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        // Validasi harga & stok memakai aturan yang sama
        $angka = ['harga' => 'Harga', 'stok' => 'Stok'];
        foreach ($angka as $field => $label) {
            if (Validator::isEmpty($data[$field])) {
                $this->errors[$field] = "$label wajib diisi.";
            } elseif (!Validator::isNonNegativeInt($data[$field])) {
                $this->errors[$field] = "$label harus berupa angka bulat dan tidak boleh negatif.";
            } else {
                $data[$field] = (int) $data[$field];
            }
        }

        return $data;
    }

    /**
     * CREATE: menambah produk baru (FR-P.2) dengan Prepared Statement.
     *
     * @param array{nama_produk:string,harga:int,stok:int} $data
     * @return bool
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('sii', $data['nama_produk'], $data['harga'], $data['stok']);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * UPDATE: mengubah data produk (FR-P.3) dengan Prepared Statement.
     *
     * @param int                                          $id
     * @param array{nama_produk:string,harga:int,stok:int} $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?'
        );
        $stmt->bind_param('siii', $data['nama_produk'], $data['harga'], $data['stok'], $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

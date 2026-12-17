<?php

/**
 * Class Database
 *
 * Mengelola koneksi ke MySQL/MariaDB menggunakan ekstensi MySQLi.
 * Memakai pola Singleton: dalam satu request hanya ada SATU objek koneksi,
 * sehingga koneksi tidak dibuka berulang-ulang (hemat sumber daya, NFR-I.9).
 *
 * Kebutuhan terkait: NFR-I.1 (PHP Native), NFR-I.2 (MySQL/MariaDB).
 */
class Database
{
    /** Konfigurasi koneksi. Sesuaikan bila server berbeda. */
    private const HOST    = 'localhost';
    private const USER    = 'root';
    private const PASS    = '';
    private const NAME    = 'db_simaset';
    private const CHARSET = 'utf8mb4';

    /** @var Database|null Satu-satunya instance kelas ini. */
    private static ?Database $instance = null;

    /** @var mysqli Objek koneksi MySQLi. */
    private mysqli $connection;

    /**
     * Konstruktor dibuat private agar objek hanya bisa dibuat lewat getInstance().
     *
     * mysqli_report() diatur agar setiap kesalahan SQL dilempar sebagai
     * exception (mysqli_sql_exception) sehingga bisa ditangani dengan try/catch.
     */
    private function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli(self::HOST, self::USER, self::PASS, self::NAME);
        $this->connection->set_charset(self::CHARSET);
    }

    /**
     * Mengambil instance Database (membuat koneksi bila belum ada).
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Mengembalikan objek koneksi mysqli untuk dipakai oleh kelas model.
     *
     * @return mysqli
     */
    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}

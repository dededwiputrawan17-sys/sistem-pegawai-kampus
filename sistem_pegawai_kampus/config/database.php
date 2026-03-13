<?php
/**
 * @package    SimpegKampus\Config
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 *
 * Konfigurasi koneksi MySQL menggunakan Singleton Pattern.
 */

namespace SimpegKampus\Config;

/**
 * Class Database
 * Mengelola koneksi PDO ke MySQL — hanya satu instance (Singleton).
 */
class Database
{
    /** @var \PDO|null Instance tunggal */
    private static ?\PDO $instance = null;

    private static string $host     = 'localhost';
    private static string $dbName   = 'db_simpeg_kampus';
    private static string $username = 'root';
    private static string $password = '';

    private function __construct() {}

    /**
     * Mendapatkan instance PDO.
     * @return \PDO
     * @throws \PDOException
     */
    public static function getInstance(): \PDO
    {
        if (self::$instance === null) {
            self::$instance = new \PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$dbName . ";charset=utf8mb4",
                self::$username,
                self::$password,
                [
                    \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$instance;
    }
}

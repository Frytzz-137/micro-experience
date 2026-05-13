<?php
/**
 * Database - PDO Singleton Connection Manager
 * Menjamin hanya ada satu koneksi aktif selama request lifecycle
 */
class Database
{
    private static ?PDO $instance = null;

    /**
     * Mencegah instantiasi langsung (Singleton pattern)
     */
    private function __construct() {}
    private function __clone() {}

    /**
     * Mengembalikan PDO instance yang sudah ada atau membuat yang baru
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            self::$instance = self::createConnection();
        }

        return self::$instance;
    }

    /**
     * Membuat koneksi PDO baru dengan konfigurasi dari config/database.php
     */
    private static function createConnection(): PDO
    {
        $config = require APP_ROOT . '/config/database.php';

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['dbname'],
            $config['charset']
        );

        try {
            return new PDO($dsn, $config['username'], $config['password'], $config['options']);
        } catch (PDOException $e) {
            Logger::error('Database connection failed: ' . $e->getMessage());
            throw new RuntimeException('Koneksi database gagal. Silakan coba lagi nanti.');
        }
    }

    /**
     * Memulai transaksi database
     */
    public static function beginTransaction(): bool
    {
        return self::getInstance()->beginTransaction();
    }

    /**
     * Commit transaksi
     */
    public static function commit(): bool
    {
        return self::getInstance()->commit();
    }

    /**
     * Rollback transaksi
     */
    public static function rollback(): bool
    {
        return self::getInstance()->rollBack();
    }
}

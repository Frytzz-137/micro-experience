<?php
/**
 * Logger
 * Sistem pencatatan error dan aktivitas ke file log
 * Mendukung multiple log levels: info, warning, error
 */
class Logger
{
    private const LOG_LEVELS = ['debug', 'info', 'warning', 'error'];

    /**
     * Mencatat pesan informasi umum
     */
    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    /**
     * Mencatat peringatan (tidak kritis tapi perlu diperhatikan)
     */
    public static function warning(string $message, array $context = []): void
    {
        self::write('WARNING', $message, $context);
    }

    /**
     * Mencatat error (kritis, perlu investigasi)
     */
    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    /**
     * Mencatat aktivitas user (audit trail)
     */
    public static function activity(int $userId, string $action, array $context = []): void
    {
        $message = "User#{$userId} - {$action}";
        self::write('ACTIVITY', $message, $context, 'activity');
    }

    /**
     * Menulis log ke file
     *
     * @param string $level    Level log (INFO, WARNING, ERROR, ACTIVITY)
     * @param string $message  Pesan utama
     * @param array  $context  Data tambahan (opsional)
     * @param string $filename Nama file log (tanpa ekstensi)
     */
    private static function write(string $level, string $message, array $context, string $filename = 'app'): void
    {
        $logDir  = LOG_PATH;
        $logFile = $logDir . '/' . $filename . '-' . date('Y-m') . '.log';

        // Buat direktori log jika belum ada
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $ip        = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
        $uri       = $_SERVER['REQUEST_URI'] ?? '-';

        $contextStr = '';
        if (!empty($context)) {
            $contextStr = ' | Context: ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }

        $logEntry = "[{$timestamp}] [{$level}] [{$ip}] {$message}{$contextStr} | URI: {$uri}" . PHP_EOL;

        // Tulis ke file (file locking untuk concurrency safety)
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
}

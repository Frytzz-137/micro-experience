<?php
/**
 * ============================================================
 * MicroXP - Front Controller
 * Entry point tunggal untuk semua request HTTP
 * Pola: index.php -> App (Router) -> Controller -> View
 * ============================================================
 */

declare(strict_types=1);

// ── Error Reporting ──────────────────────────────────────────
// Semua error tercatat, tapi tidak ditampilkan di production
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// ── Definisi Root Path ───────────────────────────────────────
define('APP_ROOT', __DIR__);

// ── Load Konfigurasi ─────────────────────────────────────────
require_once APP_ROOT . '/config/config.php';

// ── Error Handler Kustom ─────────────────────────────────────
set_error_handler(function(int $errno, string $errstr, string $errfile, int $errline): bool {
    if (!(error_reporting() & $errno)) {
        return false;
    }
    $message = "PHP Error [{$errno}]: {$errstr} in {$errfile}:{$errline}";

    // Tulis ke file log manual sebelum Logger tersedia
    $logFile = LOG_PATH . '/php-errors-' . date('Y-m') . '.log';
    @file_put_contents($logFile, '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL, FILE_APPEND | LOCK_EX);

    if (APP_DEBUG) {
        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
    return true;
});

// ── Exception Handler Kustom ─────────────────────────────────
set_exception_handler(function(Throwable $e): void {
    $message = get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();
    $logFile = LOG_PATH . '/exceptions-' . date('Y-m') . '.log';
    @file_put_contents($logFile, '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL, FILE_APPEND | LOCK_EX);

    http_response_code(500);
    if (APP_DEBUG) {
        echo '<pre style="padding:2rem;font-family:monospace;background:#1e1e2e;color:#cdd6f4;">';
        echo '<strong style="color:#f38ba8">💥 Exception</strong>' . PHP_EOL;
        echo htmlspecialchars($message) . PHP_EOL . PHP_EOL;
        echo htmlspecialchars($e->getTraceAsString());
        echo '</pre>';
    } else {
        echo '<h1 style="text-align:center;padding:4rem;font-family:sans-serif;color:#6B7280">Terjadi kesalahan. Silakan coba lagi.</h1>';
    }
    exit;
});

// ── Autoload Core Classes ────────────────────────────────────
spl_autoload_register(function(string $class): void {
    $directories = [
        APP_ROOT . '/core/',
        APP_ROOT . '/app/models/',
        APP_ROOT . '/app/controllers/',
    ];

    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ── Load Helper Functions (non-class) ────────────────────────
require_once APP_ROOT . '/core/helpers.php';

// ── Inisialisasi Session ──────────────────────────────────────
Session::start();

// ── Security Headers ─────────────────────────────────────────
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// ── Jalankan Aplikasi ─────────────────────────────────────────
$app = new App();
$app->run();

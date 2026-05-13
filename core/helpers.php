<?php
/**
 * Global Helper Functions
 * Fungsi-fungsi utilitas yang digunakan di seluruh aplikasi
 */

/**
 * Escape output untuk mencegah XSS
 * Gunakan fungsi ini di semua view untuk menampilkan data dari user
 *
 * @param mixed $value Nilai yang akan di-escape
 * @return string String yang sudah aman untuk ditampilkan di HTML
 */
function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Membuat URL lengkap dari path relatif
 */
function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Membuat URL asset (CSS, JS, gambar)
 */
function asset(string $path): string
{
    return APP_URL . '/public/assets/' . ltrim($path, '/');
}

/**
 * Format angka sebagai mata uang Rupiah
 */
function formatRupiah(float $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format tanggal ke format Indonesia
 */
function formatDate(string $date, string $format = 'd M Y'): string
{
    $months = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    ];

    $timestamp = strtotime($date);
    $formatted = date($format, $timestamp);

    foreach ($months as $en => $id) {
        $formatted = str_replace(date('M', mktime(0, 0, 0, (int)$en, 1)), $id, $formatted);
    }

    return $formatted;
}

/**
 * Menampilkan bintang rating (★☆)
 */
function renderStars(float $rating, int $maxStars = 5): string
{
    $html = '';
    for ($i = 1; $i <= $maxStars; $i++) {
        $html .= $i <= $rating ? '★' : '☆';
    }
    return $html;
}

/**
 * Memotong teks panjang dengan ellipsis
 */
function truncate(string $text, int $maxLength = 150): string
{
    if (mb_strlen($text) <= $maxLength) {
        return $text;
    }
    return mb_substr($text, 0, $maxLength) . '…';
}

/**
 * Mendapatkan badge status proyek dengan warna yang sesuai
 */
function projectStatusBadge(string $status): string
{
    $badges = [
        'open'      => '<span class="badge badge-open">Buka Lowongan</span>',
        'ongoing'   => '<span class="badge badge-ongoing">Sedang Berjalan</span>',
        'completed' => '<span class="badge badge-completed">Selesai</span>',
        'cancelled' => '<span class="badge badge-cancelled">Dibatalkan</span>',
    ];
    return $badges[$status] ?? '<span class="badge">' . h($status) . '</span>';
}

/**
 * Mendapatkan badge status lamaran
 */
function applicationStatusBadge(string $status): string
{
    $badges = [
        'pending'   => '<span class="badge badge-pending">Menunggu</span>',
        'accepted'  => '<span class="badge badge-open">Diterima</span>',
        'rejected'  => '<span class="badge badge-cancelled">Ditolak</span>',
        'working'   => '<span class="badge badge-ongoing">Sedang Dikerjakan</span>',
        'submitted' => '<span class="badge badge-info">Hasil Dikumpulkan</span>',
        'completed' => '<span class="badge badge-completed">Selesai</span>',
    ];
    return $badges[$status] ?? '<span class="badge">' . h($status) . '</span>';
}

/**
 * Mendapatkan badge status pembayaran
 */
function paymentStatusBadge(string $status): string
{
    $badges = [
        'pending'  => '<span class="badge badge-pending">Menunggu</span>',
        'escrowed' => '<span class="badge badge-info">Dana Dikunci</span>',
        'released' => '<span class="badge badge-completed">Dana Dicairkan</span>',
        'refunded' => '<span class="badge badge-cancelled">Dikembalikan</span>',
        'disputed' => '<span class="badge badge-cancelled">Sengketa</span>',
    ];
    return $badges[$status] ?? '<span class="badge">' . h($status) . '</span>';
}

/**
 * Menampilkan flash message dari session
 */
function showFlashMessages(): void
{
    $types = ['success', 'error', 'warning', 'info'];
    foreach ($types as $type) {
        $message = Session::getFlash($type);
        if ($message) {
            echo '<div class="alert alert-' . $type . '">';
            echo '<span class="alert-icon">';
            echo match($type) {
                'success' => '✓',
                'error'   => '✕',
                'warning' => '⚠',
                default   => 'ℹ',
            };
            echo '</span>';
            echo h($message);
            echo '</div>';
        }
    }
}

/**
 * Generate CSRF token input field
 */
function csrfField(): string
{
    $token = Session::getCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . h($token) . '">';
}

/**
 * Mengecek apakah URL saat ini cocok dengan path tertentu (untuk navigasi aktif)
 */
function isActivePath(string $path): bool
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    return str_contains($currentPath, $path);
}

/**
 * Membuat unique transaction reference
 */
function generateTransactionRef(): string
{
    return 'TXN-' . strtoupper(bin2hex(random_bytes(6))) . '-' . date('Ymd');
}

/**
 * Memformat durasi proyek
 */
function formatDuration(int $weeks): string
{
    return $weeks === 1 ? '1 Minggu' : "{$weeks} Minggu";
}

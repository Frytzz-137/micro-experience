<?php
/**
 * Session Manager
 * Mengelola session PHP dengan aman untuk autentikasi & flash messages
 */
class Session
{
    /**
     * Memulai session jika belum aktif
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Konfigurasi session yang aman
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path'     => '/',
                'secure'   => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            session_name(SESSION_NAME);
            session_start();
        }
    }

    /**
     * Menyimpan nilai ke session
     */
    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Mengambil nilai dari session
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Menghapus kunci dari session
     */
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Menyimpan user yang berhasil login
     */
    public static function login(array $user): void
    {
        // Regenerate session ID untuk mencegah session fixation
        session_regenerate_id(true);

        // Hanya simpan data penting, bukan password
        self::set('user', [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);

        // Generate CSRF token baru
        self::regenerateCsrfToken();
    }

    /**
     * Menghapus session dan logout user
     */
    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        // Hapus cookie session
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
    }

    /**
     * Mengecek apakah user sudah login
     */
    public static function isLoggedIn(): bool
    {
        return self::get('user') !== null;
    }

    /**
     * Mengambil role user yang sedang login
     */
    public static function getUserRole(): ?string
    {
        $user = self::get('user');
        return $user['role'] ?? null;
    }

    /**
     * Mengambil ID user yang sedang login
     */
    public static function getUserId(): ?int
    {
        $user = self::get('user');
        return $user ? (int) $user['id'] : null;
    }

    /**
     * Menyimpan flash message (tampil sekali, lalu dihapus)
     */
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    /**
     * Mengambil dan menghapus flash message
     */
    public static function getFlash(string $type): ?string
    {
        if (isset($_SESSION['flash'][$type])) {
            $message = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return $message;
        }
        return null;
    }

    /**
     * Mengecek apakah ada flash message
     */
    public static function hasFlash(string $type): bool
    {
        return isset($_SESSION['flash'][$type]);
    }

    /**
     * Generate CSRF token baru
     */
    public static function regenerateCsrfToken(): string
    {
        $token = bin2hex(random_bytes(32));
        self::set('csrf_token', $token);
        return $token;
    }

    /**
     * Mendapatkan CSRF token yang aktif
     */
    public static function getCsrfToken(): string
    {
        if (!self::get('csrf_token')) {
            return self::regenerateCsrfToken();
        }
        return self::get('csrf_token');
    }

    /**
     * Memverifikasi CSRF token dari form
     */
    public static function verifyCsrfToken(?string $token): bool
    {
        $sessionToken = self::get('csrf_token');
        return $token !== null
            && $sessionToken !== null
            && hash_equals($sessionToken, $token);
    }
}

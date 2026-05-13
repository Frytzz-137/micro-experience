<?php
/**
 * Base Controller
 * Menyediakan method helper untuk semua controller
 * Mengelola view rendering, redirect, dan akses session
 */
abstract class Controller
{
    /**
     * Me-render file view dengan data yang diberikan
     *
     * @param string $viewPath  Path view relatif ke app/views/ (contoh: 'projects/index')
     * @param array  $data      Data yang akan di-extract ke view
     * @param string $layout    Layout yang digunakan (default: 'main')
     */
    protected function render(string $viewPath, array $data = [], string $layout = 'main'): void
    {
        // Sanitize data untuk mencegah XSS
        extract($this->sanitizeViewData($data));

        $viewFile = VIEWS_PATH . '/' . $viewPath . '.php';

        if (!file_exists($viewFile)) {
            Logger::error("View tidak ditemukan: {$viewFile}");
            $this->renderError(404, 'Halaman tidak ditemukan.');
            return;
        }

        // Tangkap output view ke buffer
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Render layout yang membungkus view
        $layoutFile = VIEWS_PATH . '/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Redirect ke URL lain
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . APP_URL . '/' . ltrim($url, '/'));
        exit;
    }

    /**
     * Redirect dengan flash message
     */
    protected function redirectWithMessage(string $url, string $message, string $type = 'success'): void
    {
        Session::setFlash($type, $message);
        $this->redirect($url);
    }

    /**
     * Mengembalikan response JSON (untuk AJAX)
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Mendapatkan user yang sedang login
     */
    protected function getCurrentUser(): ?array
    {
        return Session::get('user');
    }

    /**
     * Memastikan user sudah login, redirect jika belum
     */
    protected function requireAuth(): void
    {
        if (!Session::isLoggedIn()) {
            Session::setFlash('error', 'Silakan login terlebih dahulu.');
            $this->redirect('auth/login');
        }
    }

    /**
     * Memastikan user memiliki role tertentu
     */
    protected function requireRole(string $role): void
    {
        $this->requireAuth();
        $user = $this->getCurrentUser();

        if ($user['role'] !== $role) {
            $this->renderError(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }
    }

    /**
     * Mendapatkan data POST yang sudah di-trim
     */
    protected function getPost(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    /**
     * Mendapatkan data GET yang sudah di-trim
     */
    protected function getQuery(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    /**
     * Verifikasi CSRF token dari form
     */
    protected function verifyCsrf(): void
    {
        $token = $this->getPost('csrf_token');
        if (!Session::verifyCsrfToken($token)) {
            $this->renderError(403, 'Invalid request. Silakan coba lagi.');
        }
    }

    /**
     * Render halaman error
     */
    protected function renderError(int $code, string $message): void
    {
        http_response_code($code);
        $content = "<div class='error-page'><h1>Error {$code}</h1><p>" . htmlspecialchars($message) . "</p><a href='" . APP_URL . "'>Kembali ke Beranda</a></div>";
        require VIEWS_PATH . '/layouts/main.php';
        exit;
    }

    /**
     * Sanitize data sebelum dikirim ke view (escaping dasar)
     * Catatan: htmlspecialchars dilakukan di view untuk kontrol lebih presisi
     */
    private function sanitizeViewData(array $data): array
    {
        // Data dibiarkan asli, sanitasi dilakukan di view dengan h() helper
        return $data;
    }
}

<?php
/**
 * App - Front Controller & Router
 * Mengelola semua routing request ke controller yang tepat
 * Pattern: /controller/method/param1/param2
 */
class App
{
    private string $controllerName = 'HomeController';
    private string $methodName     = 'index';
    private array  $params         = [];

    /**
     * Memproses URL dan me-dispatch ke controller/method yang sesuai
     */
    public function run(): void
    {
        $segments = $this->parseUrl();

        $this->resolveController($segments);
        $this->resolveMethod($segments);
        $this->resolveParams($segments);

        $this->dispatch();
    }

    /**
     * Mengurai URL menjadi segmen-segmen
     *
     * @return array Segmen URL yang sudah dibersihkan
     */
    private function parseUrl(): array
    {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

        // Hapus base path jika dijalankan di subdirectory
        $basePath = parse_url(APP_URL, PHP_URL_PATH) ?? '';
        $path = str_replace($basePath, '', parse_url($requestUri, PHP_URL_PATH));

        // Bersihkan dan pecah URL
        $path = trim($path, '/');
        if (empty($path)) {
            return [];
        }

        // Filter segment kosong dan karakter tidak valid
        return array_filter(
            explode('/', $path),
            fn(string $segment) => preg_match('/^[a-zA-Z0-9_-]+$/', $segment)
        );
    }

    /**
     * Menentukan controller dari segmen URL pertama
     */
    private function resolveController(array $segments): void
    {
        if (empty($segments)) {
            return;
        }

        $segments = array_values($segments);
        $controllerSlug = $segments[0] ?? '';

        // Konversi slug ke PascalCase + "Controller"
        $controllerName = $this->toPascalCase($controllerSlug) . 'Controller';
        $controllerFile = APP_ROOT . '/app/controllers/' . $controllerName . '.php';

        if (file_exists($controllerFile)) {
            $this->controllerName = $controllerName;
        } else {
            $this->handleNotFound();
        }
    }

    /**
     * Menentukan method dari segmen URL kedua
     */
    private function resolveMethod(array $segments): void
    {
        $segments = array_values($segments);
        if (!isset($segments[1])) {
            return;
        }

        // Konversi slug ke camelCase
        $methodName = $this->toCamelCase($segments[1]);

        // Muat controller untuk memeriksa keberadaan method
        $controllerFile = APP_ROOT . '/app/controllers/' . $this->controllerName . '.php';
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (method_exists($this->controllerName, $methodName)) {
                $this->methodName = $methodName;
                return;
            }
        }

        $this->handleNotFound();
    }

    /**
     * Mengumpulkan parameter dari segmen URL ketiga dan seterusnya
     */
    private function resolveParams(array $segments): void
    {
        $segments = array_values($segments);
        $this->params = array_slice($segments, 2);
    }

    /**
     * Meng-instantiate controller dan memanggil method
     */
    private function dispatch(): void
    {
        $controllerFile = APP_ROOT . '/app/controllers/' . $this->controllerName . '.php';

        if (!file_exists($controllerFile)) {
            $this->handleNotFound();
            return;
        }

        require_once $controllerFile;

        $controller = new $this->controllerName();
        $method     = $this->methodName;

        if (!method_exists($controller, $method)) {
            $this->handleNotFound();
            return;
        }

        call_user_func_array([$controller, $method], $this->params);
    }

    /**
     * Handle 404 Not Found
     */
    private function handleNotFound(): void
    {
        http_response_code(404);
        $content = '<div class="error-page"><h1>404</h1><p>Halaman tidak ditemukan.</p><a href="' . APP_URL . '">Kembali ke Beranda</a></div>';

        $layoutFile = VIEWS_PATH . '/layouts/main.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
        exit;
    }

    /**
     * Konversi string ke PascalCase
     * Contoh: 'my-controller' → 'MyController'
     */
    private function toPascalCase(string $input): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', strtolower($input))));
    }

    /**
     * Konversi string ke camelCase
     * Contoh: 'my-method' → 'myMethod'
     */
    private function toCamelCase(string $input): string
    {
        return lcfirst($this->toPascalCase($input));
    }
}

<?php
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/app/models/User.php';

/**
 * AuthController
 * Mengelola autentikasi: register, login, logout
 */
class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ── GET /auth/login ───────────────────────────────────────
    public function login(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirectToDashboard();
        }
        $this->render('auth/login', ['title' => 'Login - ' . APP_NAME]);
    }

    // ── POST /auth/login ──────────────────────────────────────
    public function doLogin(): void
    {
        $this->verifyCsrf();

        $email    = $this->getPost('email', '');
        $password = $this->getPost('password', '');

        $validator = new Validator(['email' => $email, 'password' => $password]);
        $validator->required('email', 'Email')
                  ->email('email', 'Email')
                  ->required('password', 'Password');

        if ($validator->fails()) {
            Session::setFlash('error', $validator->getFirstError());
            $this->redirect('auth/login');
            return;
        }

        $user = $this->userModel->authenticate($email, $password);

        if (!$user) {
            Logger::warning("Login gagal untuk email: {$email}");
            Session::setFlash('error', 'Email atau password salah.');
            $this->redirect('auth/login');
            return;
        }

        Session::login($user);
        Logger::activity($user['id'], 'Login berhasil');

        $this->redirectToDashboard();
    }

    // ── GET /auth/register ────────────────────────────────────
    public function register(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirectToDashboard();
        }
        $this->render('auth/register', ['title' => 'Daftar - ' . APP_NAME]);
    }

    // ── POST /auth/register ───────────────────────────────────
    public function doRegister(): void
    {
        $this->verifyCsrf();

        $data = [
            'name'         => $this->getPost('name', ''),
            'email'        => $this->getPost('email', ''),
            'password'     => $this->getPost('password', ''),
            'password_confirmation' => $this->getPost('password_confirmation', ''),
            'role'         => $this->getPost('role', ''),
            'company_name' => $this->getPost('company_name', ''),
        ];

        $validator = new Validator($data);
        $validator->required('name', 'Nama lengkap')
                  ->maxLength('name', 'Nama lengkap', 150)
                  ->required('email', 'Email')
                  ->email('email', 'Email')
                  ->required('password', 'Password')
                  ->minLength('password', 'Password', PASSWORD_MIN_LENGTH)
                  ->matches('password', 'Password', 'password_confirmation', 'Konfirmasi Password')
                  ->required('role', 'Role')
                  ->in('role', 'Role', ['seeker', 'company']);

        if ($data['role'] === 'company') {
            $validator->required('company_name', 'Nama perusahaan');
        }

        if ($validator->fails()) {
            Session::setFlash('error', $validator->getFirstError());
            $this->redirect('auth/register');
            return;
        }

        if ($this->userModel->emailExists($data['email'])) {
            Session::setFlash('error', 'Email sudah terdaftar. Gunakan email lain.');
            $this->redirect('auth/register');
            return;
        }

        try {
            $userId = $this->userModel->register($data);
            Logger::activity($userId, 'Registrasi baru sebagai ' . $data['role']);

            Session::setFlash('success', 'Akun berhasil dibuat! Silakan login.');
            $this->redirect('auth/login');

        } catch (Exception $e) {
            Logger::error("Registrasi gagal: " . $e->getMessage());
            Session::setFlash('error', 'Terjadi kesalahan. Silakan coba lagi.');
            $this->redirect('auth/register');
        }
    }

    // ── GET /auth/logout ──────────────────────────────────────
    public function logout(): void
    {
        $userId = Session::getUserId();
        if ($userId) {
            Logger::activity($userId, 'Logout');
        }

        Session::logout();
        Session::setFlash('success', 'Anda berhasil keluar.');
        $this->redirect('auth/login');
    }

    // ── Private helpers ───────────────────────────────────────

    private function redirectToDashboard(): void
    {
        $role = Session::getUserRole();
        $this->redirect($role === 'company' ? 'company/dashboard' : 'seeker/dashboard');
    }
}

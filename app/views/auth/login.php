<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <a href="<?= url() ?>" class="brand">
                <span class="brand-icon">⚡</span> <?= APP_NAME ?>
            </a>
            <h1>Masuk ke Akun Anda</h1>
            <p>Belum punya akun? <a href="<?= url('auth/register') ?>">Daftar gratis</a></p>
        </div>

        <form method="POST" action="<?= url('auth/doLogin') ?>" class="auth-form">
            <?= csrfField() ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="nama@email.com"
                    value="<?= h($_POST['email'] ?? '') ?>"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label for="password">
                    Password
                    <a href="#" class="form-label-link" style="float:right;font-size:.85em">Lupa password?</a>
                </label>
                <div class="input-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="input-addon" onclick="togglePassword('password')" title="Tampilkan password">
                        👁
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Masuk
            </button>
        </form>

        <div class="auth-demo">
            <p><strong>Demo Akun:</strong></p>
            <p>Company: <code>admin@company.com</code></p>
            <p>Seeker: <code>seeker@example.com</code></p>
            <p>Password: <code>password</code></p>
        </div>
    </div>
</div>

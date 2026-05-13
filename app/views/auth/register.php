<div class="auth-wrapper">
    <div class="auth-card auth-card-wide">
        <div class="auth-header">
            <a href="<?= url() ?>" class="brand">
                <span class="brand-icon">⚡</span> <?= APP_NAME ?>
            </a>
            <h1>Buat Akun Baru</h1>
            <p>Sudah punya akun? <a href="<?= url('auth/login') ?>">Masuk di sini</a></p>
        </div>

        <!-- Role Selector -->
        <div class="role-selector">
            <button type="button" class="role-btn active" data-role="seeker" onclick="selectRole('seeker')">
                <span class="role-icon">👨‍💻</span>
                <strong>Pencari Kerja</strong>
                <small>Cari proyek & bangun portofolio</small>
            </button>
            <button type="button" class="role-btn" data-role="company" onclick="selectRole('company')">
                <span class="role-icon">🏢</span>
                <strong>Perusahaan</strong>
                <small>Post proyek & temukan talenta</small>
            </button>
        </div>

        <form method="POST" action="<?= url('auth/doRegister') ?>" class="auth-form" id="registerForm">
            <?= csrfField() ?>
            <input type="hidden" name="role" id="roleInput" value="seeker">

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        placeholder="Nama lengkap Anda"
                        value="<?= h($_POST['name'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group" id="companyNameGroup" style="display:none">
                    <label for="company_name">Nama Perusahaan</label>
                    <input
                        type="text"
                        id="company_name"
                        name="company_name"
                        class="form-control"
                        placeholder="PT. Nama Perusahaan"
                        value="<?= h($_POST['company_name'] ?? '') ?>"
                    >
                </div>
            </div>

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
                >
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Min. 8 karakter"
                            required
                            minlength="8"
                        >
                        <button type="button" class="input-addon" onclick="togglePassword('password')">👁</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >
                </div>
            </div>

            <div class="form-check">
                <input type="checkbox" id="terms" required>
                <label for="terms">
                    Saya menyetujui <a href="#" target="_blank">Syarat & Ketentuan</a>
                    dan <a href="#" target="_blank">Kebijakan Privasi</a>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Buat Akun Sekarang
            </button>
        </form>
    </div>
</div>

<script>
function selectRole(role) {
    document.getElementById('roleInput').value = role;
    document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-role="${role}"]`).classList.add('active');
    document.getElementById('companyNameGroup').style.display = role === 'company' ? 'block' : 'none';
    document.getElementById('company_name').required = role === 'company';
}
</script>

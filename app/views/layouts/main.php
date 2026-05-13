<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? h($title) : APP_NAME ?></title>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- ── Navbar ──────────────────────────────────────────────── -->
<nav class="navbar">
    <div class="container nav-inner">
        <a href="<?= url() ?>" class="brand">
            <span class="brand-icon">⚡</span>
            <span class="brand-text"><?= APP_NAME ?></span>
        </a>

        <div class="nav-links">
            <a href="<?= url('project/index') ?>" class="nav-link <?= isActivePath('/project') ? 'active' : '' ?>">
                Proyek
            </a>

            <?php if (Session::isLoggedIn()): ?>
                <?php $currentUser = Session::get('user'); ?>

                <?php if ($currentUser['role'] === 'company'): ?>
                    <a href="<?= url('company/dashboard') ?>" class="nav-link <?= isActivePath('/company') ? 'active' : '' ?>">
                        Dashboard
                    </a>
                    <a href="<?= url('project/create') ?>" class="btn btn-sm btn-primary">
                        + Buat Proyek
                    </a>
                <?php else: ?>
                    <a href="<?= url('seeker/dashboard') ?>" class="nav-link <?= isActivePath('/seeker') ? 'active' : '' ?>">
                        Dashboard
                    </a>
                    <a href="<?= url('portfolio/view/' . $currentUser['id']) ?>" class="nav-link">
                        Portofolio
                    </a>
                <?php endif; ?>

                <div class="nav-user">
                    <span class="user-avatar">
                        <?= strtoupper(mb_substr($currentUser['name'], 0, 1)) ?>
                    </span>
                    <span class="user-name"><?= h(truncate($currentUser['name'], 20)) ?></span>
                    <div class="user-dropdown">
                        <a href="<?= url($currentUser['role'] === 'company' ? 'company/profile' : 'seeker/profile') ?>">
                            Profil Saya
                        </a>
                        <a href="<?= url('auth/logout') ?>" class="text-danger">Logout</a>
                    </div>
                </div>

            <?php else: ?>
                <a href="<?= url('auth/login') ?>" class="nav-link">Login</a>
                <a href="<?= url('auth/register') ?>" class="btn btn-sm btn-primary">Daftar Gratis</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ── Main Content ────────────────────────────────────────── -->
<main class="main-content">
    <div class="container">
        <?php showFlashMessages(); ?>
        <?= $content ?>
    </div>
</main>

<!-- ── Footer ──────────────────────────────────────────────── -->
<footer class="footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span class="brand-icon">⚡</span>
            <strong><?= APP_NAME ?></strong>
            <p>Platform Micro-Experience & Virtual Internship Indonesia</p>
        </div>
        <div class="footer-links">
            <a href="<?= url('project/index') ?>">Cari Proyek</a>
            <a href="<?= url('auth/register') ?>">Daftar</a>
        </div>
        <p class="footer-copy">&copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved.</p>
    </div>
</footer>

<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

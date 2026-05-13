<!-- ── Hero Section ────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">🚀 Platform #1 Micro-Internship Indonesia</div>
        <h1 class="hero-title">
            Bangun Karir Nyata<br>
            Mulai dari <span class="text-accent">Proyek Pendek</span>
        </h1>
        <p class="hero-subtitle">
            Hubungkan dirimu dengan perusahaan terbaik melalui proyek 1–4 minggu.
            Dapatkan pengalaman nyata, rating terverifikasi, dan portofolio digital
            yang diakui industri.
        </p>
        <div class="hero-actions">
            <a href="<?= url('project/index') ?>" class="btn btn-primary btn-lg">
                Lihat Proyek Tersedia
            </a>
            <?php if (!Session::isLoggedIn()): ?>
                <a href="<?= url('auth/register') ?>" class="btn btn-outline btn-lg">
                    Daftar Gratis
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-card">
            <div class="hcard-header">
                <span class="badge badge-open">⚡ Open</span>
                <span class="hcard-comp">Rp 2.500.000</span>
            </div>
            <h3>Desain UI/UX Mobile App</h3>
            <p>Startup Fintech · 2 Minggu · Remote</p>
            <div class="hcard-skills">
                <span class="skill-tag">Figma</span>
                <span class="skill-tag">UI/UX</span>
                <span class="skill-tag">Prototyping</span>
            </div>
            <div class="hcard-footer">
                <span>👥 3 pelamar</span>
                <span>⭐ 4.8 rating perusahaan</span>
            </div>
        </div>
    </div>
</section>

<!-- ── Stats Section ───────────────────────────────────────── -->
<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-number"><?= number_format($stats['total_projects'] ?? 0) ?>+</div>
            <div class="stat-label">Total Proyek</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?= number_format($stats['open_projects'] ?? 0) ?>+</div>
            <div class="stat-label">Proyek Aktif</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?= number_format($stats['completed_projects'] ?? 0) ?>+</div>
            <div class="stat-label">Proyek Selesai</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Pembayaran Aman</div>
        </div>
    </div>
</section>

<!-- ── How It Works ────────────────────────────────────────── -->
<section class="section">
    <div class="section-header">
        <h2>Cara Kerja Platform</h2>
        <p>Sederhana, transparan, dan terstruktur dari awal hingga akhir</p>
    </div>
    <div class="steps-grid">
        <?php
        $steps = [
            ['icon' => '📝', 'title' => 'Daftar & Buat Profil',   'desc' => 'Buat akun dan lengkapi profil skill, pendidikan, dan portofolio awal Anda.'],
            ['icon' => '🔍', 'title' => 'Temukan Proyek',          'desc' => 'Browse ratusan micro-project dari perusahaan terverifikasi di berbagai industri.'],
            ['icon' => '📨', 'title' => 'Lamar & Mulai Kerja',     'desc' => 'Kirim lamaran, tunggu konfirmasi, dan mulai mengerjakan proyek secara remote.'],
            ['icon' => '🏆', 'title' => 'Selesai & Dapat Rating',  'desc' => 'Kumpulkan hasil kerja, dapatkan pembayaran dan rating yang tercatat di portofolio.'],
        ];
        foreach ($steps as $i => $step):
        ?>
        <div class="step-card">
            <div class="step-number"><?= $i + 1 ?></div>
            <div class="step-icon"><?= $step['icon'] ?></div>
            <h3><?= $step['title'] ?></h3>
            <p><?= $step['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ── Featured Projects ───────────────────────────────────── -->
<?php if (!empty($featured)): ?>
<section class="section bg-light">
    <div class="section-header">
        <h2>Proyek Terbaru</h2>
        <a href="<?= url('project/index') ?>" class="btn btn-outline btn-sm">Lihat Semua →</a>
    </div>
    <div class="projects-grid">
        <?php foreach (array_slice($featured, 0, 6) as $project): ?>
        <a href="<?= url('project/detail/' . $project['id']) ?>" class="project-card">
            <div class="pcard-header">
                <?= projectStatusBadge($project['status']) ?>
                <span class="pcard-comp"><?= formatRupiah($project['compensation']) ?></span>
            </div>
            <h3 class="pcard-title"><?= h(truncate($project['title'], 60)) ?></h3>
            <p class="pcard-company">
                <?= h($project['company_name']) ?>
                <?php if ($project['is_verified']): ?>
                    <span class="verified-badge" title="Terverifikasi">✓</span>
                <?php endif; ?>
            </p>
            <p class="pcard-desc"><?= h(truncate($project['description'], 100)) ?></p>
            <div class="pcard-meta">
                <span>⏱ <?= formatDuration($project['duration_weeks']) ?></span>
                <span>👥 <?= $project['applicants_count'] ?> pelamar</span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ── Value Props ─────────────────────────────────────────── -->
<section class="section">
    <div class="section-header">
        <h2>Mengapa Memilih <?= APP_NAME ?>?</h2>
    </div>
    <div class="features-grid">
        <?php
        $features = [
            ['icon' => '🔒', 'title' => 'Pembayaran Escrow',        'desc' => 'Dana dikunci platform dan dicairkan otomatis setelah proyek selesai. Kedua pihak terlindungi.'],
            ['icon' => '⭐', 'title' => 'Rating Terverifikasi',      'desc' => 'Sistem rating dua arah yang transparan dan tidak bisa dipalsukan.'],
            ['icon' => '🌐', 'title' => 'Remote 100%',               'desc' => 'Kerjakan proyek dari mana saja. Tidak ada batasan geografis.'],
            ['icon' => '📊', 'title' => 'Portofolio Digital',        'desc' => 'Semua hasil kerja tersimpan rapi dan bisa dibagikan langsung ke HRD.'],
            ['icon' => '⚡', 'title' => 'Durasi Fleksibel',          'desc' => 'Proyek 1–4 minggu yang bisa dikombinasikan dengan kuliah atau pekerjaan.'],
            ['icon' => '🎯', 'title' => 'Proyek Nyata',              'desc' => 'Bukan soal ujian, tapi pekerjaan nyata dari perusahaan yang beroperasi aktif.'],
        ];
        foreach ($features as $feature):
        ?>
        <div class="feature-card">
            <div class="feature-icon"><?= $feature['icon'] ?></div>
            <h3><?= $feature['title'] ?></h3>
            <p><?= $feature['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ── CTA Section ────────────────────────────────────────────  -->
<?php if (!Session::isLoggedIn()): ?>
<section class="cta-section">
    <h2>Siap Memulai Karir Anda?</h2>
    <p>Bergabung dengan ribuan pencari kerja dan perusahaan yang sudah menggunakan <?= APP_NAME ?></p>
    <div class="cta-actions">
        <a href="<?= url('auth/register') ?>?role=seeker" class="btn btn-white btn-lg">
            Saya Pencari Kerja
        </a>
        <a href="<?= url('auth/register') ?>?role=company" class="btn btn-outline-white btn-lg">
            Saya Perusahaan
        </a>
    </div>
</section>
<?php endif; ?>

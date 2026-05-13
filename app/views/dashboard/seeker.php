<!-- Seeker Dashboard -->
<div class="dashboard-layout">

    <!-- ── Sidebar ────────────────────────────────────────────── -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar">
                <?= strtoupper(mb_substr($user['name'], 0, 1)) ?>
            </div>
            <strong><?= h($user['name']) ?></strong>
            <?php if (!empty($profile['headline'])): ?>
                <p class="text-muted text-sm"><?= h(truncate($profile['headline'], 40)) ?></p>
            <?php endif; ?>
            <?php if (!empty($ratings['avg_score']) && $ratings['avg_score'] > 0): ?>
                <div class="sidebar-rating">
                    <?= renderStars($ratings['avg_score']) ?>
                    <span><?= number_format($ratings['avg_score'], 1) ?>/5</span>
                </div>
            <?php endif; ?>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= url('seeker/dashboard') ?>" class="sidenav-item active">📊 Dashboard</a>
            <a href="<?= url('seeker/applications') ?>" class="sidenav-item">📨 Lamaran Saya</a>
            <a href="<?= url('project/index') ?>" class="sidenav-item">🔍 Cari Proyek</a>
            <a href="<?= url('portfolio/view/' . $user['id']) ?>" class="sidenav-item">🏆 Portofolio</a>
            <a href="<?= url('seeker/profile') ?>" class="sidenav-item">⚙️ Profil</a>
            <a href="<?= url('auth/logout') ?>" class="sidenav-item text-danger">🚪 Logout</a>
        </nav>
    </aside>

    <!-- ── Main Content ──────────────────────────────────────── -->
    <div class="dashboard-main">
        <div class="dashboard-header">
            <h1>Halo, <?= h(explode(' ', $user['name'])[0]) ?>!</h1>
            <a href="<?= url('project/index') ?>" class="btn btn-primary">🔍 Cari Proyek</a>
        </div>

        <!-- Profile completeness hint -->
        <?php if (empty($profile['headline']) || empty($profile['skills'])): ?>
        <div class="info-banner info-banner-warn">
            <span class="info-icon">💡</span>
            <div>
                Lengkapi <a href="<?= url('seeker/profile') ?>">profil Anda</a> agar lamaran lebih mudah diterima perusahaan.
            </div>
        </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-card-icon">📨</div>
                <div class="stat-card-val"><?= array_sum($statusCounts) ?></div>
                <div class="stat-card-label">Total Lamaran</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">⚡</div>
                <div class="stat-card-val"><?= ($statusCounts['working'] ?? 0) + ($statusCounts['accepted'] ?? 0) ?></div>
                <div class="stat-card-label">Sedang Berjalan</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">✅</div>
                <div class="stat-card-val"><?= $statusCounts['completed'] ?? 0 ?></div>
                <div class="stat-card-label">Proyek Selesai</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">⭐</div>
                <div class="stat-card-val"><?= !empty($ratings['avg_score']) ? number_format($ratings['avg_score'], 1) : '-' ?></div>
                <div class="stat-card-label">Rata-rata Rating</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">💰</div>
                <div class="stat-card-val"><?= formatRupiah($earnings['total_earned'] ?? 0) ?></div>
                <div class="stat-card-label">Total Penghasilan</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">🔒</div>
                <div class="stat-card-val"><?= formatRupiah($earnings['pending_amount'] ?? 0) ?></div>
                <div class="stat-card-label">Menunggu Pencairan</div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="dashboard-section">
            <div class="section-title-row">
                <h2>Lamaran Terbaru</h2>
                <a href="<?= url('seeker/applications') ?>" class="btn btn-ghost btn-sm">Lihat Semua →</a>
            </div>

            <?php if (empty($applications)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🔍</div>
                    <h3>Belum ada lamaran</h3>
                    <p>Cari proyek yang sesuai dengan skill Anda dan mulai lamar sekarang.</p>
                    <a href="<?= url('project/index') ?>" class="btn btn-primary">Cari Proyek</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Proyek</th>
                                <th>Perusahaan</th>
                                <th>Status Lamaran</th>
                                <th>Kompensasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                            <tr>
                                <td>
                                    <a href="<?= url('project/detail/' . $app['project_id']) ?>" class="table-link">
                                        <?= h(truncate($app['project_title'], 40)) ?>
                                    </a>
                                    <small class="text-muted block"><?= formatDuration($app['duration_weeks']) ?></small>
                                </td>
                                <td>
                                    <?= h($app['company_name']) ?>
                                    <?php if ($app['is_verified']): ?>
                                        <span class="verified-badge">✓</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= applicationStatusBadge($app['status']) ?></td>
                                <td><?= formatRupiah($app['compensation']) ?></td>
                                <td>
                                    <?php if (in_array($app['status'], ['working', 'submitted', 'completed'])): ?>
                                        <a href="<?= url('seeker/work/' . $app['id']) ?>" class="btn btn-primary btn-xs">
                                            <?= $app['status'] === 'working' ? '▶ Kerjakan' : 'Detail' ?>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= url('project/detail/' . $app['project_id']) ?>" class="btn btn-ghost btn-xs">
                                            Lihat
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

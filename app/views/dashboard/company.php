<!-- Company Dashboard -->
<div class="dashboard-layout">

    <!-- ── Sidebar ────────────────────────────────────────────── -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar">
                <?= strtoupper(mb_substr($user['name'], 0, 1)) ?>
            </div>
            <strong><?= h($profile['company_name'] ?? $user['name']) ?></strong>
            <?php if (!empty($profile['is_verified'])): ?>
                <span class="verified-badge">✓ Terverifikasi</span>
            <?php endif; ?>
            <p class="text-muted text-sm"><?= h($profile['industry'] ?? 'Perusahaan') ?></p>
            <?php if (!empty($profile['avg_rating'])): ?>
                <div class="sidebar-rating">
                    <?= renderStars($profile['avg_rating']) ?>
                    <span><?= number_format($profile['avg_rating'], 1) ?>/5</span>
                </div>
            <?php endif; ?>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= url('company/dashboard') ?>" class="sidenav-item active">📊 Dashboard</a>
            <a href="<?= url('company/projects') ?>" class="sidenav-item">📁 Proyek Saya</a>
            <a href="<?= url('project/create') ?>" class="sidenav-item">➕ Buat Proyek</a>
            <a href="<?= url('company/profile') ?>" class="sidenav-item">⚙️ Profil</a>
            <a href="<?= url('auth/logout') ?>" class="sidenav-item text-danger">🚪 Logout</a>
        </nav>
    </aside>

    <!-- ── Main Content ──────────────────────────────────────── -->
    <div class="dashboard-main">
        <div class="dashboard-header">
            <h1>Selamat Datang, <?= h(truncate($profile['company_name'] ?? $user['name'], 30)) ?>!</h1>
            <a href="<?= url('project/create') ?>" class="btn btn-primary">+ Buat Proyek</a>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-card-icon">📁</div>
                <div class="stat-card-val"><?= $stats['total'] ?></div>
                <div class="stat-card-label">Total Proyek</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">🟢</div>
                <div class="stat-card-val"><?= $stats['open'] ?? 0 ?></div>
                <div class="stat-card-label">Proyek Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">⚡</div>
                <div class="stat-card-val"><?= $stats['ongoing'] ?? 0 ?></div>
                <div class="stat-card-label">Sedang Berjalan</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">✅</div>
                <div class="stat-card-val"><?= $stats['completed'] ?? 0 ?></div>
                <div class="stat-card-label">Selesai</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">👥</div>
                <div class="stat-card-val"><?= $stats['total_applicants'] ?></div>
                <div class="stat-card-label">Total Pelamar</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">💰</div>
                <div class="stat-card-val"><?= formatRupiah($spending['total_spent'] ?? 0) ?></div>
                <div class="stat-card-label">Total Pengeluaran</div>
            </div>
        </div>

        <!-- Recent Projects Table -->
        <div class="dashboard-section">
            <div class="section-title-row">
                <h2>Proyek Terbaru</h2>
                <a href="<?= url('company/projects') ?>" class="btn btn-ghost btn-sm">Lihat Semua →</a>
            </div>

            <?php if (empty($projects)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📝</div>
                    <h3>Belum ada proyek</h3>
                    <p>Mulai posting proyek pertama Anda untuk menemukan talenta terbaik.</p>
                    <a href="<?= url('project/create') ?>" class="btn btn-primary">Buat Proyek Sekarang</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Proyek</th>
                                <th>Status</th>
                                <th>Pelamar</th>
                                <th>Kompensasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $p): ?>
                            <tr>
                                <td>
                                    <a href="<?= url('project/detail/' . $p['id']) ?>" class="table-link">
                                        <?= h(truncate($p['title'], 45)) ?>
                                    </a>
                                    <small class="text-muted block"><?= formatDate($p['created_at']) ?></small>
                                </td>
                                <td><?= projectStatusBadge($p['status']) ?></td>
                                <td>
                                    <span class="badge badge-neutral"><?= $p['total_applicants'] ?> pelamar</span>
                                    <?php if ($p['pending_count']): ?>
                                        <span class="badge badge-pending"><?= $p['pending_count'] ?> pending</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= formatRupiah($p['compensation']) ?></td>
                                <td>
                                    <a href="<?= url('company/applicants/' . $p['id']) ?>" class="btn btn-ghost btn-xs">
                                        Pelamar
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Escrow Info -->
        <?php if (!empty($spending['escrowed_amount']) && $spending['escrowed_amount'] > 0): ?>
        <div class="info-banner">
            <span class="info-icon">🔒</span>
            <div>
                <strong><?= formatRupiah($spending['escrowed_amount']) ?></strong> dana sedang dikunci di escrow
                untuk proyek yang sedang berjalan. Dana akan otomatis dicairkan ke kandidat setelah Anda menyelesaikan proyek.
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

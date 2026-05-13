<!-- Seeker: Semua Lamaran -->
<div class="dashboard-layout">
    <aside class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar"><?= strtoupper(mb_substr($user['name'], 0, 1)) ?></div>
            <strong><?= h($user['name']) ?></strong>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('seeker/dashboard') ?>" class="sidenav-item">📊 Dashboard</a>
            <a href="<?= url('seeker/applications') ?>" class="sidenav-item active">📨 Lamaran Saya</a>
            <a href="<?= url('project/index') ?>" class="sidenav-item">🔍 Cari Proyek</a>
            <a href="<?= url('portfolio/view/' . $user['id']) ?>" class="sidenav-item">🏆 Portofolio</a>
            <a href="<?= url('seeker/profile') ?>" class="sidenav-item">⚙️ Profil</a>
            <a href="<?= url('auth/logout') ?>" class="sidenav-item text-danger">🚪 Logout</a>
        </nav>
    </aside>
    <div class="dashboard-main">
        <div class="page-header">
            <h1>Lamaran Saya (<?= count($applications) ?>)</h1>
            <a href="<?= url('project/index') ?>" class="btn btn-primary">+ Cari Proyek</a>
        </div>

        <!-- Status filter tabs -->
        <div class="tab-filter">
            <?php
            $statuses = ['all' => 'Semua', 'pending' => 'Pending', 'accepted' => 'Diterima',
                         'working' => 'Dikerjakan', 'submitted' => 'Dikumpulkan', 'completed' => 'Selesai', 'rejected' => 'Ditolak'];
            foreach ($statuses as $key => $label):
                $isActive = $statusFilter === $key || ($key === 'all' && !$statusFilter);
            ?>
                <a href="<?= url('seeker/applications') . ($key !== 'all' ? '?status=' . $key : '') ?>"
                   class="tab-btn <?= $isActive ? 'active' : '' ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($applications)): ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3>Tidak ada lamaran</h3>
                <p>Belum ada lamaran dengan status ini.</p>
                <a href="<?= url('project/index') ?>" class="btn btn-primary">Cari Proyek</a>
            </div>
        <?php else: ?>
            <div class="dashboard-section">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Proyek</th><th>Perusahaan</th><th>Status</th><th>Kompensasi</th><th>Pembayaran</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td>
                                    <a href="<?= url('project/detail/' . $app['project_id']) ?>" class="table-link">
                                        <?= h(truncate($app['project_title'], 40)) ?>
                                    </a>
                                    <small class="text-muted block"><?= formatDuration($app['duration_weeks']) ?> · <?= formatDate($app['applied_at']) ?></small>
                                </td>
                                <td>
                                    <?= h($app['company_name']) ?>
                                    <?php if ($app['is_verified']): ?><span class="verified-badge">✓</span><?php endif; ?>
                                </td>
                                <td><?= applicationStatusBadge($app['status']) ?></td>
                                <td><?= formatRupiah($app['compensation']) ?></td>
                                <td>
                                    <?php if ($app['payment_status']): ?>
                                        <?= paymentStatusBadge($app['payment_status']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (in_array($app['status'], ['working', 'submitted', 'completed'])): ?>
                                        <a href="<?= url('seeker/work/' . $app['id']) ?>" class="btn btn-primary btn-xs">
                                            <?= $app['status'] === 'working' ? '▶ Kerjakan' : 'Detail' ?>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= url('project/detail/' . $app['project_id']) ?>" class="btn btn-ghost btn-xs">Lihat</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

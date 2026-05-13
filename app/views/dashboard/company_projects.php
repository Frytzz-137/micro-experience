<!-- Company: Daftar Semua Proyek -->
<div class="dashboard-layout">
    <aside class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar"><?= strtoupper(mb_substr($user['name'], 0, 1)) ?></div>
            <strong><?= h($user['name']) ?></strong>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('company/dashboard') ?>" class="sidenav-item">📊 Dashboard</a>
            <a href="<?= url('company/projects') ?>" class="sidenav-item active">📁 Proyek Saya</a>
            <a href="<?= url('project/create') ?>" class="sidenav-item">➕ Buat Proyek</a>
            <a href="<?= url('company/profile') ?>" class="sidenav-item">⚙️ Profil</a>
            <a href="<?= url('auth/logout') ?>" class="sidenav-item text-danger">🚪 Logout</a>
        </nav>
    </aside>
    <div class="dashboard-main">
        <div class="dashboard-header">
            <h1>Proyek Saya (<?= count($projects) ?>)</h1>
            <a href="<?= url('project/create') ?>" class="btn btn-primary">+ Buat Proyek Baru</a>
        </div>
        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <div class="empty-icon">📁</div>
                <h3>Belum ada proyek</h3>
                <p>Mulai posting proyek pertama Anda untuk menemukan talenta terbaik.</p>
                <a href="<?= url('project/create') ?>" class="btn btn-primary">Buat Proyek Sekarang</a>
            </div>
        <?php else: ?>
            <div class="dashboard-section">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Proyek</th><th>Status</th><th>Pelamar</th><th>Kompensasi</th><th>Dibuat</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($projects as $p): ?>
                            <tr>
                                <td>
                                    <a href="<?= url('project/detail/' . $p['id']) ?>" class="table-link">
                                        <?= h(truncate($p['title'], 50)) ?>
                                    </a>
                                </td>
                                <td><?= projectStatusBadge($p['status']) ?></td>
                                <td>
                                    <a href="<?= url('company/applicants/' . $p['id']) ?>" class="badge badge-neutral">
                                        <?= $p['total_applicants'] ?> pelamar
                                    </a>
                                    <?php if ($p['pending_count']): ?>
                                        <span class="badge badge-pending"><?= $p['pending_count'] ?> pending</span>
                                    <?php endif; ?>
                                    <?php if ($p['working_count']): ?>
                                        <span class="badge badge-ongoing"><?= $p['working_count'] ?> dikerjakan</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= formatRupiah($p['compensation']) ?></td>
                                <td><small class="text-muted"><?= formatDate($p['created_at']) ?></small></td>
                                <td>
                                    <div style="display:flex;gap:.4rem;flex-wrap:wrap;">
                                        <a href="<?= url('company/applicants/' . $p['id']) ?>" class="btn btn-ghost btn-xs">Pelamar</a>
                                        <?php if ($p['status'] === 'open'): ?>
                                            <a href="<?= url('project/edit/' . $p['id']) ?>" class="btn btn-ghost btn-xs">Edit</a>
                                            <form method="POST" action="<?= url('project/delete/' . $p['id']) ?>" style="display:inline" onsubmit="return confirm('Hapus proyek ini?')">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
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

<div class="detail-layout">
    <!-- ── Main Content ──────────────────────────────────────── -->
    <div class="detail-main">

        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="<?= url('project/index') ?>">Marketplace</a>
            <span>›</span>
            <span><?= h(truncate($project['title'], 40)) ?></span>
        </nav>

        <!-- Project Header -->
        <div class="detail-header">
            <div class="detail-badges">
                <?= projectStatusBadge($project['status']) ?>
                <?php if ($project['category']): ?>
                    <span class="badge badge-info"><?= h($project['category']) ?></span>
                <?php endif; ?>
            </div>
            <h1><?= h($project['title']) ?></h1>
            <div class="detail-meta">
                <span>📅 Diposting <?= formatDate($project['created_at']) ?></span>
                <span>⏱ Durasi: <?= formatDuration($project['duration_weeks']) ?></span>
                <span>👥 <?= $project['applicants_count'] ?>/<?= $project['max_applicants'] ?> pelamar</span>
                <?php if ($project['deadline']): ?>
                    <span>🔴 Deadline: <?= formatDate($project['deadline']) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Description -->
        <div class="detail-section">
            <h2>Deskripsi Proyek</h2>
            <div class="prose"><?= nl2br(h($project['description'])) ?></div>
        </div>

        <?php if ($project['requirements']): ?>
        <div class="detail-section">
            <h2>Persyaratan Kandidat</h2>
            <div class="prose"><?= nl2br(h($project['requirements'])) ?></div>
        </div>
        <?php endif; ?>

        <?php if ($project['deliverables']): ?>
        <div class="detail-section">
            <h2>Output yang Diharapkan</h2>
            <div class="prose"><?= nl2br(h($project['deliverables'])) ?></div>
        </div>
        <?php endif; ?>

        <?php
        $skills = json_decode($project['skills_required'] ?? '[]', true) ?? [];
        if (!empty($skills)):
        ?>
        <div class="detail-section">
            <h2>Skill yang Dibutuhkan</h2>
            <div class="skills-list">
                <?php foreach ($skills as $skill): ?>
                    <span class="skill-tag skill-tag-lg"><?= h($skill) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Apply Form (untuk seeker) -->
        <?php if ($user && $user['role'] === 'seeker' && $project['status'] === 'open'): ?>
        <div class="apply-section" id="apply">
            <h2>Lamar Proyek Ini</h2>

            <?php if ($hasApplied): ?>
                <div class="alert alert-info">
                    ✓ Anda sudah melamar proyek ini. Cek status di <a href="<?= url('seeker/applications') ?>">Lamaran Saya</a>.
                </div>
            <?php else: ?>
                <form method="POST" action="<?= url('project/apply/' . $project['id']) ?>">
                    <?= csrfField() ?>
                    <div class="form-group">
                        <label for="cover_letter">Surat Lamaran *</label>
                        <textarea
                            id="cover_letter"
                            name="cover_letter"
                            class="form-control"
                            rows="6"
                            placeholder="Ceritakan mengapa Anda cocok untuk proyek ini. Sebutkan pengalaman relevan, skill yang dimiliki, dan apa yang bisa Anda kontribusikan. (minimal 50 karakter)"
                            required
                            minlength="50"
                        ><?= h($_POST['cover_letter'] ?? '') ?></textarea>
                        <small class="form-hint">Tips: Surat lamaran yang spesifik dan relevan lebih menarik perhatian perusahaan.</small>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        📨 Kirim Lamaran
                    </button>
                </form>
            <?php endif; ?>
        </div>
        <?php elseif (!$user): ?>
        <div class="apply-section">
            <div class="alert alert-info">
                <a href="<?= url('auth/login') ?>">Login</a> atau
                <a href="<?= url('auth/register') ?>">Daftar</a>
                untuk melamar proyek ini.
            </div>
        </div>
        <?php endif; ?>

    </div><!-- /detail-main -->

    <!-- ── Sidebar ────────────────────────────────────────────── -->
    <aside class="detail-sidebar">

        <!-- Kompensasi -->
        <div class="sidebar-card highlight-card">
            <div class="compensation-display">
                <div class="comp-label">Kompensasi</div>
                <div class="comp-amount"><?= formatRupiah($project['compensation']) ?></div>
                <div class="comp-note">via Escrow · Aman & Terjamin</div>
            </div>
            <?php if ($user && $user['role'] === 'seeker' && $project['status'] === 'open' && !$hasApplied): ?>
                <a href="#apply" class="btn btn-primary btn-block">Lamar Sekarang</a>
            <?php elseif (!$user): ?>
                <a href="<?= url('auth/register') ?>" class="btn btn-primary btn-block">Daftar & Lamar</a>
            <?php endif; ?>
        </div>

        <!-- Info Perusahaan -->
        <div class="sidebar-card">
            <h3>Tentang Perusahaan</h3>
            <div class="company-brief">
                <div class="company-avatar">
                    <?= strtoupper(mb_substr($project['company_name'], 0, 1)) ?>
                </div>
                <div>
                    <strong><?= h($project['company_official_name'] ?? $project['company_name']) ?></strong>
                    <?php if ($project['is_verified']): ?>
                        <span class="verified-badge">✓ Terverifikasi</span>
                    <?php endif; ?>
                    <?php if ($project['industry']): ?>
                        <p class="text-muted"><?= h($project['industry']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($project['company_rating'] > 0): ?>
            <div class="sidebar-stat">
                <span>⭐ <?= number_format($project['company_rating'], 1) ?>/5.0</span>
                <span class="text-muted">Rating Perusahaan</span>
            </div>
            <?php endif; ?>

            <?php if ($project['company_total_projects'] > 0): ?>
            <div class="sidebar-stat">
                <span>🏆 <?= $project['company_total_projects'] ?></span>
                <span class="text-muted">Proyek Selesai</span>
            </div>
            <?php endif; ?>

            <?php if ($project['company_location']): ?>
            <div class="sidebar-stat">
                <span>📍 <?= h($project['company_location']) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Company Actions (untuk pemilik proyek) -->
        <?php if ($user && $user['role'] === 'company' && $project['company_user_id'] == $user['id']): ?>
        <div class="sidebar-card">
            <h3>Kelola Proyek</h3>
            <a href="<?= url('company/applicants/' . $project['id']) ?>" class="btn btn-outline btn-block">
                👥 Lihat Pelamar (<?= $project['applicants_count'] ?>)
            </a>
            <?php if ($project['status'] === 'open'): ?>
                <a href="<?= url('project/edit/' . $project['id']) ?>" class="btn btn-ghost btn-block">✏️ Edit Proyek</a>
                <form method="POST" action="<?= url('project/delete/' . $project['id']) ?>" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-danger btn-block">🗑 Hapus Proyek</button>
                </form>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </aside>
</div>

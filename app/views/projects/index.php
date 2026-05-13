<!-- ── Page Header ───────────────────────────────────────────── -->
<div class="page-header">
    <h1>Marketplace Proyek</h1>
    <p>Temukan micro-project dari perusahaan terverifikasi di seluruh Indonesia</p>
</div>

<!-- ── Search & Filter Bar ────────────────────────────────── -->
<form method="GET" action="<?= url('project/index') ?>" class="filter-bar">
    <div class="search-group">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari proyek, skill, atau perusahaan..."
            value="<?= h($filters['search']) ?>"
        >
        <button type="submit" class="btn btn-primary">🔍 Cari</button>
    </div>

    <div class="filter-group">
        <select name="category" class="form-control form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= h($cat) ?>" <?= $filters['category'] === $cat ? 'selected' : '' ?>>
                    <?= h($cat) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="duration" class="form-control form-select" onchange="this.form.submit()">
            <option value="">Semua Durasi</option>
            <?php for ($w = 1; $w <= 4; $w++): ?>
                <option value="<?= $w ?>" <?= $filters['duration'] == $w ? 'selected' : '' ?>>
                    <?= formatDuration($w) ?>
                </option>
            <?php endfor; ?>
        </select>

        <?php if ($filters['search'] || $filters['category'] || $filters['duration']): ?>
            <a href="<?= url('project/index') ?>" class="btn btn-ghost">✕ Reset</a>
        <?php endif; ?>
    </div>
</form>

<!-- ── Results ─────────────────────────────────────────────── -->
<div class="results-meta">
    <span><?= count($projects) ?> proyek ditemukan</span>
</div>

<?php if (empty($projects)): ?>
    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>Belum ada proyek tersedia</h3>
        <p>Coba ubah filter pencarian atau kembali lagi nanti.</p>
        <?php if ($user && $user['role'] === 'company'): ?>
            <a href="<?= url('project/create') ?>" class="btn btn-primary">Buat Proyek Pertama</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="projects-grid">
        <?php foreach ($projects as $project): ?>
        <a href="<?= url('project/detail/' . $project['id']) ?>" class="project-card">
            <div class="pcard-header">
                <?= projectStatusBadge($project['status']) ?>
                <span class="pcard-comp"><?= formatRupiah($project['compensation']) ?></span>
            </div>

            <h3 class="pcard-title"><?= h(truncate($project['title'], 65)) ?></h3>

            <p class="pcard-company">
                <?= h($project['company_name']) ?>
                <?php if ($project['is_verified']): ?>
                    <span class="verified-badge" title="Perusahaan Terverifikasi">✓</span>
                <?php endif; ?>
                <?php if ($project['industry']): ?>
                    <span class="company-industry">· <?= h($project['industry']) ?></span>
                <?php endif; ?>
            </p>

            <p class="pcard-desc"><?= h(truncate($project['description'], 110)) ?></p>

            <?php
            $skills = json_decode($project['skills_required'] ?? '[]', true) ?? [];
            if (!empty($skills)):
            ?>
            <div class="pcard-skills">
                <?php foreach (array_slice($skills, 0, 4) as $skill): ?>
                    <span class="skill-tag"><?= h($skill) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="pcard-meta">
                <span>⏱ <?= formatDuration($project['duration_weeks']) ?></span>
                <span>👥 <?= $project['applicants_count'] ?>/<?= $project['max_applicants'] ?> pelamar</span>
                <?php if ($project['company_rating'] > 0): ?>
                    <span>⭐ <?= number_format($project['company_rating'], 1) ?></span>
                <?php endif; ?>
            </div>

            <?php if ($project['deadline']): ?>
            <div class="pcard-deadline">
                📅 Deadline: <?= formatDate($project['deadline']) ?>
            </div>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Pagination sederhana -->
    <?php if (count($projects) >= ITEMS_PER_PAGE): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>&<?= http_build_query(array_filter($filters)) ?>" class="btn btn-ghost">
                ← Sebelumnya
            </a>
        <?php endif; ?>
        <span class="page-info">Hal <?= $page ?></span>
        <a href="?page=<?= $page + 1 ?>&<?= http_build_query(array_filter($filters)) ?>" class="btn btn-ghost">
            Berikutnya →
        </a>
    </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Daftar Pelamar -->
<div class="page-header">
    <div>
        <a href="<?= url('company/projects') ?>" class="btn btn-ghost btn-sm">← Kembali</a>
        <h1>Pelamar Proyek</h1>
        <p class="text-muted"><?= h($project['title']) ?></p>
    </div>
    <div class="header-stats">
        <?= projectStatusBadge($project['status']) ?>
        <span class="badge badge-neutral"><?= count($applicants) ?> pelamar</span>
    </div>
</div>

<?php if (empty($applicants)): ?>
    <div class="empty-state">
        <div class="empty-icon">👥</div>
        <h3>Belum ada pelamar</h3>
        <p>Proyek Anda belum mendapat lamaran. Bagikan link proyek untuk menarik lebih banyak pelamar.</p>
        <div class="share-url">
            <input type="text" class="form-control" value="<?= url('project/detail/' . $project['id']) ?>" readonly onclick="this.select()">
            <button class="btn btn-ghost" onclick="copyUrl(this, '<?= url('project/detail/' . $project['id']) ?>')">
                Salin Link
            </button>
        </div>
    </div>
<?php else: ?>

    <!-- Filter by status -->
    <div class="tab-filter">
        <button class="tab-btn active" onclick="filterApplicants('all', this)">
            Semua (<?= count($applicants) ?>)
        </button>
        <button class="tab-btn" onclick="filterApplicants('pending', this)">
            Pending (<?= count(array_filter($applicants, fn($a) => $a['status'] === 'pending')) ?>)
        </button>
        <button class="tab-btn" onclick="filterApplicants('working', this)">
            Sedang Dikerjakan (<?= count(array_filter($applicants, fn($a) => $a['status'] === 'working')) ?>)
        </button>
        <button class="tab-btn" onclick="filterApplicants('submitted', this)">
            Hasil Dikumpulkan (<?= count(array_filter($applicants, fn($a) => $a['status'] === 'submitted')) ?>)
        </button>
    </div>

    <div class="applicants-list" id="applicantsList">
        <?php foreach ($applicants as $applicant): ?>
        <div class="applicant-card" data-status="<?= h($applicant['status']) ?>">
            <div class="applicant-header">
                <div class="applicant-avatar">
                    <?= strtoupper(mb_substr($applicant['seeker_name'], 0, 1)) ?>
                </div>
                <div class="applicant-info">
                    <strong><?= h($applicant['seeker_name']) ?></strong>
                    <?php if ($applicant['headline']): ?>
                        <p class="text-muted"><?= h($applicant['headline']) ?></p>
                    <?php endif; ?>
                    <div class="applicant-meta">
                        <?php if ($applicant['seeker_rating'] > 0): ?>
                            <span>⭐ <?= number_format($applicant['seeker_rating'], 1) ?>/5</span>
                        <?php endif; ?>
                        <?php if ($applicant['total_projects'] > 0): ?>
                            <span>🏆 <?= $applicant['total_projects'] ?> proyek selesai</span>
                        <?php endif; ?>
                        <span>📅 <?= formatDate($applicant['applied_at']) ?></span>
                    </div>
                </div>
                <div class="applicant-status">
                    <?= applicationStatusBadge($applicant['status']) ?>
                </div>
            </div>

            <?php
            $skills = json_decode($applicant['skills'] ?? '[]', true) ?? [];
            if (!empty($skills)):
            ?>
            <div class="applicant-skills">
                <?php foreach (array_slice($skills, 0, 5) as $skill): ?>
                    <span class="skill-tag"><?= h($skill) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="applicant-letter">
                <strong>Surat Lamaran:</strong>
                <p><?= nl2br(h(truncate($applicant['cover_letter'], 300))) ?></p>
                <?php if (strlen($applicant['cover_letter']) > 300): ?>
                    <a href="#" onclick="toggleFull(this, event)" data-full="<?= h($applicant['cover_letter']) ?>">Baca selengkapnya</a>
                <?php endif; ?>
            </div>

            <!-- Actions -->
            <div class="applicant-actions">
                <?php if ($applicant['status'] === 'pending'): ?>
                    <form method="POST" action="<?= url('company/accept/' . $applicant['id']) ?>" style="display:inline">
                        <?= csrfField() ?>
                        <button type="submit" class="btn btn-primary"
                                onclick="return confirm('Terima kandidat ini? Dana akan dikunci di escrow.')">
                            ✓ Terima Kandidat
                        </button>
                    </form>
                    <form method="POST" action="<?= url('company/reject/' . $applicant['id']) ?>" style="display:inline">
                        <?= csrfField() ?>
                        <button type="submit" class="btn btn-ghost"
                                onclick="return confirm('Tolak lamaran ini?')">
                            ✕ Tolak
                        </button>
                    </form>

                <?php elseif (in_array($applicant['status'], ['working', 'submitted', 'completed'])): ?>
                    <a href="<?= url('company/submission/' . $applicant['id']) ?>" class="btn btn-primary">
                        📋 Lihat Pengerjaan
                    </a>
                    <a href="<?= url('portfolio/view/' . $applicant['seeker_user_id']) ?>"
                       class="btn btn-ghost" target="_blank">
                        🏆 Portofolio
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
function filterApplicants(status, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.applicant-card').forEach(card => {
        const show = status === 'all' || card.dataset.status === status;
        card.style.display = show ? '' : 'none';
    });
}
function toggleFull(link, e) {
    e.preventDefault();
    const p = link.previousElementSibling;
    const full = link.dataset.full;
    if (link.textContent === 'Baca selengkapnya') {
        p.innerHTML = full.replace(/\n/g,'<br>');
        link.textContent = 'Sembunyikan';
    } else {
        p.textContent = full.substring(0, 300) + '...';
        link.textContent = 'Baca selengkapnya';
    }
}
function copyUrl(btn, url) {
    navigator.clipboard.writeText(url).then(() => {
        btn.textContent = '✓ Disalin!';
        setTimeout(() => btn.textContent = 'Salin Link', 2000);
    });
}
</script>

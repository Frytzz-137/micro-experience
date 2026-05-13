<!-- Portofolio Digital Publik -->
<div class="portfolio-layout">

    <!-- ── Profile Header ─────────────────────────────────── -->
    <div class="portfolio-header">
        <div class="portfolio-avatar">
            <?= strtoupper(mb_substr($profile['name'], 0, 1)) ?>
        </div>
        <div class="portfolio-identity">
            <h1><?= h($profile['name']) ?></h1>
            <?php if (!empty($profile['headline'])): ?>
                <p class="portfolio-headline"><?= h($profile['headline']) ?></p>
            <?php endif; ?>
            <div class="portfolio-meta">
                <?php if (!empty($profile['location'])): ?>
                    <span>📍 <?= h($profile['location']) ?></span>
                <?php endif; ?>
                <?php if (!empty($profile['education'])): ?>
                    <span>🎓 <?= h($profile['education']) ?></span>
                <?php endif; ?>
            </div>
            <div class="portfolio-links">
                <?php if (!empty($profile['linkedin_url'])): ?>
                    <a href="<?= h($profile['linkedin_url']) ?>" target="_blank" class="btn btn-ghost btn-sm">
                        LinkedIn ↗
                    </a>
                <?php endif; ?>
                <?php if (!empty($profile['github_url'])): ?>
                    <a href="<?= h($profile['github_url']) ?>" target="_blank" class="btn btn-ghost btn-sm">
                        GitHub ↗
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="portfolio-score">
            <?php if (!empty($ratingSummary['avg_score']) && $ratingSummary['avg_score'] > 0): ?>
                <div class="big-rating">
                    <div class="big-score"><?= number_format($ratingSummary['avg_score'], 1) ?></div>
                    <div class="big-stars"><?= renderStars($ratingSummary['avg_score']) ?></div>
                    <div class="big-label"><?= $ratingSummary['total_reviews'] ?> ulasan</div>
                </div>
            <?php endif; ?>
            <div class="portfolio-counts">
                <div class="count-item">
                    <strong><?= count($portfolioItems) ?></strong>
                    <span>Proyek Selesai</span>
                </div>
                <?php if (!empty($ratingSummary['avg_quality'])): ?>
                <div class="count-item">
                    <strong><?= number_format($ratingSummary['avg_quality'], 1) ?></strong>
                    <span>Kualitas</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ── Bio & Skills ───────────────────────────────────── -->
    <div class="portfolio-body">
        <?php if (!empty($profile['bio'])): ?>
        <div class="portfolio-section">
            <h2>Tentang Saya</h2>
            <p class="prose"><?= nl2br(h($profile['bio'])) ?></p>
        </div>
        <?php endif; ?>

        <?php
        $skills = json_decode($profile['skills'] ?? '[]', true) ?? [];
        if (!empty($skills)):
        ?>
        <div class="portfolio-section">
            <h2>Skill</h2>
            <div class="skills-list">
                <?php foreach ($skills as $skill): ?>
                    <span class="skill-tag skill-tag-lg"><?= h($skill) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ── Rating Summary ─────────────────────────────── -->
        <?php if (!empty($ratingSummary) && $ratingSummary['total_reviews'] > 0): ?>
        <div class="portfolio-section">
            <h2>Statistik Rating</h2>
            <div class="rating-breakdown">
                <?php
                $ratingItems = [
                    'avg_score'         => 'Keseluruhan',
                    'avg_quality'       => 'Kualitas Kerja',
                    'avg_communication' => 'Komunikasi',
                    'avg_timeliness'    => 'Ketepatan Waktu',
                ];
                foreach ($ratingItems as $key => $label):
                    if (empty($ratingSummary[$key])) continue;
                    $val = (float) $ratingSummary[$key];
                    $pct = ($val / 5) * 100;
                ?>
                <div class="rating-row">
                    <span class="rating-row-label"><?= $label ?></span>
                    <div class="rating-bar">
                        <div class="rating-fill" style="width:<?= $pct ?>%"></div>
                    </div>
                    <span class="rating-row-val"><?= number_format($val, 1) ?>/5</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ── Project History ────────────────────────────── -->
        <div class="portfolio-section">
            <h2>Riwayat Proyek (<?= count($portfolioItems) ?>)</h2>

            <?php if (empty($portfolioItems)): ?>
                <div class="empty-state">
                    <p>Belum ada proyek yang selesai ditampilkan di portofolio.</p>
                </div>
            <?php else: ?>
                <div class="portfolio-projects">
                    <?php foreach ($portfolioItems as $item): ?>
                    <div class="portfolio-project-card">
                        <div class="pp-header">
                            <div>
                                <h3><?= h($item['project_title']) ?></h3>
                                <p class="text-muted">
                                    <?= h($item['company_name']) ?>
                                    <?php if ($item['industry']): ?>
                                        · <?= h($item['industry']) ?>
                                    <?php endif; ?>
                                    · <?= formatDuration($item['duration_weeks']) ?>
                                </p>
                            </div>
                            <?php if ($item['company_rating']): ?>
                            <div class="pp-rating">
                                <div class="pp-stars"><?= renderStars($item['company_rating']) ?></div>
                                <div class="pp-score"><?= number_format($item['company_rating'], 1) ?>/5</div>
                            </div>
                            <?php endif; ?>
                        </div>

                        <p class="pp-desc"><?= h(truncate($item['project_description'], 150)) ?></p>

                        <?php if ($item['company_review']): ?>
                        <blockquote class="pp-review">
                            "<?= h($item['company_review']) ?>"
                            <cite>— <?= h($item['company_name']) ?></cite>
                        </blockquote>
                        <?php endif; ?>

                        <div class="pp-footer">
                            <?php if ($item['category']): ?>
                                <span class="badge badge-info"><?= h($item['category']) ?></span>
                            <?php endif; ?>
                            <span class="pp-comp"><?= formatRupiah($item['compensation']) ?></span>
                            <?php if ($item['submission_url']): ?>
                                <a href="<?= h($item['submission_url']) ?>" target="_blank"
                                   class="btn btn-ghost btn-xs" rel="noopener">
                                    Lihat Hasil ↗
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div><!-- /portfolio-body -->
</div>

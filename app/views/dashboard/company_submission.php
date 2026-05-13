<!-- Review Hasil Kerja Kandidat -->
<div class="submission-layout">

    <nav class="breadcrumb">
        <a href="<?= url('company/projects') ?>">Proyek</a>
        <span>›</span>
        <a href="<?= url('company/applicants/' . $application['project_id']) ?>">Pelamar</a>
        <span>›</span>
        <span>Review Hasil</span>
    </nav>

    <div class="page-header">
        <div>
            <h1>Review Hasil Kerja</h1>
            <p class="text-muted"><?= h($application['seeker_name']) ?> · <?= h($application['project_title']) ?></p>
        </div>
        <?= applicationStatusBadge($application['status']) ?>
    </div>

    <div class="submission-grid">

        <!-- ── Hasil Kerja ─────────────────────────────────── -->
        <div class="submission-main">

            <?php if ($submission): ?>
            <div class="work-card">
                <h3>📦 Hasil Kerja yang Dikumpulkan</h3>

                <?php if ($submission['submission_url']): ?>
                <div class="submission-item">
                    <span class="submission-label">🔗 Link:</span>
                    <a href="<?= h($submission['submission_url']) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                        Buka Link Hasil Kerja ↗
                    </a>
                </div>
                <?php endif; ?>

                <?php if ($submission['file_path']): ?>
                <div class="submission-item">
                    <span class="submission-label">📄 File:</span>
                    <a href="<?= url('public/uploads/' . $submission['file_path']) ?>" target="_blank" class="btn btn-outline btn-sm">
                        Download File ↓
                    </a>
                </div>
                <?php endif; ?>

                <?php if ($submission['notes']): ?>
                <div class="submission-item">
                    <span class="submission-label">📝 Catatan Kandidat:</span>
                    <div class="prose"><?= nl2br(h($submission['notes'])) ?></div>
                </div>
                <?php endif; ?>

                <div class="submission-item">
                    <span class="submission-label">⏰ Dikumpulkan:</span>
                    <span><?= formatDate($submission['submitted_at'], 'd M Y H:i') ?></span>
                </div>
            </div>

            <!-- Action: Selesaikan atau revisi -->
            <?php if ($application['status'] === 'submitted'): ?>
            <div class="work-card">
                <h3>📋 Keputusan Review</h3>
                <p class="text-muted">Setelah menekan "Selesaikan Proyek", dana escrow akan dicairkan ke kandidat dan status proyek akan berubah menjadi <strong>Selesai</strong>.</p>

                <form method="POST" action="<?= url('company/complete/' . $application['id']) ?>">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-primary btn-lg"
                            onclick="return confirm('Yakin ingin menyelesaikan proyek? Dana akan dicairkan ke kandidat.')">
                        ✅ Selesaikan Proyek & Cairkan Dana
                    </button>
                </form>
            </div>
            <?php endif; ?>

            <!-- Rating Form -->
            <?php if (in_array($application['status'], ['submitted', 'completed'])): ?>
            <div class="work-card">
                <h3>⭐ Beri Rating untuk Kandidat</h3>
                <?php if ($hasRated): ?>
                    <div class="alert alert-success">✓ Anda sudah memberikan rating untuk kandidat ini.</div>
                <?php else: ?>
                    <form method="POST" action="<?= url('rating/give') ?>">
                        <?= csrfField() ?>
                        <input type="hidden" name="application_id" value="<?= $application['id'] ?>">

                        <div class="form-group">
                            <label>Rating Keseluruhan *</label>
                            <div class="star-picker">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <input type="radio" name="score" id="cstar<?= $i ?>" value="<?= $i ?>" required>
                                    <label for="cstar<?= $i ?>" title="<?= $i ?> bintang">★</label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Kualitas Kerja</label>
                                <select name="quality" class="form-control form-select">
                                    <option value="">-</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> ★</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Komunikasi</label>
                                <select name="communication" class="form-control form-select">
                                    <option value="">-</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> ★</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Ketepatan Waktu</label>
                                <select name="timeliness" class="form-control form-select">
                                    <option value="">-</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> ★</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Ulasan</label>
                            <textarea name="review" class="form-control" rows="3"
                                placeholder="Ceritakan pengalaman bekerja dengan kandidat ini..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">⭐ Kirim Rating</button>
                    </form>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">⏳</div>
                <h3>Menunggu Hasil Kerja</h3>
                <p>Kandidat belum mengumpulkan hasil kerja.</p>
            </div>
            <?php endif; ?>

        </div>

        <!-- ── Sidebar ─────────────────────────────────────── -->
        <aside class="submission-sidebar">
            <div class="sidebar-card">
                <h3>👤 Profil Kandidat</h3>
                <div class="candidate-brief">
                    <strong><?= h($application['seeker_name']) ?></strong>
                    <p><?= h($application['seeker_headline'] ?? '') ?></p>
                </div>
                <a href="<?= url('portfolio/view/' . $application['seeker_user_id']) ?>"
                   class="btn btn-outline btn-block" target="_blank">
                    🏆 Lihat Portofolio
                </a>
            </div>

            <div class="sidebar-card">
                <h3>💰 Status Escrow</h3>
                <?php if ($payment): ?>
                    <div class="payment-info">
                        <div class="payment-row">
                            <span>Total</span>
                            <strong><?= formatRupiah($payment['amount']) ?></strong>
                        </div>
                        <div class="payment-row">
                            <span>Status</span>
                            <?= paymentStatusBadge($payment['status']) ?>
                        </div>
                        <div class="payment-row text-muted text-sm">
                            <span>Ref:</span>
                            <code><?= h($payment['transaction_ref']) ?></code>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</div>

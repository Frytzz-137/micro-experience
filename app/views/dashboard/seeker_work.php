<!-- Halaman Pengerjaan Proyek -->
<div class="work-layout">

    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="<?= url('seeker/dashboard') ?>">Dashboard</a>
        <span>›</span>
        <a href="<?= url('seeker/applications') ?>">Lamaran Saya</a>
        <span>›</span>
        <span><?= h(truncate($application['project_title'], 30)) ?></span>
    </nav>

    <!-- Project Brief -->
    <div class="work-header">
        <div>
            <h1><?= h($application['project_title']) ?></h1>
            <p class="text-muted">
                <?= h($application['company_official_name'] ?? $application['company_name']) ?>
                · <?= formatDuration($application['duration_weeks']) ?>
                · <?= formatRupiah($application['compensation']) ?>
            </p>
        </div>
        <div class="work-status">
            <?= applicationStatusBadge($application['status']) ?>
        </div>
    </div>

    <div class="work-grid">

        <!-- ── Kiri: Detail Proyek ─────────────────────────── -->
        <div class="work-main">

            <!-- Deliverables -->
            <?php if ($application['deliverables']): ?>
            <div class="work-card">
                <h3>📋 Output yang Harus Dikumpulkan</h3>
                <div class="prose"><?= nl2br(h($application['deliverables'])) ?></div>
            </div>
            <?php endif; ?>

            <!-- Submission Form -->
            <?php if ($application['status'] === 'working'): ?>
            <div class="work-card">
                <h3>📤 Kumpulkan Hasil Kerja</h3>
                <form method="POST" action="<?= url('seeker/submit/' . $application['id']) ?>" enctype="multipart/form-data">
                    <?= csrfField() ?>

                    <div class="form-group">
                        <label for="submission_url">Link Hasil Kerja (GitHub, Google Drive, Figma, dll)</label>
                        <input
                            type="url"
                            id="submission_url"
                            name="submission_url"
                            class="form-control"
                            placeholder="https://github.com/username/project"
                            value="<?= h($_POST['submission_url'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-divider"><span>atau</span></div>

                    <div class="form-group">
                        <label for="work_file">Upload File</label>
                        <div class="file-upload-zone" id="fileZone">
                            <input
                                type="file"
                                id="work_file"
                                name="work_file"
                                class="file-input"
                                accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png"
                                onchange="updateFileLabel(this)"
                            >
                            <label for="work_file" class="file-upload-label">
                                <span class="file-icon">📁</span>
                                <span id="fileLabel">Klik atau drag file ke sini</span>
                                <small>PDF, DOC, ZIP, JPG, PNG · Maks. 10MB</small>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Pengiriman</label>
                        <textarea
                            id="notes"
                            name="notes"
                            class="form-control"
                            rows="4"
                            placeholder="Jelaskan apa yang sudah Anda kerjakan, pendekatan yang digunakan, dan catatan penting lainnya untuk reviewer..."
                        ><?= h($_POST['notes'] ?? '') ?></textarea>
                    </div>

                    <div class="alert alert-info">
                        <strong>⚠️ Perhatian:</strong> Pastikan semua file sudah lengkap sebelum submit.
                        Setelah submit, status akan berubah dan menunggu review perusahaan.
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg"
                            onclick="return confirm('Yakin ingin mengumpulkan hasil kerja sekarang?')">
                        📤 Kumpulkan Hasil Kerja
                    </button>
                </form>
            </div>

            <?php elseif ($submission): ?>
            <!-- Hasil yang sudah dikumpulkan -->
            <div class="work-card">
                <h3>✅ Hasil Kerja Dikumpulkan</h3>
                <div class="submission-detail">
                    <?php if ($submission['submission_url']): ?>
                        <div class="submission-item">
                            <span class="submission-label">🔗 Link:</span>
                            <a href="<?= h($submission['submission_url']) ?>" target="_blank" rel="noopener">
                                <?= h(truncate($submission['submission_url'], 60)) ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if ($submission['file_path']): ?>
                        <div class="submission-item">
                            <span class="submission-label">📄 File:</span>
                            <a href="<?= url('public/uploads/' . $submission['file_path']) ?>" target="_blank">
                                Download File
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if ($submission['notes']): ?>
                        <div class="submission-item">
                            <span class="submission-label">📝 Catatan:</span>
                            <p><?= nl2br(h($submission['notes'])) ?></p>
                        </div>
                    <?php endif; ?>
                    <div class="submission-item">
                        <span class="submission-label">⏰ Dikumpulkan:</span>
                        <span><?= formatDate($submission['submitted_at'], 'd M Y H:i') ?></span>
                    </div>
                </div>

                <?php if ($application['status'] === 'submitted'): ?>
                    <div class="alert alert-info">⏳ Menunggu review dari perusahaan...</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Rating Form (jika sudah completed) -->
            <?php if ($application['status'] === 'completed'): ?>
            <div class="work-card">
                <h3>⭐ Beri Rating untuk Perusahaan</h3>
                <?php
                $ratingModel = new Rating();
                $hasRated    = $ratingModel->hasRated($application['id'], $user['id'], 'seeker_to_company');
                ?>

                <?php if ($hasRated): ?>
                    <div class="alert alert-success">✓ Anda sudah memberikan rating. Terima kasih!</div>
                <?php else: ?>
                    <form method="POST" action="<?= url('rating/give') ?>">
                        <?= csrfField() ?>
                        <input type="hidden" name="application_id" value="<?= $application['id'] ?>">

                        <div class="form-group">
                            <label>Rating Keseluruhan *</label>
                            <div class="star-picker" id="starPicker">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <input type="radio" name="score" id="star<?= $i ?>" value="<?= $i ?>" required>
                                    <label for="star<?= $i ?>" title="<?= $i ?> bintang">★</label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="comp_review">Ulasan</label>
                            <textarea id="comp_review" name="review" class="form-control" rows="3"
                                placeholder="Bagaimana pengalaman Anda bekerja dengan perusahaan ini?"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">⭐ Kirim Rating</button>
                    </form>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        </div>

        <!-- ── Kanan: Payment Info ───────────────────────── -->
        <aside class="work-sidebar">
            <div class="sidebar-card">
                <h3>💰 Status Pembayaran</h3>
                <?php if ($payment): ?>
                    <div class="payment-info">
                        <div class="payment-row">
                            <span>Kompensasi</span>
                            <strong><?= formatRupiah($payment['amount']) ?></strong>
                        </div>
                        <div class="payment-row text-muted">
                            <span>Platform fee (<?= PLATFORM_FEE_PERCENT ?>%)</span>
                            <span>- <?= formatRupiah($payment['platform_fee']) ?></span>
                        </div>
                        <div class="payment-row payment-net">
                            <span>Yang Anda Terima</span>
                            <strong class="text-accent"><?= formatRupiah($payment['net_amount']) ?></strong>
                        </div>
                        <div class="payment-status">
                            <?= paymentStatusBadge($payment['status']) ?>
                        </div>
                        <?php if ($payment['released_at']): ?>
                            <p class="text-muted text-sm">
                                Dicairkan: <?= formatDate($payment['released_at']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Pembayaran belum dibuat.</p>
                <?php endif; ?>
            </div>

            <div class="sidebar-card">
                <h3>📊 Info Proyek</h3>
                <div class="info-list">
                    <div class="info-row">
                        <span>Status</span>
                        <?= applicationStatusBadge($application['status']) ?>
                    </div>
                    <div class="info-row">
                        <span>Durasi</span>
                        <span><?= formatDuration($application['duration_weeks']) ?></span>
                    </div>
                    <div class="info-row">
                        <span>Melamar</span>
                        <span><?= formatDate($application['applied_at']) ?></span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

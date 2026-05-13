<!-- Seeker Profile Edit -->
<div class="dashboard-layout">
    <aside class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar"><?= strtoupper(mb_substr($user['name'], 0, 1)) ?></div>
            <strong><?= h($user['name']) ?></strong>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('seeker/dashboard') ?>" class="sidenav-item">📊 Dashboard</a>
            <a href="<?= url('seeker/applications') ?>" class="sidenav-item">📨 Lamaran Saya</a>
            <a href="<?= url('project/index') ?>" class="sidenav-item">🔍 Cari Proyek</a>
            <a href="<?= url('portfolio/view/' . $user['id']) ?>" class="sidenav-item">🏆 Portofolio</a>
            <a href="<?= url('seeker/profile') ?>" class="sidenav-item active">⚙️ Profil</a>
            <a href="<?= url('auth/logout') ?>" class="sidenav-item text-danger">🚪 Logout</a>
        </nav>
    </aside>
    <div class="dashboard-main">
        <div class="page-header">
            <h1>Profil Saya</h1>
            <a href="<?= url('portfolio/view/' . $user['id']) ?>" class="btn btn-outline btn-sm" target="_blank">
                🏆 Lihat Portofolio Publik ↗
            </a>
        </div>
        <div class="form-card">
            <form method="POST" action="<?= url('seeker/updateProfile') ?>">
                <?= csrfField() ?>
                <div class="form-group">
                    <label>Tagline / Headline *</label>
                    <input type="text" name="headline" class="form-control"
                        placeholder="Contoh: Fresh Graduate | Web Developer | Open to Work"
                        value="<?= h($profile['headline'] ?? '') ?>" maxlength="255">
                    <small class="form-hint">Tampil di bawah nama Anda di profil dan lamaran.</small>
                </div>
                <div class="form-group">
                    <label>Bio / Tentang Saya</label>
                    <textarea name="bio" class="form-control" rows="4"
                        placeholder="Ceritakan tentang diri Anda, pengalaman, dan passion..."><?= h($profile['bio'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Skill (pisahkan dengan koma)</label>
                    <?php
                    $skills = json_decode($profile['skills'] ?? '[]', true) ?? [];
                    $skillsStr = implode(', ', $skills);
                    ?>
                    <input type="text" id="skills_required" name="skills" class="form-control"
                        placeholder="PHP, JavaScript, React, Figma, MySQL"
                        value="<?= h($skillsStr) ?>">
                    <small class="form-hint">Skill yang dimiliki membantu perusahaan menemukan Anda lebih mudah.</small>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Pendidikan Terakhir</label>
                        <input type="text" name="education" class="form-control"
                            placeholder="S1 Teknik Informatika - Universitas X"
                            value="<?= h($profile['education'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" class="form-control"
                            placeholder="Jakarta, Indonesia"
                            value="<?= h($profile['location'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>URL LinkedIn</label>
                        <input type="url" name="linkedin_url" class="form-control"
                            placeholder="https://linkedin.com/in/username"
                            value="<?= h($profile['linkedin_url'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>URL GitHub</label>
                        <input type="url" name="github_url" class="form-control"
                            placeholder="https://github.com/username"
                            value="<?= h($profile['github_url'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>

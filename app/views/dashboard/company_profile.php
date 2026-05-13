<!-- Company Profile Edit -->
<div class="dashboard-layout">
    <aside class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar"><?= strtoupper(mb_substr($user['name'], 0, 1)) ?></div>
            <strong><?= h($user['name']) ?></strong>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('company/dashboard') ?>" class="sidenav-item">📊 Dashboard</a>
            <a href="<?= url('company/projects') ?>" class="sidenav-item">📁 Proyek Saya</a>
            <a href="<?= url('project/create') ?>" class="sidenav-item">➕ Buat Proyek</a>
            <a href="<?= url('company/profile') ?>" class="sidenav-item active">⚙️ Profil</a>
            <a href="<?= url('auth/logout') ?>" class="sidenav-item text-danger">🚪 Logout</a>
        </nav>
    </aside>
    <div class="dashboard-main">
        <div class="page-header"><h1>Profil Perusahaan</h1></div>
        <div class="form-card">
            <form method="POST" action="<?= url('company/updateProfile') ?>">
                <?= csrfField() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Perusahaan *</label>
                        <input type="text" name="company_name" class="form-control" required
                            value="<?= h($profile['company_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Industri</label>
                        <input type="text" name="industry" class="form-control" placeholder="Teknologi, Keuangan, dll"
                            value="<?= h($profile['industry'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi Perusahaan</label>
                    <textarea name="description" class="form-control" rows="4"
                        placeholder="Ceritakan tentang perusahaan Anda..."><?= h($profile['description'] ?? '') ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Website</label>
                        <input type="url" name="website" class="form-control" placeholder="https://perusahaan.com"
                            value="<?= h($profile['website'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" class="form-control" placeholder="Jakarta, Indonesia"
                            value="<?= h($profile['location'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Jumlah Karyawan</label>
                    <select name="employee_size" class="form-control form-select">
                        <option value="">Pilih ukuran perusahaan</option>
                        <?php
                        $sizes = ['1-10','11-50','51-200','201-500','500+'];
                        foreach ($sizes as $size):
                        ?>
                            <option value="<?= $size ?>" <?= ($profile['employee_size'] ?? '') === $size ? 'selected' : '' ?>>
                                <?= $size ?> karyawan
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>

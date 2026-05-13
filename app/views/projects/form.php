<div class="form-page">
    <div class="page-header">
        <h1><?= $project ? 'Edit Proyek' : 'Buat Proyek Baru' ?></h1>
        <a href="<?= url('company/projects') ?>" class="btn btn-ghost">← Kembali</a>
    </div>

    <div class="form-card">
        <form method="POST" action="<?= url($project ? 'project/update/' . $project['id'] : 'project/store') ?>">
            <?= csrfField() ?>

            <!-- Judul -->
            <div class="form-group">
                <label for="title">Judul Proyek *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="form-control"
                    placeholder="Contoh: Desain UI/UX untuk Aplikasi E-Commerce"
                    value="<?= h($project['title'] ?? $_POST['title'] ?? '') ?>"
                    required
                    maxlength="255"
                >
                <small class="form-hint">Judul yang jelas dan spesifik menarik lebih banyak pelamar berkualitas.</small>
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label for="description">Deskripsi Proyek *</label>
                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="5"
                    placeholder="Jelaskan secara detail tentang proyek ini, konteks bisnis, dan tujuan utamanya..."
                    required
                    minlength="30"
                ><?= h($project['description'] ?? $_POST['description'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <!-- Kategori -->
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <select id="category" name="category" class="form-control form-select">
                        <option value="">Pilih Kategori</option>
                        <?php
                        $categories = [
                            'Web Development', 'Mobile Development', 'UI/UX Design',
                            'Graphic Design', 'Digital Marketing', 'Data Analysis',
                            'Content Writing', 'Video Editing', 'SEO', 'Social Media',
                            'Finance & Accounting', 'Business Analysis', 'Lainnya'
                        ];
                        $currentCat = $project['category'] ?? $_POST['category'] ?? '';
                        foreach ($categories as $cat):
                        ?>
                            <option value="<?= h($cat) ?>" <?= $currentCat === $cat ? 'selected' : '' ?>>
                                <?= h($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Durasi -->
                <div class="form-group">
                    <label for="duration_weeks">Durasi Proyek *</label>
                    <select id="duration_weeks" name="duration_weeks" class="form-control form-select" required>
                        <?php
                        $currentDur = (int)($project['duration_weeks'] ?? $_POST['duration_weeks'] ?? 1);
                        for ($w = 1; $w <= 4; $w++):
                        ?>
                            <option value="<?= $w ?>" <?= $currentDur === $w ? 'selected' : '' ?>>
                                <?= formatDuration($w) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <!-- Kompensasi -->
                <div class="form-group">
                    <label for="compensation">Kompensasi (Rp) *</label>
                    <div class="input-group">
                        <span class="input-prefix">Rp</span>
                        <input
                            type="number"
                            id="compensation"
                            name="compensation"
                            class="form-control"
                            placeholder="500000"
                            value="<?= h($project['compensation'] ?? $_POST['compensation'] ?? '') ?>"
                            min="0"
                            step="50000"
                            required
                        >
                    </div>
                    <small class="form-hint">Platform fee 10% akan dipotong dari total kompensasi.</small>
                </div>

                <!-- Maks Pelamar -->
                <div class="form-group">
                    <label for="max_applicants">Maks. Pelamar</label>
                    <input
                        type="number"
                        id="max_applicants"
                        name="max_applicants"
                        class="form-control"
                        value="<?= h($project['max_applicants'] ?? $_POST['max_applicants'] ?? MAX_APPLICANTS_DEFAULT) ?>"
                        min="1"
                        max="50"
                    >
                </div>
            </div>

            <!-- Persyaratan -->
            <div class="form-group">
                <label for="requirements">Persyaratan Kandidat</label>
                <textarea
                    id="requirements"
                    name="requirements"
                    class="form-control"
                    rows="4"
                    placeholder="- Minimal 1 tahun pengalaman di bidang X&#10;- Familiar dengan tools Y dan Z&#10;- Bisa bekerja secara mandiri"
                ><?= h($project['requirements'] ?? $_POST['requirements'] ?? '') ?></textarea>
            </div>

            <!-- Output/Deliverables -->
            <div class="form-group">
                <label for="deliverables">Output yang Diharapkan</label>
                <textarea
                    id="deliverables"
                    name="deliverables"
                    class="form-control"
                    rows="4"
                    placeholder="- File desain (Figma/Adobe XD) dengan minimal 5 layar&#10;- Dokumentasi desain&#10;- Prototype yang bisa diklik"
                ><?= h($project['deliverables'] ?? $_POST['deliverables'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <!-- Skills -->
                <div class="form-group">
                    <label for="skills_required">Skill yang Dibutuhkan</label>
                    <?php
                    $skillsArr = [];
                    if ($project && $project['skills_required']) {
                        $skillsArr = json_decode($project['skills_required'], true) ?? [];
                    }
                    $skillsValue = implode(', ', $skillsArr) ?: ($_POST['skills_required'] ?? '');
                    ?>
                    <input
                        type="text"
                        id="skills_required"
                        name="skills_required"
                        class="form-control"
                        placeholder="PHP, MySQL, React, Figma (pisahkan dengan koma)"
                        value="<?= h($skillsValue) ?>"
                    >
                    <small class="form-hint">Pisahkan dengan koma. Contoh: PHP, MySQL, Bootstrap</small>
                </div>

                <!-- Deadline -->
                <div class="form-group">
                    <label for="deadline">Batas Pendaftaran</label>
                    <input
                        type="date"
                        id="deadline"
                        name="deadline"
                        class="form-control"
                        value="<?= h($project['deadline'] ?? $_POST['deadline'] ?? '') ?>"
                        min="<?= date('Y-m-d') ?>"
                    >
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= url('company/projects') ?>" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <?= $project ? '💾 Simpan Perubahan' : '🚀 Publikasikan Proyek' ?>
                </button>
            </div>
        </form>
    </div>
</div>

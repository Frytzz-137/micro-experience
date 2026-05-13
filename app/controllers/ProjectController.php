<?php
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/app/models/Project.php';
require_once APP_ROOT . '/app/models/Application.php';

/**
 * ProjectController
 * Mengelola marketplace proyek: listing, detail, CRUD oleh perusahaan
 */
class ProjectController extends Controller
{
    private Project     $projectModel;
    private Application $applicationModel;

    public function __construct()
    {
        $this->projectModel     = new Project();
        $this->applicationModel = new Application();
    }

    // ── GET /project/index — Marketplace publik ───────────────
    public function index(): void
    {
        $filters = [
            'search'   => $this->getQuery('search', ''),
            'category' => $this->getQuery('category', ''),
            'duration' => $this->getQuery('duration', ''),
        ];

        $page       = max(1, (int) $this->getQuery('page', 1));
        $projects   = $this->projectModel->getMarketplace($filters, $page);
        $categories = $this->projectModel->getCategories();
        $user       = $this->getCurrentUser();

        $this->render('projects/index', [
            'title'      => 'Marketplace Proyek - ' . APP_NAME,
            'projects'   => $projects,
            'categories' => $categories,
            'filters'    => $filters,
            'page'       => $page,
            'user'       => $user,
        ]);
    }

    // ── GET /project/detail/{id} — Detail proyek ─────────────
    public function detail(string $projectId): void
    {
        $project = $this->projectModel->getDetail((int) $projectId);

        if (!$project) {
            $this->renderError(404, 'Proyek tidak ditemukan.');
            return;
        }

        $user       = $this->getCurrentUser();
        $hasApplied = false;

        if ($user && $user['role'] === 'seeker') {
            $hasApplied = $this->applicationModel->hasApplied((int) $projectId, $user['id']);
        }

        $this->render('projects/detail', [
            'title'      => $project['title'] . ' - ' . APP_NAME,
            'project'    => $project,
            'user'       => $user,
            'hasApplied' => $hasApplied,
        ]);
    }

    // ── GET /project/create — Form buat proyek (company) ─────
    public function create(): void
    {
        $this->requireRole('company');

        $this->render('projects/form', [
            'title'   => 'Buat Proyek Baru',
            'project' => null,
            'user'    => $this->getCurrentUser(),
        ]);
    }

    // ── POST /project/store — Simpan proyek baru ─────────────
    public function store(): void
    {
        $this->requireRole('company');
        $this->verifyCsrf();

        $data      = $this->collectProjectFormData();
        $validator = $this->validateProjectData($data);

        if ($validator->fails()) {
            Session::setFlash('error', $validator->getFirstError());
            $this->redirect('project/create');
            return;
        }

        try {
            $userId    = Session::getUserId();
            $projectId = $this->projectModel->create($userId, $data);

            Logger::activity($userId, "Membuat proyek baru ID#{$projectId}");
            $this->redirectWithMessage('project/detail/' . $projectId, 'Proyek berhasil dibuat!');

        } catch (Exception $e) {
            Logger::error("Gagal buat proyek: " . $e->getMessage());
            Session::setFlash('error', 'Terjadi kesalahan. Silakan coba lagi.');
            $this->redirect('project/create');
        }
    }

    // ── GET /project/edit/{id} — Form edit proyek ────────────
    public function edit(string $projectId): void
    {
        $this->requireRole('company');

        $project = $this->projectModel->find((int) $projectId);

        if (!$project || $project['company_user_id'] != Session::getUserId()) {
            $this->renderError(403, 'Anda tidak memiliki akses ke proyek ini.');
            return;
        }

        if ($project['status'] !== 'open') {
            $this->redirectWithMessage(
                'company/projects',
                'Proyek yang sudah berjalan tidak dapat diedit.',
                'error'
            );
            return;
        }

        $this->render('projects/form', [
            'title'   => 'Edit Proyek - ' . h($project['title']),
            'project' => $project,
            'user'    => $this->getCurrentUser(),
        ]);
    }

    // ── POST /project/update/{id} — Simpan perubahan proyek ──
    public function update(string $projectId): void
    {
        $this->requireRole('company');
        $this->verifyCsrf();

        $data      = $this->collectProjectFormData();
        $validator = $this->validateProjectData($data);

        if ($validator->fails()) {
            Session::setFlash('error', $validator->getFirstError());
            $this->redirect('project/edit/' . $projectId);
            return;
        }

        $userId  = Session::getUserId();
        $updated = $this->projectModel->update((int) $projectId, $userId, $data);

        if (!$updated) {
            $this->redirectWithMessage('company/projects', 'Proyek tidak dapat diperbarui.', 'error');
            return;
        }

        Logger::activity($userId, "Update proyek ID#{$projectId}");
        $this->redirectWithMessage('project/detail/' . $projectId, 'Proyek berhasil diperbarui!');
    }

    // ── POST /project/delete/{id} — Hapus proyek ─────────────
    public function delete(string $projectId): void
    {
        $this->requireRole('company');
        $this->verifyCsrf();

        $userId  = Session::getUserId();
        $deleted = $this->projectModel->deleteByCompany((int) $projectId, $userId);

        if (!$deleted) {
            $this->redirectWithMessage('company/projects', 'Proyek tidak dapat dihapus. Pastikan proyek masih berstatus "open".', 'error');
            return;
        }

        Logger::activity($userId, "Hapus proyek ID#{$projectId}");
        $this->redirectWithMessage('company/projects', 'Proyek berhasil dihapus.');
    }

    // ── POST /project/apply/{id} — Seeker melamar ────────────
    public function apply(string $projectId): void
    {
        $this->requireRole('seeker');
        $this->verifyCsrf();

        $userId      = Session::getUserId();
        $coverLetter = $this->getPost('cover_letter', '');

        $validator = new Validator(['cover_letter' => $coverLetter]);
        $validator->required('cover_letter', 'Surat lamaran')
                  ->minLength('cover_letter', 'Surat lamaran', 50);

        if ($validator->fails()) {
            Session::setFlash('error', $validator->getFirstError());
            $this->redirect('project/detail/' . $projectId);
            return;
        }

        $project = $this->projectModel->find((int) $projectId);
        if (!$project || $project['status'] !== 'open') {
            $this->redirectWithMessage('project/index', 'Proyek tidak tersedia untuk dilamar.', 'error');
            return;
        }

        if ($this->applicationModel->hasApplied((int) $projectId, $userId)) {
            $this->redirectWithMessage('project/detail/' . $projectId, 'Anda sudah melamar proyek ini.', 'error');
            return;
        }

        try {
            $this->applicationModel->apply((int) $projectId, $userId, $coverLetter);
            Logger::activity($userId, "Melamar proyek ID#{$projectId}");
            $this->redirectWithMessage('seeker/applications', 'Lamaran berhasil dikirim! Tunggu konfirmasi perusahaan.');

        } catch (Exception $e) {
            Logger::error("Apply gagal: " . $e->getMessage());
            $this->redirectWithMessage('project/detail/' . $projectId, 'Gagal mengirim lamaran.', 'error');
        }
    }

    // ── Private helpers ───────────────────────────────────────

    private function collectProjectFormData(): array
    {
        return [
            'title'           => $this->getPost('title', ''),
            'description'     => $this->getPost('description', ''),
            'requirements'    => $this->getPost('requirements', ''),
            'deliverables'    => $this->getPost('deliverables', ''),
            'skills_required' => $this->getPost('skills_required', ''),
            'category'        => $this->getPost('category', ''),
            'duration_weeks'  => $this->getPost('duration_weeks', 1),
            'compensation'    => $this->getPost('compensation', 0),
            'max_applicants'  => $this->getPost('max_applicants', MAX_APPLICANTS_DEFAULT),
            'deadline'        => $this->getPost('deadline', ''),
        ];
    }

    private function validateProjectData(array $data): Validator
    {
        $validator = new Validator($data);
        $validator->required('title', 'Judul proyek')
                  ->maxLength('title', 'Judul proyek', 255)
                  ->required('description', 'Deskripsi')
                  ->minLength('description', 'Deskripsi', 30)
                  ->required('duration_weeks', 'Durasi')
                  ->numeric('duration_weeks', 'Durasi')
                  ->min('duration_weeks', 'Durasi', MIN_PROJECT_DURATION)
                  ->max('duration_weeks', 'Durasi', MAX_PROJECT_DURATION)
                  ->required('compensation', 'Kompensasi')
                  ->numeric('compensation', 'Kompensasi')
                  ->min('compensation', 'Kompensasi', 0);
        return $validator;
    }
}

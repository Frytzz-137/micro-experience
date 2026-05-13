<?php
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/app/models/Project.php';
require_once APP_ROOT . '/app/models/Application.php';
require_once APP_ROOT . '/app/models/Rating.php';
require_once APP_ROOT . '/app/models/Payment.php';
require_once APP_ROOT . '/app/models/User.php';

/**
 * CompanyController
 * Dashboard dan operasi khusus untuk role perusahaan
 */
class CompanyController extends Controller
{
    private Project     $projectModel;
    private Application $applicationModel;
    private Rating      $ratingModel;
    private Payment     $paymentModel;
    private User        $userModel;

    public function __construct()
    {
        $this->projectModel     = new Project();
        $this->applicationModel = new Application();
        $this->ratingModel      = new Rating();
        $this->paymentModel     = new Payment();
        $this->userModel        = new User();
    }

    // ── GET /company/dashboard ────────────────────────────────
    public function dashboard(): void
    {
        $this->requireRole('company');
        $userId   = Session::getUserId();
        $user     = $this->getCurrentUser();
        $profile  = $this->userModel->getCompanyProfile($userId);
        $projects = $this->projectModel->getByCompany($userId);
        $spending = $this->paymentModel->getCompanySpending($userId);

        // Hitung statistik dari proyek yang diambil
        $stats = $this->calculateCompanyStats($projects);

        $this->render('dashboard/company', [
            'title'    => 'Dashboard Perusahaan - ' . APP_NAME,
            'user'     => $user,
            'profile'  => $profile,
            'projects' => array_slice($projects, 0, 5), // 5 terbaru
            'stats'    => $stats,
            'spending' => $spending,
        ]);
    }

    // ── GET /company/projects — Daftar semua proyek company ───
    public function projects(): void
    {
        $this->requireRole('company');
        $userId   = Session::getUserId();
        $projects = $this->projectModel->getByCompany($userId);

        $this->render('dashboard/company_projects', [
            'title'    => 'Proyek Saya - ' . APP_NAME,
            'user'     => $this->getCurrentUser(),
            'projects' => $projects,
        ]);
    }

    // ── GET /company/applicants/{projectId} — Daftar pelamar ─
    public function applicants(string $projectId): void
    {
        $this->requireRole('company');
        $userId  = Session::getUserId();
        $project = $this->projectModel->find((int) $projectId);

        // Pastikan project milik company ini
        if (!$project || $project['company_user_id'] != $userId) {
            $this->renderError(403, 'Akses ditolak.');
            return;
        }

        $applicants = $this->applicationModel->getByProject((int) $projectId);

        $this->render('dashboard/company_applicants', [
            'title'      => 'Pelamar - ' . h($project['title']),
            'user'       => $this->getCurrentUser(),
            'project'    => $project,
            'applicants' => $applicants,
        ]);
    }

    // ── POST /company/accept/{applicationId} ─────────────────
    public function accept(string $applicationId): void
    {
        $this->requireRole('company');
        $this->verifyCsrf();

        $userId      = Session::getUserId();
        $application = $this->applicationModel->getDetail((int) $applicationId);

        if (!$application) {
            $this->redirectWithMessage('company/projects', 'Lamaran tidak ditemukan.', 'error');
            return;
        }

        $accepted = $this->applicationModel->accept((int) $applicationId, $userId);

        if (!$accepted) {
            $this->redirectWithMessage(
                'company/applicants/' . $application['project_id'],
                'Gagal menerima lamaran.',
                'error'
            );
            return;
        }

        // Buat record pembayaran (escrow) otomatis
        $project = $this->projectModel->find($application['project_id']);
        if ($project) {
            $paymentId = $this->paymentModel->create((int) $applicationId, $project['compensation']);
            $this->paymentModel->escrow($paymentId);
        }

        // Update status project ke 'ongoing'
        $this->projectModel->updateStatus($application['project_id'], 'ongoing');

        // Update status lamaran ke 'working'
        $this->applicationModel->startWorking((int) $applicationId);

        Logger::activity($userId, "Menerima lamaran ID#{$applicationId}");
        $this->redirectWithMessage(
            'company/applicants/' . $application['project_id'],
            'Kandidat berhasil diterima! Dana telah dikunci di escrow.'
        );
    }

    // ── POST /company/reject/{applicationId} ─────────────────
    public function reject(string $applicationId): void
    {
        $this->requireRole('company');
        $this->verifyCsrf();

        $userId      = Session::getUserId();
        $application = $this->applicationModel->getDetail((int) $applicationId);

        if (!$application) {
            $this->redirectWithMessage('company/projects', 'Lamaran tidak ditemukan.', 'error');
            return;
        }

        $rejected = $this->applicationModel->reject((int) $applicationId, $userId);

        $message = $rejected ? 'Lamaran telah ditolak.' : 'Gagal menolak lamaran.';
        $type    = $rejected ? 'success' : 'error';

        Logger::activity($userId, "Menolak lamaran ID#{$applicationId}");
        $this->redirectWithMessage('company/applicants/' . $application['project_id'], $message, $type);
    }

    // ── GET /company/submission/{applicationId} — Lihat hasil kerja
    public function submission(string $applicationId): void
    {
        $this->requireRole('company');
        $userId      = Session::getUserId();
        $application = $this->applicationModel->getDetail((int) $applicationId);

        if (!$application || $application['company_user_id'] != $userId) {
            $this->renderError(403, 'Akses ditolak.');
            return;
        }

        $submission = $this->applicationModel->getLatestSubmission((int) $applicationId);
        $payment    = $this->paymentModel->getByApplication((int) $applicationId);
        $hasRated   = $this->ratingModel->hasRated((int) $applicationId, $userId, 'company_to_seeker');

        $this->render('dashboard/company_submission', [
            'title'       => 'Hasil Kerja - ' . h($application['project_title']),
            'user'        => $this->getCurrentUser(),
            'application' => $application,
            'submission'  => $submission,
            'payment'     => $payment,
            'hasRated'    => $hasRated,
        ]);
    }

    // ── POST /company/complete/{applicationId} — Selesaikan & cairkan dana
    public function complete(string $applicationId): void
    {
        $this->requireRole('company');
        $this->verifyCsrf();

        $userId   = Session::getUserId();
        $completed = $this->applicationModel->complete((int) $applicationId, $userId);

        if (!$completed) {
            $this->redirectWithMessage('company/submission/' . $applicationId, 'Gagal menyelesaikan proyek.', 'error');
            return;
        }

        // Cairkan dana dari escrow
        $this->paymentModel->release((int) $applicationId);

        // Update status proyek ke completed
        $application = $this->applicationModel->getDetail((int) $applicationId);
        if ($application) {
            $this->projectModel->updateStatus($application['project_id'], 'completed');

            // Perbarui statistik seeker
            $userModel = new User();
            $userModel->updateSeekerRating($application['seeker_user_id']);

            // Tambahkan ke portfolio seeker secara otomatis
            $this->addToPortfolio($application['seeker_user_id'], (int) $applicationId);
        }

        Logger::activity($userId, "Menyelesaikan proyek untuk lamaran ID#{$applicationId}");
        $this->redirectWithMessage(
            'company/submission/' . $applicationId,
            'Proyek selesai! Dana telah dicairkan ke kandidat. Jangan lupa berikan rating!'
        );
    }

    // ── GET /company/profile — Profil perusahaan ─────────────
    public function profile(): void
    {
        $this->requireRole('company');
        $userId  = Session::getUserId();
        $profile = $this->userModel->getCompanyProfile($userId);

        $this->render('dashboard/company_profile', [
            'title'   => 'Profil Perusahaan',
            'user'    => $this->getCurrentUser(),
            'profile' => $profile,
        ]);
    }

    // ── POST /company/updateProfile ───────────────────────────
    public function updateProfile(): void
    {
        $this->requireRole('company');
        $this->verifyCsrf();

        $userId = Session::getUserId();
        $data   = [
            'company_name'  => $this->getPost('company_name', ''),
            'industry'      => $this->getPost('industry', ''),
            'description'   => $this->getPost('description', ''),
            'website'       => $this->getPost('website', ''),
            'location'      => $this->getPost('location', ''),
            'employee_size' => $this->getPost('employee_size', ''),
        ];

        $validator = new Validator($data);
        $validator->required('company_name', 'Nama perusahaan')
                  ->url('website', 'Website');

        if ($validator->fails()) {
            Session::setFlash('error', $validator->getFirstError());
            $this->redirect('company/profile');
            return;
        }

        $this->userModel->updateCompanyProfile($userId, $data);
        $this->redirectWithMessage('company/profile', 'Profil berhasil diperbarui!');
    }

    // ── Private helpers ───────────────────────────────────────

    private function calculateCompanyStats(array $projects): array
    {
        $stats = ['total' => 0, 'open' => 0, 'ongoing' => 0, 'completed' => 0, 'total_applicants' => 0];
        foreach ($projects as $p) {
            $stats['total']++;
            $stats[$p['status']] = ($stats[$p['status']] ?? 0) + 1;
            $stats['total_applicants'] += (int) $p['total_applicants'];
        }
        return $stats;
    }

    private function addToPortfolio(int $seekerUserId, int $applicationId): void
    {
        try {
            $db = Database::getInstance();

            // Dapatkan portfolio_id
            $stmt = $db->prepare("SELECT id FROM portfolios WHERE user_id = :user_id");
            $stmt->execute([':user_id' => $seekerUserId]);
            $portfolio = $stmt->fetch();

            if ($portfolio) {
                $stmt = $db->prepare(
                    "INSERT IGNORE INTO portfolio_items (portfolio_id, application_id) VALUES (:pid, :aid)"
                );
                $stmt->execute([':pid' => $portfolio['id'], ':aid' => $applicationId]);
            }
        } catch (Exception $e) {
            Logger::error("Gagal tambah ke portfolio: " . $e->getMessage());
        }
    }
}

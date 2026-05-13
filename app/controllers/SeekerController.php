<?php
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/app/models/Application.php';
require_once APP_ROOT . '/app/models/Rating.php';
require_once APP_ROOT . '/app/models/Payment.php';
require_once APP_ROOT . '/app/models/User.php';

/**
 * SeekerController
 * Dashboard dan operasi khusus untuk role pencari kerja
 */
class SeekerController extends Controller
{
    private Application $applicationModel;
    private Rating      $ratingModel;
    private Payment     $paymentModel;
    private User        $userModel;

    public function __construct()
    {
        $this->applicationModel = new Application();
        $this->ratingModel      = new Rating();
        $this->paymentModel     = new Payment();
        $this->userModel        = new User();
    }

    // ── GET /seeker/dashboard ─────────────────────────────────
    public function dashboard(): void
    {
        $this->requireRole('seeker');
        $userId      = Session::getUserId();
        $user        = $this->getCurrentUser();
        $profile     = $this->userModel->getSeekerProfile($userId);
        $applications = $this->applicationModel->getBySeeker($userId);
        $statusCounts = $this->applicationModel->countByStatusForSeeker($userId);
        $earnings    = $this->paymentModel->getSeekerEarnings($userId);
        $ratings     = $this->ratingModel->getAveragesByUser($userId, 'company_to_seeker');

        $this->render('dashboard/seeker', [
            'title'        => 'Dashboard - ' . APP_NAME,
            'user'         => $user,
            'profile'      => $profile,
            'applications' => array_slice($applications, 0, 5),
            'statusCounts' => $statusCounts,
            'earnings'     => $earnings,
            'ratings'      => $ratings,
        ]);
    }

    // ── GET /seeker/applications — Semua lamaran seeker ───────
    public function applications(): void
    {
        $this->requireRole('seeker');
        $userId      = Session::getUserId();
        $applications = $this->applicationModel->getBySeeker($userId);
        $statusFilter = $this->getQuery('status', '');

        if ($statusFilter) {
            $applications = array_filter(
                $applications,
                fn($a) => $a['status'] === $statusFilter
            );
        }

        $this->render('dashboard/seeker_applications', [
            'title'        => 'Lamaran Saya - ' . APP_NAME,
            'user'         => $this->getCurrentUser(),
            'applications' => $applications,
            'statusFilter' => $statusFilter,
        ]);
    }

    // ── GET /seeker/work/{applicationId} — Halaman pengerjaan ─
    public function work(string $applicationId): void
    {
        $this->requireRole('seeker');
        $userId      = Session::getUserId();
        $application = $this->applicationModel->getDetail((int) $applicationId);

        if (!$application || $application['seeker_user_id'] != $userId) {
            $this->renderError(403, 'Akses ditolak.');
            return;
        }

        $submission = $this->applicationModel->getLatestSubmission((int) $applicationId);
        $payment    = $this->paymentModel->getByApplication((int) $applicationId);

        $this->render('dashboard/seeker_work', [
            'title'       => 'Kerjakan Proyek - ' . h($application['project_title']),
            'user'        => $this->getCurrentUser(),
            'application' => $application,
            'submission'  => $submission,
            'payment'     => $payment,
        ]);
    }

    // ── POST /seeker/submit/{applicationId} — Submit hasil kerja
    public function submit(string $applicationId): void
    {
        $this->requireRole('seeker');
        $this->verifyCsrf();

        $userId      = Session::getUserId();
        $application = $this->applicationModel->getDetail((int) $applicationId);

        if (!$application || $application['seeker_user_id'] != $userId) {
            $this->renderError(403, 'Akses ditolak.');
            return;
        }

        if ($application['status'] !== 'working') {
            $this->redirectWithMessage('seeker/work/' . $applicationId, 'Status proyek tidak valid untuk submit.', 'error');
            return;
        }

        $submissionData = [
            'notes'          => $this->getPost('notes', ''),
            'submission_url' => $this->getPost('submission_url', ''),
            'file_path'      => null,
        ];

        // Handle file upload
        if (!empty($_FILES['work_file']['name'])) {
            $uploadResult = $this->handleFileUpload($_FILES['work_file'], $applicationId);
            if (!$uploadResult['success']) {
                Session::setFlash('error', $uploadResult['message']);
                $this->redirect('seeker/work/' . $applicationId);
                return;
            }
            $submissionData['file_path'] = $uploadResult['path'];
        }

        // Minimal satu dari file atau URL harus ada
        if (!$submissionData['file_path'] && !$submissionData['submission_url']) {
            Session::setFlash('error', 'Upload file atau isi link hasil kerja.');
            $this->redirect('seeker/work/' . $applicationId);
            return;
        }

        try {
            $this->applicationModel->submitWork((int) $applicationId, $userId, $submissionData);
            Logger::activity($userId, "Submit hasil kerja untuk lamaran ID#{$applicationId}");
            $this->redirectWithMessage('seeker/work/' . $applicationId, 'Hasil kerja berhasil dikumpulkan! Tunggu review perusahaan.');

        } catch (Exception $e) {
            Logger::error("Submit gagal: " . $e->getMessage());
            $this->redirectWithMessage('seeker/work/' . $applicationId, 'Gagal mengumpulkan hasil kerja.', 'error');
        }
    }

    // ── GET /seeker/profile — Profil seeker ──────────────────
    public function profile(): void
    {
        $this->requireRole('seeker');
        $userId  = Session::getUserId();
        $profile = $this->userModel->getSeekerProfile($userId);

        $this->render('dashboard/seeker_profile', [
            'title'   => 'Profil Saya - ' . APP_NAME,
            'user'    => $this->getCurrentUser(),
            'profile' => $profile,
        ]);
    }

    // ── POST /seeker/updateProfile ────────────────────────────
    public function updateProfile(): void
    {
        $this->requireRole('seeker');
        $this->verifyCsrf();

        $userId = Session::getUserId();
        $skillsRaw = $this->getPost('skills', '');

        $data = [
            'headline'    => $this->getPost('headline', ''),
            'bio'         => $this->getPost('bio', ''),
            'skills'      => array_filter(array_map('trim', explode(',', $skillsRaw))),
            'education'   => $this->getPost('education', ''),
            'location'    => $this->getPost('location', ''),
            'linkedin_url'=> $this->getPost('linkedin_url', ''),
            'github_url'  => $this->getPost('github_url', ''),
        ];

        $validator = new Validator([
            'linkedin_url' => $data['linkedin_url'],
            'github_url'   => $data['github_url'],
        ]);
        $validator->url('linkedin_url', 'LinkedIn URL')
                  ->url('github_url', 'GitHub URL');

        if ($validator->fails()) {
            Session::setFlash('error', $validator->getFirstError());
            $this->redirect('seeker/profile');
            return;
        }

        $this->userModel->updateSeekerProfile($userId, $data);
        $this->redirectWithMessage('seeker/profile', 'Profil berhasil diperbarui!');
    }

    // ── Private helpers ───────────────────────────────────────

    /**
     * Handle upload file hasil kerja
     */
    private function handleFileUpload(array $file, string $applicationId): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Terjadi kesalahan saat upload file.'];
        }

        if ($file['size'] > UPLOAD_MAX_SIZE) {
            return ['success' => false, 'message' => 'Ukuran file maksimal 10MB.'];
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, UPLOAD_ALLOWED_TYPES, true)) {
            return ['success' => false, 'message' => 'Tipe file tidak diizinkan.'];
        }

        // Nama file unik untuk mencegah overwrite
        $filename  = 'work_' . $applicationId . '_' . time() . '.' . $extension;
        $uploadDir = UPLOAD_PATH . '/works/';
        $destPath  = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['success' => false, 'message' => 'Gagal menyimpan file.'];
        }

        return ['success' => true, 'path' => 'works/' . $filename];
    }
}

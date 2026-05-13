<?php
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/app/models/Rating.php';
require_once APP_ROOT . '/app/models/Application.php';
require_once APP_ROOT . '/app/models/User.php';

/**
 * RatingController
 * Mengelola sistem rating dua arah
 */
class RatingController extends Controller
{
    private Rating      $ratingModel;
    private Application $applicationModel;
    private User        $userModel;

    public function __construct()
    {
        $this->ratingModel      = new Rating();
        $this->applicationModel = new Application();
        $this->userModel        = new User();
    }

    // ── POST /rating/give — Berikan rating ───────────────────
    public function give(): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $userId        = Session::getUserId();
        $userRole      = Session::getUserRole();
        $applicationId = (int) $this->getPost('application_id', 0);
        $score         = (int) $this->getPost('score', 0);
        $review        = $this->getPost('review', '');

        $validator = new Validator([
            'application_id' => $applicationId,
            'score'          => $score,
        ]);
        $validator->required('application_id', 'ID Lamaran')
                  ->required('score', 'Skor')
                  ->numeric('score', 'Skor')
                  ->min('score', 'Skor', 1)
                  ->max('score', 'Skor', 5);

        if ($validator->fails()) {
            $this->redirectWithMessage('seeker/applications', $validator->getFirstError(), 'error');
            return;
        }

        $application = $this->applicationModel->getDetail($applicationId);

        if (!$application || $application['status'] !== 'completed') {
            $this->redirectWithMessage('seeker/applications', 'Proyek belum selesai, rating belum bisa diberikan.', 'error');
            return;
        }

        // Tentukan arah rating dan validasi akses
        if ($userRole === 'company') {
            $ratingType = 'company_to_seeker';
            $rateeId    = $application['seeker_user_id'];
            $redirectTo = 'company/submission/' . $applicationId;

            // Pastikan company adalah pemilik proyek
            if ($application['company_user_id'] != $userId) {
                $this->renderError(403, 'Akses ditolak.');
                return;
            }
        } else {
            $ratingType = 'seeker_to_company';
            $rateeId    = $application['company_user_id'];
            $redirectTo = 'seeker/work/' . $applicationId;

            // Pastikan seeker adalah pelaksana proyek
            if ($application['seeker_user_id'] != $userId) {
                $this->renderError(403, 'Akses ditolak.');
                return;
            }
        }

        // Cek apakah sudah pernah memberi rating
        if ($this->ratingModel->hasRated($applicationId, $userId, $ratingType)) {
            $this->redirectWithMessage($redirectTo, 'Anda sudah memberikan rating untuk proyek ini.', 'error');
            return;
        }

        try {
            $this->ratingModel->create([
                'application_id' => $applicationId,
                'rater_user_id'  => $userId,
                'ratee_user_id'  => $rateeId,
                'rating_type'    => $ratingType,
                'score'          => $score,
                'quality'        => $this->getPost('quality') ?: null,
                'communication'  => $this->getPost('communication') ?: null,
                'timeliness'     => $this->getPost('timeliness') ?: null,
                'review'         => $review,
            ]);

            // Update rata-rata rating jika penerima adalah seeker
            if ($ratingType === 'company_to_seeker') {
                $this->userModel->updateSeekerRating($rateeId);
            }

            Logger::activity($userId, "Memberikan rating {$score}/5 untuk aplikasi #{$applicationId}");
            $this->redirectWithMessage($redirectTo, 'Rating berhasil diberikan! Terima kasih atas ulasan Anda.');

        } catch (Exception $e) {
            Logger::error("Gagal simpan rating: " . $e->getMessage());
            $this->redirectWithMessage($redirectTo, 'Gagal menyimpan rating.', 'error');
        }
    }
}

<?php
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/app/models/User.php';
require_once APP_ROOT . '/app/models/Rating.php';
require_once APP_ROOT . '/app/models/Application.php';

/**
 * PortfolioController
 * Menampilkan portofolio digital publik pencari kerja
 */
class PortfolioController extends Controller
{
    private User        $userModel;
    private Rating      $ratingModel;
    private Application $applicationModel;

    public function __construct()
    {
        $this->userModel        = new User();
        $this->ratingModel      = new Rating();
        $this->applicationModel = new Application();
    }

    // ── GET /portfolio/view/{userId} — Portofolio publik ─────
    public function view(string $userId): void
    {
        $profile     = $this->userModel->getFullProfile((int) $userId);

        if (!$profile || $profile['role'] !== 'seeker') {
            $this->renderError(404, 'Portofolio tidak ditemukan.');
            return;
        }

        // Ambil proyek yang sudah selesai dari portfolio_items
        $db = Database::getInstance();
        $stmt = $db->prepare(
            "SELECT 
                a.*,
                p.`title`       AS project_title,
                p.`description` AS project_description,
                p.`category`,
                p.`duration_weeks`,
                p.`compensation`,
                u.`name`        AS company_name,
                cp.`industry`,
                ws.`file_path`,
                ws.`submission_url`,
                r.`score`       AS company_rating,
                r.`review`      AS company_review
             FROM `portfolio_items` pi
             INNER JOIN `portfolios` po ON pi.`portfolio_id` = po.`id`
             INNER JOIN `applications` a ON pi.`application_id` = a.`id`
             INNER JOIN `projects` p ON a.`project_id` = p.`id`
             INNER JOIN `users` u ON p.`company_user_id` = u.`id`
             LEFT JOIN `company_profiles` cp ON cp.`user_id` = u.`id`
             LEFT JOIN `work_submissions` ws ON ws.`application_id` = a.`id` AND ws.`is_final` = 1
             LEFT JOIN `ratings` r ON r.`application_id` = a.`id` AND r.`rating_type` = 'company_to_seeker'
             WHERE po.`user_id` = :user_id AND po.`is_public` = 1
             ORDER BY a.`updated_at` DESC"
        );
        $stmt->execute([':user_id' => (int) $userId]);
        $portfolioItems = $stmt->fetchAll();

        $ratingSummary = $this->ratingModel->getAveragesByUser((int) $userId, 'company_to_seeker');

        $this->render('portfolio/view', [
            'title'          => 'Portofolio ' . h($profile['name']) . ' - ' . APP_NAME,
            'profile'        => $profile,
            'portfolioItems' => $portfolioItems,
            'ratingSummary'  => $ratingSummary,
            'user'           => $this->getCurrentUser(),
        ]);
    }
}

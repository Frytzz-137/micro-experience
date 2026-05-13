<?php
require_once APP_ROOT . '/core/Model.php';

/**
 * Application Model
 * Mengelola lamaran proyek, pengerjaan, dan submission
 */
class Application extends Model
{
    protected string $table = 'applications';

    /**
     * Melamar proyek baru
     */
    public function apply(int $projectId, int $seekerUserId, string $coverLetter): int
    {
        $sql = "INSERT INTO `applications` (`project_id`, `seeker_user_id`, `cover_letter`)
                VALUES (:project_id, :seeker_user_id, :cover_letter)";

        return $this->insert($sql, [
            ':project_id'     => $projectId,
            ':seeker_user_id' => $seekerUserId,
            ':cover_letter'   => $coverLetter,
        ]);
    }

    /**
     * Mengambil semua lamaran untuk proyek tertentu (untuk perusahaan)
     */
    public function getByProject(int $projectId): array
    {
        $sql = "SELECT 
                    a.*,
                    u.`name`         AS seeker_name,
                    u.`avatar`       AS seeker_avatar,
                    sp.`headline`,
                    sp.`skills`,
                    sp.`avg_rating`  AS seeker_rating,
                    sp.`total_projects`
                FROM `applications` a
                INNER JOIN `users` u ON a.`seeker_user_id` = u.`id`
                LEFT JOIN `seeker_profiles` sp ON sp.`user_id` = u.`id`
                WHERE a.`project_id` = :project_id
                ORDER BY a.`applied_at` DESC";

        return $this->query($sql, [':project_id' => $projectId]);
    }

    /**
     * Mengambil semua lamaran seorang seeker
     */
    public function getBySeeker(int $seekerUserId): array
    {
        $sql = "SELECT 
                    a.*,
                    p.`title`          AS project_title,
                    p.`description`    AS project_description,
                    p.`compensation`,
                    p.`duration_weeks`,
                    p.`status`         AS project_status,
                    u.`name`           AS company_name,
                    cp.`industry`,
                    cp.`is_verified`,
                    pay.`status`       AS payment_status
                FROM `applications` a
                INNER JOIN `projects` p ON a.`project_id` = p.`id`
                INNER JOIN `users` u ON p.`company_user_id` = u.`id`
                LEFT JOIN `company_profiles` cp ON cp.`user_id` = u.`id`
                LEFT JOIN `payments` pay ON pay.`application_id` = a.`id`
                WHERE a.`seeker_user_id` = :user_id
                ORDER BY a.`applied_at` DESC";

        return $this->query($sql, [':user_id' => $seekerUserId]);
    }

    /**
     * Mendapatkan detail satu lamaran
     */
    public function getDetail(int $applicationId): ?array
    {
        $sql = "SELECT 
                    a.*,
                    p.`title`          AS project_title,
                    p.`description`    AS project_description,
                    p.`compensation`,
                    p.`duration_weeks`,
                    p.`deliverables`,
                    p.`company_user_id`,
                    u_seeker.`name`    AS seeker_name,
                    u_seeker.`email`   AS seeker_email,
                    sp.`headline`      AS seeker_headline,
                    u_company.`name`   AS company_name,
                    cp.`company_name`  AS company_official_name
                FROM `applications` a
                INNER JOIN `projects` p ON a.`project_id` = p.`id`
                INNER JOIN `users` u_seeker ON a.`seeker_user_id` = u_seeker.`id`
                INNER JOIN `users` u_company ON p.`company_user_id` = u_company.`id`
                LEFT JOIN `seeker_profiles` sp ON sp.`user_id` = u_seeker.`id`
                LEFT JOIN `company_profiles` cp ON cp.`user_id` = u_company.`id`
                WHERE a.`id` = :id";

        return $this->queryOne($sql, [':id' => $applicationId]);
    }

    /**
     * Mengecek apakah seeker sudah melamar proyek ini
     */
    public function hasApplied(int $projectId, int $seekerUserId): bool
    {
        $result = $this->queryOne(
            "SELECT `id` FROM `applications` 
             WHERE `project_id` = :project_id AND `seeker_user_id` = :seeker_user_id",
            [':project_id' => $projectId, ':seeker_user_id' => $seekerUserId]
        );
        return $result !== null;
    }

    /**
     * Perusahaan menerima lamaran
     */
    public function accept(int $applicationId, int $companyUserId): bool
    {
        // Verifikasi bahwa company yang menerima adalah pemilik proyek
        $sql = "UPDATE `applications` a
                INNER JOIN `projects` p ON a.`project_id` = p.`id`
                SET a.`status` = 'accepted'
                WHERE a.`id` = :application_id
                  AND p.`company_user_id` = :company_user_id
                  AND a.`status` = 'pending'";

        return $this->execute($sql, [
            ':application_id' => $applicationId,
            ':company_user_id' => $companyUserId,
        ]) > 0;
    }

    /**
     * Perusahaan menolak lamaran
     */
    public function reject(int $applicationId, int $companyUserId): bool
    {
        $sql = "UPDATE `applications` a
                INNER JOIN `projects` p ON a.`project_id` = p.`id`
                SET a.`status` = 'rejected'
                WHERE a.`id` = :application_id
                  AND p.`company_user_id` = :company_user_id
                  AND a.`status` = 'pending'";

        return $this->execute($sql, [
            ':application_id'  => $applicationId,
            ':company_user_id' => $companyUserId,
        ]) > 0;
    }

    /**
     * Update status lamaran ke 'working' setelah accepted
     */
    public function startWorking(int $applicationId): bool
    {
        return $this->execute(
            "UPDATE `applications` SET `status` = 'working' WHERE `id` = :id AND `status` = 'accepted'",
            [':id' => $applicationId]
        ) > 0;
    }

    /**
     * Submit hasil kerja
     */
    public function submitWork(int $applicationId, int $seekerUserId, array $data): int
    {
        Database::beginTransaction();
        try {
            // Update status lamaran
            $this->execute(
                "UPDATE `applications` SET `status` = 'submitted' 
                 WHERE `id` = :id AND `seeker_user_id` = :seeker_id AND `status` = 'working'",
                [':id' => $applicationId, ':seeker_id' => $seekerUserId]
            );

            // Simpan submission
            $sql = "INSERT INTO `work_submissions` 
                    (`application_id`, `file_path`, `notes`, `submission_url`, `is_final`)
                    VALUES (:application_id, :file_path, :notes, :submission_url, 1)";

            $submissionId = $this->insert($sql, [
                ':application_id' => $applicationId,
                ':file_path'       => $data['file_path'] ?? null,
                ':notes'           => $data['notes'] ?? null,
                ':submission_url'  => $data['submission_url'] ?? null,
            ]);

            Database::commit();
            return $submissionId;

        } catch (Exception $e) {
            Database::rollback();
            throw $e;
        }
    }

    /**
     * Perusahaan menyelesaikan proyek
     */
    public function complete(int $applicationId, int $companyUserId): bool
    {
        $sql = "UPDATE `applications` a
                INNER JOIN `projects` p ON a.`project_id` = p.`id`
                SET a.`status` = 'completed'
                WHERE a.`id` = :application_id
                  AND p.`company_user_id` = :company_user_id
                  AND a.`status` = 'submitted'";

        return $this->execute($sql, [
            ':application_id'  => $applicationId,
            ':company_user_id' => $companyUserId,
        ]) > 0;
    }

    /**
     * Mendapatkan submission terakhir dari sebuah lamaran
     */
    public function getLatestSubmission(int $applicationId): ?array
    {
        $sql = "SELECT * FROM `work_submissions` 
                WHERE `application_id` = :application_id 
                ORDER BY `submitted_at` DESC LIMIT 1";
        return $this->queryOne($sql, [':application_id' => $applicationId]);
    }

    /**
     * Hitung lamaran berdasarkan status untuk seeker dashboard
     */
    public function countByStatusForSeeker(int $seekerUserId): array
    {
        $sql = "SELECT `status`, COUNT(*) as total
                FROM `applications`
                WHERE `seeker_user_id` = :user_id
                GROUP BY `status`";

        $rows   = $this->query($sql, [':user_id' => $seekerUserId]);
        $result = [];
        foreach ($rows as $row) {
            $result[$row['status']] = (int) $row['total'];
        }
        return $result;
    }
}

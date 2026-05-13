<?php
require_once APP_ROOT . '/core/Model.php';

/**
 * Project Model
 * Mengelola operasi CRUD dan query untuk tabel projects
 */
class Project extends Model
{
    protected string $table = 'projects';

    /**
     * Mendapatkan semua proyek dengan info perusahaan (untuk marketplace)
     */
    public function getMarketplace(array $filters = [], int $page = 1): array
    {
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        $params = [':limit' => ITEMS_PER_PAGE, ':offset' => $offset];
        $where  = ['p.`status` = \'open\''];

        // Filter kategori
        if (!empty($filters['category'])) {
            $where[] = 'p.`category` = :category';
            $params[':category'] = $filters['category'];
        }

        // Filter durasi
        if (!empty($filters['duration'])) {
            $where[] = 'p.`duration_weeks` = :duration';
            $params[':duration'] = (int) $filters['duration'];
        }

        // Filter pencarian judul/deskripsi
        if (!empty($filters['search'])) {
            $where[] = '(p.`title` LIKE :search OR p.`description` LIKE :search2)';
            $params[':search']  = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT 
                    p.*,
                    u.`name`       AS company_name,
                    cp.`industry`,
                    cp.`is_verified`,
                    cp.`avg_rating` AS company_rating,
                    COUNT(a.`id`)  AS applicants_count
                FROM `projects` p
                INNER JOIN `users` u ON p.`company_user_id` = u.`id`
                LEFT JOIN `company_profiles` cp ON cp.`user_id` = u.`id`
                LEFT JOIN `applications` a ON a.`project_id` = p.`id`
                WHERE {$whereClause}
                GROUP BY p.`id`
                ORDER BY p.`created_at` DESC
                LIMIT :limit OFFSET :offset";

        return $this->query($sql, $params);
    }

    /**
     * Mendapatkan detail proyek lengkap beserta info perusahaan
     */
    public function getDetail(int $projectId): ?array
    {
        $sql = "SELECT 
                    p.*,
                    u.`name`          AS company_name,
                    u.`avatar`        AS company_avatar,
                    cp.`company_name` AS company_official_name,
                    cp.`industry`,
                    cp.`location`     AS company_location,
                    cp.`is_verified`,
                    cp.`avg_rating`   AS company_rating,
                    cp.`total_projects` AS company_total_projects,
                    COUNT(DISTINCT a.`id`) AS applicants_count
                FROM `projects` p
                INNER JOIN `users` u ON p.`company_user_id` = u.`id`
                LEFT JOIN `company_profiles` cp ON cp.`user_id` = u.`id`
                LEFT JOIN `applications` a ON a.`project_id` = p.`id`
                WHERE p.`id` = :id
                GROUP BY p.`id`";

        return $this->queryOne($sql, [':id' => $projectId]);
    }

    /**
     * Mendapatkan proyek milik perusahaan tertentu
     */
    public function getByCompany(int $companyUserId): array
    {
        $sql = "SELECT 
                    p.*,
                    COUNT(a.`id`)                                      AS total_applicants,
                    SUM(CASE WHEN a.`status` = 'pending' THEN 1 END)   AS pending_count,
                    SUM(CASE WHEN a.`status` = 'working' THEN 1 END)   AS working_count,
                    SUM(CASE WHEN a.`status` = 'completed' THEN 1 END) AS completed_count
                FROM `projects` p
                LEFT JOIN `applications` a ON a.`project_id` = p.`id`
                WHERE p.`company_user_id` = :user_id
                GROUP BY p.`id`
                ORDER BY p.`created_at` DESC";

        return $this->query($sql, [':user_id' => $companyUserId]);
    }

    /**
     * Membuat proyek baru
     */
    public function create(int $companyUserId, array $data): int
    {
        $sql = "INSERT INTO `projects` 
                (`company_user_id`, `title`, `description`, `requirements`, `deliverables`,
                 `skills_required`, `category`, `duration_weeks`, `compensation`, 
                 `max_applicants`, `deadline`)
                VALUES 
                (:company_user_id, :title, :description, :requirements, :deliverables,
                 :skills_required, :category, :duration_weeks, :compensation,
                 :max_applicants, :deadline)";

        return $this->insert($sql, [
            ':company_user_id' => $companyUserId,
            ':title'           => $data['title'],
            ':description'     => $data['description'],
            ':requirements'    => $data['requirements'] ?? null,
            ':deliverables'    => $data['deliverables'] ?? null,
            ':skills_required' => json_encode(array_filter(explode(',', $data['skills_required'] ?? ''))),
            ':category'        => $data['category'] ?? null,
            ':duration_weeks'  => (int) $data['duration_weeks'],
            ':compensation'    => (float) $data['compensation'],
            ':max_applicants'  => (int) ($data['max_applicants'] ?? MAX_APPLICANTS_DEFAULT),
            ':deadline'        => $data['deadline'] ?: null,
        ]);
    }

    /**
     * Update proyek
     */
    public function update(int $projectId, int $companyUserId, array $data): bool
    {
        $sql = "UPDATE `projects`
                SET `title` = :title,
                    `description` = :description,
                    `requirements` = :requirements,
                    `deliverables` = :deliverables,
                    `skills_required` = :skills_required,
                    `category` = :category,
                    `duration_weeks` = :duration_weeks,
                    `compensation` = :compensation,
                    `max_applicants` = :max_applicants,
                    `deadline` = :deadline
                WHERE `id` = :id AND `company_user_id` = :company_user_id
                  AND `status` = 'open'";

        return $this->execute($sql, [
            ':title'           => $data['title'],
            ':description'     => $data['description'],
            ':requirements'    => $data['requirements'] ?? null,
            ':deliverables'    => $data['deliverables'] ?? null,
            ':skills_required' => json_encode(array_filter(explode(',', $data['skills_required'] ?? ''))),
            ':category'        => $data['category'] ?? null,
            ':duration_weeks'  => (int) $data['duration_weeks'],
            ':compensation'    => (float) $data['compensation'],
            ':max_applicants'  => (int) ($data['max_applicants'] ?? MAX_APPLICANTS_DEFAULT),
            ':deadline'        => $data['deadline'] ?: null,
            ':id'              => $projectId,
            ':company_user_id' => $companyUserId,
        ]) > 0;
    }

    /**
     * Menghapus proyek (hanya yang masih open)
     */
    public function deleteByCompany(int $projectId, int $companyUserId): bool
    {
        $sql = "DELETE FROM `projects` 
                WHERE `id` = :id 
                  AND `company_user_id` = :company_user_id
                  AND `status` = 'open'";

        return $this->execute($sql, [
            ':id'              => $projectId,
            ':company_user_id' => $companyUserId,
        ]) > 0;
    }

    /**
     * Update status proyek
     */
    public function updateStatus(int $projectId, string $status): bool
    {
        $allowed = ['open', 'ongoing', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        return $this->execute(
            "UPDATE `projects` SET `status` = :status WHERE `id` = :id",
            [':status' => $status, ':id' => $projectId]
        ) > 0;
    }

    /**
     * Mendapatkan kategori unik untuk filter
     */
    public function getCategories(): array
    {
        $sql = "SELECT DISTINCT `category` FROM `projects` 
                WHERE `category` IS NOT NULL AND `status` = 'open' 
                ORDER BY `category` ASC";
        return array_column($this->query($sql), 'category');
    }

    /**
     * Statistik marketplace (untuk landing page)
     */
    public function getStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_projects,
                    SUM(CASE WHEN `status` = 'open' THEN 1 ELSE 0 END) AS open_projects,
                    SUM(CASE WHEN `status` = 'completed' THEN 1 ELSE 0 END) AS completed_projects
                FROM `projects`";

        return $this->queryOne($sql) ?? [];
    }
}

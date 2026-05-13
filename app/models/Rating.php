<?php
require_once APP_ROOT . '/core/Model.php';

/**
 * Rating Model
 * Mengelola sistem rating dua arah antara perusahaan dan seeker
 */
class Rating extends Model
{
    protected string $table = 'ratings';

    /**
     * Memberikan rating (generic untuk kedua arah)
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO `ratings` 
                (`application_id`, `rater_user_id`, `ratee_user_id`, `rating_type`,
                 `score`, `quality`, `communication`, `timeliness`, `review`)
                VALUES 
                (:application_id, :rater_user_id, :ratee_user_id, :rating_type,
                 :score, :quality, :communication, :timeliness, :review)";

        return $this->insert($sql, [
            ':application_id' => $data['application_id'],
            ':rater_user_id'  => $data['rater_user_id'],
            ':ratee_user_id'  => $data['ratee_user_id'],
            ':rating_type'    => $data['rating_type'],
            ':score'          => (int) $data['score'],
            ':quality'        => $data['quality'] ? (int) $data['quality'] : null,
            ':communication'  => $data['communication'] ? (int) $data['communication'] : null,
            ':timeliness'     => $data['timeliness'] ? (int) $data['timeliness'] : null,
            ':review'         => $data['review'] ?? null,
        ]);
    }

    /**
     * Cek apakah rating sudah pernah diberikan
     */
    public function hasRated(int $applicationId, int $raterUserId, string $type): bool
    {
        $result = $this->queryOne(
            "SELECT `id` FROM `ratings` 
             WHERE `application_id` = :app_id 
               AND `rater_user_id` = :rater_id 
               AND `rating_type` = :type",
            [':app_id' => $applicationId, ':rater_id' => $raterUserId, ':type' => $type]
        );
        return $result !== null;
    }

    /**
     * Mendapatkan semua rating yang diterima user (untuk portofolio)
     */
    public function getReceivedRatings(int $rateeUserId, string $type): array
    {
        $sql = "SELECT 
                    r.*,
                    u.`name`  AS rater_name,
                    p.`title` AS project_title
                FROM `ratings` r
                INNER JOIN `users` u ON r.`rater_user_id` = u.`id`
                INNER JOIN `applications` a ON r.`application_id` = a.`id`
                INNER JOIN `projects` p ON a.`project_id` = p.`id`
                WHERE r.`ratee_user_id` = :ratee_id
                  AND r.`rating_type` = :type
                ORDER BY r.`created_at` DESC";

        return $this->query($sql, [':ratee_id' => $rateeUserId, ':type' => $type]);
    }

    /**
     * Rata-rata rating berdasarkan sub-kategori untuk seorang user
     */
    public function getAveragesByUser(int $rateeUserId, string $type): array
    {
        $sql = "SELECT 
                    AVG(`score`)         AS avg_score,
                    AVG(`quality`)       AS avg_quality,
                    AVG(`communication`) AS avg_communication,
                    AVG(`timeliness`)    AS avg_timeliness,
                    COUNT(*)             AS total_reviews
                FROM `ratings`
                WHERE `ratee_user_id` = :ratee_id
                  AND `rating_type` = :type";

        return $this->queryOne($sql, [':ratee_id' => $rateeUserId, ':type' => $type]) ?? [];
    }
}

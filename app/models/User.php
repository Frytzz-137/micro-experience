<?php
require_once APP_ROOT . '/core/Model.php';

/**
 * User Model
 * Mengelola operasi database untuk tabel users, seeker_profiles, company_profiles
 */
class User extends Model
{
    protected string $table = 'users';

    /**
     * Mencari user berdasarkan email
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM `users` WHERE `email` = :email AND `is_active` = 1 LIMIT 1";
        return $this->queryOne($sql, [':email' => $email]);
    }

    /**
     * Mendaftarkan user baru (users + profile sesuai role)
     * Menggunakan transaksi untuk memastikan konsistensi data
     */
    public function register(array $userData): int
    {
        Database::beginTransaction();

        try {
            // Hash password sebelum disimpan
            $hashedPassword = password_hash($userData['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

            $sql = "INSERT INTO `users` (`email`, `password`, `role`, `name`) 
                    VALUES (:email, :password, :role, :name)";

            $userId = $this->insert($sql, [
                ':email'    => $userData['email'],
                ':password' => $hashedPassword,
                ':role'     => $userData['role'],
                ':name'     => $userData['name'],
            ]);

            // Buat profil berdasarkan role
            if ($userData['role'] === 'seeker') {
                $this->createSeekerProfile($userId);
            } else {
                $this->createCompanyProfile($userId, $userData['company_name'] ?? $userData['name']);
            }

            // Buat portfolio kosong untuk seeker
            if ($userData['role'] === 'seeker') {
                $this->createPortfolio($userId);
            }

            Database::commit();
            return $userId;

        } catch (Exception $e) {
            Database::rollback();
            Logger::error("Register gagal: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Verifikasi kredensial login
     * @return array|null Data user jika berhasil, null jika gagal
     */
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }

        // Hapus password dari data sebelum dikembalikan
        unset($user['password']);
        return $user;
    }

    /**
     * Mengambil profil lengkap user (join dengan tabel profil)
     */
    public function getFullProfile(int $userId): ?array
    {
        $user = $this->find($userId);
        if (!$user) {
            return null;
        }

        if ($user['role'] === 'seeker') {
            $profile = $this->getSeekerProfile($userId);
        } else {
            $profile = $this->getCompanyProfile($userId);
        }

        unset($user['password']);
        return array_merge($user, $profile ?? []);
    }

    /**
     * Mengambil profil seeker
     */
    public function getSeekerProfile(int $userId): ?array
    {
        $sql = "SELECT sp.* FROM `seeker_profiles` sp WHERE sp.`user_id` = :user_id";
        return $this->queryOne($sql, [':user_id' => $userId]);
    }

    /**
     * Mengambil profil perusahaan
     */
    public function getCompanyProfile(int $userId): ?array
    {
        $sql = "SELECT cp.* FROM `company_profiles` cp WHERE cp.`user_id` = :user_id";
        return $this->queryOne($sql, [':user_id' => $userId]);
    }

    /**
     * Update profil seeker
     */
    public function updateSeekerProfile(int $userId, array $data): bool
    {
        $sql = "UPDATE `seeker_profiles` 
                SET `headline` = :headline,
                    `bio` = :bio,
                    `skills` = :skills,
                    `education` = :education,
                    `location` = :location,
                    `linkedin_url` = :linkedin_url,
                    `github_url` = :github_url
                WHERE `user_id` = :user_id";

        return $this->execute($sql, [
            ':headline'    => $data['headline'] ?? null,
            ':bio'         => $data['bio'] ?? null,
            ':skills'      => json_encode($data['skills'] ?? []),
            ':education'   => $data['education'] ?? null,
            ':location'    => $data['location'] ?? null,
            ':linkedin_url'=> $data['linkedin_url'] ?? null,
            ':github_url'  => $data['github_url'] ?? null,
            ':user_id'     => $userId,
        ]) > 0;
    }

    /**
     * Update profil perusahaan
     */
    public function updateCompanyProfile(int $userId, array $data): bool
    {
        $sql = "UPDATE `company_profiles`
                SET `company_name` = :company_name,
                    `industry` = :industry,
                    `description` = :description,
                    `website` = :website,
                    `location` = :location,
                    `employee_size` = :employee_size
                WHERE `user_id` = :user_id";

        return $this->execute($sql, [
            ':company_name'  => $data['company_name'],
            ':industry'      => $data['industry'] ?? null,
            ':description'   => $data['description'] ?? null,
            ':website'       => $data['website'] ?? null,
            ':location'      => $data['location'] ?? null,
            ':employee_size' => $data['employee_size'] ?? null,
            ':user_id'       => $userId,
        ]) > 0;
    }

    /**
     * Update rata-rata rating seeker
     */
    public function updateSeekerRating(int $userId): void
    {
        $sql = "UPDATE `seeker_profiles` sp
                SET `avg_rating` = (
                    SELECT COALESCE(AVG(r.`score`), 0)
                    FROM `ratings` r
                    INNER JOIN `applications` a ON r.`application_id` = a.`id`
                    WHERE r.`ratee_user_id` = :user_id
                      AND r.`rating_type` = 'company_to_seeker'
                ),
                `total_projects` = (
                    SELECT COUNT(DISTINCT a.`id`)
                    FROM `applications` a
                    WHERE a.`seeker_user_id` = :user_id2
                      AND a.`status` = 'completed'
                )
                WHERE sp.`user_id` = :user_id3";

        $this->execute($sql, [
            ':user_id'  => $userId,
            ':user_id2' => $userId,
            ':user_id3' => $userId,
        ]);
    }

    /**
     * Cek apakah email sudah terdaftar
     */
    public function emailExists(string $email): bool
    {
        $result = $this->queryOne(
            "SELECT id FROM `users` WHERE `email` = :email",
            [':email' => $email]
        );
        return $result !== null;
    }

    // ── Private helpers ───────────────────────────────────────

    private function createSeekerProfile(int $userId): void
    {
        $sql = "INSERT INTO `seeker_profiles` (`user_id`) VALUES (:user_id)";
        $this->execute($sql, [':user_id' => $userId]);
    }

    private function createCompanyProfile(int $userId, string $companyName): void
    {
        $sql = "INSERT INTO `company_profiles` (`user_id`, `company_name`) VALUES (:user_id, :company_name)";
        $this->execute($sql, [':user_id' => $userId, ':company_name' => $companyName]);
    }

    private function createPortfolio(int $userId): void
    {
        $sql = "INSERT INTO `portfolios` (`user_id`) VALUES (:user_id)";
        $this->execute($sql, [':user_id' => $userId]);
    }
}

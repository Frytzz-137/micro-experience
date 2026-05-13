<?php
require_once APP_ROOT . '/core/Model.php';

/**
 * Payment Model
 * Simulasi sistem escrow pembayaran
 */
class Payment extends Model
{
    protected string $table = 'payments';

    /**
     * Membuat record pembayaran baru (status: pending)
     */
    public function create(int $applicationId, float $amount): int
    {
        $platformFee = $amount * (PLATFORM_FEE_PERCENT / 100);
        $netAmount   = $amount - $platformFee;

        $sql = "INSERT INTO `payments` 
                (`application_id`, `amount`, `platform_fee`, `net_amount`, 
                 `status`, `transaction_ref`)
                VALUES 
                (:application_id, :amount, :platform_fee, :net_amount, 
                 'pending', :transaction_ref)";

        return $this->insert($sql, [
            ':application_id' => $applicationId,
            ':amount'          => $amount,
            ':platform_fee'    => $platformFee,
            ':net_amount'      => $netAmount,
            ':transaction_ref' => generateTransactionRef(),
        ]);
    }

    /**
     * Kunci dana ke escrow setelah kandidat diterima
     */
    public function escrow(int $paymentId): bool
    {
        $sql = "UPDATE `payments` 
                SET `status` = 'escrowed', `escrowed_at` = NOW()
                WHERE `id` = :id AND `status` = 'pending'";

        return $this->execute($sql, [':id' => $paymentId]) > 0;
    }

    /**
     * Cairkan dana setelah proyek selesai
     */
    public function release(int $applicationId): bool
    {
        $sql = "UPDATE `payments`
                SET `status` = 'released', `released_at` = NOW()
                WHERE `application_id` = :application_id AND `status` = 'escrowed'";

        return $this->execute($sql, [':application_id' => $applicationId]) > 0;
    }

    /**
     * Refund dana (jika proyek dibatalkan)
     */
    public function refund(int $applicationId): bool
    {
        $sql = "UPDATE `payments`
                SET `status` = 'refunded'
                WHERE `application_id` = :application_id AND `status` = 'escrowed'";

        return $this->execute($sql, [':application_id' => $applicationId]) > 0;
    }

    /**
     * Mendapatkan pembayaran berdasarkan application ID
     */
    public function getByApplication(int $applicationId): ?array
    {
        return $this->queryOne(
            "SELECT * FROM `payments` WHERE `application_id` = :application_id",
            [':application_id' => $applicationId]
        );
    }

    /**
     * Statistik pembayaran untuk seeker (total penghasilan)
     */
    public function getSeekerEarnings(int $seekerUserId): array
    {
        $sql = "SELECT 
                    SUM(CASE WHEN pay.`status` = 'released' THEN pay.`net_amount` ELSE 0 END) AS total_earned,
                    SUM(CASE WHEN pay.`status` = 'escrowed' THEN pay.`amount` ELSE 0 END)     AS pending_amount,
                    COUNT(CASE WHEN pay.`status` = 'released' THEN 1 END)                      AS paid_count
                FROM `payments` pay
                INNER JOIN `applications` a ON pay.`application_id` = a.`id`
                WHERE a.`seeker_user_id` = :user_id";

        return $this->queryOne($sql, [':user_id' => $seekerUserId]) ?? [];
    }

    /**
     * Statistik pembayaran untuk perusahaan (total pengeluaran)
     */
    public function getCompanySpending(int $companyUserId): array
    {
        $sql = "SELECT 
                    SUM(CASE WHEN pay.`status` = 'released' THEN pay.`amount` ELSE 0 END) AS total_spent,
                    SUM(CASE WHEN pay.`status` = 'escrowed' THEN pay.`amount` ELSE 0 END) AS escrowed_amount
                FROM `payments` pay
                INNER JOIN `applications` a ON pay.`application_id` = a.`id`
                INNER JOIN `projects` p ON a.`project_id` = p.`id`
                WHERE p.`company_user_id` = :user_id";

        return $this->queryOne($sql, [':user_id' => $companyUserId]) ?? [];
    }
}

<?php
/**
 * Base Model
 * Menyediakan operasi database dasar dengan prepared statements (PDO)
 * Semua model mewarisi class ini
 */
abstract class Model
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Menjalankan query SELECT dan mengembalikan semua baris
     *
     * @param string $sql   Query SQL dengan named placeholder
     * @param array  $params Parameter untuk binding
     * @return array
     */
    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->prepare($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Menjalankan query SELECT dan mengembalikan satu baris
     */
    protected function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->prepare($sql, $params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Menjalankan query INSERT/UPDATE/DELETE
     * @return int Jumlah baris yang terpengaruh
     */
    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->prepare($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Menjalankan INSERT dan mengembalikan last insert ID
     */
    protected function insert(string $sql, array $params = []): int
    {
        $this->prepare($sql, $params);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Mencari satu record berdasarkan primary key
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id LIMIT 1";
        return $this->queryOne($sql, [':id' => $id]);
    }

    /**
     * Mengambil semua record dari tabel
     */
    public function all(string $orderBy = 'id', string $direction = 'DESC'): array
    {
        $direction = strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC';
        $sql = "SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$direction}";
        return $this->query($sql);
    }

    /**
     * Menghitung total record
     */
    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM `{$this->table}`";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $result = $this->queryOne($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Menghapus record berdasarkan primary key
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id";
        return $this->execute($sql, [':id' => $id]) > 0;
    }

    /**
     * Prepare statement dengan parameter binding (anti SQL Injection)
     */
    private function prepare(string $sql, array $params): PDOStatement
    {
        try {
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue($key, $value, $type);
            }
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            Logger::error("Query Error: {$e->getMessage()} | SQL: {$sql}");
            throw new RuntimeException('Terjadi kesalahan pada database.');
        }
    }
}

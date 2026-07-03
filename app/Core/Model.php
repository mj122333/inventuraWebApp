<?php

namespace App\Core;

/**
 * Bazni model. Konkretni modeli definiraju $table i dodaju domenske metode.
 * Sav pristup bazi ide kroz $this->db.
 */
abstract class Model
{
    protected Database $db;
    protected string $table = '';

    public function __construct()
    {
        $this->db = Database::instance();
    }

    /** Svi zapisi. */
    public function all(string $orderBy = 'id ASC'): array
    {
        return $this->db->select("SELECT * FROM {$this->table} ORDER BY {$orderBy}");
    }

    /** Jedan zapis po id-u. */
    public function find($id): ?array
    {
        return $this->db->selectOne("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
    }

    /** Obriši zapis po id-u. */
    public function delete($id): int
    {
        return $this->db->execute("DELETE FROM {$this->table} WHERE id = ?", [$id]);
    }

    /** Broj zapisa. */
    public function count(): int
    {
        return (int)$this->db->scalar("SELECT COUNT(*) FROM {$this->table}");
    }
}

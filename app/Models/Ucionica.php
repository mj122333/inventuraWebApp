<?php

namespace App\Models;

use App\Core\Model;

/**
 * Učionice.
 */
class Ucionica extends Model
{
    protected string $table = 'vl_ucionice';

    public function findByBarkod(string $barkod): ?array
    {
        return $this->db->selectOne(
            "SELECT * FROM {$this->table} WHERE barkod = ?",
            [$barkod]
        );
    }

    public function create(string $oznaka, string $opis): int
    {
        return $this->db->insert(
            "INSERT INTO {$this->table} (oznaka, opis, barkod) VALUES (?, ?, '')",
            [$oznaka, $opis]
        );
    }

    public function update(int $id, string $oznaka, string $opis): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET oznaka = ?, opis = ? WHERE id = ?",
            [$oznaka, $opis, $id]
        );
    }

    public function setBarkod(int $id, string $barkod): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET barkod = ? WHERE id = ?",
            [$barkod, $id]
        );
    }

    /** Zbroj količina opreme po učionici (za graf). */
    public function stockSums(): array
    {
        return $this->db->select(
            "SELECT s.ucionica_id, u.oznaka, SUM(s.kolicina) AS kolicina_sum
             FROM vl_stanje s
             JOIN {$this->table} u ON s.ucionica_id = u.id
             WHERE s.otpisano = 0
             GROUP BY s.ucionica_id, u.oznaka"
        );
    }
}

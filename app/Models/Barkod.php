<?php

namespace App\Models;

use App\Core\Model;

/**
 * Barkodovi proizvoda (EAN-13).
 */
class Barkod extends Model
{
    protected string $table = 'vl_barkodovi';

    public function allCodes(): array
    {
        $rows = $this->db->select("SELECT barkod FROM {$this->table}");
        return array_column($rows, 'barkod');
    }

    public function forProizvod(int $proizvodId): ?array
    {
        return $this->db->selectOne(
            "SELECT * FROM {$this->table} WHERE proizvod_id = ?",
            [$proizvodId]
        );
    }

    public function proizvodIdByBarkod(string $barkod): ?int
    {
        $id = $this->db->scalar(
            "SELECT proizvod_id FROM {$this->table} WHERE barkod = ?",
            [$barkod]
        );
        return $id === false ? null : (int)$id;
    }

    public function create(int $proizvodId, string $barkod): int
    {
        return $this->db->insert(
            "INSERT INTO {$this->table} (proizvod_id, barkod) VALUES (?, ?)",
            [$proizvodId, $barkod]
        );
    }
}

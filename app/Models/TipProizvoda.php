<?php

namespace App\Models;

use App\Core\Model;

/**
 * Tipovi proizvoda (kamera, laptop, monitor...).
 */
class TipProizvoda extends Model
{
    protected string $table = 'vl_tipovi_proizvoda';

    /** Tipovi s brojem proizvoda po tipu. */
    public function withCounts(): array
    {
        return $this->db->select(
            "SELECT t.id AS tip_id, t.tip, COALESCE(COUNT(p.tip_id), 0) AS kolicina
             FROM {$this->table} t
             LEFT JOIN vl_proizvodi p ON p.tip_id = t.id
             GROUP BY t.id, t.tip"
        );
    }

    public function create(string $tip): int
    {
        return $this->db->insert("INSERT INTO {$this->table} (tip) VALUES (?)", [$tip]);
    }
}

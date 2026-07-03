<?php

namespace App\Models;

use App\Core\Model;

/**
 * Sirovi zapisi skeniranja (log).
 */
class Scan extends Model
{
    protected string $table = 'vl_scan';

    public function log(string $value, string $standard): int
    {
        return $this->db->insert(
            "INSERT INTO {$this->table} (value, standard) VALUES (?, ?)",
            [$value, $standard]
        );
    }
}

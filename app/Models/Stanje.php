<?php

namespace App\Models;

use App\Core\Model;

/**
 * Stanje - trenutna zaliha opreme po učionicama.
 */
class Stanje extends Model
{
    protected string $table = 'vl_stanje';

    /** Trenutno (neotpisano) stanje s nazivima učionica i proizvoda. */
    public function trenutno(): array
    {
        return $this->db->select(
            "SELECT s.*, u.oznaka AS ucionica, b.barkod, p.naziv, p.slika
             FROM {$this->table} s
             INNER JOIN vl_barkodovi b ON b.proizvod_id = s.proizvod_id
             INNER JOIN vl_ucionice u ON u.id = s.ucionica_id
             INNER JOIN vl_proizvodi p ON p.id = s.proizvod_id
             WHERE s.otpisano = 0
             ORDER BY p.id"
        );
    }

    /** Stanje pripremljeno za usporedbu (ključ 'par' = proizvod_ucionica). */
    public function forUsporedba(): array
    {
        $rows = $this->db->select(
            "SELECT p.slika, CONCAT(s.proizvod_id, '_', s.ucionica_id) AS par,
                    s.proizvod_id, s.kolicina, b.barkod, u.id AS ucionica_id,
                    u.oznaka AS ucionica, p.naziv
             FROM {$this->table} s
             INNER JOIN vl_ucionice u ON s.ucionica_id = u.id
             INNER JOIN vl_proizvodi p ON s.proizvod_id = p.id
             INNER JOIN vl_barkodovi b ON b.proizvod_id = s.proizvod_id
             WHERE s.otpisano = 0
             ORDER BY s.proizvod_id"
        );

        $keyed = [];
        foreach ($rows as $row) {
            $keyed[$row['par']] = $row;
        }
        return $keyed;
    }

    public function create(int $proizvodId, int $ucionicaId, int $kolicina): int
    {
        return $this->db->insert(
            "INSERT INTO {$this->table} (proizvod_id, ucionica_id, kolicina) VALUES (?, ?, ?)",
            [$proizvodId, $ucionicaId, $kolicina]
        );
    }

    public function setKolicina(int $proizvodId, int $ucionicaId, int $kolicina): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET kolicina = ? WHERE proizvod_id = ? AND ucionica_id = ?",
            [$kolicina, $proizvodId, $ucionicaId]
        );
    }

    public function otpisi(int $proizvodId, int $ucionicaId): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET otpisano = 1 WHERE proizvod_id = ? AND ucionica_id = ?",
            [$proizvodId, $ucionicaId]
        );
    }
}

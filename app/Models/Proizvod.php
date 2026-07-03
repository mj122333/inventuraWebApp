<?php

namespace App\Models;

use App\Core\Model;

/**
 * Proizvodi (oprema).
 */
class Proizvod extends Model
{
    protected string $table = 'vl_proizvodi';

    /** Svi proizvodi s tipom i barkodom. */
    public function withTipAndBarkod(): array
    {
        return $this->db->select(
            "SELECT p.*, t.tip, b.barkod
             FROM {$this->table} p
             INNER JOIN vl_barkodovi b ON p.id = b.proizvod_id
             INNER JOIN vl_tipovi_proizvoda t ON t.id = p.tip_id
             ORDER BY p.id DESC"
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO {$this->table} (tip_id, naziv, opis, pocetna_vrij, vrij_knjig, koef)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['tip_id'],
                $data['naziv'],
                $data['opis'],
                $data['vrij'],
                $data['vrij'],
                $data['koef'],
            ]
        );
    }

    public function setSlika(int $id, string $slika): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET slika = ? WHERE id = ?",
            [$slika, $id]
        );
    }

    /** Amortizacija knjigovodstvene vrijednosti (obračun). */
    public function obracun(): void
    {
        $this->db->execute(
            "UPDATE {$this->table}
             SET vrij_knjig = GREATEST(0, vrij_knjig - (pocetna_vrij * koef))"
        );
    }

    /** Broj proizvoda po tipu (za graf). */
    public function countsByTip(): array
    {
        return $this->db->select(
            "SELECT p.tip_id, COUNT(*) AS kolicina, t.tip
             FROM {$this->table} p
             INNER JOIN vl_tipovi_proizvoda t ON t.id = p.tip_id
             GROUP BY p.tip_id, t.tip"
        );
    }
}

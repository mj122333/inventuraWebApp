<?php

namespace App\Models;

use App\Core\Model;

/**
 * Evidencija - zapisi skeniranja tijekom inventure.
 */
class Evidencija extends Model
{
    protected string $table = 'vl_evidencija';

    public function create(int $proizvodId, int $ucionicaId, int $userId, int $inventuraId): int
    {
        return $this->db->insert(
            "INSERT INTO {$this->table} (proizvod_id, ucionica_id, datum, vrijeme, user_id, inventura_id)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$proizvodId, $ucionicaId, date('Y-m-d'), date('H:i:s'), $userId, $inventuraId]
        );
    }

    /** Poništi evidenciju (soft delete). */
    public function deactivate(int $id): void
    {
        $this->db->execute("UPDATE {$this->table} SET aktivno = 0 WHERE id = ?", [$id]);
    }

    /**
     * Filtrirani popis evidencije (pretraga + učionica + korisnik + inventura).
     * $filters: search, ucionica (oznaka), user (id), inventura (id).
     */
    public function filter(array $filters, int $defaultInventuraId): array
    {
        $params = ['%' . ($filters['search'] ?? '') . '%'];
        $where = '';

        if (!empty($filters['ucionica'])) {
            $where .= ' AND u.oznaka = ?';
            $params[] = $filters['ucionica'];
        }
        if (!empty($filters['inventura'])) {
            $where .= ' AND e.inventura_id = ?';
            $params[] = $filters['inventura'];
        } else {
            $where .= ' AND e.inventura_id = ?';
            $params[] = $defaultInventuraId;
        }
        if (!empty($filters['user'])) {
            $where .= ' AND e.user_id = ?';
            $params[] = $filters['user'];
        }

        $sql = "SELECT usr.ime, usr.prezime, e.*, b.barkod, usr.username,
                       u.oznaka AS ucionica, p.naziv
                FROM {$this->table} e
                INNER JOIN vl_users usr ON e.user_id = usr.id
                INNER JOIN vl_ucionice u ON e.ucionica_id = u.id
                INNER JOIN vl_proizvodi p ON e.proizvod_id = p.id
                INNER JOIN vl_barkodovi b ON b.proizvod_id = e.proizvod_id
                WHERE p.naziv LIKE ? AND e.aktivno = 1 {$where}
                ORDER BY e.id DESC";

        return $this->db->select($sql, $params);
    }

    /** Agregirana evidencija za usporedbu sa stanjem (grupirano po proizvod+učionica). */
    public function aggregatedForInventura(int $inventuraId): array
    {
        return $this->db->select(
            "SELECT p.slika, CONCAT(e.proizvod_id, '_', e.ucionica_id) AS par,
                    p.id AS proizvod_id, COUNT(*) AS kolicina, b.barkod,
                    u.id AS ucionica_id, u.oznaka AS ucionica, p.naziv
             FROM {$this->table} e
             INNER JOIN vl_ucionice u ON e.ucionica_id = u.id
             INNER JOIN vl_proizvodi p ON e.proizvod_id = p.id
             INNER JOIN vl_barkodovi b ON b.proizvod_id = e.proizvod_id
             WHERE e.aktivno = 1 AND e.inventura_id = ?
             GROUP BY e.proizvod_id, e.ucionica_id, p.slika, b.barkod, u.id, u.oznaka, p.naziv, p.id
             ORDER BY p.id",
            [$inventuraId]
        );
    }
}

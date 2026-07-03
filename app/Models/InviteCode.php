<?php

namespace App\Models;

use App\Core\Model;

/**
 * Pozivni kodovi za registraciju novih korisnika.
 */
class InviteCode extends Model
{
    protected string $table = 'vl_invite_codes';

    /** Postavi (ili osvježi) pozivni kod za admina. */
    public function upsertForUser(int $userId, string $kod): void
    {
        $exists = $this->db->scalar("SELECT 1 FROM {$this->table} WHERE user_id = ?", [$userId]);
        if ($exists) {
            $this->db->execute("UPDATE {$this->table} SET kod = ? WHERE user_id = ?", [$kod, $userId]);
        } else {
            $this->db->insert("INSERT INTO {$this->table} (kod, user_id) VALUES (?, ?)", [$kod, $userId]);
        }
    }

    /** Pronađi vlasnika (admina) valjanog pozivnog koda. */
    public function findOwner(string $kod): ?array
    {
        return $this->db->selectOne(
            "SELECT u.id AS admin_id, u.username AS pozivatelj
             FROM {$this->table} c
             INNER JOIN vl_users u ON c.user_id = u.id
             WHERE c.kod = ?",
            [$kod]
        );
    }

    public function recordInvite(int $adminId, int $userId): void
    {
        $this->db->insert(
            "INSERT INTO vl_pozvani (admin_id, user_id) VALUES (?, ?)",
            [$adminId, $userId]
        );
    }
}

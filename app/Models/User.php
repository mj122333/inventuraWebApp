<?php

namespace App\Models;

use App\Core\Model;

/**
 * Korisnici + upravljanje sesijskim tokenima i ulogama.
 */
class User extends Model
{
    protected string $table = 'vl_users';

    public function findByUsername(string $username): ?array
    {
        return $this->db->selectOne(
            "SELECT * FROM {$this->table} WHERE username = ?",
            [$username]
        );
    }

    public function usernameTaken(string $username, ?int $exceptId = null): bool
    {
        if ($exceptId !== null) {
            return (bool)$this->db->scalar(
                "SELECT 1 FROM {$this->table} WHERE username = ? AND id != ?",
                [$username, $exceptId]
            );
        }
        return (bool)$this->db->scalar(
            "SELECT 1 FROM {$this->table} WHERE username = ?",
            [$username]
        );
    }

    public function usernameOrEmailTaken(string $username, string $email): bool
    {
        return (bool)$this->db->scalar(
            "SELECT 1 FROM {$this->table} WHERE username = ? OR email = ?",
            [$username, $email]
        );
    }

    /** Kreiraj korisnika sa sigurnim hashom lozinke. */
    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO {$this->table} (ime, prezime, username, email, password, role, datum_registracije)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['ime'],
                $data['prezime'],
                $data['username'],
                $data['email'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['role'] ?? 'user',
                date('Y-m-d H:i:s'),
            ]
        );
    }

    /**
     * Provjeri lozinku. Podržava transparentnu migraciju starih MD5 hasheva
     * na bcrypt pri uspješnoj prijavi.
     */
    public function verifyPassword(array $user, string $password): bool
    {
        $stored = $user['password'] ?? '';

        // Stari MD5 hash (32 hex znaka)
        if (preg_match('/^[a-f0-9]{32}$/i', $stored)) {
            if (hash_equals($stored, md5($password))) {
                $this->rehashPassword((int)$user['id'], $password);
                return true;
            }
            return false;
        }

        return password_verify($password, $stored);
    }

    private function rehashPassword(int $id, string $password): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET password = ? WHERE id = ?",
            [password_hash($password, PASSWORD_DEFAULT), $id]
        );
    }

    public function updateProfile(int $id, string $ime, string $prezime, string $username): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET ime = ?, prezime = ?, username = ? WHERE id = ?",
            [$ime, $prezime, $username, $id]
        );
    }

    public function changeRole(int $id, string $role): void
    {
        $this->db->execute(
            "UPDATE {$this->table} SET role = ? WHERE id = ?",
            [$role, $id]
        );
    }

    // --- Sesijski tokeni (remember me) ---

    public function upsertSessionToken(int $userId, string $token, string $expiry): void
    {
        $exists = $this->db->scalar(
            "SELECT 1 FROM vl_session_cookies WHERE user_id = ?",
            [$userId]
        );
        if ($exists) {
            $this->db->execute(
                "UPDATE vl_session_cookies SET token = ?, expiry = ? WHERE user_id = ?",
                [$token, $expiry, $userId]
            );
        } else {
            $this->db->insert(
                "INSERT INTO vl_session_cookies (user_id, token, expiry) VALUES (?, ?, ?)",
                [$userId, $token, $expiry]
            );
        }
    }

    public function findByValidSessionToken(string $token): ?array
    {
        return $this->db->selectOne(
            "SELECT u.* FROM {$this->table} u
             INNER JOIN vl_session_cookies c ON c.user_id = u.id
             WHERE c.token = ? AND c.expiry > NOW()",
            [$token]
        );
    }

    public function deleteSessionToken(string $token): void
    {
        $this->db->execute("DELETE FROM vl_session_cookies WHERE token = ?", [$token]);
    }
}

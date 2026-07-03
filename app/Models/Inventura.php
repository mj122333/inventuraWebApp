<?php

namespace App\Models;

use App\Core\Model;

/**
 * Inventure (popisi). U svakom trenutku postoji najviše jedna aktivna.
 */
class Inventura extends Model
{
    protected string $table = 'vl_inventura';

    public function latest(): ?array
    {
        return $this->db->selectOne("SELECT * FROM {$this->table} ORDER BY id DESC LIMIT 1");
    }

    /** Id zadnje inventure ili -1. */
    public function lastId(): int
    {
        $id = $this->db->scalar("SELECT id FROM {$this->table} ORDER BY id DESC LIMIT 1");
        return $id === false ? -1 : (int)$id;
    }

    /** Je li zadnja inventura aktivna. */
    public function isActive(): bool
    {
        return (bool)$this->db->scalar(
            "SELECT aktivno+0 FROM {$this->table} ORDER BY id DESC LIMIT 1"
        );
    }

    public function pocetak(): ?string
    {
        $val = $this->db->scalar("SELECT pocetak FROM {$this->table} ORDER BY id DESC LIMIT 1");
        return $val === false ? null : $val;
    }

    public function idRange(): array
    {
        return $this->db->selectOne(
            "SELECT MIN(id) AS min_id, MAX(id) AS max_id FROM {$this->table}"
        ) ?? ['min_id' => null, 'max_id' => null];
    }

    /** Pokreni novu ili zaustavi trenutnu inventuru. Vraća 'started' | 'stopped'. */
    public function toggle(): string
    {
        if ($this->isActive()) {
            $this->db->execute(
                "UPDATE {$this->table} SET kraj = ?, aktivno = 0 WHERE id = ?",
                [date('Y-m-d H:i:s'), $this->lastId()]
            );
            return 'stopped';
        }
        $this->db->insert(
            "INSERT INTO {$this->table} (pocetak, aktivno) VALUES (?, 1)",
            [date('Y-m-d H:i:s')]
        );
        return 'started';
    }
}

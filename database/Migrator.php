<?php

/**
 * Migrator — primjenjuje shemu iz database/schema.php na MySQL bazu.
 * Bez frameworka; koristi PDO i introspekciju (SHOW TABLES / SHOW COLUMNS).
 *
 * Ključno: "migrate" je NEDESTRUKTIVAN — kreira tablice/stupce koji nedostaju,
 * ali nikad ne briše ni ne mijenja postojeće (čuva postojeće podatke).
 */
class Migrator
{
    private PDO $pdo;
    private array $schema;

    public function __construct()
    {
        $this->schema = require __DIR__ . '/schema.php';
        $this->connect();
    }

    /** Spoji se na server, kreiraj bazu ako ne postoji, pa je odaberi. */
    private function connect(): void
    {
        $pdo = new PDO(
            'mysql:host=' . DB_SERVERNAME . ';charset=utf8mb4',
            DB_USERNAME,
            DB_PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
        $pdo->exec('USE `' . DB_NAME . '`');
        $this->pdo = $pdo;
    }

    // ---- Komande ----------------------------------------------------------

    /** Kreira tablice/stupce koji nedostaju. Ne dira postojeće. */
    public function migrate(): void
    {
        $this->line("Migracija baze `" . DB_NAME . "`\n");
        $existingTables = $this->tables();

        foreach ($this->schema as $table => $columns) {
            if (!in_array($table, $existingTables, true)) {
                $this->createTable($table, $columns);
                $this->ok("kreirana tablica {$table}");
                continue;
            }

            $existingCols = $this->columns($table);
            $added = 0;
            $after = null;
            foreach ($columns as $col => $def) {
                if (!in_array($col, $existingCols, true)) {
                    $sql = "ALTER TABLE `{$table}` ADD COLUMN `{$col}` {$this->stripPk($def)}"
                        . ($after ? " AFTER `{$after}`" : '');
                    $this->pdo->exec($sql);
                    $this->ok("  + {$table}.{$col}");
                    $added++;
                }
                $after = $col;
            }
            if ($added === 0) {
                $this->dim("bez promjena: {$table}");
            }
        }
        $this->line("\nGotovo.");
    }

    /** Prikaz razlika sheme i baze (ne mijenja ništa). */
    public function status(): void
    {
        $this->line("Status baze `" . DB_NAME . "`\n");
        $existingTables = $this->tables();

        foreach ($this->schema as $table => $columns) {
            if (!in_array($table, $existingTables, true)) {
                $this->warn("nedostaje tablica: {$table}");
                continue;
            }
            $existingCols = $this->columns($table);
            $missing = array_diff(array_keys($columns), $existingCols);
            $extra   = array_diff($existingCols, array_keys($columns));

            if (!$missing && !$extra) {
                $this->ok("{$table} — ok");
            } else {
                $this->warn("{$table}");
                foreach ($missing as $m) $this->line("    nedostaje stupac: {$m}");
                foreach ($extra as $x)   $this->dim("    višak u bazi:    {$x}");
            }
        }
    }

    /** DESTRUKTIVNO: briše sve tablice iz sheme i kreira ih ispočetka. */
    public function fresh(): void
    {
        $this->warn("PAŽNJA: fresh briše sve podatke u tablicama sheme!\n");
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach (array_keys($this->schema) as $table) {
            $this->pdo->exec("DROP TABLE IF EXISTS `{$table}`");
            $this->dim("obrisana: {$table}");
        }
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        $this->line('');
        $this->migrate();
    }

    /** Dodaje početnog admina ako nema nijednog korisnika. */
    public function seed(): void
    {
        $count = (int)$this->pdo->query('SELECT COUNT(*) FROM vl_users')->fetchColumn();
        if ($count > 0) {
            $this->dim("Preskačem seed — već postoji {$count} korisnika.");
            return;
        }
        $stmt = $this->pdo->prepare(
            "INSERT INTO vl_users (ime, prezime, username, email, password, role, datum_registracije)
             VALUES ('Admin', 'Admin', 'admin', 'admin@example.com', ?, 'admin', NOW())"
        );
        $stmt->execute([password_hash('admin123', PASSWORD_DEFAULT)]);
        $this->ok("Kreiran admin — korisnik: admin / lozinka: admin123 (promijeni je!)");
    }

    // ---- Pomoćno ----------------------------------------------------------

    private function createTable(string $table, array $columns): void
    {
        $defs = [];
        foreach ($columns as $col => $def) {
            $defs[] = "  `{$col}` {$def}";
        }
        $sql = "CREATE TABLE `{$table}` (\n" . implode(",\n", $defs)
            . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        $this->pdo->exec($sql);
    }

    /** Za ADD COLUMN maknemo PRIMARY KEY/AUTO_INCREMENT dio. */
    private function stripPk(string $def): string
    {
        return trim(str_ireplace(['AUTO_INCREMENT', 'PRIMARY KEY'], '', $def));
    }

    private function tables(): array
    {
        return $this->pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    }

    private function columns(string $table): array
    {
        return $this->pdo->query("SHOW COLUMNS FROM `{$table}`")->fetchAll(PDO::FETCH_COLUMN);
    }

    private function line(string $s): void { echo $s . "\n"; }
    private function ok(string $s): void   { echo "  \033[32m✓\033[0m {$s}\n"; }
    private function warn(string $s): void { echo "  \033[33m!\033[0m {$s}\n"; }
    private function dim(string $s): void  { echo "  \033[90m·\033[0m {$s}\n"; }
}

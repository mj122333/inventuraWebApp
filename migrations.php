<?php

/**
 * CLI za migracije baze.
 *
 * Upotreba:
 *     php migrations.php migrate    Dodaje tablice/stupce koji nedostaju (nedestruktivno)
 *     php migrations.php status     Prikazuje razlike sheme i baze
 *     php migrations.php fresh      Briše sve tablice iz sheme i kreira ispočetka (+seed)
 *     php migrations.php seed       Dodaje početnog admina ako nema korisnika
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Ova skripta se pokreće samo iz komandne linije.\n");
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/database/Migrator.php';

$command = $argv[1] ?? 'help';

try {
    $migrator = new Migrator();
} catch (PDOException $e) {
    fwrite(STDERR, "Greška pri spajanju na bazu: " . $e->getMessage() . "\n");
    fwrite(STDERR, "Provjeri config/config.local.php (kredencijali) i je li MySQL pokrenut.\n");
    exit(1);
}

switch ($command) {
    case 'migrate':
        $migrator->migrate();
        break;
    case 'status':
        $migrator->status();
        break;
    case 'fresh':
        $migrator->fresh();
        $migrator->seed();
        break;
    case 'seed':
        $migrator->seed();
        break;
    default:
        echo <<<TXT
        Migracije baze — dostupne komande:

          php migrations.php migrate    Dodaje tablice/stupce koji nedostaju (čuva podatke)
          php migrations.php status     Prikaz razlika između sheme i baze
          php migrations.php fresh      DESTRUKTIVNO: sve ispočetka + seed
          php migrations.php seed       Dodaje početnog admina (admin / admin123)

        Shema se uređuje u: database/schema.php

        TXT;
}

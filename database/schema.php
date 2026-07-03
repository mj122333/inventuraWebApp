<?php

/**
 * SHEMA BAZE — jedini izvor istine za strukturu tablica.
 *
 * Ovdje pišeš sve promjene vezane za bazu. Pokreni ih preko:
 *     php migrations.php migrate     (nedestruktivno: dodaje tablice/stupce koji nedostaju)
 *     php migrations.php status      (prikaz razlika između sheme i baze)
 *     php migrations.php fresh       (DESTRUKTIVNO: briše sve i kreira ispočetka)
 *     php migrations.php seed        (dodaje početnog admina ako nema korisnika)
 *
 * Format: 'ime_tablice' => ['stupac' => 'SQL definicija', ...]
 * "migrate" nikad ne mijenja ni ne briše postojeće stupce — samo dodaje nove.
 */

return [

    'vl_users' => [
        'id'                 => 'INT AUTO_INCREMENT PRIMARY KEY',
        'ime'                => 'VARCHAR(32) NOT NULL',
        'prezime'            => 'VARCHAR(32) NOT NULL',
        'username'           => 'VARCHAR(30) DEFAULT NULL',
        'email'              => 'VARCHAR(100) DEFAULT NULL',
        'password'           => 'VARCHAR(255) DEFAULT NULL',
        'role'               => "VARCHAR(32) NOT NULL DEFAULT 'user'",
        'datum_registracije' => 'DATETIME NOT NULL',
    ],

    'vl_session_cookies' => [
        'id'      => 'INT AUTO_INCREMENT PRIMARY KEY',
        'user_id' => 'INT DEFAULT NULL',
        'expiry'  => 'DATETIME NOT NULL',
        'token'   => 'VARCHAR(64) DEFAULT NULL',
    ],

    'vl_invite_codes' => [
        'id'      => 'INT AUTO_INCREMENT PRIMARY KEY',
        'kod'     => 'VARCHAR(8) DEFAULT NULL',
        'user_id' => 'INT DEFAULT NULL',
    ],

    'vl_pozvani' => [
        'id'       => 'INT AUTO_INCREMENT PRIMARY KEY',
        'admin_id' => 'INT DEFAULT NULL',
        'user_id'  => 'INT DEFAULT NULL',
    ],

    'vl_tipovi_proizvoda' => [
        'id'  => 'INT AUTO_INCREMENT PRIMARY KEY',
        'tip' => 'VARCHAR(64) DEFAULT NULL',
    ],

    'vl_proizvodi' => [
        'id'           => 'INT AUTO_INCREMENT PRIMARY KEY',
        'tip_id'       => 'INT NOT NULL',
        'naziv'        => 'VARCHAR(64) DEFAULT NULL',
        'opis'         => 'TEXT NULL',
        'pocetna_vrij' => 'FLOAT NOT NULL DEFAULT 1',
        'vrij_knjig'   => 'FLOAT NOT NULL DEFAULT 1',
        'koef'         => 'FLOAT NOT NULL DEFAULT 0.8',
        'slika'        => 'VARCHAR(128) DEFAULT NULL',
    ],

    'vl_barkodovi' => [
        'id'          => 'INT AUTO_INCREMENT PRIMARY KEY',
        'proizvod_id' => 'INT NOT NULL',
        'barkod'      => 'VARCHAR(13) NOT NULL',
    ],

    'vl_ucionice' => [
        'id'     => 'INT AUTO_INCREMENT PRIMARY KEY',
        'oznaka' => 'VARCHAR(4) DEFAULT NULL',
        'opis'   => "VARCHAR(255) DEFAULT 'Nema opisa'",
        'barkod' => "VARCHAR(13) NOT NULL DEFAULT ''",
    ],

    'vl_stanje' => [
        'id'          => 'INT AUTO_INCREMENT PRIMARY KEY',
        'proizvod_id' => 'INT NOT NULL',
        'ucionica_id' => 'INT NOT NULL',
        'kolicina'    => 'INT NOT NULL',
        'otpisano'    => 'TINYINT(1) NOT NULL DEFAULT 0',
    ],

    'vl_evidencija' => [
        'id'           => 'INT AUTO_INCREMENT PRIMARY KEY',
        'proizvod_id'  => 'INT DEFAULT NULL',
        'ucionica_id'  => 'INT DEFAULT NULL',
        'datum'        => 'DATE NOT NULL',
        'vrijeme'      => 'TIME NOT NULL',
        'user_id'      => 'INT NOT NULL',
        'inventura_id' => 'INT NOT NULL',
        'prihvaceno'   => 'TINYINT(1) NOT NULL DEFAULT 0',
        'aktivno'      => 'TINYINT(1) NOT NULL DEFAULT 1',
    ],

    'vl_inventura' => [
        'id'      => 'INT AUTO_INCREMENT PRIMARY KEY',
        'pocetak' => 'DATETIME NOT NULL',
        'kraj'    => 'DATETIME DEFAULT NULL',
        'aktivno' => 'TINYINT(1) NOT NULL DEFAULT 1',
    ],

    'vl_scan' => [
        'id'       => 'INT AUTO_INCREMENT PRIMARY KEY',
        'value'    => 'VARCHAR(32) DEFAULT NULL',
        'standard' => 'VARCHAR(32) NOT NULL',
    ],

    'vl_mysql_errors' => [
        'id'      => 'INT AUTO_INCREMENT PRIMARY KEY',
        'query'   => 'VARCHAR(32) DEFAULT NULL',
        'message' => 'VARCHAR(255) DEFAULT NULL',
        'time'    => 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
    ],
];

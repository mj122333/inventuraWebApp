<?php

/**
 * Globalna konfiguracija aplikacije.
 *
 * Tajne (kredencijali baze) NE stoje ovdje - one se učitavaju iz
 * config/config.local.php koji je izvan gita. Pogledaj config.example.php.
 */

date_default_timezone_set('Europe/Zagreb');

define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(__DIR__));

// Lokalne postavke / tajne (nije u gitu)
$localConfig = __DIR__ . '/config.local.php';
if (file_exists($localConfig)) {
    require_once $localConfig;
}

// Fallback vrijednosti ako config.local.php ne postoji
defined('APPFOLDER')     || define('APPFOLDER', 'inventura2');
defined('DB_SERVERNAME') || define('DB_SERVERNAME', 'localhost');
defined('DB_USERNAME')   || define('DB_USERNAME', 'root');
defined('DB_PASSWORD')   || define('DB_PASSWORD', '');
defined('DB_NAME')       || define('DB_NAME', 'inventura');
defined('APP_ENV')       || define('APP_ENV', 'development');

// Bazni URL prefiks (npr. http://localhost/inventura2/ -> /inventura2)
define('BASE_URL', '/' . APPFOLDER);

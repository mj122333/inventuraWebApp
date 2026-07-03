<?php

/**
 * Bootstrap - inicijalizacija aplikacije.
 * Učitava konfiguraciju, autoloadere i pomoćne funkcije, pokreće sesiju.
 */

require_once __DIR__ . '/config/config.php';

// Composer autoloader (picqer/barcode-generator itd.)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// Jednostavan PSR-4 autoloader za App\ namespace -> app/
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/app/helpers.php';

// Sigurna sesija
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

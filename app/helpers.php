<?php

/**
 * Globalne pomoćne funkcije dostupne u cijeloj aplikaciji i view-ovima.
 */

if (!function_exists('url')) {
    /** Apsolutni URL unutar aplikacije, npr. url('admin/proizvodi'). */
    function url(string $path = ''): string
    {
        return BASE_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /** URL do statičkog resursa (css, js, slike). */
    function asset(string $path): string
    {
        return BASE_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('e')) {
    /** Escape za siguran ispis u HTML (sprječava XSS). */
    function e($value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    /** Preusmjeri na internu rutu i prekini izvršavanje. */
    function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('old')) {
    /** Dohvati staru vrijednost forme (nakon redirecta s greškom). */
    function old(string $key, $default = '')
    {
        return $_SESSION['_old'][$key] ?? $default;
    }
}

if (!function_exists('flash')) {
    /** Postavi ili dohvati flash poruku (jednokratnu). */
    function flash(string $key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $val = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $val;
    }
}

if (!function_exists('ean13_check_digit')) {
    /** Izračunaj kontrolnu (13.) znamenku EAN-13 barkoda iz 12 znamenki. */
    function ean13_check_digit(string $digits): int
    {
        if (strlen($digits) !== 12) {
            throw new InvalidArgumentException('EAN-13 mora imati 12 znamenki.');
        }
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += (int)$digits[$i] * (($i % 2 === 0) ? 1 : 3);
        }
        return (10 - ($sum % 10)) % 10;
    }
}

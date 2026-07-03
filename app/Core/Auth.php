<?php

namespace App\Core;

use App\Models\User;

/**
 * Autentikacija i autorizacija.
 * Stanje se drži u sesiji; "remember me" kroz token u cookieju (vl_session_cookies).
 */
class Auth
{
    /** Je li korisnik prijavljen (sesija ili valjani cookie). */
    public static function check(): bool
    {
        if (isset($_SESSION['user_id'])) {
            return true;
        }
        return self::loginFromCookie();
    }

    /** Podaci prijavljenog korisnika (bez lozinke). */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function hasRole(string $role): bool
    {
        return (($_SESSION['user']['role'] ?? null) === $role);
    }

    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    /** Prijava svježe prijavljenog korisnika (regeneriraj session id). */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        self::setSession($user);
    }

    /** Napuni sesiju iz podataka korisnika (bez regeneracije). */
    private static function setSession(array $user): void
    {
        unset($user['password']);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;
    }

    /** Odjava - očisti sesiju i cookie token. */
    public static function logout(): void
    {
        if (!empty($_COOKIE['sessionid'])) {
            (new User())->deleteSessionToken($_COOKIE['sessionid']);
            setcookie('sessionid', '', time() - 3600, '/');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    /** Pokušaj prijave preko "remember me" cookieja. */
    private static function loginFromCookie(): bool
    {
        if (empty($_COOKIE['sessionid'])) {
            return false;
        }
        $user = (new User())->findByValidSessionToken($_COOKIE['sessionid']);
        if ($user === null) {
            return false;
        }
        self::setSession($user);
        return true;
    }
}

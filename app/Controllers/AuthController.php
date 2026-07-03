<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Auth;
use App\Models\User;
use App\Models\InviteCode;

/**
 * Prijava, registracija, odjava.
 */
class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('home');
        }

        $error = '';
        $username = '';

        if (Request::isPost()) {
            $username = trim((string)Request::post('username', ''));
            $password = (string)Request::post('password', '');

            $userModel = new User();
            $user = $userModel->findByUsername($username);

            if ($user && $userModel->verifyPassword($user, $password)) {
                Auth::login($user);
                $this->issueRememberCookie($userModel, (int)$user['id']);
                flash('success', 'Prijava uspješna, dobrodošli ' . $user['username'] . '!');
                $this->redirect('home');
            } else {
                // Namjerno ne logiramo lozinku (za razliku od stare verzije)
                $error = 'Krivo korisničko ime ili lozinka';
            }
        }

        $this->view('auth.login', [
            'title'    => 'Prijava',
            'error'    => $error,
            'username' => $username,
        ], 'auth');
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect('home');
        }

        $error = '';
        $success = '';
        $data = ['ime' => '', 'prezime' => '', 'username' => '', 'email' => ''];

        if (Request::isPost()) {
            $data = [
                'ime'      => trim((string)Request::post('ime', '')),
                'prezime'  => trim((string)Request::post('prezime', '')),
                'username' => trim((string)Request::post('username', '')),
                'email'    => strtolower(trim((string)Request::post('email', ''))),
            ];
            $password = (string)Request::post('password', '');
            $kod = trim((string)Request::post('kod', ''));

            [$error, $success] = $this->handleRegister($data, $password, $kod);
        }

        $this->view('auth.register', [
            'title'   => 'Registracija',
            'error'   => $error,
            'success' => $success,
            'data'    => $data,
        ], 'auth');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('login');
    }

    /** Vraća [error, success]. */
    private function handleRegister(array $data, string $password, string $kod): array
    {
        $userModel = new User();

        if ($data['ime'] === '' || $data['prezime'] === '' || $data['username'] === '' || $password === '') {
            return ['Molimo ispunite sva obavezna polja', ''];
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['Neispravna e-mail adresa', ''];
        }
        if (strlen($password) < 8) {
            return ['Lozinka mora imati barem 8 znakova', ''];
        }
        if ($userModel->usernameOrEmailTaken($data['username'], $data['email'])) {
            return ['E-mail ili korisničko ime su zauzeti', ''];
        }

        // Registracija preko pozivnog koda
        if ($kod !== '') {
            $owner = (new InviteCode())->findOwner($kod);
            if ($owner === null) {
                return ['Pozivni kod ne postoji ili više nije valjan', ''];
            }
            $userId = $userModel->create($data + ['password' => $password, 'role' => 'user']);
            (new InviteCode())->recordInvite((int)$owner['admin_id'], $userId);
            return ['', 'Pozvao vas je <b>' . e($owner['pozivatelj']) . '</b>, sad se možete prijaviti'];
        }

        // Obična registracija
        $userModel->create($data + ['password' => $password, 'role' => 'user']);
        return ['', 'Registracija uspješna, <b>' . e($data['username']) . '</b>, sad se možete prijaviti'];
    }

    /** Postavi siguran "remember me" cookie i spremi token u bazu. */
    private function issueRememberCookie(User $userModel, int $userId): void
    {
        $token = bin2hex(random_bytes(16));
        $expiry = time() + 60 * 60 * 12; // 12 sati
        $userModel->upsertSessionToken($userId, $token, date('Y-m-d H:i:s', $expiry));

        setcookie('sessionid', $token, [
            'expires'  => $expiry,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        ]);
    }
}

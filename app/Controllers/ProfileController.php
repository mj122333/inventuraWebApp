<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Auth;
use App\Models\User;

/**
 * Korisnički profil.
 */
class ProfileController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $error = '';
        $success = '';
        $userModel = new User();

        if (Request::isPost() && Request::post('update_user') !== null) {
            $ime = trim((string)Request::post('ime', ''));
            $prezime = trim((string)Request::post('prezime', ''));
            $username = trim((string)Request::post('username', ''));
            $id = (int)Auth::id();

            if ($ime === '' || $prezime === '' || $username === '') {
                $error = 'Sva polja su obavezna';
            } elseif ($userModel->usernameTaken($username, $id)) {
                $error = 'Već postoji korisnik s tim korisničkim imenom!';
            } else {
                $userModel->updateProfile($id, $ime, $prezime, $username);
                // Osvježi sesiju
                $fresh = $userModel->find($id);
                Auth::login($fresh);
                $success = 'Podaci su ažurirani';
            }
        }

        $this->view('profile.index', [
            'title'   => 'Profil',
            'user'    => Auth::user(),
            'error'   => $error,
            'success' => $success,
        ]);
    }
}

<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Proizvod;
use App\Models\Ucionica;
use App\Models\Inventura;

/**
 * Početna stranica (dashboard) i stranice grešaka.
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $inventura = new Inventura();

        $this->view('home.index', [
            'title'            => 'Početna',
            'brojProizvoda'    => (new Proizvod())->count(),
            'brojUcionica'     => (new Ucionica())->count(),
            'inventuraAktivna' => $inventura->isActive(),
            'pocetak'          => $inventura->isActive() ? $inventura->pocetak() : null,
        ]);
    }

    public function forbidden(): void
    {
        http_response_code(403);
        $this->view('errors.403', ['title' => '403'], 'blank');
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->view('errors.404', ['title' => '404'], 'blank');
    }
}

<?php

namespace App\Core;

/**
 * Bazni kontroler. Nudi renderiranje view-ova, redirecte, JSON odgovore
 * i čuvare pristupa (auth / uloge).
 */
abstract class Controller
{
    /** Renderiraj view unutar layouta. */
    protected function view(string $view, array $data = [], ?string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    /** Preusmjeri na internu rutu. */
    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    /** Vrati JSON odgovor i prekini. */
    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /** Zahtijeva prijavljenog korisnika. */
    protected function requireAuth(): void
    {
        if (!Auth::check()) {
            $this->redirect('login');
        }
    }

    /** Zahtijeva određenu ulogu (npr. admin). */
    protected function requireRole(string $role): void
    {
        if (!Auth::check()) {
            $this->redirect('login');
        }
        if (!Auth::hasRole($role)) {
            $this->redirect('403');
        }
    }

    /** Za JSON/API rute - odbij ako korisnik nije prijavljen. */
    protected function requireAuthJson(): void
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Niste prijavljeni'], 401);
        }
    }

    /** Za JSON/API rute - odbij ako korisnik nema traženu ulogu. */
    protected function requireRoleJson(string $role): void
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Niste prijavljeni'], 401);
        }
        if (!Auth::hasRole($role)) {
            $this->json(['error' => 'Nemate ovlasti'], 403);
        }
    }
}

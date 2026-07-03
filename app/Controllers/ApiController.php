<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\User;
use App\Models\Proizvod;
use App\Models\Ucionica;
use App\Models\Evidencija;
use App\Models\Stanje;

/**
 * JSON/API akcije. Sve mutirajuće akcije zahtijevaju ulogu admin
 * (za razliku od stare verzije koja nije provjeravala ništa).
 */
class ApiController extends Controller
{
    /** POST — promjena uloge korisnika. */
    public function changeRole(): void
    {
        $this->requireRoleJson('admin');

        $data = Request::json()['data'] ?? [];
        $id = (int)($data['id'] ?? 0);
        $role = (string)($data['role'] ?? '');

        if ($id <= 0 || !in_array($role, ['user', 'admin'], true)) {
            $this->json(['error' => 'Neispravni podaci'], 422);
        }

        (new User())->changeRole($id, $role);
        $this->json(['status' => 'success', 'id' => $id, 'role' => $role]);
    }

    /** POST — poništi (soft delete) više zapisa evidencije. */
    public function deleteEvidencija(): void
    {
        $this->requireRoleJson('admin');

        $ids = Request::json()['ids'] ?? [];
        if (!is_array($ids)) {
            $this->json(['error' => 'Neispravni podaci'], 422);
        }

        $model = new Evidencija();
        $deleted = [];
        foreach ($ids as $id) {
            $model->deactivate((int)$id);
            $deleted[] = (int)$id;
        }
        $this->json(['message' => 'Obrisano', 'deleted_ids' => $deleted]);
    }

    /** POST — potvrdi promjenu stanja iz usporedbe. */
    public function promjenaStanja(): void
    {
        $this->requireRoleJson('admin');

        $data = Request::json()['data'] ?? [];
        $proizvodId = (int)($data['proizvod_id'] ?? 0);
        $ucionicaId = (int)($data['ucionica_id'] ?? 0);
        $kolicina = (int)($data['kolicina'] ?? 0);
        $vrsta = (string)($data['vrsta'] ?? '');

        if ($proizvodId <= 0 || $ucionicaId <= 0) {
            $this->json(['error' => 'Neispravni podaci'], 422);
        }

        $stanje = new Stanje();
        switch ($vrsta) {
            case 'novo':
                $stanje->create($proizvodId, $ucionicaId, $kolicina);
                break;
            case 'kolicina':
                $stanje->setKolicina($proizvodId, $ucionicaId, $kolicina);
                break;
            case 'nestalo':
                $stanje->otpisi($proizvodId, $ucionicaId);
                break;
            default:
                $this->json(['error' => 'Nepoznata vrsta promjene'], 422);
        }
        $this->json(['status' => 'success']);
    }

    /** GET — amortizacija knjigovodstvene vrijednosti. */
    public function obracun(): void
    {
        $this->requireRoleJson('admin');
        (new Proizvod())->obracun();
        $this->json(['status' => 'success']);
    }

    /** GET — podaci za graf tipova proizvoda. */
    public function tipoviChart(): void
    {
        $this->requireRoleJson('admin');
        $this->json((new Proizvod())->countsByTip());
    }

    /** GET — podaci za graf opreme po učionicama. */
    public function ucioniceChart(): void
    {
        $this->requireRoleJson('admin');
        $this->json((new Ucionica())->stockSums());
    }
}

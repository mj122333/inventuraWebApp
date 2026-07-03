<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Auth;
use App\Models\Ucionica;
use App\Models\Barkod;
use App\Models\Inventura;
use App\Models\Evidencija;
use App\Models\Scan;
use App\Services\BarcodeService;

/**
 * Skeniranje barkodova (kamerom ili ručno) i upis evidencije.
 *
 * Konvencija barkoda:
 *   - počinje s "1" => proizvod
 *   - počinje s "2" => učionica (postavlja kontekst)
 */
class ScanController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $this->view('scan.index', [
            'title'     => 'Skeniranje',
            'ucionice'  => (new Ucionica())->all('oznaka ASC'),
            'aktivna'   => (new Inventura())->isActive(),
        ]);
    }

    /** POST /upload — obrada skenirane vrijednosti (JSON odgovor). */
    public function upload(): void
    {
        $this->requireAuthJson();

        $value = (string)Request::post('value', '');
        if ($value === '') {
            $this->json(['status' => 'fail', 'vrsta' => 'nema', 'message' => 'nevažeći barkod']);
        }

        $prvi = substr($value, 0, 1);

        if ($prvi === '2') {
            $this->handleUcionica($value);
        } elseif ($prvi === '1') {
            $this->handleProizvod($value);
        } else {
            $this->json(['status' => 'fail', 'vrsta' => 'nema', 'message' => 'nevažeći barkod']);
        }
    }

    private function handleUcionica(string $value): void
    {
        $ucionica = (new Ucionica())->findByBarkod($value);
        if ($ucionica) {
            $this->json([
                'status'      => 'success',
                'vrsta'       => 'ucionica',
                'ucionica_id' => $ucionica['id'],
                'oznaka'      => $ucionica['oznaka'],
                'message'     => 'učionica skenirana',
            ]);
        }
        $this->json([
            'status'      => 'fail',
            'vrsta'       => 'ucionica',
            'ucionica_id' => null,
            'oznaka'      => null,
            'message'     => 'krivi barkod učionice',
        ]);
    }

    private function handleProizvod(string $value): void
    {
        $inventura = new Inventura();
        if (!$inventura->isActive()) {
            $this->json(['status' => 'fail', 'vrsta' => 'proizvod', 'message' => 'inventura nije pokrenuta']);
        }

        $ucionicaId = Request::post('ucionica');
        if ($ucionicaId === null || $ucionicaId === '' || $ucionicaId === 'null') {
            $this->json(['status' => 'fail', 'vrsta' => 'proizvod', 'message' => 'nije skenirana učionica']);
        }

        $proizvodId = (new Barkod())->proizvodIdByBarkod($value);
        if ($proizvodId === null) {
            $this->json(['status' => 'fail', 'vrsta' => 'proizvod', 'message' => 'nepoznat proizvod']);
        }

        // Log + evidencija. user_id dolazi iz sesije (ne iz POST-a) - sigurnije.
        (new Scan())->log($value, (string)Request::post('standard', 'EAN_13'));
        (new Evidencija())->create($proizvodId, (int)$ucionicaId, (int)Auth::id(), $inventura->lastId());

        // Osiguraj da SVG barkoda postoji
        (new BarcodeService())->writeImages($value);

        $this->json(['status' => 'success', 'vrsta' => 'proizvod', 'message' => 'uspješno dodano']);
    }
}

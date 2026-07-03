<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Auth;
use App\Models\Proizvod;
use App\Models\Ucionica;
use App\Models\TipProizvoda;
use App\Models\Inventura;
use App\Models\Evidencija;
use App\Models\Stanje;
use App\Models\User;
use App\Models\InviteCode;
use App\Services\BarcodeService;
use App\Services\UsporedbaService;

/**
 * Admin panel. Svaka akcija zahtijeva ulogu "admin".
 */
class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function dashboard(): void
    {
        $inventura = new Inventura();
        $this->view('admin.dashboard', [
            'title'            => 'Admin',
            'brojProizvoda'    => (new Proizvod())->count(),
            'brojUcionica'     => (new Ucionica())->count(),
            'brojKorisnika'    => (new User())->count(),
            'inventuraAktivna' => $inventura->isActive(),
            'pocetak'          => $inventura->isActive() ? $inventura->pocetak() : null,
        ]);
    }

    public function proizvodi(): void
    {
        if (Request::isPost()) {
            if (Request::post('dodaj_tip') !== null) {
                $this->addTip();
            } elseif (Request::post('dodaj_proizvod') !== null) {
                $this->addProizvod();
            }
            $this->redirect('admin/proizvodi');
        }

        $this->view('admin.proizvodi', [
            'title'     => 'Proizvodi',
            'proizvodi' => (new Proizvod())->withTipAndBarkod(),
            'tipovi'    => (new TipProizvoda())->withCounts(),
            'ucionice'  => (new Ucionica())->all('oznaka ASC'),
        ]);
    }

    public function ucionice(): void
    {
        if (Request::isPost()) {
            $ucionicaModel = new Ucionica();

            if (Request::post('dodaj_ucionicu') !== null) {
                $oznaka = trim((string)Request::post('oznaka', ''));
                $opis = trim((string)Request::post('opis', '')) ?: 'Nema opisa';
                if ($oznaka !== '') {
                    $id = $ucionicaModel->create($oznaka, $opis);
                    $ucionicaModel->setBarkod($id, BarcodeService::ucionicaBarkod($id));
                    (new BarcodeService())->generateUcionice();
                }
            } elseif (Request::post('uredi_ucionicu') !== null) {
                $id = (int)Request::post('id', 0);
                $oznaka = trim((string)Request::post('oznaka', ''));
                $opis = trim((string)Request::post('opis', '')) ?: 'Nema opisa';
                if ($id > 0 && $oznaka !== '') {
                    $ucionicaModel->update($id, $oznaka, $opis);
                }
            }
            $this->redirect('admin/ucionice');
        }

        $this->view('admin.ucionice', [
            'title'    => 'Učionice',
            'ucionice' => (new Ucionica())->all('oznaka ASC'),
        ]);
    }

    public function profesori(): void
    {
        $this->view('admin.profesori', [
            'title'          => 'Profesori',
            'korisnici'      => (new User())->all(),
            'zadnjaInventura' => (new Inventura())->lastId(),
            'jaId'           => (int)Auth::id(),
        ]);
    }

    public function evidencija(): void
    {
        $filters = [
            'search'    => (string)Request::get('search', ''),
            'ucionica'  => (string)Request::get('u', ''),
            'user'      => (string)Request::get('p', ''),
            'inventura' => (string)Request::get('i', ''),
        ];

        $this->view('admin.evidencija', [
            'title'      => 'Evidencija',
            'evidencija' => (new Evidencija())->filter($filters, (new Inventura())->lastId()),
            'ucionice'   => (new Ucionica())->all('oznaka ASC'),
            'filters'    => $filters,
        ]);
    }

    public function stanje(): void
    {
        $this->view('admin.stanje', [
            'title'  => 'Stanje',
            'stanje' => (new Stanje())->trenutno(),
        ]);
    }

    public function usporedba(): void
    {
        $inventura = new Inventura();
        $this->view('admin.usporedba', [
            'title'    => 'Usporedba',
            'promjene' => (new UsporedbaService())->promjene($inventura->lastId()),
            'aktivna'  => $inventura->isActive(),
        ]);
    }

    /** POST — pokreni/zaustavi inventuru. */
    public function toggleInventura(): void
    {
        $stanje = (new Inventura())->toggle();
        flash('success', $stanje === 'started' ? 'Inventura je pokrenuta' : 'Inventura je zaustavljena');
        $this->redirect('admin');
    }

    /** GET — generiraj pozivni kod za trenutnog admina. */
    public function invite(): void
    {
        $kod = bin2hex(random_bytes(4));
        (new InviteCode())->upsertForUser((int)Auth::id(), $kod);
        flash('invite', $kod);
        $this->redirect('admin/profesori');
    }

    // --- privatne pomoćne akcije ---

    private function addTip(): void
    {
        $tip = trim((string)Request::post('tip_naziv', ''));
        if ($tip !== '') {
            (new TipProizvoda())->create($tip);
        }
    }

    private function addProizvod(): void
    {
        $required = ['tip', 'naziv', 'opis', 'kolicina', 'vrij', 'koef', 'ucionica'];
        foreach ($required as $f) {
            if (Request::post($f) === null || Request::post($f) === '') {
                return;
            }
        }

        $proizvodModel = new Proizvod();
        $id = $proizvodModel->create([
            'tip_id' => (int)Request::post('tip'),
            'naziv'  => trim((string)Request::post('naziv')),
            'opis'   => trim((string)Request::post('opis')),
            'vrij'   => (float)Request::post('vrij'),
            'koef'   => (float)Request::post('koef'),
        ]);

        (new Stanje())->create($id, (int)Request::post('ucionica'), (int)Request::post('kolicina'));
        (new BarcodeService())->generateProizvodi();

        $this->handleImageUpload($proizvodModel, $id);
    }

    /** Siguran upload slike: nastavak se određuje iz stvarnog MIME-a, ne iz imena. */
    private function handleImageUpload(Proizvod $proizvodModel, int $id): void
    {
        $file = Request::file('slika');
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return;
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return;
        }

        $info = getimagesize($file['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        $mime = $info['mime'] ?? '';

        if (!$info || !isset($allowed[$mime])) {
            return;
        }

        $name = "proizvod_{$id}." . $allowed[$mime];
        if (move_uploaded_file($file['tmp_name'], ROOT . '/images/' . $name)) {
            $proizvodModel->setSlika($id, $name);
        }
    }
}
